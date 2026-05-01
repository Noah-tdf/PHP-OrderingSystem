<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '67 Supply Co.')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/mdb.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        :root {
            --ink: #111827;
            --muted: #607086;
            --line: rgba(17, 24, 39, 0.1);
            --glass: rgba(255, 255, 255, 0.78);
            --emerald: #0f766e;
            --mint: #2dd4bf;
            --coral: #f97363;
            --amber: #f6bd3c;
            --plum: #7c3aed;
            --shadow: 0 18px 55px rgba(27, 39, 66, 0.13);
            --shadow-soft: 0 10px 30px rgba(27, 39, 66, 0.09);
            --radius: 8px;
            --panel: rgba(255, 255, 255, 0.84);
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            font-family: "Segoe UI", Arial, sans-serif;
            background:
                linear-gradient(135deg, rgba(15, 118, 110, 0.14), transparent 34%),
                linear-gradient(220deg, rgba(249, 115, 99, 0.16), transparent 42%),
                linear-gradient(180deg, #f7fbfc 0%, #eef5f7 46%, #fff7ed 100%);
        }

        body.theme-dashboard {
            background:
                radial-gradient(circle at 14% 12%, rgba(45, 212, 191, 0.22), transparent 28%),
                radial-gradient(circle at 86% 18%, rgba(249, 115, 99, 0.2), transparent 30%),
                linear-gradient(180deg, #f7fbfc 0%, #ecf7f5 48%, #fff8ed 100%);
        }

        body.theme-catalog {
            background:
                radial-gradient(circle at 20% 14%, rgba(246, 189, 60, 0.26), transparent 29%),
                radial-gradient(circle at 82% 10%, rgba(14, 165, 233, 0.18), transparent 32%),
                linear-gradient(180deg, #fffdf5 0%, #eef9ff 48%, #f8f5ff 100%);
        }

        body.theme-orders {
            background:
                radial-gradient(circle at 18% 16%, rgba(124, 58, 237, 0.14), transparent 30%),
                radial-gradient(circle at 88% 18%, rgba(45, 212, 191, 0.19), transparent 30%),
                linear-gradient(180deg, #f8f7ff 0%, #edf9f6 52%, #fffaf3 100%);
        }

        body.theme-inventory {
            background:
                radial-gradient(circle at 16% 16%, rgba(22, 163, 74, 0.18), transparent 30%),
                radial-gradient(circle at 84% 14%, rgba(251, 146, 60, 0.2), transparent 30%),
                linear-gradient(180deg, #f6fff9 0%, #fff8ed 50%, #f4f7fb 100%);
        }

        a { color: inherit; }

        .site-nav {
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(18px) saturate(1.4);
            background: rgba(255, 255, 255, 0.76);
            border-bottom: 1px solid var(--line);
        }

        .brand-mark {
            width: 2.55rem;
            height: 2.55rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--radius);
            background: linear-gradient(135deg, var(--emerald), var(--coral));
            color: #fff;
            font-weight: 850;
            box-shadow: 0 12px 26px rgba(15, 118, 110, 0.26);
        }

        .navbar-brand-copy { line-height: 1.05; }

        .navbar-brand-copy small {
            display: block;
            color: var(--muted);
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .page-shell {
            min-height: calc(100vh - 170px);
        }

        .page-container {
            max-width: 1240px;
        }

        .glass-panel,
        .stat-tile,
        .table-panel,
        .form-panel,
        .workflow-panel,
        .footer-card {
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--glass);
            box-shadow: var(--shadow-soft);
            backdrop-filter: blur(18px) saturate(1.25);
        }

        .glass-panel,
        .table-panel,
        .form-panel,
        .workflow-panel {
            padding: 1.35rem;
        }

        .command-band {
            position: relative;
            overflow: hidden;
            padding: clamp(1.5rem, 3vw, 2.5rem);
            border-radius: var(--radius);
            background:
                linear-gradient(135deg, rgba(17, 24, 39, 0.93), rgba(15, 118, 110, 0.88) 55%, rgba(249, 115, 99, 0.84)),
                #111827;
            color: #fff;
            box-shadow: var(--shadow);
        }

        .theme-catalog .command-band {
            background:
                linear-gradient(135deg, rgba(146, 64, 14, 0.95), rgba(217, 119, 6, 0.84) 38%, rgba(14, 116, 144, 0.9)),
                #92400e;
        }

        .theme-orders .command-band {
            background:
                linear-gradient(135deg, rgba(49, 46, 129, 0.95), rgba(14, 116, 144, 0.86) 52%, rgba(15, 118, 110, 0.86)),
                #312e81;
        }

        .theme-inventory .command-band {
            background:
                linear-gradient(135deg, rgba(20, 83, 45, 0.95), rgba(180, 83, 9, 0.82) 56%, rgba(31, 41, 55, 0.9)),
                #14532d;
        }

        .command-band.compact {
            padding: clamp(1.25rem, 2vw, 1.75rem);
        }

        .command-band::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.14), transparent);
            transform: translateX(-100%);
            animation: sheen 8s ease-in-out infinite;
        }

        .command-band > * {
            position: relative;
            z-index: 1;
        }

        .page-title {
            font-size: clamp(2rem, 4vw, 3.7rem);
            line-height: 1;
            font-weight: 850;
            letter-spacing: 0;
        }

        .page-copy,
        .muted-copy {
            color: var(--muted);
            line-height: 1.65;
        }

        .command-band .page-copy {
            color: rgba(255, 255, 255, 0.78);
            max-width: 58rem;
        }

        .stat-tile {
            padding: 1.25rem;
            height: 100%;
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        .stat-tile:hover,
        .catalog-card:hover,
        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .stat-icon,
        .product-icon,
        .action-icon {
            width: 2.75rem;
            height: 2.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--radius);
            color: #fff;
            background: linear-gradient(135deg, var(--emerald), var(--coral));
            box-shadow: 0 12px 24px rgba(15, 118, 110, 0.18);
        }

        .accent-cyan .stat-icon,
        .accent-cyan .action-icon { background: linear-gradient(135deg, #0e7490, #22d3ee); }
        .accent-amber .stat-icon,
        .accent-amber .action-icon { background: linear-gradient(135deg, #b45309, #f6bd3c); }
        .accent-rose .stat-icon,
        .accent-rose .action-icon { background: linear-gradient(135deg, #be123c, #fb7185); }
        .accent-indigo .stat-icon,
        .accent-indigo .action-icon { background: linear-gradient(135deg, #4338ca, #818cf8); }
        .accent-forest .stat-icon,
        .accent-forest .action-icon { background: linear-gradient(135deg, #166534, #84cc16); }

        .tile-label,
        .table-panel th,
        .micro-label {
            color: var(--muted);
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .tile-value {
            font-size: 2rem;
            font-weight: 850;
            line-height: 1;
            margin-top: 0.75rem;
        }

        .workflow-track {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.6rem;
        }

        .workflow-step {
            padding: 0.85rem;
            border-radius: var(--radius);
            background: rgba(255, 255, 255, 0.62);
            border: 1px solid var(--line);
            font-weight: 750;
        }

        .workflow-step.active {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--emerald), var(--mint));
        }

        .metric-strip {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.75rem;
        }

        .metric-strip > div,
        .category-chip {
            border: 1px solid rgba(255, 255, 255, 0.24);
            border-radius: var(--radius);
            background: rgba(255, 255, 255, 0.12);
            padding: 0.9rem;
        }

        .metric-value {
            display: block;
            font-size: 1.25rem;
            font-weight: 850;
            color: #fff;
        }

        .progress {
            height: 0.65rem;
            border-radius: 99px;
            background: rgba(17, 24, 39, 0.08);
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--emerald), var(--amber), var(--coral));
        }

        .app-table {
            width: 100%;
            border-collapse: collapse;
        }

        .app-table th,
        .app-table td {
            padding: 0.95rem 0;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: middle;
        }

        .app-table tr:last-child td {
            border-bottom: 0;
        }

        .entity-title {
            font-weight: 800;
        }

        .entity-subtitle {
            display: block;
            color: var(--muted);
            font-size: 0.88rem;
            margin-top: 0.2rem;
        }

        .btn-gloss,
        .btn-soft,
        .btn-danger-soft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: var(--radius);
            border: 1px solid transparent;
            padding: 0.72rem 1rem;
            font-weight: 800;
            text-decoration: none;
            transition: 160ms ease;
        }

        .btn-gloss {
            color: #fff;
            background: linear-gradient(135deg, var(--emerald), var(--coral));
            box-shadow: 0 12px 28px rgba(15, 118, 110, 0.18);
        }

        .btn-soft {
            color: var(--ink);
            background: rgba(255, 255, 255, 0.72);
            border-color: var(--line);
        }

        .btn-danger-soft {
            color: #a9362b;
            background: rgba(249, 115, 99, 0.12);
            border-color: rgba(249, 115, 99, 0.18);
        }

        .btn-gloss:hover,
        .btn-soft:hover,
        .btn-danger-soft:hover {
            transform: translateY(-1px);
        }

        .btn-gloss:hover { color: #fff; }
        .btn-soft:hover { color: var(--ink); }
        .btn-danger-soft:hover { color: #a9362b; }

        .action-grid,
        .catalog-grid {
            display: grid;
            gap: 1rem;
        }

        .action-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .catalog-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .action-card,
        .catalog-card {
            min-height: 100%;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--panel);
            box-shadow: var(--shadow-soft);
            text-decoration: none;
            transition: 160ms ease;
        }

        .action-card {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
            padding: 1rem;
        }

        .catalog-card {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .catalog-card-media {
            min-height: 8rem;
            padding: 1.1rem;
            background:
                linear-gradient(135deg, rgba(15, 118, 110, 0.92), rgba(249, 115, 99, 0.78)),
                #0f766e;
            color: #fff;
        }

        .catalog-card:nth-child(5n + 1) .catalog-card-media {
            background: linear-gradient(135deg, #0f766e, #14b8a6);
        }

        .catalog-card:nth-child(5n + 2) .catalog-card-media {
            background: linear-gradient(135deg, #b45309, #f59e0b);
        }

        .catalog-card:nth-child(5n + 3) .catalog-card-media {
            background: linear-gradient(135deg, #0e7490, #38bdf8);
        }

        .catalog-card:nth-child(5n + 4) .catalog-card-media {
            background: linear-gradient(135deg, #9f1239, #fb7185);
        }

        .catalog-card:nth-child(5n + 5) .catalog-card-media {
            background: linear-gradient(135deg, #3f3f46, #71717a);
        }

        .catalog-card:nth-child(odd) {
            background: rgba(255, 255, 255, 0.9);
        }

        .catalog-card:nth-child(even) {
            background: rgba(249, 250, 251, 0.92);
        }

        .catalog-card-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 1.1rem;
        }

        .category-chip {
            color: rgba(255, 255, 255, 0.86);
            font-weight: 800;
        }

        .search-surface {
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: rgba(255, 255, 255, 0.72);
            padding: 1rem;
            box-shadow: var(--shadow-soft);
        }

        .restock-form {
            display: grid;
            grid-template-columns: 5rem auto;
            gap: 0.5rem;
            justify-content: end;
        }

        .status-pill,
        .stock-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.38rem 0.65rem;
            border-radius: var(--radius);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .status-pending { background: rgba(246, 189, 60, 0.18); color: #815200; }
        .status-processed { background: rgba(124, 58, 237, 0.13); color: #5b21b6; }
        .status-shipped { background: rgba(45, 212, 191, 0.16); color: #0f766e; }
        .status-delivered,
        .stock-healthy { background: rgba(22, 163, 74, 0.14); color: #166534; }
        .stock-low { background: rgba(249, 115, 99, 0.14); color: #a9362b; }
        .stock-out { background: rgba(17, 24, 39, 0.1); color: var(--ink); }

        .form-control,
        .form-select {
            border-radius: var(--radius);
            border: 1px solid var(--line);
            padding: 0.8rem 0.9rem;
        }

        .form-label {
            font-weight: 780;
            color: var(--ink);
        }

        .line-item {
            display: grid;
            grid-template-columns: 1fr 9rem 3rem;
            gap: 0.75rem;
            align-items: end;
        }

        .flash-alert,
        .validation-box {
            border-radius: var(--radius);
            border: 1px solid var(--line);
            padding: 1rem;
        }

        .flash-alert {
            background: rgba(45, 212, 191, 0.15);
            color: #0f766e;
        }

        .validation-box {
            background: rgba(249, 115, 99, 0.12);
            color: #9f2f26;
        }

        .timeline {
            display: grid;
            gap: 1rem;
        }

        .timeline-item {
            border-left: 3px solid var(--emerald);
            padding-left: 1rem;
        }

        .footer-card {
            background: rgba(17, 24, 39, 0.92);
            color: rgba(255, 255, 255, 0.78);
        }

        .footer-card strong { color: #fff; }

        .nav-link {
            border-radius: var(--radius);
            padding: 0.55rem 0.8rem !important;
            color: #334155 !important;
            font-weight: 750;
        }

        .nav-link.active,
        .nav-link:hover {
            color: #0f766e !important;
            background: rgba(15, 118, 110, 0.1);
        }

        .navbar-toggler {
            border-radius: var(--radius);
            border: 1px solid var(--line);
        }

        .pagination { gap: 0.35rem; }

        .page-link {
            border: 0;
            border-radius: var(--radius);
            color: var(--emerald);
            background: rgba(255, 255, 255, 0.76);
        }

        .page-item.active .page-link {
            background: var(--emerald);
            color: #fff;
        }

        @keyframes sheen {
            0%, 62% { transform: translateX(-100%); }
            78%, 100% { transform: translateX(100%); }
        }

        @media (max-width: 767.98px) {
            .workflow-track,
            .line-item,
            .metric-strip,
            .action-grid,
            .catalog-grid {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 2.1rem;
            }

            .restock-form {
                grid-template-columns: 1fr;
            }
        }

        @media (min-width: 768px) and (max-width: 1199.98px) {
            .catalog-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
    @stack('styles')
</head>
@php
    $bodyTheme = match (true) {
        request()->routeIs('orders.catalog') => 'theme-catalog',
        request()->routeIs('orders.inventory') => 'theme-inventory',
        request()->routeIs('orders.*') => 'theme-orders',
        default => 'theme-dashboard',
    };
@endphp
<body class="{{ $bodyTheme }}">
    <div class="site-shell">
        @include('layouts.navbar')

        <main class="page-shell">
            <div class="container page-container py-4 py-lg-5">
                @if (session('success'))
                    <div class="flash-alert mb-4">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="validation-box mb-4">
                        <strong>Action blocked.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        @include('layouts.footer')
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/mdb.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
