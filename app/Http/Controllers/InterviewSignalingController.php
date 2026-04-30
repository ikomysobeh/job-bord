<?php

namespace App\Http\Controllers;

use App\Events\InterviewEnded;
use App\Http\Requests\Interview\SignalRequest;
use App\Models\InterviewRoom;
use Illuminate\Broadcasting\Channel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;  // Add this

class InterviewSignalingController extends Controller
{
    /**
     * Relay a WebRTC signal (offer / answer / ICE candidate) to the other participant
     * via a private Reverb channel.
     */
    public function signal(SignalRequest $request, InterviewRoom $room): JsonResponse
    {
        $user = $request->user();

        // Verify the caller is a participant in this room
        $isCandidate = (int) $room->application->candidate_id === (int) $user->id;
        $isManager   = $room->tenant_id === optional($user->company)->id;
        abort_if(! $isCandidate && ! $isManager, 403, 'You are not a participant in this room.');

        $type = $request->validated()['type'];
        $payload = $request->validated()['payload'];
        
        // CRITICAL DEBUG LOGS
        Log::info('WebRTC Signal Received', [
            'room' => $room->channel_name,
            'from_user' => $user->id,
            'type' => $type,
        ]);
        
        // Check if SDP is being modified
        if ($type === 'offer' || $type === 'answer') {
            $sdp = $payload['sdp'] ?? 'no sdp';
            Log::info('SDP Check', [
                'length' => strlen($sdp),
                'has_crlf' => str_contains($sdp, "\r\n"),
                'has_lf' => str_contains($sdp, "\n"),
                'first_100_chars' => substr($sdp, 0, 100),
            ]);
        }

        // Broadcast the signal
        broadcast(new \App\Events\WebRtcSignal(
            $room->channel_name,
            $user->id,
            $type,
            $payload,  // Pass payload as-is
        ))->toOthers();

        return response()->json(['message' => 'Signal sent.']);
    }
}