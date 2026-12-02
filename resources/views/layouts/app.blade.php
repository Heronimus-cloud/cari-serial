<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123d2d">
    <title>@yield('title', 'Beranda') | MerryScreen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous">
    <style>
        :root {
            --pine:#123d2d; --pine-dark:#09291f; --berry:#b9273b;
            --gold:#e9bd62; --cream:#fff9ef; --ink:#26352d;
            --muted:#758078; --line:#eee5d7;
        }
        * { box-sizing:border-box; }
        body {
            min-height:100vh; display:flex; flex-direction:column; overflow-x:hidden;
            color:var(--ink);
            background:radial-gradient(circle at 8% 10%,rgba(233,189,98,.13),transparent 24rem),
                linear-gradient(180deg,#fffaf2,#f7f5ed 55%,#fffaf3);
            font-family:system-ui,-apple-system,"Segoe UI",sans-serif;
        }
        /* Salju bergerak menggunakan CSS, tanpa JavaScript tambahan. */
        body::before,body::after {
            content:""; position:fixed; top:-100vh; left:0; width:100%; height:200vh;
            z-index:1000; pointer-events:none; background-repeat:repeat;
        }
        body::before {
            opacity:.48;
            background-image:radial-gradient(3px 3px at 25px 35px,#fff 98%,transparent),
                radial-gradient(2px 2px at 90px 110px,#fff 98%,transparent),
                radial-gradient(3px 3px at 160px 70px,#fff 98%,transparent);
            background-size:190px 190px; animation:snowfall 18s linear infinite;
        }
        body::after {
            opacity:.28;
            background-image:radial-gradient(2px 2px at 40px 60px,#d2e1d7 98%,transparent),
                radial-gradient(2px 2px at 130px 145px,#fff 98%,transparent),
                radial-gradient(4px 4px at 200px 35px,#fff 98%,transparent);
            background-size:260px 260px; animation:snowfall 27s linear infinite;
        }
        @keyframes snowfall { to { transform:translateY(100vh); } }
        .navbar-merry {
            position:sticky; top:0; z-index:1020; padding:.85rem 0; color:white;
            background:linear-gradient(105deg,var(--pine-dark),var(--pine),#174b36);
            border-bottom:1px solid rgba(233,189,98,.45);
            box-shadow:0 8px 24px rgba(9,41,31,.16);
        }
        .navbar-brand { display:flex; align-items:center; gap:.75rem; color:white!important; }
        .brand-emblem {
            display:grid; width:43px; height:43px; place-items:center;
            border:1px solid rgba(233,189,98,.7); border-radius:14px;
            background:rgba(255,255,255,.09); font-size:1.45rem;
        }
        .brand-name { display:block; font-size:1.2rem; font-weight:850; line-height:1.05; }
        .brand-caption { display:block; margin-top:.25rem; color:#e9d7a9;
            font-size:.59rem; font-weight:750; letter-spacing:.16em; }
        .navbar-note { color:rgba(255,255,255,.8); font-size:.82rem; }
        main { flex:1; position:relative; z-index:1; }
        .page-shell { padding-top:2rem; padding-bottom:3rem; }
        .christmas-hero {
            position:relative; isolation:isolate; overflow:hidden;
            padding:clamp(2rem,5vw,4.5rem); border:1px solid rgba(233,189,98,.42);
            border-radius:30px; color:white;
            background:radial-gradient(circle at 85% 22%,rgba(233,189,98,.2),transparent 15rem),
                linear-gradient(115deg,#0c3829,#15513a 52%,#9e2638);
            box-shadow:0 22px 55px rgba(27,58,41,.2);
        }
        .christmas-hero::before {
            content:""; position:absolute; z-index:-1; width:330px; height:330px;
            top:-175px; right:4%; border:1px solid rgba(255,239,199,.18);
            border-radius:50%; box-shadow:0 0 0 24px rgba(255,255,255,.025),
                0 0 0 50px rgba(255,255,255,.02);
        }
        .hero-content { position:relative; z-index:2; max-width:760px; }
        .hero-kicker,.section-kicker {
            color:var(--gold); font-size:.72rem; font-weight:850;
            letter-spacing:.16em; text-transform:uppercase;
        }
        .christmas-hero h1 {
            max-width:720px; margin:1rem 0; font-size:clamp(2.15rem,5vw,4rem);
            font-weight:900; letter-spacing:-.055em; line-height:1.05;
        }
        .christmas-hero h1 span { color:#f5d58c; }
        .christmas-hero p { max-width:590px; color:rgba(255,255,255,.84); line-height:1.75; }
        .hero-chips { display:flex; flex-wrap:wrap; gap:.55rem; }
        .hero-chip {
            padding:.45rem .8rem; border:1px solid rgba(255,255,255,.24);
            border-radius:999px; color:#fff7e6; background:rgba(255,255,255,.09);
            font-size:.78rem; font-weight:650;
        }
        .hero-decorations {
            position:absolute; top:0; right:3%; bottom:0; display:flex;
            align-items:center; gap:.55rem; opacity:.88; pointer-events:none;
        }
        .hero-tree { font-size:clamp(5rem,12vw,10rem); }
        .hero-gift { align-self:flex-end; margin-bottom:2.5rem; font-size:clamp(2.4rem,5vw,4.2rem); }
        .search-panel {
            position:relative; z-index:2; margin-top:-1.4rem; padding:clamp(1.2rem,3vw,2rem);
            border:1px solid var(--line); border-radius:23px; background:#fffdf8;
            box-shadow:0 16px 42px rgba(37,47,37,.09);
        }
        .search-panel h2 { margin:.25rem 0 1.2rem; color:var(--pine); font-size:1.3rem; font-weight:850; }
        .form-label { color:#425047; font-size:.85rem; font-weight:750; }
        .form-control,.form-select { min-height:49px; border-color:#e5e3d9; border-radius:12px; }
        .form-control:focus,.form-select:focus {
            border-color:#4d8a68; box-shadow:0 0 0 .22rem rgba(30,96,69,.13);
        }
        .btn-merry {
            min-height:49px; border:0; border-radius:12px; color:white;
            background:linear-gradient(110deg,var(--berry),#d43a4b);
            box-shadow:0 8px 17px rgba(185,39,59,.2); font-weight:800;
        }
        .btn-merry:hover { color:white; background:#8f1d2d; }
        .welcome-note,.message-panel {
            margin-top:1.5rem; padding:1.4rem; border:1px dashed #dfd2b9;
            border-radius:18px; background:rgba(255,255,255,.75);
        }
        .welcome-note { text-align:center; }
        .welcome-icon { display:block; font-size:2rem; }
        .welcome-note h2 { color:var(--pine); font-size:1.05rem; font-weight:850; }
        .welcome-note p { margin:0; color:var(--muted); }
        .results-heading {
            display:flex; flex-wrap:wrap; align-items:end; justify-content:space-between;
            gap:.75rem; margin:2.2rem 0 1rem;
        }
        .results-heading h2 { margin:.25rem 0 0; color:var(--pine); font-size:1.55rem; font-weight:900; }
        .results-count {
            padding:.45rem .8rem; border:1px solid #eadfc9; border-radius:999px;
            color:#795c27; background:#fff6df; font-size:.78rem; font-weight:800;
        }
        .show-card {
            overflow:hidden; height:100%; border:1px solid #eee5d8; border-radius:20px;
            background:white; box-shadow:0 9px 26px rgba(42,51,42,.065);
            transition:transform .22s ease,box-shadow .22s ease;
        }
        .show-card:hover { transform:translateY(-5px); box-shadow:0 17px 34px rgba(42,51,42,.12); }
        .show-poster-wrap {
            display:grid; height:315px; place-items:center; overflow:hidden;
            background:linear-gradient(145deg,#e9efe8,#f5eee1);
        }
        .show-poster { width:100%; height:100%; padding:.5rem; object-fit:contain; }
        .poster-empty { display:flex; height:100%; flex-direction:column; align-items:center;
            justify-content:center; gap:.5rem; color:#77847a; }
        .poster-empty span { font-size:3rem; }
        .show-card-body { display:flex; min-height:245px; flex-direction:column; padding:1.15rem; }
        .show-title { margin:.6rem 0 .35rem; color:var(--pine); font-size:1.12rem; font-weight:850; }
        .show-language { margin-bottom:.8rem; color:var(--muted); font-size:.85rem; }
        .show-meta,.genre-list,.detail-genres { display:flex; flex-wrap:wrap; gap:.4rem; margin-bottom:.8rem; }
        .meta-pill { padding:.34rem .58rem; border-radius:8px; color:#59665d; background:#f4f5ef;
            font-size:.75rem; font-weight:750; }
        .meta-pill.rating { color:#8a6116; background:#fff3d6; }
        .genre-chip { padding:.28rem .55rem; border:1px solid #dce9df; border-radius:999px;
            color:#286044; background:#eff7f0; font-size:.7rem; font-weight:750; }
        .btn-card {
            display:flex; justify-content:space-between; margin-top:auto; padding:.7rem .9rem;
            border:1px solid #d7e4d9; border-radius:11px; color:var(--pine);
            background:#f4f8f2; font-size:.86rem; font-weight:850; text-decoration:none;
        }
        .btn-card:hover { color:white; background:var(--pine); }
        .message-panel { color:#6e5a35; background:#fff9e9; text-align:center; }
        .detail-back { display:inline-flex; gap:.5rem; margin-bottom:1.2rem; color:var(--pine); font-weight:800; text-decoration:none; }
        .detail-back:hover { color:var(--berry); }
        .detail-card { overflow:hidden; border:1px solid var(--line); border-radius:25px; background:white;
            box-shadow:0 16px 42px rgba(37,47,37,.09); }
        .detail-poster-panel {
            display:flex; min-height:420px; align-items:center; justify-content:center; padding:1.5rem;
            background:linear-gradient(145deg,#eaf0e8,#f8eee0);
        }
        .detail-poster { max-width:100%; max-height:520px; border-radius:12px; object-fit:contain;
            box-shadow:0 14px 30px rgba(0,0,0,.16); }
        .detail-content { padding:clamp(1.4rem,4vw,2.6rem); }
        .detail-content h1 { margin:.5rem 0 1rem; color:var(--pine);
            font-size:clamp(1.8rem,4vw,2.7rem); font-weight:900; }
        .detail-facts { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.75rem; margin-bottom:1.6rem; }
        .fact-box { padding:.85rem; border:1px solid #ece9df; border-radius:13px; background:#fbfaf5; }
        .fact-box dt { color:var(--muted); font-size:.72rem; font-weight:750; text-transform:uppercase; }
        .fact-box dd { margin:0; color:var(--pine); font-weight:850; }
        .summary-title { color:var(--pine); font-size:1.05rem; font-weight:850; }
        .summary-text { color:#59645c; line-height:1.8; }
        .btn-tvmaze { display:inline-block; margin-top:.5rem; padding:.7rem 1rem;
            border:1px solid #e6c77e; border-radius:11px; color:#76551b; background:#fff8e7;
            font-weight:800; text-decoration:none; }
        .footer-merry {
            position:relative; z-index:1; margin-top:2rem; padding:1.6rem 0;
            border-top:1px solid rgba(233,189,98,.38); color:rgba(255,255,255,.78);
            background:linear-gradient(105deg,var(--pine-dark),var(--pine)); text-align:center;
        }
        .footer-brand { color:white; font-weight:900; }
        .footer-merry a { color:#f3d38f; text-underline-offset:3px; }
        .footer-merry p { margin-bottom:.25rem; font-size:.82rem; }
        @media(max-width:767.98px) {
            .navbar-note { display:none; }
            .hero-decorations { right:-1rem; opacity:.25; }
            .hero-tree { font-size:7rem; }
            .hero-gift { display:none; }
            .christmas-hero { border-radius:23px; }
            .search-panel { margin-top:1rem; }
            .show-poster-wrap { height:290px; }
            .detail-poster-panel { min-height:320px; }
            .detail-poster { max-height:390px; }
        }
        @media(max-width:420px) { .detail-facts { grid-template-columns:1fr; } }
        @media(prefers-reduced-motion:reduce) {
            *,*::before,*::after { animation:none!important; transition:none!important; scroll-behavior:auto!important; }
            body::before,body::after { display:none; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-merry">
        <div class="container">
            <a class="navbar-brand" href="{{ route('serial.index') }}">
                <span class="brand-emblem" aria-hidden="true">🎄</span>
                <span>
                    <span class="brand-name">MerryScreen</span>
                    <span class="brand-caption">CHRISTMAS SERIES WONDERLAND</span>
                </span>
            </a>
            <span class="navbar-note">✨ A little holiday magic in every story ✨</span>
        </div>
    </nav>

    <main>
        <div class="container page-shell">
            @yield('content')
        </div>
    </main>

    <footer class="footer-merry">
        <div class="container">
            <div class="footer-brand">🎄 MerryScreen 🎄</div>
            <p>Sumber data serial: <a href="https://www.tvmaze.com/" target="_blank" rel="noopener noreferrer">TVmaze</a>.</p>
            <p>Data digunakan sesuai lisensi
                <a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener noreferrer">
                    Creative Commons Attribution-ShareAlike 4.0 (CC BY-SA 4.0)
                </a>.
            </p>
            <p class="mt-2">Made with ❄️ and a little Christmas spirit.</p>
        </div>
    </footer>
</body>
</html>
