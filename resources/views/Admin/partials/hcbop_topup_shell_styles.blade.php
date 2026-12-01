<style>
    .topup-shell {
        display: flex;
        width: 100%;
        max-width: 100%;
        min-height: calc(100vh - 120px);
        margin: 20px 0;
        padding: 0 20px;
        box-sizing: border-box;
        gap: 0;
    }
    .topup-sidebar {
        width: 240px;
        flex-shrink: 0;
        background: #1a3a5c;
        border-radius: 12px 0 0 12px;
        color: #e2e8f0;
        padding: 18px 0;
    }
    .topup-sidebar .brand {
        padding: 0 18px 16px;
        border-bottom: 1px solid rgba(255,255,255,0.12);
        margin-bottom: 12px;
    }
    .topup-sidebar .brand strong {
        display: block;
        font-size: 14px;
        color: #fff;
    }
    .topup-sidebar .brand small {
        font-size: 11px;
        color: #94a3b8;
    }
    .topup-sidebar a {
        display: block;
        padding: 11px 18px;
        color: #cbd5e1;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        border-left: 3px solid transparent;
    }
    .topup-sidebar a:hover {
        background: rgba(255,255,255,0.06);
        color: #fff;
        text-decoration: none;
    }
    .topup-sidebar a.active {
        background: rgba(37, 99, 168, 0.45);
        color: #fff;
        border-left-color: #60a5fa;
    }
    .topup-main {
        flex: 1;
        min-width: 0;
        background: #fff;
        border-radius: 0 12px 12px 0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .ops-header {
        background: linear-gradient(135deg, #1a3a5c, #2563a8);
        color: white;
        padding: 18px 24px;
    }
    .ops-header h4 { margin: 0; font-weight: 700; font-size: 18px; }
    .ops-body { padding: 26px; }
    .warn-blue { background: #e8f0fe; border-left: 5px solid #2563a8; border-radius: 6px; padding: 11px 15px; margin-bottom: 20px; font-size: 13px; color: #1a3a5c; }
    .status-box { border-radius: 8px; padding: 14px 16px; margin-bottom: 18px; font-size: 14px; }
    .status-running { background: #dcfce7; border: 1px solid #22c55e; color: #166534; }
    .status-stopped { background: #fee2e2; border: 1px solid #ef4444; color: #991b1b; }
    .log-box {
        background: #0f172a;
        color: #e2e8f0;
        font-family: Consolas, monospace;
        font-size: 12px;
        height: 280px;
        overflow: auto;
        white-space: pre-wrap;
        border-radius: 8px;
        padding: 12px;
    }
    .section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 6px; }
    .runs-table th { white-space: nowrap; font-size: 12px; }
    .runs-table td { font-size: 13px; vertical-align: middle; }
    .badge-running { background: #22c55e; }
    .badge-stopped { background: #ef4444; }
    .badge-completed { background: #2563a8; }
    #previewCountBox { display:none; margin-bottom: 16px; }
    .result-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px;
        margin-top: 16px;
    }
    .account-no-big {
        font-size: 22px;
        font-weight: 700;
        color: #166534;
        letter-spacing: 0.5px;
    }
    @media (max-width: 900px) {
        .topup-shell { flex-direction: column; padding: 0 12px; }
        .topup-sidebar { width: 100%; border-radius: 12px 12px 0 0; }
        .topup-main { border-radius: 0 0 12px 12px; }
    }
</style>
