<template>
  <div v-if="loading || fitScore !== null" style="background:#141414;border:1px solid #1e1e1e;border-radius:12px;padding:24px;margin-bottom:24px;">
    <!-- Loading state -->
    <div v-if="loading" style="display:flex;align-items:center;gap:12px;color:#888;">
      <div style="width:18px;height:18px;border:2px solid #c8ff00;border-top-color:transparent;border-radius:50%;animation:spin 0.8s linear infinite;"></div>
      <span style="font-size:14px;">AI analysis in progress…</span>
    </div>

    <template v-else>
      <!-- Header row -->
      <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:20px;">
        <div>
          <p style="font-size:11px;text-transform:uppercase;letter-spacing:0.08em;color:#666;margin:0 0 4px;">AI Fit Analysis</p>
          <h3 style="margin:0;font-size:18px;font-weight:600;color:#fff;">Candidate Assessment</h3>
        </div>

        <!-- Circular score -->
        <div style="display:flex;flex-direction:column;align-items:center;gap:6px;">
          <div :style="circleStyle">
            <span style="font-size:22px;font-weight:700;color:#c8ff00;">{{ fitScore }}</span>
            <span style="font-size:11px;color:#888;">/100</span>
          </div>
          <span :style="badgeStyle">{{ recommendationLabel }}</span>
        </div>
      </div>

      <!-- AI Summary -->
      <div v-if="summary" style="background:#0f0f0f;border-radius:8px;padding:16px;margin-bottom:16px;">
        <p style="font-size:11px;text-transform:uppercase;letter-spacing:0.08em;color:#666;margin:0 0 8px;">Summary</p>
        <p style="font-size:14px;line-height:1.7;color:#ccc;margin:0;white-space:pre-line;">{{ summary }}</p>
      </div>

      <!-- Strengths & Concerns -->
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <!-- Strengths -->
        <div v-if="strengths && strengths.length" style="background:#0f0f0f;border-radius:8px;padding:16px;">
          <p style="font-size:11px;text-transform:uppercase;letter-spacing:0.08em;color:#c8ff00;margin:0 0 10px;">Strengths</p>
          <ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:6px;">
            <li v-for="(s, i) in strengths" :key="i" style="display:flex;align-items:flex-start;gap:8px;font-size:13px;color:#ccc;">
              <span style="color:#c8ff00;flex-shrink:0;margin-top:2px;">✓</span>
              <span>{{ s }}</span>
            </li>
          </ul>
        </div>

        <!-- Concerns -->
        <div v-if="concerns && concerns.length" style="background:#0f0f0f;border-radius:8px;padding:16px;">
          <p style="font-size:11px;text-transform:uppercase;letter-spacing:0.08em;color:#f87171;margin:0 0 10px;">Concerns</p>
          <ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:6px;">
            <li v-for="(c, i) in concerns" :key="i" style="display:flex;align-items:flex-start;gap:8px;font-size:13px;color:#ccc;">
              <span style="color:#f87171;flex-shrink:0;margin-top:2px;">!</span>
              <span>{{ c }}</span>
            </li>
          </ul>
        </div>
      </div>
    </template>

  </div>
</template>

<style scoped>
@keyframes spin { to { transform: rotate(360deg); } }
</style>

<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
  fitScore: number | null;
  strengths: string[];
  concerns: string[];
  recommendation: string | null;
  summary: string | null;
  loading?: boolean;
}>();

const circleStyle = computed(() => {
  const score = props.fitScore ?? 0;
  const color = score >= 85 ? '#c8ff00' : score >= 70 ? '#60a5fa' : score >= 50 ? '#fbbf24' : '#f87171';
  return {
    width: '80px',
    height: '80px',
    borderRadius: '50%',
    border: `3px solid ${color}`,
    display: 'flex',
    flexDirection: 'column',
    alignItems: 'center',
    justifyContent: 'center',
    background: '#0f0f0f',
  };
});

const recommendationLabel = computed(() => {
  const map: Record<string, string> = {
    strong_hire: 'Strong Hire',
    hire:        'Hire',
    maybe:       'Maybe',
    reject:      'Reject',
  };
  return map[props.recommendation ?? ''] ?? 'Pending';
});

const badgeStyle = computed(() => {
  const colorMap: Record<string, string> = {
    strong_hire: '#c8ff00',
    hire:        '#60a5fa',
    maybe:       '#fbbf24',
    reject:      '#f87171',
  };
  const color = colorMap[props.recommendation ?? ''] ?? '#888';
  return {
    fontSize: '11px',
    fontWeight: '600',
    color,
    textTransform: 'uppercase',
    letterSpacing: '0.06em',
  };
});
</script>
