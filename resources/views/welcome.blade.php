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

        /* Luxury Apartment Interior Hero Background with Lightened Shadow Overlay */
        .hero-mesh {
            position: relative;
            background-image: 
                linear-gradient(180deg, rgba(9, 13, 22, 0.45) 0%, rgba(15, 23, 42, 0.52) 50%, rgba(9, 13, 22, 0.68) 100%),
                url('/images/apartment_interior_bg.jpg');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            box-shadow: inset 0 0 60px rgba(0, 0, 0, 0.5);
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
    </style>
</head>
<body x-data="landingApp()">

    <!-- Enterprise Glass Navigation -->
    <nav class="glass-navbar sticky-top">
        <div class="container py-3">
            <div class="d-flex justify-content-between align-items-center">
                <!-- Brand Logo -->
                <a href="/" class="d-flex align-items-center gap-3 text-decoration-none">
                    <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #ffffff; box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);">
                        <i class="fa-solid fa-city text-indigo-400" style="font-size: 1.25rem;"></i>
                    </div>
                    <div>
                        <div class="heading-font fw-bold" style="font-size: 1.35rem; color: #0f172a; letter-spacing: -0.03em; line-height: 1.1;">
                            Nolasco<span style="color: #4f46e5;">rent</span>
                        </div>
                        <div class="text-xs fw-semibold text-muted text-uppercase tracking-wider" style="font-size: 0.68rem; margin-top: -2px;">
                            Enterprise PropTech
                        </div>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <div class="d-none d-lg-flex align-items-center gap-4">
                    <a href="#portfolio" class="text-decoration-none fw-semibold small" style="color: #475569;" x-text="t('nav_properties')">Propiedades</a>
                    <a href="#portal" class="text-decoration-none fw-semibold small" style="color: #475569;" x-text="t('nav_portal')">Portal Inquilino</a>
                    <a href="#platform" class="text-decoration-none fw-semibold small" style="color: #475569;" x-text="t('nav_platform')">Plataforma</a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#contactModal" class="text-decoration-none fw-semibold small" style="color: #475569;" x-text="t('nav_contact')">Contacto</a>
                </div>

                <!-- Right Action Controls -->
                <div class="d-flex align-items-center gap-3">
                    <!-- Bilingual Language Switcher -->
                    <div class="lang-toggle-btn" @click="toggleLanguage()" role="button" :title="lang === 'es' ? 'Switch to English' : 'Cambiar a Español'">
                        <span class="lang-option" :class="{ 'active': lang === 'es' }">ES</span>
                        <span class="lang-option" :class="{ 'active': lang === 'en' }">EN</span>
                    </div>

                    <!-- Auth Controls -->
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-corp-primary text-sm py-2 px-3">
                                <i class="fa-solid fa-gauge-high"></i>
                                <span x-text="t('btn_dashboard')">Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-corp-secondary text-sm py-2 px-3 d-none d-sm-inline-flex">
                                <span x-text="t('btn_login')">Iniciar Sesión</span>
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-corp-primary text-sm py-2 px-3">
                                    <span x-text="t('btn_register')">Comenzar</span>
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section: Enterprise PropTech -->
    <header class="hero-mesh py-5 border-bottom">
        <div class="container py-5 my-2">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10 col-xl-9">
                    <!-- Main Catchphrase -->
                    <h1 class="heading-font fw-bolder mb-3 text-white" style="font-size: clamp(1.75rem, 3.2vw, 2.6rem); line-height: 1.15; letter-spacing: -0.025em; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.75);">
                        <span x-text="t('hero_title_1')">Gestión Inmobiliaria Inteligente para</span><br>
                        <span class="text-white" style="color: #ffffff !important; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.75);" x-text="t('hero_title_2')">
                            Portafolios Modernos.
                        </span>
                    </h1>

                    <p class="mb-4 mx-auto" style="font-size: 1.15rem; line-height: 1.6; max-width: 720px; color: #f1f5f9; text-shadow: 0 1px 6px rgba(0, 0, 0, 0.7);" x-text="t('hero_subtitle')">
                        Administra contratos vigentes, recargos por mora automáticos y cobros verificados. Conexión directa mediante enlace seguro para cada inquilino.
                    </p>

                    <!-- CTAs -->
                    <div class="d-flex justify-content-center flex-wrap gap-3 mb-4">
                        <a href="#portfolio" class="btn-corp-primary py-3 px-4 fs-6 shadow-lg">
                            <i class="fa-solid fa-arrow-down"></i>
                            <span x-text="t('hero_cta_explore')">Explorar Propiedades</span>
                        </a>
                        <a href="#portal" class="btn py-3 px-4 fs-6 fw-bold rounded-3 text-white border transition shadow-sm" style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px); border-color: rgba(255, 255, 255, 0.35) !important;">
                            <i class="fa-solid fa-link text-indigo-300 me-1"></i>
                            <span x-text="t('hero_cta_portal')">Ver Portal Inquilino</span>
                        </a>
                    </div>

                    <!-- Secure Connection Badge -->
                    <div class="py-2 px-3.5 rounded-pill border d-inline-flex align-items-center justify-content-center gap-2 shadow-sm mx-auto" style="background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-color: rgba(255, 255, 255, 0.2) !important;">
                        <i class="fa-solid fa-shield-halved text-emerald-400"></i>
                        <span class="small fw-semibold text-white tracking-wide" style="font-size: 0.8rem;" x-text="t('live_db_connected')">Conexión Segura</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Property Portfolio Section (Real Database Records & Live Filters) -->
    <section id="portfolio" class="py-5" style="background-color: #f8fafc;">
        <div class="container py-4">
            <!-- Section Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-4 gap-3">
                <div>
                    <span class="corp-badge corp-badge-primary mb-2" x-text="t('portfolio_badge')">CATÁLOGO REAL</span>
                    <h2 class="heading-font fw-bold fs-2 text-dark mb-1" x-text="t('portfolio_title')">
                        Portafolio Inmobiliario
                    </h2>
                    <p class="text-muted mb-0" x-text="t('portfolio_desc')">
                        Inmuebles sincronizados directamente con los registros del sistema.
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
                                          style="{{ $property->status === 'available' ? 'background: #10b981; color: white;' : 'background: #334155; color: white;' }}">
                                        @if($property->status === 'available')
                                            <i class="fa-solid fa-check-circle me-1"></i> <span x-text="t('status_available')">Disponible</span>
                                        @else
                                            <i class="fa-solid fa-user-lock me-1"></i> <span x-text="t('status_occupied')">Ocupado</span>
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

                                <!-- Current Lease status from DB -->
                                @if ($activeLease && $activeLease->tenant)
                                    <div class="p-2 px-3 rounded-3 mb-3 small" style="background: #f1f5f9; border-left: 3px solid #4f46e5;">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted" x-text="t('tenant_label')">Inquilino:</span>
                                            <strong class="text-dark">{{ $activeLease->tenant->first_name }} {{ substr($activeLease->tenant->last_name, 0, 1) }}.</strong>
                                        </div>
                                    </div>
                                @else
                                    <div class="p-2 px-3 rounded-3 mb-3 small" style="background: #ecfdf5; border-left: 3px solid #10b981;">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-emerald-700 fw-semibold" x-text="t('ready_to_lease')">Listo para arrendar</span>
                                            <i class="fa-solid fa-key text-emerald-600"></i>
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

    <!-- Tenant Portal Showcase (Passwordless Single Link from Database) -->
    <section id="portal" class="py-5 bg-white border-top border-bottom">
        <div class="container py-4">
            <div class="text-center max-w-3xl mx-auto mb-5">
                <span class="corp-badge corp-badge-success mb-3" x-text="t('portal_badge')">ACCESO SEGURO SIN PASSWORD</span>
                <h2 class="heading-font fw-bold fs-1 text-dark mb-3" style="letter-spacing: -0.03em;" x-text="t('portal_title_1')">
                    Portal de Inquilinos
                </h2>
                <p class="text-muted fs-6 mb-0" x-text="t('portal_desc')">
                    Elimina fricciones de contraseñas olvidadas. Cada inquilino registrado en la base de datos recibe un enlace criptográfico único para consultar estados de cuenta, liquidar rentas y radicar solicitudes de soporte técnico.
                </p>
            </div>

            <!-- Feature Pillar Cards Grid -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-light border h-100 d-flex flex-column transition hover-lift">
                        <div class="p-3 rounded-3 bg-white text-indigo-600 shadow-xs mb-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fa-solid fa-key fs-5"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('portal_feat_1_title')">Cero Contraseñas, Máxima Seguridad</h4>
                        <p class="small text-muted mb-0" x-text="t('portal_feat_1_desc')">
                            Token criptográfico SHA-256 único por arrendatario con aislamiento total de datos.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-light border h-100 d-flex flex-column transition hover-lift">
                        <div class="p-3 rounded-3 bg-white text-emerald-600 shadow-xs mb-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fa-solid fa-calculator fs-5"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('portal_feat_2_title')">Cálculo Automático de Recargos por Mora</h4>
                        <p class="small text-muted mb-0" x-text="t('portal_feat_2_desc')">
                            Evaluación exacta según los días de gracia y porcentajes estipulados contractualmente.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-light border h-100 d-flex flex-column transition hover-lift">
                        <div class="p-3 rounded-3 bg-white text-purple-600 shadow-xs mb-3 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fa-solid fa-screwdriver-wrench fs-5"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('portal_feat_3_title')">Solicitudes de Mantenimiento</h4>
                        <p class="small text-muted mb-0" x-text="t('portal_feat_3_desc')">
                            Radicación directa de incidencias técnicas con seguimiento de estado y resolución en tiempo real.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Direct Modal Trigger -->
            <div class="text-center">
                <button type="button" class="btn-corp-primary py-3 px-4 fs-6 shadow-sm" data-bs-toggle="modal" data-bs-target="#tenantAccessModal">
                    <i class="fa-solid fa-key me-2"></i>
                    <span x-text="t('nav_tenant_token_btn')">Ingresar al Portal con Token</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Enterprise Features Grid -->
    <section id="platform" class="py-5" style="background-color: #f8fafc;">
        <div class="container py-4">
            <div class="text-center max-w-2xl mx-auto mb-5">
                <span class="corp-badge corp-badge-primary mb-2" x-text="t('features_badge')">ARQUITECTURA EMPRESARIAL</span>
                <h2 class="heading-font fw-bold fs-2 text-dark" x-text="t('features_title')">
                    Potencia para Gestores Inmobiliarios y Arrendadores
                </h2>
                <p class="text-muted" x-text="t('features_subtitle')">
                    Diseñado para eliminar tareas manuales y garantizar trazabilidad en cada cobro.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="kpi-card h-100 p-4">
                        <div class="rounded-3 p-3 bg-indigo-50 text-indigo-600 d-inline-flex fs-4 mb-3">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('feat_1_title')">Motor de Recargos por Contrato</h4>
                        <p class="text-muted small mb-0" x-text="t('feat_1_desc')">
                            Configuración independiente por contrato: cargos fijos o porcentuales con días de gracia personalizables.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="kpi-card h-100 p-4">
                        <div class="rounded-3 p-3 bg-emerald-50 text-emerald-600 d-inline-flex fs-4 mb-3">
                            <i class="fa-solid fa-file-pdf"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('feat_2_title')">Generación Oficial de Documentos en PDF</h4>
                        <p class="text-muted small mb-0" x-text="t('feat_2_desc')">
                            Contratos de arrendamiento, adendas legales y comprobantes de pago generados en tiempo real con validez formal.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="kpi-card h-100 p-4">
                        <div class="rounded-3 p-3 bg-purple-50 text-purple-600 d-inline-flex fs-4 mb-3">
                            <i class="fa-solid fa-toolbox"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('feat_3_title')">Gestión de Incidencias y Mantenimiento</h4>
                        <p class="text-muted small mb-0" x-text="t('feat_3_desc')">
                            Flujo centralizado para registrar solicitudes de inquilinos, clasificar urgencias y dar seguimiento a reparaciones.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="kpi-card h-100 p-4">
                        <div class="rounded-3 p-3 bg-amber-50 text-amber-600 d-inline-flex fs-4 mb-3">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('feat_4_title')">Recordatorios Automatizados</h4>
                        <p class="text-muted small mb-0" x-text="t('feat_4_desc')">
                            Notificaciones oportunas a inquilinos antes de vencimiento y avisos automáticos tras la aplicación de recargos.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="kpi-card h-100 p-4">
                        <div class="rounded-3 p-3 bg-cyan-50 text-cyan-600 d-inline-flex fs-4 mb-3">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('feat_5_title')">Seguridad y Respaldo</h4>
                        <p class="text-muted small mb-0" x-text="t('feat_5_desc')">
                            Arquitectura protegida con tokenización de accesos, roles de usuario y cifrado de datos sensibles.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="kpi-card h-100 p-4">
                        <div class="rounded-3 p-3 bg-rose-50 text-rose-600 d-inline-flex fs-4 mb-3">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <h4 class="fw-bold fs-5 text-dark mb-2" x-text="t('feat_6_title')">Auditoría Financiera y Ledger</h4>
                        <p class="text-muted small mb-0" x-text="t('feat_6_desc')">
                            Conciliación de pagos parciales, saldos pendientes y métricas de rendimiento por propiedad y portafolio global.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </section>

    <!-- Corporate CTA Banner -->
    <section class="py-5" style="background: linear-gradient(135deg, #090d16 0%, #1e1b4b 100%); color: #ffffff;">
        <div class="container py-4 text-center">
            <h2 class="heading-font fw-bold fs-1 mb-3" x-text="t('cta_banner_title')">
                Comienza a gestionar tu portafolio de manera profesional
            </h2>
            <p class="text-slate-300 fs-5 max-w-2xl mx-auto mb-4" x-text="t('cta_banner_desc')">
                Únete a la plataforma que automatiza contratos, rentas y solicitudes de mantenimiento con rigor corporativo.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('register') }}" class="btn-corp-primary py-3 px-4 fs-6">
                    <i class="fa-solid fa-rocket"></i>
                    <span x-text="t('btn_start_free')">Crear Cuenta Gratis</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Corporate Footer -->
    <footer class="py-5 bg-white border-top">
        <div class="container">
            <div class="row g-4 justify-content-between mb-4">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; border-radius: 10px; background: #0f172a; color: #ffffff;">
                            <i class="fa-solid fa-city text-indigo-400"></i>
                        </div>
                        <span class="heading-font fw-bold fs-4 text-dark">Nolasco<span class="text-indigo-600">rent</span></span>
                    </div>
                    <p class="text-muted small mb-3 max-w-md" x-text="t('footer_desc')">
                        Infraestructura empresarial de gestión de arrendamientos, liquidación de rentas con recargos por mora automatizados y portal seguro para arrendatarios.
                    </p>
                    <div class="d-flex align-items-center gap-2">
                        <div class="lang-toggle-btn" @click="toggleLanguage()">
                            <span class="lang-option" :class="{ 'active': lang === 'es' }">Español</span>
                            <span class="lang-option" :class="{ 'active': lang === 'en' }">English</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 col-md-6 d-flex flex-column justify-content-center">
                    <h6 class="fw-bold text-dark mb-3 text-uppercase small tracking-wider" x-text="t('footer_col_platform')">Plataforma</h6>
                    <ul class="list-unstyled small d-flex flex-wrap gap-x-4 gap-y-2 text-muted mb-0">
                        <li><a href="#portfolio" class="text-decoration-none text-muted" x-text="t('nav_properties')">Propiedades</a></li>
                        <li><a href="#portal" class="text-decoration-none text-muted" x-text="t('nav_portal')">Portal Inquilino</a></li>
                        <li><a href="#platform" class="text-decoration-none text-muted" x-text="t('nav_platform')">Plataforma</a></li>
                        <li><a href="{{ route('login') }}" class="text-decoration-none text-muted" x-text="t('btn_login')">Acceso Clientes</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-4 mt-4 border-top d-flex flex-column flex-md-row justify-content-between align-items-center text-muted small gap-2">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span>&copy; {{ date('Y') }} Nolascorent. <span x-text="t('all_rights_reserved')">Todos los derechos reservados.</span></span>
                    <span class="text-slate-300 d-none d-sm-inline">•</span>
                    <span>Powered by <a href="https://www.hamstersoftware.com/" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold text-indigo-600 hover:text-indigo-800 transition">Hamster Software</a></span>
                </div>
                <div class="d-flex gap-3">
                    <a href="#" class="text-muted text-decoration-none" data-bs-toggle="modal" data-bs-target="#contactModal" x-text="t('nav_contact')">Contacto Corporativo</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Fixed Mobile App-Style Bottom Dock for Landing Page -->
    <nav class="d-lg-none fixed-bottom border-top text-white shadow-lg"
         style="background: rgba(15, 23, 42, 0.95) !important; backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border-color: rgba(255, 255, 255, 0.1) !important; z-index: 1040; padding-bottom: env(safe-area-inset-bottom, 6px);"
         aria-label="Navegación Móvil Landing">
        <div class="row g-0 text-center py-1">
            <div class="col">
                <a href="#hero" class="d-flex flex-column align-items-center justify-content-center py-1 text-decoration-none text-slate-400 hover:text-white transition">
                    <i class="fa-solid fa-house mb-1 text-slate-400" style="font-size: 1.05rem;"></i>
                    <span class="text-slate-400" style="font-size: 0.65rem;" x-text="lang === 'es' ? 'Inicio' : 'Home'">Inicio</span>
                </a>
            </div>
            <div class="col">
                <a href="#portfolio" class="d-flex flex-column align-items-center justify-content-center py-1 text-decoration-none text-slate-400 hover:text-white transition">
                    <i class="fa-solid fa-building mb-1 text-slate-400" style="font-size: 1.05rem;"></i>
                    <span class="text-slate-400" style="font-size: 0.65rem;" x-text="lang === 'es' ? 'Inmuebles' : 'Properties'">Inmuebles</span>
                </a>
            </div>
            <div class="col">
                <a href="#platform" class="d-flex flex-column align-items-center justify-content-center py-1 text-decoration-none text-slate-400 hover:text-white transition">
                    <i class="fa-solid fa-layer-group mb-1 text-slate-400" style="font-size: 1.05rem;"></i>
                    <span class="text-slate-400" style="font-size: 0.65rem;" x-text="lang === 'es' ? 'Funciones' : 'Features'">Funciones</span>
                </a>
            </div>
            <div class="col">
                <a href="#portal" class="d-flex flex-column align-items-center justify-content-center py-1 text-decoration-none text-slate-400 hover:text-white transition">
                    <i class="fa-solid fa-key mb-1 text-slate-400" style="font-size: 1.05rem;"></i>
                    <span class="text-slate-400" style="font-size: 0.65rem;" x-text="lang === 'es' ? 'Inquilino' : 'Tenant'">Inquilino</span>
                </a>
            </div>
            <div class="col">
                @auth
                    <a href="{{ route('dashboard') }}" class="d-flex flex-column align-items-center justify-content-center py-1 text-decoration-none text-indigo-400 fw-bold transition">
                        <i class="fa-solid fa-gauge-high mb-1 text-indigo-400" style="font-size: 1.05rem;"></i>
                        <span class="text-indigo-400" style="font-size: 0.65rem;">Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="d-flex flex-column align-items-center justify-content-center py-1 text-decoration-none text-indigo-400 fw-bold transition">
                        <i class="fa-solid fa-arrow-right-to-bracket mb-1 text-indigo-400" style="font-size: 1.05rem;"></i>
                        <span class="text-indigo-400" style="font-size: 0.65rem;" x-text="lang === 'es' ? 'Ingresar' : 'Login'">Ingresar</span>
                    </a>
                @endauth
            </div>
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
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal" x-text="t('modal_close')">Cerrar</button>
                    <button type="button" class="btn-corp-primary py-2 px-4" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#contactModal" x-text="t('modal_inquire')">
                        Contactar para Arrendar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tenant Access by Token Modal -->
    <div class="modal fade" id="tenantAccessModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-xl overflow-hidden">
                <div class="modal-header border-0 py-3 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);">
                    <div class="d-flex align-items-center gap-2">
                        <div class="p-2 rounded-circle bg-white bg-opacity-10 text-emerald-400">
                            <i class="fa-solid fa-key"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-white mb-0" x-text="t('modal_token_title')">Acceso al Portal del Inquilino</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <p class="text-muted small mb-3" x-text="t('modal_token_desc')">
                        Ingresa tu token criptográfico único para acceder a tus contratos, recibos y solicitudes.
                    </p>
                    <form @submit.prevent="accessTenantPortal()">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark mb-1" x-text="t('modal_token_title')">Token de Acceso</label>
                            <input type="text" x-model="tenantTokenInput" class="form-control font-monospace" style="border-radius: 10px; font-size: 0.85rem;" required :placeholder="t('modal_token_placeholder')">
                        </div>
                        @if($featuredLease && $featuredLease->tenant && $featuredLease->tenant->access_token)
                            <div class="p-2.5 rounded-3 bg-slate-50 border mb-3 d-flex justify-content-between align-items-center">
                                <span class="small text-muted" style="font-size: 0.75rem;">Demostración: {{ Str::limit($featuredLease->tenant->first_name, 12) }}</span>
                                <button type="button" @click="tenantTokenInput = '{{ $featuredLease->tenant->access_token }}'" class="btn btn-xs btn-outline-primary py-0.5 px-2 rounded-pill" style="font-size: 0.72rem;">
                                    Usar Token Demo
                                </button>
                            </div>
                        @endif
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
                    <p class="text-muted small mb-4" x-text="t('modal_contact_desc')">
                        Agenda una demostración personalizada de la plataforma Nolascorent para tu portafolio de propiedades.
                    </p>
                    <form id="contact-form" @submit.prevent="submitContact()">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark" x-text="t('form_name')">Nombre Completo</label>
                            <input type="text" class="form-control" style="border-radius: 10px;" required :placeholder="t('form_name_placeholder')">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark" x-text="t('form_email')">Correo Corporativo</label>
                            <input type="email" class="form-control" style="border-radius: 10px;" required placeholder="ejemplo@empresa.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark" x-text="t('form_preferred_date')">Fecha Preferida para Reunión</label>
                            <input type="text" id="contact-date" class="form-control" style="border-radius: 10px;" placeholder="Selecciona una fecha">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark" x-text="t('form_portfolio_size')">Tamaño de Portafolio</label>
                            <select class="form-select select2-modal" style="width: 100%;">
                                <option value="1-5">1 - 5 Propiedades</option>
                                <option value="6-20">6 - 20 Propiedades</option>
                                <option value="21-50">21 - 50 Propiedades</option>
                                <option value="50+">Más de 50 Propiedades</option>
                            </select>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn-corp-primary py-3">
                                <i class="fa-solid fa-paper-plane me-1"></i>
                                <span x-text="t('form_submit')">Solicitar Información</span>
                            </button>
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
                nav_properties: 'Propiedades',
                nav_portal: 'Portal Inquilino',
                nav_platform: 'Plataforma',
                nav_contact: 'Contacto',
                btn_dashboard: 'Dashboard',
                btn_login: 'Iniciar Sesión',
                btn_register: 'Comenzar',
                hero_title_1: 'Gestión Inmobiliaria Inteligente para',
                hero_title_2: 'Portafolios Modernos.',
                hero_subtitle: 'Administra contratos vigentes, recargos por mora automáticos y cobros verificados. Conexión directa mediante enlace seguro para cada inquilino.',
                hero_cta_explore: 'Explorar Propiedades',
                hero_cta_portal: 'Ver Portal Inquilino',
                live_db_connected: 'Conexión Segura',
                stat_props: 'Propiedades',
                stat_leases: 'Contratos',
                stat_occupied: 'Ocupado',
                portfolio_badge: 'CATÁLOGO REAL',
                portfolio_title: 'Portafolio Inmobiliario',
                portfolio_desc: 'Inmuebles sincronizados directamente con los registros del sistema.',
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
                portal_badge: 'ACCESO SEGURO SIN PASSWORD',
                portal_title_1: 'Portal de Inquilinos',
                portal_desc: 'Elimina fricciones de contraseñas olvidadas. Cada inquilino registrado en la base de datos recibe un enlace criptográfico único para consultar estados de cuenta, liquidar rentas y radicar solicitudes de soporte técnico.',
                portal_feat_1_title: 'Cero Contraseñas, Máxima Seguridad',
                portal_feat_1_desc: 'Token criptográfico SHA-256 único por arrendatario.',
                portal_feat_2_title: 'Cálculo Automático de Recargos por Mora',
                portal_feat_2_desc: 'Evaluación exacta según los días de gracia estipulados en su contrato.',
                portal_feat_3_title: 'Solicitudes de Mantenimiento',
                portal_feat_3_desc: 'Radicación directa de incidencias con seguimiento de estado en vivo.',
                portal_welcome_tenant: 'Bienvenido/a,',
                portal_current_rent: 'Renta Mensual Acordada',
                portal_due_date: 'Próximo Vencimiento:',
                portal_late_fee_policy: 'Política de Mora Estipulada:',
                portal_no_active_lease: 'No hay contratos activos en este momento para la demostración.',
                nav_tenant_token_btn: 'Ingresar al Portal con Token',
                modal_token_title: 'Acceso al Portal del Inquilino',
                modal_token_desc: 'Ingresa tu token criptográfico único para acceder a tus contratos, recibos y solicitudes.',
                modal_token_placeholder: 'Pega tu token de acceso aquí...',
                modal_token_submit: 'Ingresar al Portal',
                modal_token_error: 'Por favor ingresa un token válido para continuar.',
                features_badge: 'ARQUITECTURA EMPRESARIAL',
                features_title: 'Potencia para Gestores Inmobiliarios y Arrendadores',
                features_subtitle: 'Diseñado para eliminar tareas manuales y garantizar trazabilidad en cada cobro.',
                feat_1_title: 'Motor de Recargos por Contrato',
                feat_1_desc: 'Configuración independiente por contrato: cargos fijos o porcentuales con días de gracia personalizables.',
                feat_2_title: 'Generación Oficial de Documentos en PDF',
                feat_2_desc: 'Contratos de arrendamiento, adendas legales y comprobantes de pago generados en tiempo real con validez formal.',
                feat_3_title: 'Gestión de Incidencias y Mantenimiento',
                feat_3_desc: 'Flujo centralizado para registrar solicitudes de inquilinos, clasificar urgencias y dar seguimiento a reparaciones.',
                feat_4_title: 'Recordatorios Automatizados',
                feat_4_desc: 'Notificaciones oportunas a inquilinos antes de vencimiento y avisos automáticos tras la aplicación de recargos.',
                feat_5_title: 'Seguridad y Respaldo',
                feat_5_desc: 'Arquitectura protegida con tokenización de accesos, roles de usuario y cifrado de datos sensibles.',
                feat_6_title: 'Auditoría Financiera y Ledger',
                feat_6_desc: 'Conciliación de pagos parciales, saldos pendientes y métricas de rendimiento por propiedad y portafolio global.',
                cta_banner_title: 'Comienza a gestionar tu portafolio de manera profesional',
                cta_banner_desc: 'Únete a la plataforma que automatiza contratos, rentas y solicitudes de mantenimiento con rigor corporativo.',
                btn_start_free: 'Crear Cuenta Gratis',
                footer_desc: 'Infraestructura empresarial de gestión de arrendamientos, liquidación de rentas con recargos por mora automatizados y portal seguro para arrendatarios.',
                footer_col_platform: 'Plataforma',
                all_rights_reserved: 'Todos los derechos reservados.',
                modal_rent: 'Renta',
                modal_close: 'Cerrar',
                modal_inquire: 'Contactar para Arrendar',
                modal_contact_title: 'Contacto Corporativo',
                modal_contact_desc: 'Agenda una demostración personalizada de la plataforma Nolascorent para tu portafolio de propiedades.',
                form_name: 'Nombre Completo',
                form_name_placeholder: 'Juan Pérez',
                form_email: 'Correo Corporativo',
                form_preferred_date: 'Fecha Preferida para Reunión',
                form_portfolio_size: 'Tamaño de Portafolio',
                form_submit: 'Solicitar Información',
                alert_payment_title: 'Simulación de Pago Exitosa',
                alert_payment_text: 'El motor de BalanceCalculator acreditó el pago y actualizó el saldo del contrato.',
                alert_contact_title: 'Solicitud Recibida',
                alert_contact_text: 'Un asesor corporativo de Nolascorent se pondrá en contacto a la brevedad.'
            },
            en: {
                nav_properties: 'Properties',
                nav_portal: 'Tenant Portal',
                nav_platform: 'Platform',
                nav_contact: 'Contact',
                btn_dashboard: 'Dashboard',
                btn_login: 'Log in',
                btn_register: 'Get Started',
                hero_title_1: 'Intelligent Property Management for',
                hero_title_2: 'Modern Portfolios.',
                hero_subtitle: 'Manage active leases, per-contract automated late fees, and verified rent collections. Instant single-link portal with cryptographic security for every tenant.',
                hero_cta_explore: 'Explore Portfolio',
                hero_cta_portal: 'View Tenant Portal',
                live_db_connected: 'Secure Connection',
                stat_props: 'Properties',
                stat_leases: 'Leases',
                stat_occupied: 'Occupied',
                portfolio_badge: 'LIVE PORTFOLIO',
                portfolio_title: 'Real Estate Portfolio',
                portfolio_desc: 'Units synchronized directly from the database registry.',
                units_registered: 'registered units',
                filter_city: 'City',
                filter_all_cities: 'All cities',
                filter_type: 'Property Type',
                filter_all_types: 'All types',
                filter_status: 'Status',
                filter_all_statuses: 'Any',
                status_available: 'Available',
                status_occupied: 'Occupied',
                filter_reset: 'Reset Filters',
                beds_short: 'Beds',
                baths_short: 'Baths',
                tenant_label: 'Tenant:',
                ready_to_lease: 'Ready for lease',
                view_property_details: 'View Full Specs',
                no_properties_found: 'No properties found matching your criteria in the database.',
                portal_badge: 'SECURE PASSWORDLESS ACCESS',
                portal_title_1: 'Tenant Portal',
                portal_desc: 'Eliminate forgotten password headaches. Every tenant in the database gets a cryptographic access link to check real balances, download official PDF contracts, and log maintenance tickets.',
                portal_feat_1_title: 'Zero Passwords, Enterprise Security',
                portal_feat_1_desc: 'Unique SHA-256 cryptographic token per tenant.',
                portal_feat_2_title: 'Automated Late Fee Calculation',
                portal_feat_2_desc: 'Per-lease grace period and percentage or flat late fee policies.',
                portal_feat_3_title: 'Maintenance Dispatch System',
                portal_feat_3_desc: 'Direct maintenance request filing with live dispatch tracking.',
                portal_welcome_tenant: 'Welcome,',
                portal_current_rent: 'Agreed Monthly Rent',
                portal_due_date: 'Next Due Date:',
                portal_late_fee_policy: 'Contract Late Fee Policy:',
                portal_no_active_lease: 'No active leases found for the demonstration at this moment.',
                nav_tenant_token_btn: 'Access Portal with Token',
                modal_token_title: 'Tenant Portal Access',
                modal_token_desc: 'Enter your unique cryptographic token to access leases, receipts, and requests.',
                modal_token_placeholder: 'Paste your access token here...',
                modal_token_submit: 'Access Portal',
                modal_token_error: 'Please enter a valid token to proceed.',
                features_badge: 'ENTERPRISE ARCHITECTURE',
                features_title: 'Built for High-Growth Landlords and Property Managers',
                features_subtitle: 'Designed to eliminate manual overhead and ensure auditability across all leases.',
                feat_1_title: 'Per-Contract Late Fee Engine',
                feat_1_desc: 'Individual terms: fixed or percentage late fees with customizable grace periods.',
                feat_2_title: 'Official PDF Contract & Receipt Engine',
                feat_2_desc: 'Automated standard lease agreements, addendums, and rent payment receipts.',
                feat_3_title: 'Maintenance Dispatch Workflow',
                feat_3_desc: 'Centralized ticketing for tenant repair requests, priority tiers, and vendor coordination.',
                feat_4_title: 'Automated Event Reminders',
                feat_4_desc: 'Timely reminders before rent due dates and automatic notices when late fees trigger.',
                feat_5_title: 'Security & Access Auditing',
                feat_5_desc: 'Hardened access tokenization, tenant segregation, and protected endpoints.',
                feat_6_title: 'Financial Ledger & Auditing',
                feat_6_desc: 'Partial payment support, past-due tracking, and consolidated portfolio cashflow metrics.',
                cta_banner_title: 'Start Managing Your Real Estate Portfolio Like an Enterprise',
                cta_banner_desc: 'Join the platform that automates leases, payments, and tenant workflows with corporate precision.',
                btn_start_free: 'Create Free Account',
                footer_desc: 'Enterprise property management infrastructure with per-lease automated fee calculations, digital contracts, and secure passwordless tenant portals.',
                footer_col_platform: 'Platform',
                all_rights_reserved: 'All rights reserved.',
                modal_rent: 'Rent',
                modal_close: 'Close',
                modal_inquire: 'Inquire to Lease',
                modal_contact_title: 'Corporate Consultation',
                modal_contact_desc: 'Schedule a personalized demonstration of Nolascorent for your real estate portfolio.',
                form_name: 'Full Name',
                form_name_placeholder: 'John Doe',
                form_email: 'Corporate Email',
                form_preferred_date: 'Preferred Meeting Date',
                form_portfolio_size: 'Portfolio Size',
                form_submit: 'Request Consultation',
                alert_payment_title: 'Payment Simulation Completed',
                alert_payment_text: 'The BalanceCalculator engine credited the simulated payment and updated the lease ledger.',
                alert_contact_title: 'Consultation Request Sent',
                alert_contact_text: 'A Nolascorent corporate representative will reach out to you shortly.'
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
                showPropertyModal(prop) {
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

                    if (fallbackNameEl) fallbackNameEl.textContent = prop.name;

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

                    if (window.bootstrap && window.bootstrap.Modal) {
                        const modal = new window.bootstrap.Modal(document.getElementById('propertyModal'));
                        modal.show();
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
        });
    </script>
</body>
</html>
