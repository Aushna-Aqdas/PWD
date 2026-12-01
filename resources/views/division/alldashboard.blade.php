@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background-color: #f5f7f9;
        margin: 0;
    }
    /* Navbar */
    .navbar {
        background: #fff;
        padding: 10px 20px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        border-bottom: 1px solid #eee;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        position: relative;
        z-index: 1001;
    }
    .navbar-left { display: flex; align-items: center; gap: 10px; }
    .navbar img { width: 55px; height: 55px; border-radius: 50%; }
    .brand-text { font-size: 20px; font-weight: 600; color: #1d4ed8; line-height: 1.2; }
    .hamburger { font-size: 22px; cursor: pointer; color: #333; margin-left: 20px; }

    /* Layout */
    .container-fluid { display: flex; min-height: calc(100vh - 70px); }

    /* Sidebar */
    .sidebar {
        width: 260px; background: #fff; border-right: 1px solid #eee;
        padding: 20px 0; transition: width 0.3s ease; overflow: hidden;
    }
    .sidebar.collapsed { width: 70px; }
    .sidebar-item {
        display: flex; align-items: center; padding: 12px 20px;
        color: #444; font-size: 15px; text-decoration: none;
        border-left: 4px solid transparent; transition: 0.3s;
        gap: 10px; white-space: nowrap; cursor: pointer;
    }
    .sidebar.collapsed .sidebar-item span { display: none; }
    .sidebar-item:hover { background: #f5f7f9; color: #000; }
    .sidebar-item.active {
        background: #f0f7ff; border-left-color: #1d4ed8;
        color: #1d4ed8; font-weight: 600;
    }
    .sidebar-item i { font-size: 18px; min-width: 20px; text-align: center; }

    /* Main content */
    .main-content { flex: 1; padding: 30px; transition: margin-left 0.3s ease; }
    .page-title { font-size: 28px; font-weight: 700; color: #333; margin-bottom: 30px; }

    .cards-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px; max-width: 1000px;
    }
    .card {
        background: #fff; border-radius: 12px; padding: 20px;
        display: flex; align-items: center; justify-content: flex-start;
        text-decoration: none; color: inherit; font-size: 16px;
        font-weight: 500; box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        transition: 0.3s; cursor: pointer; text-align: left;
    }
    .card img { width: 70px; height: 70px; border-radius: 12px; margin-right: 15px; object-fit: cover; }
    .card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateY(-2px); }

    @media (max-width: 768px) {
        .container-fluid { flex-direction: column; }
        .sidebar { width: 100%; border-right: none; border-bottom: 1px solid #eee; }
        .cards-grid { grid-template-columns: 1fr; }
    }
</style>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<!-- Navbar -->
<nav class="navbar" onclick="loadDashboard()">
    <div class="navbar-left">
        <img src="{{ asset('images/mainlogo.jpeg') }}" alt="Logo">
        <div class="brand-text">
            <span>Divisional</span><br>
            <span>Dashboard</span>
        </div>
        <i class="fas fa-bars hamburger" onclick="event.stopPropagation(); toggleSidebar()"></i>
    </div>
</nav>

<!-- Sidebar + Content -->
<div class="container-fluid">
    <aside class="sidebar" id="sidebar">
        <a class="sidebar-item active" onclick="loadContent('panel', this)">
            <i class="fas fa-sync-alt"></i> <span>Divisional (CRPD)</span>
        </a>
        <a class="sidebar-item" onclick="loadContent('planning', this)">
            <i class="fas fa-cog"></i> <span>Divisional (Planning and Evaluation)</span>
        </a>
        <a class="sidebar-item" onclick="loadContent('dabm', this)">
            <i class="fas fa-comment-dots"></i> <span>Divisional (DABM)</span>
        </a>
        <a class="sidebar-item" onclick="loadContent('programmes', this)">
            <i class="fas fa-user"></i> <span>Divisional (Programmes)</span>
        </a>
        <a class="sidebar-item" onclick="loadContent('complaints', this)">
            <i class="fas fa-phone"></i> <span>Calls & Complaints</span>
        </a>
    </aside>

    <main class="main-content" id="mainContent">
        <h1 class="page-title" id="pageTitle">SW&BM Dashboard</h1>
        <div class="cards-grid">
            <a class="card" onclick="loadContent('panel', this)">Divisional (CRPD)</a>
            <a class="card" onclick="loadContent('planning', this)">Divisional (Planning and Evaluation)</a>
            <a class="card" onclick="loadContent('dabm', this)">Divisional (DABM)</a>
            <a class="card" onclick="loadContent('programmes', this)">Divisional (Programmes)</a>
            <a class="card" onclick="loadContent('complaints', this)">Calls & Complaints</a>
        </div>
    </main>
</div>

<script>
    window.currentDivision = @json($currentDivision ?? '');
    console.log('Current Division:', window.currentDivision);

    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("collapsed");
    }

    function setActiveSidebar(el) {
        document.querySelectorAll(".sidebar-item").forEach(item => item.classList.remove("active"));
        el.classList.add("active");
    }

    function loadDashboard() {
        document.getElementById("mainContent").innerHTML = `
            <h1 class="page-title" id="pageTitle">SW&BM Dashboard</h1>
            <div class="cards-grid">
                <a class="card" onclick="loadContent('panel', this)">Divisional (CRPD)</a>
                <a class="card" onclick="loadContent('planning', this)">Divisional (Planning and Evaluation)</a>
                <a class="card" onclick="loadContent('dabm', this)">Divisional (DABM)</a>
                <a class="card" onclick="loadContent('programmes', this)">Divisional (Programmes)</a>
                <a class="card" onclick="loadContent('complaints', this)">Calls & Complaints</a>
            </div>
        `;
        document.querySelectorAll(".sidebar-item").forEach(item => item.classList.remove("active"));
    }

    function loadContent(page, el) {
        if (page === "panel") {
            document.getElementById("mainContent").innerHTML = `
                <h1 class="page-title">Divisional (CRPD)</h1>
                <div class="cards-grid">
                    <div class="card" id="dpmisCard">
                        <img src="{{ asset('images/dpmis.jpeg') }}" alt="DPMIS">
                        <span>DPMIS</span>
                    </div>
                    <div class="card" style="display:flex; align-items:center; gap:30px;">
                        <div style="width:80px; height:80px; background-color:#0d3e66; display:flex; align-items:center; justify-content:center; border-radius:10px; overflow:hidden;">
                            <img src="{{ asset('images/adwc.jpeg') }}" alt="ADWC" style="width:80px; height:80px; object-fit:contain;">
                        </div>
                        <span>ADWC</span>
                    </div>
                    <div class="card" id="himmatCard">
                        <img src="{{ asset('images/dcrpd.jpeg') }}" alt="Himmat Card">
                        <span>Himmat Card</span>
                    </div>
                    <div class="card"><img src="{{ asset('images/nasheman.jpeg') }}" alt="Nasheeman"><span>Nasheeman</span></div>
                    <div class="card"><img src="{{ asset('images/DRTC.jpeg') }}" alt="DRTC"><span>DRTC</span></div>
                </div>
                <div id="dpmisContent" class="mt-4"></div>
            `;

            function bindIframeLoader(cardId,dpmisContent, iframeUrl = "{{ route('divisiondashboard') }}") {
                let card = document.getElementById(cardId);
                let container = document.getElementById('dpmisContent');

                 if (card) {
                        card.addEventListener('click', function () {
                            container.innerHTML = `
                                <iframe 
                                    id="dynamicIframe"
                                    src="${iframeUrl}" 
                                    style="width:100%; border:none; border-radius:10px; overflow:hidden;"
                                ></iframe>
                            `;
                        });
                    }
            }

            bindIframeLoader('dpmisCard');
            bindIframeLoader('himmatCard');
        }
        else if (page === "planning") {
            document.getElementById("mainContent").innerHTML = `
                <h1 class="page-title">Divisional (Planning and Evaluation)</h1>
                <div class="cards-grid">
                    <a class="card" id="dheeRaniCard">
                        <img src="{{ asset('images/cmp.jpeg') }}">
                        <span style="font-size:18px;color:#5a2ca0;font-weight:500;">Dhee Rani Program</span>
                    </a>
                </div>
                <div id="dheeRaniContent" class="mt-4"></div>
            `;
          let iframeUrl = `https://cmp.punjab.gov.pk/dash/${window.currentDivision}`;

function bindIframeLoader(cardId, containerId, iframeUrl) {
    let card = document.getElementById(cardId);
    let container = document.getElementById(containerId);

    if (card) {
        card.addEventListener('click', function () {
            container.innerHTML = `
                <iframe 
                    id="dynamicIframe"
                    src="${iframeUrl}" 
                    style="width:100%; border:none; border-radius:10px; overflow:hidden;"
                ></iframe>
            `;
        });
    }
}

bindIframeLoader('dheeRaniCard', 'dheeRaniContent', iframeUrl);

        }
              else if (page === "dabm") {
            document.getElementById("mainContent").innerHTML = `
                <h1 class="page-title">Divisional (DABM)</h1>
                <div class="cards-grid">
                    <div class="card" id="baitulmaalCard">
                        <img src="{{ asset('images/Baitulmaal.jpeg') }}" alt="Baitulmal">
                        <span>Baitulmal</span>
                    </div>
                </div>
                <div id="dabmContent" class="mt-4"></div>
            `;

            let iframeUrl = `https://bm.punjab.gov.pk/analytics/${window.currentDivision}`;

            function bindIframeLoader(cardId, containerId, iframeUrl) {
                let card = document.getElementById(cardId);
                let container = document.getElementById(containerId);

                if (card && container) {
                    card.addEventListener('click', function () {
                        container.innerHTML = `
                            <iframe 
                                id="dynamicIframe"
                                src="${iframeUrl}" 
                                style="width:100%; border:none; border-radius:10px; overflow:hidden;"
                            ></iframe>
                        `;
                    });
                }
            }

            bindIframeLoader('baitulmaalCard', 'dabmContent', iframeUrl);
        }
        else if (page === "programmes") {
            document.getElementById("mainContent").innerHTML = `
                <h1 class="page-title">Divisional (Programmes)</h1>
                <div class="cards-grid">
                    <div class="card" id="shelterHomeCard">
                        <img src="{{ asset('images/shelterhome.jpg') }}" alt="Shelter Home">
                        <span>Shelter Home</span>
                    </div>
                    <div class="card" id="childrenHomeCard">
                        <img src="{{ asset('images/childrenhome.jpeg') }}" alt="Children Home">
                        <span>Children Home</span>
                    </div>
                    <div class="card" id="sanatzarCard">
                        <img src="{{ asset('images/sanatzar.png') }}" alt="Sanatzar">
                        <span>Sanatzar</span>
                    </div>
                    <div class="card" id="oldAgeHomeCard">
                        <img src="{{ asset('images/Aafiat.jpeg') }}" alt="Old Age Home">
                        <span>Old Age Home</span>
                    </div>
                </div>
                <div id="programmesContent" class="mt-4"></div>
            `;

            function bindIframeLoader(cardId, containerId, iframeUrl) {
                let card = document.getElementById(cardId);
                let container = document.getElementById(containerId);

                if (card && container) {
                    card.addEventListener('click', function () {
                        container.innerHTML = `
                            <iframe 
                                src="${iframeUrl}" 
                                style="width:100%; height:900px; border:none; border-radius:10px;"
                            ></iframe>
                        `;
                    });
                }
            }
            bindIframeLoader('shelterHomeCard', 'programmesContent', `https://sh.punjab.gov.pk/division/${window.currentDivision}`);
            bindIframeLoader('childrenHomeCard', 'programmesContent', `https://ch.punjab.gov.pk/division/${window.currentDivision}`);
            bindIframeLoader('sanatzarCard', 'programmesContent', `https://dpmis.punjab.gov.pk/sanatzar/`);
            bindIframeLoader('oldAgeHomeCard', 'programmesContent', `https://oah.punjab.gov.pk/division-dashboard/${window.currentDivision}`);
        }
        else if (page === "complaints") {
            document.getElementById("mainContent").innerHTML = `
                <h1 class="page-title">Calls & Complaints</h1>
                <div class="cards-grid" style="grid-template-columns: repeat(2, 1fr);">
                    <a class="card" href="#"><img src="{{ asset('images/callcenter.jpeg') }}" alt="Call Handled"><span>Call Handled Complaints</span></a>
                    <a class="card" href="#"><img src="{{ asset('images/complaint.jpeg') }}" alt="CCC Stats"><span>Complaints & CCC Stats</span></a>
                </div>
            `;
        }

        if (el) setActiveSidebar(el);
    }
</script>
<script>
window.addEventListener("message", (event) => {

    const allowedOrigins = [
         "https://cmp.punjab.gov.pk",
        "https://sh.punjab.gov.pk",
        "https://ch.punjab.gov.pk",
        "https://oah.punjab.gov.pk",
        "https://dpmis.punjab.gov.pk",
        "https://bm.punjab.gov.pk"
    ];

    if (!allowedOrigins.includes(event.origin)) return;

    if (event.data?.iframeHeight) {
        const iframe = document.getElementById("dynamicIframe");
        if (iframe) {
            iframe.style.height = event.data.iframeHeight + "px";
        }
    }
});
</script>

@endsection
