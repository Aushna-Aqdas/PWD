<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exception Log Dashboard</title>
    <meta http-equiv="refresh" content="30">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f5f5f5; color: #1a1a1a; padding: 24px; font-size: 14px; }
        h1 { font-size: 20px; font-weight: 500; margin-bottom: 20px; }

        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 24px; }
        .stat { background: #fff; border: 1px solid #e5e5e5; border-radius: 10px; padding: 14px 18px; }
        .stat-label { font-size: 12px; color: #888; margin-bottom: 4px; }
        .stat-val { font-size: 26px; font-weight: 500; color: #a32d2d; }
        .stat-val.blue { color: #185fa5; }
        .stat-val.green { color: #1d7a4e; }
        .stat-val.amber { color: #854f0b; }

        .controls { display: flex; gap: 10px; margin-bottom: 12px; flex-wrap: wrap; align-items: center; }
        .controls input, .controls select {
            padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;
            font-size: 13px; background: #fff;
        }
        .controls input { flex: 1; min-width: 220px; }
        .btn { padding: 8px 16px; border: 1px solid #ddd; border-radius: 8px; background: #fff; cursor: pointer; font-size: 13px; text-decoration: none; color: #1a1a1a; }
        .btn:hover { background: #f0f0f0; }
        .btn-primary { background: #1a1a1a; color: #fff; border-color: #1a1a1a; }
        .btn-primary:hover { background: #333; }

        .last-updated { font-size: 12px; color: #888; margin-bottom: 16px; }

        .error-list { display: flex; flex-direction: column; gap: 8px; }

        .error-card {
            background: #fff;
            border: 1px solid #e5e5e5;
            border-left: 4px solid #e24b4a;
            border-radius: 0 10px 10px 0;
            padding: 14px 16px;
        }

        .card-top { display: flex; align-items: flex-start; gap: 10px; flex-wrap: wrap; }
        .badge { font-size: 11px; padding: 3px 9px; border-radius: 6px; font-weight: 600; background: #fcebeb; color: #a32d2d; white-space: nowrap; }
        .badge-method { background: #e6f1fb; color: #185fa5; }

        .card-msg { font-size: 14px; font-weight: 500; flex: 1; line-height: 1.4; }
        .card-meta { display: flex; gap: 14px; margin-top: 8px; flex-wrap: wrap; font-size: 12px; color: #666; }
        .card-meta span { display: flex; align-items: center; gap: 4px; }
        .card-meta code { font-family: monospace; background: #f5f5f5; padding: 1px 6px; border-radius: 4px; }

        .card-detail { margin-top: 12px; padding-top: 12px; border-top: 1px solid #f0f0f0; }
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px; }
        .detail-item { font-size: 13px; }
        .detail-key { color: #888; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; }
        .detail-val { font-family: monospace; word-break: break-all; }

        .trace-box {
            background: #1e1e1e; color: #d4d4d4;
            border-radius: 8px; padding: 12px 14px;
            font-size: 12px; font-family: monospace;
            overflow-x: auto; white-space: pre; line-height: 1.6;
            max-height: 200px; overflow-y: auto;
        }
        .trace-label { font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; margin-top: 10px; }

        .input-box {
            background: #f8f8f8; border-radius: 8px; padding: 10px 12px;
            font-size: 12px; font-family: monospace; color: #555;
            max-height: 80px; overflow-y: auto; white-space: pre-wrap; word-break: break-all;
        }

        .empty { text-align: center; padding: 3rem; color: #888; }

        details summary { cursor: pointer; list-style: none; }
        details summary::-webkit-details-marker { display: none; }
        details[open] summary .arrow { transform: rotate(90deg); }
        .arrow { display: inline-block; transition: transform 0.2s; margin-right: 4px; }

        .pager {
            display: flex; flex-wrap: wrap; gap: 8px; align-items: center;
            justify-content: space-between; margin-top: 20px; padding: 12px 0;
        }
        .pager-links { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
        .pager-links a, .pager-links span {
            display: inline-block; padding: 6px 11px; border: 1px solid #ddd;
            border-radius: 8px; background: #fff; font-size: 13px;
            text-decoration: none; color: #1a1a1a;
        }
        .pager-links a:hover { background: #f0f0f0; }
        .pager-links .current { background: #1a1a1a; color: #fff; border-color: #1a1a1a; }
        .pager-links .disabled { color: #bbb; pointer-events: none; }

        @media (max-width: 600px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .detail-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<h1>⚠️ Exception Log Dashboard</h1>

{{-- Stats --}}
<div class="stats">
    <div class="stat">
        <div class="stat-label">Total Exceptions</div>
        <div class="stat-val">{{ $stats['total'] }}</div>
    </div>
    <div class="stat">
        <div class="stat-label">Today Errors</div>
        <div class="stat-val amber">{{ $stats['today'] }}</div>
    </div>
    <div class="stat">
        <div class="stat-label">Affected Users</div>
        <div class="stat-val blue">{{ $stats['unique_users'] }}</div>
    </div>
    <div class="stat">
        <div class="stat-label">Affected Routes</div>
        <div class="stat-val green">{{ $stats['unique_routes'] }}</div>
    </div>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('exception.log') }}">
    <div class="controls">
        <input
            type="text"
            name="search"
            placeholder="Search message, URL, route, exception class..."
            value="{{ request('search') }}"
        >
        <select name="method_filter">
            <option value="">All Methods</option>
            @foreach(['GET','POST','PUT','PATCH','DELETE'] as $m)
                <option value="{{ $m }}" {{ request('method_filter') == $m ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
        </select>
        <select name="per_page">
            @foreach([10, 25, 50] as $n)
                <option value="{{ $n }}" {{ (int) ($perPage ?? 25) === $n ? 'selected' : '' }}>{{ $n }} / page</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('exception.log') }}" class="btn">Reset</a>
    </div>
</form>

<div class="last-updated">
    🕐 Last updated: {{ now()->format('d M Y, h:i:s A') }}
    &nbsp;•&nbsp; Auto-refresh: 30 sec
    @if($errors->total() > 0)
        &nbsp;•&nbsp; Showing {{ $errors->firstItem() }}–{{ $errors->lastItem() }} of {{ number_format($errors->total()) }}
    @else
        &nbsp;•&nbsp; Showing 0 records
    @endif
</div>

{{-- Error Cards --}}
<div class="error-list">
    @forelse($errors as $error)
        <div class="error-card">

            {{-- Top Row --}}
            <div class="card-top">
                <span class="badge">{{ class_basename($error->exception_class) }}</span>
                @if($error->method)
                    <span class="badge badge-method">{{ $error->method }}</span>
                @endif
                <span class="card-msg">{{ $error->message ?? 'No message' }}</span>
            </div>

            {{-- Meta Info --}}
            <div class="card-meta">
                @if($error->route)
                    <span>📍 Route: <code>{{ $error->route }}</code></span>
                @endif
                @if($error->url)
                    <span>🔗 <code>{{ Str::limit($error->url, 60) }}</code></span>
                @endif
                @if($error->ip_address)
                    <span>🌐 {{ $error->ip_address }}</span>
                @endif
                @if($error->user_id)
                    <span>👤 User #{{ $error->user_id }}</span>
                @endif
                <span>🕐 {{ \Carbon\Carbon::parse($error->created_at)->diffForHumans() }}</span>
            </div>

            {{-- Expandable Detail --}}
            <details>
                <summary style="margin-top:10px; font-size:13px; color:#185fa5;">
                    <span class="arrow">▶</span> Detail view (click to expand)
                </summary>

                <div class="card-detail">
                    <div class="detail-grid">
                        <div class="detail-item">
                            <div class="detail-key">Exception Class</div>
                            <div class="detail-val">{{ $error->exception_class }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-key">File</div>
                            <div class="detail-val">{{ $error->file }}@if($error->line) : line {{ $error->line }}@endif</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-key">Full URL</div>
                            <div class="detail-val">{{ $error->url ?? '—' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-key">Created At</div>
                            <div class="detail-val">{{ $error->created_at }}</div>
                        </div>
                    </div>

                    @if($error->input)
                        <div class="trace-label">Input Data</div>
                        <div class="input-box">{{ $error->input }}</div>
                    @endif

                    @if($error->trace)
                        <div class="trace-label">Stack Trace</div>
                        <div class="trace-box">{{ $error->trace }}</div>
                    @endif
                </div>
            </details>

        </div>
    @empty
        <div class="empty">🎉 Not any  exception Log!</div>
    @endforelse
</div>

@if($errors->hasPages())
    <div class="pager">
        <div style="font-size:12px;color:#888;">Page {{ $errors->currentPage() }} of {{ $errors->lastPage() }}</div>
        <div class="pager-links">
            @if($errors->onFirstPage())
                <span class="disabled">« Prev</span>
            @else
                <a href="{{ $errors->previousPageUrl() }}">« Prev</a>
            @endif

            @foreach($errors->getUrlRange(max(1, $errors->currentPage() - 2), min($errors->lastPage(), $errors->currentPage() + 2)) as $page => $url)
                @if($page == $errors->currentPage())
                    <span class="current">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($errors->hasMorePages())
                <a href="{{ $errors->nextPageUrl() }}">Next »</a>
            @else
                <span class="disabled">Next »</span>
            @endif
        </div>
    </div>
@endif

</body>
</html>