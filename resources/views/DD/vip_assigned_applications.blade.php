
@extends('layouts.app')

@section('content')

<style>
    .vip-page {
        width: 100%;
        padding: 24px;
        color: #2C3E50;
        box-sizing: border-box;
    }

    /* Header */
    .vip-header {
        width: 100%;
        background: #2C3E50;
        border-radius: 12px;
        padding: 24px 28px;
        margin-bottom: 24px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        box-sizing: border-box;
    }

    .vip-header h3 {
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .vip-header p {
        font-size: 14px;
        color: #d6e1e8;
        margin: 0;
    }

    .vip-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #4ECDC4;
        color: #203746 !important;
        padding: 11px 17px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .vip-back-btn:hover {
        background: #38b9b0;
    }

    /* Statistics */
    .vip-stats-row {
        display: flex;
        margin: 0 0 24px;
    }

    .vip-stat-card {
        width: 100%;
        max-width: 350px;
        background: #fff;
        border: 1px solid #e7edf0;
        border-radius: 12px;
        padding: 20px 22px;
        display: flex;
        align-items: center;
        gap: 18px;
        box-shadow: 0 3px 12px rgba(44, 62, 80, .05);
    }

    .vip-stat-icon {
        width: 55px;
        height: 55px;
        min-width: 55px;
        border-radius: 10px;
        background: #e6fffa;
        color: #269d96;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .vip-stat-info h6 {
        font-size: 12px;
        color: #7b8993;
        font-weight: 600;
        margin: 0 0 5px;
    }

    .vip-stat-info h3 {
        font-size: 27px;
        color: #2C3E50;
        font-weight: 700;
        margin: 0;
        line-height: 1.2;
    }

    /* Table Card */
    .vip-table-card {
        width: 100%;
        background: #fff;
        border: 1px solid #e5ebef;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(44, 62, 80, .05);
    }

    .vip-table-heading {
        min-height: 65px;
        padding: 16px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #edf0f2;
        box-sizing: border-box;
    }

    .vip-table-heading h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #2C3E50;
    }

    .vip-record-count {
        background: #e6fffa;
        color: #278e88;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .vip-table-container {
        width: 100%;
        padding: 18px;
        box-sizing: border-box;
    }

    .vip-table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    /* Fixed table layout prevents uneven column alignment */
    .vip-table {
        width: 100%;
        min-width: 1050px;
        table-layout: fixed;
        border-collapse: collapse;
        margin: 0;
    }

    .vip-table th,
    .vip-table td {
        box-sizing: border-box;
        vertical-align: middle !important;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .vip-table thead th {
        height: 52px;
        padding: 12px 10px;
        background: #f1f6f8;
        color: #526574;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        border: none;
        white-space: nowrap;
    }

    .vip-table tbody td {
        height: 65px;
        padding: 12px 10px;
        font-size: 12px;
        color: #435563;
        border-bottom: 1px solid #edf1f3;
        line-height: 1.5;
    }

    .vip-table tbody tr:last-child td {
        border-bottom: none;
    }

    .vip-table tbody tr:hover {
        background: #f8fcfc;
    }

    .vip-table th:nth-child(1),
    .vip-table td:nth-child(1) { width: 5%; text-align: center; }

    .vip-table th:nth-child(2),
    .vip-table td:nth-child(2) { width: 17%; }

    .vip-table th:nth-child(3),
    .vip-table td:nth-child(3) { width: 13%; }

    .vip-table th:nth-child(4),
    .vip-table td:nth-child(4) { width: 11%; }

    .vip-table th:nth-child(5),
    .vip-table td:nth-child(5) { width: 11%; }

    .vip-table th:nth-child(6),
    .vip-table td:nth-child(6) { width: 12%; }

    .vip-table th:nth-child(7),
    .vip-table td:nth-child(7) { width: 17%; }

    .vip-table th:nth-child(8),
    .vip-table td:nth-child(8) { width: 14%; }

    .vip-sr {
        color: #84939c !important;
        font-weight: 700;
    }

    .vip-applicant-name {
        color: #2C3E50;
        font-weight: 700;
    }

    .vip-cnic {
        white-space: nowrap;
    }

    .vip-verifier {
        display: inline-block;
        background: #eaf5f8;
        color: #357487;
        padding: 7px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.5;
    }

    .vip-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .vip-pending {
        background: #fff3d8;
        color: #a66b00;
    }

    .vip-verified {
        background: #e2f7ed;
        color: #218653;
    }

    .vip-other {
        background: #edf0f2;
        color: #64727d;
    }

    .vip-empty {
        text-align: center !important;
        padding: 45px 15px !important;
        color: #89969e !important;
    }

    .vip-empty i {
        display: block;
        font-size: 32px;
        margin-bottom: 12px;
        color: #b9c7cd;
    }

    @media (max-width: 767px) {
        .vip-page {
            padding: 14px 10px;
        }

        .vip-header {
            padding: 20px;
            flex-direction: column;
            align-items: flex-start;
        }

        .vip-header h3 {
            font-size: 19px;
        }

        .vip-stats-row {
            display: block;
        }

        .vip-stat-card {
            max-width: 100%;
        }

        .vip-table-container {
            padding: 10px;
        }

        .vip-table-heading {
            padding: 14px;
        }
    }
</style>

<div class="container-fluid vip-page">

    <!-- Header -->
    <div class="vip-header">
        <div>
            <h3>
                <i class="fas fa-clipboard-check mr-2"></i>
                Assigned VIP Applications
            </h3>

            <p>
                <i class="fas fa-map-marker-alt mr-1"></i>
                District: {{ $ddDistrict }}
            </p>
        </div>

        <a href="{{ route('DD.vip.applications.list') }}"
           class="vip-back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to VIP Applications
        </a>
    </div>

    <!-- Statistics -->
    <div class="vip-stats-row">
        <div class="vip-stat-card">
            <div class="vip-stat-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>

            <div class="vip-stat-info">
                <h6>Total Assigned Applications</h6>
                <h3>{{ $totalCount }}</h3>
            </div>
        </div>
    </div>

    <!-- Records Table -->
    <div class="vip-table-card">

        <div class="vip-table-heading">
            <h5>
                <i class="fas fa-list-ul mr-2"></i>
                Assigned Records
            </h5>

            <span class="vip-record-count">
                {{ $totalCount }} Records
            </span>
        </div>

        <div class="vip-table-container">
            <div class="vip-table-scroll">

                <table class="vip-table">
                    <thead>
                        <tr>
                            <th>Sr. No</th>
                            <th>Applicant Name</th>
                            <th>CNIC</th>
                            <th>Registration No</th>
                            <th>District</th>
                            <th>Tehsil</th>
                            <th>Assigned Verifier</th>
                            <th>Assignment Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($applications as $index => $application)
                            <tr>
                                <td class="vip-sr">{{ $index + 1 }}</td>

                                <td>
                                    <span class="vip-applicant-name">
                                        {{ $application->pwd_name }}
                                    </span>
                                </td>

                                <td class="vip-cnic">
                                    {{ $application->cnic }}
                                </td>

                                <td>
                                    {{ $application->registration_no }}
                                </td>

                                <td>
                                    {{ $application->district_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $application->tehsil_name ?? '-' }}
                                </td>

                                <td>
                                    <span class="vip-verifier">
                                        <i class="fas fa-user-check mr-1"></i>
                                        {{ $application->verifier_name ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    @if($application->assignment_status == 'pending')
                                        <span class="vip-status vip-pending">
                                            <i class="fas fa-clock"></i>
                                            Pending
                                        </span>
                                    @elseif($application->assignment_status == 'verified')
                                        <span class="vip-status vip-verified">
                                            <i class="fas fa-check-circle"></i>
                                            Verified
                                        </span>
                                    @else
                                        <span class="vip-status vip-other">
                                            {{ ucfirst($application->assignment_status ?? 'N/A') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="vip-empty">
                                    <i class="fas fa-folder-open"></i>
                                    <strong>No Assigned Applications Found</strong>
                                    <div>There are currently no assigned VIP applications.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</div>

@endsection
