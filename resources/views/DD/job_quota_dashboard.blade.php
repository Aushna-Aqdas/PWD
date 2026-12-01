@extends('layouts.app') {{-- Apne layout ke mutabiq change karein --}}

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Poppins', sans-serif; background-color: #f8f9fc; }
    
    /* Top Header */
    .dd-header {
        background-color: #1e3a8a;
        background-image: radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 20%), 
                          radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 20%);
        color: white;
        padding: 30px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 4px solid #3b82f6;
    }
    
    .header-title-area { display: flex; align-items: center; gap: 20px; }
    .icon-box { background: rgba(255,255,255,0.1); padding: 15px; border-radius: 12px; font-size: 24px; color: #93c5fd; }
    .header-title-area h2 { margin: 0; font-weight: 700; font-size: 26px; }
    .header-title-area p { margin: 0; color: #bfdbfe; font-size: 14px; }
    
    .header-buttons .btn { border-radius: 25px; padding: 8px 20px; font-size: 14px; font-weight: 600; margin-left: 10px; }
    .btn-general { background-color: #3b82f6; color: white; border: none; }
    .btn-mkb { border: 1px solid #93c5fd; color: white; background: transparent; }
   
    /* Top Stats Boxes */
    .top-stats-wrapper { max-width: 1000px; margin: 0 auto 30px; display: flex; gap: 20px; margin-top: 30px; }
    .top-stat-box { flex: 1; background: white; border-radius: 12px; padding: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.03); display: flex; align-items: center; gap: 15px; }
    .top-stat-icon { width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .top-stat-info h6 { margin: 0; color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; }
    .top-stat-info h3 { margin: 0; font-size: 24px; font-weight: 800; color: #1e293b; }

    /* Main Title */
    .section-title { font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 25px; }
    .section-title::after { content: ''; display: block; width: 50px; height: 3px; background: #3b82f6; margin-top: 8px; border-radius: 2px; }
    
    /* Cards */
    .dash-card {
        background: white; border-radius: 12px; padding: 30px 25px; border: 1px solid #f1f5f9;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03); transition: all 0.3s ease;
        height: 100%; display: flex; flex-direction: column;
    }
    .dash-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
    
    .card-icon { width: 55px; height: 55px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: white; margin-bottom: 20px; }
    .icon-blue { background-color: #3b82f6; }
    .icon-teal { background-color: #14b8a6; }
    .icon-green { background-color: #22c55e; }
    
    .dash-card h4 { font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 10px; }
    .dash-card p { color: #64748b; font-size: 14px; margin-bottom: 25px; flex-grow: 1; line-height: 1.6; }
    
    .card-value { font-size: 36px; font-weight: 800; color: #0f172a; margin-bottom: 20px; }
    
    .btn-card { border-radius: 8px; padding: 10px 20px; font-weight: 600; font-size: 14px; color: white; text-decoration: none; display: inline-flex; align-items: center; justify-content: space-between; border: none; align-self: flex-start; min-width: 150px; transition: opacity 0.2s; }
    .btn-card:hover { color: white; opacity: 0.9; }
    .bg-blue { background-color: #3b82f6; }
    .bg-teal { background-color: #14b8a6; }
    .bg-green { background-color: #22c55e; }
</style>

<!-- Top Header -->
<div class="dd-header">
    <div class="header-title-area">
        <div class="icon-box"><i class="fas fa-tachometer-alt"></i></div>
        <div>
            <h2>Deputy Director Dashboard</h2>
            <p>Centralized Management & Oversight Portal</p>
        </div>
    </div>
</div>

<div class="container pb-5">

    <!-- TOP STATS -->
    <div class="top-stats-wrapper">
        <!-- Stat 1 -->
        <div class="top-stat-box">
            <div class="top-stat-icon" style="background: #eff6ff; color: #3b82f6;"><i class="fas fa-eye"></i></div>
            <div class="top-stat-info">
                <h6>Total Certified VIP PWDs</h6>
                <h3>{{ $data->total_visual_impaired ?? 0 }}</h3>
            </div>
        </div>
        <!-- Stat 2 -->
        <div class="top-stat-box">
            <div class="top-stat-icon" style="background: #f0fdf4; color: #22c55e;"><i class="fas fa-check-double"></i></div>
            <div class="top-stat-info">
                <h6>VIP PWDs Fit to Work</h6>
                <h3>{{ $data->total_fit_to_work ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <!-- Main Title -->
    <div class="section-title">Applications Overview</div>

    <!-- Cards Grid -->
    <div class="row g-4">
        
        <!-- Card 1: VIP PWDs (Fit to Work Count) -->
        <div class="col-lg-4 col-md-6">
            <div class="dash-card">
                <div class="card-icon icon-blue"><i class="fas fa-user-check"></i></div>
                <h4>VIP PWD Applications</h4>
                <p>Certified Visually Impaired PWDs who are Fit to Work.</p>
                
                <div class="card-value">{{ $data->total_fit_to_work ?? 0 }}</div>
                
                <a href="{{ route('DD.vip.applications.list') }}" class="btn-card bg-blue">View Details <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <!-- Card 2: Assigned -->
        <div class="col-lg-4 col-md-6">
            <div class="dash-card">
                <div class="card-icon icon-teal"><i class="fas fa-clipboard-list"></i></div>
                <h4>Assigned for Verification</h4>
                <p>VIP applications assigned to Assistant Directors (ADs).</p>
                
<div class="card-value">
    {{ $assignedVipCount ?? 0 }}
</div>                
                <a href="{{ route('DD.vipAssignedApplications') }}" class="btn-card bg-teal">View Details <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <!-- Card 3: Verified -->
        <div class="col-lg-4 col-md-6">
            <div class="dash-card">
                <div class="card-icon icon-green"><i class="fas fa-check-circle"></i></div>
                <h4>Verified by AD</h4>
                <p>VIP applications approved and verified.</p>
                
<div class="card-value">
    {{ $verifiedVipCount ?? 0 }}
</div>                
                <a href="#" class="btn-card bg-green">View Details <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

    </div>
</div>
@endsection