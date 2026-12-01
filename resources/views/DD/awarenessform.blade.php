<x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @section('content')
                    <head>
                        <meta charset="UTF-8" />
                        <!-- Ensure CSRF meta is inside the head for AJAX -->
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <title>Awareness Form - Deputy Director</title>
                        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
                        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
                        <style>
                            /* Layout */
                            .app-layout-container {
                                background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                                min-height: 100vh;
                                display: flex;
                                flex-direction: column;
                            }

                            .main-content {
                                padding: 30px 15px;
                                width: 100%;
                                flex-grow: 1;
                                display: flex;
                                justify-content: center;
                                align-items: flex-start;
                            }

                            /* Card styling */
                            .card {
                                background: linear-gradient(145deg, #ffffff, #f8fbff);
                                border-radius: 20px;
                                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
                                width: 100%;
                                max-width: 1400px;
                                margin: 0 auto;
                                border: none;
                            }

                            .card-body {
                                padding: 35px;
                            }

                            .card-title {
                                color: #0E3E65;
                                font-size: 1.75rem;
                                font-weight: 600;
                                margin-bottom: 30px;
                                text-align: left;
                                border-bottom: 3px solid #4a7bcb;
                                padding-bottom: 15px;
                                display: inline-block;
                            }

                            /* Alert Styling */
                            .alert-success {
                                background: linear-gradient(to right, #d4edda, #c3e6cb);
                                border-color: #c3e6cb;
                                color: #155724;
                                border-radius: 12px;
                                padding: 15px 20px;
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                                margin-bottom: 25px;
                                border-left: 4px solid #28a745;
                            }

                            /* Footer */
                            .footer {
                                background: linear-gradient(to right, #f0f4f8, #e6f0fa);
                                padding: 25px 20px;
                                text-align: center;
                                width: 100%;
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                gap: 20px;
                                direction: rtl;
                                margin-top: auto;
                                box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.08);
                                border-top: 2px solid #d1e0f0;
                            }

                            .footer img {
                                filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
                            }

                            .footer small {
                                color: #0E3E65;
                                font-weight: 600;
                                font-size: 14px;
                            }

                            /* Original form styles */
                            * {
                                margin: 0;
                                padding: 0;
                                box-sizing: border-box;
                            }

                            .form-container {
                                background: linear-gradient(135deg, #0E3E65 0%, #1a5490 50%, #2a498a 100%);
                                min-height: 100vh;
                                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                padding: 50px 20px;
                                color: #333;
                                position: relative;
                                overflow-x: hidden;
                                border-radius: 20px;
                            }

                            /* Decorative background elements */
                            .form-container::before {
                                content: '';
                                position: fixed;
                                top: -50%;
                                right: -10%;
                                width: 600px;
                                height: 600px;
                                background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
                                border-radius: 50%;
                                z-index: 0;
                            }

                            .form-container::after {
                                content: '';
                                position: fixed;
                                bottom: -30%;
                                left: -10%;
                                width: 500px;
                                height: 500px;
                                background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
                                border-radius: 50%;
                                z-index: 0;
                            }

                            .container {
                                max-width: 950px;
                                margin: 0 auto;
                                position: relative;
                                z-index: 1;
                            }

                            .back-button {
                                background: rgba(255, 255, 255, 0.18);
                                color: white;
                                border: 1.5px solid rgba(255, 255, 255, 0.35);
                                padding: 12px 28px;
                                border-radius: 12px;
                                margin-bottom: 30px;
                                cursor: pointer;
                                font-size: 14px;
                                font-weight: 600;
                                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                                backdrop-filter: blur(15px);
                                display: inline-flex;
                                align-items: center;
                                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
                            }

                            .back-button:hover {
                                background: rgba(255, 255, 255, 0.28);
                                transform: translateX(-5px);
                                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
                            }

                            .back-button i {
                                margin-right: 10px;
                                font-size: 14px;
                            }

                            .header {
                                text-align: center;
                                margin-bottom: 40px;
                                padding: 0;
                                animation: fadeInDown 0.8s ease-out;
                            }

                            @keyframes fadeInDown {
                                from {
                                    opacity: 0;
                                    transform: translateY(-30px);
                                }
                                to {
                                    opacity: 1;
                                    transform: translateY(0);
                                }
                            }

                            .header-icon {
                                width: 60px;
                                height: 60px;
                                background: rgba(255, 255, 255, 0.15);
                                border-radius: 16px;
                                display: inline-flex;
                                align-items: center;
                                justify-content: center;
                                margin-bottom: 18px;
                                backdrop-filter: blur(10px);
                                border: 2px solid rgba(255, 255, 255, 0.2);
                                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
                            }

                            .header-icon i {
                                font-size: 24px;
                                color: white;
                            }

                            .header h1 {
                                color: white;
                                font-weight: 700;
                                font-size: 32px;
                                margin-bottom: 12px;
                                letter-spacing: -0.8px;
                                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
                            }

                            .header p {
                                color: rgba(255, 255, 255, 0.9);
                                font-size: 15px;
                                font-weight: 400;
                                line-height: 1.6;
                            }

                            .form-card {
                                background: white;
                                border-radius: 24px;
                                box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35);
                                border: none;
                                overflow: hidden;
                                animation: fadeInUp 0.8s ease-out;
                                position: relative;
                            }

                            @keyframes fadeInUp {
                                from {
                                    opacity: 0;
                                    transform: translateY(30px);
                                }
                                to {
                                    opacity: 1;
                                    transform: translateY(0);
                                }
                            }

                            .form-card::before {
                                content: '';
                                position: absolute;
                                top: 0;
                                left: 0;
                                right: 0;
                                height: 6px;
                                background: linear-gradient(90deg, #0E3E65 0%, #1a5490 50%, #2a498a 100%);
                            }

                            .form-card-body {
                                padding: 55px 50px;
                            }

                            .section-title {
                                color: #0E3E65;
                                font-size: 18px;
                                font-weight: 700;
                                margin-bottom: 28px;
                                padding-bottom: 14px;
                                border-bottom: 3px solid #e8eef5;
                                letter-spacing: -0.4px;
                                display: flex;
                                align-items: center;
                                position: relative;
                            }

                            .section-title::before {
                                content: '';
                                width: 4px;
                                height: 24px;
                                background: linear-gradient(180deg, #0E3E65 0%, #1a5490 100%);
                                border-radius: 3px;
                                margin-right: 12px;
                            }

                            .section-title i {
                                margin-right: 10px;
                                font-size: 16px;
                                color: #1a5490;
                            }

                            .form-group {
                                margin-bottom: 28px;
                                position: relative;
                            }

                            .form-group label {
                                font-weight: 600;
                                color: #2c3e50;
                                margin-bottom: 10px;
                                font-size: 14px;
                                display: block;
                                letter-spacing: 0.2px;
                            }

                            .required::after {
                                content: " *";
                                color: #dc3545;
                                font-weight: 700;
                            }

                            .form-control {
                                border: 2px solid #e6ecf3;
                                border-radius: 12px;
                                padding: 14px 18px;
                                font-size: 15px;
                                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                                background: #fafbfc;
                                color: #333;
                                font-weight: 500;
                            }

                            .form-control:hover {
                                border-color: #d1dce6;
                            }

                            .form-control:focus {
                                border-color: #4a7bcb;
                                box-shadow: 0 0 0 5px rgba(74, 123, 203, 0.12);
                                background: white;
                                outline: none;
                                transform: translateY(-1px);
                            }

                            .form-control::placeholder {
                                color: #a8b5c4;
                                font-weight: 400;
                            }

                            select.form-control {
                                white-space: normal;
                                height: auto;
                                padding: 14px 18px;
                                line-height: 1.5;
                                appearance: none;
                                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%234a7bcb' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
                                background-repeat: no-repeat;
                                background-position: right 18px center;
                                padding-right: 45px;
                            }

                            select.form-control option {
                                white-space: pre-wrap;
                                word-wrap: break-word;
                                padding: 10px;
                            }

                            textarea.form-control {
                                resize: vertical;
                                min-height: 130px;
                                line-height: 1.7;
                            }

                            .input-group {
                                position: relative;
                            }

                            .input-group .form-control {
                                text-align: center;
                                font-size: 18px;
                                font-weight: 600;
                                color: #0E3E65;
                                padding: 14px 20px;
                            }

                            .input-icon {
                                position: absolute;
                                right: 18px;
                                top: 50%;
                                transform: translateY(-50%);
                                color: #a8b5c4;
                                pointer-events: none;
                                font-size: 18px;
                            }

                            .form-text {
                                font-size: 13px;
                                color: #718096;
                                margin-top: 8px;
                                font-weight: 500;
                            }

                            .file-upload-wrapper {
                                position: relative;
                            }

                            .file-upload {
                                border: 3px dashed #cbd5e0;
                                border-radius: 16px;
                                padding: 35px 24px;
                                text-align: center;
                                cursor: pointer;
                                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                                background: #fafbfc;
                                position: relative;
                                overflow: hidden;
                            }

                            .file-upload::before {
                                content: '';
                                position: absolute;
                                top: 0;
                                left: -100%;
                                width: 100%;
                                height: 100%;
                                background: linear-gradient(90deg, transparent, rgba(74, 123, 203, 0.1), transparent);
                                transition: left 0.5s;
                            }

                            .file-upload:hover::before {
                                left: 100%;
                            }

                            .file-upload:hover {
                                border-color: #4a7bcb;
                                background: #f7fafc;
                                transform: translateY(-3px);
                                box-shadow: 0 8px 20px rgba(74, 123, 203, 0.15);
                            }

                            .file-upload.dragging {
                                border-color: #4a7bcb;
                                background: #ebf4ff;
                                transform: scale(1.02);
                            }

                            .file-upload i {
                                font-size: 36px;
                                color: #4a7bcb;
                                margin-bottom: 14px;
                                display: block;
                            }

                            .file-upload p {
                                margin: 0;
                                color: #2d3748;
                                font-size: 14px;
                                font-weight: 600;
                            }

                            .file-upload .text-muted {
                                color: #718096 !important;
                                font-size: 13px;
                                margin-top: 6px;
                                font-weight: 400;
                            }

                            #file-info {
                                margin-top: 18px;
                            }

                            #file-info .alert {
                                border-radius: 12px;
                                border: 2px solid #d4edda;
                                background: linear-gradient(135deg, #e6f4f1 0%, #d4f1e8 100%);
                                color: #2d3748;
                                font-size: 14px;
                                padding: 14px 18px;
                                display: flex;
                                align-items: center;
                                justify-content: space-between;
                                box-shadow: 0 3px 10px rgba(16, 185, 129, 0.1);
                            }

                            #file-info .alert i {
                                color: #10b981;
                                margin-right: 12px;
                                font-size: 16px;
                            }

                            #file-info .close {
                                opacity: 0.6;
                                font-size: 26px;
                                font-weight: 300;
                                line-height: 1;
                                cursor: pointer;
                                transition: all 0.3s;
                                color: #718096;
                            }

                            #file-info .close:hover {
                                opacity: 1;
                                color: #dc3545;
                                transform: scale(1.2);
                            }

                            .form-actions {
                                margin-top: 45px;
                                padding-top: 35px;
                                border-top: 3px solid #e8eef5;
                                display: flex;
                                justify-content: flex-end;
                                gap: 18px;
                            }

                            .btn-cancel {
                                background: white;
                                color: #4a5568;
                                border: 2px solid #e2e8f0;
                                padding: 13px 32px;
                                border-radius: 12px;
                                font-weight: 600;
                                font-size: 14px;
                                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                                cursor: pointer;
                                display: inline-flex;
                                align-items: center;
                            }

                            .btn-cancel:hover {
                                background: #f7fafc;
                                border-color: #cbd5e0;
                                color: #2d3748;
                                transform: translateY(-2px);
                                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                            }

                            .btn-submit {
                                background: linear-gradient(135deg, #0E3E65 0%, #1a5490 100%);
                                color: white;
                                border: none;
                                padding: 13px 36px;
                                border-radius: 12px;
                                font-weight: 600;
                                font-size: 14px;
                                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                                cursor: pointer;
                                box-shadow: 0 6px 18px rgba(14, 62, 101, 0.35);
                                display: inline-flex;
                                align-items: center;
                                position: relative;
                                overflow: hidden;
                            }

                            .btn-submit::before {
                                content: '';
                                position: absolute;
                                top: 50%;
                                left: 50%;
                                width: 0;
                                height: 0;
                                border-radius: 50%;
                                background: rgba(255, 255, 255, 0.2);
                                transform: translate(-50%, -50%);
                                transition: width 0.6s, height 0.6s;
                            }

                            .btn-submit:hover::before {
                                width: 300px;
                                height: 300px;
                            }

                            .btn-submit:hover {
                                background: linear-gradient(135deg, #1a5490 0%, #0E3E65 100%);
                                transform: translateY(-3px);
                                box-shadow: 0 10px 30px rgba(14, 62, 101, 0.45);
                            }

                            .btn-submit:active {
                                transform: translateY(-1px);
                            }

                            .btn-submit:disabled {
                                opacity: 0.7;
                                cursor: not-allowed;
                                transform: none;
                            }

                            .btn-submit i, .btn-cancel i {
                                margin-right: 8px;
                                font-size: 14px;
                            }

                            .row {
                                margin-left: -14px;
                                margin-right: -14px;
                            }

                            .row > [class*="col-"] {
                                padding-left: 14px;
                                padding-right: 14px;
                            }

                            .modal-content {
                                border-radius: 20px;
                                border: none;
                                box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35);
                            }

                            .modal-body {
                                padding: 50px !important;
                            }

                            .modal-body i.fa-check-circle {
                                font-size: 60px;
                                color: #10b981;
                                animation: scaleIn 0.5s ease-out;
                            }

                            @keyframes scaleIn {
                                from {
                                    transform: scale(0);
                                    opacity: 0;
                                }
                                to {
                                    transform: scale(1);
                                    opacity: 1;
                                }
                            }

                            .modal-title {
                                color: #1a202c;
                                font-weight: 700;
                                font-size: 24px;
                            }

                            .modal-body p {
                                color: #4a5568;
                                font-size: 15px;
                                line-height: 1.6;
                            }

                            .modal-body .btn {
                                padding: 13px 28px;
                                border-radius: 12px;
                                font-weight: 600;
                                font-size: 14px;
                                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                            }

                            .modal-body .btn-success {
                                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                                border: none;
                                box-shadow: 0 6px 18px rgba(16, 185, 129, 0.35);
                            }

                            .modal-body .btn-success:hover {
                                background: linear-gradient(135deg, #059669 0%, #047857 100%);
                                transform: translateY(-2px);
                                box-shadow: 0 8px 24px rgba(16, 185, 129, 0.45);
                            }

                            .modal-body .btn-outline-success {
                                color: #10b981;
                                border: 2px solid #10b981;
                                background: white;
                            }

                            .modal-body .btn-outline-success:hover {
                                background: #f0fdf4;
                                color: #059669;
                                border-color: #059669;
                                transform: translateY(-2px);
                            }

                            .error-message {
                                color: #dc3545;
                                font-size: 13px;
                                margin-top: 6px;
                                display: none;
                                font-weight: 600;
                            }

                            .form-control.is-invalid {
                                border-color: #dc3545;
                                animation: shake 0.4s;
                            }

                            @keyframes shake {
                                0%, 100% { transform: translateX(0); }
                                25% { transform: translateX(-5px); }
                                75% { transform: translateX(5px); }
                            }

                            /* Custom scrollbar */
                            ::-webkit-scrollbar {
                                width: 10px;
                            }

                            ::-webkit-scrollbar-track {
                                background: #f1f1f1;
                            }

                            ::-webkit-scrollbar-thumb {
                                background: linear-gradient(180deg, #0E3E65 0%, #1a5490 100%);
                                border-radius: 5px;
                            }

                            ::-webkit-scrollbar-thumb:hover {
                                background: linear-gradient(180deg, #1a5490 0%, #0E3E65 100%);
                            }

                            @media (max-width: 768px) {
                                .form-container {
                                    padding: 30px 16px;
                                }

                                .form-card-body {
                                    padding: 40px 28px;
                                }

                                .header h1 {
                                    font-size: 26px;
                                }

                                .header p {
                                    font-size: 14px;
                                }

                                .header-icon {
                                    width: 50px;
                                    height: 50px;
                                }

                                .header-icon i {
                                    font-size: 20px;
                                }

                                .section-title {
                                    font-size: 16px;
                                }

                                .section-title i {
                                    font-size: 14px;
                                }

                                .form-actions {
                                    flex-direction: column-reverse;
                                }

                                .form-actions button {
                                    width: 100%;
                                    justify-content: center;
                                }

                                .modal-body {
                                    padding: 40px 28px !important;
                                }

                                .modal-body .d-flex {
                                    flex-direction: column;
                                    gap: 14px;
                                }

                                .modal-body .btn {
                                    width: 100%;
                                    margin: 0 !important;
                                }
                            }

                            @media (max-width: 576px) {
                                .back-button {
                                    padding: 11px 22px;
                                    font-size: 13px;
                                }

                                .form-card-body {
                                    padding: 35px 22px;
                                }

                                .section-title {
                                    font-size: 15px;
                                }

                                .form-group label {
                                    font-size: 13px;
                                }

                                .form-control {
                                    font-size: 14px;
                                    padding: 12px 16px;
                                }
                            }
                        </style>
                    </head>

                    <body>
                        <div class="app-layout-container d-flex flex-column min-vh-100">
                            <div class="main-content flex-grow-1">
                                <div class="row justify-content-center" style="margin: 0;">
                                    <div class="col-12" style="max-width: 1400px;">
                                        @if (session('message'))
                                            <div class="alert alert-success">
                                                <i class="fa fa-check-circle" style="margin-right: 8px;"></i>
                                                {{ session('message') }}
                                            </div>
                                        @endif

                                        <div class="form-container">
                                            <div class="container">
                                                <button class="back-button" onclick="window.history.back()">
                                                    <i class="fa fa-arrow-left"></i> Back to Dashboard
                                                </button>

                                                <div class="header">
                                                    <h1>Awareness Program Registration</h1>
                                                    <p>Create and manage awareness programs with detailed information</p>
                                                </div>

                                                <div class="form-card">
                                                    <div class="form-card-body">
                                                        <form id="awarenessForm" action="{{ route('saveAwarenessForm') }}" method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            <!-- Hidden district field required by controller validation -->
                                                            <input type="hidden" name="district" id="district" value="{{ old('district', auth()->user()->district ?? 1) }}">

                                                            <h3 class="section-title">
                                                                <i class="fa fa-info-circle"></i>
                                                                Program Details
                                                            </h3>

                                                            <div class="form-group">
                                                                <label for="title_of_awareness" class="required">Title of Awareness Program</label>
                                                                <input type="text"
                                                                       id="title_of_awareness"
                                                                       name="title_of_awareness"
                                                                       class="form-control"
                                                                       placeholder="Enter the title of the awareness program"
                                                                       required
                                                                       maxlength="255">
                                                                <div class="error-message" id="title_of_awareness_error"></div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="date_time" class="required">Date & Time</label>
                                                                        <input type="datetime-local"
                                                                               id="date_time"
                                                                               name="date_time"
                                                                               class="form-control"
                                                                               required>
                                                                        <div class="error-message" id="date_time_error"></div>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="no_of_participants" class="required">Number of Participants</label>
                                                                        <input type="number"
                                                                               id="no_of_participants"
                                                                               name="no_of_participants"
                                                                               class="form-control"
                                                                               placeholder="Enter number of participants"
                                                                               required
                                                                               min="1">
                                                                        <div class="error-message" id="no_of_participants_error"></div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h3 class="section-title">
                                                                <i class="fa fa-list-alt"></i>
                                                                Agenda
                                                            </h3>

                                                            <div class="form-group">
                                                                <label for="agenda" class="required">Agenda Details</label>
                                                                <textarea id="agenda"
                                                                          name="agenda"
                                                                          class="form-control"
                                                                          placeholder="Describe the agenda of the awareness program in detail..."
                                                                          required
                                                                          maxlength="255"></textarea>
                                                                <small class="form-text"><i class="fa fa-info-circle"></i> Maximum 255 characters</small>
                                                                <div class="error-message" id="agenda_error"></div>
                                                            </div>

                                                            <h3 class="section-title">
                                                                <i class="fa fa-bullseye"></i>
                                                                Objectives
                                                            </h3>

                                                            <div class="form-group">
                                                                <label for="objectives" class="required">Program Objectives</label>
                                                                <textarea id="objectives"
                                                                          name="objectives"
                                                                          class="form-control"
                                                                          placeholder="Describe the objectives of the awareness program in detail..."
                                                                          required
                                                                          maxlength="255"></textarea>
                                                                <small class="form-text"><i class="fa fa-info-circle"></i> Maximum 255 characters</small>
                                                                <div class="error-message" id="objectives_error"></div>
                                                            </div>

                                                            <h3 class="section-title">
                                                                <i class="fa fa-cog"></i>
                                                                Additional Information
                                                            </h3>

                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="departments" class="required">Department</label>
                                                                        <select id="departments" name="departments" class="form-control" required>
                                                                            <option value="">Select Department</option>
                                                                        </select>
                                                                        <div class="error-message" id="departments_error"></div>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="walk_away" class="required">Walk Away Beggars</label>
                                                                        <input type="number" 
                                                                               id="walk_away" 
                                                                               name="walk_away" 
                                                                               class="form-control"
                                                                               placeholder="Enter number of walk away beggars"
                                                                               required
                                                                               min="1">
                                                                       <div class="error-message" id="walk_away_error"></div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h3 class="section-title">
                                                                <i class="fa fa-paperclip"></i>
                                                                Attachment (Optional)
                                                            </h3>

                                                            <div class="form-group">
                                                                <div class="file-upload-wrapper">
                                                                    <div class="file-upload" onclick="document.getElementById('attachment').click()">
                                                                        <i class="fa fa-cloud-upload"></i>
                                                                        <p>Click to upload file or drag and drop</p>
                                                                        <p class="text-muted">PDF, DOC, DOCX, JPG, PNG (Max: 5MB)</p>
                                                                        <input type="file"
                                                                               id="attachment"
                                                                               name="attachment"
                                                                               class="d-none"
                                                                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                                    </div>
                                                                    <div id="file-info"></div>
                                                                </div>
                                                            </div>

                                                            <div class="form-actions">
                                                                <button type="button" class="btn-cancel" onclick="window.history.back()">
                                                                    <i class="fa fa-times"></i> Cancel
                                                                </button>
                                                                <button type="submit" class="btn-submit">
                                                                    <i class="fa fa-save"></i> Create Awareness Program
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-body text-center">
                                                        <div class="mb-4">
                                                            <i class="fa fa-check-circle"></i>
                                                        </div>
                                                        <h4 class="modal-title mb-3">Success!</h4>
                                                        <p class="mb-4">Awareness program has been created successfully.</p>
                                                        <div class="d-flex justify-content-center">
                                                            <button type="button" class="btn btn-success mr-3" onclick="goToDashboard()">
                                                                <i class="fa fa-dashboard"></i> Go to Dashboard
                                                            </button>
                                                            <button type="button" class="btn btn-outline-success" onclick="resetForm()">
                                                                <i class="fa fa-plus"></i> Create Another
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer from Code 1 -->
                            <div class="footer">
                                <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB Logo" />
                                <small><b>A Project of Government of Punjab</b></small>
                                <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" alt="SWD Logo" />
                            </div>
                        </div>

                        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
                        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
                        <script>
                            $(document).ready(function() {
                                // Get CSRF token from meta tag
                                $.ajaxSetup({
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    }
                                });

                                // Set min date to today
                                const today = new Date().toISOString().slice(0, 16);
                                $('#date_time').attr('min', today);

                                // File upload handling
                                $('#attachment').change(function(e) {
                                    if (this.files.length > 0) {
                                        const file = this.files[0];
                                        const fileSize = (file.size / 1024 / 1024).toFixed(2);
                                        const fileName = file.name;

                                        if (fileSize > 5) {
                                            alert('File size exceeds 5MB limit');
                                            $(this).val('');
                                            $('#file-info').html('');
                                            return;
                                        }

                                        $('#file-info').html(`
                                            <div class="alert p-2">
                                                <span><i class="fa fa-file"></i> ${fileName} (${fileSize} MB)</span>
                                                <button type="button" class="close" onclick="clearFile()">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                        `);
                                    }
                                });

                                // Form submission
                                $('#awarenessForm').submit(function(e) {
                                    e.preventDefault();

                                    // Debug: Check form data
                                    console.log('Debug: Checking form data before submission...');
                                    const formData = new FormData(this);
                                    for (let [key, value] of formData.entries()) {
                                        console.log(key + ': ' + value);
                                    }

                                    // Clear previous errors
                                    $('.error-message').hide().text('');
                                    $('.form-control').removeClass('is-invalid');

                                    // Basic validation
                                    let isValid = true;
                                    const title = $('#title_of_awareness').val().trim();
                                    const dateTime = $('#date_time').val();
                                    const participants = $('#no_of_participants').val();
                                    const agenda = $('#agenda').val().trim();
                                    const objectives = $('#objectives').val().trim();
                                    const departmentId = $('#departments').val();
                                    const walkAway = $('#walk_away').val();

                                    if (!title) {
                                        showError('title_of_awareness', 'Title is required');
                                        isValid = false;
                                    }

                                    if (!dateTime) {
                                        showError('date_time', 'Date and time is required');
                                        isValid = false;
                                    } else {
                                        const selectedDate = new Date(dateTime);
                                        const now = new Date();
                                        if (selectedDate < now) {
                                            showError('date_time', 'Please select a future date and time');
                                            isValid = false;
                                        }
                                    }

                                    if (!participants || participants < 1) {
                                        showError('no_of_participants', 'Please enter a valid number of participants (minimum 1)');
                                        isValid = false;
                                    }

                                    if (!agenda) {
                                        showError('agenda', 'Agenda is required');
                                        isValid = false;
                                    }

                                    if (!objectives) {
                                        showError('objectives', 'Objectives are required');
                                        isValid = false;
                                    }

                                    if (!departmentId) {
                                        showError('departments', 'Please select a department');
                                        isValid = false;
                                    }

                                    if (!walkAway || walkAway < 1) {
                                        showError('walk_away', 'Please enter a valid number for walk away beggars (minimum 1)');
                                        isValid = false;
                                    }

                                    if (!isValid) {
                                        return false;
                                    }

                                    // Show loading state
                                    const submitBtn = $(this).find('.btn-submit');
                                    const originalText = submitBtn.html();
                                    submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

                                    // Make AJAX request
                                    $.ajax({
                                        url: $(this).attr('action'),
                                        type: 'POST',
                                        data: formData,
                                        processData: false,
                                        contentType: false,
                                        success: function(response) {
                                            console.log('Success response:', response);
                                            if (response.success) {
                                                $('#successModal').modal('show');
                                            } else {
                                                alert('Error: ' + response.message);
                                            }
                                        },
                                        error: function(xhr) {
                                            console.log('Error response status:', xhr.status);
                                            console.log('Full responseText:', xhr.responseText);
                                            // Try to parse JSON body if present
                                            let json = null;
                                            try { json = JSON.parse(xhr.responseText); } catch (e) { /* not json */ }

                                            if (xhr.status === 422 && json && json.errors) {
                                                const errors = json.errors;
                                                for (const field in errors) {
                                                    showError(field, errors[field][0]);
                                                }
                                            } else if (json && json.message) {
                                                alert('Error: ' + json.message);
                                            } else {
                                                alert('Error: An error occurred while submitting the form. See console for details.');
                                            }
                                        },
                                        complete: function() {
                                            submitBtn.prop('disabled', false).html(originalText);
                                        }
                                    });

                                    return false;
                                });

                                // Load departments
                                $.ajax({
                                    url: 'https://antibeggary.punjab.gov.pk/api/departments',
                                    type: 'GET',
                                    success: function(response) {
                                        let select = $('#departments');
                                        select.find('option:not(:first)').remove();

                                        let departments = Array.isArray(response) ? response : response.data;

                                        departments.forEach(function(dept) {
                                            select.append(`<option value="${dept.name}">${dept.name}</option>`);
                                        });
                                    },
                                    error: function(xhr, status, error) {
                                        console.error('API Error:', status, error);
                                        alert('Unable to load departments. Please try again.');
                                    }
                                });
                            });

                            function showError(fieldName, message) {
                                const field = $(`[name="${fieldName}"]`);
                                field.addClass('is-invalid');
                                const errorElement = $(`#${fieldName}_error`);
                                if (errorElement.length) {
                                    errorElement.text(message).show();
                                } else {
                                    field.after(`<div class="error-message" style="display: block;">${message}</div>`);
                                }
                            }

                            function clearFile() {
                                $('#attachment').val('');
                                $('#file-info').html('');
                            }

                            function goToDashboard() {
                                window.location.href = '/dddashboard1';
                            }

                            function resetForm() {
                                $('#awarenessForm')[0].reset();
                                $('#file-info').html('');
                                $('.error-message').hide().text('');
                                $('.form-control').removeClass('is-invalid');

                                // Reset date to today
                                const today = new Date().toISOString().slice(0, 16);
                                $('#date_time').val(today).attr('min', today);

                                // Reset walk away to 0
                                $('#walk_away').val(0);

                                $('#successModal').modal('hide');
                            }

                            // Drag and drop functionality
                            document.addEventListener('DOMContentLoaded', function() {
                                const fileUpload = document.querySelector('.file-upload');

                                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                                    fileUpload.addEventListener(eventName, preventDefaults, false);
                                });

                                function preventDefaults(e) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                }

                                ['dragenter', 'dragover'].forEach(eventName => {
                                    fileUpload.addEventListener(eventName, () => {
                                        fileUpload.classList.add('dragging');
                                    }, false);
                                });

                                ['dragleave', 'drop'].forEach(eventName => {
                                    fileUpload.addEventListener(eventName, () => {
                                        fileUpload.classList.remove('dragging');
                                    }, false);
                                });

                                fileUpload.addEventListener('drop', handleDrop, false);

                                function handleDrop(e) {
                                    const dt = e.dataTransfer;
                                    const files = dt.files;

                                    if (files.length > 0) {
                                        const file = files[0];
                                        const dataTransfer = new DataTransfer();
                                        dataTransfer.items.add(file);

                                        const fileInput = document.getElementById('attachment');
                                        fileInput.files = dataTransfer.files;

                                        const event = new Event('change');
                                        fileInput.dispatchEvent(event);
                                    }
                                }
                            });
                        </script>
                    </body>
                @endsection
            </div>
        </div>
    </div>
</x-app-layout>