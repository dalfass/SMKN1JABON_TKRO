<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — TKRO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Inter:wght@400;500&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #14161a;
            --paper: #f5f3ee;
            --accent: #f2b705;
            --steel: #3b4252;
            --rust: #c1440e;
            --ink: #1b1d21;
            --ink-soft: #55585f;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: var(--bg);
            background-image: repeating-linear-gradient(135deg, rgba(242,183,5,0.045) 0 2px, transparent 2px 26px);
            font-family: 'Inter', -apple-system, sans-serif;
            color: var(--paper);
            padding: 24px;
        }
        .plate {
            position: relative;
            background: var(--paper);
            color: var(--ink);
            border-radius: 4px;
            padding: 44px 36px 36px;
            max-width: 460px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
        }
        .plate .rivet {
            position: absolute;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--steel);
        }
        .rivet.tl { top: 10px; left: 10px; }
        .rivet.tr { top: 10px; right: 10px; }
        .rivet.bl { bottom: 10px; left: 10px; }
        .rivet.br { bottom: 10px; right: 10px; }
        .tag {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--rust);
            display: block;
            margin-bottom: 18px;
        }
        .code {
            font-family: 'Oswald', sans-serif;
            font-size: 64px;
            font-weight: 700;
            color: var(--rust);
            line-height: 1;
            margin-bottom: 8px;
            letter-spacing: 0.02em;
        }
        h1 {
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            font-size: 21px;
            margin: 0 0 12px;
            color: var(--ink);
        }
        p {
            color: var(--ink-soft);
            font-size: 14.5px;
            line-height: 1.6;
            margin: 0 0 26px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent);
            color: var(--ink);
            padding: 12px 24px;
            border-radius: 3px;
            font-family: 'IBM Plex Mono', monospace;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="plate">
        <span class="rivet tl"></span><span class="rivet tr"></span>
        <span class="rivet bl"></span><span class="rivet br"></span>

        <span class="tag">TKRO — Error Plate</span>
        <div class="code">@yield('code')</div>
        <h1>@yield('heading')</h1>
        <p>@yield('message')</p>

        <a href="{{ url('/') }}" class="btn">← Kembali ke Beranda</a>
    </div>
</body>
</html>
