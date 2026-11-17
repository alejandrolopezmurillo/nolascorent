{{-- Shared visual system: tokens and components used by the landing, auth, dashboard and tenant portal. --}}
<style>
    :root {
        --nr-ink: #0c262c;
        --nr-text: #1d2b31;
        --nr-muted: #5d6c70;
        --nr-faint: #8b989b;
        --nr-canvas: #eef2ef;
        --nr-paper: #ffffff;
        --nr-line: #dbe2de;
        --nr-line-soft: #e8edea;
        --nr-brand: #12343b;
        --nr-brand-deep: #0c262c;
        --nr-brand-tint: #e3eeeb;
        --nr-lamp: #c2902f;
        --nr-ok: #0f9d6b;
        --nr-ok-tint: #e8f7f0;
        --nr-warn: #b45309;
        --nr-warn-tint: #fdf3e1;
        --nr-bad: #c8323c;
        --nr-bad-tint: #fdecee;
        --nr-radius: 14px;
        --nr-radius-sm: 10px;
        --nr-shadow: 0 1px 2px rgba(11, 19, 36, 0.04), 0 10px 28px -16px rgba(11, 19, 36, 0.18);
        --nr-shadow-lift: 0 2px 4px rgba(11, 19, 36, 0.05), 0 22px 44px -22px rgba(11, 19, 36, 0.28);
    }

    body {
        -webkit-font-smoothing: antialiased;
        text-rendering: optimizeLegibility;
    }

    .heading-font {
        letter-spacing: -0.02em;
    }

    /* Figures: money and counts always align and never jitter */
    .nr-num {
        font-family: 'Outfit', sans-serif;
        font-variant-numeric: tabular-nums;
        letter-spacing: -0.025em;
        font-weight: 600;
        color: var(--nr-text);
        line-height: 1.1;
    }

    .nr-cap-first { display: block; }
    .nr-cap-first::first-letter { text-transform: uppercase; }

    .nr-card {
        background: var(--nr-paper);
        border: 1px solid var(--nr-line);
        border-radius: var(--nr-radius);
        box-shadow: var(--nr-shadow);
    }

    .nr-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--nr-line-soft);
    }

    .nr-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 600;
        font-size: 1.05rem;
        letter-spacing: -0.02em;
        color: var(--nr-text);
        margin: 0;
    }

    .nr-label {
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--nr-muted);
    }

    /* Status chips: one shape, colour carries the state */
    .nr-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 600;
        line-height: 1.5;
        white-space: nowrap;
        background: #eef1f6;
        color: #3b4658;
    }
    .nr-chip::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }
    .nr-chip.is-plain::before { display: none; }
    .nr-chip.is-ok { background: var(--nr-ok-tint); color: #0b7a53; }
    .nr-chip.is-warn { background: var(--nr-warn-tint); color: var(--nr-warn); }
    .nr-chip.is-bad { background: var(--nr-bad-tint); color: var(--nr-bad); }
    .nr-chip.is-brand { background: var(--nr-brand-tint); color: var(--nr-brand-deep); }

    /* Buttons */
    .nr-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: var(--nr-radius-sm);
        border: 1px solid var(--nr-line);
        background: var(--nr-paper);
        color: var(--nr-text);
        font-size: 0.84rem;
        font-weight: 600;
        line-height: 1.3;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
    }
    .nr-btn:hover { background: #f3f5f9; border-color: #cfd6e2; color: var(--nr-text); }
    .nr-btn:focus-visible,
    .nr-icon-btn:focus-visible,
    .nr-module-link:focus-visible {
        outline: 2px solid var(--nr-brand);
        outline-offset: 2px;
    }
    .nr-btn.is-primary {
        background: var(--nr-brand);
        border-color: var(--nr-brand);
        color: #ffffff;
        box-shadow: 0 1px 2px rgba(55, 48, 163, 0.3), 0 8px 18px -10px rgba(79, 70, 229, 0.7);
    }
    .nr-btn.is-primary:hover { background: var(--nr-brand-deep); border-color: var(--nr-brand-deep); color: #ffffff; }
    .nr-btn.is-dark { background: var(--nr-ink); border-color: var(--nr-ink); color: #ffffff; }
    .nr-btn.is-dark:hover { background: #1a2540; border-color: #1a2540; color: #ffffff; }
    .nr-btn.is-lg { padding: 13px 22px; font-size: 0.95rem; border-radius: 12px; }

    .nr-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid var(--nr-line);
        background: var(--nr-paper);
        color: var(--nr-muted);
        font-size: 0.8rem;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .nr-icon-btn:hover { color: var(--nr-brand); border-color: #c9cdf7; background: var(--nr-brand-tint); }
    button.nr-icon-btn { padding: 0; cursor: pointer; }
    .nr-icon-btn.is-success:hover { color: var(--nr-good, #047857); border-color: #a7f3d0; background: #ecfdf5; }
    .nr-receipt-mode { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; padding: 14px 18px; }
    .nr-receipt-mode-text { flex: 1 1 280px; min-width: 0; }
    .nr-receipt-mode-switch { display: inline-flex; padding: 4px; border-radius: 999px; background: #f1f5f9; border: 1px solid var(--nr-line); }
    .nr-receipt-mode-switch button { border: 0; background: transparent; border-radius: 999px; padding: 7px 16px; font-size: 0.84rem; font-weight: 600; color: #475569; cursor: pointer; }
    .nr-receipt-mode-switch button.is-active { background: var(--nr-brand); color: #fff; box-shadow: 0 2px 6px rgba(18, 52, 59, 0.3); }
    .nr-icon-btn.is-danger:hover { color: var(--nr-bad); border-color: #f4c4c8; background: var(--nr-bad-tint); }

    /* Dashboard: collection summary band */
    .nr-summary { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .nr-summary > div { padding: 20px 22px; border-left: 1px solid var(--nr-line-soft); min-width: 0; }
    .nr-summary > div:first-child { border-left: 0; }
    .nr-summary .nr-num { font-size: 1.7rem; margin-top: 6px; overflow-wrap: anywhere; }
    .nr-summary small { display: block; margin-top: 6px; font-size: 0.78rem; color: var(--nr-muted); }
    .nr-summary.is-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .nr-summary.is-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .nr-summary.is-5 { grid-template-columns: repeat(5, minmax(0, 1fr)); }
    .nr-meter { height: 8px; border-radius: 999px; background: #e9edf4; overflow: hidden; }
    .nr-meter > span { display: block; height: 100%; border-radius: 999px; background: var(--nr-brand); }
    .nr-meter.is-ok > span { background: var(--nr-ok); }
    @media (max-width: 991.98px) {
        .nr-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .nr-summary > div:nth-child(odd) { border-left: 0; }
        .nr-summary > div:nth-child(n + 3) { border-top: 1px solid var(--nr-line-soft); }
        .nr-summary .nr-num { font-size: 1.35rem; }
    }

    /* Dashboard: module tiles. --m is the module colour, --mt its tint. */
    .nr-module {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 16px;
        background: var(--nr-paper);
        border: 1px solid var(--nr-line);
        border-radius: var(--nr-radius);
        box-shadow: var(--nr-shadow);
    }
    .nr-module-top { display: flex; align-items: center; gap: 10px; }
    .nr-module-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: var(--mt);
        color: var(--m);
        font-size: 0.85rem;
        flex-shrink: 0;
    }
    .nr-module-name { font-size: 0.86rem; font-weight: 600; color: var(--nr-text); }
    .nr-module .nr-num { font-size: 1.6rem; margin-top: 14px; }
    .nr-module-sub { margin-top: 4px; font-size: 0.78rem; color: var(--nr-muted); min-height: 1.2rem; }
    .nr-module-link {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        padding: 8px 12px;
        border-radius: 9px;
        background: var(--mt);
        color: var(--m);
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .nr-module-link i:last-child { margin-left: auto; font-size: 0.7rem; }
    .nr-module-link:hover { background: var(--m); color: #ffffff; }
    @media (max-width: 575.98px) {
        .nr-module { padding: 14px; }
        .nr-module .nr-num { font-size: 1.25rem; }
        .nr-module-name { font-size: 0.82rem; }
        .nr-module-link { padding: 8px 10px; }
        .nr-module-link i:first-child { display: none; }
    }

    /* Tables */
    .nr-table { width: 100%; margin: 0; font-size: 0.86rem; color: var(--nr-text); }
    .nr-table thead th {
        padding: 10px 14px;
        font-size: 0.74rem;
        font-weight: 600;
        color: var(--nr-muted);
        background: #f8f9fc;
        border-bottom: 1px solid var(--nr-line);
        white-space: nowrap;
    }
    .nr-table tbody td { padding: 12px 14px; border-bottom: 1px solid var(--nr-line-soft); vertical-align: middle; }
    .nr-table tbody tr:last-child td { border-bottom: 0; }
    .nr-table th:first-child, .nr-table td:first-child { padding-left: 20px; }
    .nr-table th:last-child, .nr-table td:last-child { padding-right: 20px; }
    .nr-table .nr-sub { display: block; font-size: 0.76rem; color: var(--nr-faint); }
    .nr-table th, .nr-table td { white-space: nowrap; }
    .nr-table td.allow-wrap { white-space: normal; }

    /* Compact list rows (recent leases, documents, tickets) */
    .nr-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 20px;
        border-bottom: 1px solid var(--nr-line-soft);
        text-decoration: none;
        color: inherit;
    }
    .nr-row:last-child { border-bottom: 0; }
    .nr-row-main { min-width: 0; }
    .nr-row-title { display: block; font-size: 0.88rem; font-weight: 600; color: var(--nr-text); text-decoration: none; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .nr-row-meta { display: block; font-size: 0.78rem; color: var(--nr-muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    .nr-empty { padding: 36px 20px; text-align: center; color: var(--nr-muted); font-size: 0.88rem; }
    .nr-empty i { display: block; margin: 0 auto 10px; font-size: 1.4rem; color: #c3cad6; }

    /* Segmented tabs */
    .nr-tabs { display: inline-flex; padding: 3px; border-radius: 10px; background: #eef1f6; gap: 2px; }
    .nr-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: var(--nr-muted);
        font-size: 0.82rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .nr-tab.is-active { background: var(--nr-paper); color: var(--nr-text); box-shadow: 0 1px 2px rgba(11, 19, 36, 0.12); }
    .nr-tab .nr-count { font-size: 0.72rem; padding: 0 6px; border-radius: 999px; background: #e3e7ef; color: var(--nr-text); }
    .nr-tab .nr-count.is-bad { background: var(--nr-bad-tint); color: var(--nr-bad); }

    /* Tenant portal */
    .nr-portal-wrap { width: 100%; max-width: 1180px; margin: 0 auto; padding-left: 20px; padding-right: 20px; }
    .nr-portal-band { background: var(--nr-ink); padding: 36px 0; }
    .nr-portal-body { padding-top: 32px; padding-bottom: 56px; }
    .nr-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #ffffff;
        font-family: 'Outfit', sans-serif;
        font-size: 1.25rem;
        font-weight: 600;
        flex-shrink: 0;
    }
    .nr-lease { display: grid; grid-template-columns: 280px minmax(0, 1fr) 300px; }
    .nr-lease-photo { position: relative; min-height: 240px; background: var(--nr-ink); }
    .nr-lease-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .card-img-wrap img[hidden], .nr-lease-photo img[hidden] { display: none; }
    .nr-photo-fallback {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        min-height: inherit;
        background: linear-gradient(160deg, #16223c 0%, var(--nr-ink) 100%);
        color: rgba(255, 255, 255, 0.45);
        font-size: 2.2rem;
    }
    .nr-photo-fallback[hidden] { display: none; }
    .nr-lease-info { padding: 26px 28px; min-width: 0; }
    .nr-lease-balance { padding: 26px 28px; background: #fafbfd; border-left: 1px solid var(--nr-line-soft); }
    .nr-facts { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    .nr-facts dt { font-size: 0.78rem; font-weight: 500; color: var(--nr-muted); }
    .nr-facts dd { margin: 3px 0 0; font-size: 0.92rem; font-weight: 600; color: var(--nr-text); }
    .nr-facts dd.nr-num { font-size: 1.05rem; }
    @media (max-width: 1099.98px) {
        .nr-lease { grid-template-columns: 220px minmax(0, 1fr); }
        .nr-lease-balance { grid-column: 1 / -1; border-left: 0; border-top: 1px solid var(--nr-line-soft); }
    }
    @media (max-width: 767.98px) {
        .nr-lease { grid-template-columns: minmax(0, 1fr); }
        .nr-lease-photo { min-height: 190px; }
        .nr-lease-info, .nr-lease-balance { padding: 20px; }
        .nr-facts { grid-template-columns: minmax(0, 1fr); gap: 12px; }
        .nr-portal-band { padding: 26px 0; }
        .nr-portal-body { padding-top: 22px; padding-bottom: 96px; }
    }

    /*
     * Internal pages: one look for every list, form and detail view.
     * These pages are built with Bootstrap classes, so the shared system is
     * applied to those primitives inside the .nr-app shell.
     */
    .nr-app .nr-page-header { padding-top: 18px; padding-bottom: 18px; box-shadow: none; border-color: var(--nr-line); }
    .nr-app .nr-page-header h2 { font-weight: 600 !important; font-size: 1.35rem; letter-spacing: -0.02em; color: var(--nr-text) !important; }
    .nr-app .nr-page-header h2 > i { font-size: 0.95rem; color: var(--nr-brand) !important; vertical-align: 0.05em; }
    .nr-app .nr-page-header p { color: var(--nr-muted) !important; font-size: 0.88rem; margin-top: 2px; }
    .nr-app .nr-page-header > .d-flex { flex-wrap: wrap; row-gap: 12px; }
    .nr-app .nr-page-header > .d-flex > div:first-child { flex: 1 1 260px; min-width: 0; }

    /* Surfaces */
    .nr-app main .rounded-4 { border-radius: var(--nr-radius) !important; }
    .nr-app main .bg-white.rounded-4.border,
    .nr-app main .card.rounded-4 { border-color: var(--nr-line) !important; box-shadow: var(--nr-shadow) !important; }
    .nr-app main .bg-light { background-color: #f8f9fc !important; }
    .nr-app main .border { border-color: var(--nr-line) !important; }
    .nr-app main .border-top,
    .nr-app main .border-bottom { border-color: var(--nr-line-soft) !important; }

    /* Figures */
    .nr-app main .heading-font.fw-bold { font-weight: 600 !important; font-variant-numeric: tabular-nums; }
    .nr-app main h1, .nr-app main h2, .nr-app main h3, .nr-app main h4, .nr-app main h5, .nr-app main h6 { letter-spacing: -0.02em; }

    /* Tables */
    .nr-app main .table { margin: 0; font-size: 0.86rem; color: var(--nr-text); --bs-table-hover-bg: #f6f7fb; }
    .nr-app main .table thead tr,
    .nr-app main .table thead th {
        text-transform: none !important;
        letter-spacing: 0 !important;
        font-size: 0.76rem !important;
        font-weight: 600;
        color: var(--nr-muted) !important;
    }
    .nr-app main .table thead th { padding: 10px 10px; background: #f8f9fc !important; border-bottom: 1px solid var(--nr-line); }
    .nr-app main .table tbody td { padding: 12px 10px; border-color: var(--nr-line-soft); }
    .nr-app main .table tbody tr:last-child td { border-bottom: 0; }
    .nr-app main .table td img { flex-shrink: 0; max-width: none; }
    .nr-app main .table th.ps-4, .nr-app main .table td.ps-4 { padding-left: 20px !important; }
    .nr-app main .table th.pe-4, .nr-app main .table td.pe-4 { padding-right: 20px !important; }

    /* The last column holds the row actions: keep it in view when a wide table scrolls sideways */
    .nr-app main .table-responsive > .table > thead > tr > th:last-child,
    .nr-app main .table-responsive > .table > tbody > tr > td:last-child:not([colspan]) {
        position: sticky;
        right: 0;
        z-index: 1;
        background-color: var(--nr-paper);
        box-shadow: -1px 0 0 var(--nr-line-soft);
    }
    .nr-app main .table-responsive > .table > thead > tr > th:last-child { background-color: #f8f9fc !important; }
    @media (max-width: 767.98px) {
        /* On phones the table scrolls as a whole; a pinned column would cover the data */
        .nr-app main .table-responsive > .table > thead > tr > th:last-child,
        .nr-app main .table-responsive > .table > tbody > tr > td:last-child:not([colspan]) { position: static; box-shadow: none; }
    }
    .nr-app main .table-hover > tbody > tr:hover > td:last-child:not([colspan]) { background-color: #f6f7fb; }
    .nr-app main .clickable-row:hover > td:last-child:not([colspan]) { background-color: #f1f5f9 !important; }

    /* Buttons */
    .nr-app .btn { font-weight: 600; border-radius: var(--nr-radius-sm); transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease; }
    .nr-app .btn.rounded-pill,
    .nr-app .btn.rounded-3 { border-radius: var(--nr-radius-sm) !important; }
    .nr-app .btn-sm { padding: 7px 12px; font-size: 0.82rem; }
    .nr-app .table .btn { padding: 5px 10px; font-size: 0.78rem; border-radius: 8px !important; }
    .nr-app .btn-primary {
        background-color: var(--nr-brand) !important;
        border-color: var(--nr-brand) !important;
        color: #ffffff !important;
        box-shadow: 0 1px 2px rgba(55, 48, 163, 0.3), 0 8px 18px -10px rgba(79, 70, 229, 0.7);
    }
    .nr-app .btn-primary:hover,
    .nr-app .btn-primary:focus-visible { background-color: var(--nr-brand-deep) !important; border-color: var(--nr-brand-deep) !important; }
    .nr-app .btn-outline-primary { border-color: #c9cdf7; color: var(--nr-brand-deep); background-color: var(--nr-paper); }
    .nr-app .btn-outline-primary:hover { background-color: var(--nr-brand-tint); border-color: #c9cdf7; color: var(--nr-brand-deep); }
    .nr-app .btn-light,
    .nr-app .btn-outline-secondary,
    .nr-app .btn-outline-dark {
        background-color: var(--nr-paper);
        border-color: var(--nr-line) !important;
        color: var(--nr-text);
    }
    .nr-app .btn-light:hover,
    .nr-app .btn-outline-secondary:hover,
    .nr-app .btn-outline-dark:hover { background-color: #f3f5f9; border-color: #cfd6e2 !important; color: var(--nr-text); }
    .nr-app .btn-dark { background-color: var(--nr-ink); border-color: var(--nr-ink); }
    .nr-app .btn:focus-visible { outline: 2px solid var(--nr-brand); outline-offset: 2px; box-shadow: none; }

    /* Badges */
    .nr-app main .badge {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 600 !important;
        letter-spacing: 0;
        text-transform: none;
    }

    /* Bootstrap paints badge text white; tinted badges need their own readable colour */
    .nr-app main .badge { color: var(--nr-text); }
    .nr-app main .badge.bg-danger,
    .nr-app main .badge.bg-success,
    .nr-app main .badge.bg-primary,
    .nr-app main .badge.bg-dark,
    .nr-app main .badge.bg-secondary,
    .nr-app main .badge.text-white { color: #ffffff; }
    .nr-app main .badge.text-indigo-700,
    .nr-app main .badge.text-indigo-800,
    .nr-app main .badge.text-indigo-900 { color: var(--nr-brand-deep) !important; }
    .nr-app main .badge.text-emerald-800 { color: #0b7a53 !important; }
    .nr-app main .badge.text-amber-800,
    .nr-app main .badge.text-amber-900 { color: var(--nr-warn) !important; }
    .nr-app main .badge.text-rose-700 { color: var(--nr-bad) !important; }
    .nr-app main .badge.text-slate-600,
    .nr-app main .badge.text-slate-700 { color: #3b4658 !important; }
    .nr-app main .badge.text-muted { color: var(--nr-muted) !important; }

    /* Small labels read as sentences, not shouted captions */
    .nr-app main .text-uppercase,
    .nr-app main .uppercase { text-transform: none !important; letter-spacing: 0 !important; }

    /* Forms */
    .nr-app .form-control,
    .nr-app .form-select { border-color: #cfd6e2; border-radius: var(--nr-radius-sm); font-size: 0.92rem; color: var(--nr-text); }
    .nr-app .form-control:focus,
    .nr-app .form-select:focus { border-color: var(--nr-brand); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15); }
    .nr-app .input-group-text { border-color: #cfd6e2; background-color: #f8f9fc; color: var(--nr-muted); }
    .nr-app main .form-label { font-size: 0.84rem; font-weight: 600 !important; color: var(--nr-text) !important; text-transform: none !important; letter-spacing: 0 !important; }
    .nr-app main .form-text, .nr-app main small.text-muted { color: var(--nr-muted) !important; }
    .nr-app .form-check-input:checked { background-color: var(--nr-brand); border-color: var(--nr-brand); }

    /* Alerts */
    .nr-app .alert { border-radius: var(--nr-radius); font-size: 0.9rem; }
    .nr-app .alert-success { background: var(--nr-ok-tint); border-color: #bfe6d3; color: #0b5c40; }
    .nr-app .alert-danger { background: var(--nr-bad-tint); border-color: #f4c4c8; color: #8f1d26; }

    /* Modals */
    .nr-app .modal-content { border-radius: var(--nr-radius) !important; }

    @media (max-width: 991.98px) {
        .nr-summary.is-3, .nr-summary.is-5 { grid-template-columns: minmax(0, 1fr); }
        .nr-summary.is-3 > div, .nr-summary.is-5 > div { border-left: 0; border-top: 1px solid var(--nr-line-soft); }
        .nr-summary.is-3 > div:first-child, .nr-summary.is-5 > div:first-child { border-top: 0; }
        .nr-summary.is-3 .nr-num, .nr-summary.is-5 .nr-num { font-size: 1.35rem; }
    }

    /* Section headings inside cards: one size, brand-tinted icon */
    .nr-app main .card-title,
    .nr-app main h4.heading-font,
    .nr-app main h5.heading-font { font-size: 1.05rem !important; font-weight: 600 !important; color: var(--nr-text) !important; }
    .nr-app main h4.heading-font > i,
    .nr-app main h5.heading-font > i,
    .nr-app main h5.heading-font > div > i { color: var(--nr-brand) !important; }
    .nr-app main h5.heading-font > div[style*="background"] { background: var(--nr-brand-tint) !important; }

    /* Month summary on the record payment form */
    .nr-pay-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); border: 1px solid var(--nr-line); border-radius: 12px; overflow: hidden; }
    .nr-pay-summary > div { padding: 10px 14px; background: #f8fafc; border-right: 1px solid var(--nr-line); display: flex; flex-direction: column; gap: 2px; }
    .nr-pay-summary > div:last-child { border-right: 0; }
    .nr-pay-summary span { font-size: 0.76rem; color: var(--nr-muted); }
    .nr-pay-summary strong { font-size: 1.02rem; color: var(--nr-text); }
    .nr-pay-summary .is-fee strong { color: #b91c1c; }
    .nr-pay-summary .is-result.is-owed { background: #fef2f2; } .nr-pay-summary .is-result.is-owed strong { color: #b91c1c; }
    .nr-pay-summary .is-result.is-paid { background: #ecfdf5; } .nr-pay-summary .is-result.is-paid strong { color: #047857; }

    /* Choosing which month a payment is for. */
    .nr-step { display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 999px; background: #4f46e5; color: #fff; font-size: 0.74rem; margin-right: 6px; }
    .nr-charge-option { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border: 1px solid var(--nr-line); border-radius: 12px; cursor: pointer; background: #fff; margin: 0; }
    .nr-charge-paid { display: block; }
    .nr-charge-option.is-selected { border-color: #6366f1; background: #eef2ff; box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.15); }

    /* Payments received toward one monthly charge. */
    .nr-installments { border: 1px solid var(--nr-line); border-radius: 12px; padding: 14px; background: #f8fafc; }
    .nr-installment-row { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; padding: 10px; margin-bottom: 8px; border: 1px solid var(--nr-line); border-radius: 10px; background: #fff; }
    .nr-installment-field { flex: 1 1 120px; min-width: 0; }
    .nr-installment-row > .nr-icon-btn, .nr-installment-row > .btn { flex: 0 0 auto; }
    .nr-installment-field.is-wide { flex: 2 1 170px; }
    .nr-installments-total { display: flex; flex-wrap: wrap; gap: 8px 20px; justify-content: flex-end; padding-top: 8px; border-top: 1px dashed var(--nr-line); font-size: 0.88rem; }
    .nr-installment-list { width: 100%; font-size: 0.88rem; }
    .nr-installment-list td, .nr-installment-list th { padding: 8px 10px; border-bottom: 1px solid var(--nr-line); vertical-align: middle; }
    .nr-installment-list th { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--nr-muted); font-weight: 600; }
    @media (max-width: 767.98px) { .nr-installments { padding: 10px; } .nr-installment-list { font-size: 0.8rem; } .nr-installment-list td, .nr-installment-list th { padding: 7px 4px; } }

    /* Reminder to change the password, shown above every page until it is changed. */
    .nr-password-notice { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin: 16px 16px 0; padding: 12px 16px; border: 1px solid #fcd34d; border-radius: 12px; background: #fffbeb; color: #78350f; font-size: 0.88rem; }
    .nr-password-notice > i { font-size: 1.1rem; color: #d97706; }
    .nr-password-notice > div { flex: 1 1 240px; }
    .nr-password-notice strong { display: block; color: #78350f; }
    .nr-password-notice-btn { margin-left: auto; padding: 7px 14px; border-radius: 999px; background: #d97706; color: #fff !important; font-weight: 600; font-size: 0.82rem; text-decoration: none; white-space: nowrap; }
    .nr-password-notice-btn:hover { background: #b45309; }
    @media (min-width: 640px) { .nr-password-notice { margin: 16px 24px 0; } }
    @media (min-width: 1024px) { .nr-password-notice { margin: 16px 32px 0; } }

    /* A property's tenants, listed under its row. */
    .nr-app tr.nr-has-subrow > td { border-bottom: 0 !important; }
    .nr-app tr.nr-subrow:hover > td { background: transparent !important; }
    .nr-subrow-box { border: 1px solid var(--nr-line); border-radius: 12px; padding: 8px 10px; background: #f8fafc; display: flex; flex-direction: column; gap: 4px; }
    .nr-subrow-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--nr-muted); padding: 0 4px 2px; }
    .nr-subrow-add { text-transform: none; letter-spacing: 0; color: #4f46e5; text-decoration: none; font-weight: 600; }
    .nr-subrow-item { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding: 6px 8px; border-radius: 8px; text-decoration: none; font-size: 0.86rem; }
    .nr-subrow-item:hover { background: #eef2ff; }
    .nr-subrow-meta { margin-left: auto; display: inline-flex; align-items: center; gap: 8px; }
    @media (max-width: 767.98px) {
        .nr-app table.nr-stack tbody tr.nr-has-subrow { border-bottom: 0; padding-bottom: 4px; }
        .nr-app table.nr-stack tbody tr.nr-subrow { padding-top: 0; }
        .nr-app table.nr-stack tbody tr.nr-subrow td { padding: 0 !important; }
        .nr-subrow-box { width: 100%; }
    }

    /*
     * Lists on phones: tables marked .nr-stack become stacked cards. Each cell shows its column
     * name, copied from the header by a small script in the layout.
     */
    @media (max-width: 767.98px) {
        .nr-app .table-responsive > table.nr-stack { min-width: 0 !important; }
        .nr-app .table-mobile-hint:has(~ .table-responsive table.nr-stack) { display: none !important; }
        .nr-app table.nr-stack thead { display: none; }
        .nr-app table.nr-stack,
        .nr-app table.nr-stack tbody,
        .nr-app table.nr-stack tr,
        .nr-app table.nr-stack td { display: block; width: 100%; }
        .nr-app table.nr-stack tbody tr { padding: 12px 16px; border-bottom: 1px solid var(--nr-line); }
        .nr-app table.nr-stack tbody tr:last-child { border-bottom: 0; }
        .nr-app table.nr-stack tbody td {
            display: grid;
            grid-template-columns: minmax(64px, 38%) minmax(0, 1fr);
            justify-items: end;
            align-items: start;
            column-gap: 16px;
            row-gap: 2px;
            padding: 4px 0 !important;
            border: 0 !important;
            white-space: normal !important;
            text-align: right;
            position: static !important;
            box-shadow: none !important;
            background: transparent !important;
        }
        .nr-app table.nr-stack tbody td > * { min-width: 0; }
        .nr-app table.nr-stack tbody td > * { grid-column: 2; }
        .nr-app table.nr-stack tbody td::before {
            content: attr(data-label);
            grid-column: 1;
            grid-row: 1 / span 6;
            justify-self: start;
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--nr-muted);
            text-align: left;
        }
        .nr-app table.nr-stack tbody td:first-child,
        .nr-app table.nr-stack tbody td[colspan] { grid-template-columns: minmax(0, 1fr); justify-items: start; padding-bottom: 8px !important; text-align: left; }
        .nr-app table.nr-stack tbody td:first-child > *,
        .nr-app table.nr-stack tbody td[colspan] > * { grid-column: 1; }
        .nr-app table.nr-stack tbody td:first-child::before,
        .nr-app table.nr-stack tbody td:last-child::before,
        .nr-app table.nr-stack tbody td[colspan]::before { content: none; }
        .nr-app table.nr-stack tbody td:last-child:not(:first-child) { grid-template-columns: minmax(0, 1fr); justify-items: end; padding-top: 8px !important; }
        .nr-app table.nr-stack tbody td:last-child:not(:first-child) > * { grid-column: 1; }
        .nr-app table.nr-stack tbody td[colspan] { justify-items: center; text-align: center; }
        .nr-app table.nr-stack tbody td .text-truncate { max-width: 60vw !important; }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
    }
</style>
<script>
    /* Phones show list tables as cards: give every cell the name of its column. */
    (function () {
        function labelStackedTables() {
            document.querySelectorAll('table.nr-stack').forEach(function (table) {
                var headers = Array.from(table.querySelectorAll('thead th')).map(function (th) { return th.textContent.trim(); });
                table.querySelectorAll('tbody tr').forEach(function (row) {
                    Array.from(row.children).forEach(function (cell, index) {
                        if (headers[index]) { cell.setAttribute('data-label', headers[index]); }
                    });
                });
            });
        }
        document.addEventListener('DOMContentLoaded', function () { setTimeout(labelStackedTables, 60); });
        window.addEventListener('lang-changed', function () { setTimeout(labelStackedTables, 60); });
        document.addEventListener('click', function (event) {
            if (event.target.closest('.lang-toggle-btn')) { setTimeout(labelStackedTables, 60); }
        });
    })();
</script>
<x-us-date-inputs />
