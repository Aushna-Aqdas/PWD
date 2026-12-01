<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight"></h2>
    </x-slot>

    @section('content')
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"/>
        @include('Admin.partials.hcbop_topup_shell_styles')

        <div class="topup-shell">
            @include('Admin.partials.hcbop_topup_sidebar')
            <div class="topup-main">
                <div class="ops-header">
                    <h4>Registration Inquiry (Account No)</h4>
                </div>
                <div class="ops-body">
                    <div class="warn-blue">
                        CNIC enter karo — phone / pwdpinfos_id <code>hcbop_registrations</code> se aayega
                        (same filters as <code>hcbopregistrationsinquiry</code>).
                        BOP <strong>REGISTRATION_INQUIRY</strong> call hogi; success pe <code>hc_accounts.account_no</code> save hoga.
                        @if(\App\Services\HcbopBopApiClient::mockEnabled())
                            <br><strong style="color:#b45309;">BOP MOCK ON</strong>
                        @else
                            <br><strong style="color:#166534;">BOP LIVE</strong>
                        @endif
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('hcbop.topup-inquiry.inquire') }}" class="mb-3">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="section-label">CNIC</div>
                                <input type="text" name="cnic" class="form-control" placeholder="35202XXXXXXXX"
                                       value="{{ old('cnic', $result['cnic'] ?? '') }}" required maxlength="20">
                            </div>
                            <div class="col-md-3 mb-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-success">Get Account No</button>
                            </div>
                        </div>
                    </form>

                    @if(!empty($result))
                        <div class="result-card">
                            <div class="section-label">Result</div>
                            <div class="row">
                                <div class="col-md-6 mb-2"><strong>CNIC:</strong> {{ $result['cnic'] }}</div>
                                <div class="col-md-6 mb-2"><strong>Phone:</strong> {{ $result['phone'] }}</div>
                                <div class="col-md-6 mb-2"><strong>PWD ID:</strong> {{ $result['pwdpinfos_id'] }}</div>
                                <div class="col-md-6 mb-2"><strong>Response:</strong> {{ $result['response_code'] }} — {{ $result['response_message'] }}</div>
                                <div class="col-md-6 mb-2"><strong>Retrieval Ref:</strong> {{ $result['retrieval_ref_no'] }}</div>
                                <div class="col-md-6 mb-2"><strong>STAN:</strong> {{ $result['stan'] }}</div>
                            </div>
                            <hr>
                            <div class="section-label">Account Number</div>
                            @if(!empty($result['account_no']))
                                <div class="account-no-big">{{ $result['account_no'] }}</div>
                            @else
                                <div class="text-danger">Account number response mein nahi aaya (check message / apicheck).</div>
                            @endif
                            @if(!empty($result['existing_account_no']))
                                <small class="text-muted">Pehle DB mein: {{ $result['existing_account_no'] }}</small>
                            @endif
                        </div>
                    @endif

                    <div class="d-flex align-items-center justify-content-between flex-wrap mt-4 mb-2">
                        <div class="section-label mb-0">BOP Request / Response Log (date-wise)</div>
                        <form method="GET" action="{{ route('hcbop.topup-inquiry.index') }}" class="d-flex align-items-center" style="gap:8px;">
                            <small class="text-muted">Date</small>
                            <select name="api_log_date" class="form-control form-control-sm" style="width:auto;min-width:140px;" onchange="this.form.submit()">
                                @foreach($apiLogDates as $d)
                                    <option value="{{ $d }}" {{ (string)$apiLogDate === (string)$d ? 'selected' : '' }}>{{ $d }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    <div class="log-box">{{ $apiLog }}</div>
                    <small class="text-muted">File: <code>storage/logs/hcbop_bop_api/YYYY-MM-DD.log</code></small>
                </div>
            </div>
        </div>
    @endsection
</x-app-layout>
