@props(['fullWidth' => false])
<!--
██╗  ██╗ █████╗ ███╗   ███╗███████╗████████╗███████╗██████╗     ███████╗ ██████╗ ███████╗████████╗██╗    ██╗ █████╗ ██████╗ ███████╗
██║  ██║██╔══██╗████╗ ████║██╔════╝╚══██╔══╝██╔════╝██╔══██╗    ██╔════╝██╔═══██╗██╔════╝╚══██╔══╝██║    ██║██╔══██╗██╔══██╗██╔════╝
███████║███████║██╔████╔██║███████╗   ██║   █████╗  ██████╔╝    ███████╗██║   ██║█████╗     ██║   ██║ █╗ ██║███████║██████╔╝█████╗  
██╔══██║██╔══██║██║╚██╔╝██║╚════██║   ██║   ██╔══╝  ██╔══██╗    ╚════██║██║   ██║██╔══╝     ██║   ██║███╗██║██╔══██║██╔══██╗██╔══╝  
██║  ██║██║  ██║██║ ╚═╝ ██║███████║   ██║   ███████╗██║  ██║    ███████║╚██████╔╝██║        ██║   ╚███╔███╔╝██║  ██║██║  ██║███████╗
╚═╝  ╚═╝╚═╝  ╚═╝╚═╝     ╚═╝╚══════╝   ╚═╝   ╚══════╝╚═╝  ╚═╝    ╚══════╝ ╚═════╝ ╚═╝        ╚═╝    ╚══╝╚══╝ ╚═╝  ╚═╝╚═╝  ╚═╝╚══════╝
-->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Nolascorent') }} — Portal Corporativo</title>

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
            --brand-border: #e2e8f0;
            --brand-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        .heading-font {
            font-family: 'Outfit', sans-serif;
        }

        .btn-corp-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            color: #ffffff;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 4px 14px 0 rgba(79, 70, 229, 0.35);
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
        }
        .btn-corp-primary:hover {
            background: linear-gradient(135deg, #4338ca 0%, #3730a3 100%);
            color: #ffffff;
            box-shadow: 0 6px 20px 0 rgba(79, 70, 229, 0.45);
            transform: translateY(-1px);
        }

        .lang-toggle-btn {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            padding: 4px 6px;
            display: inline-flex;
            align-items: center;
            gap: 2px;
            cursor: pointer;
            user-select: none;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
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
            background: #0f172a;
            color: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .auth-form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.08);
        }

        .live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #10b981;
            display: inline-block;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse-ring 2s infinite;
        }

        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .input-group-corporate .form-control {
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }
        .input-group-corporate .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }
    </style>
</head>
<body class="h-full bg-slate-50" x-data="authApp()">
    @if($fullWidth)
        <!-- Full-Width Executive Corporate Portal Layout -->
        <div class="min-vh-100 d-flex flex-column" style="background: linear-gradient(145deg, #f0f4ff 0%, #f8fafc 40%, #f0fdf4 100%);">

            <!-- Ambient background orbs -->
            <div style="position: fixed; top: -80px; right: -80px; width: 400px; height: 400px; background: rgba(79, 70, 229, 0.06); filter: blur(80px); border-radius: 50%; pointer-events: none; z-index: 0;"></div>
            <div style="position: fixed; bottom: 100px; left: -60px; width: 320px; height: 320px; background: rgba(16, 185, 129, 0.05); filter: blur(60px); border-radius: 50%; pointer-events: none; z-index: 0;"></div>

            <header style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid rgba(226, 232, 240, 0.8); position: sticky; top: 0; z-index: 100; box-shadow: 0 1px 8px rgba(15, 23, 42, 0.06);">
                <div class="container-fluid px-4 px-lg-5 py-3 d-flex justify-content-between align-items-center">
                    <a href="/" class="d-flex align-items-center gap-3 text-decoration-none">
                        <div class="d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #ffffff; box-shadow: 0 4px 10px rgba(15, 23, 42, 0.25);">
                            <i class="fa-solid fa-city" style="color: #818cf8; font-size: 1rem;"></i>
                        </div>
                        <div>
                            <div class="heading-font fw-bold" style="font-size: 1.25rem; color: #0f172a; letter-spacing: -0.03em; line-height: 1.1;">
                                Nolasco<span style="color: #4f46e5;">rent</span>
                            </div>
                            <div style="font-size: 0.62rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; margin-top: -1px;">
                                Portal del Inquilino
                            </div>
                        </div>
                    </a>

                    <div class="d-flex align-items-center gap-3">
                        <a href="/" class="d-none d-sm-inline-flex align-items-center gap-2 text-decoration-none rounded-pill px-3 py-1.5" style="background: rgba(15, 23, 42, 0.04); border: 1px solid #e2e8f0; color: #64748b; font-size: 0.8rem; font-weight: 600; transition: all 0.2s;">
                            <i class="fa-solid fa-arrow-left" style="font-size: 0.75rem;"></i>
                            <span x-text="t('auth_back_home')">Inicio</span>
                        </a>

                        <!-- Bilingual Language Switcher -->
                        <div class="lang-toggle-btn" @click="toggleLanguage()" role="button" :title="lang === 'es' ? 'Switch to English' : 'Cambiar a Español'">
                            <span class="lang-option" :class="{ 'active': lang === 'es' }">ES</span>
                            <span class="lang-option" :class="{ 'active': lang === 'en' }">EN</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-grow-1" style="position: relative; z-index: 1;">
                {{ $slot }}
            </main>

            <footer style="background: rgba(255,255,255,0.7); backdrop-filter: blur(10px); border-top: 1px solid rgba(226,232,240,0.8); padding: 1.25rem 0; text-align: center; color: #94a3b8; font-size: 0.78rem; position: relative; z-index: 1;">
                <div class="container">
                    <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
                        <span>&copy; {{ date('Y') }} Nolascorent</span>
                        <span style="color: #cbd5e1;">·</span>
                        <span><i class="fa-solid fa-shield-halved me-1" style="color: #10b981;"></i>Plataforma Segura</span>
                        <span style="color: #cbd5e1;">·</span>
                        <span x-text="t('all_rights_reserved')">Todos los derechos reservados.</span>
                    </div>
                </div>
            </footer>
        </div>
    @else
        @php
            $hasProperties = \Illuminate\Support\Facades\Schema::hasTable('properties');
            $hasLeases = \Illuminate\Support\Facades\Schema::hasTable('leases');
            $hasPayments = \Illuminate\Support\Facades\Schema::hasTable('payments');

            $authPropCount = $hasProperties ? \App\Models\Property::count() : 0;
            $authLeaseCount = $hasLeases ? \App\Models\Lease::where('status', 'active')->count() : 0;
            $authRevenueTotal = $hasPayments ? (float)\App\Models\Payment::where('status', 'paid')->sum('amount') : 0.0;
        @endphp

        <div class="min-vh-100 d-flex flex-column flex-lg-row">
            <!-- Left Side: Enterprise Showcase Panel (Visible on lg screens) -->
            <div class="col-lg-5 col-xl-4 d-none d-lg-flex flex-column justify-content-between p-5 text-white position-relative" style="background: linear-gradient(145deg, #090d16 0%, #0f172a 60%, #1e1b4b 100%);">
                <!-- Decorative Glow Elements -->
                <div class="position-absolute" style="top: 10%; left: 10%; width: 220px; height: 220px; background: rgba(79, 70, 229, 0.2); filter: blur(60px); border-radius: 50%;"></div>
                <div class="position-absolute" style="bottom: 10%; right: 10%; width: 200px; height: 200px; background: rgba(16, 185, 129, 0.15); filter: blur(60px); border-radius: 50%;"></div>

                <!-- Brand Header -->
                <div class="position-relative" style="z-index: 2;">
                    <a href="/" class="d-inline-flex align-items-center gap-3 text-decoration-none">
                        <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 12px; background: #1e293b; color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.15);">
                            <i class="fa-solid fa-city text-indigo-400" style="font-size: 1.25rem;"></i>
                        </div>
                        <div>
                            <div class="heading-font fw-bold" style="font-size: 1.4rem; color: #ffffff; letter-spacing: -0.03em;">
                                Nolasco<span style="color: #818cf8;">rent</span>
                            </div>
                            <div class="text-xs fw-semibold text-slate-400 text-uppercase tracking-wider" style="font-size: 0.65rem;">
                                Enterprise PropTech
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Middle Value Highlights -->
                <div class="my-auto py-5 position-relative" style="z-index: 2;">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); font-size: 0.75rem;">
                        <span class="live-dot"></span>
                        <span class="fw-bold tracking-wider text-uppercase" x-text="t('auth_badge_live')">SISTEMA CONECTADO EN VIVO</span>
                    </div>

                    <h2 class="heading-font fw-bold fs-2 text-white mb-3" style="line-height: 1.2;" x-text="t('auth_sidebar_title')">
                        Gestión inteligente y automatización para arrendadores exigentes.
                    </h2>
                    <p class="text-slate-300 small mb-4" x-text="t('auth_sidebar_desc')">
                        Toma el control de tu portafolio inmobiliario: contratos vigentes, recargos por mora automatizados y portal de autoservicio para tus arrendatarios.
                    </p>

                    <!-- Live Metrics Ticker from Real DB -->
                    <div class="p-3 rounded-3 mb-4" style="background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.12); backdrop-filter: blur(10px);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-slate-400 fw-semibold" x-text="t('auth_live_metrics_label')">Métricas en Tiempo Real:</span>
                            <span class="badge bg-emerald-500 bg-opacity-20 text-emerald-300 border border-emerald-500 border-opacity-30 rounded-pill small" x-text="t('auth_db_sync')">
                                BD SINCRONIZADA
                            </span>
                        </div>
                        <div class="row text-center g-2 pt-1">
                            <div class="col-4 border-end border-slate-700">
                                <div class="fw-bold fs-5 text-white">{{ $authPropCount }}</div>
                                <div class="small text-slate-400" style="font-size: 0.75rem;" x-text="t('stat_props')">Propiedades</div>
                            </div>
                            <div class="col-4 border-end border-slate-700">
                                <div class="fw-bold fs-5 text-white">{{ $authLeaseCount }}</div>
                                <div class="small text-slate-400" style="font-size: 0.75rem;" x-text="t('stat_leases')">Contratos</div>
                            </div>
                            <div class="col-4">
                                <div class="fw-bold fs-5 text-emerald-400">${{ number_format($authRevenueTotal, 0) }}</div>
                                <div class="small text-slate-400" style="font-size: 0.75rem;" x-text="t('stat_revenue_short')">Cobrado</div>
                            </div>
                        </div>
                    </div>

                    <!-- Feature checklist -->
                    <div class="d-flex flex-column gap-2 small text-slate-300">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-400"></i>
                            <span x-text="t('auth_feat_1')">Cálculo de mora por contrato con días de gracia</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-400"></i>
                            <span x-text="t('auth_feat_2')">Enlace seguro de 64 caracteres por inquilino</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-400"></i>
                            <span x-text="t('auth_feat_3')">Generación automática de contratos y recibos DomPDF</span>
                        </div>
                    </div>
                </div>

                <!-- Footer of Sidebar -->
                <div class="d-flex justify-content-between align-items-center text-slate-400 small pt-3 border-top border-slate-800 position-relative" style="z-index: 2;">
                    <span><i class="fa-solid fa-shield-halved me-1 text-emerald-400"></i> <span x-text="t('auth_security_badge')">Cifrado & Tokenización SHA-256</span></span>
                    <span>v{{ app()->version() }}</span>
                </div>
            </div>

            <!-- Right Side: Clean Modern Form Panel -->
            <div class="col-lg-7 col-xl-8 d-flex flex-column flex-grow-1 p-4 p-md-5 justify-content-between">
                <!-- Top Controls: Back to Home + Language Switcher -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="/" class="d-inline-flex align-items-center gap-2 text-decoration-none text-muted fw-semibold small py-1 px-3 rounded-pill bg-white border shadow-2xs">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span x-text="t('auth_back_home')">Volver al Inicio</span>
                    </a>

                    <!-- Bilingual Switcher Toggle -->
                    <div class="lang-toggle-btn" @click="toggleLanguage()" role="button" :title="lang === 'es' ? 'Switch to English' : 'Cambiar a Español'">
                        <span class="lang-option" :class="{ 'active': lang === 'es' }">ES</span>
                        <span class="lang-option" :class="{ 'active': lang === 'en' }">EN</span>
                    </div>
                </div>

                <!-- Central Form Container -->
                <div class="d-flex justify-content-center align-items-center my-auto py-3">
                    <div class="w-100" style="max-width: 460px;">
                        <!-- Mobile Logo (visible on small screens) -->
                        <div class="d-lg-none text-center mb-4">
                            <a href="/" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                                <div class="d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; border-radius: 10px; background: #0f172a; color: #ffffff;">
                                    <i class="fa-solid fa-city text-indigo-400"></i>
                                </div>
                                <span class="heading-font fw-bold text-dark fs-4">Nolasco<span style="color: #4f46e5;">rent</span></span>
                            </a>
                        </div>

                        <!-- Injected Form View Slot -->
                        <div class="auth-form-card p-4 p-md-5">
                            {{ $slot }}
                        </div>
                    </div>
                </div>

                <!-- Bottom Legal / Support Bar -->
                <div class="text-center text-muted small mt-4 mb-5 pb-4 mb-lg-0 pb-lg-0">
                    &copy; {{ date('Y') }} Nolascorent. <span x-text="t('all_rights_reserved')">Todos los derechos reservados.</span>
                </div>
            </div>
        </div>

        <!-- Mobile App-Style Fixed Bottom Dock for Auth Views -->
        <nav class="d-lg-none fixed-bottom border-top text-white shadow-lg"
             style="background: rgba(15, 23, 42, 0.95) !important; backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border-color: rgba(255, 255, 255, 0.1) !important; z-index: 1040; padding-bottom: env(safe-area-inset-bottom, 6px);"
             aria-label="Navegación Móvil Autenticación">
            <div class="row g-0 text-center py-1">
                <div class="col">
                    <a href="{{ route('home') }}" class="d-flex flex-column align-items-center justify-content-center py-1 text-decoration-none text-slate-400 hover:text-white transition">
                        <i class="fa-solid fa-house mb-1 text-slate-400" style="font-size: 1.05rem;"></i>
                        <span class="text-slate-400" style="font-size: 0.65rem;" x-text="lang === 'es' ? 'Inicio' : 'Home'">Inicio</span>
                    </a>
                </div>
                <div class="col">
                    <a href="{{ route('login') }}" class="d-flex flex-column align-items-center justify-content-center py-1 text-decoration-none transition {{ request()->routeIs('login') ? 'text-indigo-400 fw-bold' : 'text-slate-400 hover:text-white' }}">
                        <i class="fa-solid fa-arrow-right-to-bracket mb-1 {{ request()->routeIs('login') ? 'text-indigo-400' : 'text-slate-400' }}" style="font-size: 1.05rem;"></i>
                        <span class="{{ request()->routeIs('login') ? 'text-indigo-400' : 'text-slate-400' }}" style="font-size: 0.65rem;" x-text="lang === 'es' ? 'Ingresar' : 'Sign In'">Ingresar</span>
                    </a>
                </div>
                <div class="col">
                    <a href="{{ route('register') }}" class="d-flex flex-column align-items-center justify-content-center py-1 text-decoration-none transition {{ request()->routeIs('register') ? 'text-indigo-400 fw-bold' : 'text-slate-400 hover:text-white' }}">
                        <i class="fa-solid fa-user-plus mb-1 {{ request()->routeIs('register') ? 'text-indigo-400' : 'text-slate-400' }}" style="font-size: 1.05rem;"></i>
                        <span class="{{ request()->routeIs('register') ? 'text-indigo-400' : 'text-slate-400' }}" style="font-size: 0.65rem;" x-text="lang === 'es' ? 'Registro' : 'Sign Up'">Registro</span>
                    </a>
                </div>
                <div class="col">
                    <a href="{{ route('password.request') }}" class="d-flex flex-column align-items-center justify-content-center py-1 text-decoration-none transition {{ request()->routeIs('password.*') ? 'text-indigo-400 fw-bold' : 'text-slate-400 hover:text-white' }}">
                        <i class="fa-solid fa-key mb-1 {{ request()->routeIs('password.*') ? 'text-indigo-400' : 'text-slate-400' }}" style="font-size: 1.05rem;"></i>
                        <span class="{{ request()->routeIs('password.*') ? 'text-indigo-400' : 'text-slate-400' }}" style="font-size: 0.65rem;" x-text="lang === 'es' ? 'Recuperar' : 'Recovery'">Recuperar</span>
                    </a>
                </div>
            </div>
        </nav>
    @endif

    <!-- Bilingual i18n Dictionary & Logic for Auth and Corporate Portal Views -->
    <script>
        const authI18n = {
            es: {
                auth_badge_live: 'SISTEMA CONECTADO EN VIVO',
                auth_sidebar_title: 'Gestión inteligente y automatización para arrendadores exigentes.',
                auth_sidebar_desc: 'Toma el control de tu portafolio inmobiliario: contratos vigentes, recargos por mora automatizados y portal de autoservicio para tus arrendatarios.',
                auth_live_metrics_label: 'Métricas en Tiempo Real:',
                auth_db_sync: 'BD SINCRONIZADA',
                stat_props: 'Propiedades',
                stat_leases: 'Contratos',
                stat_revenue_short: 'Cobrado',
                auth_feat_1: 'Cálculo de mora por contrato con días de gracia',
                auth_feat_2: 'Enlace seguro de 64 caracteres por inquilino',
                auth_feat_3: 'Generación automática de contratos y recibos DomPDF',
                auth_security_badge: 'Cifrado & Tokenización SHA-256',
                auth_back_home: 'Volver al Inicio',
                all_rights_reserved: 'Todos los derechos reservados.',
                
                // Login View
                login_title: 'Iniciar Sesión',
                login_subtitle: 'Acceso para administradores y propietarios.',
                login_email_label: 'Correo Electrónico',
                login_password_label: 'Contraseña',
                login_remember_me: 'Recordarme en este dispositivo',
                login_forgot_password: '¿Olvidaste tu contraseña?',
                login_submit_btn: 'Ingresar al Dashboard',
                login_no_account: '¿No tienes cuenta aún?',
                login_register_link: 'Regístrate aquí',
                login_tenant_notice: '¿Eres inquilino? Accede mediante tu enlace seguro sin contraseña enviado por tu arrendador.',

                // Register View
                register_title: 'Crear Cuenta de Propietario',
                register_subtitle: 'Comienza a gestionar tu portafolio y contratos en minutos.',
                register_name_label: 'Nombre Completo',
                register_email_label: 'Correo Electrónico',
                register_password_label: 'Contraseña',
                register_confirm_label: 'Confirmar Contraseña',
                register_submit_btn: 'Crear Cuenta Gratuita',
                register_has_account: '¿Ya tienes una cuenta?',
                register_login_link: 'Inicia sesión',

                // Forgot Password View
                forgot_title: 'Recuperar Contraseña',
                forgot_desc: 'Ingresa tu correo y te enviaremos un enlace seguro para restablecer tu contraseña.',
                forgot_submit_btn: 'Enviar Enlace de Recuperación',
                forgot_back_to_login: 'Regresar a Iniciar Sesión',

                // Reset Password View
                reset_title: 'Establecer Nueva Contraseña',
                reset_subtitle: 'Ingresa tu nueva contraseña para recuperar el acceso a tu cuenta.',
                reset_submit_btn: 'Restablecer Contraseña',

                // Confirm Password View
                confirm_title: 'Confirmar Contraseña',
                confirm_desc: 'Esta es un área protegida del sistema. Por favor confirma tu contraseña para continuar.',
                confirm_submit_btn: 'Confirmar Acceso',

                // Verify Email View
                verify_title: 'Verificar Correo Electrónico',
                verify_desc: '¡Gracias por unirte a Nolascorent! Te hemos enviado un enlace de verificación a tu correo. Haz clic en él para activar tu cuenta.',
                verify_resent: 'Se ha enviado un nuevo enlace de verificación a tu dirección de correo.',
                verify_resend_btn: 'Reenviar Correo de Verificación',
                verify_logout_btn: 'Cerrar Sesión',

                // Tenant Corporate Portal
                tp_badge_live: 'PORTAL CORPORATIVO · ACCESO CRIPTOGRÁFICO',
                tp_welcome: 'Bienvenido/a a tu Portal',
                tp_token_single: 'Enlace Único de 64 Caracteres',
                tp_copy_link: 'Copiar Enlace Seguro',
                tp_copied: '¡Copiado!',
                tp_req_maintenance: '+ Solicitar Mantenimiento',
                tp_my_leases: 'Inmuebles y Contratos Activos',
                tp_monthly_rent: 'Renta Mensual',
                tp_total_due: 'Total Exigible',
                tp_total_paid: 'Total Pagado',
                tp_balance: 'Balance Pendiente',
                tp_current: 'Al día',
                tp_period: 'Período',
                tp_late_fee: 'Política de Mora',
                tp_payments_title: 'Historial de Pagos y Recaudación',
                tp_tbl_due: 'Vencimiento',
                tp_tbl_amount: 'Renta',
                tp_tbl_late: 'Mora',
                tp_tbl_total: 'Total',
                tp_tbl_status: 'Estado',
                tp_tbl_receipt: 'Recibo',
                tp_documents_title: 'Documentos y Contratos Digitales',
                tp_no_docs: 'No hay documentos adjuntos aún.',
                tp_download_pdf: 'Descargar PDF',
                tp_maintenance_title: 'Solicitudes de Mantenimiento',
                tp_no_maint: 'No tienes incidencias o solicitudes registradas.',
                tp_view_all: 'Ver todas',
                tp_back_portal: 'Volver al Portal'
            },
            en: {
                auth_badge_live: 'LIVE CONNECTED SYSTEM',
                auth_sidebar_title: 'Intelligent management and automation for modern landlords.',
                auth_sidebar_desc: 'Take control of your real estate portfolio: active leases, automated late fees, and frictionless self-service tenant portals.',
                auth_live_metrics_label: 'Real-Time Metrics:',
                auth_db_sync: 'DATABASE SYNCED',
                stat_props: 'Properties',
                stat_leases: 'Leases',
                stat_revenue_short: 'Collected',
                auth_feat_1: 'Per-contract late fee calculation with grace periods',
                auth_feat_2: 'Secure 64-character tokenized link per tenant',
                auth_feat_3: 'Automated DomPDF digital leases and payment receipts',
                auth_security_badge: 'SHA-256 Tokenization & SSL',
                auth_back_home: 'Back to Home',
                all_rights_reserved: 'All rights reserved.',

                // Login View
                login_title: 'Welcome Back',
                login_subtitle: 'Access for property owners and managers.',
                login_email_label: 'Email Address',
                login_password_label: 'Password',
                login_remember_me: 'Remember me on this device',
                login_forgot_password: 'Forgot your password?',
                login_submit_btn: 'Sign In to Dashboard',
                login_no_account: "Don't have an account yet?",
                login_register_link: 'Sign up here',
                login_tenant_notice: 'Are you a tenant? Use your passwordless direct link provided by your landlord.',

                // Register View
                register_title: 'Create Landlord Account',
                register_subtitle: 'Start managing your properties and leases in minutes.',
                register_name_label: 'Full Name',
                register_email_label: 'Email Address',
                register_password_label: 'Password',
                register_confirm_label: 'Confirm Password',
                register_submit_btn: 'Create Free Account',
                register_has_account: 'Already have an account?',
                register_login_link: 'Sign in',

                // Forgot Password View
                forgot_title: 'Reset Your Password',
                forgot_desc: 'Enter your email address and we will send you a secure password reset link.',
                forgot_submit_btn: 'Send Reset Link',
                forgot_back_to_login: 'Back to Sign In',

                // Reset Password View
                reset_title: 'Set New Password',
                reset_subtitle: 'Enter your new credentials to regain access to your account.',
                reset_submit_btn: 'Reset Password',

                // Confirm Password View
                confirm_title: 'Confirm Password',
                confirm_desc: 'This is a secure area of the system. Please confirm your password to proceed.',
                confirm_submit_btn: 'Confirm Access',

                // Verify Email View
                verify_title: 'Verify Your Email',
                verify_desc: 'Thanks for signing up for Nolascorent! We sent a verification link to your email address. Please click it to activate your account.',
                verify_resent: 'A new verification link has been sent to your email address.',
                verify_resend_btn: 'Resend Verification Email',
                verify_logout_btn: 'Log Out',

                // Tenant Corporate Portal
                tp_badge_live: 'CORPORATE PORTAL · CRYPTOGRAPHIC ACCESS',
                tp_welcome: 'Welcome to your Tenant Portal',
                tp_token_single: 'Secure 64-Character Token',
                tp_copy_link: 'Copy Secure Link',
                tp_copied: 'Copied!',
                tp_req_maintenance: '+ Request Maintenance',
                tp_my_leases: 'Active Units & Leases',
                tp_monthly_rent: 'Monthly Rent',
                tp_total_due: 'Total Due',
                tp_total_paid: 'Total Paid',
                tp_balance: 'Outstanding Balance',
                tp_current: 'Paid up',
                tp_period: 'Lease Period',
                tp_late_fee: 'Late Fee Policy',
                tp_payments_title: 'Payment & Collection Ledger',
                tp_tbl_due: 'Due Date',
                tp_tbl_amount: 'Rent',
                tp_tbl_late: 'Late Fee',
                tp_tbl_total: 'Total',
                tp_tbl_status: 'Status',
                tp_tbl_receipt: 'Receipt',
                tp_documents_title: 'Digital Legal Documents',
                tp_no_docs: 'No documents attached yet.',
                tp_download_pdf: 'Download PDF',
                tp_maintenance_title: 'Maintenance Service Requests',
                tp_no_maint: 'No maintenance requests submitted yet.',
                tp_view_all: 'View all',
                tp_back_portal: 'Back to Portal'
            }
        };

        function authApp() {
            return {
                lang: localStorage.getItem('nolascorent_lang') || 'es',
                t(key) {
                    return (authI18n[this.lang] && authI18n[this.lang][key]) || (authI18n['es'][key] || key);
                },
                toggleLanguage() {
                    this.lang = this.lang === 'es' ? 'en' : 'es';
                    localStorage.setItem('nolascorent_lang', this.lang);
                }
            };
        }
    </script>
</body>
</html>
