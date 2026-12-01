@extends('frontside.layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');

    :root {
        --navy: #1a3c5e;
        --navy-dark: #0f2035;
        --blue: #2d6a9f;
        --blue-light: #3d82bf;
        --blue-pale: #eef4fb;
        --gold: #c9973a;
        --gold-pale: #fef3c7;
        --surface: #ffffff;
        --bg: #0f2035;
        --border: rgba(255, 255, 255, .1);
        --text: #ffffff;
        --text-sub: rgba(255, 255, 255, .6);
        --text-muted: rgba(255, 255, 255, .35);
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    /* Fixed width container */
    .sed-dash-container {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        position: relative;
    }

    /* Full bleed wrapper */
    .sed-dash {
        font-family: 'Sora', sans-serif;
        position: relative;
        width: 100%;
        min-height: calc(100vh - 64px);
        background: var(--navy-dark);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        z-index: 0;
        border-radius: 0;
    }

    /* Layered background */
    .sed-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
    }

    /* Base gradient */
    .sed-bg-gradient {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 80% 60% at 20% 0%, rgba(45, 106, 159, .45) 0%, transparent 60%),
            radial-gradient(ellipse 60% 50% at 80% 100%, rgba(201, 151, 58, .2) 0%, transparent 55%),
            radial-gradient(ellipse 40% 40% at 60% 40%, rgba(26, 60, 94, .6) 0%, transparent 60%),
            linear-gradient(160deg, #0f2035 0%, #122840 45%, #1a3c5e 100%);
    }

    /* Dot grid */
    .sed-bg-dots {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle, rgba(255, 255, 255, .08) 1px, transparent 1px);
        background-size: 32px 32px;
    }

    /* Diagonal light slash */
    .sed-bg-slash {
        position: absolute;
        top: -20%;
        left: 30%;
        width: 2px;
        height: 160%;
        background: linear-gradient(to bottom, transparent, rgba(61, 130, 191, .15) 30%, rgba(61, 130, 191, .25) 50%, rgba(61, 130, 191, .15) 70%, transparent);
        transform: rotate(-15deg);
    }

    .sed-bg-slash-2 {
        position: absolute;
        top: -20%;
        left: 55%;
        width: 1px;
        height: 160%;
        background: linear-gradient(to bottom, transparent, rgba(201, 151, 58, .1) 40%, rgba(201, 151, 58, .18) 55%, rgba(201, 151, 58, .1) 70%, transparent);
        transform: rotate(-15deg);
    }

    /* Glow orbs */
    .sed-bg-orb-1 {
        position: absolute;
        width: 600px;
        height: 600px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(45, 106, 159, .18) 0%, transparent 65%);
        top: -200px;
        left: -100px;
    }

    .sed-bg-orb-2 {
        position: absolute;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(201, 151, 58, .12) 0%, transparent 65%);
        bottom: -100px;
        right: -50px;
    }

    /* Layout */
    .sed-layout {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        flex: 1;
        min-height: calc(100vh - 64px);
        width: 100%;
    }

    /* LEFT PANEL */
    .sed-left {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: clamp(40px, 7vw, 100px) clamp(32px, 5vw, 72px);
        border-right: 1px solid var(--border);
        position: relative;
    }

    .sed-left::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        right: 0;
        width: 1px;
        background: linear-gradient(to bottom, transparent, rgba(61, 130, 191, .4) 30%, rgba(61, 130, 191, .6) 50%, rgba(61, 130, 191, .4) 70%, transparent);
    }

    .sed-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 30px;
        padding: 6px 18px 6px 10px;
        font-family: 'JetBrains Mono', monospace;
        font-size: .67rem;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, .7);
        background: rgba(255, 255, 255, .05);
        backdrop-filter: blur(8px);
        margin-bottom: 28px;
        width: fit-content;
        animation: fadeUp .5s ease both;
    }

    .sed-badge-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 0 3px rgba(74, 222, 128, .2);
        animation: pulse 2s infinite;
    }

    .sed-left h1 {
        font-size: clamp(2.2rem, 4vw, 3.4rem);
        font-weight: 800;
        color: #fff;
        line-height: 1.1;
        letter-spacing: -.03em;
        margin-bottom: 20px;
        animation: fadeUp .5s .08s ease both;
    }

    .sed-left h1 .accent {
        background: linear-gradient(135deg, var(--blue-light), #7dc4f8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .sed-left h1 .gold-accent {
        background: linear-gradient(135deg, var(--gold), #f0c060);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .sed-left-desc {
        font-size: .97rem;
        color: rgba(255, 255, 255, .55);
        line-height: 1.7;
        max-width: 400px;
        margin-bottom: 40px;
        animation: fadeUp .5s .15s ease both;
    }

    /* Stats row */
    .sed-stats {
        display: flex;
        gap: 28px;
        animation: fadeUp .5s .22s ease both;
    }

    .sed-stat {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .sed-stat-num {
        font-size: 1.5rem;
        font-weight: 700;
        color: #fff;
        letter-spacing: -.02em;
        font-family: 'JetBrains Mono', monospace;
    }

    .sed-stat-label {
        font-size: .72rem;
        color: rgba(255, 255, 255, .4);
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .sed-stat-divider {
        width: 1px;
        background: rgba(255, 255, 255, .12);
        align-self: stretch;
    }

    /* Corner decoration */
    .sed-corner-mark {
        position: absolute;
        bottom: 40px;
        left: clamp(32px, 5vw, 72px);
        font-family: 'JetBrains Mono', monospace;
        font-size: .62rem;
        color: rgba(255, 255, 255, .18);
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    /* RIGHT PANEL */
    .sed-right {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: clamp(40px, 7vw, 100px) clamp(32px, 5vw, 72px);
        gap: 20px;
    }

    .sed-right-label {
        font-family: 'JetBrains Mono', monospace;
        font-size: .65rem;
        letter-spacing: .15em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, .3);
        margin-bottom: 8px;
        animation: fadeUp .4s .1s ease both;
    }

    /* Cards */
    .sed-card {
        position: relative;
        background: rgba(255, 255, 255, .04);
        border: 1px solid rgba(255, 255, 255, .1);
        border-radius: 20px;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
        display: flex;
        align-items: stretch;
        backdrop-filter: blur(12px);
        transition: transform .28s ease, box-shadow .28s ease, background .28s ease, border-color .28s ease;
        cursor: pointer;
    }

    .sed-card:hover {
        transform: translateX(8px);
        background: rgba(255, 255, 255, .08);
        border-color: rgba(255, 255, 255, .2);
        box-shadow: 0 20px 60px rgba(0, 0, 0, .3);
        text-decoration: none;
        color: inherit;
    }

    /* Left accent stripe */
    .sed-card-stripe {
        width: 4px;
        flex-shrink: 0;
        background: linear-gradient(to bottom, var(--blue-light), var(--blue));
    }

    .sed-card-stripe.gold {
        background: linear-gradient(to bottom, #f0c060, var(--gold));
    }

    .sed-card-stripe.purple {
        background: linear-gradient(to bottom, #8b5cf6, #7c3aed);
    }

    .sed-card-stripe.green {
        background: linear-gradient(to bottom, #34d399, #059669);
    }

    .sed-card-stripe.orange {
        background: linear-gradient(to bottom, #f59e0b, #d97706);
    }

    .sed-card-stripe.red {
        background: linear-gradient(to bottom, #ef4444, #dc2626);
    }

    /* Card inner */
    .sed-card-inner {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 26px 26px 26px 22px;
        flex: 1;
    }

    /* Icon */
    .sed-card-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: rgba(45, 106, 159, .25);
        border: 1px solid rgba(61, 130, 191, .3);
        transition: transform .25s ease;
        font-size: 24px;
    }

    .sed-card:hover .sed-card-icon {
        transform: scale(1.08);
    }

    .sed-card-icon.gold-icon {
        background: rgba(201, 151, 58, .2);
        border-color: rgba(201, 151, 58, .35);
    }

    /* Text */
    .sed-card-text {
        flex: 1;
    }

    .sed-card-name {
        font-size: 1.05rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 5px;
        letter-spacing: -.01em;
    }

    .sed-card-desc {
        font-size: .81rem;
        color: rgba(255, 255, 255, .5);
        line-height: 1.55;
    }

    /* Arrow */
    .sed-card-arrow {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .12);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background .25s, border-color .25s, transform .25s;
    }

    .sed-card-arrow svg {
        width: 15px;
        height: 15px;
        stroke: rgba(255, 255, 255, .4);
        transition: stroke .25s, transform .25s;
    }

    .sed-card:hover .sed-card-arrow {
        background: rgba(255, 255, 255, .1);
        border-color: rgba(255, 255, 255, .25);
        transform: translateX(3px);
    }

    .sed-card:hover .sed-card-arrow svg {
        stroke: #fff;
    }

    /* Card tag */
    .sed-card-tag {
        position: absolute;
        top: 14px;
        right: 14px;
        font-family: 'JetBrains Mono', monospace;
        font-size: .58rem;
        letter-spacing: .1em;
        text-transform: uppercase;
        padding: 2px 9px;
        border-radius: 20px;
        background: rgba(61, 130, 191, .2);
        border: 1px solid rgba(61, 130, 191, .3);
        color: rgba(255, 255, 255, .5);
    }

    .sed-card-tag.gold {
        background: rgba(201, 151, 58, .15);
        border-color: rgba(201, 151, 58, .3);
    }

    .sed-card-tag.purple {
        background: rgba(139, 92, 246, .15);
        border-color: rgba(139, 92, 246, .3);
    }

    .sed-card-tag.green {
        background: rgba(52, 211, 153, .15);
        border-color: rgba(52, 211, 153, .3);
    }

    /* Card count badge */
    .sed-card-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, .08);
        border-radius: 20px;
        padding: 4px 12px;
        margin-top: 8px;
        font-size: .7rem;
        font-family: 'JetBrains Mono', monospace;
        color: rgba(255, 255, 255, .5);
        width: fit-content;
    }

    .sed-card-count span {
        color: #fff;
        font-weight: 700;
        margin-right: 2px;
    }

    /* Animations */
    .sed-card:nth-child(1) { animation: fadeUp .45s .1s ease both; }
    .sed-card:nth-child(2) { animation: fadeUp .45s .18s ease both; }
    .sed-card:nth-child(3) { animation: fadeUp .45s .26s ease both; }
    .sed-card:nth-child(4) { animation: fadeUp .45s .34s ease both; }
    .sed-card:nth-child(5) { animation: fadeUp .45s .42s ease both; }
    .sed-card:nth-child(6) { animation: fadeUp .45s .5s ease both; }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0%, 100% {
            box-shadow: 0 0 0 3px rgba(74, 222, 128, .2);
        }
        50% {
            box-shadow: 0 0 0 6px rgba(74, 222, 128, .06);
        }
    }

    /* Responsive */
    @media (max-width: 860px) {
        .sed-dash {
            position: relative;
            min-height: 100vh;
            overflow: auto;
        }

        .sed-layout {
            grid-template-columns: 1fr;
        }

        .sed-left {
            border-right: none;
            border-bottom: 1px solid var(--border);
            padding-bottom: 40px;
        }

        .sed-left::after {
            display: none;
        }

        .sed-left h1 {
            font-size: 2.2rem;
        }

        .sed-right {
            padding-top: 36px;
        }

        .sed-card:hover {
            transform: translateY(-4px);
        }
    }
</style>

<div class="sed-dash-container">
    <div class="sed-dash">

        {{-- Background layers --}}
        <div class="sed-bg">
            <div class="sed-bg-gradient"></div>
            <div class="sed-bg-dots"></div>
            <div class="sed-bg-slash"></div>
            <div class="sed-bg-slash-2"></div>
            <div class="sed-bg-orb-1"></div>
            <div class="sed-bg-orb-2"></div>
        </div>

        {{-- Split layout --}}
        <div class="sed-layout">

            {{-- ── LEFT — Branding & context ── --}}
            <div class="sed-left">
                <div class="sed-badge">
                    <div class="sed-badge-dot"></div>
                    SPED Portal — Punjab
                </div>

                <h1>
                    Student<br>
                    <span class="accent">Lists</span><br>
                    <span class="gold-accent">Dashboard</span>
                </h1>

                <p class="sed-left-desc">
                    Choose from curated lists of SPED beneficiaries for quick access. Each tile represents a student list category for review, verification, or follow-up actions.
                </p>

                <div class="sed-stats">
                    <div class="sed-stat">
                        <span class="sed-stat-num" id="totalStudents">—</span>
                        <span class="sed-stat-label">Total Students</span>
                    </div>
                    <div class="sed-stat-divider"></div>
                    <div class="sed-stat">
                        <span class="sed-stat-num" id="activeStudents">—</span>
                        <span class="sed-stat-label">Active Records</span>
                    </div>
                    <div class="sed-stat-divider"></div>
                    <div class="sed-stat">
                        <span class="sed-stat-num" id="districtsCount">—</span>
                        <span class="sed-stat-label">Districts</span>
                    </div>
                </div>

                <div class="sed-corner-mark">Government of Punjab · SWD</div>
            </div>

            {{-- ── RIGHT — Student list cards (ALL LINKS CONNECTED) ── --}}
            <div class="sed-right">
                <div class="sed-right-label">Select a list to continue</div>

                {{-- 1. All Students --}}
                <a href="{{ route('sed.verifier.studentlists') }}" class="sed-card">
                    <div class="sed-card-stripe"></div>
                    <div class="sed-card-inner">
                        <div class="sed-card-icon">📋</div>
                        <div class="sed-card-text">
                            <p class="sed-card-name">All Students</p>
                            <p class="sed-card-desc">Complete SPED beneficiary registry collected through the verifier portal.</p>
                            <div class="sed-card-count"><span id="allStudentsCount">0</span> total records</div>
                        </div>
                        <div class="sed-card-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </div>
                    </div>
                    <span class="sed-card-tag">Master</span>
                </a>

                {{-- 2. Verified Students --}}
                <a href="{{ route('sed.verifier.studentlists') }}?filter=verified" class="sed-card">
                    <div class="sed-card-stripe green"></div>
                    <div class="sed-card-inner">
                        <div class="sed-card-icon">✅</div>
                        <div class="sed-card-text">
                            <p class="sed-card-name">Verified Students</p>
                            <p class="sed-card-desc">Beneficiaries whose details have been validated and cleared for Himmat Card.</p>
                            <div class="sed-card-count"><span id="verifiedCount">0</span> verified records</div>
                        </div>
                        <div class="sed-card-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </div>
                    </div>
                    <span class="sed-card-tag green">Verified</span>
                </a>

                {{-- 3. Pending Review --}}
                <a href="{{ route('sed.verifier.studentlists') }}?filter=pending" class="sed-card">
                    <div class="sed-card-stripe orange"></div>
                    <div class="sed-card-inner">
                        <div class="sed-card-icon">⚠️</div>
                        <div class="sed-card-text">
                            <p class="sed-card-name">Pending Review</p>
                            <p class="sed-card-desc">Students requiring additional review due to missing or inconsistent details.</p>
                            <div class="sed-card-count"><span id="pendingCount">0</span> pending records</div>
                        </div>
                        <div class="sed-card-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </div>
                    </div>
                    <span class="sed-card-tag">Pending</span>
                </a>

                {{-- 4. Guardian-linked Students --}}
                <a href="{{ route('sed.verifier.studentlists') }}?filter=guardian" class="sed-card">
                    <div class="sed-card-stripe gold"></div>
                    <div class="sed-card-inner">
                        <div class="sed-card-icon gold-icon">👪</div>
                        <div class="sed-card-text">
                            <p class="sed-card-name">Guardian-linked Students</p>
                            <p class="sed-card-desc">Beneficiaries registered through a guardian relationship (minors under 18).</p>
                            <div class="sed-card-count"><span id="guardianCount">0</span> guardian records</div>
                        </div>
                        <div class="sed-card-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </div>
                    </div>
                    <span class="sed-card-tag gold">Guardian</span>
                </a>

                {{-- 5. Himmat Card Ready --}}
                <a href="{{ route('sed.verifier.studentlists') }}?filter=ready" class="sed-card">
                    <div class="sed-card-stripe purple"></div>
                    <div class="sed-card-inner">
                        <div class="sed-card-icon">🎫</div>
                        <div class="sed-card-text">
                            <p class="sed-card-name">Himmat Card Ready</p>
                            <p class="sed-card-desc">Students ready for Himmat Card issuance after successful verification.</p>
                            <div class="sed-card-count"><span id="readyCount">0</span> ready for issuance</div>
                        </div>
                        <div class="sed-card-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </div>
                    </div>
                    <span class="sed-card-tag purple">Ready</span>
                </a>

                {{-- 6. Data Quality Issues --}}
                <a href="{{ route('sed.verifier.studentlists') }}?filter=issues" class="sed-card">
                    <div class="sed-card-stripe red"></div>
                    <div class="sed-card-inner">
                        <div class="sed-card-icon">🛠️</div>
                        <div class="sed-card-text">
                            <p class="sed-card-name">Data Quality Issues</p>
                            <p class="sed-card-desc">Student records containing data issues that need correction (invalid CNIC/phone).</p>
                            <div class="sed-card-count"><span id="issuesCount">0</span> records with issues</div>
                        </div>
                        <div class="sed-card-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </div>
                    </div>
                    <span class="sed-card-tag">Issues</span>
                </a>
            </div>
        </div>
    </div>
</div>



@endsection