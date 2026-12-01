@extends('frontside.layouts.app_no_sidebar')

@section('style')
<style>
    .ab-dash-wrap {
        min-height: calc(100vh - 120px);
        display: flex;
        flex-direction: column;
        width: 100%;
        background: linear-gradient(160deg, #0e3e66 0%, #1a5a96 100%);
    }
    .ab-dash-inner {
        flex: 1;
        padding: 2.5rem 1.5rem 3rem;
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
    }
    .ab-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid rgba(255,255,255,0.12);
    }
    .ab-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.85);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 6px;
        padding: 0.45rem 1rem;
        text-decoration: none;
        font-size: 0.82rem;
        font-weight: 600;
        transition: all 0.2s;
    }
    .ab-back-btn:hover {
        background: rgba(255,255,255,0.18);
        color: #fff;
    }
    .ab-page-heading {
        text-align: center;
    }
    .ab-page-heading h1 {
        color: #fff;
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0 0 0.2rem;
        letter-spacing: 0.3px;
    }
    .ab-page-heading p {
        color: rgba(255,255,255,0.5);
        font-size: 0.82rem;
        margin: 0;
    }
    .ab-section-header {
        margin-bottom: 1.25rem;
    }
    .ab-section-header h2 {
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
        margin: 0 0 0.2rem;
        letter-spacing: 0.2px;
    }
    .ab-section-header p {
        color: rgba(255,255,255,0.45);
        font-size: 0.78rem;
        margin: 0;
    }
    .ab-tile-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }
    .ab-tile-card {
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 12px;
        padding: 1.5rem 1.25rem 1.25rem;
        display: flex;
        flex-direction: column;
        transition: background 0.2s, transform 0.2s;
    }
    .ab-tile-card:hover {
        background: rgba(255,255,255,0.12);
        transform: translateY(-2px);
    }
    .ab-tile-card h3 {
        font-size: 0.92rem;
        font-weight: 700;
        color: #fff;
        margin: 0 0 0.5rem;
    }
    .ab-tile-desc {
        font-size: 0.78rem;
        color: rgba(255,255,255,0.5);
        line-height: 1.55;
        flex: 1;
        margin-bottom: 1.25rem;
    }
    .ab-tile-btn {
        display: block;
        text-align: center;
        padding: 0.45rem 0;
        border-radius: 6px;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none !important;
        letter-spacing: 0.3px;
        transition: opacity 0.2s;
    }
    .ab-tile-btn:hover { opacity: 0.85; }
    .ab-tile-btn.pending  { background: rgba(245,158,11,0.2);  color: #fde68a !important; border: 1px solid rgba(245,158,11,0.4); }
    .ab-tile-btn.approved { background: rgba(16,185,129,0.2);  color: #a7f3d0 !important; border: 1px solid rgba(16,185,129,0.4); }
    .ab-tile-btn.rejected { background: rgba(239,68,68,0.2);   color: #fca5a5 !important; border: 1px solid rgba(239,68,68,0.4); }
    .ab-tile-btn.discharge{ background: rgba(167,139,250,0.2); color: #ddd6fe !important; border: 1px solid rgba(167,139,250,0.4); }
    .ab-footer-strip {
        background: rgba(0,0,0,0.25);
        padding: 1rem;
        text-align: center;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 1.25rem;
        flex-wrap: wrap;
        border-top: 1px solid rgba(255,255,255,0.08);
        margin-top: auto;
    }
    @media (max-width: 768px) {
        .ab-tile-grid { grid-template-columns: repeat(2, 1fr); }
        .ab-topbar { flex-direction: column; gap: 1rem; text-align: center; }
    }
    @media (max-width: 480px) {
        .ab-tile-grid { grid-template-columns: 1fr; }
    }
    .dashboard-footer {
        background: #fff;
        padding: 30px 0;
        border-top: 1px solid #e9ecef;
        margin-top: 0;
    }
    .footer-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 40px;
    }
    .footer-logo {
        width: 60px;
        height: auto;
        transition: transform 0.3s ease;
    }
    .footer-logo:hover { transform: scale(1.1); }
    .footer-text { text-align: center; }
    .footer-text p { margin: 0; color: #2c3e50; font-size: 1rem; }
    .footer-subtitle { color: #7f8c8d; font-size: 0.9rem; margin-top: 5px !important; }
</style>
@endsection

@section('content')
<div class="ab-dash-wrap">
    <div class="ab-dash-inner">

        <div class="ab-topbar">
            <a href="{{ url('/dddashboard1') }}" class="ab-back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <div class="ab-page-heading">
                <h1>Anti-Beggars Portal</h1>
                <p>Deputy Director — {{ Auth::user()->district ?? 'District' }}</p>
            </div>
            <div style="width:120px;"></div>
        </div>

        <div class="ab-section-header">
            <h2>Voluntary Cases</h2>
            <p>Review and take action on voluntary admission and discharge requests</p>
        </div>

        <div class="ab-tile-grid">
            <div class="ab-tile-card">
                <h3>Pending Approval</h3>
                <p class="ab-tile-desc">Voluntary cases submitted by the In-Charge awaiting your approval or rejection.</p>
                <a href="{{ route('dd.voluntary.pending') }}" class="ab-tile-btn pending">View Pending</a>
            </div>
            <div class="ab-tile-card">
                <h3>Approved Cases</h3>
                <p class="ab-tile-desc">Cases you have approved. In-Charge can now complete the registration form.</p>
                <a href="{{ route('dd.voluntary.approved') }}" class="ab-tile-btn approved">View Approved</a>
            </div>
            <div class="ab-tile-card">
                <h3>Rejected Cases</h3>
                <p class="ab-tile-desc">Cases returned to the In-Charge with your remarks for correction.</p>
                <a href="{{ route('dd.voluntary.rejected') }}" class="ab-tile-btn rejected">View Rejected</a>
            </div>
            <div class="ab-tile-card">
                <h3>Discharge Approvals</h3>
                <p class="ab-tile-desc">Discharge requests submitted by the In-Charge awaiting your final decision.</p>
                <a href="{{ route('dd.voluntary.discharge') }}" class="ab-tile-btn discharge">View Requests</a>
            </div>
        </div>

        {{-- OLD WORK TEMPORARILY HIDDEN
        <div class="ab-section-header">
            <h2>Other Modules</h2>
        </div>
        <div class="ab-tile-grid">
            Beggars Registration, Awareness Form, Captures, Handover,
            Universal Registration, Activities, Discharge Form tiles here
        </div>
        --}}

    </div>
    <div class="dashboard-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo-section">
                    <img src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB Logo" class="footer-logo" />
                </div>
                <div class="footer-text">
                    <p><strong>A Project of Government of Punjab</strong></p>
                    <p class="footer-subtitle">Social Welfare Department</p>
                </div>
                <div class="footer-logo-section">
                    <img src="{!! asset('images/images/swd.png') !!}" alt="SWD Logo" class="footer-logo" />
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
