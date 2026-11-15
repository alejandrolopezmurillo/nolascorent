{{-- Shared visual system: tokens and components used by the landing, auth, dashboard and tenant portal. --}}
<style>
    :root {
        --nr-ink: #0b1324;
        --nr-text: #0f172a;
        --nr-muted: #5b6679;
        --nr-faint: #8a94a6;
        --nr-canvas: #f5f6fa;
        --nr-paper: #ffffff;
        --nr-line: #e3e7ef;
        --nr-line-soft: #eef1f6;
        --nr-brand: #4f46e5;
        --nr-brand-deep: #3730a3;
        --nr-brand-tint: #eef0ff;
        --nr-lamp: #f3b562;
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

    /* Dashboard: collection summary band */
    .nr-summary { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .nr-summary > div { padding: 20px 22px; border-left: 1px solid var(--nr-line-soft); min-width: 0; }
    .nr-summary > div:first-child { border-left: 0; }
    .nr-summary .nr-num { font-size: 1.7rem; margin-top: 6px; overflow-wrap: anywhere; }
    .nr-summary small { display: block; margin-top: 6px; font-size: 0.78rem; color: var(--nr-muted); }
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

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
    }
</style>
