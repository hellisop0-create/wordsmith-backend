<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wordsmith Database Console</title>
    <style>
        :root { color-scheme: dark; --bg:#111827; --panel:#1f2937; --panel2:#182230; --line:#374151; --text:#f9fafb; --muted:#9ca3af; --blue:#60a5fa; --green:#34d399; --amber:#fbbf24; --violet:#a78bfa; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--bg); color:var(--text); font-family:Inter,Segoe UI,sans-serif; }
        .shell { display:grid; grid-template-columns:230px minmax(0,1fr); min-height:100vh; }
        aside { border-right:1px solid var(--line); background:#17202e; padding:20px 14px; }
        .brand { display:flex; align-items:center; gap:10px; padding:4px 8px 22px; font-weight:800; }
        .brand-dot { width:12px; height:12px; border-radius:50%; background:var(--amber); box-shadow:0 0 18px rgba(251,191,36,.5); }
        .collections-title { margin:10px 8px 8px; color:var(--muted); font-size:11px; text-transform:uppercase; letter-spacing:.12em; }
        .collection { display:flex; justify-content:space-between; align-items:center; color:#d1d5db; text-decoration:none; border-radius:8px; padding:9px 10px; margin:2px 0; font-size:14px; }
        .collection:hover,.collection.active { background:#263449; color:white; }
        .count { border-radius:999px; background:#374151; padding:2px 7px; color:#d1d5db; font-size:11px; }
        main { min-width:0; padding:24px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
        h1 { margin:0; font-size:21px; }
        .live { color:var(--muted); font-size:12px; }
        .live::before { content:""; display:inline-block; width:8px; height:8px; border-radius:50%; background:var(--green); margin-right:7px; }
        .cards { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; margin-bottom:12px; }
        .card { background:var(--panel); border:1px solid var(--line); border-radius:12px; padding:16px; min-width:0; }
        .card-label { color:var(--muted); font-size:12px; }
        .card-value { margin-top:8px; font-size:28px; font-weight:800; }
        .charts { display:grid; grid-template-columns:minmax(0,2fr) minmax(260px,1fr); gap:12px; margin-bottom:12px; }
        .chart { height:260px; }
        .chart-title { font-size:13px; font-weight:700; margin-bottom:14px; }
        .bars { height:205px; display:flex; align-items:flex-end; gap:8px; border-bottom:1px solid var(--line); padding:10px 4px 0; }
        .bar-group { flex:1; min-width:18px; height:100%; display:flex; align-items:flex-end; justify-content:center; gap:2px; }
        .bar { width:7px; max-width:9px; min-height:2px; border-radius:4px 4px 0 0; }
        .bar.users { background:var(--blue); } .bar.posts { background:var(--green); } .bar.comments { background:var(--violet); }
        .legend { display:flex; gap:14px; color:var(--muted); font-size:11px; margin-top:9px; }
        .legend span::before { content:""; display:inline-block; width:8px; height:8px; border-radius:2px; margin-right:5px; }
        .legend .users::before { background:var(--blue); } .legend .posts::before { background:var(--green); } .legend .comments::before { background:var(--violet); }
        .status-list { margin-top:8px; }
        .status-row { display:grid; grid-template-columns:80px 1fr 30px; align-items:center; gap:10px; margin:16px 0; color:#d1d5db; font-size:12px; }
        .track { height:8px; overflow:hidden; border-radius:999px; background:#374151; }
        .fill { height:100%; border-radius:999px; background:var(--blue); }
        .table-card { overflow:hidden; }
        .table-head { display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--line); padding-bottom:12px; margin-bottom:8px; }
        .table-wrap { overflow:auto; max-height:420px; }
        table { width:100%; border-collapse:collapse; font-size:12px; }
        th,td { text-align:left; border-bottom:1px solid rgba(55,65,81,.75); padding:10px 12px; white-space:nowrap; max-width:240px; overflow:hidden; text-overflow:ellipsis; }
        th { position:sticky; top:0; background:var(--panel); color:#aeb7c4; font-weight:700; }
        td { color:#dbe1e8; }
        @media (max-width:900px) { .shell { grid-template-columns:1fr; } aside { border-right:0; border-bottom:1px solid var(--line); } aside nav { display:flex; overflow-x:auto; } .collections-title { display:none; } .collection { min-width:130px; } .cards { grid-template-columns:repeat(2,minmax(0,1fr)); } .charts { grid-template-columns:1fr; } }
    </style>
</head>
<body>
<div class="shell">
    <aside>
        <div class="brand"><span class="brand-dot"></span>Wordsmith Console</div>
        <div class="collections-title">Collections</div>
        <nav>
            @foreach($collections as $item)
                <a class="collection {{ $collection === $item['name'] ? 'active' : '' }}"
                   href="{{ route('admin-console') }}?collection={{ urlencode($item['name']) }}">
                    <span>{{ $item['name'] }}</span>
                    <span class="count">{{ $item['count'] }}</span>
                </a>
            @endforeach
        </nav>
    </aside>
    <main>
        <div class="topbar">
            <h1>{{ $collection }}</h1>
            <div class="live">SQLite live</div>
        </div>

        <div class="cards">
            <div class="card"><div class="card-label">Users</div><div class="card-value">{{ number_format($totals['users']) }}</div></div>
            <div class="card"><div class="card-label">Posts</div><div class="card-value">{{ number_format($totals['posts']) }}</div></div>
            <div class="card"><div class="card-label">Comments</div><div class="card-value">{{ number_format($totals['comments']) }}</div></div>
            <div class="card"><div class="card-label">Reports</div><div class="card-value">{{ number_format($totals['reports']) }}</div></div>
        </div>

        <div class="charts">
            <div class="card chart">
                <div class="chart-title">14-day activity</div>
                @php
                    $maxActivity = max(1, $activity->flatMap(fn ($day) => [$day['users'], $day['posts'], $day['comments']])->max());
                @endphp
                <div class="bars">
                    @foreach($activity as $day)
                        <div class="bar-group" title="{{ $day['date'] }}">
                            <div class="bar users" style="height:{{ max(1, ($day['users'] / $maxActivity) * 180) }}px"></div>
                            <div class="bar posts" style="height:{{ max(1, ($day['posts'] / $maxActivity) * 180) }}px"></div>
                            <div class="bar comments" style="height:{{ max(1, ($day['comments'] / $maxActivity) * 180) }}px"></div>
                        </div>
                    @endforeach
                </div>
                <div class="legend"><span class="users">Users</span><span class="posts">Posts</span><span class="comments">Comments</span></div>
            </div>
            <div class="card chart">
                <div class="chart-title">Post status</div>
                @php $maxStatus = max(1, $postStatuses->max('count')); @endphp
                <div class="status-list">
                    @foreach($postStatuses as $index => $status)
                        <div class="status-row">
                            <span>{{ $status['name'] }}</span>
                            <div class="track"><div class="fill" style="width:{{ ($status['count'] / $maxStatus) * 100 }}%; background:{{ ['#60a5fa','#34d399','#fbbf24'][$index] }}"></div></div>
                            <strong>{{ $status['count'] }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card table-card">
            <div class="table-head">
                <div><strong>{{ $collection }}</strong> <span class="live">{{ $rows->count() }} rows shown</span></div>
                <a href="{{ route('admin-console') }}?collection={{ urlencode($collection) }}" style="color:#60a5fa;font-size:12px;text-decoration:none">Refresh</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            @foreach($columns as $column)
                                <th>{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                            <tr>
                                @foreach($columns as $column)
                                    @php $value = $row->{$column} ?? ''; @endphp
                                    @php
                                        $displayValue = in_array($column, ['password', 'token', 'token_hash'], true)
                                            ? '[protected]'
                                            : (is_string($value) ? $value : json_encode($value));
                                    @endphp
                                    <td title="{{ $displayValue }}">{{ $displayValue }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr><td colspan="{{ count($columns) ?: 1 }}">No rows found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>
