<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Expiry / Dormancy Logs') }}</h2>
    </x-slot>

    @section('content')
        <div class="bg-white m-3 p-3" style="min-height: calc(100vh - 75px);">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css">

            <style>
                .ed-wrap { max-width: 1280px; margin: 0 auto; padding: 12px 8px 32px; }
                .ed-title { text-align: center; font-weight: 700; margin: 12px 0 20px; color: #1a202c; }
                .ed-tabs { display: flex; gap: 8px; margin-bottom: 14px; flex-wrap: wrap; }
                .ed-tab {
                    display: inline-flex; align-items: center; gap: 8px;
                    padding: 8px 16px; border-radius: 6px; border: 1px solid #cbd5e0;
                    background: #fff; color: #4a5568; font-weight: 600; font-size: .85rem;
                    text-decoration: none !important; cursor: pointer;
                }
                .ed-tab:hover { border-color: #2b6cb0; color: #2b6cb0; }
                .ed-tab.active-prod { background: #ebf8ff; border-color: #2b6cb0; color: #2c5282; }
                .ed-tab.active-uat { background: #faf5ff; border-color: #805ad5; color: #553c9a; }
                .ed-badge {
                    background: #edf2f7; color: #2d3748; border-radius: 999px;
                    padding: 1px 8px; font-size: .72rem; font-weight: 700;
                }
                .ed-search {
                    display: flex; gap: 8px; align-items: center; flex-wrap: wrap;
                    margin-bottom: 14px;
                }
                .ed-search input {
                    min-width: 240px; flex: 1; max-width: 360px;
                    padding: 8px 12px; border: 1px solid #cbd5e0; border-radius: 6px;
                    font-size: .9rem;
                }
                .ed-search input:focus { outline: none; border-color: #2b6cb0; box-shadow: 0 0 0 3px rgba(43,108,176,.15); }
                .ed-search .btn { font-weight: 600; }
                .ed-meta { font-size: .8rem; color: #718096; margin-bottom: 10px; }
                .ed-table { width: 100%; border-collapse: collapse; background: #fff; }
                .ed-table th {
                    background: #2d3748; color: #fff; font-size: .72rem; text-transform: uppercase;
                    letter-spacing: .04em; padding: 10px 12px; text-align: left; white-space: nowrap;
                }
                .ed-table td {
                    padding: 10px 12px; border-bottom: 1px solid #e2e8f0;
                    font-size: .84rem; color: #2d3748; vertical-align: top;
                }
                .ed-table tr:hover td { background: #f7fafc; }
                .mono { font-family: Consolas, monospace; font-size: .8rem; }
                .state-pill {
                    display: inline-block; background: #feebc8; color: #7b341e;
                    border-radius: 999px; padding: 2px 10px; font-size: .72rem; font-weight: 700;
                }
                .empty { text-align: center; padding: 40px 16px; color: #a0aec0; }
                .pager { margin-top: 14px; }
            </style>

            <div class="ed-wrap">
                <h1 class="ed-title"><i class="fa fa-hourglass-half"></i> Account Expiry / Dormancy Logs</h1>

                <div class="ed-tabs">
                    <a class="ed-tab {{ $source === 'production' ? 'active-prod' : '' }}"
                       href="{{ route('director.himmatcard.expiry_dormancy', ['source' => 'production', 'cnic' => $cnic]) }}">
                        <i class="fa fa-server"></i> Production
                        <span class="ed-badge">{{ number_format($counts['production']) }}</span>
                    </a>
                    <a class="ed-tab {{ $source === 'uat' ? 'active-uat' : '' }}"
                       href="{{ route('director.himmatcard.expiry_dormancy', ['source' => 'uat', 'cnic' => $cnic]) }}">
                        <i class="fa fa-flask"></i> UAT
                        <span class="ed-badge">{{ number_format($counts['uat']) }}</span>
                    </a>
                </div>

                <form class="ed-search" method="GET" action="{{ route('director.himmatcard.expiry_dormancy') }}" id="cnicSearchForm">
                    <input type="hidden" name="source" value="{{ $source }}">
                    <input type="text"
                           name="cnic"
                           id="cnicInput"
                           value="{{ $cnic }}"
                           placeholder="Search by CNIC…"
                           autocomplete="off"
                           maxlength="20">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-search"></i> Search</button>
                    @if($cnic !== '')
                        <a class="btn btn-outline-secondary btn-sm"
                           href="{{ route('director.himmatcard.expiry_dormancy', ['source' => $source]) }}">Clear</a>
                    @endif
                </form>

                <div class="ed-meta">
                    Showing <strong>{{ $source === 'uat' ? 'UAT' : 'Production' }}</strong>
                    @if($cnic !== '')
                        · CNIC filter: <strong class="mono">{{ $cnic }}</strong>
                    @endif
                    · {{ $logs->total() }} record(s)
                </div>

                <div class="table-responsive">
                    <table class="ed-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>CNIC</th>
                                <th>Account No</th>
                                <th>Phone No</th>
                                <th>State Code</th>
                                <th>Datetime</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $i => $row)
                                <tr>
                                    <td>{{ $logs->firstItem() + $i }}</td>
                                    <td class="mono">{{ $row->cnic }}</td>
                                    <td class="mono">{{ $row->account_no }}</td>
                                    <td class="mono">{{ $row->phone_no }}</td>
                                    <td><span class="state-pill">{{ $row->state_code }}</span></td>
                                    <td class="mono">{{ $row->datetime }}</td>
                                    <td>{{ $row->description }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty">
                                        <i class="fa fa-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                                        No expiry/dormancy records found
                                        @if($cnic !== '') for this CNIC @endif
                                        in {{ $source === 'uat' ? 'UAT' : 'Production' }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pager">
                    {{ $logs->links() }}
                </div>
            </div>

            <script>
                (function () {
                    var input = document.getElementById('cnicInput');
                    var form = document.getElementById('cnicSearchForm');
                    var timer = null;
                    if (!input || !form) return;

                    input.addEventListener('input', function () {
                        clearTimeout(timer);
                        timer = setTimeout(function () {
                            // live search after 500ms pause (min 5 digits or empty = show all)
                            var v = (input.value || '').replace(/\D+/g, '');
                            if (v.length === 0 || v.length >= 5) {
                                form.submit();
                            }
                        }, 500);
                    });
                })();
            </script>
        </div>
    @endsection
</x-app-layout>
