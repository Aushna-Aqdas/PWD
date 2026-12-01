@extends('layouts.app')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
   
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        background-color: #eef1f5; 
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }

    /* Layout Wrapper */
    .app-layout {
        display: flex;
        min-height: 100vh;
    }

    .modern-sidebar {
        width: 260px;
        background: rgb(29, 64, 99); 
        color: #fff;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        box-shadow: 4px 0 15px rgba(0,0,0,0.05);
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
    }

    .sidebar-brand {
        padding: 24px 20px;
        font-size: 20px;
        font-weight: 800;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-brand i {
        color: #10b981;
    }

    .sidebar-menu {
        padding: 20px 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .sidebar-menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        color: #94a3b8;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        border-radius: 12px;
        transition: all 0.2s ease;
    }

    .sidebar-menu a:hover, 
    .sidebar-menu a.active {
        background: rgba(16, 185, 129, 0.1); 
        color: #10b981;
    }

    .sidebar-menu a i {
        font-size: 18px;
        width: 24px;
        text-align: center;
    }

    /* Main Content Area */
    .main-content {
        flex-grow: 1;
        padding: 40px;
        width: calc(100% - 260px); 
    }

    /* Page Header */
    .page-header {
        margin-bottom: 30px;
    }
    .page-header h2 {
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .page-header i {
        color: #10b981; 
    }

    /* Pastel Cards */
    .stat-card { 
        border-radius: 20px; 
        padding: 24px; 
        display: flex; 
        align-items: center; 
        justify-content: space-between; 
        margin-bottom: 24px; 
        box-shadow: 0 4px 16px rgba(13,27,42,0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid rgba(0,0,0,0.04);
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(13,27,42,0.08);
    }

    .stat-card .card-content {
        position: relative;
        z-index: 2;
    }

    .stat-card h3 { 
        margin: 0; 
        font-size: 38px; 
        font-weight: 900; 
        letter-spacing: -0.04em;
        line-height: 1;
    }
    
    .stat-card p { 
        margin: 0 0 8px 0; 
        font-size: 13px; 
        font-weight: 700; 
        text-transform: uppercase;
        letter-spacing: 0.05em;
        opacity: 0.8;
    }
    
    .stat-card i { 
        font-size: 54px; 
        opacity: 0.15; 
        position: absolute;
        right: 20px;
        bottom: 20px;
        z-index: 1;
    }

    /* Card Colors (Pastel Theme) */
    .card-blue { background: #f0f7ff; border-color: #d0e3ff; }
    .card-blue h3, .card-blue p, .card-blue i { color: #1a5fb4; }

    .card-green { background: #f0fdf4; border-color: #d1f2dc; }
    .card-green h3, .card-green p, .card-green i { color: #146b45; }

    .card-yellow { background: #fffbeb; border-color: #fef08a; }
    .card-yellow h3, .card-yellow p, .card-yellow i { color: #b45309; }

    .card-red { background: #fef2f2; border-color: #fecaca; }
    .card-red h3, .card-red p, .card-red i { color: #b91c1c; }

    .card-grey { background: #f8fafc; border-color: #e2e8f0; }
    .card-grey h3, .card-grey p, .card-grey i { color: #475569; }

    .card-cyan { background: #f0fdfa; border-color: #ccfbf1; }
    .card-cyan h3, .card-cyan p, .card-cyan i { color: #0f766e; }

    .card-purple { background: #f9f5ff; border-color: #e9d8fd; }
    .card-purple h3, .card-purple p, .card-purple i { color: #7b2a99; }

    /* Responsive */
    @media (max-width: 991px) {
        .app-layout { flex-direction: column; }
        .modern-sidebar { width: 100%; height: auto; position: relative; }
        .main-content { width: 100%; padding: 20px; }
    }
</style>

<div class="app-layout">
    
    <div class="modern-sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-wheelchair"></i>
            PWD Portal
        </div>
        
        <div class="sidebar-menu">
            <a href="{{ route('JobQuota.establishments.all') }}" class="active">
                <i class="fas fa-building"></i>
                All Establishments
            </a>
            
        </div>
    </div>

    <div class="main-content">
        
        <div class="page-header">
            <h2><i class="fas fa-list-alt"></i> All Private Department Enrollments</h2>
        </div>

        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card card-blue">
                    <div class="card-content">
                        <p>Total Enrollments</p>
                        <h3>{{ $stats['total'] }}</h3>
                    </div>
                    <i class="fas fa-building"></i>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card card-green">
                    <div class="card-content">
                        <p>Compliant</p>
                        <h3>{{ $stats['green'] }}</h3>
                    </div>
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card card-yellow">
                    <div class="card-content">
                        <p>Partial</p>
                        <h3>{{ $stats['yellow'] }}</h3>
                    </div>
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card card-red">
                    <div class="card-content">
                        <p>Non-Compliant</p>
                        <h3>{{ $stats['red'] }}</h3>
                    </div>
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-4 col-md-6">
                <div class="stat-card card-grey">
                    <div class="card-content">
                        <p>Pending Status</p>
                        <h3>{{ $stats['pending'] }}</h3>
                    </div>
                    <i class="fas fa-clock"></i>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="stat-card card-cyan">
                    <div class="card-content">
                        <p>Total Employees Surveyed</p>
                        <h3>{{ number_format($stats['total_employees']) }}</h3>
                    </div>
                    <i class="fas fa-users"></i>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="stat-card card-purple">
                    <div class="card-content">
                        <p>Total PWDs Employed</p>
                        <h3>{{ number_format($stats['total_pwds']) }}</h3>
                    </div>
                    <i class="fas fa-wheelchair"></i>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection