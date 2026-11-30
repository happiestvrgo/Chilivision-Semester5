<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    <script>
        try {
            document.querySelector('meta[name="color-scheme"]').content = localStorage.getItem("color-scheme") ?? "light dark";
        } catch (e) {}
    </script>
    <title>Chili Vision · Deteksi &amp; Klasifikasi Penyakit Pada Daun Cabai</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/chilivision-logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            font-family: 'Plus Jakarta Sans', Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --in-oklab: ;

            --bg-light: #ecf5ee;
            --bg-dark: #06100b;
            --bg-grad-start-light: #f3fbf6;
            --bg-grad-mid-light: #e2f2e8;
            --bg-grad-end-light: #d2eade;
            --bg-grad-start-dark: #050d09;
            --bg-grad-mid-dark: #081710;
            --bg-grad-end-dark: #0b2017;

            --surface-light: rgba(255, 255, 255, 0.68);
            --surface-dark: rgba(16, 33, 24, 0.62);
            --surface-alt-light: rgba(255, 255, 255, 0.46);
            --surface-alt-dark: rgba(22, 44, 32, 0.5);
            --topbar-bg-light: rgba(255, 255, 255, 0.6);
            --topbar-bg-dark: rgba(13, 29, 21, 0.62);

            --glass-bg-top-light: rgba(255, 255, 255, 0.78);
            --glass-bg-bottom-light: rgba(244, 252, 247, 0.5);
            --glass-bg-top-dark: rgba(24, 49, 36, 0.66);
            --glass-bg-bottom-dark: rgba(12, 26, 19, 0.52);

            --glass-border-light: rgba(255, 255, 255, 0.74);
            --glass-border-dark: rgba(167, 243, 208, 0.16);
            --glass-highlight-light: rgba(255, 255, 255, 0.94);
            --glass-highlight-dark: rgba(236, 253, 245, 0.22);
            --glass-edge-left-light: rgba(255, 255, 255, 0.65);
            --glass-edge-left-dark: rgba(236, 253, 245, 0.1);
            --glass-inner-shade-light: rgba(16, 62, 38, 0.06);
            --glass-inner-shade-dark: rgba(0, 0, 0, 0.32);

            --glass-shadow-light: rgba(12, 48, 30, 0.11);
            --glass-shadow-sm-light: rgba(12, 48, 30, 0.05);
            --glass-shadow-dark: rgba(0, 0, 0, 0.48);
            --glass-shadow-sm-dark: rgba(0, 0, 0, 0.28);

            --orb-1-light: rgba(34, 197, 94, 0.24);
            --orb-2-light: rgba(14, 165, 233, 0.2);
            --orb-3-light: rgba(16, 185, 129, 0.18);
            --orb-1-dark: rgba(34, 197, 94, 0.19);
            --orb-2-dark: rgba(14, 165, 233, 0.16);
            --orb-3-dark: rgba(139, 92, 246, 0.12);

            --text-main-light: #13221a;
            --text-main-dark: #e8f5ec;
            --dark-light: #0b2418;
            --dark-dark: #f2fdf5;
            --text-muted-light: #4b6354;
            --text-muted-dark: #9db9a6;

            --green-light: #146c43;
            --green-dark: #4ade80;
            --green-hover-light: #0e5332;
            --green-hover-dark: #22c55e;
            --mint-light: rgba(22, 163, 74, 0.13);
            --mint-dark: rgba(74, 222, 128, 0.15);
            --line-light: rgba(20, 83, 45, 0.14);
            --line-dark: rgba(167, 243, 208, 0.14);

            --blue-light: #0284c7;
            --blue-dark: #38bdf8;
            --blue-hover-light: #0369a1;
            --blue-hover-dark: #7dd3fc;
            --blue-bg-light: rgba(14, 165, 233, 0.14);
            --blue-bg-dark: rgba(56, 189, 248, 0.16);

            --code-bg-light: rgba(20, 108, 67, 0.1);
            --code-bg-dark: rgba(52, 211, 153, 0.14);
            --code-text-light: #115130;
            --code-text-dark: #86efac;

            --focus-ring-light: rgba(20, 108, 67, 0.28);
            --focus-ring-dark: rgba(74, 222, 128, 0.35);

            --color-scheme: light;
            --bg: var(--bg-light);
            --bg-grad-start: var(--bg-grad-start-light);
            --bg-grad-mid: var(--bg-grad-mid-light);
            --bg-grad-end: var(--bg-grad-end-light);
            --surface: var(--surface-light);
            --surface-alt: var(--surface-alt-light);
            --topbar-bg: var(--topbar-bg-light);
            --glass-bg-top: var(--glass-bg-top-light);
            --glass-bg-bottom: var(--glass-bg-bottom-light);
            --glass-border: var(--glass-border-light);
            --glass-highlight: var(--glass-highlight-light);
            --glass-edge-left: var(--glass-edge-left-light);
            --glass-inner-shade: var(--glass-inner-shade-light);
            --glass-shadow: var(--glass-shadow-light);
            --glass-shadow-sm: var(--glass-shadow-sm-light);
            --orb-1: var(--orb-1-light);
            --orb-2: var(--orb-2-light);
            --orb-3: var(--orb-3-light);
            --text-main: var(--text-main-light);
            --dark: var(--dark-light);
            --text-muted: var(--text-muted-light);
            --green: var(--green-light);
            --green-hover: var(--green-hover-light);
            --mint: var(--mint-light);
            --line: var(--line-light);
            --blue: var(--blue-light);
            --blue-hover: var(--blue-hover-light);
            --blue-bg: var(--blue-bg-light);
            --code-bg: var(--code-bg-light);
            --code-text: var(--code-text-light);
            --focus-ring: var(--focus-ring-light);

            @media (prefers-color-scheme: dark) {
                --color-scheme: dark;
                --bg: var(--bg-dark);
                --bg-grad-start: var(--bg-grad-start-dark);
                --bg-grad-mid: var(--bg-grad-mid-dark);
                --bg-grad-end: var(--bg-grad-end-dark);
                --surface: var(--surface-dark);
                --surface-alt: var(--surface-alt-dark);
                --topbar-bg: var(--topbar-bg-dark);
                --glass-bg-top: var(--glass-bg-top-dark);
                --glass-bg-bottom: var(--glass-bg-bottom-dark);
                --glass-border: var(--glass-border-dark);
                --glass-highlight: var(--glass-highlight-dark);
                --glass-edge-left: var(--glass-edge-left-dark);
                --glass-inner-shade: var(--glass-inner-shade-dark);
                --glass-shadow: var(--glass-shadow-dark);
                --glass-shadow-sm: var(--glass-shadow-sm-dark);
                --orb-1: var(--orb-1-dark);
                --orb-2: var(--orb-2-dark);
                --orb-3: var(--orb-3-dark);
                --text-main: var(--text-main-dark);
                --dark: var(--dark-dark);
                --text-muted: var(--text-muted-dark);
                --green: var(--green-dark);
                --green-hover: var(--green-hover-dark);
                --mint: var(--mint-dark);
                --line: var(--line-dark);
                --blue: var(--blue-dark);
                --blue-hover: var(--blue-hover-dark);
                --blue-bg: var(--blue-bg-dark);
                --code-bg: var(--code-bg-dark);
                --code-text: var(--code-text-dark);
                --focus-ring: var(--focus-ring-dark);
            }

            &:has(> head > meta[name="color-scheme"][content="dark"]) {
                color-scheme: dark;
                --color-scheme: dark;
                --bg: var(--bg-dark);
                --bg-grad-start: var(--bg-grad-start-dark);
                --bg-grad-mid: var(--bg-grad-mid-dark);
                --bg-grad-end: var(--bg-grad-end-dark);
                --surface: var(--surface-dark);
                --surface-alt: var(--surface-alt-dark);
                --topbar-bg: var(--topbar-bg-dark);
                --glass-bg-top: var(--glass-bg-top-dark);
                --glass-bg-bottom: var(--glass-bg-bottom-dark);
                --glass-border: var(--glass-border-dark);
                --glass-highlight: var(--glass-highlight-dark);
                --glass-edge-left: var(--glass-edge-left-dark);
                --glass-inner-shade: var(--glass-inner-shade-dark);
                --glass-shadow: var(--glass-shadow-dark);
                --glass-shadow-sm: var(--glass-shadow-sm-dark);
                --orb-1: var(--orb-1-dark);
                --orb-2: var(--orb-2-dark);
                --orb-3: var(--orb-3-dark);
                --text-main: var(--text-main-dark);
                --dark: var(--dark-dark);
                --text-muted: var(--text-muted-dark);
                --green: var(--green-dark);
                --green-hover: var(--green-hover-dark);
                --mint: var(--mint-dark);
                --line: var(--line-dark);
                --blue: var(--blue-dark);
                --blue-hover: var(--blue-hover-dark);
                --blue-bg: var(--blue-bg-dark);
                --code-bg: var(--code-bg-dark);
                --code-text: var(--code-text-dark);
                --focus-ring: var(--focus-ring-dark);
            }

            &:has(> head > meta[name="color-scheme"][content="light"]) {
                color-scheme: light;
                --color-scheme: light;
                --bg: var(--bg-light);
                --bg-grad-start: var(--bg-grad-start-light);
                --bg-grad-mid: var(--bg-grad-mid-light);
                --bg-grad-end: var(--bg-grad-end-light);
                --surface: var(--surface-light);
                --surface-alt: var(--surface-alt-light);
                --topbar-bg: var(--topbar-bg-light);
                --glass-bg-top: var(--glass-bg-top-light);
                --glass-bg-bottom: var(--glass-bg-bottom-light);
                --glass-border: var(--glass-border-light);
                --glass-highlight: var(--glass-highlight-light);
                --glass-edge-left: var(--glass-edge-left-light);
                --glass-inner-shade: var(--glass-inner-shade-light);
                --glass-shadow: var(--glass-shadow-light);
                --glass-shadow-sm: var(--glass-shadow-sm-light);
                --orb-1: var(--orb-1-light);
                --orb-2: var(--orb-2-light);
                --orb-3: var(--orb-3-light);
                --text-main: var(--text-main-light);
                --dark: var(--dark-light);
                --text-muted: var(--text-muted-light);
                --green: var(--green-light);
                --green-hover: var(--green-hover-light);
                --mint: var(--mint-light);
                --line: var(--line-light);
                --blue: var(--blue-light);
                --blue-hover: var(--blue-hover-light);
                --blue-bg: var(--blue-bg-light);
                --code-bg: var(--code-bg-light);
                --code-text: var(--code-text-light);
                --focus-ring: var(--focus-ring-light);
            }

            color-scheme: light dark;
            accent-color: var(--green);
            color: var(--text-main);
            background: var(--bg);
            --amber: #b45309;
            --amber-bg: rgba(245, 158, 11, 0.16);
            --purple: #7c3aed;
            --purple-hover: #6d28d9;
            --purple-bg: rgba(124, 58, 237, 0.14);
        }
        @supports (background: linear-gradient(in oklab, white, black)) {
            :root {
                --in-oklab: in oklab;
            }
        }
        * { box-sizing: border-box; }
        ::view-transition-group(root) {
            animation-duration: 0.24s;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }
        ::view-transition-old(root) {
            animation: none;
            z-index: 1;
            mix-blend-mode: normal;
        }
        ::view-transition-new(root) {
            animation: themeSmoothFadeIn 0.24s cubic-bezier(0.22, 1, 0.36, 1) both;
            z-index: 2;
            mix-blend-mode: normal;
        }
        @keyframes themeSmoothFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        :root.theme-switching,
        :root.theme-switching *,
        :root.theme-switching *::before,
        :root.theme-switching *::after {
            transition: none !important;
        }

        body {
            margin: 0;
            background:
                radial-gradient(ellipse 75% 45% at 10% 0%, var(--orb-1), transparent 62%),
                radial-gradient(ellipse 65% 40% at 92% 6%, var(--orb-2), transparent 60%),
                radial-gradient(ellipse 70% 45% at 80% 55%, var(--orb-3), transparent 62%),
                radial-gradient(ellipse 65% 45% at 18% 92%, var(--orb-1), transparent 60%),
                linear-gradient(140deg var(--in-oklab), var(--bg-grad-start) 0%, var(--bg-grad-mid) 52%, var(--bg-grad-end) 100%);
            color: var(--text-main);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        :where(a, button, input, select, textarea, summary, [tabindex]):focus-visible {
            outline: 2px solid var(--green);
            outline-offset: 2px;
        }

        .shell {
            max-width: 1380px;
            margin: auto;
            padding: 22px 22px 68px;
        }

        /* Liquid Glass Topbar (stays at top of page) */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 28px;
            background: linear-gradient(160deg var(--in-oklab), var(--glass-bg-top) 0%, var(--topbar-bg) 100%);
            backdrop-filter: blur(14px) saturate(150%);
            -webkit-backdrop-filter: blur(14px) saturate(150%);
            padding: 13px 20px;
            border-radius: 22px;
            corner-shape: squircle;
            border: 1px solid var(--glass-border);
            box-shadow:
                0 14px 32px -12px var(--glass-shadow),
                0 3px 10px -2px var(--glass-shadow-sm),
                inset 0 1px 0 0 var(--glass-highlight),
                inset 0 -1px 0 0 var(--glass-inner-shade);
        }
        .topbar-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            width: 100%;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            font-weight: 800;
            letter-spacing: -.028em;
            color: var(--dark);
            font-size: 1.08rem;
            min-width: 0;
        }
        .polije-brand-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 13px;
            border-radius: 14px;
            background: var(--surface-alt);
            border: 1px solid var(--line);
            box-shadow: inset 0 1px 0 var(--glass-highlight), 0 4px 12px -4px var(--glass-shadow-sm);
            flex-shrink: 0;
            max-width: 100%;
        }
        .footer .polije-brand-pill {
            background: transparent;
            border-color: transparent;
            box-shadow: none;
            padding: 2px 4px;
        }
        .polije-logo {
            height: 34px;
            width: auto;
            max-width: 100%;
            display: block;
            object-fit: contain;
            filter: drop-shadow(0 1px 4px rgba(0, 0, 0, 0.12));
        }
        .brand-mark {
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            border-radius: 14px;
            corner-shape: squircle;
            background: linear-gradient(140deg, #1d8a53 0%, #125c37 100%);
            color: #eaffeb;
            font-size: 20px;
            box-shadow:
                0 8px 20px -4px rgba(20, 108, 67, 0.38),
                inset 0 1px 0 rgba(255, 255, 255, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.35);
            flex-shrink: 0;
        }
        .top-badges {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: .76rem;
            font-weight: 700;
            padding: 7px 13px;
            border-radius: 999px;
            background: var(--mint);
            color: var(--green);
            text-decoration: none;
            border: 1px solid color-mix(in oklab, var(--green) 24%, var(--glass-border));
            box-shadow: inset 0 1px 0 var(--glass-highlight), 0 2px 8px -2px var(--glass-shadow-sm);
            transition: transform .18s cubic-bezier(0.22, 1, 0.36, 1), box-shadow .18s ease, background-color .18s ease, border-color .18s ease;
        }
        a.badge:hover {
            transform: translateY(-2px);
            background: color-mix(in oklab, var(--mint) 85%, var(--green) 15%);
            box-shadow: inset 0 1px 0 var(--glass-highlight), 0 8px 18px -6px var(--glass-shadow);
        }
        .badge.mysql {
            background: var(--blue-bg);
            color: var(--blue-hover);
            border-color: color-mix(in oklab, var(--blue) 28%, var(--glass-border));
        }
        .badge.laravel {
            background: rgba(239, 68, 68, 0.13);
            color: var(--laravel-text, #dc2626);
            border-color: rgba(239, 68, 68, 0.28);
        }
        button.theme-toggle-btn {
            width: auto;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: .76rem;
            font-weight: 700;
            background: linear-gradient(180deg var(--in-oklab), var(--glass-bg-top), var(--surface-alt));
            color: var(--dark);
            border: 1px solid var(--line);
            box-shadow: inset 0 1px 0 var(--glass-highlight), 0 4px 12px -4px var(--glass-shadow);
            user-select: none;
            transition: transform 0.1s ease, box-shadow 0.1s ease, background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }
        button.theme-toggle-btn:hover:not(:disabled) {
            background: var(--mint);
            color: var(--green);
            border-color: color-mix(in oklab, var(--green) 42%, var(--glass-border));
            box-shadow: inset 0 1px 0 var(--glass-highlight), 0 6px 16px -6px var(--glass-shadow);
            transform: none;
        }
        button.theme-toggle-btn:active:not(:disabled),
        button.theme-toggle-btn.is-pressed:not(:disabled) {
            transform: scale(0.94) translateY(1px);
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.16);
        }
        .if-dark { display: none; }
        @media (prefers-color-scheme: dark) {
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .if-light { display: none !important; }
            :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .if-dark { display: inline-flex !important; }
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) .if-light { display: none !important; }
        :root:has(> head > meta[name="color-scheme"][content="dark"]) .if-dark { display: inline-flex !important; }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 26px;
            padding: 4px 2px;
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--green);
            font-size: .73rem;
            font-weight: 800;
            letter-spacing: .11em;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 999px;
            background: linear-gradient(180deg var(--in-oklab), var(--glass-bg-top), var(--surface-alt));
            border: 1px solid var(--glass-border);
            box-shadow: inset 0 1px 0 var(--glass-highlight), 0 4px 12px -4px var(--glass-shadow-sm);
        }
        .eyebrow:before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 10px var(--green);
        }
        .hero h1 {
            font-size: clamp(1.85rem, 3.2vw, 2.7rem);
            line-height: 1.12;
            letter-spacing: -.04em;
            margin: 12px 0 4px;
            color: var(--dark);
            font-weight: 800;
            text-wrap: balance;
        }

        /* KPI Top Cards — Liquid Glass */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .kpi-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(155deg var(--in-oklab), var(--glass-bg-top) 0%, var(--glass-bg-bottom) 100%);
            backdrop-filter: blur(14px) saturate(150%);
            -webkit-backdrop-filter: blur(14px) saturate(150%);
            border: 1px solid var(--glass-border);
            border-radius: 22px;
            corner-shape: squircle;
            padding: 19px 20px;
            box-shadow:
                0 14px 32px -14px var(--glass-shadow),
                0 3px 10px -2px var(--glass-shadow-sm),
                inset 0 1px 0 0 var(--glass-highlight),
                inset 1px 0 0 0 var(--glass-edge-left),
                inset 0 -1px 0 0 var(--glass-inner-shade);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform .22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow .22s ease, border-color .22s ease;
        }
        .kpi-card::before {
            content: "";
            position: absolute;
            inset: 0 18px auto 18px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--glass-highlight), transparent);
            pointer-events: none;
        }
        .kpi-card:hover {
            transform: translateY(-3px);
            border-color: color-mix(in oklab, var(--green) 32%, var(--glass-border));
            box-shadow:
                0 20px 40px -14px var(--glass-shadow),
                0 6px 16px -4px var(--glass-shadow-sm),
                inset 0 1px 0 0 var(--glass-highlight);
        }
        .kpi-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            font-size: .75rem;
            font-weight: 800;
            color: var(--text-muted);
            margin-bottom: 11px;
            letter-spacing: .015em;
        }
        .kpi-badge {
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--mint);
            color: var(--green);
            font-size: .71rem;
            font-weight: 700;
            border: 1px solid color-mix(in oklab, var(--green) 22%, var(--glass-border));
            box-shadow: inset 0 1px 0 var(--glass-highlight);
            white-space: nowrap;
        }
        .kpi-val {
            font-size: 1.46rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 6px;
            letter-spacing: -.025em;
            font-variant-numeric: tabular-nums;
        }
        .kpi-sub {
            font-size: .78rem;
            color: var(--text-muted);
            line-height: 1.48;
        }
        .pipeline-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .69rem;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 999px;
            background: var(--blue-bg);
            color: var(--blue-hover);
            border: 1px solid color-mix(in oklab, var(--blue) 28%, var(--glass-border));
            box-shadow: inset 0 1px 0 var(--glass-highlight);
            margin-top: 12px;
        }

        /* Main Grid & Liquid Glass Cards */
        .workspace {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(360px, .85fr);
            gap: 20px;
            margin-bottom: 24px;
        }
        .card {
            position: relative;
            min-width: 0;
            background: linear-gradient(155deg var(--in-oklab), var(--glass-bg-top) 0%, var(--glass-bg-bottom) 100%);
            backdrop-filter: blur(14px) saturate(150%);
            -webkit-backdrop-filter: blur(14px) saturate(150%);
            border: 1px solid var(--glass-border);
            border-radius: 26px;
            corner-shape: squircle;
            padding: 23px;
            box-shadow:
                0 18px 40px -16px var(--glass-shadow),
                0 4px 12px -2px var(--glass-shadow-sm),
                inset 0 1px 0 0 var(--glass-highlight),
                inset 1px 0 0 0 var(--glass-edge-left),
                inset 0 -1px 0 0 var(--glass-inner-shade);
        }
        .card::before {
            content: "";
            position: absolute;
            inset: 0 26px auto 26px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--glass-highlight), transparent);
            pointer-events: none;
        }
        .card-title {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }
        .card h2 {
            color: var(--dark);
            font-size: 1.12rem;
            font-weight: 800;
            letter-spacing: -.022em;
            margin: 0;
        }
        .card-subtitle {
            color: var(--text-muted);
            font-size: .81rem;
            margin: 5px 0 0;
            line-height: 1.45;
        }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--green);
            background: var(--mint);
            border: 1px solid color-mix(in oklab, var(--green) 26%, var(--glass-border));
            border-radius: 999px;
            padding: 6px 13px;
            font-size: .74rem;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: inset 0 1px 0 var(--glass-highlight);
        }
        .pill:before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.22);
        }

        /* Camera Preview — Frosted Obsidian Lens Frame */
        .preview {
            position: relative;
            background:
                radial-gradient(circle at 30% 20%, rgba(34, 197, 94, 0.16), transparent 55%),
                radial-gradient(circle at center, #143224 0%, #091811 100%);
            border-radius: 20px;
            corner-shape: squircle;
            width: 100%;
            min-height: 360px;
            height: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1.5px solid var(--glass-border);
            box-shadow:
                inset 0 2px 16px rgba(0, 0, 0, 0.36),
                0 12px 28px -12px var(--glass-shadow);
            margin-left: auto;
            margin-right: auto;
        }
        .preview:has(#uploadedImage:not([hidden])),
        .preview:has(#video:not([hidden])) {
            width: fit-content;
            max-width: 100%;
            min-height: 0;
            height: auto;
        }
        #video { display: block; width: auto; height: auto; max-width: 100%; object-fit: contain; }
        #uploadedImage { display: block; width: auto; height: auto; max-width: 100%; object-fit: contain; }
        [hidden] { display: none !important; }
        .overlay { position: absolute; inset: 0; width: 100%; height: 100%; pointer-events: none; }
        .placeholder { color: #c7dfcb; padding: 40px; text-align: center; line-height: 1.65; max-width: 440px; }
        .placeholder-icon {
            font-size: 2.2rem;
            margin-bottom: 12px;
            display: inline-grid;
            place-items: center;
            width: 66px;
            height: 66px;
            border-radius: 20px;
            corner-shape: squircle;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.32), 0 10px 24px rgba(0, 0, 0, 0.25);
        }
        .placeholder strong { display: block; color: #f0fdf4; font-size: 1.06rem; margin-bottom: 6px; }

        .toolbar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 14px;
        }
        .field-label {
            display: block;
            font-weight: 700;
            color: var(--text-main);
            font-size: .79rem;
            margin-bottom: 6px;
        }
        button, select, input[type="number"], input[type="text"] {
            width: 100%;
            border-radius: 13px;
            padding: 10px 14px;
            font-size: .87rem;
            font-family: inherit;
        }
        button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: linear-gradient(180deg, #1f935a 0%, #146c43 100%);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            box-shadow:
                0 8px 20px -6px rgba(20, 108, 67, 0.42),
                inset 0 1px 0 rgba(255, 255, 255, 0.36);
            transition: transform .16s cubic-bezier(0.22, 1, 0.36, 1), box-shadow .16s ease, filter .16s ease, background .16s ease, border-color .16s ease;
        }
        button:hover:not(:disabled) {
            background: linear-gradient(180deg, #1a814e 0%, #0f5836 100%);
            transform: translateY(-1.5px);
            box-shadow:
                0 12px 26px -6px rgba(20, 108, 67, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.42);
        }
        button:active:not(:disabled) {
            transform: translateY(0) scale(0.985);
        }
        button:disabled { opacity: .52; cursor: not-allowed; box-shadow: none; }

        button.secondary {
            background: linear-gradient(180deg var(--in-oklab), var(--glass-bg-top), var(--surface-alt));
            color: var(--green);
            border: 1px solid var(--line);
            box-shadow:
                inset 0 1px 0 var(--glass-highlight),
                0 4px 12px -4px var(--glass-shadow-sm);
        }
        button.secondary:hover:not(:disabled) {
            background: var(--mint);
            color: var(--green);
            border-color: color-mix(in oklab, var(--green) 42%, var(--line));
            box-shadow:
                inset 0 1px 0 var(--glass-highlight),
                0 8px 18px -6px var(--glass-shadow);
        }

        button.water-btn {
            background: linear-gradient(180deg, #1bb1f5 0%, #0284c7 100%);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow:
                0 8px 20px -6px rgba(2, 132, 199, 0.44),
                inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }
        button.water-btn:hover:not(:disabled) {
            background: linear-gradient(180deg, #0ea5e9 0%, #0369a1 100%);
            box-shadow:
                0 12px 26px -6px rgba(2, 132, 199, 0.52),
                inset 0 1px 0 rgba(255, 255, 255, 0.46);
        }

        button.pesticide-btn {
            background: linear-gradient(180deg, #986bf8 0%, #7c3aed 100%);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow:
                0 8px 20px -6px rgba(124, 58, 237, 0.44),
                inset 0 1px 0 rgba(255, 255, 255, 0.38);
        }
        button.pesticide-btn:hover:not(:disabled) {
            background: linear-gradient(180deg, #8b5cf6 0%, #6d28d9 100%);
            box-shadow:
                0 12px 26px -6px rgba(124, 58, 237, 0.52),
                inset 0 1px 0 rgba(255, 255, 255, 0.44);
        }

        select, input[type="number"], input[type="text"] {
            background: var(--surface-alt);
            color: var(--text-main);
            border: 1px solid var(--line);
            box-shadow: inset 0 1px 2px var(--glass-inner-shade);
            outline: none;
            transition: border-color .16s ease, box-shadow .16s ease, background-color .16s ease;
        }
        select:focus, input[type="number"]:focus, input[type="text"]:focus {
            background: var(--surface);
            border-color: var(--green);
            box-shadow: 0 0 0 3.5px var(--focus-ring), inset 0 1px 0 var(--glass-highlight);
        }

        .threshold-box {
            margin-top: 14px;
            padding: 13px 16px;
            border-radius: 16px;
            background: var(--surface-alt);
            border: 1px solid var(--glass-border);
            box-shadow: inset 0 1px 0 var(--glass-highlight);
        }
        .threshold-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 6px;
        }
        .threshold-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .threshold-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 999px;
            background: var(--mint);
            color: var(--green);
            font-size: .78rem;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            border: 1px solid color-mix(in oklab, var(--green) 24%, var(--glass-border));
            box-shadow: inset 0 1px 0 var(--glass-highlight);
        }
        button.threshold-reset-btn {
            width: auto;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
            background: var(--surface);
            color: var(--text-muted);
            border: 1px solid var(--line);
            box-shadow: inset 0 1px 0 var(--glass-highlight);
        }
        button.threshold-reset-btn:hover:not(:disabled) {
            background: var(--mint);
            color: var(--green);
            border-color: var(--green);
            transform: none;
            box-shadow: inset 0 1px 0 var(--glass-highlight);
        }
        input[type="range"].threshold-slider {
            --slider-track-size: 0.45rem;
            --slider-thumb-size: 1.2rem;
            --slider-track-radius: 999px;
            --slider-thumb-radius: 50%;
            --slider-track-color: var(--line);
            --slider-fill-color: var(--green);
            --slider-thumb-color: var(--slider-fill-color);
            --slider-direction: to right;
            --attr-min: attr(min type(<number>), 0.1);
            --attr-max: attr(max type(<number>), 0.95);
            --control-value: attr(value type(<number>), 0.45);
            --slider-progress: calc(
                progress(var(--control-value), var(--attr-min), var(--attr-max)) * 100%
            );

            appearance: none;
            inline-size: 100%;
            block-size: 1.9rem;
            margin: 0;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            cursor: pointer;
            accent-color: var(--green);
        }
        input[type="range"].threshold-slider:dir(rtl) {
            --slider-direction: to left;
        }
        @supports not (opacity: progress(1, 0, 100)) {
            input[type="range"].threshold-slider {
                --slider-progress: calc(
                    (var(--control-value) - var(--attr-min)) /
                    (var(--attr-max) - var(--attr-min)) * 100%
                );
            }
        }
        input[type="range"].threshold-slider::-webkit-slider-runnable-track {
            block-size: var(--slider-track-size);
            border: 0;
            border-radius: var(--slider-track-radius);
            background: linear-gradient(
                var(--slider-direction),
                var(--slider-fill-color) var(--slider-progress),
                var(--slider-track-color) var(--slider-progress)
            );
        }
        input[type="range"].threshold-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            inline-size: var(--slider-thumb-size);
            block-size: var(--slider-thumb-size);
            margin-block-start: calc(
                (var(--slider-track-size) - var(--slider-thumb-size)) / 2
            );
            border: 2.5px solid #ffffff;
            border-radius: var(--slider-thumb-radius);
            background: var(--slider-thumb-color);
            box-shadow: 0 3px 10px rgba(16, 42, 29, 0.28);
        }
        input[type="range"].threshold-slider::-moz-range-track {
            block-size: var(--slider-track-size);
            border: 0;
            border-radius: var(--slider-track-radius);
            background: var(--slider-track-color);
        }
        input[type="range"].threshold-slider::-moz-range-progress {
            block-size: var(--slider-track-size);
            border-radius: var(--slider-track-radius);
            background: var(--slider-fill-color);
        }
        input[type="range"].threshold-slider::-moz-range-thumb {
            inline-size: var(--slider-thumb-size);
            block-size: var(--slider-thumb-size);
            border: 2.5px solid #ffffff;
            border-radius: var(--slider-thumb-radius);
            background: var(--slider-thumb-color);
            box-shadow: 0 3px 10px rgba(16, 42, 29, 0.28);
        }
        input[type="range"].threshold-slider:focus-visible {
            outline: 2px solid var(--slider-fill-color);
            outline-offset: 4px;
        }
        .threshold-hint {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            font-size: .74rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .upload-zone {
            border: 1.5px dashed color-mix(in oklab, var(--green) 36%, var(--line));
            border-radius: 17px;
            padding: 16px;
            margin-top: 14px;
            background: var(--surface-alt);
            box-shadow: inset 0 1px 0 var(--glass-highlight);
            transition: border-color .18s ease, background-color .18s ease;
        }
        .upload-zone:hover {
            border-color: var(--green);
        }
        .upload-zone input[type="file"] { width: 100%; margin-top: 4px; font-size: .82rem; color: var(--text-muted); }
        .status { color: var(--green); min-height: 20px; margin: 12px 0 0; font-size: .84rem; font-weight: 700; }
        .db-banner {
            margin-top: 12px;
            padding: 11px 14px;
            border-radius: 14px;
            font-size: .82rem;
            font-weight: 600;
            background: var(--blue-bg);
            color: var(--blue-hover);
            border: 1px solid color-mix(in oklab, var(--blue) 32%, var(--glass-border));
            box-shadow: inset 0 1px 0 var(--glass-highlight);
        }
        .db-banner.saved {
            background: var(--mint);
            color: var(--green);
            border-color: color-mix(in oklab, var(--green) 35%, var(--glass-border));
        }
        .db-banner.skipped {
            background: rgba(245, 158, 11, 0.15);
            color: #d97706;
            border-color: rgba(245, 158, 11, 0.35);
        }

        .result {
            color: var(--text-main);
            background: var(--surface-alt);
            border: 1px solid var(--glass-border);
            border-radius: 14px;
            padding: 13px 15px;
            margin-top: 12px;
            font-size: .86rem;
            box-shadow: inset 0 1px 0 var(--glass-highlight);
        }
        .detection {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid var(--line);
        }
        .detection:last-child { border-bottom: 0; }
        .confidence { color: var(--green); font-weight: 800; font-variant-numeric: tabular-nums; }

        /* Chatbot Panel — Frosted Glass Container */
        .chat-box {
            display: flex;
            flex-direction: column;
            height: 435px;
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            corner-shape: squircle;
            background: var(--surface-alt);
            box-shadow: inset 0 1px 0 var(--glass-highlight), inset 0 -1px 0 var(--glass-inner-shade);
            overflow: hidden;
        }
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            scrollbar-width: thin;
            scrollbar-color: var(--line) transparent;
        }
        .chat-bubble {
            max-width: 88%;
            padding: 11px 14px;
            border-radius: 16px;
            font-size: .83rem;
            line-height: 1.52;
            white-space: pre-line;
            box-shadow: 0 4px 14px -4px var(--glass-shadow-sm);
        }
        .chat-bubble.bot {
            align-self: flex-start;
            background: linear-gradient(160deg var(--in-oklab), var(--glass-bg-top), var(--surface));
            border: 1px solid var(--glass-border);
            box-shadow: inset 0 1px 0 var(--glass-highlight), 0 4px 14px -4px var(--glass-shadow-sm);
            color: var(--text-main);
            border-bottom-left-radius: 5px;
        }
        .chat-bubble.user {
            align-self: flex-end;
            background: linear-gradient(135deg, #1e8f57 0%, #13623b 100%);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.34), 0 8px 18px -6px rgba(20, 108, 67, 0.42);
            border-bottom-right-radius: 5px;
        }
        .chat-time {
            display: block;
            font-size: .68rem;
            opacity: .72;
            margin-top: 4px;
        }
        .chat-inline-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }
        .chat-inline-btn {
            width: auto;
            padding: 7px 12px;
            font-size: .76rem;
            border-radius: 10px;
            font-weight: 700;
            box-shadow: 0 3px 10px -2px var(--glass-shadow-sm);
        }
        .chat-inline-btn.confirm-yes {
            background: linear-gradient(180deg, #1f935a 0%, #146c43 100%);
            color: #ffffff;
        }
        .chat-inline-btn.confirm-no {
            background: rgba(239, 68, 68, 0.16);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.32);
        }
        .chat-inline-btn.confirm-no:hover:not(:disabled) {
            background: rgba(239, 68, 68, 0.25);
        }
        .chat-inline-btn.model-option {
            background: var(--mint);
            color: var(--green);
            border: 1px solid color-mix(in oklab, var(--green) 28%, var(--glass-border));
        }
        .chat-inline-btn.model-option:hover:not(:disabled) {
            background: color-mix(in oklab, var(--mint) 78%, var(--green) 22%);
        }
        .chat-inline-btn.model-option.active {
            background: linear-gradient(180deg, #1f935a 0%, #146c43 100%);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.25);
        }
        .chat-photo-preview {
            display: block;
            width: 100%;
            max-width: 240px;
            max-height: 220px;
            border-radius: 12px;
            margin-top: 8px;
            object-fit: cover;
            border: 1px solid var(--glass-border);
            cursor: zoom-in;
        }
        .chat-quick-chips {
            display: flex;
            gap: 7px;
            padding: 9px 12px;
            background: var(--surface-alt);
            overflow-x: auto;
            scroll-snap-type: x proximity;
            border-top: 1px solid var(--line);
            scrollbar-width: thin;
            scrollbar-color: var(--line) transparent;
        }
        .chip {
            flex: 0 0 auto;
            scroll-snap-align: start;
            width: auto;
            padding: 6px 12px;
            font-size: .74rem;
            border-radius: 999px;
            background: linear-gradient(180deg var(--in-oklab), var(--glass-bg-top), var(--surface));
            color: var(--dark);
            border: 1px solid var(--line);
            white-space: nowrap;
            font-weight: 700;
            box-shadow: inset 0 1px 0 var(--glass-highlight), 0 2px 6px -2px var(--glass-shadow-sm);
        }
        .chip:hover:not(:disabled) {
            background: var(--mint);
            color: var(--green);
            border-color: color-mix(in oklab, var(--green) 42%, var(--line));
        }
        .chat-input-row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 8px;
            padding: 10px;
            background: var(--surface);
            border-top: 1px solid var(--line);
        }

        /* Bottom 3-Column Section: Sensors & Manual Spray */
        .iot-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }
        .spray-box {
            background: var(--surface-alt);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 14px 15px;
            margin-bottom: 12px;
            box-shadow: inset 0 1px 0 var(--glass-highlight);
        }
        .spray-box h4 {
            margin: 0 0 6px;
            font-size: .88rem;
            color: var(--dark);
            font-weight: 800;
        }
        .spray-meta {
            font-size: .8rem;
            color: var(--text-muted);
            line-height: 1.55;
        }
        table.api-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: .83rem;
        }
        table.api-table th, table.api-table td {
            text-align: left;
            padding: 12px 14px;
            border-bottom: 1px solid var(--line);
            line-height: 1.6;
            vertical-align: top;
        }
        table.api-table td code {
            display: inline-block;
            white-space: nowrap;
            line-height: 1.35;
            margin: 2px 1px;
            vertical-align: baseline;
        }
        table.api-table th {
            background: var(--surface-alt);
            color: var(--dark);
            font-weight: 800;
        }
        table.api-table thead th:first-child { border-top-left-radius: 12px; }
        table.api-table thead th:last-child { border-top-right-radius: 12px; }
        table.api-table tbody tr {
            transition: background-color .15s ease;
        }
        table.api-table tbody tr:hover {
            background: var(--surface-alt);
        }
        table.api-table tbody tr:last-child td {
            border-bottom: 0;
        }
        table.api-table a {
            color: var(--green);
            font-weight: 700;
            text-decoration: none;
        }
        table.api-table a:hover {
            text-decoration: underline;
            text-decoration-thickness: 2px;
        }
        code {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            background: var(--code-bg);
            padding: 2px 7px;
            border-radius: 6px;
            font-size: .76rem;
            line-height: 1.35;
            color: var(--code-text);
            border: 1px solid color-mix(in oklab, var(--green) 16%, transparent);
            box-decoration-break: clone;
            -webkit-box-decoration-break: clone;
        }
        .analytics-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }
        .hardware-banner {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }
        .esp32-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: .76rem;
            font-weight: 800;
            border: 1px solid var(--glass-border);
            background: var(--surface-alt);
            color: var(--text-main);
            box-shadow: inset 0 1px 0 var(--glass-highlight);
        }
        .esp32-pill.online { background: rgba(16, 185, 129, .16); color: #059669; border-color: rgba(16, 185, 129, .38); }
        .esp32-pill.warning { background: rgba(245, 158, 11, .16); color: #d97706; border-color: rgba(245, 158, 11, .38); }
        .esp32-pill.offline { background: rgba(239, 68, 68, .16); color: #dc2626; border-color: rgba(239, 68, 68, .38); }
        .esp32-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
            display: inline-block;
            box-shadow: 0 0 8px currentColor;
        }
        .chart-frame {
            width: 100%;
            background: var(--surface-alt);
            border: 1px solid var(--glass-border);
            border-radius: 17px;
            padding: 13px;
            margin-top: 8px;
            box-shadow: inset 0 1px 0 var(--glass-highlight);
        }
        .chart-plot-wrap {
            position: relative;
            width: 100%;
            border-radius: 10px;
            outline: none;
            touch-action: pan-y;
            cursor: crosshair;
        }
        .chart-plot-wrap:focus-visible {
            box-shadow: 0 0 0 2px var(--green);
        }
        .chart-svg {
            width: 100%;
            height: 195px;
            display: block;
            overflow: visible;
            user-select: none;
        }
        .chart-dot {
            transition: r 0.14s ease, stroke-width 0.14s ease, opacity 0.14s ease;
        }
        .chart-tooltip {
            position: absolute;
            top: 8px;
            left: 8px;
            z-index: 25;
            min-width: 168px;
            max-width: 235px;
            padding: 10px 12px;
            border-radius: 14px;
            background: linear-gradient(155deg var(--in-oklab), var(--glass-bg-top), var(--surface));
            backdrop-filter: blur(12px) saturate(150%);
            -webkit-backdrop-filter: blur(12px) saturate(150%);
            border: 1px solid var(--glass-border);
            box-shadow:
                0 14px 32px -6px var(--glass-shadow),
                inset 0 1px 0 var(--glass-highlight);
            color: var(--text-main);
            font-size: .74rem;
            line-height: 1.45;
            pointer-events: auto;
            transform: translate3d(0, 0, 0);
        }
        .chart-tooltip[hidden] {
            display: none !important;
        }
        .chart-tooltip-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: .7rem;
            font-weight: 700;
            color: var(--text-muted);
            padding-bottom: 5px;
            margin-bottom: 5px;
            border-bottom: 1px solid var(--line);
        }
        .chart-tooltip-pin {
            font-size: .66rem;
            font-weight: 800;
            padding: 1px 6px;
            border-radius: 999px;
            background: var(--mint);
            color: var(--green);
        }
        .chart-tooltip-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 2px;
        }
        .chart-tooltip-meta {
            margin-top: 5px;
            padding-top: 4px;
            border-top: 1px dashed var(--line);
            font-size: .69rem;
            color: var(--text-muted);
        }
        .chart-legend {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: .75rem;
            color: var(--text-muted);
            margin-top: 8px;
            font-weight: 600;
        }
        .chart-inspector {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 8px;
            padding: 8px 11px;
            border-radius: 12px;
            background: var(--surface);
            border: 1px solid var(--glass-border);
            box-shadow: inset 0 1px 0 var(--glass-highlight);
            font-size: .73rem;
            color: var(--text-main);
        }
        .chart-nav-group {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        button.chart-nav-btn {
            width: auto;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: .72rem;
            font-weight: 700;
            background: var(--surface-alt);
            color: var(--text-main);
            border: 1px solid var(--line);
            box-shadow: inset 0 1px 0 var(--glass-highlight);
            cursor: pointer;
        }
        button.chart-nav-btn:hover:not(:disabled) {
            background: var(--mint);
            color: var(--green);
            border-color: color-mix(in oklab, var(--green) 42%, var(--line));
            transform: none;
            box-shadow: inset 0 1px 0 var(--glass-highlight);
        }
        .stat-bar-row {
            margin-bottom: 11px;
        }
        .stat-bar-label {
            display: flex;
            justify-content: space-between;
            font-size: .78rem;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--text-main);
        }
        .stat-bar-track {
            width: 100%;
            height: 9px;
            border-radius: 999px;
            background: var(--line);
            overflow: hidden;
            box-shadow: inset 0 1px 2px var(--glass-inner-shade);
        }
        .stat-bar-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--green), #34d399);
            box-shadow: 0 0 10px rgba(52, 211, 153, 0.35);
            transition: width .35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .export-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-top: 10px;
        }
        .export-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 13px;
            border-radius: 13px;
            border: 1px solid var(--line);
            background: linear-gradient(180deg var(--in-oklab), var(--glass-bg-top), var(--surface-alt));
            color: var(--text-main);
            font-size: .78rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: inset 0 1px 0 var(--glass-highlight), 0 3px 10px -4px var(--glass-shadow-sm);
            transition: transform .16s cubic-bezier(0.22, 1, 0.36, 1), border-color .16s ease, color .16s ease, box-shadow .16s ease;
        }
        .export-btn:hover {
            transform: translateY(-2px);
            border-color: color-mix(in oklab, var(--green) 42%, var(--glass-border));
            color: var(--green);
            box-shadow: inset 0 1px 0 var(--glass-highlight), 0 10px 20px -8px var(--glass-shadow);
        }
        .footer {
            color: var(--text-muted);
            text-align: center;
            font-size: .82rem;
            margin-top: 36px;
            padding-top: 22px;
            border-top: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        .footer-logo-row {
            margin-bottom: 2px;
        }
        .footer-polije-logo {
            height: 36px;
        }
        .footer-title {
            margin: 0;
            color: var(--dark);
            font-size: .86rem;
            font-weight: 700;
        }
        .footer-credit {
            margin: 0;
            color: var(--text-muted);
            font-size: .78rem;
            font-weight: 600;
        }
        .workspace > *,
        .iot-grid > *,
        .analytics-grid > *,
        .hardware-banner > *,
        .kpi-grid > * {
            min-width: 0;
        }
        @media (max-width: 1024px) {
            .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .workspace { grid-template-columns: minmax(0, 1fr); }
            .iot-grid { grid-template-columns: minmax(0, 1fr); }
            .analytics-grid { grid-template-columns: minmax(0, 1fr); }
            .hardware-banner { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 600px) {
            .kpi-grid { grid-template-columns: minmax(0, 1fr); }
            .toolbar { grid-template-columns: minmax(0, 1fr); }
            .export-grid { grid-template-columns: minmax(0, 1fr); }
        }
    </style>
</head>
<body>
<main class="shell">
    <nav class="topbar">
        <div class="topbar-head">
            <div class="brand">
                <span class="brand-mark" style="padding:0;overflow:hidden;"><img src="{{ asset('images/chilivision-logo.svg') }}" alt="Logo ChiliVision" style="width:100%;height:100%;object-fit:cover;display:block;"></span>
                <div>
                    <div>Chili Vision · Deteksi &amp; Klasifikasi Penyakit Pada Daun Cabai</div>
                </div>
            </div>
            <div class="polije-brand-pill" title="Politeknik Negeri Jember">
                <span class="if-light"><img src="{{ asset('images/logo-polije.png') }}" alt="Logo Politeknik Negeri Jember" class="polije-logo"></span>
                <span class="if-dark"><img src="{{ asset('images/logo-polije-dark.png') }}" alt="Logo Politeknik Negeri Jember" class="polije-logo"></span>
            </div>
        </div>
        <div class="top-badges">
            <button type="button" id="themeToggleBtn" class="theme-toggle-btn" aria-label="Ubah Tema Terang atau Gelap">
                <span class="if-light">🌙 Dark Mode</span>
                <span class="if-dark">☀️ Light Mode</span>
            </button>
            {{--
            <span class="badge laravel">⚡ Laravel Full-Stack</span>
            <span class="badge mysql">🗄️ TiDB Cloud Connected</span>
            <span class="esp32-pill" id="navEsp32Badge"><span class="esp32-dot"></span><span>ESP32: Memuat...</span></span>
            <a class="badge" href="api" target="_blank">📚 Dokumentasi &amp; Playground API (/api) ↗</a>
            <a class="badge" href="api?format=json" target="_blank">📄 Raw JSON Spec ↗</a>
            <a class="badge" href="api/dashboard/state" target="_blank">📡 Live State JSON ↗</a>
             --}}
        </div>
    </nav>

    <section class="hero">
        <div>
            <span class="eyebrow">Computer Vision · IoT Sensor · Smart Chatbot</span>
            <h1>Monitoring Tanaman Cabai Terintegrasi Database TiDB Cloud.</h1>
        </div>
    </section>

    <!-- 4 Real-Time Summary Cards -->
    <section class="kpi-grid">
        <div class="kpi-card">
            <div>
                <div class="kpi-header">
                    <span>🍃 DETEKSI DAUN TERAKHIR</span>
                    <span class="kpi-badge" id="kpiLeafCount">0 tersimpan</span>
                </div>
                <div class="kpi-val" id="kpiLeafName">Memuat...</div>
                <div class="kpi-sub" id="kpiLeafMeta">Jika daun tidak berubah, gambar tidak dikirim ke database.</div>
            </div>
            <div>{{-- <span class="pipeline-tag">🔗 API Gambar Daun → TiDB Cloud</span> --}}</div>
        </div>

        <div class="kpi-card">
            <div>
                <div class="kpi-header">
                    <span>🌱 SENSOR SOIL MOISTURE</span>
                    <span class="kpi-badge" id="kpiSoilStatus">Optimal</span>
                </div>
                <div class="kpi-val" id="kpiSoilVal">-- %</div>
                <div class="kpi-sub" id="kpiSoilMeta">Menunggu pembacaan sensor...</div>
            </div>
            <div>{{--<span class="pipeline-tag">🔄 Web &gt; Chatbot &gt; Database</span>--}}</div>
        </div>

        <div class="kpi-card">
            <div>
                <div class="kpi-header">
                    <span>🌡️ SENSOR DHT22 (SUHU &amp; UDARA)</span>
                    <span class="kpi-badge" id="kpiDhtStatus">Optimal</span>
                </div>
                <div class="kpi-val" id="kpiDhtVal">-- °C / -- %</div>
                <div class="kpi-sub" id="kpiDhtMeta">Menunggu pembacaan sensor...</div>
            </div>
            <div>{{--<span class="pipeline-tag">🔄 Web &gt; Chatbot &gt; Database</span>--}}</div>
        </div>

        <div class="kpi-card">
            <div>
                <div class="kpi-header">
                    <span>⏱️ HISTORI PENYEMPROTAN TERAKHIR</span>
                    <span class="kpi-badge">TiDB Cloud Log</span>
                </div>
                <div class="kpi-sub" style="margin-top:4px;">
                    💧 <strong>Air:</strong> <span id="kpiLastWater">Belum ada</span><br>
                    🧪 <strong>Pestisida:</strong> <span id="kpiLastPesticide">Belum ada</span>
                </div>
            </div>
            <div>{{--<span class="pipeline-tag">🎛️ Web Button &amp; Chatbot Command</span>--}}</div>
        </div>
    </section>

    <!-- Workspace: Left = Computer Vision, Right = Chatbot & Last Leaf DB Card -->
    <section class="workspace">
        <!-- Computer Vision Card -->
        <div class="card">
            <div class="card-title">
                <div>
                    <h2>📷 1. Computer Vision — API Gambar Daun</h2>
                    <p class="card-subtitle">Deteksi terakhir daun cabai. Jika daun tidak berubah, gambar tidak dikirim ulang ke database TiDB Cloud.</p>
                </div>
                <span class="pill" id="cvPill">CV Ready</span>
            </div>

            <div class="preview">
                <video id="video" autoplay playsinline hidden></video>
                <img id="uploadedImage" alt="Gambar upload dengan hasil deteksi" hidden>
                <canvas id="overlay" class="overlay" hidden></canvas>
                <div id="placeholder" class="placeholder">
                    <div class="placeholder-icon">🍃</div>
                    <strong>Belum ada gambar daun untuk dianalisis</strong>
                    Aktifkan kamera langsung atau upload foto daun cabai dari perangkat Anda.
                </div>
            </div>

            <div class="toolbar">
                <div>
                    <label class="field-label" for="cameraSelect">🎥 Sumber kamera</label>
                    <select id="cameraSelect"><option>Memuat kamera...</option></select>
                </div>
                <div>
                    <label class="field-label" for="model">🧠 Model analisis AI (ONNX)</label>
                    @php
                        $modelsDir = base_path('models');
                        $initialModels = [
                            [
                                'id' => 'yolov8n-chili',
                                'name' => 'Yolov8n (Deteksi Penyakit Daun Cabai)',
                                'available' => is_file($modelsDir . DIRECTORY_SEPARATOR . 'yolov8n_chili.onnx'),
                            ],
                            [
                                'id' => 'yolov8n-chili-finetune',
                                'name' => 'Hybrid YOLOv8n + CNN (Deteksi Penyakit Daun Cabai)',
                                'available' => is_file($modelsDir . DIRECTORY_SEPARATOR . 'yolov8n_chili_finetune.onnx'),
                            ],
                            [
                                'id' => 'cnn-5ch-chili',
                                'name' => 'CNN (Klasifikasi Penyakit Daun Cabai)',
                                'available' => is_file($modelsDir . DIRECTORY_SEPARATOR . 'cnn_5ch_7kelas_hard_negative.onnx'),
                            ],
                        ];
                    @endphp
                    <select id="model">
                        @foreach($initialModels as $idx => $m)
                            <option value="{{ $m['id'] }}" {{ !$m['available'] ? 'disabled' : '' }} {{ $m['id'] === 'yolov8n-chili-finetune' ? 'selected' : '' }}>
                                {{ $m['name'] }}{{ !$m['available'] ? ' — belum tersedia' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="threshold-box">
                <div class="threshold-header">
                    <label class="field-label" for="thresholdSlider" style="margin-bottom:0;">🎯 Batas Keyakinan (Confidence Threshold)</label>
                    <div class="threshold-actions">
                        <span class="threshold-badge" id="thresholdValueLabel">45%</span>
                        <button type="button" class="threshold-reset-btn" id="thresholdResetBtn" title="Kembalikan ke nilai rekomendasi model">↺ Default</button>
                    </div>
                </div>
                <input
                    type="range"
                    id="thresholdSlider"
                    class="threshold-slider"
                    min="0.10"
                    max="0.95"
                    step="0.05"
                    value="0.25"
                    aria-valuetext="25%"
                >
                <div class="threshold-hint">
                    <span>10% (Sensitif)</span>
                    <span id="thresholdModeHint">Rekomendasi YOLOv8n: 25% · CNN: 50%</span>
                    <span>95% (Ketat)</span>
                </div>
            </div>

            <div class="toolbar">
                <button id="camera">📷 Aktifkan kamera</button>
                <button id="predict" class="secondary" disabled>🔍 Mulai deteksi langsung</button>
            </div>

            <div class="upload-zone">
                {{-- <label class="field-label" for="upload">📁 Atau uji API Gambar Daun dengan upload foto</label>--}}
                <label class="field-label" for="upload">📁 Upload foto untuk deteksi</label>
                <input id="upload" type="file" accept="image/jpeg,image/png,image/webp">
                <div class="toolbar" style="margin-top:10px;">
                    <button id="uploadPredict" class="secondary">📤 Upload &amp; Analisis Daun</button>
                    <button id="showCamera" class="secondary" hidden>🎥 Kembali ke Kamera</button>
                </div>
            </div>

            <p class="status" id="status">✅ Model AI ONNX siap digunakan.</p>
            <div class="db-banner" id="dbStatusBanner">
                Status Database Daun: Menunggu deteksi gambar daun...
            </div>
            <div class="result" id="result">Hasil deteksi bounding box / klasifikasi penyakit akan tampil di sini.</div>
        </div>

        <!-- Right Column: Chatbot & Latest Leaf in DB -->
        <div style="display:flex;flex-direction:column;gap:20px;">
            <!-- Smart Chatbot Card -->
            <div class="card">
                <div class="card-title">
                    <div>
                        <h2>🤖 Smart Chatbot &amp; Command Center</h2>
                        <p class="card-subtitle">Menerima data sensor otomatis (<code>Web &gt; Chatbot &gt; Database</code>) &amp; perintah semprot manual.</p>
                    </div>
                    <span class="pill">Online</span>
                </div>

                <div class="chat-box">
                    <div class="chat-messages" id="chatMessages">
                        <div class="chat-bubble bot">Load chatbot message...</div>
                        {{-- <div class="chat-bubble bot">Load chatbot message from TiDB Cloud database...</div>--}}
                    </div>
                    <div class="chat-quick-chips">
                        <button type="button" class="chip" onclick="sendQuickCommand('/status')">📊 Status</button>
                        <button type="button" class="chip" onclick="sendQuickCommand('model')">🧠 Model</button>
                        <button type="button" class="chip" onclick="sendQuickCommand('/semprot_air')">💧 Semprot Air (2s)</button>
                        <button type="button" class="chip" onclick="sendQuickCommand('/semprot_pestisida')">🧪 Semprot Pestisida (2s)</button>
                        <button type="button" class="chip" onclick="sendQuickCommand('/cek_daun')">🍃 Cek Daun</button>
                        <button type="button" class="chip" onclick="sendQuickCommand('/cek_tanah')">🌱 Cek Tanah</button>
                        <button type="button" class="chip" onclick="sendQuickCommand('/cek_suhu')">🌡️ Cek Suhu</button>
                        <button type="button" class="chip" onclick="sendQuickCommand('/histori')">⏱️ Histori</button>
                    </div>
                    <form id="chatForm" class="chat-input-row" onsubmit="handleChatSubmit(event)">
                        <input type="text" id="chatInput" placeholder="Ketik 'model', 'model yolov8n', 'semprot air', atau 'status'..." autocomplete="off">
                        <button type="submit" style="width:auto;padding:10px 18px;">📨 Kirim</button>
                    </form>
                </div>
            </div>

            <!-- Latest Saved Leaf in TiDB Cloud Card -->
            <div class="card">
                <div class="card-title">
                    <div>
                        <h2>🍃 Deteksi Daun Terakhir di TiDB Cloud</h2>
                        {{-- <p class="card-subtitle">Tabel <code>leaf_detections</code> (hanya tersimpan saat daun berubah)</p>--}}
                    </div>
                </div>
                <div id="latestLeafDbBox" style="display:flex;gap:14px;align-items:center;">
                    <img id="latestLeafThumb" src="" alt="Thumb" hidden style="width:auto;height:auto;max-width:110px;max-height:110px;object-fit:contain;border-radius:12px;border:2px solid var(--line);">
                    <div style="font-size:.83rem;line-height:1.55;color:var(--text-main);" id="latestLeafInfo">
                        Belum ada gambar daun yang disimpan.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom 3 Cards: Manual Spray Controls + Soil Moisture API + DHT11 API -->
    <section class="iot-grid">
        <!-- Manual Spray & History Card -->
        <div class="card">
            <div class="card-title">
                <div>
                    <h2>💦 Penyemprotan Manual &amp; Histori</h2>
                    <p class="card-subtitle">Tombol Web &amp; Histori Terakhir Air / Pestisida</p>
                </div>
            </div>

            <div style="margin-bottom:12px;">
                <label class="field-label" for="sprayDuration">⏱️ Durasi Penyemprotan Manual (detik)</label>
                <input type="number" id="sprayDuration" value="2" min="1" max="60" autocomplete="off">
            </div>

            <div class="toolbar" style="margin-bottom:14px;">
                <button type="button" class="water-btn" id="btnManualWater" onclick="triggerManualSprayFromWeb('water')">
                    💧 Semprot Air Manual
                </button>
                <button type="button" class="pesticide-btn" id="btnManualPesticide" onclick="triggerManualSprayFromWeb('pesticide')">
                    🧪 Semprot Pestisida Manual
                </button>
            </div>

            <div class="spray-box">
                <h4>💧 Histori Penyemprotan Terakhir Air (Otomatis Saat Tanah Kering &lt;30% &amp; Manual)</h4>
                <div class="spray-meta" id="waterHistoryBox">Memuat dari TiDB Cloud...</div>
            </div>

            <div class="spray-box" style="margin-bottom:0;">
                <h4 id="pesticideScheduleHeading">🧪 Histori &amp; Jadwal Pestisida (Tiap 5 Hari Sekali)</h4>
                <div class="spray-meta" id="pesticideHistoryBox">Memuat dari TiDB Cloud...</div>
                <div id="pesticidePolicyNote" style="margin-top:8px;padding:8px 11px;border-radius:9px;background:rgba(124, 58, 237, 0.12);color:var(--text-main);font-size:.74rem;font-weight:600;border:1px solid rgba(124, 58, 237, 0.3);">
                    ℹ️ Kebijakan Pestisida &amp; Air: Saat penyakit daun terdeteksi, bot mengirim <strong>Notifikasi Konfirmasi di Telegram</strong>. Penyemprotan otomatis pestisida berjalan <strong>Tiap 5 Hari Sekali (120 Jam)</strong>, sedangkan <strong>Air otomatis menyemprot saat Tanah Kering (&lt;30%)</strong>.
                </div>
            </div>
        </div>

        <!-- Soil Moisture Sensor Card -->
        <div class="card">
            <div class="card-title">
                <div>
                    <h2>🌱 API Sensor Soil Moisture</h2>
                    {{-- <p class="card-subtitle">Alur: <code>Web &gt; Chatbot &gt; Database</code></p>--}}
                </div>
            </div>

            <div class="spray-box">
                <h4>🌱 Pembacaan Soil Moisture Terakhir</h4>
                <div class="spray-meta" id="soilDetailBox">Memuat...</div>
            </div>

            <form onsubmit="submitSoilMoisture(event)">
                <label class="field-label" for="inputSoilMoisture">📡 Kirim / Uji Data Soil Moisture (%) ke API</label>
                <div class="toolbar" style="margin-top:6px;">
                    <input type="number" step="0.1" min="0" max="100" id="inputSoilMoisture" value="27.5" required placeholder="0 - 100%">
                    <button type="submit" class="secondary">🌱 Kirim Soil Moisture</button>
                </div>
                {{-- <p style="font-size:.75rem;color:var(--text-muted);margin:8px 0 0;">Mengirim ke <code>POST /api/sensor/soil-moisture</code> → langsung memperbarui Web, mengirim notifikasi ke Chatbot, dan menyimpan ke tabel <code>soil_moisture_readings</code>.</p> --}}
            </form>
        </div>

        <!-- DHT22 Sensor Card -->
        <div class="card">
            <div class="card-title">
                <div>
                    <h2>🌡️ API Sensor DHT22</h2>
                    {{-- <p class="card-subtitle">Alur: <code>Web &gt; Chatbot &gt; Database</code></p>--}}
                </div>
            </div>

            <div class="spray-box">
                <h4>🌡️ Pembacaan DHT22 Terakhir</h4>
                <div class="spray-meta" id="dhtDetailBox">Loading... </div>
            </div>

            <form onsubmit="submitDht11(event)">
                <label class="field-label">📡 Kirim / Uji Data Suhu (°C) &amp; Kelembapan Udara (%) ke API</label>
                <div class="toolbar" style="margin-top:6px;">
                    <input type="number" step="0.1" id="inputDhtTemp" value="31.2" required placeholder="Suhu (°C)">
                    <input type="number" step="0.1" min="0" max="100" id="inputDhtHum" value="68.0" required placeholder="Humidity (%)">
                </div>
                <button type="submit" class="secondary" style="margin-top:10px;">🌡️ Kirim Data DHT22</button>
                {{-- <p style="font-size:.75rem;color:var(--text-muted);margin:8px 0 0;">Mengirim ke <code>POST /api/sensor/dht22</code> → langsung memperbarui Web, mengirim notifikasi ke Chatbot, dan menyimpan ke tabel <code>dht11_readings</code>.</p> --}}
            </form>
        </div>
    </section>

    <!-- Monitoring Hardware ESP32 & Background Scheduler + Ekspor Laporan -->
    <section class="hardware-banner">
        <div class="card">
            <div class="card-title">
                <div>
                    <h2>🔌 Monitoring Hardware ESP32 &amp; Background Scheduler</h2>
                    <p class="card-subtitle">Status heartbeat mikrokontroler via <code>/api/esp32/poll</code> &amp; pembacaan sensor + pengecekan jadwal latar belakang.</p>
                </div>
                <span class="esp32-pill" id="esp32StatusPill"><span class="esp32-dot"></span><span id="esp32StatusText">Memuat...</span></span>
            </div>
            <div class="spray-box" style="margin-bottom:0;">
                <div class="spray-meta" id="esp32HardwareDetail">Memuat status perangkat ESP32...</div>
                <div class="spray-meta" id="systemServicesSummary" style="margin-top:6px;">Memuat status layanan AI &amp; Bot...</div>
                <p style="font-size:.74rem;color:var(--text-muted);margin:8px 0 0;">
                    ⏱️ Background Scheduler: <code>php artisan schedule:work</code> menjalankan <code>chilivision:check-schedule</code> setiap menit (memicu jadwal pestisida otomatis &amp; mengirim peringatan jika ESP32 offline &gt; 45 detik).
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                <div>
                    <h2>📑 Unduh Laporan Data (CSV / Excel)</h2>
                    <p class="card-subtitle">Ekspor riwayat sensor, deteksi penyakit daun, dan log penyemprotan langsung dari TiDB Cloud.</p>
                </div>
            </div>
            <div class="export-grid">
                <a class="export-btn" href="api/reports/export/soil" download>📥 Laporan Soil Moisture</a>
                <a class="export-btn" href="api/reports/export/dht22" download>📥 Laporan DHT22 (Suhu)</a>
                <a class="export-btn" href="api/reports/export/leaf" download>📥 Laporan Deteksi Daun</a>
                <a class="export-btn" href="api/reports/export/spray" download>📥 Laporan Penyemprotan</a>
            </div>
        </div>
    </section>

    <!-- Visualisasi Data Tren Sensor & Distribusi Penyakit Daun -->
    <section class="analytics-grid">
        <div class="card">
            <div class="card-title">
                <div>
                    <h2>📈 Grafik Tren Kelembapan Tanah (Soil Moisture)</h2>
                    <p class="card-subtitle">20 pembacaan terakhir (%) beserta ambang batas penyiraman otomatis &lt;30%.</p>
                </div>
            </div>
            <div class="chart-frame">
                <div id="soilChartWrap" class="chart-plot-wrap" tabindex="0" aria-label="Grafik tren kelembapan tanah interaktif">
                    <svg id="soilChartSvg" class="chart-svg" viewBox="0 0 460 195" aria-label="Grafik tren kelembapan tanah"></svg>
                    <div id="soilChartTooltip" class="chart-tooltip" role="tooltip" hidden></div>
                </div>
                <div class="chart-legend" id="soilChartLegend">Load graphic data... </div>
                <div class="chart-inspector" id="soilChartInspector">
                    <span id="soilChartReadout">Arahkan kursor atau ketuk grafik untuk melihat detail per titik.</span>
                    <div class="chart-nav-group">
                        <button type="button" class="chart-nav-btn" data-chart-step="soil:-1" title="Titik sebelumnya (Panah Kiri)">◀</button>
                        <button type="button" class="chart-nav-btn" data-chart-step="soil:1" title="Titik berikutnya (Panah Kanan)">▶</button>
                        <button type="button" class="chart-nav-btn" data-chart-reset="soil" title="Reset pilihan titik">Reset</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                <div>
                    <h2>🌡️ Grafik Tren Suhu &amp; Kelembapan Udara (DHT22)</h2>
                    <p class="card-subtitle">20 pembacaan terakhir sensor suhu (°C) dan kelembapan udara (%).</p>
                </div>
            </div>
            <div class="chart-frame">
                <div id="dhtChartWrap" class="chart-plot-wrap" tabindex="0" aria-label="Grafik tren suhu dan kelembapan udara interaktif">
                    <svg id="dhtChartSvg" class="chart-svg" viewBox="0 0 460 195" aria-label="Grafik tren DHT22"></svg>
                    <div id="dhtChartTooltip" class="chart-tooltip" role="tooltip" hidden></div>
                </div>
                <div class="chart-legend" id="dhtChartLegend">Load graphic data... </div>
                <div class="chart-inspector" id="dhtChartInspector">
                    <span id="dhtChartReadout">Arahkan kursor atau ketuk grafik untuk melihat detail per titik.</span>
                    <div class="chart-nav-group">
                        <button type="button" class="chart-nav-btn" data-chart-step="dht:-1" title="Titik sebelumnya (Panah Kiri)">◀</button>
                        <button type="button" class="chart-nav-btn" data-chart-step="dht:1" title="Titik berikutnya (Panah Kanan)">▶</button>
                        <button type="button" class="chart-nav-btn" data-chart-reset="dht" title="Reset pilihan titik">Reset</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="card" style="margin-bottom:22px;">
        <div class="card-title">
            <div>
                <h2>📊 Ringkasan Statistik Deteksi Daun &amp; Penyemprotan</h2>
                <p class="card-subtitle">Distribusi kelas deteksi daun yang tersimpan di TiDB Cloud dan total aktivitas penyemprotan.</p>
            </div>
            <span class="badge" id="sprayTotalsBadge">💧 0 Air · 🧪 0 Pestisida</span>
        </div>
        <div id="leafStatsList" class="spray-meta">Load statistics...</div>
    </section>

    <!-- Endpoint API Documentation Table -->
    {{--  
    <section class="card">
        <div class="card-title">
            <div>
                <h2>🔗 Daftar Lengkap Endpoint REST API Laravel + TiDB Cloud</h2>
                <p class="card-subtitle">Seluruh endpoint aktif dan terhubung ke database TiDB Cloud <code>{{ config('database.connections.mysql.database') }}</code></p>
            </div>
            <a class="badge" href="api" target="_blank">📚 Buka Halaman Dokumentasi Lengkap (/api) ↗</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="api-table">
                <thead>
                <tr>
                    <th>Kategori Endpoint API</th>
                    <th>Method &amp; URL (Beserta Alias)</th>
                    <th>Handler &amp; Alur Data</th>
                    <th>Aksi / JSON</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><strong>0. Info, Health &amp; Ringkasan Dashboard</strong></td>
                    <td>
                        <code>GET /api</code> · <code>GET /api/health</code><br>
                        <code>GET /api/models</code> · <code>GET /api/cameras</code><br>
                        <code>GET /api/dashboard/state</code>
                    </td>
                    <td>Status server Laravel, daftar model ONNX, kamera, dan state gabungan seluruh sensor/histori.</td>
                    <td><a href="api" target="_blank">Buka /api ↗</a></td>
                </tr>
                <tr>
                    <td><strong>1. API Gambar Daun &amp; Deteksi Penyakit</strong></td>
                    <td>
                        <code>GET /api/leaf-image</code> (alias: <code>/api/gambar-daun</code>)<br>
                        <code>POST /api/leaf-image</code> (alias: <code>/api/gambar-daun</code>, <code>/api/predict</code>, <code>/predict</code>)
                    </td>
                    <td>Deteksi terakhir daun; jika daun tidak berubah (kondisi/hash sama), gambar tidak dikirim ulang ke database.</td>
                    <td><a href="api/leaf-image" target="_blank">Buka JSON ↗</a></td>
                </tr>
                <tr>
                    <td><strong>2. API Sensor Soil Moisture</strong></td>
                    <td>
                        <code>GET /api/sensor/soil-moisture</code> (alias: <code>/api/soil-moisture</code>)<br>
                        <code>POST /api/sensor/soil-moisture</code> (alias: <code>/api/soil-moisture</code>)
                    </td>
                    <td>Mengirim data kelembapan tanah terakhir dengan alur <strong>Web &gt; Chatbot &gt; Database</strong> (otomatis semprot air jika &lt;30%).</td>
                    <td><a href="api/sensor/soil-moisture" target="_blank">Buka JSON ↗</a></td>
                </tr>
                <tr>
                    <td><strong>3. API Sensor DHT22 (Suhu &amp; Udara)</strong></td>
                    <td>
                        <code>GET /api/sensor/dht22</code> (alias: <code>/api/dht22</code>, <code>/api/sensor/dht11</code>)<br>
                        <code>POST /api/sensor/dht22</code> (alias: <code>/api/dht22</code>, <code>/api/sensor/dht11</code>)
                    </td>
                    <td>Mengirim data suhu &amp; kelembapan udara terakhir dengan alur <strong>Web &gt; Chatbot &gt; Database</strong>.</td>
                    <td><a href="api/sensor/dht22" target="_blank">Buka JSON ↗</a></td>
                </tr>
                <tr>
                    <td><strong>4. API Histori Penyemprotan Pestisida</strong></td>
                    <td>
                        <code>GET /api/spray/pesticide/history</code> (alias: <code>/api/histori-pestisida</code>)<br>
                        <code>POST /api/spray/pesticide/history</code> (alias: <code>/api/histori-pestisida</code>)
                    </td>
                    <td>Menyimpan &amp; menampilkan waktu terakhir pestisida disemprot beserta jadwal rutin dari tabel <code>spray_histories</code>.</td>
                    <td><a href="api/spray/pesticide/history" target="_blank">Buka JSON ↗</a></td>
                </tr>
                <tr>
                    <td><strong>5. API Histori Penyemprotan Air</strong></td>
                    <td>
                        <code>GET /api/spray/water/history</code> (alias: <code>/api/histori-air</code>)<br>
                        <code>POST /api/spray/water/history</code> (alias: <code>/api/histori-air</code>)
                    </td>
                    <td>Menyimpan &amp; menampilkan waktu terakhir air disemprot dari tabel <code>spray_histories</code>.</td>
                    <td><a href="api/spray/water/history" target="_blank">Buka JSON ↗</a></td>
                </tr>
                <tr>
                    <td><strong>6. API Penyemprotan Manual (Air &amp; Pestisida)</strong></td>
                    <td>
                        <code>POST /api/spray/manual</code> (alias: <code>/api/penyemprotan-manual</code>)
                    </td>
                    <td>Implementasi tombol di web &amp; command manual untuk menyalakan pompa air/pestisida dan memasukkannya ke antrean ESP32.</td>
                    <td><a href="api#group-6_penyemprotan_manual" target="_blank">Uji di /api ↗</a></td>
                </tr>
                <tr>
                    <td><strong>7. API Chatbot, ESP32 Polling &amp; Telegram Webhook</strong></td>
                    <td>
                        <code>GET /api/chatbot/messages</code> · <code>POST /api/chatbot/message</code><br>
                        <code>GET /api/esp32/poll</code> (alias: <code>/api/spray/pending</code>)<br>
                        <code>POST /api/telegram/webhook</code>
                    </td>
                    <td>Sinkronisasi pesan chatbot, polling perintah nyala pompa oleh mikrokontroler ESP32, dan webhook Bot Telegram.</td>
                    <td><a href="api/esp32/poll?preview=1" target="_blank">Cek Poll ↗</a></td>
                </tr>
                </tbody>
            </table>
        </div>
    </section>
    <p class="footer">🌶️ ChiliVision · Laravel + TiDB Cloud Computer Vision &amp; Smart IoT Agriculture System</p>
    --}}
    
    <p class="footer">🌶️ ChiliVision 2026 | All Right Reserved</p>
</main>

<script>
    const BASE_URL = window.location.pathname.startsWith('/chilivision') ? '/chilivision' : '';
    const API_BASE = BASE_URL + '/api';

    const video = document.getElementById("video"),
          uploadedImage = document.getElementById("uploadedImage"),
          overlay = document.getElementById("overlay"),
          overlayContext = overlay.getContext("2d"),
          placeholder = document.getElementById("placeholder"),
          cameraSelect = document.getElementById("cameraSelect"),
          camera = document.getElementById("camera"),
          predict = document.getElementById("predict"),
          upload = document.getElementById("upload"),
          uploadPredict = document.getElementById("uploadPredict"),
          showCamera = document.getElementById("showCamera"),
          model = document.getElementById("model"),
          thresholdSlider = document.getElementById("thresholdSlider"),
          thresholdValueLabel = document.getElementById("thresholdValueLabel"),
          thresholdResetBtn = document.getElementById("thresholdResetBtn"),
          thresholdModeHint = document.getElementById("thresholdModeHint"),
          status = document.getElementById("status"),
          result = document.getElementById("result"),
          dbStatusBanner = document.getElementById("dbStatusBanner");

    let stream = null,
        detectionTimer = null,
        requestInFlight = false,
        uploadObjectUrl = null,
        userCustomThreshold = false;

    function isLiveModel() {
        return model.value === "yolov8n-chili" || model.value === "yolov8n-chili-finetune";
    }
    function getRecommendedThreshold() {
        return isLiveModel() ? 0.25 : 0.50;
    }
    function syncSliderVisual() {
        if (!thresholdSlider) return;
        const val = parseFloat(thresholdSlider.value || getRecommendedThreshold());
        const pct = Math.round(val * 100) + "%";
        thresholdSlider.style.setProperty("--attr-min", thresholdSlider.min || 0.10);
        thresholdSlider.style.setProperty("--attr-max", thresholdSlider.max || 0.95);
        thresholdSlider.style.setProperty("--control-value", val);
        thresholdSlider.setAttribute("aria-valuetext", pct);
        if (thresholdValueLabel) {
            thresholdValueLabel.textContent = pct;
        }
        if (thresholdModeHint) {
            thresholdModeHint.textContent = isLiveModel()
                ? `Aktif: ${pct} (Rekomendasi YOLOv8n: 25%)`
                : `Aktif: ${pct} (Rekomendasi CNN: 50%)`;
        }
    }
    function getThreshold() {
        if (thresholdSlider && thresholdSlider.value) {
            return parseFloat(thresholdSlider.value).toFixed(2);
        }
        return getRecommendedThreshold().toFixed(2);
    }
    function updateMode(resetToRecommended = false) {
        if (isLiveModel()) {
            predict.textContent = "🔍 Mulai deteksi langsung";
        } else {
            predict.textContent = "📸 Ambil foto & klasifikasi";
        }
        if (thresholdSlider && (resetToRecommended || !userCustomThreshold)) {
            thresholdSlider.value = getRecommendedThreshold().toFixed(2);
        }
        syncSliderVisual();
        if (detectionTimer) stopDetection();
        clearBoxes();
    }

    if (thresholdSlider) {
        thresholdSlider.addEventListener("input", () => {
            userCustomThreshold = true;
            syncSliderVisual();
        });
    }
    if (thresholdResetBtn) {
        thresholdResetBtn.addEventListener("click", () => {
            userCustomThreshold = false;
            if (thresholdSlider) {
                thresholdSlider.value = getRecommendedThreshold().toFixed(2);
            }
            syncSliderVisual();
        });
    }

    // Set mode awal dari daftar model yang sudah dirender langsung oleh Laravel Blade
    updateMode(true);

    // Sinkronisasi daftar model dari API (aman untuk Port Forwarding / DevTunnels)
    async function syncModels() {
        try {
            const r = await fetch(API_BASE + "/models", {
                headers: { "Accept": "application/json" },
                credentials: "same-origin"
            });
            if (!r.ok) return;
            const items = await r.json();
            if (!Array.isArray(items) || !items.length) return;
            const currentVal = model.value;
            model.innerHTML = "";
            items.forEach(x => {
                const o = document.createElement("option");
                o.value = x.id;
                o.textContent = x.name + (x.available ? "" : " — belum tersedia");
                o.disabled = !x.available;
                model.appendChild(o);
            });
            const keepCurrent = items.find(x => x.id === currentVal && x.available);
            const active = keepCurrent || items.find(x => x.available);
            if (active) model.value = active.id;
            updateMode();
            status.textContent = active ? "✅ Model AI ONNX siap digunakan." : "⚠️ Model belum ditemukan.";
        } catch (err) {
            // Jika tunnel sedang sibuk, tetap gunakan daftar model bawaan yang sudah ter-render di HTML
            console.warn("Menggunakan daftar model SSR:", err);
        }
    }
    syncModels();

    model.addEventListener("change", () => {
        userCustomThreshold = false;
        updateMode(true);
    });

    async function loadCameras() {
        try {
            if (!navigator.mediaDevices || !navigator.mediaDevices.enumerateDevices) {
                cameraSelect.innerHTML = "<option value=''>Browser memblokir kamera (gunakan localhost atau HTTPS)</option>";
                return;
            }
            const prevValue = cameraSelect.value;
            const devices = await navigator.mediaDevices.enumerateDevices();
            const cameras = devices.filter(x => x.kind === "videoinput");
            cameraSelect.innerHTML = "";
            cameras.forEach((x, index) => {
                const o = document.createElement("option");
                o.value = x.deviceId;
                o.textContent = x.label || `Kamera ${index + 1}`;
                cameraSelect.appendChild(o);
            });
            if (prevValue && cameras.some(c => c.deviceId === prevValue)) {
                cameraSelect.value = prevValue;
            }
            if (!cameras.length) cameraSelect.innerHTML = "<option value=''>Kamera tidak terdeteksi</option>";
        } catch (e) {
            cameraSelect.innerHTML = "<option value=''>Izinkan akses kamera di browser</option>";
        }
    }
    loadCameras();
    if (navigator.mediaDevices && navigator.mediaDevices.addEventListener) {
        navigator.mediaDevices.addEventListener("devicechange", loadCameras);
    }

    async function startCamera() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            throw new Error("Akses kamera membutuhkan localhost, 127.0.0.1, atau HTTPS.");
        }
        resetPreview();
        const deviceId = cameraSelect.value;
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: deviceId ? { deviceId: { exact: deviceId } } : true
            });
        } catch (err) {
            if (deviceId && (err.name === "OverconstrainedError" || err.name === "NotFoundError")) {
                stream = await navigator.mediaDevices.getUserMedia({ video: true });
            } else {
                throw err;
            }
        }
        video.srcObject = stream;
        await video.play().catch(() => {});
        video.hidden = false;
        uploadedImage.hidden = true;
        overlay.hidden = false;
        placeholder.hidden = true;
        showCamera.hidden = true;
        predict.disabled = false;
        camera.textContent = "⏹️ Matikan kamera";
        camera.onclick = stop;
    }

    function formatCameraError(e) {
        if (!e) return "Kamera tidak dapat diakses.";
        if (e.name === "NotAllowedError" || e.name === "PermissionDeniedError") {
            return "Izin kamera ditolak browser. Klik ikon gembok/kamera di address bar lalu pilih Allow.";
        }
        if (e.name === "NotReadableError" || e.name === "TrackStartError") {
            return "Webcam sedang dipakai aplikasi lain (Zoom/Meet/Camera/OBS) atau driver bermasalah.";
        }
        if (e.name === "NotFoundError" || e.name === "DevicesNotFoundError") {
            return "Webcam tidak ditemukan oleh browser. Cek kabel USB atau Device Manager.";
        }
        return e.message || "Kamera tidak dapat diakses.";
    }

    camera.onclick = async () => {
        try {
            await startCamera();
            await loadCameras();
        } catch (e) {
            status.textContent = formatCameraError(e);
        }
    };

    function stopCameraForUpload() {
        stopDetection();
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
        video.pause();
        video.srcObject = null;
        video.hidden = true;
        predict.disabled = true;
        camera.textContent = "📷 Aktifkan kamera";
        camera.onclick = async () => {
            try { await startCamera(); } catch (e) { status.textContent = "Kamera tidak dapat diakses."; }
        };
    }

    function resetPreview() {
        stopCameraForUpload();
        if (uploadObjectUrl) {
            URL.revokeObjectURL(uploadObjectUrl);
            uploadObjectUrl = null;
        }
        uploadedImage.removeAttribute("src");
        uploadedImage.hidden = true;
        video.hidden = true;
        overlay.hidden = true;
        placeholder.hidden = false;
        showCamera.hidden = true;
        clearBoxes();
        upload.value = "";
    }

    function stop() { resetPreview(); }
    function clearBoxes() { overlayContext.clearRect(0, 0, overlay.width, overlay.height); }

    function formatDiseaseName(name) {
        const raw = String(name || '').trim();
        if (!raw) return '';
        if (raw.includes('_')) {
            return raw.replace(/_/g, ' ').replace(/\s+/g, ' ').trim()
                .replace(/\b\w/g, c => c.toUpperCase());
        }
        return raw;
    }

    function drawBoxes(detections, width, height) {
        const overlayRect = overlay.getBoundingClientRect(),
              target = uploadedImage.hidden ? video : uploadedImage,
              targetRect = target.getBoundingClientRect();
        overlay.width = Math.round(overlayRect.width);
        overlay.height = Math.round(overlayRect.height);
        clearBoxes();
        if (!detections || !detections.length) return;

        const boxAspect = targetRect.width / targetRect.height,
              imageAspect = width / height;
        let contentWidth = targetRect.width,
            contentHeight = targetRect.height,
            contentX = targetRect.left - overlayRect.left,
            contentY = targetRect.top - overlayRect.top;
        if (imageAspect > boxAspect) {
            contentHeight = contentWidth / imageAspect;
            contentY += (targetRect.height - contentHeight) / 2;
        } else {
            contentWidth = contentHeight * imageAspect;
            contentX += (targetRect.width - contentWidth) / 2;
        }
        const targetRight = contentX + contentWidth,
              targetBottom = contentY + contentHeight,
              scaleX = contentWidth / width,
              scaleY = contentHeight / height;

        overlayContext.lineWidth = 3;
        overlayContext.font = "700 13px 'Plus Jakarta Sans', Inter, sans-serif";
        detections.forEach((x, index) => {
            if (!x.bbox_xyxy) return;
            const [x1, y1, x2, y2] = x.bbox_xyxy;
            const left = Math.max(contentX, Math.min(targetRight, contentX + x1 * scaleX)),
                  top = Math.max(contentY, Math.min(targetBottom, contentY + y1 * scaleY)),
                  right = Math.max(left, Math.min(targetRight, contentX + x2 * scaleX)),
                  bottom = Math.max(top, Math.min(targetBottom, contentY + y2 * scaleY));
            const text = `${index + 1}. ${formatDiseaseName(x.class_name)} ${(x.confidence * 100).toFixed(1)}%`;
            overlayContext.strokeStyle = "#49c778";
            overlayContext.strokeRect(left, top, right - left, bottom - top);
            const textWidth = overlayContext.measureText(text).width + 18,
                  labelHeight = 25,
                  labelX = Math.min(Math.max(contentX, left), Math.max(contentX, targetRight - textWidth)),
                  aboveY = top - labelHeight,
                  labelY = aboveY >= contentY ? aboveY : Math.min(bottom, targetBottom - labelHeight);
            overlayContext.fillStyle = "#49c778";
            overlayContext.fillRect(labelX, labelY, textWidth, labelHeight);
            overlayContext.fillStyle = "#092315";
            overlayContext.fillText(text, labelX + 9, labelY + 17);
        });
    }

    function updateLeafDbBanner(payload) {
        if (payload.saved_to_database) {
            dbStatusBanner.className = "db-banner saved";
            dbStatusBanner.textContent = "✅ DAUN BERUBAH: " + payload.database_message;
        } else {
            dbStatusBanner.className = "db-banner skipped";
            dbStatusBanner.textContent = "⏭️ DAUN TIDAK BERUBAH: " + (payload.database_message || "Gambar tidak dikirim ulang ke database TiDB Cloud.");
        }
        refreshDashboardState();
    }

    async function detectFrame() {
        if (requestInFlight || !stream) return;
        requestInFlight = true;
        try {
            if (video.readyState < 2 || !video.videoWidth) {
                status.textContent = "Menunggu kamera siap...";
                return;
            }
            const maxW = 640;
            const scale = video.videoWidth > maxW ? (maxW / video.videoWidth) : 1;
            const canvas = document.createElement("canvas");
            canvas.width = Math.round(video.videoWidth * scale);
            canvas.height = Math.round(video.videoHeight * scale);
            canvas.getContext("2d").drawImage(video, 0, 0, canvas.width, canvas.height);
            const blob = await new Promise(r => canvas.toBlob(r, "image/jpeg", .80));
            if (!blob) throw new Error("Gambar kamera tidak dapat dibuat.");
            const data = new FormData();
            data.append("file", blob, "webcam.jpg");
            const response = await fetch(API_BASE + "/leaf-image?model_id=" + encodeURIComponent(model.value) + "&threshold=" + getThreshold(), {
                method: "POST",
                body: data
            });
            const payload = await response.json();
            if (!response.ok) throw new Error(payload.detail || "Deteksi gagal.");
            drawBoxes(payload.detections, payload.image_width, payload.image_height);
            updateLeafDbBanner(payload);

            if (!payload.detections || !payload.detections.length) {
                result.textContent = "Tidak ada deteksi di atas threshold.";
                status.textContent = "Mencari objek daun...";
            } else {
                const primary = payload.primary_detection;
                result.innerHTML = `<div class="detection"><span>Hasil utama: <strong>${escapeHtml(formatDiseaseName(primary.class_name))}</strong></span><span class="confidence">${(primary.confidence * 100).toFixed(1)}%</span></div>`
                    + payload.detections.slice(1).map(x => `<div class="detection"><span>${escapeHtml(formatDiseaseName(x.class_name))}</span><span class="confidence">${(x.confidence * 100).toFixed(1)}%</span></div>`).join("");
                status.textContent = `${payload.detections.length} objek daun terdeteksi.`;
            }
        } catch (e) {
            status.textContent = e.message;
        } finally {
            requestInFlight = false;
        }
    }

    async function capturePhotoAndDetect() {
        if (requestInFlight || !stream) return;
        requestInFlight = true;
        try {
            if (video.readyState < 2 || !video.videoWidth) return;
            const canvas = document.createElement("canvas");
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext("2d").drawImage(video, 0, 0);
            const blob = await new Promise(r => canvas.toBlob(r, "image/jpeg", .92));
            if (uploadObjectUrl) URL.revokeObjectURL(uploadObjectUrl);
            uploadedImage.src = uploadObjectUrl = URL.createObjectURL(blob);
            uploadedImage.hidden = false;
            video.hidden = true;
            overlay.hidden = false;
            placeholder.hidden = true;
            showCamera.hidden = false;
            stream.getTracks().forEach(t => t.stop());
            stream = null;
            video.pause();
            video.srcObject = null;
            predict.disabled = true;
            camera.textContent = "🔄 Reset tampilan";
            camera.onclick = resetPreview;

            status.textContent = "Menganalisis kondisi daun...";
            const data = new FormData();
            data.append("file", blob, "capture.jpg");
            const response = await fetch(API_BASE + "/leaf-image?model_id=" + encodeURIComponent(model.value) + "&threshold=" + getThreshold(), {
                method: "POST",
                body: data
            });
            const payload = await response.json();
            if (!response.ok) throw new Error(payload.detail || "Deteksi gagal.");
            updateLeafDbBanner(payload);

            if (payload.classification) {
                const c = payload.classification;
                result.innerHTML = `<div class="detection"><span>Klasifikasi: <strong>${escapeHtml(formatDiseaseName(c.class_name))}</strong></span><span class="confidence">${(c.confidence * 100).toFixed(1)}%</span></div>`;
                status.textContent = "Klasifikasi daun selesai.";
            } else {
                if (!uploadedImage.complete || !uploadedImage.naturalWidth) {
                    await new Promise(r => { uploadedImage.onload = r; uploadedImage.onerror = r; });
                }
                drawBoxes(payload.detections, payload.image_width, payload.image_height);
                if (!payload.detections || !payload.detections.length) {
                    const pct = Math.round(parseFloat(getThreshold()) * 100) + "%";
                    result.textContent = `Tidak ada objek/klasifikasi daun di atas threshold (${pct}).`;
                    status.textContent = "Tidak ada objek terdeteksi di atas threshold.";
                }
            }
        } catch (e) {
            status.textContent = e.message;
        } finally {
            requestInFlight = false;
        }
    }

    function startDetection() {
        if (detectionTimer) return;
        predict.textContent = "⏸️ Hentikan deteksi langsung";
        detectFrame();
        detectionTimer = setInterval(detectFrame, 500);
    }
    function stopDetection() {
        if (detectionTimer) {
            clearInterval(detectionTimer);
            detectionTimer = null;
        }
        predict.textContent = isLiveModel() ? "🔍 Mulai deteksi langsung" : "📸 Ambil foto & klasifikasi";
        clearBoxes();
    }

    predict.onclick = () => isLiveModel() ? (detectionTimer ? stopDetection() : startDetection()) : capturePhotoAndDetect();

    upload.addEventListener("change", () => {
        const file = upload.files[0];
        if (!file) return;
        stopCameraForUpload();
        if (uploadObjectUrl) URL.revokeObjectURL(uploadObjectUrl);
        uploadedImage.src = uploadObjectUrl = URL.createObjectURL(file);
        uploadedImage.hidden = false;
        placeholder.hidden = true;
        overlay.hidden = false;
        showCamera.hidden = false;
        clearBoxes();
        status.textContent = "Gambar dipilih. Klik 'Upload & Analisis Daun' untuk mendeteksi.";
    });

    uploadPredict.onclick = async () => {
        const file = upload.files[0];
        if (!file) {
            status.textContent = "Pilih file gambar daun terlebih dahulu.";
            return;
        }
        stopCameraForUpload();
        if (uploadObjectUrl) URL.revokeObjectURL(uploadObjectUrl);
        uploadedImage.src = uploadObjectUrl = URL.createObjectURL(file);
        uploadedImage.hidden = false;
        placeholder.hidden = true;
        overlay.hidden = false;
        showCamera.hidden = false;
        status.textContent = "Mengirim gambar ke API Gambar Daun Laravel...";

        let uploadBlob = file;
        let uploadName = file.name || "leaf.jpg";
        if (file.size > 1500000) {
            try {
                if (!uploadedImage.complete || !uploadedImage.naturalWidth) {
                    await new Promise(r => { uploadedImage.onload = r; uploadedImage.onerror = r; });
                }
                const natW = uploadedImage.naturalWidth || 1280;
                const natH = uploadedImage.naturalHeight || 960;
                const maxSide = 1280;
                const ratio = Math.min(1, maxSide / Math.max(natW, natH));
                const c = document.createElement("canvas");
                c.width = Math.max(1, Math.round(natW * ratio));
                c.height = Math.max(1, Math.round(natH * ratio));
                c.getContext("2d").drawImage(uploadedImage, 0, 0, c.width, c.height);
                const compressed = await new Promise(r => c.toBlob(r, "image/jpeg", 0.90));
                if (compressed && compressed.size > 0) {
                    uploadBlob = compressed;
                    uploadName = uploadName.replace(/\.[^.]+$/, "") + ".jpg";
                }
            } catch (_) {}
        }

        const data = new FormData();
        data.append("file", uploadBlob, uploadName);
        try {
            const response = await fetch(API_BASE + "/leaf-image?model_id=" + encodeURIComponent(model.value) + "&threshold=" + getThreshold(), {
                method: "POST",
                body: data
            });
            const payload = await response.json();
            if (!response.ok) throw new Error(payload.detail || "Deteksi gagal.");
            if (!uploadedImage.complete || !uploadedImage.naturalWidth) {
                await new Promise(r => { uploadedImage.onload = r; uploadedImage.onerror = r; });
            }
            drawBoxes(payload.detections || [], payload.image_width, payload.image_height);
            updateLeafDbBanner(payload);

            if (payload.classification) {
                const c = payload.classification;
                result.innerHTML = `<div class="detection"><span>Hasil klasifikasi: <strong>${escapeHtml(formatDiseaseName(c.class_name))}</strong></span><span class="confidence">${(c.confidence * 100).toFixed(1)}%</span></div>`;
                status.textContent = "Foto berhasil diklasifikasikan.";
            } else if (!payload.detections || !payload.detections.length) {
                result.textContent = "Upload: tidak ada deteksi daun di atas threshold.";
                status.textContent = "Tidak ada objek terdeteksi.";
            } else {
                const primary = payload.primary_detection;
                result.innerHTML = `<div class="detection"><span>Hasil utama: <strong>${escapeHtml(formatDiseaseName(primary.class_name))}</strong></span><span class="confidence">${(primary.confidence * 100).toFixed(1)}%</span></div>`
                    + payload.detections.slice(1).map(x => `<div class="detection"><span>${escapeHtml(formatDiseaseName(x.class_name))}</span><span class="confidence">${(x.confidence * 100).toFixed(1)}%</span></div>`).join("");
                status.textContent = `${payload.detections.length} objek daun terdeteksi.`;
            }
        } catch (e) {
            status.textContent = e.message;
        }
    };

    showCamera.onclick = async () => {
        try { await startCamera(); } catch (e) { status.textContent = "Kamera tidak dapat diakses."; }
    };

    // =========================================================================
    // IOT, MANUAL SPRAY & CHATBOT LOGIC
    // =========================================================================
    let lastModelSyncVersion = null;

    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;");
    }

    function formatSimpleMarkdown(text) {
        return escapeHtml(text)
            .replace(/\*\*(.*?)\*\*/g, "<strong>$1</strong>")
            .replace(/`(.*?)`/g, "<code>$1</code>");
    }

    function applyModelSelectionOnWebsite(modelId) {
        if (!modelId || !model) return;
        const opt = Array.from(model.options).find(o => o.value === modelId && !o.disabled);
        if (opt && model.value !== modelId) {
            model.value = modelId;
            userCustomThreshold = false;
            updateMode(true);
            status.textContent = `✅ Model aktif diganti ke ${opt.textContent} via Chatbot.`;
        }
    }

    async function selectModelFromChat(modelId) {
        applyModelSelectionOnWebsite(modelId);
        await sendChatMessage("model " + modelId);
    }

    async function refreshDashboardState() {
        try {
            const res = await fetch(API_BASE + "/dashboard/state");
            const data = await res.json();
            if (data.status !== "success") return;

            // 1. Update Leaf KPI & Box
            const leaf = data.leaf_detection.latest;
            document.getElementById("kpiLeafCount").textContent = `${data.leaf_detection.total_saved} di DB`;
            if (leaf) {
                const confPct = (leaf.confidence * 100).toFixed(1);
                const leafDisplayName = formatDiseaseName(leaf.class_name);
                document.getElementById("kpiLeafName").textContent = `${leafDisplayName} (${confPct}%)`;
                document.getElementById("kpiLeafMeta").textContent = `Model: ${leaf.model_id}`;
                const thumb = document.getElementById("latestLeafThumb");
                if (leaf.image_url) {
                    thumb.src = leaf.image_url;
                    thumb.hidden = false;
                }
                document.getElementById("latestLeafInfo").innerHTML =
                    `<strong>${escapeHtml(leafDisplayName)}</strong> (${confPct}%)<br>` +
                    `Model: <code>${escapeHtml(leaf.model_id)}</code><br>` +
                    `<span style="color:var(--text-muted);">${escapeHtml(leaf.recommendation || '')}</span>`;
            }

            // 2. Update Soil Moisture
            const soil = data.soil_moisture;
            if (soil) {
                document.getElementById("kpiSoilVal").textContent = `${soil.moisture_percent}%`;
                document.getElementById("kpiSoilStatus").textContent = soil.status;
                document.getElementById("kpiSoilMeta").textContent = soil.recommendation;
                document.getElementById("soilDetailBox").innerHTML =
                    `Kelembapan: <strong>${soil.moisture_percent}%</strong> (ADC: ${soil.adc_value ?? '-'})<br>` +
                    `Status: <strong>${soil.status}</strong> · Sumber: <code>${soil.source}</code><br>` +
                    `Pipeline: <strong>Web ✓ → Chatbot ✓ → Database ✓</strong>`;
            }

            // 3. Update DHT11
            const dht = data.dht11;
            if (dht) {
                document.getElementById("kpiDhtVal").textContent = `${dht.temperature}°C / ${dht.humidity}%`;
                document.getElementById("kpiDhtStatus").textContent = dht.status;
                document.getElementById("kpiDhtMeta").textContent = dht.recommendation;
                document.getElementById("dhtDetailBox").innerHTML =
                    `Suhu: <strong>${dht.temperature}°C</strong> · Kelembapan Udara: <strong>${dht.humidity}%</strong><br>` +
                    `Heat Index: <strong>${dht.heat_index}°C</strong> · Status: <strong>${dht.status}</strong><br>` +
                    `Pipeline: <strong>Web ✓ → Chatbot ✓ → Database ✓</strong>`;
            }

            // 4. Update Spray History (Water & Pesticide)
            const lastWater = data.spray_history.last_water_spray;
            const lastPest = data.spray_history.last_pesticide_spray;

            if (lastWater) {
                document.getElementById("kpiLastWater").textContent = `${lastWater.sprayed_at_formatted} (${lastWater.time_ago})`;
                document.getElementById("waterHistoryBox").innerHTML =
                    `Waktu Terakhir: <strong>${lastWater.sprayed_at_formatted}</strong> (${lastWater.time_ago})<br>` +
                    `Dipicu oleh: <code>${lastWater.triggered_by}</code> (${lastWater.trigger_mode}) · Durasi: <strong>${lastWater.duration_seconds}s</strong>`;
            }

            const waterThreshold = Number(data.auto_water_threshold) || 30;
            currentAutoWaterThreshold = waterThreshold;

            const sched = data.spray_history.pesticide_schedule_2_days;
            if (sched) {
                const label = sched.interval_label || "5 Hari Sekali";
                const hours = sched.interval_hours || 120;
                const headingEl = document.getElementById("pesticideScheduleHeading");
                const policyEl = document.getElementById("pesticidePolicyNote");
                if (headingEl) {
                    headingEl.textContent = `🧪 Histori & Jadwal Pestisida (Tiap ${label})`;
                }
                if (policyEl) {
                    policyEl.innerHTML = `ℹ️ Kebijakan Pestisida &amp; Air: Saat penyakit daun terdeteksi, bot mengirim <strong>Notifikasi Konfirmasi di Telegram</strong>. Penyemprotan otomatis pestisida berjalan <strong>Tiap ${escapeHtml(label)} (${hours} Jam)</strong>, sedangkan <strong>Air otomatis menyemprot saat Tanah Kering (&lt;${waterThreshold}%)</strong>.`;
                }
            }

            if (lastPest) {
                const label = sched?.interval_label || "5 Hari Sekali";
                const nextStr = sched ? `<br>🗓️ Jadwal Berikutnya (${escapeHtml(label)}): <strong>${sched.next_spray_formatted}</strong> (${sched.time_until_next})` : '';
                document.getElementById("kpiLastPesticide").textContent = `${lastPest.sprayed_at_formatted} (${lastPest.time_ago})`;
                document.getElementById("pesticideHistoryBox").innerHTML =
                    `Waktu Terakhir: <strong>${lastPest.sprayed_at_formatted}</strong> (${lastPest.time_ago})<br>` +
                    `Dipicu oleh: <code>${lastPest.triggered_by}</code> (${lastPest.trigger_mode}) · Durasi: <strong>${lastPest.duration_seconds}s</strong>` +
                    nextStr;
            } else if (sched) {
                const label = sched.interval_label || "5 Hari Sekali";
                document.getElementById("pesticideHistoryBox").innerHTML =
                    `Belum pernah disemprot.<br>🗓️ Jadwal Berikutnya (${escapeHtml(label)}): <strong>${sched.next_spray_formatted}</strong> (${sched.time_until_next})`;
            }

            // 5. Render Chatbot Messages (identik dengan kondisi & tombol inline di Telegram Bot)
            if (typeof data.selected_model_version === "number") {
                if (lastModelSyncVersion === null) {
                    lastModelSyncVersion = data.selected_model_version;
                } else if (data.selected_model_version !== lastModelSyncVersion) {
                    lastModelSyncVersion = data.selected_model_version;
                    applyModelSelectionOnWebsite(data.selected_model_id);
                }
            }

            const chatContainer = document.getElementById("chatMessages");
            if (data.chatbot_messages && data.chatbot_messages.length) {
                const html = data.chatbot_messages.map(m => {
                    const cls = m.sender === "user" ? "user" : "bot";
                    const time = m.created_at ? new Date(m.created_at).toLocaleTimeString("id-ID", { hour: '2-digit', minute: '2-digit', second: '2-digit' }) : '';
                    let inlineButtons = '';
                    const meta = m.metadata_json || {};
                    const photoHtml = meta.image_url
                        ? `<img src="${escapeHtml(meta.image_url)}" alt="Foto daun" class="chat-photo-preview" onclick="window.open('${escapeHtml(meta.image_url)}', '_blank')">`
                        : '';
                    if (m.intent === "ask_pesticide_confirmation" && !meta.confirmation_handled) {
                        inlineButtons = `
                            <div class="chat-inline-actions">
                                <button type="button" class="chat-inline-btn confirm-yes" onclick="sendQuickCommand('ya')">✅ Ya, Semprot Pestisida (2s)</button>
                                <button type="button" class="chat-inline-btn confirm-no" onclick="sendQuickCommand('tidak')">❌ Tidak, Jangan Semprot</button>
                            </div>
                        `;
                    } else if (m.intent === "select_model_menu" && Array.isArray(meta.models)) {
                        const btns = meta.models.filter(opt => opt.available).map(opt => {
                            const isActive = opt.id === model.value;
                            return `<button type="button" class="chat-inline-btn model-option ${isActive ? 'active' : ''}" onclick="selectModelFromChat('${escapeHtml(opt.id)}')">${isActive ? '✅ ' : '🧠 '}${escapeHtml(opt.name)}</button>`;
                        }).join("");
                        if (btns) {
                            inlineButtons = `<div class="chat-inline-actions">${btns}</div>`;
                        }
                    }
                    return `<div class="chat-bubble ${cls}">${formatSimpleMarkdown(m.message)}${photoHtml}${inlineButtons}<span class="chat-time">${time}</span></div>`;
                }).join("");
                const shouldScroll = (chatContainer.scrollHeight - chatContainer.scrollTop - chatContainer.clientHeight) < 120;
                chatContainer.innerHTML = html;
                if (shouldScroll) chatContainer.scrollTop = chatContainer.scrollHeight;
            }

            // 6. Render Monitoring Hardware ESP32, Status Layanan & Visualisasi Data
            renderEsp32Status(data.esp32_status);
            renderSystemServicesStatus(data.system_services);
            renderDashboardAnalytics(data.analytics);
        } catch (err) {
            console.error("Failed refreshing dashboard state:", err);
        }
    }

    function renderSystemServicesStatus(svc) {
        const el = document.getElementById("systemServicesSummary");
        if (!el || !svc) return;
        const infLabel = svc.inference_engine?.fastapi_online
            ? "FastAPI Warm (Port 8001)"
            : "Python CLI Fallback";
        const geminiLabel = svc.gemini_ai?.enabled
            ? `Aktif (${escapeHtml(svc.gemini_ai.model || "gemini")})`
            : "Nonaktif (Mode Lokal)";
        const tgLabel = svc.telegram_bot?.configured
            ? (svc.telegram_bot.unreachable ? "Terkonfigurasi (Sementara Timeout)" : "Terkonfigurasi")
            : "Belum Diatur";
        el.innerHTML =
            `Layanan Sistem: ⚡ Inference <strong>${infLabel}</strong> · 🧠 Gemini <strong>${geminiLabel}</strong> · 🤖 Telegram <strong>${tgLabel}</strong>`;
    }

    function renderEsp32Status(esp) {
        if (!esp) return;
        const pillClass = esp.state === "online" ? "online" : (esp.state === "warning" ? "warning" : (esp.state === "offline" ? "offline" : ""));
        const navBadge = document.getElementById("navEsp32Badge");
        const cardPill = document.getElementById("esp32StatusPill");
        const cardText = document.getElementById("esp32StatusText");
        const detail = document.getElementById("esp32HardwareDetail");

        if (navBadge) {
            navBadge.className = `esp32-pill ${pillClass}`.trim();
            navBadge.innerHTML = `<span class="esp32-dot"></span><span>ESP32: ${escapeHtml(esp.label || "Menunggu")}</span>`;
        }
        if (cardPill && cardText) {
            cardPill.className = `esp32-pill ${pillClass}`.trim();
            cardText.textContent = esp.label || "Menunggu";
        }
        if (detail) {
            const act = esp.last_activity ? ` · Aktivitas: <code>${escapeHtml(esp.last_activity)}</code>` : "";
            detail.innerHTML =
                `Sinyal Terakhir: <strong>${escapeHtml(esp.last_seen_formatted || "Belum pernah")}</strong> (${escapeHtml(esp.last_seen_ago || "-")})${act}<br>` +
                `Antrean Pompa ESP32: 💧 Air <strong>${esp.pending_water_count ?? 0}</strong> · 🧪 Pestisida <strong>${esp.pending_pesticide_count ?? 0}</strong>`;
        }
    }

    const CHART_GEOM = { w: 460, h: 195, padL: 36, padR: 14, padT: 16, padB: 28 };
    const interactiveCharts = {
        soil: { series: [], hoverIdx: null, pinnedIdx: null, bound: false, xFor: null, renderTooltip: null, renderReadout: null, dotSelectors: [] },
        dht:  { series: [], hoverIdx: null, pinnedIdx: null, bound: false, xFor: null, renderTooltip: null, renderReadout: null, dotSelectors: [] },
    };

    function getChartPlotMetrics() {
        const plotW = CHART_GEOM.w - CHART_GEOM.padL - CHART_GEOM.padR;
        const plotH = CHART_GEOM.h - CHART_GEOM.padT - CHART_GEOM.padB;
        const yFor = (val) => CHART_GEOM.padT + plotH - (Math.max(0, Math.min(100, Number(val) || 0)) / 100) * plotH;
        const xFor = (idx, total) => total <= 1 ? CHART_GEOM.padL + plotW / 2 : CHART_GEOM.padL + (idx / (total - 1)) * plotW;
        return { plotW, plotH, yFor, xFor };
    }

    function buildChartGridAndAxes(series, suffix = '') {
        const { plotW, plotH, yFor, xFor } = getChartPlotMetrics();
        const ticks = [0, 25, 50, 75, 100];
        const gridLines = ticks.map(v => {
            const y = yFor(v).toFixed(1);
            const stroke = v === 0 ? '#cbd5e1' : 'rgba(148, 163, 184, 0.25)';
            return `<line x1="${CHART_GEOM.padL}" y1="${y}" x2="${CHART_GEOM.w - CHART_GEOM.padR}" y2="${y}" stroke="${stroke}" stroke-width="1"/>` +
                   `<text x="${CHART_GEOM.padL - 5}" y="${Number(y) + 3}" text-anchor="end" fill="#64748b" font-size="9.5">${v}${suffix}</text>`;
        }).join('');

        const firstTime = series[0]?.time ? `${escapeHtml(series[0].time)}` : '';
        const midTime = series.length > 2 ? escapeHtml(series[Math.floor((series.length - 1) / 2)].time || '') : '';
        const lastTime = series[series.length - 1]?.time ? `${escapeHtml(series[series.length - 1].time)}` : '';
        const axisY = CHART_GEOM.padT + plotH + 15;
        const timeLabels = series.length === 1
            ? `<text x="${xFor(0, 1).toFixed(1)}" y="${axisY}" text-anchor="middle" fill="#64748b" font-size="9.5">${firstTime}</text>`
            : `<text x="${CHART_GEOM.padL}" y="${axisY}" text-anchor="start" fill="#64748b" font-size="9.5">${firstTime}</text>` +
              (midTime ? `<text x="${(CHART_GEOM.padL + plotW / 2).toFixed(1)}" y="${axisY}" text-anchor="middle" fill="#64748b" font-size="9.5">${midTime}</text>` : '') +
              `<text x="${CHART_GEOM.w - CHART_GEOM.padR}" y="${axisY}" text-anchor="end" fill="#64748b" font-size="9.5">${lastTime}</text>`;

        return `<line x1="${CHART_GEOM.padL}" y1="${CHART_GEOM.padT}" x2="${CHART_GEOM.padL}" y2="${CHART_GEOM.padT + plotH}" stroke="#cbd5e1" stroke-width="1"/>` +
               gridLines + timeLabels;
    }

    function updateChartActiveState(key) {
        const state = interactiveCharts[key];
        const wrap = document.getElementById(key + 'ChartWrap');
        const svg = document.getElementById(key + 'ChartSvg');
        const tooltip = document.getElementById(key + 'ChartTooltip');
        const readout = document.getElementById(key + 'ChartReadout');
        if (!wrap || !svg || !tooltip || !readout) return;

        const total = state.series.length;
        const activeIdx = state.hoverIdx !== null ? state.hoverIdx : state.pinnedIdx;
        const isPinned = state.pinnedIdx !== null && activeIdx === state.pinnedIdx;

        svg.querySelectorAll('.chart-dot').forEach(dot => {
            const idx = Number(dot.getAttribute('data-idx'));
            const baseR = Number(dot.getAttribute('data-base-r') || '3.5');
            if (activeIdx !== null && idx === activeIdx) {
                dot.setAttribute('r', String(baseR + 2.4));
                dot.setAttribute('stroke-width', '2.4');
            } else {
                dot.setAttribute('r', String(baseR));
                dot.setAttribute('stroke-width', '1.4');
            }
        });

        const crosshair = svg.querySelector('.chart-crosshair');
        const rings = svg.querySelectorAll('.chart-active-ring');

        if (activeIdx === null || activeIdx < 0 || activeIdx >= total) {
            if (crosshair) crosshair.setAttribute('opacity', '0');
            rings.forEach(r => r.setAttribute('opacity', '0'));
            tooltip.hidden = true;
            readout.innerHTML = total
                ? 'Arahkan kursor / ketuk titik grafik untuk cek nilai per waktu · Klik untuk kunci.'
                : 'Belum ada data titik grafik.';
            return;
        }

        const pt = state.series[activeIdx];
        const { xFor, yFor } = getChartPlotMetrics();
        const svgX = xFor(activeIdx, total);
        if (crosshair) {
            crosshair.setAttribute('x1', svgX.toFixed(1));
            crosshair.setAttribute('x2', svgX.toFixed(1));
            crosshair.setAttribute('opacity', '1');
        }
        rings.forEach(ring => {
            const field = ring.getAttribute('data-field');
            const val = pt[field];
            if (val !== undefined && val !== null) {
                ring.setAttribute('cx', svgX.toFixed(1));
                ring.setAttribute('cy', yFor(val).toFixed(1));
                ring.setAttribute('opacity', '1');
            }
        });

        tooltip.innerHTML = state.renderTooltip(pt, activeIdx, total, isPinned);
        tooltip.hidden = false;

        // Position tooltip cleanly inside wrap bounds without clipping edges
        const wrapW = wrap.clientWidth || 360;
        const wrapH = wrap.clientHeight || 195;
        const pxX = (svgX / CHART_GEOM.w) * wrapW;
        const ttW = tooltip.offsetWidth || 185;
        const ttH = tooltip.offsetHeight || 82;
        const placeLeft = pxX > wrapW * 0.56;
        const left = placeLeft
            ? Math.max(6, pxX - ttW - 12)
            : Math.min(wrapW - ttW - 6, pxX + 12);
        const top = Math.max(6, Math.min(wrapH - ttH - 6, 12));
        tooltip.style.left = `${Math.round(left)}px`;
        tooltip.style.top = `${Math.round(top)}px`;

        readout.innerHTML = state.renderReadout(pt, activeIdx, total, isPinned);
    }

    function resolveNearestChartIndex(key, clientX) {
        const state = interactiveCharts[key];
        const svg = document.getElementById(key + 'ChartSvg');
        if (!svg || !state.series.length) return null;
        const rect = svg.getBoundingClientRect();
        if (!rect.width) return null;
        const svgX = ((clientX - rect.left) / rect.width) * CHART_GEOM.w;
        const { xFor } = getChartPlotMetrics();
        let bestIdx = 0;
        let bestDist = Infinity;
        for (let i = 0; i < state.series.length; i++) {
            const dist = Math.abs(svgX - xFor(i, state.series.length));
            if (dist < bestDist) {
                bestDist = dist;
                bestIdx = i;
            }
        }
        return bestIdx;
    }

    function bindInteractiveChartEvents(key) {
        const state = interactiveCharts[key];
        if (state.bound) return;
        state.bound = true;

        const wrap = document.getElementById(key + 'ChartWrap');
        const tooltip = document.getElementById(key + 'ChartTooltip');
        if (!wrap) return;

        wrap.addEventListener('pointermove', (e) => {
            if (!state.series.length) return;
            if (tooltip && tooltip.contains(e.target)) return;
            const idx = resolveNearestChartIndex(key, e.clientX);
            if (idx !== null && idx !== state.hoverIdx) {
                state.hoverIdx = idx;
                updateChartActiveState(key);
            }
        });

        wrap.addEventListener('pointerleave', () => {
            state.hoverIdx = null;
            updateChartActiveState(key);
        });

        wrap.addEventListener('click', (e) => {
            if (!state.series.length) return;
            if (tooltip && tooltip.contains(e.target)) return;
            const idx = resolveNearestChartIndex(key, e.clientX);
            if (idx === null) return;
            state.pinnedIdx = (state.pinnedIdx === idx) ? null : idx;
            state.hoverIdx = state.pinnedIdx;
            updateChartActiveState(key);
        });

        wrap.addEventListener('keydown', (e) => {
            if (!state.series.length) return;
            const total = state.series.length;
            const current = state.pinnedIdx ?? state.hoverIdx ?? (total - 1);
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                state.pinnedIdx = Math.max(0, current - 1);
                state.hoverIdx = state.pinnedIdx;
                updateChartActiveState(key);
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                state.pinnedIdx = Math.min(total - 1, current + 1);
                state.hoverIdx = state.pinnedIdx;
                updateChartActiveState(key);
            } else if (e.key === 'Home') {
                e.preventDefault();
                state.pinnedIdx = 0;
                state.hoverIdx = 0;
                updateChartActiveState(key);
            } else if (e.key === 'End') {
                e.preventDefault();
                state.pinnedIdx = total - 1;
                state.hoverIdx = total - 1;
                updateChartActiveState(key);
            } else if (e.key === 'Escape') {
                state.pinnedIdx = null;
                state.hoverIdx = null;
                updateChartActiveState(key);
            }
        });
    }

    document.addEventListener('click', (e) => {
        const stepBtn = e.target.closest('[data-chart-step]');
        if (stepBtn) {
            const [key, deltaStr] = stepBtn.getAttribute('data-chart-step').split(':');
            const state = interactiveCharts[key];
            if (!state || !state.series.length) return;
            const total = state.series.length;
            const current = state.pinnedIdx ?? state.hoverIdx ?? (total - 1);
            const next = Math.max(0, Math.min(total - 1, current + Number(deltaStr)));
            state.pinnedIdx = next;
            state.hoverIdx = next;
            updateChartActiveState(key);
            return;
        }
        const resetBtn = e.target.closest('[data-chart-reset]');
        if (resetBtn) {
            const key = resetBtn.getAttribute('data-chart-reset');
            const state = interactiveCharts[key];
            if (!state) return;
            state.pinnedIdx = null;
            state.hoverIdx = null;
            updateChartActiveState(key);
        }
    });

    let currentAutoWaterThreshold = 30;

    function renderSoilChart(series) {
        const svg = document.getElementById("soilChartSvg");
        const legend = document.getElementById("soilChartLegend");
        if (!svg || !legend) return;
        const state = interactiveCharts.soil;
        state.series = Array.isArray(series) ? series : [];

        if (state.series.length === 0) {
            state.hoverIdx = null;
            state.pinnedIdx = null;
            svg.innerHTML = `<text x="230" y="100" text-anchor="middle" fill="#64748b" font-size="13">Belum ada data Soil Moisture untuk grafik.</text>`;
            legend.textContent = "Kirim data sensor atau gunakan form uji di atas.";
            updateChartActiveState('soil');
            return;
        }

        if (state.pinnedIdx !== null && state.pinnedIdx >= state.series.length) {
            state.pinnedIdx = state.series.length - 1;
        }
        if (state.hoverIdx !== null && state.hoverIdx >= state.series.length) {
            state.hoverIdx = state.series.length - 1;
        }

        const { plotH, yFor, xFor } = getChartPlotMetrics();
        const total = state.series.length;
        const thresholdY = yFor(currentAutoWaterThreshold).toFixed(1);
        const points = state.series.map((pt, i) => `${xFor(i, total).toFixed(1)},${yFor(pt.value).toFixed(1)}`).join(" ");
        const areaPoints = `${xFor(0, total).toFixed(1)},${(CHART_GEOM.padT + plotH).toFixed(1)} ${points} ${xFor(total - 1, total).toFixed(1)},${(CHART_GEOM.padT + plotH).toFixed(1)}`;
        const dots = state.series.map((pt, i) =>
            `<circle class="chart-dot" data-idx="${i}" data-base-r="3.8" cx="${xFor(i, total).toFixed(1)}" cy="${yFor(pt.value).toFixed(1)}" r="3.8" fill="#059669" stroke="#ffffff" stroke-width="1.4"/>`
        ).join("");

        svg.innerHTML =
            buildChartGridAndAxes(state.series, '%') +
            `<line x1="${CHART_GEOM.padL}" y1="${thresholdY}" x2="${CHART_GEOM.w - CHART_GEOM.padR}" y2="${thresholdY}" stroke="#ef4444" stroke-dasharray="4 4" stroke-width="1.3"/>` +
            `<text x="${CHART_GEOM.w - CHART_GEOM.padR}" y="${Number(thresholdY) - 4}" text-anchor="end" fill="#ef4444" font-size="9.5" font-weight="700">Batas Kering ${currentAutoWaterThreshold}%</text>` +
            `<polygon points="${areaPoints}" fill="rgba(16, 185, 129, 0.16)"/>` +
            `<polyline fill="none" stroke="#10b981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" points="${points}"/>` +
            `<line class="chart-crosshair" x1="0" y1="${CHART_GEOM.padT}" x2="0" y2="${CHART_GEOM.padT + plotH}" stroke="#64748b" stroke-dasharray="3 3" stroke-width="1.2" opacity="0"/>` +
            `<circle class="chart-active-ring" data-field="value" cx="0" cy="0" r="8.5" fill="rgba(16, 185, 129, 0.22)" stroke="#10b981" stroke-width="1.5" opacity="0"/>` +
            dots;

        state.renderTooltip = (pt, idx, len, pinned) => {
            const adcLine = pt.adc_value !== null && pt.adc_value !== undefined ? `ADC: <strong>${pt.adc_value}</strong>` : '';
            const srcLine = pt.source ? `Sumber: <code>${escapeHtml(pt.source)}</code>` : '';
            const meta = [adcLine, srcLine].filter(Boolean).join(' · ');
            return `
                <div class="chart-tooltip-head">
                    <span>#${idx + 1}/${len} · ${escapeHtml(pt.full_time || (pt.time + ' WIB'))}</span>
                    ${pinned ? '<span class="chart-tooltip-pin">📌 Dikunci</span>' : ''}
                </div>
                <div class="chart-tooltip-row"><span>💧 Kelembapan</span><strong>${pt.value}%</strong></div>
                <div class="chart-tooltip-row"><span>📌 Status</span><strong>${escapeHtml(pt.status || '-')}</strong></div>
                ${meta ? `<div class="chart-tooltip-meta">${meta}</div>` : ''}
            `;
        };
        state.renderReadout = (pt, idx, len, pinned) =>
            `${pinned ? '📌 ' : ''}Titik <strong>#${idx + 1}/${len}</strong> (${escapeHtml(pt.time)} WIB): <strong>${pt.value}%</strong> (${escapeHtml(pt.status || '-')})`;

        bindInteractiveChartEvents('soil');
        updateChartActiveState('soil');

        const latest = state.series[total - 1];
        const minVal = Math.min(...state.series.map(s => s.value)).toFixed(1);
        const maxVal = Math.max(...state.series.map(s => s.value)).toFixed(1);
        legend.innerHTML = `<span>🟢 Terbaru: <strong>${latest.value}%</strong> (${escapeHtml(latest.time)})</span><span>Min: ${minVal}% · Maks: ${maxVal}%</span>`;
    }

    function renderDhtChart(series) {
        const svg = document.getElementById("dhtChartSvg");
        const legend = document.getElementById("dhtChartLegend");
        if (!svg || !legend) return;
        const state = interactiveCharts.dht;
        state.series = Array.isArray(series) ? series : [];

        if (state.series.length === 0) {
            state.hoverIdx = null;
            state.pinnedIdx = null;
            svg.innerHTML = `<text x="230" y="100" text-anchor="middle" fill="#64748b" font-size="13">Belum ada data DHT22 untuk grafik.</text>`;
            legend.textContent = "Kirim data suhu & kelembapan udara untuk melihat grafik.";
            updateChartActiveState('dht');
            return;
        }

        if (state.pinnedIdx !== null && state.pinnedIdx >= state.series.length) {
            state.pinnedIdx = state.series.length - 1;
        }
        if (state.hoverIdx !== null && state.hoverIdx >= state.series.length) {
            state.hoverIdx = state.series.length - 1;
        }

        const { plotH, yFor, xFor } = getChartPlotMetrics();
        const total = state.series.length;
        const tempPts = state.series.map((pt, i) => `${xFor(i, total).toFixed(1)},${yFor(pt.temperature).toFixed(1)}`).join(" ");
        const humPts = state.series.map((pt, i) => `${xFor(i, total).toFixed(1)},${yFor(pt.humidity).toFixed(1)}`).join(" ");
        const tempDots = state.series.map((pt, i) =>
            `<circle class="chart-dot" data-idx="${i}" data-base-r="3.6" cx="${xFor(i, total).toFixed(1)}" cy="${yFor(pt.temperature).toFixed(1)}" r="3.6" fill="#ea580c" stroke="#ffffff" stroke-width="1.4"/>`
        ).join("");
        const humDots = state.series.map((pt, i) =>
            `<circle class="chart-dot" data-idx="${i}" data-base-r="3.6" cx="${xFor(i, total).toFixed(1)}" cy="${yFor(pt.humidity).toFixed(1)}" r="3.6" fill="#2563eb" stroke="#ffffff" stroke-width="1.4"/>`
        ).join("");

        svg.innerHTML =
            buildChartGridAndAxes(state.series) +
            `<polyline fill="none" stroke="#2563eb" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" points="${humPts}"/>` +
            `<polyline fill="none" stroke="#ea580c" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" points="${tempPts}"/>` +
            `<line class="chart-crosshair" x1="0" y1="${CHART_GEOM.padT}" x2="0" y2="${CHART_GEOM.padT + plotH}" stroke="#64748b" stroke-dasharray="3 3" stroke-width="1.2" opacity="0"/>` +
            `<circle class="chart-active-ring" data-field="humidity" cx="0" cy="0" r="8" fill="rgba(37, 99, 235, 0.20)" stroke="#2563eb" stroke-width="1.4" opacity="0"/>` +
            `<circle class="chart-active-ring" data-field="temperature" cx="0" cy="0" r="8" fill="rgba(234, 88, 12, 0.20)" stroke="#ea580c" stroke-width="1.4" opacity="0"/>` +
            humDots + tempDots;

        state.renderTooltip = (pt, idx, len, pinned) => {
            const hiLine = pt.heat_index !== null && pt.heat_index !== undefined ? `Heat Index: <strong>${pt.heat_index}°C</strong>` : '';
            const statusLine = pt.status ? `Status: <strong>${escapeHtml(pt.status)}</strong>` : '';
            const meta = [hiLine, statusLine].filter(Boolean).join(' · ');
            return `
                <div class="chart-tooltip-head">
                    <span>#${idx + 1}/${len} · ${escapeHtml(pt.full_time || (pt.time + ' WIB'))}</span>
                    ${pinned ? '<span class="chart-tooltip-pin">📌 Dikunci</span>' : ''}
                </div>
                <div class="chart-tooltip-row"><span>🟠 Suhu Udara</span><strong>${pt.temperature}°C</strong></div>
                <div class="chart-tooltip-row"><span>🔵 Kelembapan</span><strong>${pt.humidity}%</strong></div>
                ${meta ? `<div class="chart-tooltip-meta">${meta}</div>` : ''}
            `;
        };
        state.renderReadout = (pt, idx, len, pinned) =>
            `${pinned ? '📌 ' : ''}Titik <strong>#${idx + 1}/${len}</strong> (${escapeHtml(pt.time)} WIB): <strong>${pt.temperature}°C</strong> · <strong>${pt.humidity}%</strong>`;

        bindInteractiveChartEvents('dht');
        updateChartActiveState('dht');

        const latest = state.series[total - 1];
        legend.innerHTML = `<span>🟠 Suhu Terbaru: <strong>${latest.temperature}°C</strong></span><span>🔵 Kelembapan Udara: <strong>${latest.humidity}%</strong></span>`;
    }

    function renderDashboardAnalytics(analytics) {
        if (!analytics) return;
        renderSoilChart(analytics.soil_series || []);
        renderDhtChart(analytics.dht_series || []);

        const sprayBadge = document.getElementById("sprayTotalsBadge");
        if (sprayBadge && analytics.spray_summary) {
            sprayBadge.textContent = `💧 ${analytics.spray_summary.water_total ?? 0} Air · 🧪 ${analytics.spray_summary.pesticide_total ?? 0} Pestisida`;
        }

        const listEl = document.getElementById("leafStatsList");
        const leafSummary = analytics.leaf_summary || [];
        if (listEl) {
            if (!leafSummary.length) {
                listEl.textContent = "Belum ada data deteksi daun tersimpan di database.";
                return;
            }
            const totalAll = leafSummary.reduce((acc, item) => acc + (item.total || 0), 0) || 1;
            listEl.innerHTML = leafSummary.map(item => {
                const pct = Math.round((item.total / totalAll) * 100);
                return `
                    <div class="stat-bar-row">
                        <div class="stat-bar-label">
                            <span>🍃 ${escapeHtml(formatDiseaseName(item.class_name))}</span>
                            <span>${item.total}x (${pct}%)</span>
                        </div>
                        <div class="stat-bar-track"><div class="stat-bar-fill" style="width:${pct}%"></div></div>
                    </div>
                `;
            }).join("");
        }
    }

    async function triggerManualSprayFromWeb(type) {
        const duration = parseInt(document.getElementById("sprayDuration").value || "2", 10);
        const btn = type === "pesticide" ? document.getElementById("btnManualPesticide") : document.getElementById("btnManualWater");
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = "⏳ Menyemprot...";

        try {
            const res = await fetch(API_BASE + "/spray/manual", {
                method: "POST",
                headers: { "Content-Type": "application/json", "Accept": "application/json" },
                body: JSON.stringify({
                    type: type,
                    triggered_by: "web",
                    duration_seconds: duration
                })
            });
            await res.json();
            await refreshDashboardState();
            const chatContainer = document.getElementById("chatMessages");
            chatContainer.scrollTop = chatContainer.scrollHeight;
        } finally {
            setTimeout(() => {
                btn.disabled = false;
                btn.textContent = originalText;
            }, 600);
        }
    }

    async function sendChatMessage(messageText) {
        if (!messageText.trim()) return;
        const input = document.getElementById("chatInput");
        input.value = "";
        try {
            const res = await fetch(API_BASE + "/chatbot/message", {
                method: "POST",
                headers: { "Content-Type": "application/json", "Accept": "application/json" },
                body: JSON.stringify({ message: messageText, source: "web" })
            });
            if (!res.ok) {
                console.error("Chatbot HTTP error:", res.status);
                return;
            }
            const payload = await res.json();
            if (payload?.bot_reply?.intent === "model_selected" && payload?.selected_model_id) {
                applyModelSelectionOnWebsite(payload.selected_model_id);
            }
            await refreshDashboardState();
            const chatContainer = document.getElementById("chatMessages");
            chatContainer.scrollTop = chatContainer.scrollHeight;
        } catch (err) {
            console.error("Gagal mengirim pesan chatbot:", err);
        }
    }

    function handleChatSubmit(e) {
        e.preventDefault();
        const input = document.getElementById("chatInput");
        sendChatMessage(input.value);
    }

    function sendQuickCommand(cmd) {
        sendChatMessage(cmd);
    }

    async function submitSoilMoisture(e) {
        e.preventDefault();
        const val = parseFloat(document.getElementById("inputSoilMoisture").value);
        await fetch(API_BASE + "/sensor/soil-moisture", {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify({ moisture_percent: val, source: "web" })
        });
        await refreshDashboardState();
        const chatContainer = document.getElementById("chatMessages");
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    async function submitDht11(e) {
        e.preventDefault();
        const temp = parseFloat(document.getElementById("inputDhtTemp").value);
        const hum = parseFloat(document.getElementById("inputDhtHum").value);
        await fetch(API_BASE + "/sensor/dht22", {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify({ temperature: temp, humidity: hum, source: "web" })
        });
        await refreshDashboardState();
        const chatContainer = document.getElementById("chatMessages");
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    // Theme Toggle (Light / Dark Mode with Smooth View Transition & Cross-Tab Sync)
    (function () {
        const root = document.documentElement;
        const meta = document.querySelector('meta[name="color-scheme"]');
        const toggleBtn = document.getElementById("themeToggleBtn");
        const darkMql = window.matchMedia("(prefers-color-scheme: dark)");
        let activeTransition = null;

        // Preload alternate theme logo so first toggle does not wait for image decode
        document.querySelectorAll(".if-light img, .if-dark img").forEach((img) => {
            const preload = new Image();
            preload.src = img.currentSrc || img.src;
            if (typeof preload.decode === "function") {
                preload.decode().catch(() => {});
            }
        });

        function getSystemScheme() {
            return darkMql.matches ? "dark" : "light";
        }

        function getCurrentRenderedScheme() {
            try {
                const stored = localStorage.getItem("color-scheme");
                if (stored === "dark" || stored === "light") return stored;
            } catch (e) {}
            return getSystemScheme();
        }

        function applyScheme(target) {
            const sys = getSystemScheme();
            try {
                if (target !== sys) {
                    localStorage.setItem("color-scheme", target);
                    meta.content = target;
                } else {
                    localStorage.removeItem("color-scheme");
                    meta.content = "light dark";
                }
            } catch (e) {
                meta.content = target;
            }
        }

        function applySchemeWithoutElementTransitions(target) {
            root.classList.add("theme-switching");
            applyScheme(target);
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    root.classList.remove("theme-switching");
                });
            });
        }

        if (toggleBtn && meta) {
            toggleBtn.addEventListener("click", () => {
                const current = getCurrentRenderedScheme();
                const target = current === "dark" ? "light" : "dark";
                const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

                if (document.startViewTransition && !reducedMotion) {
                    if (activeTransition && typeof activeTransition.skipTransition === "function") {
                        activeTransition.skipTransition();
                    }

                    root.classList.add("theme-switching");
                    const transition = document.startViewTransition(() => {
                        applyScheme(target);
                    });
                    activeTransition = transition;

                    transition.finished.finally(() => {
                        if (activeTransition === transition) {
                            activeTransition = null;
                            root.classList.remove("theme-switching");
                        }
                    });
                } else {
                    applySchemeWithoutElementTransitions(target);
                }
            });

            window.addEventListener("storage", (e) => {
                if (e.key === "color-scheme") {
                    root.classList.add("theme-switching");
                    meta.content = e.newValue ?? "light dark";
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            root.classList.remove("theme-switching");
                        });
                    });
                }
            });
        }
    })();

    // Initial load & periodic polling every 5 seconds
    refreshDashboardState();
    setInterval(refreshDashboardState, 5000);
</script>
</body>
</html>
