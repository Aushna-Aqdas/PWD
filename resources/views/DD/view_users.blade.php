<x-assigned-app-layout>
    <x-slot name="header"></x-slot>
    <x-slot name="head">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Deputy Director - SWD Assignment</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
        <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() { dataLayer.push(arguments); }
            gtag('js', new Date());
            gtag('config', 'G-MEJMNHHFKH');
        </script>
        
        <!-- Custom Notification Styles -->
        <style>
            /* Notification System */
            .notification-container {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 99999;
                max-width: 450px;
                width: 100%;
                pointer-events: none;
            }
            
            .notification {
                pointer-events: auto;
                background: white;
                border-radius: 12px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
                padding: 20px 24px;
                margin-bottom: 16px;
                display: flex;
                align-items: flex-start;
                gap: 16px;
                transform: translateX(120%);
                animation: slideIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
                border-left: 5px solid;
                position: relative;
                overflow: hidden;
            }
            
            .notification.hide {
                animation: slideOut 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
            }
            
            .notification-success {
                border-left-color: #10b981;
            }
            
            .notification-error {
                border-left-color: #ef4444;
            }
            
            .notification-warning {
                border-left-color: #f59e0b;
            }
            
            .notification-info {
                border-left-color: #3b82f6;
            }
            
            .notification-icon {
                flex-shrink: 0;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
            }
            
            .notification-success .notification-icon {
                background: #d1fae5;
                color: #065f46;
            }
            
            .notification-error .notification-icon {
                background: #fee2e2;
                color: #991b1b;
            }
            
            .notification-warning .notification-icon {
                background: #fef3c7;
                color: #92400e;
            }
            
            .notification-info .notification-icon {
                background: #dbeafe;
                color: #1e40af;
            }
            
            .notification-content {
                flex: 1;
            }
            
            .notification-title {
                font-weight: 700;
                font-size: 1rem;
                color: #1e293b;
                margin-bottom: 4px;
            }
            
            .notification-message {
                color: #475569;
                font-size: 0.9rem;
                line-height: 1.5;
                margin: 0;
            }
            
            .notification-close {
                flex-shrink: 0;
                background: none;
                border: none;
                color: #94a3b8;
                font-size: 20px;
                cursor: pointer;
                padding: 4px;
                transition: color 0.3s;
                line-height: 1;
            }
            
            .notification-close:hover {
                color: #475569;
            }
            
            .notification-progress {
                position: absolute;
                bottom: 0;
                left: 0;
                height: 4px;
                background: rgba(0, 0, 0, 0.1);
                width: 100%;
            }
            
            .notification-progress-bar {
                height: 100%;
                background: currentColor;
                animation: progress 4s linear forwards;
                border-radius: 0 2px 2px 0;
            }
            
            .notification-success .notification-progress-bar {
                color: #10b981;
            }
            
            .notification-error .notification-progress-bar {
                color: #ef4444;
            }
            
            .notification-warning .notification-progress-bar {
                color: #f59e0b;
            }
            
            .notification-info .notification-progress-bar {
                color: #3b82f6;
            }
            
            @keyframes slideIn {
                0% { transform: translateX(120%); opacity: 0; }
                100% { transform: translateX(0); opacity: 1; }
            }
            
            @keyframes slideOut {
                0% { transform: translateX(0); opacity: 1; }
                100% { transform: translateX(120%); opacity: 0; }
            }
            
            @keyframes progress {
                0% { width: 100%; }
                100% { width: 0%; }
            }
            
            /* Confirmation Modal */
            .confirmation-modal .modal-content {
                border-radius: 16px;
                border: none;
                box-shadow: 0 25px 80px rgba(0, 0, 0, 0.25);
                overflow: hidden;
            }
            
            .confirmation-modal .modal-header {
                border-bottom: none;
                padding: 24px 24px 0 24px;
            }
            
            .confirmation-modal .modal-body {
                padding: 20px 24px 24px 24px;
            }
            
            .confirmation-modal .modal-footer {
                border-top: none;
                padding: 0 24px 24px 24px;
                gap: 10px;
            }
            
            .confirmation-icon {
                width: 64px;
                height: 64px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 32px;
                margin: 0 auto 16px;
            }
            
            .confirmation-icon.warning {
                background: #fef3c7;
                color: #d97706;
            }
            
            .confirmation-icon.success {
                background: #d1fae5;
                color: #059669;
            }
            
            .confirmation-icon.error {
                background: #fee2e2;
                color: #dc2626;
            }
            
            .confirmation-icon.info {
                background: #dbeafe;
                color: #2563eb;
            }
            
            .confirmation-title {
                text-align: center;
                font-weight: 700;
                font-size: 1.25rem;
                color: #1e293b;
                margin-bottom: 8px;
            }
            
            .confirmation-text {
                text-align: center;
                color: #64748b;
                font-size: 0.95rem;
                line-height: 1.6;
                margin: 0;
            }
            
            .confirmation-modal .btn {
                border-radius: 8px;
                padding: 10px 24px;
                font-weight: 600;
                min-width: 100px;
            }
            
            .confirmation-modal .btn-confirm {
                background: #dc2626;
                color: white;
                border: none;
            }
            
            .confirmation-modal .btn-confirm:hover {
                background: #b91c1c;
            }
            
            .confirmation-modal .btn-cancel {
                background: #f1f5f9;
                color: #475569;
                border: none;
            }
            
            .confirmation-modal .btn-cancel:hover {
                background: #e2e8f0;
            }
            
            /* Device Badge Styling */
            .badge-device-assigned {
                background-color: #d1fae5 !important;
                color: #065f46 !important;
                font-weight: 600;
                padding: 5px 12px;
                border-radius: 20px;
                font-size: 12px;
                display: inline-block;
            }
            
            .badge-device-not-assigned {
                background-color: #f1f5f9 !important;
                color: #64748b !important;
                font-weight: 600;
                padding: 5px 12px;
                border-radius: 20px;
                font-size: 12px;
                display: inline-block;
            }
            
            /* Responsive notifications */
            @media (max-width: 576px) {
                .notification-container {
                    top: 10px;
                    right: 10px;
                    left: 10px;
                    max-width: 100%;
                    width: auto;
                }
                
                .notification {
                    padding: 16px 18px;
                }
            }
        </style>
    </x-slot>

    <!-- Migrate Modal -->
    <div class="modal fade" id="districtModal" tabindex="-1" role="dialog" aria-labelledby="districtModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Migrate To District</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="districtForm" action="{{ route('migrateApplicant') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="{{ $type ?? request('type', 'general') }}">
                        <input type="hidden" id="rowId" name="applicant_id">
                        <div class="form-group">
                            <label for="districtSelect">Select District to Migrate</label>
                            <select class="form-control" id="districtSelect" name="migratedistrict">
                                <option value="">Select District</option>
                                @foreach(\App\Models\Bdistrict::all() as $district)
                                    <option value="{{ $district->id }}">{{ $district->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Migrate</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Container -->
    <div class="notification-container" id="notificationContainer"></div>

    <div class="verified-user-shell">
        <main class="verified-user-page">
            <section class="verified-user-card card">
                <div class="card-body verified-user-card-body">
                    <div class="page-heading">
                        <div>
                            <p class="page-kicker">Deputy Director Dashboard</p>
                            <h2 class="page-title">
                                Total Applications in {{ $ddDistrict }}: {{ $totalCount }}
                                @if(($type ?? request('type')) === 'mkb')
                                    <span class="badge badge-info ml-2">MKB</span>
                                @endif
                            </h2>
                        </div>
                    </div>

                    <div class="toolbar">
                        <div class="toolbar-group toolbar-group-actions">
                            <div class="d-flex align-items-center gap-2" style="gap: 10px; flex-wrap: wrap;">
                                <select id="selectedSWDSelect" class="form-control bulk-select" style="min-width: 200px; height: 40px;">
                                    <option value="">Select SWD Officer</option>
                                    @foreach ($swds as $swd)
                                        <option value="{{ $swd->id }}">{{ $swd->name }}</option>
                                    @endforeach
                                </select>
                                <button id="assignSelectedBtn" class="btn action-btn action-btn-assign">
                                    <i class="fa fa-user-plus mr-2"></i>Assign Selected
                                </button>
                            </div>
                        </div>

                        <div class="toolbar-group toolbar-group-filters">
                            <a href="{{ route('viewUsers', ['type' => 'general']) }}"
                               class="btn filter-btn {{ ($type ?? '') !== 'mkb' ? 'btn-primary' : 'btn-outline-primary' }}">
                                General Cases
                            </a>
                            <a href="{{ route('viewUsers', ['type' => 'mkb']) }}"
                               class="btn filter-btn {{ ($type ?? '') === 'mkb' ? 'btn-primary' : 'btn-outline-primary' }}">
                                MKB Cases
                            </a>
                        </div>

                        <div class="toolbar-group toolbar-group-export">
                            <button type="button" id="exportExcelBtn" class="btn export-btn">
                                <i class="fa fa-file-excel mr-2"></i>Export Excel
                            </button>
                        </div>
                    </div>

                    @if (session('message'))
                        <div class="alert alert-success verified-alert">
                            {{ session('message') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger verified-alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="datagrid-panel">
                        <div id="dataGridContainer"></div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="verified-user-footer box">
            <img class="footer-logo footer-logo-pitb" src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB" />
            <small><b>A Project of Government of Punjab</b></small>
            <img class="footer-logo footer-logo-swd" src="{!! asset('images/images/swd.png') !!}" alt="SWD" />
        </footer>
    </div>

    <style>
        .verified-user-shell {
            background: #f3f6fb;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            width: 100%;
            overflow-x: hidden;
        }

        .verified-user-page {
            flex: 1 0 auto;
            width: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .verified-user-card {
            width: 100%;
            max-width: 100%;
            margin: 0;
            border: 1px solid #dfe7f1;
            border-radius: 10px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            background: #ffffff !important;
        }

        .verified-user-card-body {
            padding: 22px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 18px;
        }

        .page-kicker {
            margin-bottom: 4px;
            color: #64748b;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0;
            text-transform: uppercase;
        }

        .page-title {
            margin: 0;
            color: #0f3458;
            font-size: 1.45rem;
            font-weight: 700;
            line-height: 1.35;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px;
            margin-bottom: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .toolbar-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .toolbar-group-actions {
            flex: 1 1 360px;
        }

        .toolbar-group-filters {
            flex: 0 1 auto;
        }

        .toolbar-group-export {
            flex: 0 1 auto;
        }

        .action-btn,
        .filter-btn,
        .export-btn {
            min-height: 40px;
            border-radius: 6px;
            font-size: 0.92rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            box-shadow: none;
        }

        .action-btn {
            color: #fff;
            border: 0;
            padding: 0 18px;
        }

        .action-btn-assign {
            background: #2563eb;
        }

        .action-btn-assign:hover,
        .action-btn-assign:focus {
            background: #1d4ed8;
            color: #fff;
        }

        .filter-btn {
            padding: 0 14px;
        }

        .export-btn {
            background: #15803d;
            color: #fff;
            border: 0;
            padding: 0 18px;
            text-decoration: none;
        }

        .export-btn:hover,
        .export-btn:focus {
            background: #166534;
            color: #fff;
            text-decoration: none;
        }

        .verified-alert {
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .bulk-select {
            height: 40px;
            padding: 0 12px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            background-color: #fff;
            color: #495057;
            font-size: 0.92rem;
            line-height: 38px;
            min-width: 200px;
        }

        .bulk-select:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
        }

        /* ===== DATAGRID PANEL - IMPROVED SCROLLING ===== */
        .datagrid-panel {
            width: 100%;
            max-width: 100%;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow-x: auto;
            overflow-y: visible;
            -webkit-overflow-scrolling: touch;
            position: relative;
        }

        .datagrid-panel::-webkit-scrollbar {
            height: 10px;
            width: 10px;
        }

        .datagrid-panel::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 5px;
        }

        .datagrid-panel::-webkit-scrollbar-thumb {
            background: #c1c7cd;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .datagrid-panel::-webkit-scrollbar-thumb:hover {
            background: #a0a8b0;
        }

        .datagrid-panel {
            scrollbar-width: thin;
            scrollbar-color: #c1c7cd #f1f1f1;
        }

        #dataGridContainer {
            width: 100%;
            min-width: 0;
            position: relative;
        }

        .datagrid-panel .dx-datagrid {
            min-width: 1480px;
            max-width: 100%;
            border-radius: 8px;
        }

        .datagrid-panel .dx-datagrid .dx-row > td {
            vertical-align: middle;
            white-space: normal;
            word-wrap: break-word;
        }

        .dx-datagrid-headers .dx-header-row {
            background: #0f4f86 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
        }

        .dx-datagrid-headers .dx-header-row td {
            background: #0f4f86 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            border-bottom: 2px solid #0a3a63 !important;
            padding: 10px 12px !important;
            font-size: 0.85rem !important;
        }

        .dx-datagrid-headers .dx-header-row .dx-datagrid-text-content {
            color: #ffffff !important;
            font-weight: 700 !important;
        }

        .dx-datagrid-headers .dx-header-row td:hover {
            background: #1a5f9e !important;
        }

        .dx-datagrid .dx-data-row td {
            padding: 8px 10px;
        }

        .datagrid-panel .dx-datagrid .btn {
            min-width: 0;
            min-height: 34px;
            margin: 0;
            padding: 0 10px;
            border-radius: 6px;
            box-shadow: none;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0;
            line-height: 1;
            white-space: nowrap;
        }

        .swoid-select {
            padding: 6px 8px;
            height: 34px;
            border-radius: 5px;
            border: 1px solid #ccc;
            max-width: 200px;
            width: 60%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 0.78rem;
        }

        .swoid-select option {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .assign-grid-btn {
            height: 34px;
            padding: 6px 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            flex-shrink: 0;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .assign-grid-btn:hover {
            background: #1d4ed8;
        }

        .migrate-grid-btn {
            height: 34px;
            padding: 6px 12px;
            background: #8b5cf6;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .migrate-grid-btn:hover {
            background: #7c3aed;
        }

        .verified-user-footer {
            flex-shrink: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 18px;
            padding: 14px 18px;
            background: #fff;
            border-top: 1px solid #dfe7f1;
            color: #334155;
            box-shadow: 0 -6px 18px rgba(15, 23, 42, 0.05);
        }

        .verified-user-footer small {
            display: block;
            margin: 0;
            text-align: center;
        }

        .footer-logo {
            object-fit: contain;
            flex: 0 0 auto;
        }

        .footer-logo-pitb {
            width: 50px;
        }

        .footer-logo-swd {
            width: 60px;
        }

        .modal-content {
            border-radius: 10px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: #0f4f86;
            color: white;
            border-radius: 10px 10px 0 0;
        }

        .modal-header .close {
            color: white;
            opacity: 0.8;
        }

        .modal-header .close:hover {
            opacity: 1;
        }

        .modal-title {
            font-weight: 700;
        }

        @media (max-width: 1200px) {
            .datagrid-panel .dx-datagrid {
                min-width: 1350px;
            }
        }

        @media (max-width: 991.98px) {
            .verified-user-card-body {
                padding: 18px;
            }

            .toolbar {
                align-items: stretch;
            }

            .toolbar-group,
            .toolbar-group-actions,
            .toolbar-group-filters,
            .toolbar-group-export {
                width: 100%;
                flex: 1 1 100%;
            }

            .toolbar-group-actions .d-flex {
                flex-direction: column;
                width: 100%;
            }

            .bulk-select {
                width: 100% !important;
                min-width: unset;
            }

            .datagrid-panel .dx-datagrid {
                min-width: 1200px;
            }
        }

        @media (max-width: 768px) {
            .datagrid-panel .dx-datagrid {
                min-width: 1050px;
            }
        }

        @media (max-width: 575.98px) {
            .verified-user-card-body {
                padding: 14px;
            }

            .page-title {
                font-size: 1.15rem;
            }

            .action-btn,
            .filter-btn,
            .export-btn {
                width: 100%;
            }

            .verified-user-footer {
                flex-wrap: wrap;
                gap: 10px;
            }

            .datagrid-panel .dx-datagrid {
                min-width: 920px;
            }
        }
    </style>

    <x-slot name="scripts">
        <script>
            $(document).ready(function() {
                // ============================================
                // NOTIFICATION SYSTEM
                // ============================================
                function showNotification(title, message, type = 'success', duration = 5000) {
                    const container = $('#notificationContainer');
                    
                    // Icons mapping
                    const icons = {
                        success: 'fa-check-circle',
                        error: 'fa-times-circle',
                        warning: 'fa-exclamation-triangle',
                        info: 'fa-info-circle'
                    };
                    
                    const notification = $(`
                        <div class="notification notification-${type}">
                            <div class="notification-icon">
                                <i class="fa ${icons[type] || icons.info}"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">${title}</div>
                                <p class="notification-message">${message}</p>
                            </div>
                            <button class="notification-close" onclick="this.closest('.notification').remove()">
                                <i class="fa fa-times"></i>
                            </button>
                            <div class="notification-progress">
                                <div class="notification-progress-bar"></div>
                            </div>
                        </div>
                    `);
                    
                    container.append(notification);
                    
                    // Auto remove after duration
                    setTimeout(function() {
                        const notif = notification;
                        notif.addClass('hide');
                        setTimeout(function() {
                            notif.remove();
                        }, 500);
                    }, duration);
                    
                    // Close button functionality
                    notification.find('.notification-close').on('click', function() {
                        const notif = $(this).closest('.notification');
                        notif.addClass('hide');
                        setTimeout(function() {
                            notif.remove();
                        }, 500);
                    });
                }
                
                // ============================================
                // CUSTOM CONFIRMATION MODAL
                // ============================================
                function showConfirmation(options) {
                    return new Promise((resolve, reject) => {
                        const {
                            title = 'Are you sure?',
                            message = 'This action cannot be undone.',
                            confirmText = 'Confirm',
                            cancelText = 'Cancel',
                            icon = 'warning',
                            confirmClass = 'btn-confirm',
                            cancelClass = 'btn-cancel'
                        } = options;
                        
                        // Remove any existing confirmation modal
                        $('#confirmationModal').remove();
                        
                        const modalHtml = `
                            <div class="modal fade confirmation-modal" id="confirmationModal" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="confirmation-icon ${icon}">
                                                <i class="fa ${icon === 'warning' ? 'fa-exclamation-triangle' : 
                                                           icon === 'success' ? 'fa-check-circle' : 
                                                           icon === 'error' ? 'fa-times-circle' : 'fa-info-circle'}"></i>
                                            </div>
                                            <div class="confirmation-title">${title}</div>
                                            <p class="confirmation-text">${message}</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn ${cancelClass}" data-dismiss="modal">${cancelText}</button>
                                            <button type="button" class="btn ${confirmClass}" id="confirmAction">${confirmText}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        $('body').append(modalHtml);
                        
                        const modal = $('#confirmationModal');
                        modal.modal('show');
                        
                        // Handle confirm
                        $('#confirmAction').on('click', function() {
                            modal.modal('hide');
                            resolve(true);
                        });
                        
                        // Handle cancel/close
                        modal.on('hidden.bs.modal', function() {
                            $(this).remove();
                            resolve(false);
                        });
                    });
                }
                
                // ============================================
                // DATAGRID INITIALIZATION
                // ============================================
                const combinedData = @json($combined);
                const ddType = @json($type ?? request('type', 'general'));
                const exportFileName = 'SWD_Assignment_{{ $type ?? request('type', 'general') }}.xlsx';
                const swds = @json($swds);

                const dataGrid = $('#dataGridContainer').dxDataGrid({
                    dataSource: combinedData,
                    paging: { pageSize: 10 },
                    pager: {
                        showPageSizeSelector: true,
                        allowedPageSizes: [10, 25, 50, 100]
                    },
                    remoteOperations: false,
                    searchPanel: {
                        visible: true,
                        highlightCaseSensitive: true
                    },
                    groupPanel: { visible: false },
                    grouping: { autoExpandAll: false },
                    allowColumnReordering: true,
                    rowAlternationEnabled: true,
                    showBorders: true,
                    columnAutoWidth: false,
                    width: '100%',
                    scrolling: {
                        mode: 'horizontal',
                        showScrollbar: true,
                        useNative: true,
                        scrollByContent: true,
                        scrollByThumb: true
                    },
                    selection: {
                        mode: 'multiple',
                        showCheckBoxesMode: 'always',
                        allowSelectAll: true
                    },
                    columns: [
                        {
                            caption: '#',
                            alignment: 'center',
                            width: 40,
                            cellTemplate: function(container, options) {
                                const pageIndex = dataGrid.pageIndex();
                                const pageSize = dataGrid.pageSize();
                                const rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                $('<div>').text(rowIndex).appendTo(container);
                            }
                        },
                        {
                            dataField: 'name',
                            caption: 'Name',
                            alignment: 'center',
                            width: 130,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                }).appendTo(container);
                            }
                        },
                        {
                            dataField: 'cnic',
                            caption: 'CNIC',
                            alignment: 'center',
                            width: 120,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                }).appendTo(container);
                            }
                        },
                        {
                            dataField: 'phone',
                            caption: 'Phone',
                            alignment: 'center',
                            width: 110,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                }).appendTo(container);
                            }
                        },
                        {
                            caption: 'District/Tehsil',
                            alignment: 'center',
                            width: 140,
                            cellTemplate: function(container, options) {
                                const district = options.data.districtName || 'N/A';
                                const tehsil = options.data.tehsilName || 'N/A';
                                $('<div>').text(`${district} - ${tehsil}`).css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                }).appendTo(container);
                            }
                        },
                        {
                            dataField: 'address',
                            caption: 'Address',
                            alignment: 'center',
                            width: 150,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || '').css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                }).appendTo(container);
                            }
                        },
                        // NEW DEVICE COLUMN
                        {
                            dataField: 'device_name',
                            caption: 'Device',
                            alignment: 'center',
                            width: 130,
                            cellTemplate: function(container, options) {
                                const deviceName = options.value || 'Not Assigned';
                                const isAssigned = deviceName !== 'Not Assigned';
                                const badgeClass = isAssigned ? 'badge-device-assigned' : 'badge-device-not-assigned';
                                
                                $('<span>')
                                    .addClass(badgeClass)
                                    .text(deviceName)
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'source',
                            caption: 'Source',
                            alignment: 'center',
                            width: 110,
                            cellTemplate: function(container, options) {
                                $('<div>').text(options.value || 'N/A').css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset'
                                }).appendTo(container);
                            }
                        },
                        {
                            dataField: 'swo_name',
                            caption: 'Assigned SWD Officer',
                            alignment: 'center',
                            width: 150,
                            cellTemplate: function(container, options) {
                                const swoName = options.data.swo_name || 'Not Assigned';
                                const badgeClass = swoName !== 'Not Assigned' ? 'badge-success' : 'badge-secondary';
                                $('<span>')
                                    .addClass(`badge ${badgeClass}`)
                                    .css({ fontSize: '12px', padding: '5px 10px', borderRadius: '20px' })
                                    .text(swoName)
                                    .appendTo(container);
                            }
                        },
                        {
                            caption: 'Assign Task To',
                            alignment: 'center',
                            width: 250,
                            cellTemplate: function(container, options) {
                                const itemId = options.data.applicant_id;
                                const swoid = options.data.swoid;

                                const wrapper = $('<div>').css({ 
                                    display: 'flex', 
                                    alignItems: 'center', 
                                    justifyContent: 'center', 
                                    gap: '8px', 
                                    width: '100%' 
                                });
                                
                                const select = $('<select>')
                                    .addClass('swoid-select')
                                    .css({ 
                                        padding: '6px 8px', 
                                        height: '34px', 
                                        borderRadius: '5px', 
                                        border: '1px solid #ccc',
                                        maxWidth: '200px',
                                        width: '60%',
                                        overflow: 'hidden',
                                        textOverflow: 'ellipsis',
                                        whiteSpace: 'nowrap',
                                        fontSize: '0.78rem'
                                    });
                                
                                select.append($('<option>').val('').text('Select SWD Officer'));
                                @foreach ($swds as $swd)
                                    select.append($('<option>')
                                        .val('{{ $swd->id }}')
                                        .text('{{ $swd->name }}')
                                        .prop('selected', swoid === {{ $swd->id }})
                                        .attr('title', '{{ $swd->name }}')
                                    );
                                @endforeach

                                const button = $('<button>')
                                    .addClass('assign-grid-btn')
                                    .text('Assign')
                                    .on('click', async function() {
                                        const selectedSWD = select.val();
                                        if (!selectedSWD) {
                                            showNotification(
                                                'Selection Required',
                                                'Please select an SWO before assigning.',
                                                'warning'
                                            );
                                            return;
                                        }

                                        const btn = $(this);
                                        btn.text('Assigning...').prop('disabled', true);

                                        try {
                                            const response = await $.ajax({
                                                url: "{{ route('saveSWD') }}",
                                                method: 'POST',
                                                data: {
                                                    _token: "{{ csrf_token() }}",
                                                    swd_id: selectedSWD,
                                                    id: itemId,
                                                    type: ddType
                                                }
                                            });
                                            
                                            if (response.success) {
                                                showNotification(
                                                    'Assignment Successful',
                                                    `SWO assigned successfully to applicant #${itemId}!`,
                                                    'success'
                                                );
                                                setTimeout(() => location.reload(), 1500);
                                            } else {
                                                showNotification(
                                                    'Assignment Failed',
                                                    response.message || 'Failed to assign SWO.',
                                                    'error'
                                                );
                                            }
                                        } catch (error) {
                                            console.error('Error:', error);
                                            showNotification(
                                                'Error',
                                                'An error occurred while assigning the SWD. Please try again.',
                                                'error'
                                            );
                                        } finally {
                                            btn.text('Assign').prop('disabled', false);
                                        }
                                    });

                                wrapper.append(select).append(button);
                                container.append(wrapper);
                            }
                        },
                        {
                            caption: 'Migration',
                            alignment: 'center',
                            width: 120,
                            cellTemplate: function(container, options) {
                                const button = $('<button>')
                                    .addClass('migrate-grid-btn')
                                    .text('Migrate')
                                    .on('click', function() {
                                        const rowId = options.data.applicant_id;
                                        document.getElementById('rowId').value = rowId;
                                        $('#districtModal').modal('show');
                                    });
                                container.append(button);
                            }
                        }
                    ],
                    headerFilter: {
                        visible: true,
                        allowSearch: true,
                        showRelevantValues: true
                    },
                    onContentReady: function(e) {
                        $(e.element).find('.dx-datagrid-headers .dx-header-row').css({
                            'background-color': '#0f4f86 !important',
                            'color': '#ffffff !important'
                        });
                        $(e.element).find('.dx-datagrid-headers .dx-header-row td').css({
                            'background-color': '#0f4f86 !important',
                            'color': '#ffffff !important',
                            'font-weight': '700 !important',
                            'border-bottom': '2px solid #0a3a63 !important'
                        });
                    },
                    export: {
                        enabled: true,
                        formats: ['excel'],
                        allowExportSelectedData: true,
                        texts: {
                            exportAll: 'Export all data',
                            exportSelectedRows: 'Export selected rows'
                        }
                    },
                    onExporting: function(e) {
                        try {
                            if (e.format === 'excel') {
                                const workbook = new ExcelJS.Workbook();
                                const worksheet = workbook.addWorksheet('SWD Assignment');
                                
                                if (typeof DevExpress.excelExporter === 'undefined') {
                                    throw new Error('DevExpress excelExporter not available');
                                }
                                
                                DevExpress.excelExporter.exportDataGrid({
                                    component: e.component,
                                    worksheet: worksheet,
                                    autoFilterEnabled: true,
                                    customizeCell: function(options) {
                                        const { gridCell, excelCell } = options;
                                        if (gridCell.rowType === 'data') {
                                            excelCell.alignment = {
                                                horizontal: 'center',
                                                vertical: 'middle',
                                                wrapText: true
                                            };
                                        }
                                        if (gridCell.rowType === 'header') {
                                            excelCell.fill = {
                                                type: 'pattern',
                                                pattern: 'solid',
                                                fgColor: { argb: 'FF0F4F86' }
                                            };
                                            excelCell.font = { bold: true, color: { argb: 'FFFFFFFF' } };
                                            excelCell.alignment = {
                                                horizontal: 'center',
                                                vertical: 'middle'
                                            };
                                        }
                                    }
                                }).then(function() {
                                    return workbook.xlsx.writeBuffer();
                                }).then(function(buffer) {
                                    const blob = new Blob([buffer], { 
                                        type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' 
                                    });
                                    saveAs(blob, exportFileName);
                                    showNotification(
                                        'Export Successful',
                                        'Data exported to Excel successfully!',
                                        'success'
                                    );
                                }).catch(function(error) {
                                    console.error('Excel Export Error:', error);
                                    fallbackExport(e.component);
                                });
                                e.cancel = true;
                            }
                        } catch (error) {
                            console.error('Export Error:', error);
                            showNotification(
                                'Export Error',
                                error.message || 'An error occurred during export.',
                                'error'
                            );
                            try {
                                fallbackExport(e.component);
                            } catch (fallbackError) {
                                console.error('Fallback Export Error:', fallbackError);
                                showNotification(
                                    'Export Failed',
                                    'Please try again or contact support.',
                                    'error'
                                );
                            }
                            e.cancel = true;
                        }
                    }
                }).dxDataGrid('instance');

                // ============================================
                // FALLBACK EXPORT FUNCTION
                // ============================================
                function fallbackExport(gridComponent) {
                    try {
                        const data = gridComponent.getDataSource().items();
                        if (!data || data.length === 0) {
                            showNotification(
                                'No Data',
                                'No data available to export.',
                                'warning'
                            );
                            return;
                        }

                        const workbook = new ExcelJS.Workbook();
                        const worksheet = workbook.addWorksheet('SWD Assignment');
                        
                        const headers = [
                            '#', 'Name', 'CNIC', 'Phone', 'District/Tehsil', 
                            'Address', 'Device', 'Source', 'Assigned SWD Officer'
                        ];
                        
                        const headerRow = worksheet.addRow(headers);
                        headerRow.eachCell(function(cell) {
                            cell.fill = {
                                type: 'pattern',
                                pattern: 'solid',
                                fgColor: { argb: 'FF0F4F86' }
                            };
                            cell.font = { bold: true, color: { argb: 'FFFFFFFF' } };
                            cell.alignment = {
                                horizontal: 'center',
                                vertical: 'middle'
                            };
                        });
                        
                        data.forEach(function(item, index) {
                            const row = worksheet.addRow([
                                index + 1,
                                item.name || '',
                                item.cnic || '',
                                item.phone || '',
                                `${item.districtName || 'N/A'} - ${item.tehsilName || 'N/A'}`,
                                item.address || '',
                                item.device_name || 'Not Assigned',
                                item.source || 'N/A',
                                item.swo_name || 'Not Assigned'
                            ]);
                            
                            row.eachCell(function(cell) {
                                cell.alignment = {
                                    horizontal: 'center',
                                    vertical: 'middle',
                                    wrapText: true
                                };
                            });
                        });
                        
                        worksheet.columns.forEach(function(column) {
                            column.width = 20;
                        });
                        
                        workbook.xlsx.writeBuffer().then(function(buffer) {
                            const blob = new Blob([buffer], { 
                                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' 
                            });
                            saveAs(blob, exportFileName.replace('.xlsx', '_fallback.xlsx'));
                            showNotification(
                                'Export Successful',
                                'Data exported to Excel successfully!',
                                'success'
                            );
                        }).catch(function(error) {
                            console.error('Fallback export error:', error);
                            showNotification(
                                'Export Failed',
                                error.message || 'An error occurred during export.',
                                'error'
                            );
                        });
                        
                    } catch (error) {
                        console.error('Fallback error:', error);
                        showNotification(
                            'Export Failed',
                            error.message || 'An error occurred during export.',
                            'error'
                        );
                    }
                }

                // ============================================
                // EXPORT BUTTON HANDLER
                // ============================================
                $('#exportExcelBtn').on('click', function() {
                    try {
                        if (!dataGrid) {
                            showNotification(
                                'Error',
                                'Data grid not initialized. Please refresh the page.',
                                'error'
                            );
                            return;
                        }
                        
                        const gridData = dataGrid.getDataSource().items();
                        
                        if (!gridData || gridData.length === 0) {
                            showNotification(
                                'No Data',
                                'No data available to export.',
                                'warning'
                            );
                            return;
                        }
                        
                        const btn = $(this);
                        const originalText = btn.html();
                        btn.html('<i class="fa fa-spinner fa-spin mr-2"></i> Exporting...').prop('disabled', true);
                        
                        try {
                            dataGrid.exportToExcel(false);
                        } catch (e) {
                            console.error('Export error:', e);
                            fallbackExport(dataGrid);
                        }
                        
                        setTimeout(function() {
                            btn.html(originalText).prop('disabled', false);
                        }, 5000);
                        
                    } catch (error) {
                        console.error('Export button error:', error);
                        showNotification(
                            'Export Error',
                            error.message || 'An error occurred during export.',
                            'error'
                        );
                        $(this).html('<i class="fa fa-file-excel mr-2"></i>Export Excel').prop('disabled', false);
                    }
                });

                // ============================================
                // BULK ASSIGN HANDLER WITH CONFIRMATION
                // ============================================
                $('#assignSelectedBtn').on('click', async function() {
                    const selectedSWD = $('#selectedSWDSelect').val();
                    const selectedRows = dataGrid.getSelectedRowsData();

                    if (!selectedSWD) {
                        showNotification(
                            'Selection Required',
                            'Please select an SWD Officer.',
                            'warning'
                        );
                        return;
                    }

                    if (selectedRows.length === 0) {
                        showNotification(
                            'Selection Required',
                            'Please select at least one applicant.',
                            'warning'
                        );
                        return;
                    }

                    const selectedIds = selectedRows.map(row => row.applicant_id);
                    
                    // Show confirmation dialog
                    const confirmed = await showConfirmation({
                        title: 'Confirm Bulk Assignment',
                        message: `Are you sure you want to assign ${selectedIds.length} selected applicants to the selected SWO?`,
                        confirmText: 'Yes, Assign',
                        cancelText: 'Cancel',
                        icon: 'warning'
                    });
                    
                    if (!confirmed) {
                        return;
                    }

                    const btn = $(this);
                    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-2"></i> Assigning...');

                    try {
                        const response = await $.ajax({
                            url: "{{ route('saveSWD') }}",
                            method: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}",
                                swd_id: selectedSWD,
                                ids: selectedIds,
                                bulk: true,
                                type: ddType
                            }
                        });
                        
                        if (response.success) {
                            showNotification(
                                'Bulk Assignment Successful',
                                `Successfully assigned ${response.updated_count} applicants to SWO!`,
                                'success'
                            );
                            setTimeout(() => location.reload(), 1500);
                        } else {
                            showNotification(
                                'Bulk Assignment Failed',
                                response.message || 'Failed to assign applicants.',
                                'error'
                            );
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        showNotification(
                            'Error',
                            'An error occurred while assigning applicants.',
                            'error'
                        );
                    } finally {
                        btn.prop('disabled', false).html('<i class="fa fa-user-plus mr-2"></i>Assign Selected');
                    }
                });

                // ============================================
                // MIGRATION FORM HANDLER
                // ============================================
                $('#districtForm').on('submit', function(e) {
                    e.preventDefault();
                    const form = $(this);
                    const formData = form.serialize();
                    const submitBtn = form.find('button[type="submit"]');
                    const originalText = submitBtn.text();
                    
                    submitBtn.prop('disabled', true).text('Migrating...');
                    
                    $.ajax({
                        url: form.attr('action'),
                        method: 'POST',
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                showNotification(
                                    'Migration Successful',
                                    'Applicant migrated to new district successfully!',
                                    'success'
                                );
                                $('#districtModal').modal('hide');
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                showNotification(
                                    'Migration Failed',
                                    response.message || 'Failed to migrate applicant.',
                                    'error'
                                );
                            }
                        },
                        error: function(xhr) {
                            console.error('Migration error:', xhr);
                            showNotification(
                                'Migration Error',
                                'An error occurred while migrating the applicant.',
                                'error'
                            );
                        },
                        complete: function() {
                            submitBtn.prop('disabled', false).text(originalText);
                        }
                    });
                });

                // ============================================
                // KEYBOARD SHORTCUT FOR EXPORT (Ctrl+E)
                // ============================================
                $(document).on('keydown', function(e) {
                    if (e.ctrlKey && e.key === 'e') {
                        e.preventDefault();
                        $('#exportExcelBtn').click();
                    }
                });

                // ============================================
                // FORCE HEADER VISIBILITY
                // ============================================
                setTimeout(function() {
                    if (dataGrid) {
                        dataGrid.repaint();
                        const container = document.querySelector('.datagrid-panel');
                        if (container) {
                            container.scrollLeft = 0;
                        }
                        $('.dx-datagrid-headers .dx-header-row').css({
                            'background-color': '#0f4f86 !important',
                            'color': '#ffffff !important'
                        });
                        $('.dx-datagrid-headers .dx-header-row td').css({
                            'background-color': '#0f4f86 !important',
                            'color': '#ffffff !important',
                            'font-weight': '700 !important'
                        });
                    }
                }, 300);

                // ============================================
                // HIDE SESSION ALERTS AFTER 5 SECONDS
                // ============================================
                setTimeout(function() {
                    $('.verified-alert').fadeOut(500);
                }, 5000);

                console.log('✅ Notification System Loaded');
                console.log('✅ ExcelJS loaded:', typeof ExcelJS !== 'undefined');
                console.log('✅ FileSaver loaded:', typeof saveAs !== 'undefined');
                console.log('✅ DataGrid initialized:', typeof dataGrid !== 'undefined');
            });
        </script>
    </x-slot>
</x-assigned-app-layout>