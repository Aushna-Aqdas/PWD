@extends('frontside.layouts.app')

@section('style')
    <style>
        .temp-dashboard-wrap {
            margin-left: 170px;
            margin-top: 24px;
        }

        .temp-dashboard-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 32px 28px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .temp-dashboard-title {
            color: #1f2937;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .temp-dashboard-text {
            color: #4b5563;
            font-size: 16px;
            margin-bottom: 0;
        }

        .temp-dashboard-badge {
            display: inline-block;
            background: #fff3cd;
            color: #8a6d3b;
            border: 1px solid #faebcc;
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        @media only screen and (max-width: 991px) {
            .temp-dashboard-wrap {
                margin-left: 15px;
                margin-right: 15px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container temp-dashboard-wrap">
        <div class="temp-dashboard-card">
            <span class="temp-dashboard-badge">Temporarily Disabled</span>
            <h1 class="temp-dashboard-title">PWD Dashboard</h1>
            <p class="temp-dashboard-text">
                This dashboard is temporarily under maintenance.
            </p>
        </div>
    </div>
@endsection
