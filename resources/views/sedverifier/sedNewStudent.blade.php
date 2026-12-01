<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SPED Student - Edit</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, sans-serif;
            background: #0b1f3f;
            overflow-x: hidden;
        }

        /* Loader Styles */
        .loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 20px;
            animation: fadeIn 0.3s ease;
        }
        
        .loader-spinner {
            width: 70px;
            height: 70px;
            border: 4px solid rgba(255, 255, 255, 0.15);
            border-top: 4px solid #38bdf8;
            border-right: 4px solid #fbbf24;
            border-bottom: 4px solid #4ade80;
            border-left: 4px solid rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            animation: spin 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .loader-text {
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.05em;
        }
        
        .loader-subtext {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
            margin-top: 8px;
        }
        
        .loader-progress {
            width: 200px;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            overflow: hidden;
            margin-top: 10px;
        }
        
        .loader-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #38bdf8, #4ade80);
            width: 0%;
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(8px);
            z-index: 99999;
            display: none;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        .modal-container {
            background: linear-gradient(135deg, #0f2b4f 0%, #0a1a32 100%);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 32px;
            max-width: 600px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.3s ease;
        }

        .modal-header {
            padding: 24px 28px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            color: #fbbf24;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-header h2 svg {
            width: 28px;
            height: 28px;
            stroke: #fbbf24;
        }

        .modal-close {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            color: white;
            font-size: 20px;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        .modal-body {
            padding: 24px 28px;
        }

        .guideline-item {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            padding: 16px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 16px;
            border-left: 3px solid;
            transition: transform 0.2s;
        }

        .guideline-item:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(4px);
        }

        .guideline-number {
            width: 32px;
            height: 32px;
            background: rgba(59, 130, 246, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            color: #60a5fa;
            flex-shrink: 0;
        }

        .guideline-content {
            flex: 1;
        }

        .guideline-content p {
            color: #e2e8f0;
            line-height: 1.5;
            font-size: 0.9rem;
        }

        .guideline-content strong {
            color: #fbbf24;
        }

        .modal-footer {
            padding: 20px 28px 28px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: flex-end;
        }

        .modal-acknowledge {
            background: linear-gradient(135deg, #fbbf24, #d97706);
            border: none;
            border-radius: 40px;
            padding: 12px 32px;
            color: #0f2035;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }

        .modal-acknowledge:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(251, 191, 36, 0.3);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .sped-page {
            padding: 40px 24px 60px;
            min-height: calc(100vh - 64px);
            background: radial-gradient(circle at top left, rgba(96, 165, 250, 0.18), transparent 32%),
                        radial-gradient(circle at bottom right, rgba(251, 191, 36, 0.12), transparent 26%),
                        linear-gradient(180deg, #0b1f3f 0%, #122840 58%, #0f2035 100%);
            color: #f8fafc;
            display: flex;
            justify-content: center;
        }

        .sped-wrapper {
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
            transition: all 0.2s ease;
        }

        .sped-form {
            display: grid;
            gap: 28px;
            grid-template-columns: 1fr;
        }

        .sped-panel {
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 32px;
            overflow: hidden;
            padding: 32px 36px;
            backdrop-filter: blur(20px);
            display: flex;
            flex-direction: column;
            gap: 24px;
            transition: all 0.2s;
        }

        .sped-grid {
            display: grid;
            gap: 22px 28px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .sped-field.full {
            grid-column: span 2;
        }

        .sped-field {
            display: grid;
            gap: 8px;
        }

        .sped-field input,
        .sped-field select,
        .sped-field textarea {
            width: 100%;
            min-height: 48px;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,.16);
            background: rgba(12, 20, 35, 0.85);
            color: #f1f5f9;
            padding: 12px 16px;
            font-size: 0.95rem;
            font-weight: 450;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
            font-family: 'Inter', monospace;
        }

        .sped-field input:read-only {
            background: rgba(12, 20, 35, 0.5);
            cursor: not-allowed;
            opacity: 0.8;
        }

        .sped-field textarea {
            min-height: 100px;
            resize: vertical;
        }

        .sped-field input:focus,
        .sped-field select:focus,
        .sped-field textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59,130,246,.25);
            background: rgba(18, 30, 48, 0.95);
        }

        .sped-field label {
            color: #cbd5e6;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.04em;
        }

        .required-star {
            color: #f87171;
        }

        .optional-badge {
            font-size: 0.65rem;
            font-weight: normal;
            background: rgba(255,255,255,0.1);
            padding: 2px 8px;
            border-radius: 20px;
            margin-left: 8px;
            text-transform: none;
            letter-spacing: normal;
        }

        @media (max-width: 1024px) {
            .sped-panel {
                padding: 26px 22px;
            }
            .sped-grid {
                gap: 18px;
                grid-template-columns: 1fr;
            }
            .sped-field.full {
                grid-column: span 1;
            }
            .sped-page {
                padding: 28px 20px 60px;
            }
        }

        @media (max-width: 640px) {
            .sped-panel {
                padding: 20px 18px;
            }
            .sped-actions {
                flex-direction: column;
                align-items: stretch;
            }
            .sped-button, .sped-link {
                justify-content: center;
                text-align: center;
            }
        }

        .sped-header {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 36px;
        }

        .sped-title {
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .sped-subtitle {
            max-width: 780px;
            margin: 12px 0 0;
            color: rgba(248, 250, 252, 0.8);
            line-height: 1.5;
            font-size: 0.98rem;
        }

        .sped-panel--guardian {
            border-color: rgba(251, 191, 36, 0.28);
            background: rgba(254, 243, 199, 0.08);
            display: none;
        }

        .sped-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-family: 'JetBrains Mono', monospace;
            color: #bfdbfe;
            background: rgba(59, 130, 246, 0.12);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 999px;
            padding: 8px 18px;
            width: fit-content;
            font-weight: 500;
        }

        .sped-note {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #cbd5e6;
            font-size: 0.85rem;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 16px;
            padding: 14px 18px;
            margin-top: 10px;
            max-width: 100%;
        }

        .sped-note .required {
            color: #f87171;
            font-weight: 700;
        }

        .accent {
            color: #38bdf8;
        }

        .sped-panel h2 {
            margin: 0 0 8px;
            color: #eef2ff;
            font-size: 1.28rem;
            font-weight: 700;
        }

        .sped-panel p {
            margin: 0;
            color: #cbd5e6;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .sped-actions {
            margin-top: 24px;
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            align-items: center;
        }

        .sped-button,
        .sped-link {
            min-height: 56px;
            border-radius: 16px;
            font-size: 0.95rem;
            padding: 0 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }

        .sped-button {
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            color: #fff;
            border: 1px solid rgba(56, 189, 248, 0.5);
            box-shadow: 0 12px 28px rgba(14, 165, 233, 0.25);
            cursor: pointer;
        }

        .sped-button:hover {
            transform: translateY(-2px) scale(1.01);
            background: linear-gradient(135deg, #4fc3ff, #1e88e5);
        }

        .sped-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .sped-link {
            color: #cbd5e1;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.16);
            text-decoration: none;
        }

        .sped-link:hover {
            background: rgba(255,255,255,.14);
            transform: translateY(-1px);
        }

        .field-hint {
            display: flex; 
            align-items: flex-start; 
            gap: 8px; 
            margin-top: 6px;
            background: rgba(255,255,255,.04); 
            border: 1px solid rgba(255,255,255,.08);
            border-left: 2px solid; 
            border-radius: 0 6px 6px 0;
            padding: 7px 11px; 
            font-size: .75rem; 
            color: rgba(255,255,255,.5); 
            line-height: 1.55;
        }
        .fh-blue   { border-left-color: #60a5fa; }
        .fh-amber  { border-left-color: #f59e0b; }
        .fh-red    { border-left-color: #f87171; }
        .fh-green  { border-left-color: #4ade80; }
        .fh-purple { border-left-color: #a78bfa; }
        .field-hint .fh-example { display: inline-flex; align-items: center; gap: 5px; margin-top: 4px; font-family: 'JetBrains Mono', monospace; font-size: .71rem; }
        .fh-example .bad  { color: #fca5a5; text-decoration: line-through; }
        .fh-example .sep  { color: rgba(255,255,255,.25); }
        .fh-example .good { color: #86efac; }

        .age-warning {
            background: rgba(251, 191, 36, 0.15);
            border: 1px solid rgba(251, 191, 36, 0.3);
            border-radius: 12px;
            padding: 12px 16px;
            margin-top: 10px;
            font-size: 0.8rem;
            color: #fbbf24;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .error-message {
            color: #f87171;
            font-size: 0.75rem;
            margin-top: 5px;
        }

        .success-message {
            color: #4ade80;
            font-size: 0.75rem;
            margin-top: 5px;
        }

        .warning-message {
            color: #fbbf24;
            font-size: 0.75rem;
            margin-top: 5px;
        }

        .info-banner {
            background: rgba(59, 130, 246, 0.15);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            color: #60a5fa;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .warning-banner {
            background: rgba(251, 191, 36, 0.15);
            border: 1px solid rgba(251, 191, 36, 0.3);
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            color: #fbbf24;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .error-banner {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            color: #f87171;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* CNIC field loading indicator */
        .cnic-loading {
            position: relative;
        }
        
        .cnic-loading input {
            padding-right: 40px;
        }
        
        .cnic-loading::after {
            content: '';
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-top: 2px solid #38bdf8;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
    </style>
</head>
<body>

<!-- GUIDELINES MODAL -->
<div id="guidelinesModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h2>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Important Guidelines
            </h2>
            <div class="modal-close" onclick="closeModal()">✕</div>
        </div>
        <div class="modal-body">
            <div class="guideline-item" style="border-left-color: #3b82f6;">
                <div class="guideline-number">1</div>
                <div class="guideline-content">
                    <p><strong>Enrollment Requirement:</strong> Must be enrolled in a recognized Special Education Institution.</p>
                </div>
            </div>
            <div class="guideline-item" style="border-left-color: #10b981;">
                <div class="guideline-number">2</div>
                <div class="guideline-content">
                    <p><strong>Disability Certificate:</strong> Must hold a valid disability certificate issued by competent medical authority.</p>
                </div>
            </div>
            <div class="guideline-item" style="border-left-color: #f59e0b;">
                <div class="guideline-number">3</div>
                <div class="guideline-content">
                    <p><strong>Attendance Requirements:</strong> Minimum <strong>70% monthly attendance</strong> required for physical disabilities.</p>
                </div>
            </div>
            <div class="guideline-item" style="border-left-color: #8b5cf6;">
                <div class="guideline-number">4</div>
                <div class="guideline-content">
                    <p><strong>Special Needs Attendance:</strong> For mental / intellectual disabilities: minimum <strong>60% attendance</strong> required.</p>
                </div>
            </div>
            <div class="guideline-item" style="border-left-color: #ef4444;">
                <div class="guideline-number">5</div>
                <div class="guideline-content">
                    <p><strong>Academic Benchmarks:</strong> Must meet annual academic / IEP-based performance benchmarks.</p>
                </div>
            </div>
            <div class="guideline-item" style="border-left-color: #ec489a;">
                <div class="guideline-number">6</div>
                <div class="guideline-content">
                    <p><strong>Eligibility Exclusion:</strong> Students enrolled on <strong>self-financing basis are not eligible</strong> for Himmat Card.</p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="modal-acknowledge" onclick="closeModal()">I Acknowledge & Continue</button>
        </div>
    </div>
</div>

<!-- Global Loader -->
<div id="globalLoader" class="loader-overlay" style="display: none;">
    <div class="loader-spinner"></div>
    <div class="loader-text" id="loaderText">Fetching Student Data...</div>
    <div class="loader-subtext" id="loaderSubtext">Please wait while we verify the certificate</div>
    <div class="loader-progress">
        <div class="loader-progress-bar" id="loaderProgressBar"></div>
    </div>
</div>

<!-- Form Submit Loader -->
<div id="submitLoader" class="loader-overlay" style="display: none;">
    <div class="loader-spinner"></div>
    <div class="loader-text">Submitting for DD Approval...</div>
    <div class="loader-subtext">Please wait while we save your changes</div>
</div>

<div class="sped-page">
    <div class="sped-wrapper">
        <div class="sped-header">
            <div>
                <h1 class="sped-title">Edit <span class="accent">SPED</span> Student</h1>
                <p class="sped-subtitle">Enter CNIC to fetch student details. Only students with valid certificates can be edited. Changes will be sent for DD approval.</p>
            </div>
            <span class="sped-tag">SPED Student Edit</span>
        </div>

        @if(session('error'))
            <div class="error-banner">
                <span>❌</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif
        
        @if(session('message'))
            <div class="info-banner" style="background: rgba(74,222,128,0.15); border-color: rgba(74,222,128,0.3); color: #4ade80;">
                <span>✓</span>
                <span>{{ session('message') }}</span>
            </div>
        @endif
        
        @if($errors->any())
            <div class="error-banner">
                <span>❌</span>
                <span>
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin-top: 8px; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </span>
            </div>
        @endif

        <div id="warningBanner" class="warning-banner" style="display: none;">
            <span>⚠️</span>
            <span id="warningBannerMessage"></span>
        </div>

        <div id="infoBanner" class="info-banner" style="display: none;">
            <span>ℹ️</span>
            <span id="infoBannerMessage"></span>
        </div>

        <div id="connectionErrorBanner" class="error-banner" style="display: none; background: rgba(239,68,68,0.2);">
            <span>🔌</span>
            <span id="connectionErrorMessage"></span>
        </div>

        <form method="POST" action="{{ route('sed.verifier.store') }}" id="studentForm">
            @csrf

            <div class="sped-form">
                <section class="sped-panel">
                    <div>
                        <h2>Beneficiary information</h2>
                        <p>Enter CNIC to fetch student details. CNIC will be read-only after fetch.</p>
                        <div class="sped-note"><span class="required">*</span> Required fields</div>
                    </div>

                    <div class="sped-grid">
                        <div class="sped-field full" id="cnicFieldContainer">
                            <label for="pi_cnic">CNIC <span class="required-star">*</span> <span style="color: #60a5fa; font-size: 0.7rem;">(Enter 13 digits or press Enter to fetch)</span></label>
                            <input id="pi_cnic" type="text" name="pi_cnic" value="{{ old('pi_cnic') }}" maxlength="13" placeholder="4230112345679" required inputmode="numeric" pattern="[0-9]*" onkeypress="return event.charCode >= 48 && event.charCode <= 57" oninput="this.value = this.value.replace(/[^0-9]/g, '')" autocomplete="off">
                            <div class="field-hint fh-red">
                                <span>Exactly <strong>13 digits</strong> — numbers only, no dashes or spaces.
                                    <span class="fh-example"><span class="bad">42301-1234567-9</span><span class="sep">→</span><span class="good">4230112345679</span></span>
                                </span>
                            </div>
                            <div id="cnic-error" class="error-message"></div>
                        </div>
                        
                        <div class="sped-field">
                            <label for="pi_firstname">First Name <span class="required-star">*</span></label>
                            <input id="pi_firstname" type="text" name="pi_firstname" value="{{ old('pi_firstname') }}" required autocomplete="given-name">
                        </div>
                        
                        <div class="sped-field">
                            <label for="pi_lastname">Last Name <span class="required-star">*</span></label>
                            <input id="pi_lastname" type="text" name="pi_lastname" value="{{ old('pi_lastname') }}" required autocomplete="family-name">
                        </div>
                        
                        <div class="sped-field">
                            <label for="pi_cnicIssuanceDate">CNIC Issuance Date <span class="required-star">*</span></label>
                            <input id="pi_cnicIssuanceDate" type="date" name="pi_cnicIssuanceDate" value="{{ old('pi_cnicIssuanceDate') }}" required>
                            <div class="field-hint fh-amber">
                                <span>Enter the <strong>Date of Issue</strong> from the CNIC card — not the expiry.</span>
                            </div>
                        </div>
                        
                        <div class="sped-field">
                            <label for="pi_dob">Date of Birth <span class="required-star">*</span></label>
                            <input id="pi_dob" type="date" name="pi_dob" value="{{ old('pi_dob') }}" required onchange="calculateAge()">
                            <div class="field-hint fh-blue">
                                <span>Must match the date of birth on the physical CNIC.</span>
                            </div>
                            <div id="age-warning" class="age-warning" style="display: none;">
                                <span>⚠️</span>
                                <span id="age-message"></span>
                            </div>
                        </div>
                        
                        <div class="sped-field">
                            <label for="pi_gender">Gender <span class="required-star">*</span></label>
                            <select id="pi_gender" name="pi_gender" required>
                                <option value="" disabled {{ old('pi_gender') ? '' : 'selected' }}>Select gender</option>
                                <option value="Male" {{ old('pi_gender')==='Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('pi_gender')==='Female' ? 'selected' : '' }}>Female</option>
                                <option value="Transgender" {{ old('pi_gender')==='Transgender' ? 'selected' : '' }}>Transgender</option>
                            </select>
                        </div>
                        
                        <div class="sped-field">
                            <label for="pi_father_spouse_name">Father / Spouse Name</label>
                            <input id="pi_father_spouse_name" type="text" name="pi_father_spouse_name" value="{{ old('pi_father_spouse_name') }}">
                            <div class="field-hint fh-amber">
                                <span>Mandatory for BOP. Use father's name if unmarried, husband's name if married.</span>
                            </div>
                        </div>
                        
                        <div class="sped-field">
                            <label for="pi_phone">Phone <span class="required-star">*</span></label>
                            <input id="pi_phone" type="tel" name="pi_phone" value="{{ old('pi_phone') }}" maxlength="11" placeholder="03001234567" required inputmode="numeric" pattern="[0-9]*" onkeypress="return event.charCode >= 48 && event.charCode <= 57" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="field-hint fh-amber">
                                <span>Exactly <strong>11 digits</strong>, starting with 03 — numbers only.
                                    <span class="fh-example"><span class="bad">+923001234567</span><span class="sep">→</span><span class="good">03001234567</span></span>
                                </span>
                            </div>
                        </div>
                        
                        <div class="sped-field">
                            <label for="pi_district">District <span class="required-star">*</span></label>
                            <select id="pi_district" name="pi_district" required>
                                <option value="" disabled {{ old('pi_district') ? '' : 'selected' }}>Select district</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}" {{ old('pi_district') == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="sped-field">
                            <label for="pi_tehsil">Tehsil <span class="required-star">*</span></label>
                            <select id="pi_tehsil" name="pi_tehsil" required>
                                <option value="" disabled {{ old('pi_tehsil') ? '' : 'selected' }}>Select tehsil</option>
                                @foreach($tehsils as $tehsil)
                                    <option value="{{ $tehsil->id }}" data-district="{{ $tehsil->bdistricts_id }}" {{ old('pi_tehsil') == $tehsil->id ? 'selected' : '' }}>{{ $tehsil->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="sped-field full">
                            <label for="pi_paddress">Permanent Address <span class="required-star">*</span></label>
                            <textarea id="pi_paddress" name="pi_paddress" rows="3" required>{{ old('pi_paddress') }}</textarea>
                        </div>
                        
                        <div class="sped-field">
                            <label for="beneficiary_status">Beneficiary Status <span class="required-star">*</span></label>
                            <select id="beneficiary_status" name="beneficiary_status" required onchange="updateGuardianSection()">
                                <option value="" disabled {{ old('beneficiary_status') ? '' : 'selected' }}>Select status</option>
                                <option value="self" {{ old('beneficiary_status')==='self' ? 'selected' : '' }}>Self</option>
                                <option value="guardian" {{ old('beneficiary_status')==='guardian' ? 'selected' : '' }}>Guardian</option>
                            </select>
                        </div>
                        
                        <div class="sped-field">
                            <label for="relationship">Relationship</label>
                            <input id="relationship" type="text" name="relationship" value="{{ old('relationship') }}" placeholder="e.g. Father, Mother, Self">
                        </div>
                    </div>
                </section>

                <!-- GUARDIAN PANEL -->
                <section class="sped-panel sped-panel--guardian" id="guardianSection">
                    <div>
                        <h2>Guardian Details <span class="optional-badge">Optional for adults (18+)</span></h2>
                        <p>Please provide guardian information if the beneficiary is a minor (under 18 years) or if a guardian manages the account.</p>
                    </div>

                    <div class="sped-grid">
                        <div class="sped-field">
                            <label for="guardian_firstname">Guardian First Name</label>
                            <input id="guardian_firstname" type="text" name="guardian_firstname" value="{{ old('guardian_firstname') }}">
                        </div>
                        
                        <div class="sped-field">
                            <label for="guardian_lastname">Guardian Last Name</label>
                            <input id="guardian_lastname" type="text" name="guardian_lastname" value="{{ old('guardian_lastname') }}">
                        </div>
                        
                        <div class="sped-field">
                            <label for="guardian_cnic">Guardian CNIC</label>
                            <input id="guardian_cnic" type="text" name="guardian_cnic" value="{{ old('guardian_cnic') }}" maxlength="13" placeholder="4230112345679" inputmode="numeric" pattern="[0-9]*" onkeypress="return event.charCode >= 48 && event.charCode <= 57" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="field-hint fh-red">
                                <span>Exactly <strong>13 digits</strong> — numbers only.</span>
                            </div>
                        </div>
                        
                        <div class="sped-field">
                            <label for="guardian_cnic_issuedate">Guardian CNIC Issuance Date</label>
                            <input id="guardian_cnic_issuedate" type="date" name="guardian_cnic_issuedate" value="{{ old('guardian_cnic_issuedate') }}">
                            <div class="field-hint fh-amber">
                                <span>Enter the <strong>Date of Issue</strong> from the CNIC card.</span>
                            </div>
                        </div>
                        
                        <div class="sped-field">
                            <label for="guardian_dob">Guardian Date of Birth</label>
                            <input id="guardian_dob" type="date" name="guardian_dob" value="{{ old('guardian_dob') }}">
                            <div class="field-hint fh-blue">
                                <span>Must match the date of birth on the CNIC.</span>
                            </div>
                        </div>
                        
                        <div class="sped-field">
                            <label for="guardian_gender">Guardian Gender</label>
                            <select id="guardian_gender" name="guardian_gender">
                                <option value="" disabled {{ old('guardian_gender') ? '' : 'selected' }}>Select gender</option>
                                <option value="Male" {{ old('guardian_gender')==='Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('guardian_gender')==='Female' ? 'selected' : '' }}>Female</option>
                                <option value="Transgender" {{ old('guardian_gender')==='Transgender' ? 'selected' : '' }}>Transgender</option>
                            </select>
                        </div>
                        
                        <div class="sped-field">
                            <label for="guardian_phone">Guardian Phone</label>
                            <input id="guardian_phone" type="tel" name="guardian_phone" value="{{ old('guardian_phone') }}" maxlength="11" placeholder="03001234567" inputmode="numeric" pattern="[0-9]*" onkeypress="return event.charCode >= 48 && event.charCode <= 57" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="field-hint fh-amber">
                                <span>Exactly <strong>11 digits</strong>, starting with 03.</span>
                            </div>
                        </div>
                        
                        <div class="sped-field">
                            <label for="guardian_relation">Guardian Relationship</label>
                            <input id="guardian_relation" type="text" name="guardian_relation" value="{{ old('guardian_relation') }}" placeholder="e.g. Father, Mother">
                        </div>
                        
                        <div class="sped-field">
                            <label for="guardian_father_spouse_name">Guardian Father / Spouse Name</label>
                            <input id="guardian_father_spouse_name" type="text" name="guardian_father_spouse_name" value="{{ old('guardian_father_spouse_name') }}">
                            <div class="field-hint fh-amber">
                                <span>Mandatory for BOP. Use father's name if unmarried, husband's name if married.</span>
                            </div>
                        </div>
                        
                        <div class="sped-field">
                            <label for="guardian_district">Guardian District</label>
                            <select id="guardian_district" name="guardian_district">
                                <option value="" disabled {{ old('guardian_district') ? '' : 'selected' }}>Select district</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}" {{ old('guardian_district') == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="sped-field">
                            <label for="guardian_tehsil">Guardian Tehsil</label>
                            <select id="guardian_tehsil" name="guardian_tehsil">
                                <option value="" disabled {{ old('guardian_tehsil') ? '' : 'selected' }}>Select tehsil</option>
                                @foreach($tehsils as $tehsil)
                                    <option value="{{ $tehsil->id }}" data-district="{{ $tehsil->bdistricts_id }}" {{ old('guardian_tehsil') == $tehsil->id ? 'selected' : '' }}>{{ $tehsil->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="sped-field full">
                            <label for="guardian_address">Guardian Address</label>
                            <textarea id="guardian_address" name="guardian_address" rows="3">{{ old('guardian_address') }}</textarea>
                        </div>
                        
                        <div class="sped-field">
                            <label for="guardian_beneficiary_status">Guardian Beneficiary Status</label>
                            <select id="guardian_beneficiary_status" name="guardian_beneficiary_status">
                                <option value="1" {{ old('guardian_beneficiary_status') == '1' ? 'selected' : '' }}>Guardian</option>
                                <option value="0" {{ old('guardian_beneficiary_status') == '0' ? 'selected' : '' }}>Self</option>
                            </select>
                        </div>
                    </div>
                </section>
            </div>

            <div class="sped-actions">
                <button type="submit" class="sped-button" id="submit-btn">Submit for DD Approval</button>
                <a href="{{ route('sed.verifier.dashboard') }}" class="sped-link">Back to Dashboard</a>
            </div>
        </form>
    </div>
</div>

<script>
    let isFormPopulated = false;
    let currentPwdpinfosId = null;
    let cnicCheckTimeout;
    let progressInterval;
    
    // Get base URL dynamically for live server compatibility
    const baseUrl = window.location.origin;
    const checkCnicUrl = "{{ route('sed.verifier.check.cnic') }}";
    
    // Show/hide loader functions
    function showLoader(message = 'Fetching Student Data...', submessage = 'Please wait while we verify the certificate') {
        const loader = document.getElementById('globalLoader');
        const loaderText = document.getElementById('loaderText');
        const loaderSubtext = document.getElementById('loaderSubtext');
        const progressBar = document.getElementById('loaderProgressBar');
        
        if (loaderText) loaderText.textContent = message;
        if (loaderSubtext) loaderSubtext.textContent = submessage;
        if (progressBar) progressBar.style.width = '0%';
        
        if (loader) {
            loader.style.display = 'flex';
            
            // Animate progress bar
            let progress = 0;
            if (progressInterval) clearInterval(progressInterval);
            progressInterval = setInterval(() => {
                if (progress < 90) {
                    progress += Math.random() * 10;
                    if (progress > 90) progress = 90;
                    if (progressBar) progressBar.style.width = progress + '%';
                }
            }, 300);
        }
        
        // Disable submit button
        const submitBtn = document.getElementById('submit-btn');
        if (submitBtn) submitBtn.disabled = true;
        
        // Add loading class to CNIC field
        const cnicContainer = document.getElementById('cnicFieldContainer');
        if (cnicContainer) cnicContainer.classList.add('cnic-loading');
        
        // Hide any existing error banners
        const errorBanner = document.getElementById('connectionErrorBanner');
        if (errorBanner) errorBanner.style.display = 'none';
    }
    
    function hideLoader() {
        const loader = document.getElementById('globalLoader');
        if (loader) loader.style.display = 'none';
        
        if (progressInterval) {
            clearInterval(progressInterval);
            progressInterval = null;
        }
        
        // Remove loading class from CNIC field
        const cnicContainer = document.getElementById('cnicFieldContainer');
        if (cnicContainer) cnicContainer.classList.remove('cnic-loading');
    }
    
    function showSubmitLoader() {
        const loader = document.getElementById('submitLoader');
        if (loader) loader.style.display = 'flex';
        
        const submitBtn = document.getElementById('submit-btn');
        if (submitBtn) submitBtn.disabled = true;
    }
    
    function hideSubmitLoader() {
        const loader = document.getElementById('submitLoader');
        if (loader) loader.style.display = 'none';
    }
    
    function showConnectionError(message) {
        const errorBanner = document.getElementById('connectionErrorBanner');
        const errorMessage = document.getElementById('connectionErrorMessage');
        if (errorBanner && errorMessage) {
            errorMessage.innerHTML = message || 'Network connection issue. Please check your internet connection and try again.';
            errorBanner.style.display = 'flex';
        }
        hideLoader();
    }
    
    function closeModal() {
        const modal = document.getElementById('guidelinesModal');
        if (modal) {
            modal.style.display = 'none';
        }
        localStorage.setItem('guidelines_acknowledged', 'true');
    }
    
    // Age calculation function
    function calculateAge() {
        const dobInput = document.getElementById('pi_dob');
        const ageWarning = document.getElementById('age-warning');
        const ageMessage = document.getElementById('age-message');
        const guardianSection = document.getElementById('guardianSection');
        const beneficiaryStatus = document.getElementById('beneficiary_status');
        
        if (!dobInput || !dobInput.value) return;
        
        const birthDate = new Date(dobInput.value);
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        
        if (age < 18) {
            ageWarning.style.display = 'flex';
            ageMessage.innerHTML = `Beneficiary is ${age} years old (Minor). Guardian information is REQUIRED for minors under 18.`;
            ageWarning.style.borderLeftColor = '#ef4444';
            
            if (guardianSection) {
                guardianSection.style.display = 'block';
                makeGuardianFieldsRequired(true);
            }
        } else {
            ageWarning.style.display = 'flex';
            ageMessage.innerHTML = `Beneficiary is ${age} years old (Adult). Guardian information is OPTIONAL for adults 18+ with self-beneficiary status.`;
            ageWarning.style.borderLeftColor = '#10b981';
            
            if (beneficiaryStatus && beneficiaryStatus.value === 'self') {
                if (guardianSection && guardianSection.style.display !== 'none') {
                    guardianSection.style.display = 'none';
                }
                makeGuardianFieldsRequired(false);
            } else if (beneficiaryStatus && beneficiaryStatus.value === 'guardian') {
                if (guardianSection) {
                    guardianSection.style.display = 'block';
                }
                makeGuardianFieldsRequired(true);
            }
        }
    }
    
    function makeGuardianFieldsRequired(isRequired) {
        const guardianFields = [
            'guardian_firstname', 'guardian_lastname', 'guardian_cnic', 
            'guardian_gender', 'guardian_phone', 'guardian_relation',
            'guardian_father_spouse_name', 'guardian_cnic_issuedate', 
            'guardian_dob', 'guardian_district', 'guardian_tehsil', 'guardian_address'
        ];
        
        guardianFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                const label = field.parentElement.querySelector('label');
                if (isRequired) {
                    field.setAttribute('required', 'required');
                    if (label && !label.innerHTML.includes('required-star')) {
                        label.innerHTML = label.innerHTML.replace(/<span class="optional-badge">Optional<\/span>/, '') + ' <span class="required-star">*</span>';
                    }
                } else {
                    field.removeAttribute('required');
                    if (label && !label.innerHTML.includes('optional-badge')) {
                        label.innerHTML = label.innerHTML.replace(/<span class="required-star">\*<\/span>/, '') + ' <span class="optional-badge">Optional</span>';
                    }
                }
            }
        });
    }
    
    function updateGuardianSection() {
        const beneficiaryStatus = document.getElementById('beneficiary_status');
        const guardianSection = document.getElementById('guardianSection');
        const dobInput = document.getElementById('pi_dob');
        
        if (!beneficiaryStatus || !guardianSection) return;
        
        let age = null;
        if (dobInput && dobInput.value) {
            const birthDate = new Date(dobInput.value);
            const today = new Date();
            age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
        }
        
        const isGuardian = beneficiaryStatus.value === 'guardian';
        const isMinor = age !== null && age < 18;
        const showGuardian = isGuardian || isMinor;
        
        guardianSection.style.display = showGuardian ? 'block' : 'none';
        guardianSection.setAttribute('aria-hidden', showGuardian ? 'false' : 'true');
        makeGuardianFieldsRequired(showGuardian);
    }
    
    function clearFormFields() {
        // Clear personal info fields
        const fields = [
            'pi_firstname', 'pi_lastname', 'pi_cnicIssuanceDate', 'pi_dob',
            'pi_gender', 'pi_father_spouse_name', 'pi_phone', 'pi_district',
            'pi_tehsil', 'pi_paddress', 'relationship', 'beneficiary_status'
        ];
        
        fields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                if (field.tagName === 'SELECT') {
                    field.value = '';
                } else {
                    field.value = '';
                }
            }
        });
        
        // Clear guardian fields
        const guardianFields = [
            'guardian_firstname', 'guardian_lastname', 'guardian_cnic',
            'guardian_cnic_issuedate', 'guardian_dob', 'guardian_gender',
            'guardian_phone', 'guardian_relation', 'guardian_father_spouse_name',
            'guardian_district', 'guardian_tehsil', 'guardian_address'
        ];
        
        guardianFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                if (field.tagName === 'SELECT') {
                    field.value = '';
                } else {
                    field.value = '';
                }
            }
        });
        
        // Reset CNIC field to be editable
        const cnicField = document.getElementById('pi_cnic');
        if (cnicField) {
            cnicField.readOnly = false;
            cnicField.style.backgroundColor = '';
            cnicField.style.cursor = '';
        }
        
        isFormPopulated = false;
        currentPwdpinfosId = null;
    }
    
    function populateFormWithExistingData(data, hasPreviousEdit, warningMessage) {
        isFormPopulated = true;
        currentPwdpinfosId = data.pwdpinfos_id;
        
        // Make CNIC read-only after fetch
        const cnicField = document.getElementById('pi_cnic');
        if (cnicField) {
            cnicField.readOnly = true;
            cnicField.style.backgroundColor = 'rgba(12, 20, 35, 0.5)';
            cnicField.style.cursor = 'not-allowed';
        }
        
        // Populate personal info fields
        if (data.firstname) document.getElementById('pi_firstname').value = data.firstname;
        if (data.lastname) document.getElementById('pi_lastname').value = data.lastname;
        if (data.cnic) document.getElementById('pi_cnic').value = data.cnic;
        if (data.cnicIssuanceDate) document.getElementById('pi_cnicIssuanceDate').value = data.cnicIssuanceDate;
        if (data.dob) document.getElementById('pi_dob').value = data.dob;
        if (data.gender) document.getElementById('pi_gender').value = data.gender;
        if (data.father_spouse_name) document.getElementById('pi_father_spouse_name').value = data.father_spouse_name;
        if (data.phone) document.getElementById('pi_phone').value = data.phone;
        if (data.paddress) document.getElementById('pi_paddress').value = data.paddress;
        if (data.relationship) document.getElementById('relationship').value = data.relationship;
        
        const statusSelect = document.getElementById('beneficiary_status');
        if (statusSelect && data.beneficiary_status) {
            statusSelect.value = data.beneficiary_status;
        }
        
        if (data.district) {
            const districtSelect = document.getElementById('pi_district');
            if (districtSelect) districtSelect.value = data.district;
        }
        
        if (data.district && data.tehsil) {
            filterTehsilOptions('pi_district', 'pi_tehsil');
            setTimeout(() => {
                const tehsilSelect = document.getElementById('pi_tehsil');
                if (tehsilSelect) tehsilSelect.value = data.tehsil;
            }, 100);
        }
        
        if (data.guardian) {
            const g = data.guardian;
            if (g.firstname) document.getElementById('guardian_firstname').value = g.firstname;
            if (g.lastname) document.getElementById('guardian_lastname').value = g.lastname;
            if (g.cnic) document.getElementById('guardian_cnic').value = g.cnic;
            if (g.cnic_issuedate) document.getElementById('guardian_cnic_issuedate').value = g.cnic_issuedate;
            if (g.dob) document.getElementById('guardian_dob').value = g.dob;
            if (g.gender) document.getElementById('guardian_gender').value = g.gender;
            if (g.phoneno) document.getElementById('guardian_phone').value = g.phoneno;
            if (g.relation) document.getElementById('guardian_relation').value = g.relation;
            if (g.father_spouse_name) document.getElementById('guardian_father_spouse_name').value = g.father_spouse_name;
            if (g.address) document.getElementById('guardian_address').value = g.address;
            
            if (g.district) {
                const guardianDistrict = document.getElementById('guardian_district');
                if (guardianDistrict) guardianDistrict.value = g.district;
            }
            
            if (g.district && g.tehsil) {
                filterTehsilOptions('guardian_district', 'guardian_tehsil');
                setTimeout(() => {
                    const guardianTehsil = document.getElementById('guardian_tehsil');
                    if (guardianTehsil) guardianTehsil.value = g.tehsil;
                }, 100);
            }
            
            if (g.beneficiary_status !== undefined) {
                const guardianBeneficiaryStatus = document.getElementById('guardian_beneficiary_status');
                if (guardianBeneficiaryStatus) guardianBeneficiaryStatus.value = g.beneficiary_status;
            }
            
            const guardianSection = document.getElementById('guardianSection');
            if (guardianSection) guardianSection.style.display = 'block';
        }
        
        const infoBanner = document.getElementById('infoBanner');
        const infoBannerMessage = document.getElementById('infoBannerMessage');
        if (infoBanner && infoBannerMessage) {
            infoBannerMessage.innerHTML = '✅ Student found with valid certificate. You can edit the information below. Changes will be sent for DD approval.';
            infoBanner.style.display = 'flex';
        }
        
        if (hasPreviousEdit && warningMessage) {
            const warningBanner = document.getElementById('warningBanner');
            const warningBannerMessage = document.getElementById('warningBannerMessage');
            if (warningBanner && warningBannerMessage) {
                warningBannerMessage.innerHTML = warningMessage;
                warningBanner.style.display = 'flex';
            }
        }
        
        const errorDiv = document.getElementById('cnic-error');
        if (errorDiv) {
            errorDiv.innerHTML = '✓ Student found. You can edit the information below.';
            errorDiv.classList.remove('error-message');
            errorDiv.classList.add('success-message');
        }
        
        calculateAge();
        updateGuardianSection();
        
        // Enable submit button
        const submitBtn = document.getElementById('submit-btn');
        if (submitBtn) submitBtn.disabled = false;
    }
    
    // Filter Tehsil Options
    function filterTehsilOptions(districtSelectId, tehsilSelectId) {
        const districtSelect = document.getElementById(districtSelectId);
        const tehsilSelect = document.getElementById(tehsilSelectId);
        if (!districtSelect || !tehsilSelect) return;
        
        const selectedDistrict = districtSelect.value;
        Array.from(tehsilSelect.options).forEach(option => {
            if (!option.value) return;
            const optionDistrict = option.getAttribute('data-district');
            option.hidden = optionDistrict !== selectedDistrict;
            if (option.hidden && option.selected) {
                option.selected = false;
            }
        });
        if (tehsilSelect.hasAttribute('required') && !tehsilSelect.value) {
            const firstNonHidden = Array.from(tehsilSelect.options).find(opt => !opt.hidden && opt.value);
            if (firstNonHidden) firstNonHidden.selected = true;
        }
    }
    
    // CNIC input handling
    const cnicInput = document.getElementById('pi_cnic');
    if (cnicInput) {
        // Handle Enter key press
        cnicInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (this.value.length === 13 && !isFormPopulated) {
                    this.blur();
                }
            }
        });
        
        cnicInput.addEventListener('blur', function() {
            if (isFormPopulated) return;
            
            clearTimeout(cnicCheckTimeout);
            const errorDiv = document.getElementById('cnic-error');
            const submitBtn = document.getElementById('submit-btn');
            const warningBanner = document.getElementById('warningBanner');
            const infoBanner = document.getElementById('infoBanner');
            
            if (warningBanner) warningBanner.style.display = 'none';
            if (infoBanner) infoBanner.style.display = 'none';
            
            if (errorDiv) {
                errorDiv.innerHTML = '';
                errorDiv.classList.remove('success-message', 'error-message');
                errorDiv.classList.add('error-message');
            }
            
            if (this.value.length === 13) {
                if (submitBtn) submitBtn.disabled = true;
                
                // Show loader
                showLoader('Checking CNIC and verifying certificate...', 'Step 1: Validating CNIC format');
                
                cnicCheckTimeout = setTimeout(() => {
                    // Update loader message
                    const loaderText = document.getElementById('loaderText');
                    const loaderSubtext = document.getElementById('loaderSubtext');
                    if (loaderText) loaderText.textContent = 'Verifying Certificate...';
                    if (loaderSubtext) loaderSubtext.textContent = 'Step 2: Checking assessment records';
                    
                    // Get CSRF token from meta tag
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    
                    // Use the route helper with absolute URL for live server compatibility
                    const fetchUrl = checkCnicUrl || baseUrl + '/sed/verifier/check-cnic';
                    
                    fetch(fetchUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ cnic: this.value }),
                        credentials: 'same-origin'
                    })
                    .then(response => {
                        // Log response status for debugging
                        console.log('Response status:', response.status);
                        
                        if (!response.ok) {
                            // Try to get error message from response
                            return response.text().then(text => {
                                console.error('Error response:', text);
                                let errorMessage = `Server error (${response.status})`;
                                try {
                                    const errorData = JSON.parse(text);
                                    errorMessage = errorData.message || errorMessage;
                                } catch(e) {
                                    errorMessage = text.substring(0, 200) || errorMessage;
                                }
                                throw new Error(errorMessage);
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        hideLoader();
                        
                        if (data.can_edit) {
                            populateFormWithExistingData(data.data, data.has_previous_edit, data.warning_message);
                        } else {
                            if (errorDiv) {
                                errorDiv.innerHTML = '❌ ' + data.message;
                                errorDiv.classList.remove('success-message');
                                errorDiv.classList.add('error-message');
                            }
                            if (submitBtn) submitBtn.disabled = true;
                            
                            // Clear form if error
                            if (!data.exists) {
                                clearFormFields();
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error Details:', error);
                        hideLoader();
                        
                        // Show connection error banner
                        let errorMessage = 'Network connection issue. ';
                        if (error.message.includes('Failed to fetch') || error.message.includes('NetworkError')) {
                            errorMessage += 'Unable to connect to the server. Please check your internet connection and try again.';
                        } else if (error.message.includes('500')) {
                            errorMessage += 'Server error occurred. Please try again later or contact support.';
                        } else {
                            errorMessage += error.message;
                        }
                        
                        showConnectionError(errorMessage);
                        
                        if (errorDiv) {
                            errorDiv.innerHTML = '⚠️ ' + errorMessage;
                            errorDiv.classList.add('error-message');
                        }
                        if (submitBtn) submitBtn.disabled = false;
                    });
                }, 300);
            } else if (this.value.length > 0 && this.value.length < 13) {
                if (errorDiv) {
                    errorDiv.innerHTML = '⚠️ CNIC must be exactly 13 digits';
                    errorDiv.classList.remove('success-message');
                    errorDiv.classList.add('error-message');
                }
                if (submitBtn) submitBtn.disabled = true;
            } else {
                if (errorDiv) errorDiv.innerHTML = '';
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }
    
    // Form submission handler
    const studentForm = document.getElementById('studentForm');
    if (studentForm) {
        studentForm.addEventListener('submit', function(e) {
            if (!isFormPopulated) {
                e.preventDefault();
                const errorDiv = document.getElementById('cnic-error');
                if (errorDiv) {
                    errorDiv.innerHTML = '❌ Please enter a valid CNIC and fetch student details first.';
                    errorDiv.classList.add('error-message');
                }
                return false;
            }
            
            showSubmitLoader();
        });
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Check for guidelines modal
        const hasAcknowledged = localStorage.getItem('guidelines_acknowledged');
        const modal = document.getElementById('guidelinesModal');
        
        if (!hasAcknowledged && modal) {
            modal.style.display = 'flex';
        } else if (modal) {
            modal.style.display = 'none';
        }
        
        updateGuardianSection();
        calculateAge();
        
        const beneficiaryStatus = document.getElementById('beneficiary_status');
        const piDistrict = document.getElementById('pi_district');
        const guardianDistrict = document.getElementById('guardian_district');
        const piTehsil = document.getElementById('pi_tehsil');
        const guardianTehsil = document.getElementById('guardian_tehsil');
        const dobInput = document.getElementById('pi_dob');
        
        if (beneficiaryStatus) {
            beneficiaryStatus.addEventListener('change', updateGuardianSection);
        }
        
        if (dobInput) {
            dobInput.addEventListener('change', function() {
                calculateAge();
                updateGuardianSection();
            });
        }
        
        if (piDistrict && piTehsil) {
            piDistrict.addEventListener('change', function() {
                filterTehsilOptions('pi_district', 'pi_tehsil');
            });
            filterTehsilOptions('pi_district', 'pi_tehsil');
        }
        
        if (guardianDistrict && guardianTehsil) {
            guardianDistrict.addEventListener('change', function() {
                filterTehsilOptions('guardian_district', 'guardian_tehsil');
            });
            filterTehsilOptions('guardian_district', 'guardian_tehsil');
        }
        
        if (guardianDistrict && guardianTehsil && guardianDistrict.value) {
            filterTehsilOptions('guardian_district', 'guardian_tehsil');
        }
        if (piDistrict && piTehsil && piDistrict.value) {
            filterTehsilOptions('pi_district', 'pi_tehsil');
        }
        
        const hasOldCnic = '{{ old('pi_cnic') }}';
        if (hasOldCnic && hasOldCnic.length === 13 && !isFormPopulated) {
            const cnicField = document.getElementById('pi_cnic');
            if (cnicField) {
                setTimeout(() => {
                    const blurEvent = new Event('blur');
                    cnicField.dispatchEvent(blurEvent);
                }, 100);
            }
        }
        
        // Debug info for live server troubleshooting
        console.log('=== Live Server Debug Info ===');
        console.log('Current URL:', window.location.href);
        console.log('Check CNIC URL:', checkCnicUrl);
        console.log('Base URL:', baseUrl);
        console.log('CSRF Token Present:', !!document.querySelector('meta[name="csrf-token"]'));
    });
</script>
</body>
</html>