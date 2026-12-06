<!doctype html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#12352f">
    <link rel="icon" href="{{ asset('mergeygol-logo.svg') }}" type="image/svg+xml">
    <title>MergeYGol · Futbol i dades</title>
    <style>
        :root {
            color-scheme: light;
            --green:#087f62;
            --green-dark:#075b49;
            --mint:#e7f6ef;
            --lime:#d8f27a;
            --navy:#12352f;
            --ink:#18312e;
            --muted:#667a75;
            --line:#dce8e2;
            --soft:#f2f7f4;
            --surface:#fff;
            --amber:#f7b84b;
            --red:#c34445;
            --shadow:0 18px 55px rgba(20,54,45,.09);
        }
        * { box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body {
            margin:0;
            min-height:100vh;
            background:
                radial-gradient(ellipse at 12% 0%, rgba(119,205,158,.22), transparent 34rem),
                radial-gradient(ellipse at 100% 16%, rgba(247,184,75,.12), transparent 30rem),
                #f3f7f4;
            color:var(--ink);
            font-family:Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height:1.55;
        }
        a { color:var(--green); text-underline-offset:3px; }
        a:hover { color:var(--green-dark); }
        button, input, select, textarea { font:inherit; }
        button, input[type="submit"] {
            min-height:40px;
            padding:8px 16px;
            border:1px solid var(--green);
            border-radius:10px;
            background:var(--green);
            color:#fff;
            cursor:pointer;
            font-weight:750;
            transition:background .16s ease, box-shadow .16s ease, transform .16s ease;
        }
        button:hover, input[type="submit"]:hover { background:var(--green-dark); box-shadow:0 5px 14px rgba(8,127,98,.2); transform:translateY(-1px); }
        button:active { transform:translateY(0); }
        button:disabled, input[type="submit"]:disabled { cursor:not-allowed; opacity:.55; }
        input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):not([type="submit"]), select, textarea {
            width:100%;
            min-height:42px;
            padding:9px 12px;
            border:1px solid #cbd9d2;
            border-radius:10px;
            background:#fff;
            color:var(--ink);
        }
        textarea { resize:vertical; }
        :focus-visible { outline:3px solid rgba(8,127,98,.35); outline-offset:2px; }
        .site-shell {
            width:min(1160px, calc(100% - 40px));
            min-height:calc(100vh - 48px);
            margin:24px auto;
            padding:clamp(22px, 4vw, 44px);
            border:1px solid rgba(255,255,255,.9);
            border-radius:28px;
            background:rgba(255,255,255,.94);
            box-shadow:var(--shadow);
        }
        .site-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            margin-bottom:34px;
            padding-bottom:22px;
            border-bottom:1px solid var(--line);
        }
        .brand { display:flex; align-items:center; gap:12px; color:var(--ink); text-decoration:none; }
        .brand-mark { display:block; width:52px; height:52px; flex:none; }
        .brand-copy { display:grid; line-height:1.15; }
        .brand-wordmark { font-size:24px; font-weight:900; letter-spacing:-1.1px; }
        .brand-wordmark span { color:var(--green); }
        .brand-tagline { margin-top:5px; color:var(--muted); font-size:10px; font-weight:800; letter-spacing:1.45px; }
        .season-pill {
            display:flex;
            align-items:center;
            gap:9px;
            padding:9px 13px;
            border:1px solid #d5e8dc;
            border-radius:999px;
            background:var(--mint);
            color:var(--green-dark);
            font-size:11px;
            font-weight:850;
            letter-spacing:.7px;
        }
        .season-dot { width:8px; height:8px; border-radius:50%; background:#38a76f; box-shadow:0 0 0 4px rgba(56,167,111,.13); }
        h1, h2, h3 { color:var(--navy); line-height:1.2; }
        h1 { margin:0 0 22px; font-size:clamp(28px, 4vw, 38px); letter-spacing:-1.25px; }
        h2 { margin:0 0 16px; font-size:clamp(20px, 2.6vw, 25px); letter-spacing:-.55px; }
        h3 { letter-spacing:-.2px; }
        p { color:#405851; }
        .jornada-selector { position:relative; display:flex; flex-wrap:wrap; gap:7px; margin-top:12px; padding:9px; border:1px solid var(--line); border-radius:16px; background:linear-gradient(135deg,#f3f8f4,#edf5ef); }
        .matchday { flex:0 0 auto; margin:0; border:1px solid #dce8e2; border-radius:10px; background:#fff; transition:border-color .15s ease, box-shadow .15s ease; }
        .matchday:hover { border-color:#8ec9aa; box-shadow:0 4px 12px rgba(8,127,98,.09); }
        .matchday summary { display:flex; justify-content:center; align-items:center; min-width:48px; padding:9px 8px; cursor:pointer; color:#38534a; font-size:12px; font-weight:850; list-style:none; white-space:nowrap; }
        .matchday summary::-webkit-details-marker { display:none; }
        .matchday[open] { border-color:var(--green); background:var(--green); box-shadow:0 5px 14px rgba(8,127,98,.2); }
        .matchday[open] summary { color:white; }
        .matchday .matches { position:absolute; left:0; right:0; top:calc(100% + 10px); z-index:10; display:grid; gap:10px; max-height:min(65vh,680px); overflow:auto; padding:14px; border:1px solid var(--line); border-radius:16px; background:#f8fbf9; box-shadow:0 18px 40px rgba(18,53,47,.17); }
        .match-card { display:block; padding:15px 18px; border:1px solid var(--line); border-radius:13px; background:white; color:inherit; text-decoration:none; transition:border-color .16s ease, box-shadow .16s ease, transform .16s ease; }
        .match-card:hover { transform:translateY(-2px); border-color:#83c2a0; box-shadow:0 8px 20px rgba(18,53,47,.08); }
        .match-card-link { display:block; color:inherit; text-decoration:none; }
        .match-card-link:hover { color:inherit; }
        .match-card-interactions { display:flex; align-items:flex-end; justify-content:space-between; gap:14px; margin-top:14px; padding-top:12px; border-top:1px solid #edf2ef; }
        .match-card-prediction { min-width:0; flex:1; }
        .match-card-prediction-heading { display:flex; align-items:center; justify-content:space-between; gap:10px; color:var(--navy); font-size:12px; }
        .match-card-prediction-heading span,.prediction-vote-count { color:var(--muted); font-size:11px; }
        .match-prediction-results,.prediction-results { display:flex; flex-wrap:wrap; gap:7px 13px; margin-top:5px; color:var(--muted); font-size:11px; }
        .match-prediction-results strong,.prediction-results strong { color:var(--green-dark); }
        .match-prediction-actions { gap:6px; margin-top:7px; }
        .match-prediction-actions button { min-width:0; min-height:30px; padding:3px 10px; border-radius:8px; font-size:11px; }
        .match-prediction-actions button.is-selected,.prediction-actions button.is-selected { border-color:var(--navy); background:var(--navy); color:#fff; }
        .prediction-current { margin:7px 0 0; color:var(--muted); font-size:12px; }
        .prediction-login { margin:7px 0 0; font-size:12px; }
        .match-comments-link { flex:none; padding:6px 9px; border:1px solid var(--line); border-radius:9px; background:var(--soft); color:var(--green-dark); font-size:11px; font-weight:750; text-decoration:none; }
        .match-comments-link:hover { border-color:#9fcfb2; background:var(--mint); }
        .match-meta,.match-foot { display:flex; justify-content:space-between; gap:16px; color:var(--muted); font-size:12px; }
        .match-meta span:first-child { color:var(--green-dark); font-weight:750; }
        .match-events { margin:12px 0 0; padding:10px 0 0 20px; border-top:1px solid #edf2ef; color:#526861; font-size:13px; line-height:1.6; }
        .match-events li + li { margin-top:3px; }
        .teams-score { display:grid; grid-template-columns:1fr auto 1fr; align-items:center; gap:16px; margin:14px 0; text-align:center; }
        .team-score-side { display:flex; align-items:center; gap:8px; }
        .team-score-local { justify-content:flex-end; }
        .team-score-away { justify-content:flex-start; }
        .team-score-side img { width:30px; height:30px; object-fit:contain; }
        .match-detail-score { display:flex; align-items:center; justify-content:center; gap:clamp(10px,2vw,20px); margin-bottom:14px; font-size:clamp(21px,3vw,32px); text-align:center; }
        .match-detail-team { display:flex; align-items:center; gap:10px; }
        .match-detail-team img { width:42px; height:42px; object-fit:contain; }
        .match-detail-result { padding:7px 15px; border:1px solid #dce9e2; border-radius:14px; background:var(--soft); color:var(--green-dark); font-weight:900; white-space:nowrap; }
        .match-summary { display:table; margin:0 auto 20px; padding:7px 12px; border:1px solid var(--line); border-radius:999px; background:#f5f8f6; color:var(--muted); font-size:13px; text-align:center; }
        .score { min-width:74px; color:var(--navy); font-size:24px; font-weight:900; }
        .event-goal-icon,.event-assist-icon,.event-penalty-icon { display:inline-flex; width:16px; height:16px; margin-right:3px; vertical-align:-3px; color:var(--green-dark); }
        .event-goal-icon svg,.event-assist-icon svg,.event-penalty-icon svg { width:100%; height:100%; fill:none; stroke:currentColor; stroke-width:1.7; stroke-linecap:round; stroke-linejoin:round; }
        .event-penalty-missed { color:var(--red); }
        .event-card-icon { display:inline-block; width:10px; height:14px; margin-right:3px; border-radius:2px; vertical-align:-2px; }
        .event-card-yellow { border:1px solid #d4a900; background:#facc15; }
        .event-card-red { border:1px solid #b91c1c; background:#dc2626; }
        .status { display:inline-flex; align-items:center; padding:4px 9px; border-radius:999px; background:#f0f3f2; color:#586b65; font-size:11px; font-weight:800; }
        .status-finished { background:#e4f5eb; color:#08744f; }
        .status-live { background:#fff0ef; color:#b42318; }
        .status-live::before { width:7px; height:7px; margin-right:6px; border-radius:50%; background:#dc4c4c; content:""; }
        .statistics { margin-top:36px; }
        .statistics h2 { display:flex; align-items:center; gap:11px; }
        .statistics h2::before { width:5px; height:25px; border-radius:9px; background:linear-gradient(var(--green),var(--lime)); content:""; }
        .table-wrap { overflow-x:auto; border:1px solid var(--line); border-radius:15px; background:white; box-shadow:0 6px 18px rgba(18,53,47,.035); }
        table { width:100%; border-collapse:collapse; }
        th,td { padding:11px 13px; border-bottom:1px solid #eaf0ec; text-align:left; white-space:nowrap; }
        td { color:#314a42; font-size:14px; }
        .standings-team { display:flex; align-items:center; gap:9px; }
        .standings-team img { width:24px; height:24px; object-fit:contain; flex:none; }
        .match-lineup-layout { display:grid; grid-template-columns:minmax(0,1.2fr) minmax(280px,.8fr); align-items:start; gap:18px; margin-top:24px; }
        .lineup-panel,.timeline-panel { min-width:0; padding:20px; border:1px solid var(--line); border-radius:16px; background:#fff; box-shadow:0 6px 18px rgba(18,53,47,.04); }
        .timeline-panel ul { display:grid; gap:8px; margin:0; padding:0; list-style:none; }
        .timeline-panel li { padding:9px 11px; border:1px solid var(--line); border-left:3px solid #71bd91; border-radius:9px; background:#fbfdfb; color:#40574f; font-size:13px; }
        .lineup-team-labels,.lineup-benches { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .lineup-team-labels { margin-bottom:10px; }
        .lineup-team-label { display:flex; flex-direction:column; font-size:14px; }
        .lineup-team-label small { color:var(--muted); }
        .lineup-team-label-away { align-items:flex-end; text-align:right; }
        .lineup-pitch { position:relative; width:100%; aspect-ratio:1.4; overflow:hidden; border:3px solid #fff; border-radius:15px; background:repeating-linear-gradient(90deg,#19734f 0 12.5%,#20805a 12.5% 25%); box-shadow:0 9px 22px rgba(18,53,47,.17); }
        .lineup-pitch-markings { position:absolute; inset:8px; border:1px solid rgba(255,255,255,.72); pointer-events:none; }
        .lineup-pitch-markings::before { position:absolute; top:0; bottom:0; left:50%; border-left:1px solid rgba(255,255,255,.72); content:""; }
        .lineup-center-circle { position:absolute; top:50%; left:50%; width:18%; aspect-ratio:1; transform:translate(-50%,-50%); border:1px solid rgba(255,255,255,.72); border-radius:50%; }
        .lineup-penalty-area { position:absolute; top:29%; width:16%; height:42%; border:1px solid rgba(255,255,255,.72); }
        .lineup-penalty-area-home { left:0; }
        .lineup-penalty-area-away { right:0; }
        .lineup-goal-area { position:absolute; top:39%; width:6%; height:22%; border:1px solid rgba(255,255,255,.72); }
        .lineup-goal-area-home { left:0; }
        .lineup-goal-area-away { right:0; }
        .lineup-player { position:absolute; z-index:1; display:flex; width:68px; transform:translate(-50%,-50%); flex-direction:column; align-items:center; color:#fff; font-size:9px; line-height:1.15; text-align:center; }
        .lineup-player-number { display:flex; width:24px; height:24px; align-items:center; justify-content:center; border:1px solid #f3ffd1; border-radius:50%; background:var(--lime); color:#173b31; font-weight:900; box-shadow:0 2px 7px rgba(0,0,0,.2); }
        .lineup-player-away .lineup-player-number { border-color:#fff; background:#fff; color:#263b35; }
        .lineup-player-name { max-width:68px; overflow:hidden; padding:3px 5px; border-radius:5px; background:rgba(13,37,31,.82); text-overflow:ellipsis; white-space:nowrap; }
        .lineup-benches { margin-top:14px; }
        .lineup-bench { min-width:0; padding:13px; border:1px solid var(--line); border-radius:12px; background:#fff; }
        .lineup-bench h3 { margin:0 0 9px; color:var(--green-dark); font-size:14px; }
        .lineup-coach { margin:0 0 9px; padding-bottom:9px; border-bottom:1px solid #edf2ef; font-size:13px; }
        .lineup-bench ul { margin:0; padding:0; list-style:none; }
        .lineup-bench li { color:#40574f; font-size:12px; line-height:1.7; }
        .lineup-bench-number { display:inline-block; min-width:24px; color:var(--muted); font-variant-numeric:tabular-nums; }
        .lineup-unavailable { padding:16px; border:1px dashed #cbd9d2; border-radius:12px; background:#f8fbf9; color:var(--muted); }
        .event-substitution-in,.event-substitution-out { display:inline-flex; width:14px; height:14px; margin:0 2px; vertical-align:-2px; }
        .event-substitution-in { color:var(--green); }
        .event-substitution-out { color:var(--red); }
        .event-substitution-in svg,.event-substitution-out svg { width:100%; height:100%; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
        th { background:#eff6f1; color:#47645a; font-size:11px; font-weight:850; letter-spacing:.6px; text-transform:uppercase; }
        tbody tr:nth-child(even) { background:#fbfdfb; }
        tbody tr:hover { background:#f0f8f2; }
        tbody tr:last-child td { border-bottom:0; }
        tbody td:first-child { font-variant-numeric:tabular-nums; }
        .content-panel { margin-top:18px; padding:22px; border:1px solid var(--line); border-radius:16px; background:linear-gradient(145deg,#fff,#fbfdfb); box-shadow:0 6px 18px rgba(18,53,47,.04); }
        .content-panel h2 { margin-top:0; }
        .prediction-actions { display:flex; flex-wrap:wrap; gap:9px; }
        .prediction-actions button { min-width:52px; }
        .prediction-results { align-items:center; gap:9px 16px; margin-top:14px; padding:10px 12px; border-radius:10px; background:#f2f7f4; font-size:13px; }
        .comments-heading { display:flex; justify-content:space-between; align-items:center; }
        .comments-heading h2 { margin-bottom:3px; }
        .comments-heading p { margin:0; color:var(--muted); font-size:13px; }
        .comment-form { display:grid; gap:8px; margin-top:16px; padding:16px; border:1px solid #dfece4; border-radius:13px; background:#f7faf8; }
        .comment-form label { color:var(--navy); font-size:13px; font-weight:800; }
        .comments-input { display:block; min-height:92px; }
        .comment-form-footer { display:flex; align-items:center; justify-content:space-between; gap:12px; }
        .comment-form-footer small { color:var(--muted); }
        .comment-form-footer button { min-height:36px; padding:6px 12px; font-size:13px; }
        .form-error { margin:0; color:#b42318; font-size:13px; }
        .comment-login { margin:12px 0 0; }
        .comment-list { display:grid; gap:10px; margin:14px 0 0; padding:0; list-style:none; }
        .comment-list li { padding:13px 15px; border:1px solid var(--line); border-radius:12px; background:#f9fbf9; }
        .comment-item-heading { display:flex; align-items:center; justify-content:space-between; gap:12px; color:var(--navy); font-size:13px; }
        .comment-item-heading time { color:var(--muted); font-size:11px; }
        .comment-item p { margin:6px 0 0; overflow-wrap:anywhere; }
        .comment-empty { color:var(--muted); text-align:center; }
        .auth-card { max-width:500px; margin:24px auto; padding:clamp(22px,5vw,36px); border:1px solid var(--line); border-radius:18px; background:linear-gradient(145deg,#fff,#f8fbf9); box-shadow:0 10px 30px rgba(18,53,47,.07); }
        .auth-card > p:not(.auth-footer) { margin-top:-8px; color:var(--muted); }
        .auth-form { display:grid; gap:15px; margin-top:22px; }
        .auth-form label { display:grid; gap:6px; color:var(--navy); font-size:13px; font-weight:750; }
        .auth-form .remember-option { display:flex; align-items:center; gap:8px; font-weight:500; }
        .auth-form .remember-option input { width:auto; min-height:0; }
        .auth-error { margin:0; color:#b42318; font-size:12px; font-weight:500; }
        .auth-footer { margin:18px 0 0; font-size:13px; text-align:center; }
        .header-tools { display:flex; align-items:center; gap:12px; }
        .account-nav { display:flex; align-items:center; gap:10px; font-size:12px; }
        .account-nav form { margin:0; }
        .account-nav button { min-height:34px; padding:5px 10px; font-size:11px; }
        .account-nav .account-register { padding:6px 10px; border-radius:9px; background:var(--green); color:white; font-weight:750; text-decoration:none; white-space:nowrap; }
        .account-user { color:var(--navy); font-weight:750; white-space:nowrap; }
        .admin-panel { border-color:#eddcb8; background:linear-gradient(145deg,#fffefa,#fff); }
        .admin-event-form { display:grid; gap:10px; max-width:520px; }
        .session-alert { margin-bottom:18px; padding:12px 15px; border:1px solid #a6d9bb; border-radius:12px; background:#eaf8ef; color:#145c3d; }
        @media (max-width:820px) {
            .match-lineup-layout { grid-template-columns:1fr; }
        }
        @media (max-width:620px) {
            .site-shell { width:100%; min-height:100vh; margin:0; padding:20px 16px 30px; border:0; border-radius:0; }
            .site-header { margin-bottom:26px; padding-bottom:17px; }
            .header-tools { align-items:flex-end; flex-direction:column; gap:7px; }
            .account-nav { gap:7px; }
            .account-user { display:none; }
            .brand-mark { width:45px; height:45px; }
            .brand-wordmark { font-size:21px; }
            .brand-tagline { font-size:8px; letter-spacing:1px; }
            .season-pill { gap:7px; padding:8px 10px; font-size:9px; }
            .jornada-selector { gap:5px; padding:7px; }
            .matchday summary { min-width:41px; padding:8px 5px; }
            .match-meta,.match-foot { flex-direction:column; gap:4px; }
            .teams-score { gap:7px; }
            .team-score-side { gap:4px; font-size:13px; }
            .team-score-side img { width:22px; height:22px; }
            .score { min-width:56px; font-size:20px; }
            .standings-team img { width:22px; height:22px; }
            .match-detail-score { flex-wrap:wrap; gap:8px; font-size:20px; }
            .match-detail-team { gap:5px; }
            .match-detail-team img { width:27px; height:27px; }
            .match-detail-result { padding:5px 10px; }
            .lineup-player { width:48px; font-size:8px; }
            .lineup-player-number { width:21px; height:21px; }
            .lineup-player-name { max-width:48px; }
            .lineup-bench { padding:9px; }
            .lineup-panel,.timeline-panel { padding:15px; }
            .content-panel { padding:17px; }
            .match-card { padding:13px; }
            .match-card-interactions { align-items:flex-start; flex-direction:column; gap:9px; }
            .match-prediction-actions { flex-direction:row; }
            .match-comments-link { align-self:flex-start; }
            .comment-form-footer { align-items:flex-start; flex-direction:column; }
            th,td { padding:9px 10px; }
        }
        @media (max-width:400px) {
            .season-pill { max-width:112px; text-align:center; }
            .lineup-pitch { aspect-ratio:1.15; }
            .lineup-player { width:42px; font-size:7px; }
            .lineup-player-name { max-width:42px; }
            .lineup-benches { grid-template-columns:1fr; }
        }
        @media (prefers-reduced-motion:reduce) {
            *, *::before, *::after { scroll-behavior:auto !important; transition-duration:.01ms !important; }
        }
    </style>
</head>
<body>
    <main class="site-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('home') }}" aria-label="MergeYGol, inici">
                <img class="brand-mark" src="{{ asset('mergeygol-logo.svg') }}" alt="">
                <span class="brand-copy">
                    <strong class="brand-wordmark">Merge<span>Y</span>Gol</strong>
                    <small class="brand-tagline">FUTBOL · DADES · COMUNITAT</small>
                </span>
            </a>
            <div class="header-tools">
                <span class="season-pill"><span class="season-dot" aria-hidden="true"></span> TEMPORADA 26/27</span>
                <nav class="account-nav" aria-label="Compte">
                    @auth
                        <span class="account-user">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Tanca sessió</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">Inicia sessió</a>
                        <a class="account-register" href="{{ route('register') }}">Registra't</a>
                    @endauth
                </nav>
            </div>
        </header>

        @if(session('status'))
            <div class="session-alert">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
    <script>
        document.querySelectorAll('.jornada-selector details').forEach((details) => {
            details.addEventListener('toggle', () => {
                if (!details.open) return;
                document.querySelectorAll('.jornada-selector details').forEach((other) => {
                    if (other !== details) other.open = false;
                });
            });
        });
    </script>
</body>
</html>
