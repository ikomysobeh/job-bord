// Canonical application status definitions — used by all pages
// Backend statuses: pending | viewed | shortlisted | rejected | hired | auto_rejected

export interface StatusConfig {
    label: string;
    pill: string;
}

export const APPLICATION_STATUSES: Record<string, StatusConfig> = {
    pending:       { label: 'Pending',       pill: 'pill-gray'  },
    viewed:        { label: 'Viewed',         pill: 'pill-blue'  },
    shortlisted:   { label: 'Shortlisted',    pill: 'pill-lime'  },
    hired:         { label: 'Hired',          pill: 'pill-green' },
    rejected:      { label: 'Rejected',       pill: 'pill-red'   },
    auto_rejected: { label: 'Auto-rejected',  pill: 'pill-red'   },
};

export function statusPill(status: string): string {
    return APPLICATION_STATUSES[status]?.pill ?? 'pill-gray';
}

export function statusLabel(status: string): string {
    return APPLICATION_STATUSES[status]?.label ?? status;
}

// CSS classes — paste these into any scoped <style> block or global stylesheet
// .pill-gray  { background:#222; color:#888; }
// .pill-blue  { background:rgba(59,130,246,0.15); color:#60a5fa; }
// .pill-lime  { background:rgba(200,255,0,0.1); color:#c8ff00; }
// .pill-green { background:rgba(34,197,94,0.1); color:#4ade80; }
// .pill-red   { background:rgba(239,68,68,0.1); color:#f87171; }
