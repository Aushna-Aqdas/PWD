<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Development Center for PWD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:      #0f2240;
            --navy-mid:  #1a3460;
            --crimson:   #8b1a2a;
            --crimson-lt:#c0293e;
            --gold:      #c49a2a;
            --gold-lt:   #e8c46a;
            --cream:     #f9f5ee;
            --white:     #ffffff;
            --text-dark: #0f2240;
            --text-mid:  #4a5f7a;
            --text-light:#8a9db5;
        }

        html, body {
            width: 100%;
            min-height: 100vh;
            background: var(--cream);
            font-family: 'DM Sans', sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* ── ANIMATED BACKGROUND ── */
        .bg-canvas {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 80% 60% at 10% 20%, rgba(15,34,64,0.07) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 90% 80%, rgba(139,26,42,0.06) 0%, transparent 55%),
                radial-gradient(ellipse 50% 40% at 50% 50%, rgba(196,154,42,0.04) 0%, transparent 60%),
                var(--cream);
        }
        .bg-canvas::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                repeating-linear-gradient(0deg,   transparent, transparent 59px, rgba(15,34,64,0.028) 60px),
                repeating-linear-gradient(90deg,  transparent, transparent 59px, rgba(15,34,64,0.028) 60px);
        }
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.13;
            pointer-events: none;
            animation: orbFloat 14s ease-in-out infinite;
        }
        .orb-1 { width: 500px; height: 500px; background: var(--navy);   top: -120px; left: -100px; animation-delay: 0s; }
        .orb-2 { width: 380px; height: 380px; background: var(--crimson); bottom: -80px; right: -80px; animation-delay: -5s; }
        .orb-3 { width: 280px; height: 280px; background: var(--gold);    top: 40%;  left: 55%;  animation-delay: -9s; }
        @keyframes orbFloat {
            0%, 100% { transform: translate(0,0) scale(1); }
            33%       { transform: translate(20px, -30px) scale(1.05); }
            66%       { transform: translate(-15px, 20px) scale(0.97); }
        }

        /* ── PAGE WRAPPER ── */
        .page {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── HEADER ── */
        .header {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-mid) 100%);
            padding: 32px 28px 36px;
            position: relative;
            overflow: hidden;
        }
        .header::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--gold), var(--crimson-lt), var(--navy-mid), var(--gold));
            background-size: 200%;
            animation: shimmer 4s linear infinite;
        }
        @keyframes shimmer {
            0%   { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        .header-inner {
            position: relative;
            z-index: 1;
            margin: 0 auto;
            display: flex;
            align-items: flex-start;
            gap: 32px;
        }

        .header-emblem {
            width: 88px; height: 88px;
            flex-shrink: 0;
            background: rgba(255,255,255,0.06);
            border: 1.5px solid rgba(196,154,42,0.35);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25), inset 0 1px 0 rgba(255,255,255,0.08);
            animation: fadeSlideDown 0.7s cubic-bezier(.4,0,.2,1) both;
        }

        .header-text { flex: 1; animation: fadeSlideUp 0.7s 0.1s cubic-bezier(.4,0,.2,1) both; }

        .header-h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.8rem, 4vw, 2.9rem);
            color: var(--white);
            line-height: 1.18;
            font-weight: 700;
            letter-spacing: -0.01em;
            /* align vertically to center with emblem */
            padding-top: 18px;
        }
        .header-h1 em {
            font-style: normal;
            color: var(--gold-lt);
            position: relative;
        }
        .header-h1 em::after {
            content: '';
            position: absolute;
            bottom: 2px; left: 0; right: 0;
            height: 2px;
            background: var(--gold);
            opacity: 0.5;
            border-radius: 2px;
        }

        /* ── LOGOUT BUTTON ── */
        .header-actions {
            display: flex;
            align-items: center;
            padding-top: 18px;
            flex-shrink: 0;
            animation: fadeSlideDown 0.7s 0.2s cubic-bezier(.4,0,.2,1) both;
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 20px;
            border-radius: 100px;
            border: 1.5px solid rgba(196,154,42,0.35);
            background: rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.72);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.22s, border-color 0.22s, color 0.22s, box-shadow 0.22s, transform 0.18s;
            white-space: nowrap;
        }
        .logout-btn:hover {
            background: rgba(139,26,42,0.28);
            border-color: rgba(192,41,62,0.55);
            color: #fff;
            box-shadow: 0 4px 20px rgba(139,26,42,0.35);
            transform: translateY(-1px);
        }
        .logout-btn:active {
            transform: translateY(0);
        }
        .logout-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.22s;
        }
        .logout-btn:hover .logout-icon {
            transform: translateX(2px);
        }

        /* ── BODY CONTENT ── */
        .body-content {
            flex: 1;
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
            padding: 64px 48px 80px;
        }

        /* ── CARDS ── */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 32px;
        }

        .card {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            background: var(--white);
            box-shadow: 0 4px 24px rgba(15,34,64,0.08), 0 1px 4px rgba(15,34,64,0.05);
            border: 1px solid rgba(15,34,64,0.07);
            cursor: pointer;
            transition: transform 0.3s cubic-bezier(.4,0,.2,1), box-shadow 0.3s cubic-bezier(.4,0,.2,1);
            animation: cardReveal 0.65s cubic-bezier(.4,0,.2,1) both;
        }
        .card:nth-child(1) { animation-delay: 0.3s; }
        .card:nth-child(2) { animation-delay: 0.42s; }
        .card:nth-child(3) { animation-delay: 0.54s; }

        @keyframes cardReveal {
            from { opacity: 0; transform: translateY(40px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0)   scale(1);    }
        }
        @keyframes fadeSlideUp   { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:none; } }
        @keyframes fadeSlideDown { from { opacity:0; transform:translateY(-16px); } to { opacity:1; transform:none; } }

        .card:hover {
            transform: translateY(-10px) scale(1.015);
            box-shadow: 0 24px 56px rgba(15,34,64,0.16), 0 4px 12px rgba(15,34,64,0.08);
        }

        /* card top banner */
        .card-banner {
            height: 140px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .card-1 .card-banner { background: linear-gradient(135deg, #0f2240 0%, #1e4080 100%); }
        .card-2 .card-banner { background: linear-gradient(135deg, #6b1020 0%, #c0293e 100%); }
        .card-3 .card-banner { background: linear-gradient(135deg, #7a5c00 0%, #c49a2a 100%); }

        .card-banner-pattern {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.06) 1px, transparent 1px);
            background-size: 22px 22px;
        }
        .card-banner-glow {
            position: absolute;
            width: 160px; height: 160px;
            border-radius: 50%;
            filter: blur(45px);
            opacity: 0.35;
            top: -30px; right: -30px;
        }
        .card-1 .card-banner-glow { background: #4a80c0; }
        .card-2 .card-banner-glow { background: #ff6080; }
        .card-3 .card-banner-glow { background: #ffe080; }

        .card-icon-ring {
            position: relative;
            z-index: 1;
            width: 72px; height: 72px;
            border-radius: 50%;
            background: rgba(255,255,255,0.12);
            border: 1.5px solid rgba(255,255,255,0.22);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            transition: transform 0.3s, background 0.3s;
        }
        .card:hover .card-icon-ring {
            transform: scale(1.12) rotate(-4deg);
            background: rgba(255,255,255,0.2);
        }

        /* card body */
        .card-body {
            padding: 28px 28px 32px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .card-tag {
            display: inline-block;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 100px;
            margin-bottom: 14px;
        }
        .card-1 .card-tag { background: rgba(15,34,64,0.08);  color: var(--navy); }
        .card-2 .card-tag { background: rgba(139,26,42,0.08); color: var(--crimson); }
        .card-3 .card-tag { background: rgba(196,154,42,0.12); color: #7a5c00; }

        .card-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.28;
            margin-bottom: 10px;
        }

        .card-cta {
            margin-top: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 10px 20px;
            border-radius: 100px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s, gap 0.2s;
        }
        .card:hover .card-btn { gap: 12px; }
        .card-1 .card-btn {
            background: var(--navy);
            color: var(--white);
            box-shadow: 0 4px 16px rgba(15,34,64,0.28);
        }
        .card-1 .card-btn:hover { box-shadow: 0 8px 24px rgba(15,34,64,0.38); transform: scale(1.04); }
        .card-2 .card-btn {
            background: var(--crimson);
            color: var(--white);
            box-shadow: 0 4px 16px rgba(139,26,42,0.28);
        }
        .card-2 .card-btn:hover { box-shadow: 0 8px 24px rgba(139,26,42,0.38); transform: scale(1.04); }
        .card-3 .card-btn {
            background: var(--gold);
            color: #2a1800;
            box-shadow: 0 4px 16px rgba(196,154,42,0.3);
        }
        .card-3 .card-btn:hover { box-shadow: 0 8px 24px rgba(196,154,42,0.4); transform: scale(1.04); }

        .card-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: rgba(15,34,64,0.06);
            line-height: 1;
        }

        /* card bottom line */
        .card-line {
            height: 3px;
            margin: 0 28px;
            border-radius: 3px;
            margin-bottom: 0;
            transition: margin 0.3s;
        }
        .card-1 .card-line { background: linear-gradient(90deg, var(--navy), var(--navy-mid)); }
        .card-2 .card-line { background: linear-gradient(90deg, var(--crimson), var(--crimson-lt)); }
        .card-3 .card-line { background: linear-gradient(90deg, #7a5c00, var(--gold)); }

        /* ── FOOTER ── */
        .footer {
            background: var(--navy);
            padding: 22px 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }
        .footer-text {
            color: rgba(255,255,255,0.35);
            font-size: 0.75rem;
            letter-spacing: 0.06em;
        }
        .footer-sep {
            width: 1px; height: 14px;
            background: rgba(255,255,255,0.15);
        }
        .footer-logo {
            color: var(--gold-lt);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .header    { padding: 24px 20px 32px; }
            .header-inner { flex-wrap: wrap; gap: 16px; }
            .header-emblem { width: 64px; height: 64px; border-radius: 14px; }
            .header-text { flex: 1; min-width: 0; }
            .header-h1 { padding-top: 10px; }
            .header-actions { width: 100%; padding-top: 0; }
            .logout-btn { width: 100%; justify-content: center; }
            .body-content { padding: 40px 20px 60px; }
            .footer    { padding: 18px 20px; flex-direction: column; gap: 8px; }
            .cards-grid { gap: 20px; }
        }
    </style>
</head>
<body>

<div class="bg-canvas"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<div class="page">

    <!-- ── HEADER ── -->
    <header class="header">
        <div class="header-inner">

            <!-- Emblem -->
            <div class="header-emblem">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="5" y="9" width="26" height="19" rx="3" fill="rgba(196,154,42,0.2)" stroke="rgba(196,154,42,0.5)" stroke-width="1.5"/>
                    <rect x="7" y="11" width="22" height="15" rx="2" fill="rgba(255,255,255,0.07)"/>
                    <line x1="18" y1="28" x2="18" y2="33" stroke="rgba(196,154,42,0.7)" stroke-width="2"/>
                    <line x1="11" y1="33" x2="25" y2="33" stroke="rgba(196,154,42,0.7)" stroke-width="2.2"/>
                    <circle cx="37" cy="16" r="5.5" fill="rgba(192,41,62,0.9)"/>
                    <line x1="37" y1="21.5" x2="37" y2="31" stroke="rgba(192,41,62,0.8)" stroke-width="2.2"/>
                    <line x1="37" y1="24" x2="33" y2="27" stroke="rgba(192,41,62,0.7)" stroke-width="1.8"/>
                    <line x1="37" y1="24" x2="41" y2="27" stroke="rgba(192,41,62,0.7)" stroke-width="1.8"/>
                    <line x1="33" y1="31" x2="41" y2="31" stroke="rgba(192,41,62,0.8)" stroke-width="2.2"/>
                </svg>
            </div>

            <!-- Title -->
            <div class="header-text">
                <h1 class="header-h1">
                    Skill Development Center For <em>(PWD)</em>
                </h1>
            </div>

            <!-- ── LOGOUT BUTTON ── -->
            <div class="header-actions">
                {{-- Laravel: replace the href with your logout route and use a POST form if needed --}}
                <form method="POST" action="{{ route('logout') }}" style="display:inline;" id="logout-form">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <span class="logout-icon">
                            <!-- Power / logout icon -->
                            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.5 2.5A5.5 5.5 0 1 0 12.5 8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" fill="none"/>
                                <line x1="7.5" y1="1" x2="7.5" y2="8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            </svg>
                        </span>
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </header>

    <!-- ── BODY ── -->
    <main class="body-content">
        <div class="cards-grid">

            <!-- ── CARD 1: New Registration ── -->
            <a class="card card-1" href="{{ url('/ALLnasheman') }}" data-clickable="true">
                <div class="card-banner">
                    <div class="card-banner-pattern"></div>
                    <div class="card-banner-glow"></div>
                    <div class="card-icon-ring">
                        <svg width="34" height="34" viewBox="0 0 34 34" fill="none">
                            <circle cx="17" cy="12" r="6" fill="white" opacity="0.9"/>
                            <path d="M5 29c0-6.627 5.373-10 12-10s12 3.373 12 10" stroke="white" stroke-width="2.2" stroke-linecap="round" fill="none" opacity="0.8"/>
                            <circle cx="27" cy="22" r="6" fill="rgba(255,255,255,0.12)" stroke="white" stroke-width="1.8"/>
                            <line x1="27" y1="19.5" x2="27" y2="24.5" stroke="white" stroke-width="2" stroke-linecap="round"/>
                            <line x1="24.5" y1="22" x2="29.5" y2="22" stroke="white" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
                <div class="card-body">
                    <span class="card-tag">Step 1</span>
                    <div class="card-title">New Registration</div>
                    <div class="card-cta">
                        <span class="card-btn">
                            Enter PWD
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M2 7h10M7.5 3L12 7l-4.5 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span class="card-number">01</span>
                    </div>
                </div>
                <div class="card-line"></div>
            </a>

            {{-- <!-- ── CARD 2: Skill Development Courses ── -->
            <div class="card card-2" data-clickable="true" data-href="{{ route('SNASHEMANlist') }}">
                <div class="card-banner">
                    <div class="card-banner-pattern"></div>
                    <div class="card-banner-glow"></div>
                    <div class="card-icon-ring">
                        <svg width="34" height="34" viewBox="0 0 34 34" fill="none">
                            <rect x="4" y="8" width="18" height="13" rx="2.5" fill="white" opacity="0.9"/>
                            <rect x="5.5" y="9.5" width="15" height="10" rx="1.5" fill="rgba(192,41,62,0.6)"/>
                            <line x1="13" y1="21" x2="13" y2="25" stroke="white" stroke-width="1.8" opacity="0.8"/>
                            <line x1="8" y1="25" x2="18" y2="25" stroke="white" stroke-width="2" opacity="0.8"/>
                            <circle cx="25" cy="13" r="4" fill="white" opacity="0.85"/>
                            <circle cx="28.5" cy="21" r="3" fill="white" opacity="0.5"/>
                            <circle cx="21.5" cy="21" r="3" fill="white" opacity="0.5"/>
                            <line x1="25" y1="17" x2="25" y2="22" stroke="white" stroke-width="1.6" opacity="0.7"/>
                        </svg>
                    </div>
                </div> --}}
                {{-- <div class="card-body">
                    <span class="card-tag">Courses</span>
                    <div class="card-title">SDC for (PWD) Courses</div>
                    <div class="card-cta">
                        <span class="card-btn">
                            View Courses
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M2 7h10M7.5 3L12 7l-4.5 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span class="card-number">02</span>
                    </div>
                </div>
                <div class="card-line"></div>
            </div> --}}

            <!-- ── CARD 3: PWD Course Event ── -->
            <div class="card card-3" data-clickable="true" data-href="{{ route('nasheman.events.form') }}">
                <div class="card-banner">
                    <div class="card-banner-pattern"></div>
                    <div class="card-banner-glow"></div>
                    <div class="card-icon-ring">
                        <svg width="34" height="34" viewBox="0 0 34 34" fill="none">
                            <rect x="4" y="9" width="26" height="21" rx="3" fill="white" opacity="0.15" stroke="white" stroke-width="1.8"/>
                            <line x1="4" y1="15.5" x2="30" y2="15.5" stroke="white" stroke-width="1.8" opacity="0.8"/>
                            <line x1="11" y1="6" x2="11" y2="12" stroke="white" stroke-width="2" stroke-linecap="round" opacity="0.9"/>
                            <line x1="23" y1="6" x2="23" y2="12" stroke="white" stroke-width="2" stroke-linecap="round" opacity="0.9"/>
                            <rect x="9"  y="19" width="5" height="5" rx="1" fill="white" opacity="0.9"/>
                            <rect x="17" y="19" width="5" height="5" rx="1" fill="white" opacity="0.6"/>
                        </svg>
                    </div>
                </div>
                <div class="card-body">
                    <span class="card-tag">Events</span>
                    <div class="card-title">PWD Course Event</div>
                    <div class="card-cta">
                        <span class="card-btn">
                            View Events
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M2 7h10M7.5 3L12 7l-4.5 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span class="card-number">03</span>
                    </div>
                </div>
                <div class="card-line"></div>
            </div>

        </div>
    </main>

    <!-- ── FOOTER ── -->
    <footer class="footer">
        <span class="footer-logo">PWD Portal</span>
        <div class="footer-sep"></div>
        <span class="footer-text">Skill Development Center for Persons with Disabilities</span>
        <div class="footer-sep"></div>
    </footer>

</div><!-- end .page -->

<script>
    document.querySelectorAll('[data-clickable="true"]').forEach(function(el) {
        el.style.cursor = 'pointer';
        el.addEventListener('click', function(e) {
            // Don't trigger card click if logout button inside header was clicked
            var href = this.getAttribute('data-href') || this.getAttribute('href');
            if (href) window.open(href, '_blank');
        });
    });
</script>

</body>
</html>