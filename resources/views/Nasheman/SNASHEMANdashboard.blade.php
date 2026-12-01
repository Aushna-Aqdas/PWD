<x-app-layout>

    <x-slot name="header">
    @section('content')

        <title>SDC (PWD)</title>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() { dataLayer.push(arguments); }
            gtag('js', new Date());
            gtag('config', 'G-MEJMNHHFKH');
        </script>

        <style>
            /* KDP design system (light, corporate, green + gold). Scoped under .kdp. */
            .kdp {
                --surface: #fff; --surface-2: #f6f8fa; --surface-3: #eceff3;
                --ink: #0d1b2a; --ink-2: #35475a; --muted: #5f6f80;
                --line: #e2e6eb;
                --brand: #146b45; --brand-deep: #0b3d2a; --brand-soft: #e4f3ea; --brand-ink: #0f5536; --brand-glow: #1f9a62;
                --accent: #f2b705;
                --s1: 4px; --s2: 8px; --s3: 12px; --s4: 16px; --s5: 24px; --s6: 32px;
                --r2: 12px; --r3: 18px; --r4: 24px; --rp: 999px;
                --sh1: 0 1px 2px #0d1b2a0a, 0 4px 16px #0d1b2a0a;
                --sh2: 0 12px 40px #0d1b2a26;
                --sh3: 0 24px 64px #0b3d2a33;
                font: 15px/1.5 'Inter', 'Segoe UI', system-ui, -apple-system, Roboto, Arial, sans-serif;
                color: var(--ink);
                -webkit-font-smoothing: antialiased;
                padding: var(--s4);
                border-radius: var(--r4);
                background: var(--surface);
                background-image: radial-gradient(900px 320px at 8% -10%, #d9eee1 0, transparent 60%);
            }
            .kdp *, .kdp *::before, .kdp *::after { box-sizing: border-box; }
            .kdp h1, .kdp h2, .kdp h3, .kdp p { margin: 0; }
            .kdp a { text-decoration: none; color: inherit; }
            .kdp :focus-visible { outline: 3px solid #0b57d0; outline-offset: 3px; border-radius: 10px; }

            /* hero */
            .kdp .khero { position: relative; overflow: hidden; border-radius: var(--r4); margin: var(--s2) 0 var(--s5); padding: 38px 36px 34px; color: #fff; background: linear-gradient(160deg, #0b3d2a, #146b45 70%, #1f9a62); box-shadow: var(--sh3); }
            .kdp .khero::after { content: ''; position: absolute; right: -130px; top: -130px; width: 330px; height: 330px; border-radius: 50%; border: 46px solid #f2b70522; pointer-events: none; }
            .kdp .khero > * { position: relative; }
            .kdp .kh-eb { display: inline-flex; align-items: center; gap: 8px; font-size: 11px; letter-spacing: .16em; text-transform: uppercase; color: #f6d36a; font-weight: 800; }
            .kdp .kh-eb::before { content: ''; width: 18px; height: 3px; background: var(--accent); border-radius: 2px; }
            .kdp .kh-title { margin-top: 12px; font-size: 36px; font-weight: 900; letter-spacing: -.03em; line-height: 1.05; max-width: 20ch; }
            .kdp .kh-lead { margin-top: 12px; color: #d9efe3; font-size: 14.5px; max-width: 52ch; }

            /* section heading */
            .kdp .pagehead { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: var(--s3); margin: 0 0 var(--s4); }
            .kdp .eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 11.5px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--brand-ink); margin-bottom: 6px; }
            .kdp .eyebrow::before { content: ''; width: 18px; height: 3px; border-radius: 2px; background: var(--accent); }
            .kdp .pagehead h2 { font-size: 28px; font-weight: 800; letter-spacing: -.03em; line-height: 1.1; }
            .kdp .hint { font-size: 13px; color: var(--muted); }

            /* service cards: one green accent, everything else neutral */
            .kdp .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: var(--s4); }
            .kdp .svc { position: relative; display: flex; flex-direction: column; align-items: flex-start; gap: var(--s3); padding: var(--s5); min-height: 210px; background: var(--surface); border: 1px solid var(--line); border-radius: var(--r3); box-shadow: var(--sh1); transition: transform .2s, box-shadow .2s, border-color .2s; }
            .kdp .svc:hover { transform: translateY(-3px); box-shadow: var(--sh2); border-color: #bcd6c5; }
            .kdp .svc-ic { width: 76px; height: 76px; border-radius: 20px; display: grid; place-items: center; background: var(--brand-soft); }
            .kdp .svc-ic img { width: 52px; height: 52px; object-fit: contain; display: block; }
            .kdp .svc h3 { font-size: 17px; font-weight: 800; letter-spacing: -.01em; line-height: 1.25; }
            .kdp .svc p { font-size: 13px; color: var(--muted); }
            .kdp .svc-go { margin-top: auto; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: var(--brand-ink); background: var(--brand-soft); border-radius: var(--rp); padding: 6px 14px; transition: background .2s, color .2s; }
            .kdp .svc:hover .svc-go { background: var(--brand); color: #fff; }

            /* lead card: the main entry point */
            .kdp .svc.lead { background: linear-gradient(135deg, var(--brand-glow), var(--brand-deep)); border-color: transparent; color: #fff; }
            .kdp .svc.lead p { color: #d9efe3; }
            .kdp .svc.lead .svc-ic { background: #ffffff26; }
            .kdp .svc.lead .svc-go { background: var(--accent); color: var(--ink); }
            .kdp .svc.lead:hover .svc-go { background: #fff; color: var(--brand-deep); }

            /* footer strip */
            .kdp .foot { display: flex; align-items: center; justify-content: center; gap: var(--s4); flex-wrap: wrap; margin-top: var(--s5); padding-top: var(--s4); border-top: 1px solid var(--line); font-size: 13px; font-weight: 700; color: var(--ink-2); }
            .kdp .foot img { height: 44px; width: auto; display: block; }

            @media (max-width: 1000px) { .kdp .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
            @media (max-width: 600px) {
                .kdp { padding: var(--s3); border-radius: var(--r3); }
                .kdp .grid { grid-template-columns: 1fr; }
                .kdp .khero { padding: 26px 20px; }
                .kdp .kh-title { font-size: 28px; }
                .kdp .svc { min-height: 0; }
            }
            @media (prefers-reduced-motion: reduce) { .kdp *, .kdp *::before, .kdp *::after { transition: none !important; } }
        </style>

        <div class="kdp">

            <section class="khero" aria-label="SDC (PWD)">
                <span class="kh-eb">Government of the Punjab</span>
                <h1 class="kh-title">Skill Development Center For (PWD) Courses</h1>
                <p class="kh-lead">Open the centre list, follow case status, and review approvals, certificates and monthly reports.</p>
            </section>

            <div class="pagehead">
                <div>
                    <span class="eyebrow">SDC (PWD)</span>
                    <h2>Choose a service</h2>
                </div>
                <span class="hint">Each service opens in a new window.</span>
            </div>

            <nav class="grid" aria-label="SDC (PWD) services">

                <a class="svc lead" href="{{ url('/ALLnasheman') }}" target="_blank" rel="noopener">
                    <span class="svc-ic"><img src="{{ asset('images/nasheman/registration.png') }}" alt=""></span>
                    <h3>New Registration</h3>
                    <p>Search by CNIC and register a PWD for a course.</p>
                    <span class="svc-go">Open <span aria-hidden="true">&nearr;</span></span>
                </a>

                <a class="svc" href="{{ route('SNASHEMANlist') }}" target="_blank" rel="noopener">
                    <span class="svc-ic"><img src="{{ asset('images/nasheman/nasheman.png') }}" alt=""></span>
                    <h3>Skill Development Center For (PWD) Courses</h3>
                    <p>Centres and their PWD cases.</p>
                    <span class="svc-go">Open <span aria-hidden="true">&nearr;</span></span>
                </a>

                <a class="svc" href="{{ route('SNASHEMANlistapproved') }}" target="_blank" rel="noopener">
                    <span class="svc-ic"><img src="{{ asset('images/nasheman/status.png') }}" alt=""></span>
                    <h3>PWD Course Status</h3>
                    <p>Track where each case stands.</p>
                    <span class="svc-go">Open <span aria-hidden="true">&nearr;</span></span>
                </a>

                <a class="svc" href="{{ route('snashemanapproved') }}" target="_blank" rel="noopener">
                    <span class="svc-ic"><img src="{{ asset('images/nasheman/healthy.png') }}" alt=""></span>
                    <h3>Approved PWDs For Courses</h3>
                    <p>Cases cleared to join a course.</p>
                    <span class="svc-go">Open <span aria-hidden="true">&nearr;</span></span>
                </a>

                <a class="svc" href="{{ route('SNASHEMANcertified') }}" target="_blank" rel="noopener">
                    <span class="svc-ic"><img src="{{ asset('images/nasheman/certicateicon.png') }}" alt=""></span>
                    <h3>Certified PWDs For Courses</h3>
                    <p>Cases that completed their course.</p>
                    <span class="svc-go">Open <span aria-hidden="true">&nearr;</span></span>
                </a>

                <a class="svc" href="{{ url('/nasheman/events') }}" target="_blank" rel="noopener">
                    <span class="svc-ic"><img src="{{ asset('images/nasheman/event.png') }}" alt=""></span>
                    <h3>PWD Course Event</h3>
                    <p>Course events and activities.</p>
                    <span class="svc-go">Open <span aria-hidden="true">&nearr;</span></span>
                </a>

                <a class="svc" href="{{ route('nasheman.monthly.report') }}" target="_blank" rel="noopener">
                    <span class="svc-ic"><img src="{{ asset('images/nasheman/report.png') }}" alt=""></span>
                    <h3>PWD Monthly Report</h3>
                    <p>Month-by-month figures.</p>
                    <span class="svc-go">Open <span aria-hidden="true">&nearr;</span></span>
                </a>

                <a class="svc" href="{{ route('nasheeman.SEDdashboard') }}" target="_blank" rel="noopener">
                    <span class="svc-ic"><img src="{{ asset('images/nasheman/reviews.png') }}" alt=""></span>
                    <h3>Quick Review</h3>
                    <p>A summary dashboard at a glance.</p>
                    <span class="svc-go">Open <span aria-hidden="true">&nearr;</span></span>
                </a>

            </nav>

            <div class="foot">
                <img src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB">
                <span>A Project of Government of Punjab</span>
                <img src="{!! asset('images/images/swd.png') !!}" alt="Social Welfare Department">
            </div>
        </div>

    @endsection
</x-app-layout>