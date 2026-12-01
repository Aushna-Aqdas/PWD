@extends('layouts.app')

@section('content')

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    html, body {
        margin: 0;
        padding: 0;
        background: #f4f7f6 !important;
        font-family: 'Inter', sans-serif;
    }
    
    .quota-dashboard {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 40px 20px;
        min-height: calc(100vh - 80px);
        box-sizing: border-box;
    }

    .quota-dashboard * {
        box-sizing: border-box;
    }

    /* Header */
    .quota-header {
        background: linear-gradient(135deg, #ffffff 0%, #f9fbfc 100%);
        border: 1px solid #146b45;
        border-radius: 20px;
        padding: 30px 40px;
        margin-bottom: 40px;
        box-shadow: 0 4px 20px rgba(20, 40, 60, 0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .quota-header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .quota-header-icon {
        width: 65px;
        height: 65px;
        min-width: 65px;
        border-radius: 18px;
        background: #e7f2ec;
        color: #146b45;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .quota-header h2 {
        color: #172b3a;
        font-size: 28px;
        font-weight: 800;
        margin: 0 0 5px;
        letter-spacing: -0.5px;
    }

    .quota-header p {
        color: #718096;
        font-size: 15px;
        margin: 0;
    }

    .quota-header-label {
        background: #edf5f0;
        color: #146b45;
        padding: 10px 20px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Section heading */
    .quota-section-heading {
        margin: 0 0 25px;
    }

    .quota-section-heading h4 {
        font-size: 20px;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 5px;
    }

    .quota-section-heading p {
        color: #718096;
        font-size: 14px;
        margin: 0;
    }

    /* Cards */
    .quota-tile {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 380px;
        padding: 35px;
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 24px;
        box-shadow: 0 8px 30px rgba(20, 40, 60, 0.06);
        text-decoration: none !important;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .quota-tile:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(20, 40, 60, 0.12);
    }

    .quota-tile::after {
        content: '';
        position: absolute;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        right: -100px;
        bottom: -120px;
        opacity: .6;
        transition: transform .4s ease;
        pointer-events: none;
    }

    .quota-tile:hover::after {
        transform: scale(1.1);
    }

    /* Private card */
    .private-tile {
        border-top: 6px solid #146b45;
    }
    .private-tile::after {
        background: radial-gradient(circle, #e4f3ea 0%, #ffffff 70%);
    }
    .private-tile .tile-icon {
        background: #e4f3ea;
        color: #146b45;
    }
    .private-tile .tile-button {
        background: #146b45;
        color: #fff;
    }

    /* Public card */
    .public-tile {
        border-top: 6px solid #d99b00;
    }
    .public-tile::after {
        background: radial-gradient(circle, #fff2cf 0%, #ffffff 70%);
    }
    .public-tile .tile-icon {
        background: #fff2cf;
        color: #a87500;
    }
    .public-tile .tile-button {
        background: #f2b705;
        color: #172b3a;
    }

    .tile-icon {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin-bottom: 25px;
        position: relative;
        z-index: 1;
    }

    .tile-content {
        position: relative;
        z-index: 1;
        flex: 1;
    }

    .tile-content h3 {
        font-size: 24px;
        font-weight: 800;
        color: #172b3a;
        margin: 0 0 15px;
    }

    .tile-content p {
        font-size: 15px;
        line-height: 1.7;
        color: #4a5568;
        margin-bottom: 25px;
    }

    .tile-features {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 30px;
    }

    .tile-feature {
        background: #f7fafc;
        border: 1px solid #e2e8f0;
        padding: 8px 14px;
        border-radius: 10px;
        color: #4a5568;
        font-size: 12px;
        font-weight: 600;
    }

    .tile-button {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        position: relative;
        z-index: 1;
        transition: all .2s ease;
    }

    .quota-tile:hover .tile-button i {
        transform: translateX(6px);
    }

    /* Quick Stats Section (Yeh naya add kiya hai taake page bhara hua lagay) */
    .quick-stats-wrapper {
        margin-top: 50px;
        border-top: 1px solid #e2e8f0;
        padding-top: 40px;
    }
    
    .stat-card {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 16px;
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        height: 100%;
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }
    
    .stat-details h5 {
        margin: 0 0 5px;
        color: #718096;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .stat-details h3 {
        margin: 0;
        color: #1a202c;
        font-size: 26px;
        font-weight: 800;
    }

    @media(max-width: 767px) {
        .quota-dashboard { padding: 20px 15px; }
        .quota-header { padding: 20px; flex-direction: column; text-align: center; gap: 15px; }
        .quota-header-left { flex-direction: column; }
        .quota-header-label { display: none; }
        .quota-tile { padding: 25px; min-height: 320px; }
    }
</style>

<div class="quota-dashboard">

    {{-- Page Header --}}
    <div class="quota-header">
        <div class="quota-header-left">
            <div class="quota-header-icon">
                <i class="fas fa-chart-pie"></i>
            </div>
            <div>
                <h2>3% Job Quota Dashboard</h2>
                <p>Punjab Disability Employment Quota Monitoring System</p>
            </div>
        </div>
        <div class="quota-header-label">
            <i class="fas fa-wheelchair mr-1"></i> Employment Quota
        </div>
    </div>

    {{-- Selection Heading --}}
    <div class="quota-section-heading">
        <h4>Select Department Category</h4>
        <p>Choose a category below to access its detailed dashboard, reports, and quota records.</p>
    </div>

    {{-- Dashboard Cards --}}
    <div class="row g-4">

        {{-- Private Departments --}}
        <div class="col-lg-6 col-md-6">
            <a href="{{ route('JobQuota.dashboard') }}" target="_blank" rel="noopener noreferrer" class="quota-tile private-tile">
                <div class="tile-icon"><i class="fas fa-building"></i></div>
                <div class="tile-content">
                    <h3>Private Departments</h3>
                    <p>Access private establishment employment records, 3% quota compliance, enrollment statistics, and disability employment information.</p>
                    <div class="tile-features">
                        <span class="tile-feature"><i class="fas fa-chart-bar mr-1"></i> Statistics</span>
                        <span class="tile-feature"><i class="fas fa-users mr-1"></i> Employees</span>
                        <span class="tile-feature"><i class="fas fa-check-circle mr-1"></i> Compliance</span>
                    </div>
                </div>
                <div class="tile-button">
                    <span>View Private Dashboard</span>
                    <i class="fas fa-arrow-right"></i>
                </div>
            </a>
        </div>

        {{-- Public Departments --}}
        <div class="col-lg-6 col-md-6">
            <a href="{{ route('jobqouta') }}" target="_blank" rel="noopener noreferrer" class="quota-tile public-tile">
                <div class="tile-icon"><i class="fas fa-landmark"></i></div>
                <div class="tile-content">
                    <h3>Public Departments</h3>
                    <p>Access government department quota reports, sanctioned positions, vacant posts, recruitment information, and PWD employment records.</p>
                    <div class="tile-features">
                        <span class="tile-feature"><i class="fas fa-sitemap mr-1"></i> Departments</span>
                        <span class="tile-feature"><i class="fas fa-briefcase mr-1"></i> Job Posts</span>
                        <span class="tile-feature"><i class="fas fa-wheelchair mr-1"></i> 3% Quota</span>
                    </div>
                </div>
                <div class="tile-button">
                    <span>View Public Dashboard</span>
                    <i class="fas fa-arrow-right"></i>
                </div>
            </a>
        </div>

    </div>

</div>

@endsection