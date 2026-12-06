<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Commerce') · Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ===== Design tokens (Skill 01) ===== */
        :root {
            --bg-outer: #CFD6E6;
            --bg-canvas: #F7F8FC;
            --bg-surface: #FFFFFF;
            --bg-surface-muted: #F1F3F9;
            --primary: #6654C7;
            --primary-dark: #4E3D9E;
            --primary-light: #8170DC;
            --primary-soft: rgba(102, 84, 199, 0.12);
            --accent: #FA6488;
            --accent-dark: #C22C52;
            --accent-soft: #FFF0F4;
            --success: #22C55E;
            --success-soft: rgba(34, 197, 94, 0.14);
            --ink-primary: #1E2032;
            --ink-secondary: #5C6275;
            --ink-muted: #666C80;
            --line: rgba(110, 116, 138, 0.12);
            --line-strong: rgba(110, 116, 138, 0.2);
            --radius-frame: 32px;
            --radius-xl: 24px;
            --radius-lg: 20px;
            --radius-md: 14px;
            --radius-pill: 9999px;
            --shadow-card: 0 10px 30px -5px rgba(30, 32, 50, 0.04), 0 4px 12px -2px rgba(102, 84, 199, 0.04);
            --shadow-card-hover: 0 20px 38px -8px rgba(102, 84, 199, 0.18), 0 8px 16px -4px rgba(30, 32, 50, 0.06);
            --shadow-primary: 0 14px 28px -6px rgba(102, 84, 199, 0.36);
            --shadow-accent: 0 14px 28px -6px rgba(250, 100, 136, 0.36);
            --ease-smooth: cubic-bezier(0.22, 1, 0.36, 1);
            --ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
            --ease-snappy: cubic-bezier(0.4, 0, 0.2, 1);
            --duration-fast: 180ms;
            --duration-base: 320ms;
            --duration-slow: 650ms;
        }

        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--ink-primary);
            background:
                radial-gradient(1100px 560px at 100% 0%, rgba(102, 84, 199, 0.10), transparent 60%),
                radial-gradient(900px 500px at 0% 100%, rgba(250, 100, 136, 0.08), transparent 55%),
                var(--bg-outer);
            min-height: 100vh;
            padding: 24px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        button { font-family: inherit; }
        h1, h2, h3, p { margin: 0; }

        /* Interactive affordance + focus (R-39, R-32) */
        a[href], button, [role="button"], summary, select, label[for], input, textarea { cursor: pointer; }
        button:disabled, [aria-disabled="true"] { cursor: not-allowed; }
        :focus-visible { outline: 2.5px solid var(--primary); outline-offset: 2px; border-radius: 6px; }

        .sr-only {
            position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
            overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0;
        }

        .skip-link {
            position: absolute; left: -999px; top: 0; z-index: 200;
            background: var(--ink-primary); color: #fff; padding: 10px 16px;
            border-radius: 0 0 12px 0; font-weight: 700; font-size: 13px;
        }
        .skip-link:focus { left: 0; }

        /* ===== App shell (Skill 02) ===== */
        .app-window {
            max-width: 1320px;
            min-height: calc(100vh - 48px);
            margin: 0 auto;
            padding: 22px;
            display: flex;
            gap: 22px;
            background: var(--bg-canvas);
            border-radius: var(--radius-frame);
            box-shadow: 0 30px 80px -30px rgba(30, 32, 50, 0.45);
        }

        /* ===== Vertical icon rail (Skill 03) ===== */
        .icon-rail {
            width: 76px;
            flex-shrink: 0;
            align-self: flex-start;
            height: calc(100vh - 44px);
            min-height: 460px;
            padding: 22px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            gap: 18px;
            background: linear-gradient(180deg, #6E5CD1 0%, #5D4BB9 100%);
            border-radius: var(--radius-pill);
            box-shadow: 0 20px 40px -10px rgba(102, 84, 199, 0.42);
            position: sticky;
            top: 22px;
            z-index: 20;
        }
        .rail-brand {
            width: 46px; height: 46px; border-radius: 15px;
            display: grid; place-items: center;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #fff;
        }
        .rail-menu { display: flex; flex-direction: column; align-items: center; gap: 14px; }
        .rail-item {
            position: relative;
            width: 48px; height: 48px; border-radius: 15px;
            display: grid; place-items: center;
            color: rgba(255, 255, 255, 0.72);
            transition: color var(--duration-fast) var(--ease-snappy),
                        background var(--duration-fast) var(--ease-snappy),
                        transform 260ms var(--ease-spring);
        }
        .rail-item:hover { color: #fff; background: rgba(255, 255, 255, 0.14); transform: scale(1.06); }
        .rail-item.active { color: #fff; background: #43358E; box-shadow: 0 8px 18px rgba(30, 22, 74, 0.35); }
        .rail-item:focus-visible { outline-color: #fff; }
        .rail-tooltip {
            position: absolute; left: 60px; top: 50%;
            transform: translate(-6px, -50%) scale(0.92);
            background: var(--ink-primary); color: #fff;
            font-size: 12px; font-weight: 700; padding: 6px 12px;
            border-radius: 10px; white-space: nowrap; pointer-events: none;
            opacity: 0; box-shadow: 0 10px 22px rgba(30, 32, 50, 0.22);
            transition: all 220ms var(--ease-spring); z-index: 40;
        }
        .rail-item:hover .rail-tooltip,
        .rail-item:focus-visible .rail-tooltip { opacity: 1; transform: translate(0, -50%) scale(1); }
        .rail-bottom {
            width: 40px; height: 40px; border-radius: 12px;
            margin-top: auto;
            display: grid; place-items: center;
            background: rgba(255, 255, 255, 0.12);
            color: rgba(255, 255, 255, 0.9);
            font-size: 12px; font-weight: 800; letter-spacing: 0.02em;
        }

        /* ===== Main column ===== */
        .main-column { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 18px; }

        /* ===== Top bar (single glass element, R-10) ===== */
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            gap: 18px; padding: 16px 20px;
            background: rgba(255, 255, 255, 0.72);
            -webkit-backdrop-filter: blur(14px);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
        }
        .page-title { font-size: 24px; font-weight: 800; letter-spacing: -0.02em; }
        .page-subtitle { font-size: 13px; color: var(--ink-secondary); margin-top: 2px; }
        .topbar-actions { display: flex; align-items: center; gap: 10px; }
        .search-pill {
            display: flex; align-items: center; gap: 8px;
            min-width: 220px; padding: 9px 14px;
            background: var(--bg-surface-muted);
            border: 1px solid var(--line);
            border-radius: var(--radius-pill);
            transition: border-color var(--duration-fast) var(--ease-snappy),
                        background var(--duration-fast) var(--ease-snappy),
                        box-shadow var(--duration-fast) var(--ease-snappy);
        }
        .search-pill:focus-within {
            border-color: var(--primary); background: #fff;
            box-shadow: 0 0 0 4px var(--primary-soft);
        }
        .search-pill svg { color: var(--ink-muted); flex-shrink: 0; }
        .search-pill input {
            width: 100%; border: none; outline: none; background: transparent;
            font-family: inherit; font-size: 13px; font-weight: 600; color: var(--ink-primary);
        }
        .search-pill input::placeholder { color: var(--ink-muted); font-weight: 500; }

        /* ===== Page body ===== */
        .page-main { display: flex; flex-direction: column; gap: 18px; }

        /* ===== Stat cards (Skill 05b) ===== */
        .stat-grid { display: grid; grid-template-columns: 1.35fr 1fr 1fr; gap: 16px; }
        .stat-grid--two { grid-template-columns: 1.35fr 1fr; }
        .stat-card {
            display: flex; flex-direction: column; justify-content: space-between;
            gap: 16px; padding: 18px 20px;
            background: var(--bg-surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            transition: transform var(--duration-base) var(--ease-smooth),
                        box-shadow var(--duration-base) var(--ease-smooth),
                        border-color var(--duration-fast) var(--ease-snappy);
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-card-hover);
            border-color: rgba(102, 84, 199, 0.24);
        }
        .stat-card--primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-color: transparent; color: #fff; box-shadow: var(--shadow-primary);
        }
        .stat-card--primary:hover { box-shadow: 0 22px 42px -10px rgba(102, 84, 199, 0.52); }
        .stat-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .stat-label { font-size: 12px; font-weight: 700; color: var(--ink-secondary); }
        .stat-card--primary .stat-label { color: rgba(255, 255, 255, 0.92); }
        .stat-icon {
            width: 42px; height: 42px; border-radius: var(--radius-md);
            display: grid; place-items: center; flex-shrink: 0;
            background: var(--primary-soft); color: var(--primary);
            transition: transform var(--duration-base) var(--ease-spring);
        }
        .stat-card:hover .stat-icon { transform: scale(1.08) rotate(-6deg); }
        .stat-card--primary .stat-icon { background: rgba(255, 255, 255, 0.18); color: #fff; }
        .stat-value { font-size: 26px; font-weight: 800; letter-spacing: -0.03em; line-height: 1.2; white-space: nowrap; }
        .stat-caption { font-size: 12px; color: var(--ink-secondary); margin-top: 2px; }
        .stat-card--primary .stat-caption { color: rgba(255, 255, 255, 0.92); }

        /* ===== Section header ===== */
        .section-head {
            display: flex; align-items: center; justify-content: space-between;
            gap: 16px; flex-wrap: wrap;
        }
        .section-title {
            display: flex; align-items: center; gap: 10px;
            font-size: 16px; font-weight: 800;
        }
        .section-count {
            font-size: 12px; font-weight: 700; color: var(--ink-secondary);
            background: var(--bg-surface-muted); border: 1px solid var(--line);
            padding: 2px 10px; border-radius: var(--radius-pill);
        }

        /* ===== Buttons ===== */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            border: none; border-radius: var(--radius-pill);
            font-size: 13px; font-weight: 700; padding: 11px 18px;
            transition: transform var(--duration-fast) var(--ease-spring),
                        background var(--duration-fast) var(--ease-snappy),
                        box-shadow var(--duration-base) var(--ease-smooth);
        }
        .btn:active { transform: scale(0.97); }
        .btn:disabled,
        .btn[aria-disabled="true"] {
            cursor: not-allowed;
            opacity: 0.5;
            box-shadow: none;
            transform: none;
            filter: grayscale(0.2);
        }
        .btn:disabled:hover,
        .btn[aria-disabled="true"]:hover { transform: none; box-shadow: none; }
        .btn:disabled::after { display: none; }
        .btn-primary {
            position: relative; overflow: hidden; color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: var(--shadow-primary);
        }
        .btn-primary:hover { transform: translateY(-2px) scale(1.02); }
        .btn-primary::after {
            content: ""; position: absolute; top: 0; left: -120%;
            width: 70%; height: 100%; transform: skewX(-22deg);
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transition: left 550ms var(--ease-smooth);
        }
        .btn-primary:hover::after { left: 140%; }
        .btn-soft { background: var(--primary-soft); color: var(--primary); }
        .btn-soft:hover { background: rgba(102, 84, 199, 0.2); }
        .btn-danger { background: var(--accent-soft); color: var(--accent-dark); border: 1px solid rgba(250, 100, 136, 0.28); }
        .btn-danger:hover { background: rgba(250, 100, 136, 0.16); }
        .btn-ghost { background: var(--bg-surface-muted); color: var(--ink-secondary); border: 1px solid var(--line); }
        .btn-ghost:hover { background: #fff; color: var(--primary); border-color: rgba(102, 84, 199, 0.3); }
        .btn-sm { padding: 8px 13px; font-size: 12px; border-radius: 12px; }
        .btn svg { flex-shrink: 0; }

        /* ===== Card grid + 3D tilt (Skill 05c + Skill 11) ===== */
        .card-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(258px, 1fr));
            gap: 18px;
        }
        .tilt-stage { perspective: 1000px; }
        .card {
            display: flex; flex-direction: column; gap: 14px; height: 100%;
            padding: 16px; background: var(--bg-surface);
            border: 1px solid var(--line); border-radius: var(--radius-xl);
            box-shadow: var(--shadow-card);
            transform-style: preserve-3d; will-change: transform;
            transition: box-shadow var(--duration-base) var(--ease-smooth),
                        border-color var(--duration-fast) var(--ease-snappy);
            transform: rotateX(0deg) rotateY(0deg);
        }
        .card:hover { box-shadow: var(--shadow-card-hover); border-color: rgba(102, 84, 199, 0.25); }
        .card-media {
            position: relative; height: 128px; border-radius: 16px; overflow: hidden;
            display: grid; place-items: center;
            background: linear-gradient(135deg, rgba(102, 84, 199, 0.16), rgba(102, 84, 199, 0.04));
            color: var(--primary); font-size: 36px; font-weight: 800; letter-spacing: -0.03em;
        }
        .card-media--coral {
            background: linear-gradient(135deg, rgba(250, 100, 136, 0.18), rgba(250, 100, 136, 0.05));
            color: var(--accent-dark);
        }
        .card-media::after {
            content: ""; position: absolute; inset: 0;
            background: radial-gradient(circle at 28% 20%, rgba(255, 255, 255, 0.55), transparent 62%);
        }
        .card-media span { position: relative; z-index: 1; }
        .card-kicker { display: flex; }
        .card-title { font-size: 16px; font-weight: 800; margin-top: 8px; line-height: 1.3; word-break: break-word; }
        .card-copy {
            font-size: 13px; color: var(--ink-secondary); line-height: 1.5; margin-top: 4px;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
            overflow: hidden; word-break: break-word;
        }
        .card-footer {
            display: flex; align-items: center; justify-content: space-between;
            gap: 10px; margin-top: auto; padding-top: 14px; border-top: 1px solid var(--line);
        }
        .card-footer--end { justify-content: flex-end; }
        .price { font-size: 17px; font-weight: 800; letter-spacing: -0.02em; }
        .price small { display: block; font-size: 10.5px; font-weight: 700; color: var(--ink-muted); letter-spacing: 0.01em; }
        .card-actions { display: flex; gap: 8px; flex-wrap: wrap; justify-content: flex-end; }

        /* ===== Status pill (Skill 09) ===== */
        .pill {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 11.5px; font-weight: 700; padding: 4px 10px;
            border-radius: var(--radius-pill);
            background: var(--primary-soft); color: var(--primary);
            border: 1px solid rgba(102, 84, 199, 0.16);
        }
        .pill-coral { background: var(--accent-soft); color: var(--accent-dark); border-color: rgba(250, 100, 136, 0.2); }

        /* ===== Empty + no-results states (R-27) ===== */
        .empty {
            display: flex; flex-direction: column; align-items: center; gap: 10px;
            text-align: center; padding: 48px 24px;
            background: var(--bg-surface); border: 1px dashed var(--line-strong);
            border-radius: var(--radius-xl);
        }
        .empty-icon {
            width: 56px; height: 56px; border-radius: 18px;
            display: grid; place-items: center;
            background: var(--primary-soft); color: var(--primary);
        }
        .empty-title { font-size: 15px; font-weight: 800; }
        .empty-copy { font-size: 13px; color: var(--ink-secondary); max-width: 340px; }
        .no-results {
            margin-top: 14px; text-align: center; font-size: 13px; font-weight: 600;
            color: var(--ink-secondary); padding: 18px;
            background: var(--bg-surface-muted); border-radius: var(--radius-md);
        }

        /* ===== Toast (Skill 01 / 09) ===== */
        .toast {
            position: fixed; right: 24px; bottom: 24px; z-index: 120;
            display: flex; align-items: center; gap: 10px;
            max-width: calc(100vw - 48px);
            padding: 12px 16px; border-radius: 14px;
            background: var(--ink-primary); color: #fff;
            font-size: 13px; font-weight: 600;
            box-shadow: 0 18px 40px rgba(30, 32, 50, 0.3);
            opacity: 0; transform: translateY(16px) scale(0.96); pointer-events: none;
            transition: all var(--duration-base) var(--ease-spring);
        }
        .toast.show { opacity: 1; transform: translateY(0) scale(1); pointer-events: auto; }
        .toast-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--success); flex-shrink: 0; }
        .toast-close {
            margin-left: 4px; border: none; background: transparent;
            color: rgba(255, 255, 255, 0.7); font-size: 18px; line-height: 1;
            padding: 0 2px; border-radius: 6px;
        }
        .toast-close:hover { color: #fff; }

        /* ===== Delete modal (Skill 09b) ===== */
        .modal-backdrop {
            position: fixed; inset: 0; z-index: 130;
            display: grid; place-items: center; padding: 20px;
            background: rgba(30, 32, 50, 0.45);
            -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);
            opacity: 0; pointer-events: none; transition: opacity 250ms ease;
        }
        .modal-backdrop.open { opacity: 1; pointer-events: auto; }
        .modal-box {
            width: 100%; max-width: 420px; padding: 26px;
            background: var(--bg-surface); border-radius: var(--radius-xl);
            box-shadow: 0 30px 60px -12px rgba(30, 32, 50, 0.3);
            transform: translateY(18px) scale(0.92);
            transition: transform 340ms var(--ease-spring);
        }
        .modal-backdrop.open .modal-box { transform: translateY(0) scale(1); }
        .modal-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .modal-icon {
            width: 46px; height: 46px; border-radius: 14px;
            display: grid; place-items: center;
            background: var(--accent-soft); color: var(--accent-dark);
        }
        .modal-title { font-size: 18px; font-weight: 800; }
        .modal-copy { font-size: 13px; color: var(--ink-secondary); margin-top: 8px; line-height: 1.55; }
        .modal-copy strong { color: var(--ink-primary); }
        .modal-close {
            width: 34px; height: 34px; border-radius: 50%; border: none;
            display: grid; place-items: center; flex-shrink: 0;
            background: var(--bg-surface-muted); color: var(--ink-secondary);
            transition: background var(--duration-fast) var(--ease-snappy);
        }
        .modal-close:hover { background: #fff; color: var(--ink-primary); }
        .modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; }

        /* ===== Motion safety ===== */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* ===== Responsive: mobile bottom nav (R-03) ===== */
        @media (max-width: 900px) {
            .stat-grid, .stat-grid--two { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 860px) {
            body { padding: 10px 10px 92px; }
            .app-window { flex-direction: column; gap: 14px; padding: 12px; min-height: 0; border-radius: 24px; }
            .icon-rail {
                position: fixed; left: 50%; bottom: 14px; transform: translateX(-50%);
                width: auto; height: auto; flex-direction: row; gap: 10px;
                padding: 8px 12px; border-radius: var(--radius-pill); z-index: 80;
            }
            .rail-menu { flex-direction: row; gap: 8px; }
            .rail-brand, .rail-bottom { display: none; }
            .rail-item { width: 46px; height: 46px; }
            .rail-tooltip { display: none; }
            .topbar { flex-direction: column; align-items: stretch; padding: 14px 16px; }
            .page-title { font-size: 20px; }
            .topbar-actions { width: 100%; }
            .search-pill { flex: 1; min-width: 0; }
            .toast { right: 12px; bottom: 88px; }
        }
        @media (max-width: 560px) {
            .stat-grid, .stat-grid--two { grid-template-columns: 1fr; }
            .card-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#main">Lewati ke konten utama</a>

    <div class="app-window">
        <nav class="icon-rail" data-nav-rail aria-label="Navigasi utama">
            <span class="rail-brand" title="E-Commerce Praktikum 9" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 8h12l-1 12H7L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>
                </svg>
            </span>

            <div class="rail-menu">
                <a href="{{ route('products.index') }}"
                   class="rail-item {{ request()->routeIs('products.*') ? 'active' : '' }}"
                   aria-label="Daftar Produk" @if(request()->routeIs('products.*')) aria-current="page" @endif>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/>
                    </svg>
                    <span class="rail-tooltip">Produk</span>
                </a>

                <a href="{{ route('categories.index') }}"
                   class="rail-item {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                   aria-label="Daftar Kategori" @if(request()->routeIs('categories.*')) aria-current="page" @endif>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/>
                    </svg>
                    <span class="rail-tooltip">Kategori</span>
                </a>
            </div>

            <span class="rail-bottom" title="Praktikum 9" aria-hidden="true">AA</span>
        </nav>

        <div class="main-column">
            <header class="topbar">
                <div>
                    <h1 class="page-title">@yield('page_title')</h1>
                    <p class="page-subtitle">@yield('page_subtitle')</p>
                </div>
                <div class="topbar-actions">
                    <label class="search-pill" for="globalSearch">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/>
                        </svg>
                        <span class="sr-only">Cari data</span>
                        <input id="globalSearch" type="search" data-filter-input
                               placeholder="@yield('search_placeholder', 'Cari data...')"
                               aria-label="Cari data">
                    </label>
                </div>
            </header>

            <main id="main" class="page-main">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Flash / feedback toast -->
    <div class="toast {{ session('success') ? 'show' : '' }}" id="appToast" role="status" aria-live="polite">
        <span class="toast-dot" aria-hidden="true"></span>
        <span data-toast-text>{{ session('success') ?? '' }}</span>
        <button type="button" class="toast-close" data-toast-close aria-label="Tutup notifikasi">&times;</button>
    </div>

    <!-- Delete confirmation modal -->
    <div class="modal-backdrop" id="deleteModal" aria-hidden="true">
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="deleteTitle">
            <div class="modal-head">
                <div style="display:flex;gap:12px;align-items:flex-start;">
                    <span class="modal-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/>
                            <path d="M6 6l1 14h10l1-14"/><path d="M10 11v5M14 11v5"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="modal-title" id="deleteTitle">Hapus data ini?</h2>
                    </div>
                </div>
                <button type="button" class="modal-close" data-modal-cancel aria-label="Tutup dialog">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>

            <p class="modal-copy">
                <strong data-delete-name>Data ini</strong> akan dihapus permanen dan tidak bisa dikembalikan.
            </p>

            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-modal-cancel>Batal</button>
                <form method="POST" id="deleteForm" action="#">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, hapus</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

            /* 3D perspective tilt (Skill 11, max 6deg) */
            if (!reduceMotion && canHover) {
                document.querySelectorAll('[data-tilt]').forEach(function (card) {
                    card.addEventListener('mousemove', function (e) {
                        var r = card.getBoundingClientRect();
                        var x = (e.clientX - r.left) / r.width - 0.5;
                        var y = (e.clientY - r.top) / r.height - 0.5;
                        card.style.transform = 'rotateX(' + (-y * 6).toFixed(2) + 'deg) rotateY(' + (x * 6).toFixed(2) + 'deg)';
                    });
                    card.addEventListener('mouseleave', function () {
                        card.style.transform = 'rotateX(0deg) rotateY(0deg)';
                    });
                });
            }

            /* Client-side search filter over cards */
            var filterInput = document.querySelector('[data-filter-input]');
            if (filterInput) {
                filterInput.addEventListener('input', function () {
                    var q = filterInput.value.trim().toLowerCase();
                    var items = document.querySelectorAll('[data-filter-item]');
                    var visible = 0;
                    items.forEach(function (item) {
                        var text = (item.getAttribute('data-search-text') || '').toLowerCase();
                        var match = q === '' || text.indexOf(q) !== -1;
                        item.style.display = match ? '' : 'none';
                        if (match) { visible++; }
                    });
                    var noResults = document.querySelector('[data-no-results]');
                    if (noResults) { noResults.hidden = visible !== 0; }
                });
            }

            /* Toast */
            var toast = document.getElementById('appToast');
            var toastText = toast ? toast.querySelector('[data-toast-text]') : null;
            var toastTimer = null;

            function showToast(msg) {
                if (!toast || !toastText) { return; }
                toastText.textContent = msg;
                toast.classList.add('show');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () { toast.classList.remove('show'); }, 3600);
            }
            window.showToast = showToast;

            var toastClose = toast ? toast.querySelector('[data-toast-close]') : null;
            if (toastClose) {
                toastClose.addEventListener('click', function () { toast.classList.remove('show'); });
            }
            if (toast && toast.classList.contains('show')) {
                toastTimer = setTimeout(function () { toast.classList.remove('show'); }, 4200);
            }

            /* Delete modal */
            var modal = document.getElementById('deleteModal');
            var deleteForm = document.getElementById('deleteForm');
            var deleteName = modal ? modal.querySelector('[data-delete-name]') : null;
            var lastTrigger = null;

            function openModal(btn) {
                if (!modal || !deleteForm) { return; }
                lastTrigger = btn;
                deleteForm.setAttribute('action', btn.getAttribute('data-delete-url'));
                if (deleteName) {
                    deleteName.textContent = btn.getAttribute('data-delete-name') || 'Data ini';
                }
                modal.classList.add('open');
                modal.setAttribute('aria-hidden', 'false');
                var cancel = modal.querySelector('[data-modal-cancel]');
                if (cancel) { cancel.focus(); }
            }

            function closeModal() {
                if (!modal) { return; }
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');
                if (lastTrigger) { lastTrigger.focus(); }
            }

            document.querySelectorAll('[data-delete-url]').forEach(function (btn) {
                btn.addEventListener('click', function () { openModal(btn); });
            });
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) { closeModal(); }
                });
                modal.querySelectorAll('[data-modal-cancel]').forEach(function (btn) {
                    btn.addEventListener('click', closeModal);
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') { closeModal(); }
            });
        })();
    </script>
</body>
</html>