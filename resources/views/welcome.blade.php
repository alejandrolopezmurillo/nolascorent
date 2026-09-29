<!--
██╗  ██╗ █████╗ ███╗   ███╗███████╗████████╗███████╗██████╗     ███████╗ ██████╗ ███████╗████████╗██╗    ██╗ █████╗ ██████╗ ███████╗
██║  ██║██╔══██╗████╗ ████║██╔════╝╚══██╔══╝██╔════╝██╔══██╗    ██╔════╝██╔═══██╗██╔════╝╚══██╔══╝██║    ██║██╔══██╗██╔══██╗██╔════╝
███████║███████║██╔████╔██║███████╗   ██║   █████╗  ██████╔╝    ███████╗██║   ██║█████╗     ██║   ██║ █╗ ██║███████║██████╔╝█████╗  
██╔══██║██╔══██║██║╚██╔╝██║╚════██║   ██║   ██╔══╝  ██╔══██╗    ╚════██║██║   ██║██╔══╝     ██║   ██║███╗██║██╔══██║██╔══██╗██╔══╝  
██║  ██║██║  ██║██║ ╚═╝ ██║███████║   ██║   ███████╗██║  ██║    ███████║╚██████╔╝██║        ██║   ╚███╔███╔╝██║  ██║██║  ██║███████╗
╚═╝  ╚═╝╚═╝  ╚═╝╚═╝     ╚═╝╚══════╝   ╚═╝   ╚══════╝╚═╝  ╚═╝    ╚══════╝ ╚═════╝ ╚═╝        ╚═╝    ╚══╝╚══╝ ╚═╝  ╚═╝╚═╝  ╚═╝╚══════╝
-->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nolascorent — Enterprise Property Management & Lease Automation</title>
    <meta name="description" content="Plataforma empresarial de gestión inmobiliaria, contratos digitales, portal para inquilinos con enlace seguro y automatización de recargos por mora.">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800&family=outfit:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --brand-primary: #4f46e5;
            --brand-primary-hover: #4338ca;
            --brand-accent: #10b981;
            --brand-dark: #090d16;
            --brand-navy: #0f172a;
            --brand-surface: #ffffff;
            --brand-surface-subtle: #f8fafc;
            --brand-border: #e2e8f0;
            --brand-muted: #64748b;
            --brand-ink: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: var(--brand-ink);
            overflow-x: hidden;
        }

        .heading-font {
            font-family: 'Outfit', sans-serif;
        }

        /* Glassmorphism Header */
        .glass-navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s ease;
        }

        /* Modern 2D SaaS Enterprise Hero Canvas with Blueprint Dot-Grid */
        .hero-mesh {
            position: relative;
            background-color: #090d16;
            background-image: 
                radial-gradient(rgba(99, 102, 241, 0.22) 1.2px, transparent 1.2px),
                linear-gradient(180deg, rgba(9, 13, 22, 0.94) 0%, rgba(15, 23, 42, 0.97) 100%),
                url('/images/apartment_interior_bg.jpg');
            background-size: 28px 28px, 100% 100%, cover;
            background-position: 0 0, center center, center center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Corporate badge */
        .corp-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .corp-badge-primary {
            background: #eef2ff;
            color: #4338ca;
            border: 1px solid #c7d2fe;
        }
        .corp-badge-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        /* Premium Buttons */
        .btn-corp-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            color: #ffffff;
            font-weight: 600;
            padding: 12px 26px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 4px 14px 0 rgba(79, 70, 229, 0.35);
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-corp-primary:hover {
            background: linear-gradient(135deg, #4338ca 0%, #3730a3 100%);
            color: #ffffff;
            box-shadow: 0 6px 20px 0 rgba(79, 70, 229, 0.45);
            transform: translateY(-1px);
        }

        .btn-corp-secondary {
            background: #ffffff;
            color: var(--brand-ink);
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-corp-secondary:hover {
            background: #f1f5f9;
            color: var(--brand-ink);
            border-color: #94a3b8;
            transform: translateY(-1px);
        }

        /* Property Card */
        .property-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }
        .property-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.1);
            border-color: #cbd5e1;
        }
        .property-card .card-img-wrap {
            height: 220px;
            position: relative;
            overflow: hidden;
            background: #0f172a;
        }
        .property-card .card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .property-card:hover .card-img-wrap img {
            transform: scale(1.05);
        }

        /* KPI Card */
        .kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 24px;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }
        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #4f46e5, #10b981);
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px -8px rgba(15, 23, 42, 0.08);
            border-color: #cbd5e1;
        }
        .kpi-card:hover::before {
            opacity: 1;
        }

        /* Language Toggle Button */
        .lang-toggle-btn {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            padding: 4px 6px;
            display: inline-flex;
            align-items: center;
            gap: 2px;
            cursor: pointer;
            user-select: none;
            transition: all 0.2s ease;
        }
        .lang-option {
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            transition: all 0.2s ease;
            color: #64748b;
        }
        .lang-option.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .footer-lang-toggle {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.18) !important;
        }
        .footer-lang-toggle .lang-option {
            color: #cbd5e1 !important;
        }
        .footer-lang-toggle .lang-option:hover {
            color: #ffffff !important;
        }
        .footer-lang-toggle .lang-option.active {
            background: #ffffff !important;
            color: #0f172a !important;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
        }

        /* Custom Swiper */
        .hero-swiper {
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.15);
        }
        .swiper-pagination-bullet-active {
            background: #4f46e5 !important;
            width: 24px !important;
            border-radius: 9999px !important;
        }

        /* Odometer custom styling */
        .odometer {
            font-family: 'Outfit', sans-serif !important;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        /* Pulse live indicator */
        .live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #10b981;
            display: inline-block;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse-green 2s infinite;
        }
        @keyframes pulse-green {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* Fixed Mobile App-Style Bottom Dock */
        .mobile-dock-nav {
            background: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-color: rgba(255, 255, 255, 0.1) !important;
            z-index: 1040;
            padding-bottom: env(safe-area-inset-bottom, 6px);
        }
        .mobile-dock-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            width: 100%;
            height: 58px;
            align-items: center;
            padding: 0 2px;
        }
        .mobile-dock-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 4px 1px;
            text-decoration: none !important;
            min-width: 0;
            overflow: hidden;
            transition: all 0.2s ease;
        }
        .mobile-dock-item i {
            font-size: 1rem;
            margin-bottom: 2px;
            line-height: 1;
        }
        .mobile-dock-item span {
            font-size: 0.62rem;
            line-height: 1.1;
            letter-spacing: -0.02em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
            display: block;
        }
    </style>
</head>
<body x-data="landingApp()">

    <!-- Enterprise Glass Navigation -->
    <nav class="glass-navbar sticky-top">
        <div class="container py-3">
            <div class="d-flex justify-content-between align-items-center">
                <!-- Brand Logo -->
                <a href="/" class="d-flex align-items-center text-decoration-none">
                    <div class="heading-font fw-bold" style="font-size: 1.35rem; color: #0f172a; letter-spacing: -0.03em; line-height: 1.1;">
                        Nolasco<span style="color: #4f46e5;">rent</span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <div class="d-none d-lg-flex align-items-center gap-4">
                    <a href="#portal" class="text-decoration-none fw-semibold small" style="color: #475569;" x-text="t('nav_portal')">Portal Inquilino</a>
                    <a href="#portfolio" class="text-decoration-none fw-semibold small" style="color: #475569;" x-text="t('nav_properties')">Inmuebles</a>
                    <a href="#platform" class="text-decoration-none fw-semibold small" style="color: #475569;" x-text="t('nav_benefits')">Beneficios</a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#contactModal" class="text-decoration-none fw-semibold small" style="color: #475569;" x-text="t('nav_contact')">Contacto</a>
                </div>

                <!-- Right Action Controls -->
                <div class="d-flex align-items-center gap-3">
                    <!-- Quick Tenant Token Access in Navbar -->
                    <button type="button" class="btn btn-sm btn-outline-dark fw-bold rounded-pill px-3 py-1.5 d-none d-md-inline-flex align-items-center gap-1.5" data-bs-toggle="modal" data-bs-target="#tenantAccessModal">
                        <i class="fa-solid fa-key text-indigo-600"></i>
                        <span x-text="t('nav_tenant_token_btn_short')">Mi Portal</span>
                    </button>

                    <!-- Bilingual Language Switcher -->
                    <div class="lang-toggle-btn" @click="toggleLanguage()" role="button" :title="lang === 'es' ? 'Switch to English' : 'Cambiar a Español'">
                        <span class="lang-option" :class="{ 'active': lang === 'es' }">ES</span>
                        <span class="lang-option" :class="{ 'active': lang === 'en' }">EN</span>
                    </div>

                    <!-- Auth Controls (Discreet for Property Owners / Staff) -->
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-corp-primary text-sm py-2 px-3">
                                <i class="fa-solid fa-gauge-high"></i>
                                <span x-text="t('btn_dashboard')">Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-muted text-xs p-1" title="Acceso para propietarios y administradores">
                                <i class="fa-solid fa-user-tie me-1"></i><span x-text="t('btn_landlord_login')">Propietarios</span>
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section: Modern 2D Enterprise Split-Screen -->
    <header id="hero" class="hero-mesh py-5 border-bottom position-relative overflow-hidden">
        <!-- Blueprint subtle 2D grid line overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100 pointer-events-none" style="opacity: 0.25; background-image: linear-gradient(to right, rgba(255, 255, 255, 0.05) 1px, transparent 1px), linear-gradient(to bottom, rgba(255, 255, 255, 0.05) 1px, transparent 1px); background-size: 72px 72px;"></div>

        <div class="container py-4 py-lg-5 position-relative" style="z-index: 2;">
            <div class="row align-items-center g-4 g-xl-5">
                <!-- Left Column: Value Prop & Direct Access Form -->
                <div class="col-lg-6 text-start">
                    <!-- Secure Connection 2D Badge (Hidden on mobile) -->
                    <div class="py-1.5 px-3 rounded-pill border d-none d-lg-inline-flex align-items-center gap-2 mb-3 shadow-2xs" style="background: rgba(15, 23, 42, 0.85); border-color: rgba(99, 102, 241, 0.4) !important;">
                        <span class="live-dot"></span>
                        <span class="small fw-bold text-uppercase tracking-wider" style="color: #cbd5e1; font-size: 0.78rem;" x-text="t('live_db_connected')">
                            Portal del Inquilino · Conexión Segura
                        </span>
                    </div>

                    <!-- 2D High-Impact Headline with single h1 for SEO (Hidden on mobile) -->
                    <h1 class="heading-font fw-extrabold text-white mb-3 d-none d-lg-block" style="font-size: clamp(2.1rem, 3.8vw, 3.1rem); letter-spacing: -0.035em; line-height: 1.15;">
                        <span x-text="t('hero_title_1')">Tu Hogar en Línea, Pagos y Soporte</span><br>
                        <span style="background: linear-gradient(135deg, #a5b4fc 0%, #38bdf8 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;" x-text="t('hero_title_2')">Sin Contraseñas ni Complicaciones.</span>
                    </h1>

                    <!-- Subtitle (Hidden on mobile) -->
                    <p class="mb-4 text-slate-300 d-none d-lg-block" style="font-size: 1.05rem; line-height: 1.65; color: #cbd5e1;" x-text="t('hero_subtitle')">
                        Consulta tu estado de cuenta, descarga tus contratos oficiales, revisa tus recibos y solicita mantenimiento directamente con tu enlace seguro y confidencial.
                    </p>

                    <!-- Instant Tenant Access Input Box in Hero (Login with Tenant ID) -->
                    <div class="card border-0 mb-4 p-3 p-md-3.5 text-start" style="max-width: 540px; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.18) !important; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="d-flex align-items-center gap-2 text-white">
                                <i class="fa-solid fa-id-card text-indigo-400"></i>
                                <span class="fw-bold small text-uppercase tracking-wider" style="font-size: 0.78rem;" x-text="t('hero_token_label')">Ingreso al Portal con tu ID de Inquilino</span>
                            </div>
                            <span class="badge rounded-pill text-emerald-300" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.35); font-size: 0.68rem;">
                                <i class="fa-solid fa-lock me-1"></i>SSL SHA-256
                            </span>
                        </div>
                        <form @submit.prevent="accessTenantPortal()" class="d-flex flex-column flex-sm-row gap-2">
                            <input type="text"
                                   x-model="tenantTokenInput"
                                   class="form-control font-monospace py-2.5 px-3 border-0 bg-white"
                                   style="border-radius: 10px; font-size: 0.95rem;"
                                   required
                                   :placeholder="t('modal_token_placeholder')">
                            <button type="submit" class="btn-corp-primary py-2.5 px-4 text-nowrap" style="border-radius: 10px;">
                                <i class="fa-solid fa-arrow-right-to-bracket me-1"></i>
                                <span x-text="t('modal_token_submit')">Ingresar</span>
                            </button>
                        </form>
                    </div>

                    <!-- Secondary CTAs -->
                    <div class="d-flex flex-wrap gap-2.5">
                        <a href="#portal" class="btn py-2 px-3.5 fs-6 fw-semibold rounded-3 text-white border transition shadow-2xs d-inline-flex align-items-center gap-2" style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border-color: rgba(255, 255, 255, 0.25) !important;">
                            <i class="fa-solid fa-circle-question text-indigo-300"></i>
                            <span x-text="t('hero_cta_benefits')">Beneficios para Inquilinos</span>
                        </a>
                        <a href="#portfolio" class="btn py-2 px-3.5 fs-6 fw-semibold rounded-3 text-white border transition shadow-2xs d-inline-flex align-items-center gap-2" style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(10px); border-color: rgba(255, 255, 255, 0.2) !important;">
                            <i class="fa-solid fa-building text-emerald-300"></i>
                            <span x-text="t('hero_cta_explore')">Explorar Propiedades Disponibles</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Interactive 2D SaaS Window Mockup & Live Suite Preview -->
                <div class="col-lg-6">
                    <div class="card p-0 overflow-hidden text-start" style="background: #0f172a; border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 18px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);">
                        <!-- 2D Window Titlebar -->
                        <div class="d-flex align-items-center justify-content-between px-3.5 py-2.5 border-bottom" style="background: #1e293b; border-color: rgba(255, 255, 255, 0.1) !important;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle" style="width: 10px; height: 10px; background: #ef4444; display: inline-block;"></span>
                                <span class="rounded-circle" style="width: 10px; height: 10px; background: #f59e0b; display: inline-block;"></span>
                                <span class="rounded-circle" style="width: 10px; height: 10px; background: #10b981; display: inline-block;"></span>
                                <span class="ms-2 font-monospace text-slate-300 fw-semibold" style="font-size: 0.76rem;">
                                    nolascorent.com/portal · Enterprise Suite
                                </span>
                            </div>
                            <span class="badge rounded-pill text-white fw-semibold" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.4); font-size: 0.68rem;">
                                <i class="fa-solid fa-circle-check text-emerald-400 me-1"></i>ACTIVO
                            </span>
                        </div>

                        <!-- 2D Dashboard Window Body -->
                        <div class="p-3.5 p-md-4" style="background: #090d16;">
                            <!-- 2D 4-Grid Live Metrics -->
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="p-2.5 rounded-3 border" style="background: #111827; border-color: rgba(255, 255, 255, 0.08) !important;">
                                        <div class="text-slate-400 small mb-1" style="font-size: 0.72rem;">Tasa de Ocupación</div>
                                        <div class="d-flex align-items-baseline gap-1.5">
                                            <span class="heading-font fw-bold text-white fs-5">{{ $stats['occupancy_rate'] ?? 94 }}%</span>
                                            <span class="text-emerald-400 small" style="font-size: 0.72rem;"><i class="fa-solid fa-arrow-trend-up"></i> +4.2%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2.5 rounded-3 border" style="background: #111827; border-color: rgba(255, 255, 255, 0.08) !important;">
                                        <div class="text-slate-400 small mb-1" style="font-size: 0.72rem;">Inmuebles Activos</div>
                                        <div class="d-flex align-items-baseline gap-1.5">
                                            <span class="heading-font fw-bold text-white fs-5">{{ $stats['total_properties'] ?? 12 }}</span>
                                            <span class="text-indigo-400 small" style="font-size: 0.72rem;">unidades</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2.5 rounded-3 border" style="background: #111827; border-color: rgba(255, 255, 255, 0.08) !important;">
                                        <div class="text-slate-400 small mb-1" style="font-size: 0.72rem;">Contratos Vigentes</div>
                                        <div class="d-flex align-items-baseline gap-1.5">
                                            <span class="heading-font fw-bold text-emerald-400 fs-5">{{ $stats['active_leases'] ?? 9 }}</span>
                                            <span class="text-slate-400 small" style="font-size: 0.72rem;">al día</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2.5 rounded-3 border" style="background: #111827; border-color: rgba(255, 255, 255, 0.08) !important;">
                                        <div class="text-slate-400 small mb-1" style="font-size: 0.72rem;">Recibos con QR</div>
                                        <div class="d-flex align-items-baseline gap-1.5">
                                            <span class="heading-font fw-bold text-white fs-5">100%</span>
                                            <span class="text-emerald-400 small" style="font-size: 0.72rem;"><i class="fa-solid fa-qrcode"></i> Oficial</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2D Real Apartment Visual Showcase in Live Suite -->
                            <div class="position-relative rounded-3 overflow-hidden mb-3 border shadow-2xs" style="height: 160px; border-color: rgba(255, 255, 255, 0.14) !important;">
                                <img src="/images/modern_luxury_apartment.jpg" alt="Apartamento de Lujo Nolascorent" class="w-100 h-100 object-fit-cover" loading="eager">
                                <div class="position-absolute bottom-0 start-0 w-100 p-2.5 d-flex justify-content-between align-items-center" style="background: linear-gradient(180deg, transparent 0%, rgba(9, 13, 22, 0.9) 100%);">
                                    <div class="d-flex align-items-center gap-1.5">
                                        <span class="badge rounded-pill text-white fw-bold" style="background: #4f46e5; font-size: 0.65rem;">EN CARTERA</span>
                                        <span class="text-white small fw-bold" style="font-size: 0.78rem;">Torre Diamante Penthouse 4B</span>
                                    </div>
                                    <span class="badge rounded-pill text-emerald-300" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.4); font-size: 0.68rem;">
                                        $2,200.00 / mes
                                    </span>
                                </div>
                            </div>

                            <!-- 2D Interactive Sample Billing / Receipt Card -->
                            <div class="p-3 rounded-3 border mb-3" style="background: #131d31; border-color: rgba(99, 102, 241, 0.35) !important;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-2 d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; background: #4f46e5; font-size: 0.82rem;">
                                            <i class="fa-solid fa-file-invoice-dollar"></i>
                                        </div>
                                        <div>
                                            <div class="text-white small fw-bold" style="font-size: 0.82rem;">Recibo de Pago Bilingüe / Receipt</div>
                                            <div class="text-slate-400 font-monospace" style="font-size: 0.7rem;">REC-000492 · Hash SHA-256 Verificado</div>
                                        </div>
                                    </div>
                                    <span class="badge rounded-pill text-emerald-300" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.35); font-size: 0.7rem;">
                                        <i class="fa-solid fa-check me-1"></i>PAGADO / PAID
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color: rgba(255, 255, 255, 0.08) !important; font-size: 0.78rem;">
                                    <span class="text-slate-400">Canon Mensual Aplicado</span>
                                    <span class="fw-bold text-white">$1,250.00 USD</span>
                                </div>
                            </div>

                            <!-- 2D Capability Highlights strip -->
                            <div class="d-flex flex-wrap align-items-center justify-content-between text-slate-400 small pt-1" style="font-size: 0.74rem;">
                                <span class="d-inline-flex align-items-center gap-1.5">
                                    <i class="fa-solid fa-bell text-indigo-400"></i> Recordatorios Bilingües EN/ES
                                </span>
                                <span class="d-inline-flex align-items-center gap-1.5">
                                    <i class="fa-solid fa-screwdriver-wrench text-amber-400"></i> Solicitudes de Mantenimiento
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Tenant Portal Showcase: Core Experience First -->
    <section id="portal" class="py-5 bg-white border-bottom">
        <div class="container py-4">
            <div class="text-center max-w-3xl mx-auto mb-5">
                <span class="corp-badge corp-badge-success mb-3" x-text="t('portal_badge')">EXPERIENCIA PARA INQUILINOS</span>
                <h2 class="heading-font fw-bold fs-1 text-dark mb-3" style="letter-spacing: -0.03em;" x-text="t('portal_title_1')">
                    Portal de Autoservicio del Inquilino
                </h2>
                <p class="text-muted fs-6 mb-0" x-text="t('portal_desc')">
                    Todo lo que necesitas para tu arrendamiento en un solo lugar: consulta tu contrato oficial, revisa tus fechas de pago sin sorpresas de mora y solicita soporte de mantenimiento en segundos sin necesidad de recordar contraseñas.
                </p>
            </div>

            <!-- Feature Pillar Cards Grid -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-light border h-100 d-flex flex-column transition hover-lift">
                        <div class="p-3 rounded-3 bg-white text-indigo-600 shadow-xs mb-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fa-solid fa-file-invoice-dollar fs-5"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('portal_feat_1_title')">Historial de Pagos y Recibos</h4>
                        <p class="small text-muted mb-0" x-text="t('portal_feat_1_desc')">
                            Descarga comprobantes de pago emitidos al instante con registro formal y desglose de montos.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-light border h-100 d-flex flex-column transition hover-lift">
                        <div class="p-3 rounded-3 bg-white text-emerald-600 shadow-xs mb-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fa-solid fa-calendar-check fs-5"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('portal_feat_2_title')">Transparencia en Fechas y Fechas Límite</h4>
                        <p class="small text-muted mb-0" x-text="t('portal_feat_2_desc')">
                            Conoce tus días de gracia exactos y la política de tu contrato sin cobros ocultos ni sorpresas.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-light border h-100 d-flex flex-column transition hover-lift">
                        <div class="p-3 rounded-3 bg-white text-purple-600 shadow-xs mb-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fa-solid fa-wrench fs-5"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('portal_feat_3_title')">Mantenimiento y Reparaciones 24/7</h4>
                        <p class="small text-muted mb-0" x-text="t('portal_feat_3_desc')">
                            Reporta cualquier daño o problema en tu vivienda con seguimiento del estado de reparación en tiempo real.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Direct Quick Action Banner -->
            <div class="p-4 rounded-4 border shadow-sm text-center" style="background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 100%);">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 max-w-4xl mx-auto">
                    <div class="text-md-start">
                        <h5 class="fw-bold text-dark mb-1" x-text="t('tenant_action_title')">¿Ya eres inquilino en alguna de nuestras propiedades?</h5>
                        <p class="small text-muted mb-0" x-text="t('tenant_action_subtitle')">Ingresa con tu ID de inquilino para ver tu vivienda, contrato y balance actual.</p>
                    </div>
                    <button type="button" class="btn-corp-primary py-2.5 px-4 text-nowrap shadow-sm" data-bs-toggle="modal" data-bs-target="#tenantAccessModal">
                        <i class="fa-solid fa-id-card me-2"></i>
                        <span x-text="t('nav_tenant_token_btn')">Ingresar al Portal con tu ID</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Property Portfolio Section (Real Database Records & Live Filters) -->
    <section id="portfolio" class="py-5" style="background-color: #f8fafc;">
        <div class="container py-4">
            <!-- Section Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-4 gap-3">
                <div>
                    <span class="corp-badge corp-badge-primary mb-2" x-text="t('portfolio_badge')">CATÁLOGO REAL DISPONIBLE</span>
                    <h2 class="heading-font fw-bold fs-2 text-dark mb-1" x-text="t('portfolio_title')">
                        Encuentra tu Próximo Hogar
                    </h2>
                    <p class="text-muted mb-0" x-text="t('portfolio_desc')">
                        Explora apartamentos, casas y oficinas disponibles para arrendar con contratos transparentes.
                    </p>
                </div>
                <div class="badge bg-white text-dark border p-2 px-3 rounded-pill fw-semibold shadow-xs">
                    <i class="fa-solid fa-database text-indigo-600 me-2"></i>
                    <span>{{ $properties->count() }} <span x-text="t('units_registered')">unidades registradas</span></span>
                </div>
            </div>

            <!-- Dynamic Interactive Filter Bar -->
            <div class="p-4 bg-white rounded-4 border shadow-sm mb-5">
                <div class="row g-3 align-items-end">
                    <!-- City Filter (from real DB) -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted text-uppercase tracking-wider" x-text="t('filter_city')">Ciudad</label>
                        <select class="form-select select2-city" x-model="filters.city" @change="applyFilters()">
                            <option value="" x-text="t('filter_all_cities')">Todas las ciudades</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city }}">{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Property Type Filter (from real DB) -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted text-uppercase tracking-wider" x-text="t('filter_type')">Tipo de Inmueble</label>
                        <select class="form-select select2-type" x-model="filters.type" @change="applyFilters()">
                            <option value="" x-text="t('filter_all_types')">Todos los tipos</option>
                            @foreach ($propertyTypes as $type)
                                <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted text-uppercase tracking-wider" x-text="t('filter_status')">Estado</label>
                        <select class="form-select" x-model="filters.status" @change="applyFilters()" style="border-radius: 10px;">
                            <option value="" x-text="t('filter_all_statuses')">Cualquiera</option>
                            <option value="available" x-text="t('status_available')">Disponible</option>
                            <option value="occupied" x-text="t('status_occupied')">Ocupado</option>
                        </select>
                    </div>

                    <!-- Reset / Search Action -->
                    <div class="col-md-3">
                        <button class="btn-corp-secondary w-100" @click="resetFilters()">
                            <i class="fa-solid fa-arrow-rotate-left"></i>
                            <span x-text="t('filter_reset')">Limpiar Filtros</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Properties Cards Grid (Looping REAL Database Collection) -->
            <div class="row g-4" id="properties-grid">
                @forelse ($properties as $index => $property)
                    @php
                        $activeLease = $property->leases->first();
                        $isOccupiedOrRented = $property->status === 'occupied' || ($activeLease && $activeLease->tenant);
                    @endphp
                    <div class="col-lg-4 col-md-6 property-item"
                         data-city="{{ $property->city }}"
                         data-type="{{ $property->property_type }}"
                         data-status="{{ $property->status }}"
                         x-show="matchesFilter('{{ $property->city }}', '{{ $property->property_type }}', '{{ $property->status }}')"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">
                        <div class="property-card h-100 d-flex flex-column">
                            <!-- Image Header (Real Image from Storage or Vector Fallback, No Demo Images) -->
                            <div class="card-img-wrap position-relative bg-slate-900" style="height: 220px; overflow: hidden;">
                                @if($property->image_path)
                                    <img src="{{ $property->image_url }}" alt="{{ $property->name }}" loading="lazy" class="w-100 h-100 object-fit-cover">
                                @else
                                    <!-- Architectural Vector Fallback (No Demo Stock Images) -->
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 text-center bg-linear-to-br from-slate-800 via-slate-900 to-indigo-950 text-white">
                                        <div class="w-12 h-12 rounded-full bg-white bg-opacity-10 d-flex align-items-center justify-content-center mb-2">
                                            <i class="fa-solid fa-city text-indigo-300 fs-4"></i>
                                        </div>
                                        <div class="heading-font fw-bold small text-truncate w-100 px-2 mb-0">{{ $property->name }}</div>
                                        <div class="text-slate-400" style="font-size: 0.72rem;">{{ ucfirst($property->property_type) }} · Nolascorent</div>
                                    </div>
                                @endif

                                <div class="position-absolute top-3 start-3">
                                    <span class="badge py-2 px-3 fw-bold rounded-pill text-uppercase shadow-xs"
                                          style="{{ !$isOccupiedOrRented ? 'background: #10b981; color: white;' : 'background: #334155; color: white;' }}">
                                        @if(!$isOccupiedOrRented)
                                            <i class="fa-solid fa-check-circle me-1"></i> <span x-text="t('status_available')">Disponible</span>
                                        @else
                                            <i class="fa-solid fa-lock me-1"></i> <span x-text="t('status_occupied_or_rented')">Ocupada / Rentada</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="position-absolute top-3 end-3">
                                    <span class="badge bg-dark bg-opacity-75 text-white py-2 px-3 rounded-pill fw-semibold shadow-xs">
                                        {{ ucfirst($property->property_type) }}
                                    </span>
                                </div>
                                <div class="position-absolute bottom-3 start-3 end-3 p-2 rounded-2" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(8px);">
                                    <div class="d-flex justify-content-between align-items-center text-white">
                                        <div class="small fw-semibold"><i class="fa-solid fa-location-dot me-1 text-indigo-400"></i> {{ $property->city }}, {{ $property->state }}</div>
                                        <div class="fw-bold heading-font">${{ number_format($property->monthly_rent, 2) }}<span class="small fw-normal text-slate-300">/mo</span></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <h3 class="heading-font fw-bold fs-5 text-dark mb-2 text-truncate" title="{{ $property->name }}">
                                    {{ $property->name }}
                                </h3>
                                <p class="text-muted small mb-3 text-truncate-2" style="min-height: 2.6rem;">
                                    {{ $property->description ?: 'Unidad residencial de alto estándar con mantenimiento gestionado.' }}
                                </p>

                                <div class="d-flex align-items-center justify-content-between p-2 px-3 bg-light rounded-3 border mb-3 small text-muted">
                                    <span><i class="fa-solid fa-bed text-indigo-600 me-1"></i> {{ $property->bedrooms }} <span x-text="t('beds_short')">Hab</span></span>
                                    <span>•</span>
                                    <span><i class="fa-solid fa-bath text-indigo-600 me-1"></i> {{ $property->bathrooms }} <span x-text="t('baths_short')">Baños</span></span>
                                    <span>•</span>
                                    <span><i class="fa-solid fa-hashtag text-indigo-600 me-1"></i> ID #{{ $property->id }}</span>
                                </div>

                                <!-- Current Lease and Contact Availability status from DB -->
                                @if ($isOccupiedOrRented)
                                    <div class="p-2 px-3 rounded-3 mb-3 small" style="background: #f1f5f9; border-left: 3px solid #64748b;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fa-solid fa-lock text-slate-500 me-1"></i>
                                                @if($activeLease && $activeLease->tenant)
                                                    <span class="text-muted" x-text="t('tenant_label')">Inquilino:</span>
                                                    <strong class="text-dark">{{ $activeLease->tenant->first_name }} {{ substr($activeLease->tenant->last_name, 0, 1) }}.</strong>
                                                @else
                                                    <strong class="text-slate-700" x-text="t('status_occupied_or_rented')">Ocupada / Rentada</strong>
                                                @endif
                                            </div>
                                            <span class="badge bg-slate-200 text-slate-600 fw-normal" style="font-size: 0.68rem;" x-text="t('badge_contact_disabled')">Sin Formulario</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="p-2 px-3 rounded-3 mb-3 small" style="background: #ecfdf5; border-left: 3px solid #10b981;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fa-solid fa-key text-emerald-600 me-1"></i>
                                                <span class="text-emerald-700 fw-semibold" x-text="t('ready_to_lease')">Listo para arrendar</span>
                                            </div>
                                            <span class="badge bg-emerald-100 text-emerald-800 fw-normal" style="font-size: 0.68rem;" x-text="t('badge_contact_active')">Contacto Habilitado</span>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-auto pt-2">
                                    <button class="btn btn-outline-dark w-100 py-2 rounded-3 fw-semibold small"
                                            @click="showPropertyModal({{ json_encode($property) }})">
                                        <i class="fa-solid fa-circle-info me-1"></i>
                                        <span x-text="t('view_property_details')">Ver Información Completa</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="p-5 bg-white rounded-4 border text-muted">
                            <i class="fa-solid fa-folder-open fa-3x mb-3 text-secondary"></i>
                            <h5 x-text="t('no_properties_found')">No se encontraron propiedades en la base de datos.</h5>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Tenant Experience Features Grid -->
    <section id="platform" class="py-5" style="background: linear-gradient(180deg, #f8fafc 0%, #f0f4ff 100%);">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="corp-badge corp-badge-primary mb-3" x-text="t('features_badge')">VENTAJAS PARA EL INQUILINO</span>
                <h2 class="heading-font fw-bold text-dark mb-2" style="font-size: clamp(1.5rem, 3vw, 2.25rem);" x-text="t('features_title')">
                    Una Experiencia de Arrendamiento Moderna
                </h2>
                <p class="text-muted mx-auto" style="max-width: 560px;" x-text="t('features_subtitle')">
                    Diseñado para que vivir en tu hogar en arriendo sea simple, transparente y sin estrés.
                </p>
            </div>

            <div class="row g-4">
                @php
                    $features = [
                        ['icon'=>'fa-id-badge','grad'=>'135deg, #eef2ff, #e0e7ff','iconColor'=>'#4f46e5','title'=>"t('feat_1_title')",'desc'=>"t('feat_1_desc')"],
                        ['icon'=>'fa-file-pdf','grad'=>'135deg, #f0fdf4, #dcfce7','iconColor'=>'#059669','title'=>"t('feat_2_title')",'desc'=>"t('feat_2_desc')"],
                        ['icon'=>'fa-screwdriver-wrench','grad'=>'135deg, #faf5ff, #ede9fe','iconColor'=>'#7c3aed','title'=>"t('feat_3_title')",'desc'=>"t('feat_3_desc')"],
                        ['icon'=>'fa-bell','grad'=>'135deg, #fffbeb, #fef3c7','iconColor'=>'#d97706','title'=>"t('feat_4_title')",'desc'=>"t('feat_4_desc')"],
                        ['icon'=>'fa-chart-line','grad'=>'135deg, #ecfeff, #cffafe','iconColor'=>'#0891b2','title'=>"t('feat_5_title')",'desc'=>"t('feat_5_desc')"],
                        ['icon'=>'fa-mobile-screen-button','grad'=>'135deg, #fff1f2, #ffe4e6','iconColor'=>'#e11d48','title'=>"t('feat_6_title')",'desc'=>"t('feat_6_desc')"],
                    ];
                @endphp

                @foreach($features as $i => $feat)
                    <div class="col-lg-4 col-md-6 feat-card-col" style="opacity: 0; transform: translateY(24px); transition: opacity 0.5s ease {{ $i * 0.08 }}s, transform 0.5s ease {{ $i * 0.08 }}s;">
                        <div class="h-100 p-4 rounded-4" style="background: #ffffff; border: 1px solid #e8edf5; box-shadow: 0 4px 20px rgba(15,23,42,0.05); transition: all 0.3s ease; cursor: default;"
                             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 36px rgba(15,23,42,0.1)'; this.style.borderColor='#c7d2fe';"
                             onmouseout="this.style.transform=''; this.style.boxShadow='0 4px 20px rgba(15,23,42,0.05)'; this.style.borderColor='#e8edf5';">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3" style="width: 48px; height: 48px; background: linear-gradient({{ $feat['grad'] }});">
                                <i class="fa-solid {{ $feat['icon'] }}" style="color: {{ $feat['iconColor'] }}; font-size: 1.15rem;"></i>
                            </div>
                            <h4 class="fw-bold mb-2" style="font-size: 1rem; color: #0f172a;" x-text="{{ $feat['title'] }}"></h4>
                            <p class="small mb-0" style="color: #64748b; line-height: 1.6;" x-text="{{ $feat['desc'] }}"></p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Tenant Dedicated CTA Banner -->
    <section class="py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #090d16 0%, #0f172a 50%, #1e1b4b 100%); color: #ffffff;">
        <!-- Ambient Orbs -->
        <div class="position-absolute" style="top: -80px; right: 5%; width: 350px; height: 350px; background: rgba(79,70,229,0.25); filter: blur(80px); border-radius: 50%; pointer-events: none;"></div>
        <div class="position-absolute" style="bottom: -60px; left: 5%; width: 280px; height: 280px; background: rgba(16,185,129,0.15); filter: blur(70px); border-radius: 50%; pointer-events: none;"></div>

        <div class="container py-4 text-center position-relative" style="z-index: 2;">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill mb-4" style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.15); font-size: 0.75rem;">
                <span class="live-dot"></span>
                <span class="fw-bold tracking-wider text-uppercase">Portal Activo y Disponible</span>
            </div>
            <h2 class="heading-font fw-bold mb-3" style="font-size: clamp(1.6rem, 4vw, 2.5rem); letter-spacing: -0.02em;" x-text="t('cta_banner_title')">
                ¿Listo para acceder a tu información de arrendamiento?
            </h2>
            <p class="mb-4 mx-auto" style="color: #94a3b8; font-size: 1.05rem; max-width: 560px; line-height: 1.65;" x-text="t('cta_banner_desc')">
                Ingresa con tu ID de inquilino para consultar recibos, contrato y reportar mantenimiento.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <button type="button"
                        class="btn text-white fw-bold rounded-3 px-4 py-3 d-inline-flex align-items-center gap-2"
                        style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); border: 1px solid rgba(255,255,255,0.2); box-shadow: 0 6px 24px rgba(79,70,229,0.45); font-size: 0.95rem; transition: all 0.2s;"
                        data-bs-toggle="modal" data-bs-target="#tenantAccessModal"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 30px rgba(79,70,229,0.55)'"
                        onmouseout="this.style.transform=''; this.style.boxShadow='0 6px 24px rgba(79,70,229,0.45)'">
                    <i class="fa-solid fa-key"></i>
                    <span x-text="t('nav_tenant_token_btn')">Ingresar al Portal</span>
                </button>
                <a href="#portfolio"
                   class="btn fw-bold rounded-3 px-4 py-3 text-white d-inline-flex align-items-center gap-2"
                   style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(10px); font-size: 0.95rem; transition: all 0.2s;"
                   onmouseover="this.style.background='rgba(255,255,255,0.15)'"
                   onmouseout="this.style.background='rgba(255,255,255,0.08)'">
                    <i class="fa-solid fa-building"></i>
                    <span x-text="t('hero_cta_explore')">Ver Inmuebles</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Corporate Footer -->
    <footer class="mb-5 pb-4 mb-lg-0 pb-lg-0" style="background: #0f172a; color: #ffffff;">
        <div class="container py-5">
            <div class="row g-4 justify-content-between mb-4">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center mb-3">
                        <span class="heading-font fw-bold" style="font-size: 1.4rem; color: #ffffff;">Nolasco<span style="color: #818cf8;">rent</span></span>
                    </div>
                    <p class="small mb-4" style="color: #ffffff; max-width: 440px; line-height: 1.7;" x-text="t('footer_desc')">
                        Infraestructura de arrendamiento con portal seguro para inquilinos, contratos digitales verificados y atención directa de incidencias.
                    </p>
                    <div class="d-flex align-items-center gap-2">
                        <div class="lang-toggle-btn footer-lang-toggle" @click="toggleLanguage()" role="button" :title="lang === 'es' ? 'Switch to English' : 'Cambiar a Español'">
                            <span class="lang-option" :class="{ 'active': lang === 'es' }">Español</span>
                            <span class="lang-option" :class="{ 'active': lang === 'en' }">English</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h6 class="fw-bold mb-3 text-uppercase small" style="color: #ffffff; letter-spacing: 0.06em;" x-text="t('footer_col_platform')">Portal & Servicios</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="#portfolio" class="text-decoration-none" style="color: #ffffff; transition: color 0.2s;" onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='#ffffff'" x-text="t('nav_properties')">Inmuebles</a></li>
                        <li><a href="#portal" class="text-decoration-none" style="color: #ffffff; transition: color 0.2s;" onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='#ffffff'" x-text="t('nav_portal')">Portal Inquilino</a></li>
                        <li><a href="#platform" class="text-decoration-none" style="color: #ffffff; transition: color 0.2s;" onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='#ffffff'" x-text="t('nav_benefits')">Beneficios</a></li>
                        <li><a href="{{ route('login') }}" class="text-decoration-none" style="color: #ffffff; transition: color 0.2s;" onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='#ffffff'" x-text="t('btn_login')">Iniciar Sesión</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2" style="border-top: 1px solid rgba(255,255,255,0.15); font-size: 0.78rem;">
                <div class="d-flex flex-wrap align-items-center gap-2" style="color: #ffffff;">
                    <span>&copy; {{ date('Y') }} Nolascorent.</span>
                    <span style="color: rgba(255,255,255,0.4);">·</span>
                    <span><i class="fa-solid fa-shield-halved me-1" style="color: #10b981;"></i>Plataforma Segura</span>
                    <span style="color: rgba(255,255,255,0.4);">·</span>
                    <span>Powered by <a href="https://www.hamstersoftware.com/" target="_blank" rel="noopener noreferrer" style="color: #818cf8; text-decoration: none; font-weight: 600;">Hamster Software</a></span>
                </div>
                <a href="#" class="text-decoration-none" style="color: #ffffff; transition: color 0.2s;" data-bs-toggle="modal" data-bs-target="#contactModal"
                   onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='#ffffff'" x-text="t('nav_contact')">Contacto</a>
            </div>
        </div>
    </footer>

    <!-- Mobile App-Style Fixed Bottom Dock for Landing Page -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-slate-900/95 backdrop-blur-md border-t border-slate-800 text-white shadow-2xl transition-all"
         style="background: rgba(15, 23, 42, 0.96); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border-color: rgba(255, 255, 255, 0.12) !important; padding-bottom: env(safe-area-inset-bottom, 6px);"
         aria-label="Navegación Móvil Landing">
        <div class="grid grid-cols-6 h-16 items-center px-1" style="display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); height: 62px; align-items: center; width: 100%;">
            <!-- 1. Inicio -->
            <a href="#hero"
               class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative text-slate-400 hover:text-slate-200"
               style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; min-width: 0;">
                <i class="fa-solid fa-house mb-0.5 text-slate-400" style="font-size: 1.1rem;"></i>
                <span class="text-[10px] text-slate-400 tracking-tight leading-tight truncate w-full text-center px-0.5" style="font-size: 10px;" x-text="lang === 'es' ? 'Inicio' : 'Home'">Inicio</span>
            </a>

            <!-- 2. Mi Portal -->
            <a href="#portal"
               class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative text-white font-bold"
               style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; min-width: 0;">
                <i class="fa-solid fa-key mb-0.5 text-emerald-400" style="font-size: 1.1rem;"></i>
                <span class="text-[10px] text-white font-bold tracking-tight leading-tight truncate w-full text-center px-0.5" style="font-size: 10px;" x-text="lang === 'es' ? 'Mi Portal' : 'Portal'">Mi Portal</span>
            </a>

            <!-- 3. Inmuebles -->
            <a href="#portfolio"
               class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative text-slate-400 hover:text-slate-200"
               style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; min-width: 0;">
                <i class="fa-solid fa-building mb-0.5 text-slate-400" style="font-size: 1.1rem;"></i>
                <span class="text-[10px] text-slate-400 tracking-tight leading-tight truncate w-full text-center px-0.5" style="font-size: 10px;" x-text="lang === 'es' ? 'Inmuebles' : 'Homes'">Inmuebles</span>
            </a>

            <!-- 4. Beneficios -->
            <a href="#platform"
               class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative text-slate-400 hover:text-slate-200"
               style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; min-width: 0;">
                <i class="fa-solid fa-shield-halved mb-0.5 text-slate-400" style="font-size: 1.1rem;"></i>
                <span class="text-[10px] text-slate-400 tracking-tight leading-tight truncate w-full text-center px-0.5" style="font-size: 10px;" x-text="lang === 'es' ? 'Beneficios' : 'Benefits'">Beneficios</span>
            </a>

            <!-- 5. Contacto -->
            <a href="#"
               data-bs-toggle="modal" data-bs-target="#contactModal"
               class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative text-slate-400 hover:text-slate-200"
               style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; min-width: 0;">
                <i class="fa-solid fa-envelope mb-0.5 text-slate-400" style="font-size: 1.1rem;"></i>
                <span class="text-[10px] text-slate-400 tracking-tight leading-tight truncate w-full text-center px-0.5" style="font-size: 10px;" x-text="lang === 'es' ? 'Contacto' : 'Contact'">Contacto</span>
            </a>

            <!-- 6. Gestor / Dashboard -->
            @auth
                <a href="{{ route('dashboard') }}"
                   class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative text-indigo-400 font-bold"
                   style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; min-width: 0;">
                    <i class="fa-solid fa-gauge-high mb-0.5 text-indigo-400" style="font-size: 1.1rem;"></i>
                    <span class="text-[10px] text-indigo-400 font-bold tracking-tight leading-tight truncate w-full text-center px-0.5" style="font-size: 10px;">Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative text-slate-400 hover:text-slate-200"
                   style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; min-width: 0;">
                    <i class="fa-solid fa-user-tie mb-0.5 text-slate-400" style="font-size: 1.1rem;"></i>
                    <span class="text-[10px] text-slate-400 tracking-tight leading-tight truncate w-full text-center px-0.5" style="font-size: 10px;" x-text="lang === 'es' ? 'Gestor' : 'Landlord'">Gestor</span>
                </a>
            @endauth
        </div>
    </nav>

    <!-- Property Detail Modal -->
    <div class="modal fade" id="propertyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-xl overflow-hidden">
                <div class="modal-header bg-dark text-white border-0 py-3">
                    <h5 class="modal-title heading-font fw-bold" id="modal-prop-title">Ficha de la Propiedad</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div id="modal-prop-img-wrap" class="rounded-3 w-100 shadow-sm overflow-hidden position-relative bg-slate-900" style="height: 240px;">
                                <img id="modal-prop-img" src="" class="w-100 h-100 object-fit-cover" alt="Property" style="display: none;">
                                <div id="modal-prop-fallback" class="w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 text-center bg-linear-to-br from-slate-800 to-indigo-950 text-white">
                                    <div class="w-12 h-12 rounded-full bg-white bg-opacity-10 d-flex align-items-center justify-content-center mb-2">
                                        <i class="fa-solid fa-city text-indigo-300 fs-4"></i>
                                    </div>
                                    <span class="heading-font fw-bold small mb-1" id="modal-fallback-name">Propiedad</span>
                                    <span class="text-slate-400 small" style="font-size: 0.72rem;">Catálogo Oficial Nolascorent</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="badge bg-indigo-50 text-indigo-700 border border-indigo-200 mb-2" id="modal-prop-badge">Tipo</div>
                            <h4 class="fw-bold heading-font text-dark mb-2" id="modal-prop-name">Nombre</h4>
                            <p class="text-muted small mb-3" id="modal-prop-address"><i class="fa-solid fa-location-dot me-1 text-indigo-600"></i> Dirección</p>
                            
                            <div class="p-3 bg-light rounded-3 border mb-3">
                                <div class="row text-center">
                                    <div class="col-4 border-end">
                                        <div class="small text-muted" x-text="t('modal_rent')">Renta</div>
                                        <strong class="text-indigo-600 fs-5" id="modal-prop-rent">$0</strong>
                                    </div>
                                    <div class="col-4 border-end">
                                        <div class="small text-muted" x-text="t('beds_short')">Habitaciones</div>
                                        <strong class="text-dark fs-5" id="modal-prop-beds">0</strong>
                                    </div>
                                    <div class="col-4">
                                        <div class="small text-muted" x-text="t('baths_short')">Baños</div>
                                        <strong class="text-dark fs-5" id="modal-prop-baths">0</strong>
                                    </div>
                                </div>
                            </div>

                            <p class="text-muted small" id="modal-prop-desc"></p>
                        </div>
                    </div>

                    <!-- 1. Formulario de Contacto: SOLO visible si la propiedad está DISPONIBLE -->
                    <div id="modal-prop-contact-section" class="mt-4 pt-3 border-top" style="display: none;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="p-2 rounded-circle bg-emerald-50 text-emerald-600">
                                <i class="fa-solid fa-envelope-open-text"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0" x-text="t('modal_contact_form_title')">Formulario de Contacto para Arrendar</h6>
                                <small class="text-muted" x-text="t('modal_contact_form_subtitle')">Esta propiedad está disponible. Envía tus datos para recibir asesoría o programar una visita.</small>
                            </div>
                        </div>

                        <form id="property-inquiry-form" @submit.prevent="submitPropertyInquiry()">
                            <input type="hidden" id="modal-inquiry-prop-id" value="">
                            <input type="hidden" id="modal-inquiry-prop-name" value="">
                            
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" x-text="t('form_name')">Nombre Completo</label>
                                    <input type="text" id="modal-inquiry-name" class="form-control" style="border-radius: 8px;" required :placeholder="t('form_name_placeholder')">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" x-text="t('form_email')">Correo Electrónico</label>
                                    <input type="email" id="modal-inquiry-email" class="form-control" style="border-radius: 8px;" required placeholder="nombre@correo.com">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" x-text="t('form_phone')">Teléfono de Contacto</label>
                                    <input type="tel" id="modal-inquiry-phone" class="form-control" style="border-radius: 8px;" required :placeholder="t('form_phone_placeholder')">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" x-text="t('form_preferred_date')">Fecha Estimada de Mudanza</label>
                                    <input type="date" id="modal-inquiry-date" class="form-control" style="border-radius: 8px;">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-dark mb-1" x-text="t('form_message')">Mensaje o Inquietud</label>
                                    <textarea id="modal-inquiry-message" class="form-control" style="border-radius: 8px;" rows="2" required :placeholder="t('form_message_placeholder')"></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn-corp-primary py-2.5 px-4 shadow-sm">
                                    <i class="fa-solid fa-paper-plane me-1.5"></i>
                                    <span x-text="t('modal_btn_submit_inquiry')">Enviar Solicitud de Arrendamiento</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- 2. Aviso de No Contacto: SOLO visible si la propiedad está OCUPADA o RENTADA (NO se muestra formulario) -->
                    <div id="modal-prop-occupied-section" class="mt-4 pt-3 border-top" style="display: none;">
                        <div class="p-3 rounded-3 border d-flex align-items-center gap-3" style="background: #fff1f2; border-color: #fecdd3 !important;">
                            <div class="p-2.5 rounded-circle text-rose-600 bg-white shadow-xs d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; flex-shrink: 0;">
                                <i class="fa-solid fa-house-lock fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-rose-900 mb-1" x-text="t('modal_occupied_title')">Propiedad Ocupada / Rentada</h6>
                                <p class="text-rose-800 small mb-1" x-text="t('modal_occupied_desc')">
                                    Esta propiedad cuenta actualmente con un contrato de arrendamiento activo. El formulario de contacto no está disponible para esta unidad.
                                </p>
                                <span class="badge bg-white text-rose-700 border border-rose-200 small">
                                    <i class="fa-solid fa-ban me-1"></i> <span x-text="t('badge_contact_disabled')">Sin Formulario de Contacto</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal" x-text="t('modal_close')">Cerrar</button>
                    <button type="button" id="modal-prop-inquire-btn" class="btn-corp-primary py-2 px-4" data-bs-dismiss="modal" @click="openContactForCurrentProp()">
                        <i class="fa-solid fa-envelope me-1"></i>
                        <span x-text="t('modal_inquire')">Contactar para Arrendar</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tenant Access by ID / Token Modal -->
    <div class="modal fade" id="tenantAccessModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-xl overflow-hidden">
                <div class="modal-header border-0 py-3 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);">
                    <div class="d-flex align-items-center gap-2">
                        <div class="p-2 rounded-circle bg-white bg-opacity-10 text-emerald-400">
                            <i class="fa-solid fa-id-badge"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-white mb-0" x-text="t('modal_token_title')">Acceso al Portal del Inquilino</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <p class="text-muted small mb-3" x-text="t('modal_token_desc')">
                        Ingresa tu ID de Inquilino para consultar tu contrato, estado de cuenta, recibos y solicitudes de mantenimiento.
                    </p>
                    <form @submit.prevent="accessTenantPortal()">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark mb-1" x-text="t('modal_token_input_label')">ID de Inquilino</label>
                            <input type="text" x-model="tenantTokenInput" class="form-control font-monospace" style="border-radius: 10px; font-size: 0.95rem;" required :placeholder="t('modal_token_placeholder')">
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn-corp-primary py-2.5">
                                <i class="fa-solid fa-arrow-right-to-bracket me-1.5"></i>
                                <span x-text="t('modal_token_submit')">Ingresar al Portal</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact & Consultation Modal -->
    <div class="modal fade" id="contactModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-xl">
                <div class="modal-header border-bottom py-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="p-2 rounded-circle bg-indigo-50 text-indigo-600">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-dark" x-text="t('modal_contact_title')">Contacto Corporativo</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3" x-text="t('modal_contact_desc')">
                        Ponte en contacto con nuestro equipo de gestión inmobiliaria para consultar por una vivienda o resolver inquietudes.
                    </p>

                    <!-- Selector de Propiedad de Interés -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark" x-text="t('contact_select_property')">Propiedad de Interés</label>
                        <select id="contact-prop-selector" class="form-select" style="border-radius: 10px;" @change="onContactPropertyChange($event)">
                            <option value="" data-rented="false" x-text="t('contact_general_inquiry')">Consulta General (Sin propiedad específica)</option>
                            @foreach($properties as $prop)
                                @php
                                    $isOccupiedProp = $prop->status === 'occupied' || $prop->leases->isNotEmpty();
                                @endphp
                                <option value="{{ $prop->id }}" 
                                        data-rented="{{ $isOccupiedProp ? 'true' : 'false' }}"
                                        data-name="{{ $prop->name }}"
                                        data-city="{{ $prop->city }}">
                                    {{ $prop->name }} - {{ $prop->city }} ({{ $isOccupiedProp ? 'Ocupada / Rentada' : 'Disponible' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Aviso cuando la propiedad elegida está ocupada / rentada -->
                    <div id="contact-occupied-notice" class="p-3 rounded-3 border mb-3" style="background: #fff1f2; border-color: #fecdd3 !important; display: none;">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-xmark text-rose-600 mt-1"></i>
                            <div>
                                <strong class="text-rose-900 small d-block mb-1" x-text="t('modal_occupied_title')">Propiedad No Disponible para Contacto</strong>
                                <p class="text-rose-800 small mb-0" x-text="t('contact_form_occupied_alert')">
                                    Esta propiedad se encuentra ocupada o rentada actualmente. El formulario de contacto está deshabilitado para esta propiedad.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Campos del Formulario de Contacto: Se ocultan si la propiedad está ocupada o rentada -->
                    <form id="contact-form" @submit.prevent="submitContact()">
                        <div id="contact-form-fields">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark" x-text="t('form_name')">Nombre Completo</label>
                                <input type="text" id="contact-name-input" class="form-control" style="border-radius: 10px;" required :placeholder="t('form_name_placeholder')">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark" x-text="t('form_email')">Correo Electrónico</label>
                                <input type="email" id="contact-email-input" class="form-control" style="border-radius: 10px;" required placeholder="ejemplo@empresa.com">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark" x-text="t('form_phone')">Teléfono de Contacto</label>
                                <input type="tel" id="contact-phone-input" class="form-control" style="border-radius: 10px;" required :placeholder="t('form_phone_placeholder')">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark" x-text="t('form_preferred_date')">Fecha Preferida para Reunión / Visita</label>
                                <input type="text" id="contact-date" class="form-control" style="border-radius: 10px;" placeholder="Selecciona una fecha">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark" x-text="t('form_message')">Mensaje o Inquietud</label>
                                <textarea id="contact-message-input" class="form-control" style="border-radius: 10px;" rows="3" required :placeholder="t('form_message_placeholder')"></textarea>
                            </div>
                            <div class="d-grid mt-4">
                                <button type="submit" id="contact-submit-btn" class="btn-corp-primary py-3">
                                    <i class="fa-solid fa-paper-plane me-1"></i>
                                    <span x-text="t('form_submit')">Solicitar Información</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bilingual i18n Dictionary & Alpine Application Logic -->
    <script>
        const i18nData = {
            es: {
                nav_properties: 'Inmuebles',
                nav_portal: 'Portal Inquilino',
                nav_benefits: 'Beneficios',
                nav_platform: 'Beneficios',
                nav_contact: 'Contacto',
                btn_dashboard: 'Dashboard',
                btn_login: 'Iniciar Sesión',
                btn_landlord_login: 'Propietarios',
                btn_register: 'Comenzar',
                hero_title_1: 'Tu Hogar en Línea, Pagos y Soporte',
                hero_title_2: 'Sin Contraseñas ni Complicaciones.',
                hero_subtitle: 'Consulta tu estado de cuenta, descarga tus contratos oficiales, revisa tus recibos y solicita mantenimiento directamente con tu enlace seguro y confidencial.',
                hero_token_label: 'Acceso Directo para Inquilinos',
                hero_cta_benefits: 'Beneficios para Inquilinos',
                hero_cta_explore: 'Explorar Propiedades Disponibles',
                hero_cta_portal: 'Ver Portal Inquilino',
                live_db_connected: 'Portal del Inquilino · Conexión Segura',
                stat_props: 'Propiedades',
                stat_leases: 'Contratos',
                stat_occupied: 'Ocupado',
                portfolio_badge: 'CATÁLOGO REAL DISPONIBLE',
                portfolio_title: 'Encuentra tu Próximo Hogar',
                portfolio_desc: 'Explora apartamentos, casas y oficinas disponibles para arrendar con contratos transparentes.',
                units_registered: 'unidades registradas',
                filter_city: 'Ciudad',
                filter_all_cities: 'Todas las ciudades',
                filter_type: 'Tipo de Inmueble',
                filter_all_types: 'Todos los tipos',
                filter_status: 'Estado',
                filter_all_statuses: 'Cualquiera',
                status_available: 'Disponible',
                status_occupied: 'Ocupado',
                filter_reset: 'Limpiar Filtros',
                beds_short: 'Hab',
                baths_short: 'Baños',
                tenant_label: 'Inquilino:',
                ready_to_lease: 'Listo para arrendar',
                view_property_details: 'Ver Información Completa',
                no_properties_found: 'No se encontraron propiedades en la base de datos.',
                portal_badge: 'EXPERIENCIA PARA INQUILINOS',
                portal_title_1: 'Portal de Autoservicio del Inquilino',
                portal_desc: 'Todo lo que necesitas para tu arrendamiento en un solo lugar: consulta tu contrato oficial, revisa tus fechas de pago sin sorpresas de mora y solicita soporte de mantenimiento en segundos sin necesidad de recordar contraseñas.',
                portal_feat_1_title: 'Historial de Pagos y Recibos',
                portal_feat_1_desc: 'Descarga comprobantes de pago emitidos al instante con registro formal y desglose de montos.',
                portal_feat_2_title: 'Transparencia en Fechas y Fechas Límite',
                portal_feat_2_desc: 'Conoce tus días de gracia exactos y la política de tu contrato sin cobros ocultos ni sorpresas.',
                portal_feat_3_title: 'Mantenimiento y Reparaciones 24/7',
                portal_feat_3_desc: 'Reporta cualquier daño o problema en tu vivienda con seguimiento del estado de reparación en tiempo real.',
                tenant_action_title: '¿Ya eres inquilino en alguna de nuestras propiedades?',
                tenant_action_subtitle: 'Ingresa con tu ID de inquilino para ver tu vivienda, contrato y balance actual.',
                portal_welcome_tenant: 'Bienvenido/a,',
                portal_current_rent: 'Renta Mensual Acordada',
                portal_due_date: 'Próximo Vencimiento:',
                portal_late_fee_policy: 'Política de Mora Estipulada:',
                portal_no_active_lease: 'No hay contratos activos en este momento para la demostración.',
                nav_tenant_token_btn: 'Ingresar al Portal con tu ID',
                nav_tenant_token_btn_short: 'Mi Portal',
                modal_token_title: 'Acceso al Portal del Inquilino',
                modal_token_desc: 'Ingresa tu ID de Inquilino para consultar tu contrato, estado de cuenta, recibos y solicitudes de mantenimiento.',
                modal_token_input_label: 'ID de Inquilino',
                modal_token_placeholder: 'Escribe tu ID de inquilino (ej: 1, 2, 3...)',
                modal_token_submit: 'Ingresar al Portal',
                modal_token_error: 'Por favor ingresa tu ID de inquilino válido para continuar.',
                features_badge: 'BENEFICIOS PARA EL ARRENDATARIO',
                features_title: 'Una Experiencia de Arrendamiento Moderna y Segura',
                features_subtitle: 'Diseñado para que vivir en tu propiedad en arriendo sea simple, transparente y libre de estrés.',
                feat_1_title: 'Seguridad Criptográfica',
                feat_1_desc: 'Acceso directo y privado a través de un token criptográfico único. Sin contraseñas que olvidar ni riesgos de robo de credenciales.',
                feat_2_title: 'Documentos Oficiales en PDF',
                feat_2_desc: 'Descarga tu contrato de arrendamiento oficial y comprobantes de pago detallados cuando los necesites con validez formal.',
                feat_3_title: 'Reportes de Mantenimiento',
                feat_3_desc: 'Radica tickets de soporte para reparaciones urgentes o rutinarias con actualizaciones directas de tu arrendador.',
                feat_4_title: 'Avisos y Fechas Claras',
                feat_4_desc: 'Recordatorios oportunos sobre fechas de pago, confirmación de recibos aplicados y reglas transparentes de días de gracia.',
                feat_5_title: 'Transparencia de Saldo',
                feat_5_desc: 'Visualiza tu balance contable en tiempo real, abonos realizados y saldos al centavo sin sorpresas.',
                feat_6_title: 'Acceso Móvil Instantáneo',
                feat_6_desc: 'Optimizado para funcionar a la perfección en tu teléfono celular, tableta o computadora desde cualquier lugar.',
                cta_banner_title: '¿Listo para acceder a tu información de arrendamiento?',
                cta_banner_desc: 'Ingresa con tu ID de inquilino para consultar recibos, contrato y reportar solicitudes de mantenimiento.',
                btn_start_free: 'Crear Cuenta Gratis',
                footer_desc: 'Infraestructura de arrendamiento con portal seguro para inquilinos, contratos digitales verificados y atención directa de incidencias.',
                footer_col_platform: 'Portal & Servicios',
                all_rights_reserved: 'Todos los derechos reservados.',
                modal_rent: 'Renta',
                modal_close: 'Cerrar',
                modal_inquire: 'Contactar para Arrendar',
                modal_contact_title: 'Atención al Arrendatario y Contacto',
                modal_contact_desc: 'Ponte en contacto con nuestro equipo de gestión inmobiliaria para consultar por una vivienda o resolver inquietudes.',
                status_occupied_or_rented: 'Ocupada / Rentada',
                status_available_to_lease: 'Disponible para Arrendar',
                badge_contact_active: 'Contacto Habilitado',
                badge_contact_disabled: 'Sin Formulario',
                modal_contact_form_title: 'Formulario de Contacto para Arrendar',
                modal_contact_form_subtitle: 'Esta propiedad está disponible. Envía tus datos para recibir asesoría o programar una visita.',
                modal_occupied_title: 'Propiedad Ocupada / Rentada',
                modal_occupied_desc: 'Esta propiedad cuenta actualmente con un contrato de arrendamiento activo. El formulario de contacto no está disponible para esta unidad.',
                modal_btn_submit_inquiry: 'Enviar Solicitud de Arrendamiento',
                contact_select_property: 'Propiedad de Interés',
                contact_general_inquiry: 'Consulta General (Sin propiedad específica)',
                contact_form_occupied_alert: 'Esta propiedad se encuentra ocupada o rentada actualmente. El formulario de contacto está deshabilitado para esta propiedad.',
                form_name: 'Nombre Completo',
                form_name_placeholder: 'Juan Pérez',
                form_email: 'Correo Electrónico',
                form_phone: 'Teléfono de Contacto',
                form_phone_placeholder: '+1 (555) 000-0000',
                form_preferred_date: 'Fecha Estimada de Mudanza / Visita',
                form_portfolio_size: 'Tipo de Propiedad Deseada',
                form_message: 'Mensaje o Inquietud',
                form_message_placeholder: 'Hola, me interesa agendar una visita o consultar los requisitos...',
                form_submit: 'Enviar Mensaje',
                alert_payment_title: 'Simulación de Pago Exitosa',
                alert_payment_text: 'El motor acreditó el pago y actualizó el saldo del contrato.',
                alert_contact_title: 'Mensaje Recibido',
                alert_contact_text: 'Un asesor se pondrá en contacto contigo a la brevedad.'
            },
            en: {
                nav_properties: 'Properties',
                nav_portal: 'Tenant Portal',
                nav_benefits: 'Benefits',
                nav_platform: 'Benefits',
                nav_contact: 'Contact',
                btn_dashboard: 'Dashboard',
                btn_login: 'Log in',
                btn_landlord_login: 'Property Managers',
                btn_register: 'Get Started',
                hero_title_1: 'Your Home Online, Payments & Requests',
                hero_title_2: 'Without Passwords or Complications.',
                hero_subtitle: 'Check your balance, download official lease agreements, review receipts, and request maintenance directly with your secure, private access link.',
                hero_token_label: 'Direct Tenant Access with your ID',
                hero_cta_benefits: 'Tenant Benefits',
                hero_cta_explore: 'Browse Available Homes',
                hero_cta_portal: 'View Tenant Portal',
                live_db_connected: 'Tenant Portal · Secure Connection',
                stat_props: 'Properties',
                stat_leases: 'Leases',
                stat_occupied: 'Occupied',
                portfolio_badge: 'LIVE HOMES AVAILABLE',
                portfolio_title: 'Find Your Next Home',
                portfolio_desc: 'Browse apartments, houses, and commercial spaces ready for lease with clear terms.',
                units_registered: 'registered units',
                filter_city: 'City',
                filter_all_cities: 'All cities',
                filter_type: 'Property Type',
                filter_all_types: 'All types',
                filter_status: 'Status',
                filter_all_statuses: 'Any',
                status_available: 'Available',
                status_occupied: 'Occupied',
                status_occupied_or_rented: 'Occupied / Rented',
                status_available_to_lease: 'Available for Lease',
                badge_contact_active: 'Contact Available',
                badge_contact_disabled: 'No Contact Form',
                modal_contact_form_title: 'Lease Inquiry Form',
                modal_contact_form_subtitle: 'This property is available. Send your details to receive information or schedule a tour.',
                modal_occupied_title: 'Property Occupied / Rented',
                modal_occupied_desc: 'This property currently has an active lease agreement. The contact form is not available for this unit.',
                modal_btn_submit_inquiry: 'Submit Lease Request',
                contact_select_property: 'Property of Interest',
                contact_general_inquiry: 'General Inquiry (No specific property)',
                contact_form_occupied_alert: 'This property is currently occupied or rented. The contact form is disabled for this property.',
                filter_reset: 'Reset Filters',
                beds_short: 'Beds',
                baths_short: 'Baths',
                tenant_label: 'Tenant:',
                ready_to_lease: 'Ready for lease',
                view_property_details: 'View Full Specs',
                no_properties_found: 'No properties found matching your criteria in the database.',
                portal_badge: 'TENANT EXPERIENCE',
                portal_title_1: 'Self-Service Tenant Portal',
                portal_desc: 'Everything you need for your tenancy in one place: check your official contract, review payment dates without surprise fees, and request maintenance in seconds with your Tenant ID.',
                portal_feat_1_title: 'Payment History & Receipts',
                portal_feat_1_desc: 'Instant access to official payment receipts with complete itemized statements.',
                portal_feat_2_title: 'Clear Timelines & Due Dates',
                portal_feat_2_desc: 'Know your exact grace periods and lease terms without hidden costs or surprises.',
                portal_feat_3_title: '24/7 Maintenance Requests',
                portal_feat_3_desc: 'Report home issues and track repair status updates directly from your landlord in real time.',
                tenant_action_title: 'Already a tenant in one of our properties?',
                tenant_action_subtitle: 'Enter with your Tenant ID to see your unit, contract, and current balance.',
                portal_welcome_tenant: 'Welcome,',
                portal_current_rent: 'Agreed Monthly Rent',
                portal_due_date: 'Next Due Date:',
                portal_late_fee_policy: 'Contract Late Fee Policy:',
                portal_no_active_lease: 'No active leases found for the demonstration at this moment.',
                nav_tenant_token_btn: 'Access Portal with your ID',
                nav_tenant_token_btn_short: 'My Portal',
                modal_token_title: 'Tenant Portal Access',
                modal_token_desc: 'Enter your Tenant ID to access leases, receipts, and maintenance requests.',
                modal_token_input_label: 'Tenant ID',
                modal_token_placeholder: 'Type your Tenant ID (e.g. 1, 2, 3...)',
                modal_token_submit: 'Access Portal',
                modal_token_error: 'Please enter a valid Tenant ID to proceed.',
                features_badge: 'TENANT ADVANTAGES',
                features_title: 'A Modern, Transparent Rental Experience',
                features_subtitle: 'Designed so renting your home is simple, clear, and stress-free.',
                feat_1_title: 'Instant ID Access',
                feat_1_desc: 'Private direct access through your Tenant ID. No complex passwords to remember.',
                feat_2_title: 'Official PDF Documents',
                feat_2_desc: 'Download your official tenancy agreement and detailed payment receipts whenever you need them.',
                feat_3_title: 'Maintenance Dispatch',
                feat_3_desc: 'Submit repair requests quickly and get real-time status updates from management.',
                feat_4_title: 'Clear Notices & Deadlines',
                feat_4_desc: 'Timely reminders before payment dates and clear grace period visibility.',
                feat_5_title: 'Balance Transparency',
                feat_5_desc: 'View your real-time financial ledger, credits applied, and outstanding amounts down to the penny.',
                feat_6_title: 'Instant Mobile Access',
                feat_6_desc: 'Optimized to work flawlessly on your phone, tablet, or desktop anywhere, anytime.',
                cta_banner_title: 'Ready to access your tenancy information?',
                cta_banner_desc: 'Sign in with your Tenant ID to view receipts, contracts, and submit maintenance tickets.',
                btn_start_free: 'Create Free Account',
                footer_desc: 'Tenancy management platform with secure self-service portals, verified digital contracts, and direct repair ticketing.',
                footer_col_platform: 'Portal & Services',
                all_rights_reserved: 'All rights reserved.',
                modal_rent: 'Rent',
                modal_close: 'Close',
                modal_inquire: 'Inquire to Lease',
                modal_contact_title: 'Tenant Help & Inquiries',
                modal_contact_desc: 'Contact our management team to inquire about an available home or request assistance.',
                form_name: 'Full Name',
                form_name_placeholder: 'John Doe',
                form_email: 'Email Address',
                form_phone: 'Contact Phone',
                form_phone_placeholder: '+1 (555) 000-0000',
                form_preferred_date: 'Preferred Move-in / Tour Date',
                form_portfolio_size: 'Interested Property Type',
                form_message: 'Message / Inquiries',
                form_message_placeholder: 'Hello, I am interested in scheduling a tour or asking about requirements...',
                form_submit: 'Send Inquiry',
                alert_payment_title: 'Payment Simulation Completed',
                alert_payment_text: 'The payment was recorded and the lease ledger updated.',
                alert_contact_title: 'Inquiry Sent',
                alert_contact_text: 'Our team will get back to you shortly.'
            }
        };

        function landingApp() {
            return {
                lang: localStorage.getItem('nolascorent_lang') || 'es',
                tenantTokenInput: '',
                filters: {
                    city: '',
                    type: '',
                    status: ''
                },
                accessTenantPortal() {
                    const token = this.tenantTokenInput.trim();
                    if (!token) {
                        if (window.Swal) {
                            window.Swal.fire({
                                icon: 'warning',
                                title: this.t('modal_token_title'),
                                text: this.t('modal_token_error'),
                                confirmButtonColor: '#4f46e5'
                            });
                        } else {
                            alert(this.t('modal_token_error'));
                        }
                        return;
                    }
                    window.location.href = '/tenant/' + encodeURIComponent(token);
                },
                t(key) {
                    return (i18nData[this.lang] && i18nData[this.lang][key]) || (i18nData['es'][key] || key);
                },
                toggleLanguage() {
                    this.lang = this.lang === 'es' ? 'en' : 'es';
                    localStorage.setItem('nolascorent_lang', this.lang);
                    if (window.moment) {
                        window.moment.locale(this.lang);
                        const dateEl = document.getElementById('hero-live-date');
                        if (dateEl) {
                            dateEl.textContent = window.moment().format('LL');
                        }
                    }
                },
                matchesFilter(city, type, status) {
                    if (this.filters.city && this.filters.city !== '' && this.filters.city !== city) {
                        return false;
                    }
                    if (this.filters.type && this.filters.type !== '' && this.filters.type !== type) {
                        return false;
                    }
                    if (this.filters.status && this.filters.status !== '' && this.filters.status !== status) {
                        return false;
                    }
                    return true;
                },
                applyFilters() {
                    // Reactive Alpine state automatically filters grid items
                },
                resetFilters() {
                    this.filters.city = '';
                    this.filters.type = '';
                    this.filters.status = '';
                    if (window.$) {
                        window.$('.select2-city').val('').trigger('change');
                        window.$('.select2-type').val('').trigger('change');
                    }
                },
                currentSelectedProp: null,
                showPropertyModal(prop) {
                    this.currentSelectedProp = prop;
                    const titleEl = document.getElementById('modal-prop-title');
                    const nameEl = document.getElementById('modal-prop-name');
                    const badgeEl = document.getElementById('modal-prop-badge');
                    const addrEl = document.getElementById('modal-prop-address');
                    const rentEl = document.getElementById('modal-prop-rent');
                    const bedsEl = document.getElementById('modal-prop-beds');
                    const bathsEl = document.getElementById('modal-prop-baths');
                    const descEl = document.getElementById('modal-prop-desc');
                    const imgEl = document.getElementById('modal-prop-img');
                    const fallbackEl = document.getElementById('modal-prop-fallback');
                    const fallbackNameEl = document.getElementById('modal-fallback-name');
                    const contactSection = document.getElementById('modal-prop-contact-section');
                    const occupiedSection = document.getElementById('modal-prop-occupied-section');
                    const inquireBtn = document.getElementById('modal-prop-inquire-btn');

                    if (titleEl) titleEl.textContent = prop.name;
                    if (nameEl) nameEl.textContent = prop.name;
                    if (fallbackNameEl) fallbackNameEl.textContent = prop.name;
                    if (addrEl) {
                        const fullAddr = (prop.address ? prop.address + ', ' : '') + (prop.city || '') + (prop.state ? ', ' + prop.state : '');
                        addrEl.innerHTML = '<i class="fa-solid fa-location-dot me-1 text-indigo-600"></i> ' + (fullAddr || 'Ubicación confidencial');
                    }
                    if (rentEl) {
                        const rentVal = Number(prop.monthly_rent || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        rentEl.textContent = '$' + rentVal;
                    }
                    if (bedsEl) bedsEl.textContent = prop.bedrooms ?? 0;
                    if (bathsEl) bathsEl.textContent = prop.bathrooms ?? 0;
                    if (descEl) descEl.textContent = prop.description || 'Unidad residencial de alto estándar con mantenimiento gestionado.';

                    if (prop.image_url) {
                        if (imgEl) {
                            imgEl.src = prop.image_url;
                            imgEl.style.display = 'block';
                        }
                        if (fallbackEl) fallbackEl.style.display = 'none';
                    } else {
                        if (imgEl) {
                            imgEl.src = '';
                            imgEl.style.display = 'none';
                        }
                        if (fallbackEl) fallbackEl.style.display = 'flex';
                    }

                    // Determinar si la propiedad está ocupada o rentada vs disponible
                    const hasActiveLease = Array.isArray(prop.leases) && prop.leases.length > 0;
                    const isOccupied = prop.status === 'occupied';
                    const isOccupiedOrRented = isOccupied || hasActiveLease;

                    if (isOccupiedOrRented) {
                        // OCUPADA / RENTADA: NO mostrar el formulario de contacto
                        if (badgeEl) {
                            badgeEl.className = 'badge bg-rose-50 text-rose-700 border border-rose-200 mb-2';
                            badgeEl.innerHTML = '<i class="fa-solid fa-lock me-1"></i> ' + this.t('status_occupied_or_rented');
                        }
                        if (contactSection) contactSection.style.display = 'none';
                        if (occupiedSection) occupiedSection.style.display = 'block';
                        if (inquireBtn) inquireBtn.style.display = 'none';
                    } else {
                        // DISPONIBLE: MOSTRAR el formulario de contacto
                        if (badgeEl) {
                            badgeEl.className = 'badge bg-emerald-50 text-emerald-700 border border-emerald-200 mb-2';
                            badgeEl.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> ' + this.t('status_available_to_lease');
                        }
                        if (contactSection) contactSection.style.display = 'block';
                        if (occupiedSection) occupiedSection.style.display = 'none';
                        if (inquireBtn) inquireBtn.style.display = 'inline-flex';

                        // Prellenar datos en el formulario de contacto de la propiedad
                        const propIdInput = document.getElementById('modal-inquiry-prop-id');
                        const propNameInput = document.getElementById('modal-inquiry-prop-name');
                        const msgInput = document.getElementById('modal-inquiry-message');
                        if (propIdInput) propIdInput.value = prop.id;
                        if (propNameInput) propNameInput.value = prop.name;
                        if (msgInput) {
                            msgInput.value = this.lang === 'es' 
                                ? `Hola, me interesa agendar una visita para la propiedad "${prop.name}" (${prop.city}).`
                                : `Hello, I am interested in scheduling a tour for the property "${prop.name}" (${prop.city}).`;
                        }
                    }

                    if (window.bootstrap && window.bootstrap.Modal) {
                        const modal = new window.bootstrap.Modal(document.getElementById('propertyModal'));
                        modal.show();
                    }
                },
                submitPropertyInquiry() {
                    const propName = document.getElementById('modal-inquiry-prop-name')?.value || 'la propiedad';
                    if (window.Swal) {
                        window.Swal.fire({
                            icon: 'success',
                            title: this.lang === 'es' ? '¡Solicitud Enviada con Éxito!' : 'Request Sent Successfully!',
                            text: this.lang === 'es' 
                                ? `Hemos recibido tu solicitud de contacto para ${propName}. Un asesor se pondrá en contacto contigo a la brevedad.`
                                : `We have received your inquiry for ${propName}. An agent will contact you shortly.`,
                            confirmButtonColor: '#4f46e5',
                            confirmButtonText: 'OK'
                        });
                    }
                    if (window.bootstrap) {
                        const modalEl = document.getElementById('propertyModal');
                        const modal = window.bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }
                    const form = document.getElementById('property-inquiry-form');
                    if (form) form.reset();
                },
                openContactForCurrentProp() {
                    if (!this.currentSelectedProp) return;
                    const prop = this.currentSelectedProp;
                    const selector = document.getElementById('contact-prop-selector');
                    if (selector) {
                        selector.value = prop.id;
                        selector.dispatchEvent(new Event('change'));
                    }
                    if (window.bootstrap && window.bootstrap.Modal) {
                        const contactModal = new window.bootstrap.Modal(document.getElementById('contactModal'));
                        contactModal.show();
                    }
                },
                onContactPropertyChange(event) {
                    const selectEl = event.target;
                    const selectedOption = selectEl.options[selectEl.selectedIndex];
                    const isRented = selectedOption ? selectedOption.dataset.rented === 'true' : false;
                    const noticeEl = document.getElementById('contact-occupied-notice');
                    const fieldsEl = document.getElementById('contact-form-fields');
                    const messageEl = document.getElementById('contact-message-input');

                    if (isRented) {
                        // OCUPADA/RENTADA: Ocultar campos y botón de contacto, mostrar aviso explicativo
                        if (noticeEl) noticeEl.style.display = 'block';
                        if (fieldsEl) fieldsEl.style.display = 'none';
                    } else {
                        // DISPONIBLE o CONSULTA GENERAL: Mostrar formulario de contacto
                        if (noticeEl) noticeEl.style.display = 'none';
                        if (fieldsEl) fieldsEl.style.display = 'block';
                        if (selectedOption && selectedOption.value && messageEl) {
                            const propName = selectedOption.dataset.name || '';
                            const propCity = selectedOption.dataset.city || '';
                            messageEl.value = this.lang === 'es' 
                                ? `Hola, deseo consultar disponibilidad y requisitos para la propiedad "${propName}" (${propCity}).`
                                : `Hello, I would like to inquire about availability for property "${propName}" (${propCity}).`;
                        }
                    }
                },
                simulateTenantAction() {
                    if (window.Swal) {
                        window.Swal.fire({
                            icon: 'success',
                            title: this.t('alert_payment_title'),
                            text: this.t('alert_payment_text'),
                            confirmButtonColor: '#4f46e5',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                submitContact() {
                    if (window.Swal) {
                        window.Swal.fire({
                            icon: 'success',
                            title: this.t('alert_contact_title'),
                            text: this.t('alert_contact_text'),
                            confirmButtonColor: '#4f46e5',
                            confirmButtonText: 'OK'
                        });
                    }
                    if (window.bootstrap) {
                        const modalEl = document.getElementById('contactModal');
                        const modal = window.bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }
                    const form = document.getElementById('contact-form');
                    if (form) form.reset();
                }
            };
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Moment formatted live date
            if (window.moment) {
                const dateEl = document.getElementById('hero-live-date');
                if (dateEl) {
                    const currentLang = localStorage.getItem('nolascorent_lang') || 'es';
                    window.moment.locale(currentLang);
                    dateEl.textContent = window.moment().format('LL');
                }
            }

            // Select2 initialization
            if (window.$ && window.$.fn && window.$.fn.select2) {
                window.$('.select2-city').select2({ width: '100%', placeholder: 'Ciudad / City' }).on('change', function() {
                    const app = document.querySelector('[x-data]').__x?.$data || null;
                    if (app) app.filters.city = window.$(this).val();
                });
                window.$('.select2-type').select2({ width: '100%', placeholder: 'Tipo / Type' }).on('change', function() {
                    const app = document.querySelector('[x-data]').__x?.$data || null;
                    if (app) app.filters.type = window.$(this).val();
                });
                window.$('.select2-modal').select2({ dropdownParent: window.$('#contactModal'), width: '100%' });
            }

            // jQuery UI Datepicker
            if (window.$ && window.$.fn && window.$.fn.datepicker) {
                window.$('#contact-date').datepicker({
                    dateFormat: 'yy-mm-dd',
                    minDate: 0
                });
            }

            // IntersectionObserver: animate feature cards on scroll
            if ('IntersectionObserver' in window) {
                const featObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                            featObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });
                document.querySelectorAll('.feat-card-col').forEach(el => featObserver.observe(el));
            } else {
                document.querySelectorAll('.feat-card-col').forEach(el => {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                });
            }
        });
    </script>
</body>
</html>
