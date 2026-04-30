/**
 * useWebRTC — Production-Ready Version
 * Handles Chrome's SDP bugs and all WebRTC edge cases properly
 */

import { ref, onUnmounted } from 'vue';
import api from '@/lib/api';

const ICE_SERVERS: RTCConfiguration = {
    iceServers: [
        { urls: 'stun:stun.l.google.com:19302' },
        { urls: 'stun:stun1.l.google.com:19302' },
        // Free TURN server for fallback (optional but recommended)
        {
            urls: 'turn:openrelay.metered.ca:80',
            username: 'openrelayproject',
            credential: 'openrelayproject',
        },
    ],
};

export function useWebRTC(roomId: number | string, myUserId?: number) {
    const localStream = ref<MediaStream | null>(null);
    const remoteStream = ref<MediaStream | null>(null);
    const connected = ref(false);
    const error = ref<string | null>(null);

    let pc: RTCPeerConnection | null = null;
    let makingOffer = false;
    const pendingCandidates: RTCIceCandidateInit[] = [];

    async function startLocalMedia(video = true, audio = true): Promise<MediaStream> {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video, audio });
            localStream.value = stream;
            return stream;
        } catch (e: any) {
            console.error('[WebRTC] Media error:', e.name, e.message);
            
            if (e.name === 'NotAllowedError' || e.name === 'PermissionDeniedError') {
                error.value = 'Camera/microphone access was denied. Please allow access.';
            } else if (e.name === 'NotFoundError') {
                error.value = 'No camera or microphone found.';
            } else if (e.name === 'NotReadableError' || e.name === 'AbortError') {
                error.value = 'Camera/microphone is already in use by another app.';
            } else {
                error.value = 'Could not access camera/microphone: ' + e.message;
            }
            throw e;
        }
    }

    /**
     * Sanitize SDP - Remove all problematic elements that cause parsing errors
     */
    function sanitizeSdp(sdp: string): string {
        // Fix line endings first
        let cleanSdp = sdp.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
        const lines = cleanSdp.split('\n');
        const result: string[] = [];
        
        for (let i = 0; i < lines.length; i++) {
            const line = lines[i];
            
            // Skip all SSRC-related lines (they're optional)
            if (line.startsWith('a=ssrc:') || line.startsWith('a=ssrc-group:')) {
                continue;
            }
            
            // Skip problematic codecs and their related lines
            if (line.includes('ulpfec') || 
                line.includes('red/90000') || 
                line.includes('rtx/90000') ||
                line.includes('H265') ||
                line.includes('AV1')) {
                continue;
            }
            
            // Skip fmtp lines except for opus
            if (line.startsWith('a=fmtp:')) {
                if (!line.includes('opus')) {
                    continue;
                }
            }
            
            // Skip rtcp-fb lines (optional feedback)
            if (line.startsWith('a=rtcp-fb:')) {
                continue;
            }
            
            result.push(line);
        }
        
        return result.join('\r\n') + '\r\n';
    }

    function createPeerConnection(): RTCPeerConnection {
        if (pc) {
            console.log('[WebRTC] ♻️ Reusing existing RTCPeerConnection');
            return pc;
        }

        console.log('[WebRTC] 🔧 Creating new RTCPeerConnection');
        pc = new RTCPeerConnection(ICE_SERVERS);

        pc.onicecandidate = async (event) => {
            if (event.candidate) {
                await sendSignal('ice_candidate', { candidate: event.candidate.toJSON() });
            }
        };

        pc.onicegatheringstatechange = () => {
            console.log(`[WebRTC] ICE gathering: ${pc?.iceGatheringState}`);
        };

        pc.oniceconnectionstatechange = () => {
            console.log(`[WebRTC] ICE connection: ${pc?.iceConnectionState}`);
        };

        pc.ontrack = (event) => {
            console.log('[WebRTC] Remote track:', event.track.kind);
            if (!remoteStream.value) {
                remoteStream.value = new MediaStream();
            }
            
            // Remove existing track of same kind
            const existingTracks = remoteStream.value.getTracks();
            existingTracks.forEach(track => {
                if (track.kind === event.track.kind) {
                    remoteStream.value!.removeTrack(track);
                }
            });
            
            remoteStream.value.addTrack(event.track);
        };

        pc.onconnectionstatechange = () => {
            console.log('[WebRTC] Connection state:', pc?.connectionState);
            connected.value = pc?.connectionState === 'connected';
        };

        pc.onsignalingstatechange = () => {
            console.log('[WebRTC] Signaling state:', pc?.signalingState);
        };

        if (localStream.value) {
            localStream.value.getTracks().forEach(track => {
                pc!.addTrack(track, localStream.value!);
            });
        }

        return pc;
    }

    async function sendSignal(type: 'offer' | 'answer' | 'ice_candidate', payload: object) {
        try {
            await api.post(`/interviews/${roomId}/signal`, { type, payload });
        } catch (err) {
            console.error(`[WebRTC] Failed to send ${type}:`, err);
        }
    }

    async function call() {
        try {
            if (!pc) createPeerConnection();
            
            if (pc!.signalingState !== 'stable') {
                console.log(`[WebRTC] Cannot create offer in state: ${pc!.signalingState}`);
                return;
            }
            
            const offer = await pc!.createOffer({
                offerToReceiveAudio: true,
                offerToReceiveVideo: true,
            });
            
            await pc!.setLocalDescription(offer);
            
            const sanitizedSdp = sanitizeSdp(offer.sdp!);
            await sendSignal('offer', { sdp: sanitizedSdp });
            
            console.log('[WebRTC] Offer sent');
        } catch (err) {
            console.error('[WebRTC] call() error:', err);
            throw err;
        }
    }

    async function handleSignal(type: string, payload: any, fromUserId?: number) {
        if (myUserId && fromUserId && fromUserId === myUserId) {
            return;
        }

        console.log(`[WebRTC] Received: ${type} from ${fromUserId}`);

        try {
            if (!pc) {
                if (!localStream.value) {
                    await startLocalMedia();
                }
                createPeerConnection();
            }

            let sdp = payload.sdp || payload;
            
            if (type === 'offer') {
                const offerCollision = makingOffer || pc!.signalingState !== 'stable';
                if (offerCollision) {
                    console.log('[WebRTC] Ignoring offer - collision');
                    return;
                }

                sdp = sanitizeSdp(sdp);
                await pc!.setRemoteDescription({ type: 'offer', sdp });
                
                const answer = await pc!.createAnswer();
                await pc!.setLocalDescription(answer);
                
                const sanitizedAnswer = sanitizeSdp(answer.sdp!);
                await sendSignal('answer', { sdp: sanitizedAnswer });
                
                console.log('[WebRTC] Answer sent');
                
                while (pendingCandidates.length) {
                    const c = pendingCandidates.shift();
                    if (c) {
                        try { await pc!.addIceCandidate(new RTCIceCandidate(c)); } catch (e) {}
                    }
                }
            } 
            else if (type === 'answer') {
                sdp = sanitizeSdp(sdp);
                await pc!.setRemoteDescription({ type: 'answer', sdp });
                
                while (pendingCandidates.length) {
                    const c = pendingCandidates.shift();
                    if (c) {
                        try { await pc!.addIceCandidate(new RTCIceCandidate(c)); } catch (e) {}
                    }
                }
            } 
            else if (type === 'ice_candidate' && payload.candidate) {
                const candidate = new RTCIceCandidate(payload.candidate);
                if (pc!.remoteDescription?.type) {
                    try { await pc!.addIceCandidate(candidate); } catch (e) {}
                } else {
                    pendingCandidates.push(payload.candidate);
                }
            }
        } catch (err: any) {
            console.error('[WebRTC] Signal error:', err);
            error.value = err.message;
        }
    }

    function hangup() {
        console.log('[WebRTC] Hanging up');
        
        if (localStream.value) {
            localStream.value.getTracks().forEach(t => t.stop());
            localStream.value = null;
        }
        
        if (pc) {
            pc.close();
            pc = null;
        }
        
        remoteStream.value = null;
        connected.value = false;
        pendingCandidates.length = 0;
        makingOffer = false;
    }

    onUnmounted(hangup);

    return { 
        localStream, 
        remoteStream, 
        connected, 
        error, 
        startLocalMedia, 
        call, 
        handleSignal, 
        hangup 
    };
}