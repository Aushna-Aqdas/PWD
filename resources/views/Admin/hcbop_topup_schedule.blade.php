<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight"></h2>
    </x-slot>

    @section('content')
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"/>
        <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
        @include('Admin.partials.hcbop_topup_shell_styles')

        <div class="topup-shell">
            @include('Admin.partials.hcbop_topup_sidebar')
            <div class="topup-main">
                <div class="ops-header">
                    <h4>HCBOP TopUp Schedule Control</h4>
                </div>
                <div class="ops-body">
                <div class="warn-blue">
                    <strong>Trans No</strong> = kaunsi command / logic (S, SS, S3…).
                    <strong>Date Column</strong> = <code>hcbop_topups</code> ka kaunsa column.
                    Check Count → Start. Bari queue 200 records ki pages mein chalti hai, count update hota rehta hai.
                    Stop isi page se, ya queue khatam (remaining 0) pe khud band.
                    <br><strong>Duplicate block:</strong> same <code>date + date_column + batch + trans</code> form se dobara Start nahi.
                    Agar <strong>STOPPED</strong> aur <strong>Remaining &gt; 0</strong> ho to Runs list se <strong>Resume</strong> — sirf remaining chalenge (processed skip).
                    @if(\App\Services\HcbopBopApiClient::mockEnabled())
                        <br><strong style="color:#b45309;">BOP MOCK ON</strong> — real bank API band; inquiry/topup 200 hardcode, DB updates chalenge.
                        Live pe <code>.env</code> mein <code>HCBOP_BOP_MOCK=false</code> rakho.
                    @else
                        <br><strong style="color:#166534;">BOP LIVE</strong> — real Token/Inquiry/TopUp call hogi.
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

                <div id="statusBox" class="status-box {{ ($control['running'] ?? false) ? 'status-running' : 'status-stopped' }}">
                    @if($control['running'] ?? false)
                        <strong>RUNNING</strong> —
                        Date: <strong>{{ $control['date'] }}</strong>,
                        Column: <strong>{{ $control['date_column'] ?? '-' }}</strong>,
                        Trans: <strong>{{ $control['transaction_no'] }} ({{ $control['command_label'] }})</strong>,
                        Batch: <strong>{{ $control['batch_no'] }}</strong><br>
                        Total: <strong>{{ $control['total_count'] ?? 0 }}</strong>,
                        Remaining: <strong>{{ $control['remaining_count'] ?? 0 }}</strong>,
                        Processed: <strong>{{ $control['processed_count'] ?? 0 }}</strong>
                    @else
                        <strong>STOPPED</strong> — koi topup schedule active nahi.
                        @if(!empty($control['date']))
                            <br><small>Last: date={{ $control['date'] }}, batch={{ $control['batch_no'] }},
                            trans={{ $control['transaction_no'] }},
                            remaining={{ $control['remaining_count'] ?? 0 }}</small>
                        @endif
                    @endif
                </div>

                <div id="previewCountBox" class="alert alert-info"></div>

                <form id="startForm" method="POST" action="{{ route('hcbop.topup-schedule.start') }}" class="mb-3">
                    @csrf
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <div class="section-label">Transaction No</div>
                            <select id="transaction_no" name="transaction_no" class="form-control" required {{ ($control['running'] ?? false) ? 'disabled' : '' }}>
                                <option value="">Select</option>
                                @foreach($commandMap as $no => $meta)
                                    <option value="{{ $no }}"
                                        data-default-column="{{ $meta['column'] }}"
                                        {{ (string) old('transaction_no', $control['transaction_no']) === (string) $no ? 'selected' : '' }}>
                                        {{ $no }} — {{ $meta['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="section-label">Date Column (hcbop_topups)</div>
                            <select id="date_column" name="date_column" class="form-control" required {{ ($control['running'] ?? false) ? 'disabled' : '' }}>
                                @foreach($dateColumns as $col)
                                    <option value="{{ $col }}" {{ (string) old('date_column', $control['date_column'] ?? '') === $col ? 'selected' : '' }}>
                                        {{ $col }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="section-label">Date</div>
                            <input id="date" type="text" name="date" class="form-control" placeholder="2026-09-10"
                                   value="{{ old('date', $control['date']) }}" required {{ ($control['running'] ?? false) ? 'disabled' : '' }}>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="section-label">Batch No</div>
                            <input id="batch_no" type="text" name="batch_no" class="form-control" placeholder="Batch-1"
                                   value="{{ old('batch_no', $control['batch_no']) }}" required {{ ($control['running'] ?? false) ? 'disabled' : '' }}>
                        </div>
                        <div class="col-md-3 mb-3 d-flex align-items-end" style="gap:8px;">
                            <button type="button" id="btnPreviewCount" class="btn btn-info" {{ ($control['running'] ?? false) ? 'disabled' : '' }}>
                                Check Count
                            </button>
                            <button type="submit" class="btn btn-success" {{ ($control['running'] ?? false) ? 'disabled' : '' }}>
                                ▶ Start
                            </button>
                        </div>
                    </div>
                </form>

                <form method="POST" action="{{ route('hcbop.topup-schedule.stop') }}" class="mb-4" onsubmit="return confirm('Stop TopUp schedule?');">
                    @csrf
                    <button type="submit" class="btn btn-danger" {{ ($control['running'] ?? false) ? '' : 'disabled' }}>
                        ⏹ Stop
                    </button>
                </form>

                <div class="section-label">Runs List (alag — date / batch / trans / count)</div>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-sm runs-table mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Started</th>
                                <th>Date</th>
                                <th>Date Column</th>
                                <th>Batch</th>
                                <th>Trans</th>
                                <th>Command</th>
                                <th>Total</th>
                                <th>Remaining</th>
                                <th>Processed</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="runsBody">
                            @forelse($runs as $run)
                                @php
                                    $st = $run['status'] ?? 'stopped';
                                    $rem = (int) ($run['remaining_count'] ?? 0);
                                    $canResume = $st === 'stopped' && $rem > 0 && !($control['running'] ?? false);
                                @endphp
                                <tr>
                                    <td>{{ $run['started_at'] ?? '-' }}</td>
                                    <td>{{ $run['date'] ?? '-' }}</td>
                                    <td>{{ $run['date_column'] ?? '-' }}</td>
                                    <td>{{ $run['batch_no'] ?? '-' }}</td>
                                    <td>{{ $run['transaction_no'] ?? '-' }}</td>
                                    <td>{{ $run['command_label'] ?? '-' }}</td>
                                    <td>{{ $run['total_count'] ?? 0 }}</td>
                                    <td>{{ $run['remaining_count'] ?? 0 }}</td>
                                    <td>{{ $run['processed_count'] ?? 0 }}</td>
                                    <td>
                                        <span class="badge badge-{{ $st === 'running' ? 'running' : ($st === 'completed' ? 'completed' : 'stopped') }}">
                                            {{ strtoupper($st) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($canResume)
                                            <form method="POST" action="{{ route('hcbop.topup-schedule.resume') }}" class="d-inline"
                                                  onsubmit="return confirm('Resume? Sirf remaining {{ $rem }} chalenge.');">
                                                @csrf
                                                <input type="hidden" name="run_id" value="{{ $run['id'] }}">
                                                <button type="submit" class="btn btn-sm btn-success">▶ Resume</button>
                                            </form>
                                        @elseif($st === 'stopped' && $rem <= 0)
                                            <small class="text-muted">—</small>
                                        @else
                                            <small class="text-muted">—</small>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="11" class="text-muted text-center">Abhi koi run nahi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                    <div class="section-label mb-0">Logs for this combination</div>
                    <div class="d-flex align-items-center flex-wrap" style="gap:8px;">
                        <small class="text-muted">Combination</small>
                        <select id="comboKey" class="form-control form-control-sm" style="width:auto;min-width:320px;max-width:100%;">
                            <option value="">— select —</option>
                            @foreach($comboLogs as $c)
                                <option value="{{ $c['key'] }}" {{ (string)$comboKey === (string)$c['key'] ? 'selected' : '' }}>
                                    {{ $c['label'] }}@if(!empty($c['status'])) [{{ $c['status'] }}]@endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @if(!empty($selectedComboLabel))
                    <div class="alert alert-secondary py-2" id="comboLabelBox">
                        Selected: <strong id="comboLabelText">{{ $selectedComboLabel }}</strong>
                        — neeche Schedule + BOP log isi combo ke hain.
                    </div>
                @endif

                <div class="section-label">Schedule Log (isi combination)</div>
                <div id="logBox" class="log-box">{{ $log }}</div>
                <small class="text-muted">File: <code>storage/logs/hcbop_topup_schedule/combo/&lt;combo&gt;.log</code></small>

                <div class="section-label mt-4">BOP Request / Response Log (isi combination)</div>
                <div id="apiLogBox" class="log-box">{{ $apiLog }}</div>
                <small class="text-muted">File: <code>storage/logs/hcbop_bop_api/combo/&lt;combo&gt;.log</code></small>
                </div>
            </div>
        </div>

        <script>
            const csrf = $('meta[name="csrf-token"]').attr('content');

            function statusHtml(c, running) {
                if (running) {
                    return '<strong>RUNNING</strong> — Date: <strong>' + (c.date || '-') + '</strong>, ' +
                        'Column: <strong>' + (c.date_column || '-') + '</strong>, ' +
                        'Trans: <strong>' + (c.transaction_no || '-') + ' (' + (c.command_label || '-') + ')</strong>, ' +
                        'Batch: <strong>' + (c.batch_no || '-') + '</strong><br>' +
                        'Total: <strong>' + (c.total_count || 0) + '</strong>, ' +
                        'Remaining: <strong>' + (c.remaining_count || 0) + '</strong>, ' +
                        'Processed: <strong>' + (c.processed_count || 0) + '</strong>';
                }
                let html = '<strong>STOPPED</strong> — koi topup schedule active nahi.';
                if (c.date) {
                    html += '<br><small>Last: date=' + c.date + ', column=' + (c.date_column || '-') +
                        ', batch=' + (c.batch_no || '-') +
                        ', trans=' + (c.transaction_no || '-') +
                        ', remaining=' + (c.remaining_count || 0) + '</small>';
                }
                return html;
            }

            const resumeUrl = @json(route('hcbop.topup-schedule.resume'));

            function renderRuns(runs, running) {
                const body = $('#runsBody');
                if (!runs || !runs.length) {
                    body.html('<tr><td colspan="11" class="text-muted text-center">Abhi koi run nahi.</td></tr>');
                    return;
                }
                let html = '';
                runs.forEach(function (run) {
                    const st = run.status || 'stopped';
                    const rem = parseInt(run.remaining_count || 0, 10);
                    const cls = st === 'running' ? 'running' : (st === 'completed' ? 'completed' : 'stopped');
                    const canResume = st === 'stopped' && rem > 0 && !running;
                    let action = '<small class="text-muted">—</small>';
                    if (canResume) {
                        action = '<form method="POST" action="' + resumeUrl + '" class="d-inline" ' +
                            'onsubmit="return confirm(\'Resume? Sirf remaining ' + rem + ' chalenge.\');">' +
                            '<input type="hidden" name="_token" value="' + csrf + '">' +
                            '<input type="hidden" name="run_id" value="' + (run.id || '') + '">' +
                            '<button type="submit" class="btn btn-sm btn-success">▶ Resume</button></form>';
                    }
                    html += '<tr>' +
                        '<td>' + (run.started_at || '-') + '</td>' +
                        '<td>' + (run.date || '-') + '</td>' +
                        '<td>' + (run.date_column || '-') + '</td>' +
                        '<td>' + (run.batch_no || '-') + '</td>' +
                        '<td>' + (run.transaction_no || '-') + '</td>' +
                        '<td>' + (run.command_label || '-') + '</td>' +
                        '<td>' + (run.total_count || 0) + '</td>' +
                        '<td>' + (run.remaining_count || 0) + '</td>' +
                        '<td>' + (run.processed_count || 0) + '</td>' +
                        '<td><span class="badge badge-' + cls + '">' + String(st).toUpperCase() + '</span></td>' +
                        '<td>' + action + '</td>' +
                        '</tr>';
                });
                body.html(html);
            }

            $('#transaction_no').on('change', function () {
                const def = $(this).find(':selected').data('default-column');
                if (def) {
                    $('#date_column').val(def);
                }
            });

            $('#btnPreviewCount').on('click', function () {
                const payload = {
                    transaction_no: $('#transaction_no').val(),
                    date: $('#date').val(),
                    batch_no: $('#batch_no').val(),
                    date_column: $('#date_column').val(),
                    _token: csrf
                };
                if (!payload.transaction_no || !payload.date || !payload.batch_no || !payload.date_column) {
                    alert('Pehle Transaction, Date Column, Date aur Batch bharo.');
                    return;
                }
                $.post(@json(route('hcbop.topup-schedule.preview-count')), payload)
                    .done(function (res) {
                        let extra = '';
                        if (res.already_run) {
                            const er = res.existing_run || {};
                            const st = er.status || '-';
                            const rem = er.remaining_count || 0;
                            if (st === 'stopped' && rem > 0) {
                                extra = '<br><strong style="color:#b45309;">Already run (STOPPED):</strong> form se Start nahi — Runs list se <strong>Resume</strong> (sirf remaining ' + rem + ').';
                            } else {
                                extra = '<br><strong style="color:#b91c1c;">Already run:</strong> yeh date + column + batch + trans pehle chal chuki hai'
                                    + ' (status=' + st + '). Dobara Start nahi hoga.';
                            }
                        }
                        $('#previewCountBox').show().removeClass('alert-danger').addClass('alert-info').html(
                            'Query count: <strong>' + res.count + '</strong> — ' +
                            'Date <strong>' + res.date + '</strong> on column <strong>' + res.date_column + '</strong>, ' +
                            'Batch <strong>' + res.batch_no + '</strong>, ' +
                            'Trans <strong>' + res.transaction_no + ' (' + res.command_label + ')</strong>' +
                            extra
                        );
                    })
                    .fail(function (xhr) {
                        const msg = (xhr.responseJSON && (xhr.responseJSON.error || xhr.responseJSON.message)) || 'Count fail';
                        $('#previewCountBox').show().removeClass('alert-info').addClass('alert-danger').text(msg);
                    });
            });

            function refreshLogs() {
                const comboKey = $('#comboKey').val() || '';
                $.getJSON(@json(route('hcbop.topup-schedule.logs')), {
                    combo_key: comboKey
                }, function (data) {
                    $('#logBox').text(data.log || '');
                    $('#apiLogBox').text(data.api_log || '');
                    const c = data.control || {};
                    const box = $('#statusBox');
                    if (data.running) {
                        box.removeClass('status-stopped').addClass('status-running');
                    } else {
                        box.removeClass('status-running').addClass('status-stopped');
                    }
                    box.html(statusHtml(c, data.running));
                    renderRuns(data.runs || [], !!data.running);

                    const cur = $('#comboKey').val();
                    let opts = '<option value="">— select —</option>';
                    let label = '';
                    (data.combo_logs || []).forEach(function (item) {
                        const selected = item.key === cur ? ' selected' : '';
                        const st = item.status ? ' [' + item.status + ']' : '';
                        opts += '<option value="' + item.key + '"' + selected + '>' + item.label + st + '</option>';
                        if (item.key === cur) {
                            label = item.label;
                        }
                    });
                    $('#comboKey').html(opts);
                    if (label) {
                        $('#comboLabelText').text(label);
                        $('#comboLabelBox').show();
                    }
                });
            }
            $('#comboKey').on('change', refreshLogs);
            setInterval(refreshLogs, 5000);
        </script>
    @endsection
</x-app-layout>
