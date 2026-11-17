{{--
    Internal pages (dashboard and back office) in the landing/login identity:
    deep teal ink, brass accent, limestone canvas, Archivo type. Maps the older
    indigo utility classes and Bootstrap primary onto that palette.
--}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..800&display=swap" rel="stylesheet">
<style>
    :root {
        --nr-brass: #c2902f;
        --nr-brass-dark: #9c7224;
        --bs-primary: #12343b;
        --bs-primary-rgb: 18, 52, 59;
        --bs-link-color: #1f5059;
        --bs-link-color-rgb: 31, 80, 89;
        --bs-link-hover-color: #0c262c;
        --bs-body-font-family: 'Archivo', 'Plus Jakarta Sans', system-ui, sans-serif;
    }
    body, .nr-app { font-family: 'Archivo', 'Plus Jakarta Sans', system-ui, sans-serif; font-variation-settings: 'wdth' 100; }
    .nr-app { background: var(--nr-canvas); }
    .heading-font, .nr-app h1, .nr-app h2, .nr-app .nr-title {
        font-family: 'Archivo', system-ui, sans-serif; font-stretch: 78%; font-variation-settings: 'wdth' 78; letter-spacing: -0.01em;
    }
    /* Inside tables and lists names stay at normal width so they read easily */
    .nr-app td .heading-font, .nr-app li .heading-font { font-stretch: 100%; font-variation-settings: 'wdth' 100; letter-spacing: 0; }
    .nr-num { font-family: 'Archivo', system-ui, sans-serif; font-stretch: 80%; font-variation-settings: 'wdth' 80; font-weight: 750; }

    /* Indigo utilities mapped onto a teal scale */
    .text-indigo-300 { color: #93b5ae !important; } .text-indigo-400 { color: #c2902f !important; } .text-indigo-500 { color: #3d736c !important; }
    .text-indigo-600 { color: #1f5059 !important; } .text-indigo-700 { color: #12343b !important; } .text-indigo-800, .text-indigo-900, .text-indigo-950 { color: #0c262c !important; }
    .bg-indigo-50 { background-color: #eef4f3 !important; } .bg-indigo-100 { background-color: #dbe8e5 !important; } .bg-indigo-500 { background-color: #3d736c !important; }
    .bg-indigo-600, .bg-indigo-700 { background-color: #12343b !important; }
    .border-indigo-100, .border-indigo-200 { border-color: #c5d6d2 !important; } .border-indigo-300 { border-color: #93b5ae !important; } .border-indigo-500, .border-indigo-600 { border-color: #12343b !important; }
    .hover\:text-indigo-600:hover { color: #1f5059 !important; }
    .text-primary { color: #1f5059 !important; } .bg-primary { background-color: #12343b !important; } .border-primary { border-color: #12343b !important; }

    /* Bootstrap primary buttons */
    .btn-primary { --bs-btn-bg: #12343b; --bs-btn-border-color: #12343b; --bs-btn-hover-bg: #0c262c; --bs-btn-hover-border-color: #0c262c; --bs-btn-active-bg: #0c262c; --bs-btn-active-border-color: #0c262c; --bs-btn-disabled-bg: #12343b; --bs-btn-disabled-border-color: #12343b; }
    .btn-outline-primary { --bs-btn-color: #12343b; --bs-btn-border-color: #12343b; --bs-btn-hover-bg: #12343b; --bs-btn-hover-border-color: #12343b; --bs-btn-active-bg: #12343b; --bs-btn-active-border-color: #12343b; }
    .btn-outline-indigo { color: #12343b !important; border-color: #12343b !important; }
    .btn-outline-indigo:hover { background: #12343b !important; color: #fff !important; }
    .form-control:focus, .form-select:focus { border-color: #3d736c; box-shadow: 0 0 0 3px rgba(194, 144, 47, .25); }
    .form-check-input:checked { background-color: #12343b; border-color: #12343b; }
    .page-link { color: #12343b; } .active > .page-link, .page-link.active { background-color: #12343b; border-color: #12343b; }
    .lang-option.active { background: #12343b !important; color: #fff !important; }

    /* Sidebar and mobile dock: deep teal; the current page carries a brass mark */
    .bg-slate-900 { background-color: #0c262c !important; }
    .nr-nav-active { background: rgba(255, 255, 255, .09) !important; color: #fff !important; box-shadow: inset 3px 0 0 #c2902f; }
    .nr-nav-active i { color: #c2902f !important; }
    .nr-brand-rent { color: #c2902f !important; }
</style>
