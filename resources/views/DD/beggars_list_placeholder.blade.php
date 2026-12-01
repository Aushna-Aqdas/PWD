@extends('frontside.layouts.app_no_sidebar')
@section('style')
    <style>
        .ab-list-wrap {
            min-height: calc(100vh - 120px);
            display: flex;
            flex-direction: column;
            width: 100%;
            background: linear-gradient(135deg, #6286c2 0%, #3b5998 100%);
        }

        .ab-list-inner {
            flex: 1;
            padding: 2rem 1rem;
            width: 100%;
        }

        .ab-list-panel {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            max-width: 720px;
            margin: 0 auto;
            padding: 2rem;
            border-top: 4px solid #0E3E65;
        }

        .ab-list-panel h1 {
            font-size: 1.5rem;
            color: #0E3E65;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .ab-list-panel p {
            color: #333;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .ab-back-link {
            display: inline-block;
            color: #0E3E65;
            font-weight: 600;
            text-decoration: none;
        }

        .ab-back-link:hover {
            text-decoration: underline;
            color: #0E3E65;
        }

        .ab-footer-strip {
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            padding: 1.25rem;
            text-align: center;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1.25rem;
            flex-wrap: wrap;
            border-top: 3px solid #0E3E65;
            margin-top: auto;
        }

        .ab-footer-strip .footer-logo-ab {
            transition: transform 0.3s ease;
        }

        .ab-footer-strip .footer-logo-ab:hover {
            transform: scale(1.08);
        }
    </style>
@endsection
@section('content')
    <div class="ab-list-wrap">
        <div class="ab-list-inner container">
            <div class="ab-list-panel">
                <h1><i class="fas fa-list-ul mr-2" style="color: #0E3E65;"></i>Beggars list</h1>
                <p>District-wise listing will be available here once the API is connected. This page is a placeholder
                    for the next implementation stage.</p>
                <a href="{{ route('dd.antiBeggars.dashboard') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            </div>
        </div>
        <div class="ab-footer-strip">
            <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" class="footer-logo-ab"
                alt="PITB" />
            <small style="margin-top: 0; display: inline-block; color: #0E3E65;"><b>A Project of Government of
                    Punjab</b></small>
            <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" class="footer-logo-ab"
                alt="Social Welfare" />
        </div>
    </div>
@endsection
