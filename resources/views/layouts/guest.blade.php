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
            background: #4f46e5;
            color: #ffffff;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 12px;
            border: 1px solid #4f46e5;
            box-shadow: 0 1px 2px rgba(55, 48, 163, 0.3), 0 10px 22px -12px rgba(79, 70, 229, 0.75);
            transition: background-color 0.15s ease, border-color 0.15s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
        }
        .btn-corp-primary:hover {
            background: #3730a3;
            border-color: #3730a3;
            color: #ffffff;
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
            background: transparent;
        }

        .auth-photo-panel {
            background-image:
                linear-gradient(180deg, rgba(11, 19, 36, 0.62) 0%, rgba(11, 19, 36, 0.28) 34%, rgba(11, 19, 36, 0.94) 100%),
                url('/images/modern_luxury_apartment.jpg');
            background-size: cover;
            background-position: center;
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
            border-radius: 10px;
            border: 1px solid #cfd6e2;
            padding: 12px 14px;
            font-size: 0.95rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .input-group-corporate .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }
    </style>
    <x-ui-styles />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..800&display=swap" rel="stylesheet">
    <style>
        /* Sign-in, registration and password pages share the landing identity: deep teal, brass, limestone, Archivo. */
        .lpx-auth { --lpx-ink: #12343b; --lpx-ink-2: #0c262c; --lpx-stone: #eef2ef; --lpx-brass: #c2902f; --lpx-brass-dark: #9c7224; --lpx-line: #d5dcd8; --nr-brand: #12343b; background: var(--lpx-stone); font-family: 'Archivo', 'Plus Jakarta Sans', system-ui, sans-serif; }
        .lpx-auth .heading-font, .lpx-auth h1, .lpx-auth h2 { font-family: 'Archivo', system-ui, sans-serif; font-stretch: 75%; font-variation-settings: 'wdth' 75; font-weight: 800 !important; letter-spacing: -0.01em; color: var(--lpx-ink); }
        .lpx-auth .auth-photo-panel h2, .lpx-auth .auth-photo-panel .heading-font { color: #fff; }
        .lpx-auth .lpx-auth-rent { color: var(--lpx-brass); }
        .lpx-auth .auth-photo-panel { background-image: linear-gradient(180deg, rgba(12, 38, 44, .55) 0%, rgba(12, 38, 44, .25) 34%, rgba(12, 38, 44, .94) 100%), url('/images/modern_luxury_apartment.jpg'); }
        .lpx-auth .auth-photo-panel .fa-check { color: var(--lpx-brass) !important; }
        .lpx-auth .btn-corp-primary { background: var(--lpx-ink); border-color: var(--lpx-ink); border-radius: 10px; font-weight: 650; }
        .lpx-auth .btn-corp-primary:hover { background: var(--lpx-ink-2); border-color: var(--lpx-ink-2); }
        .lpx-auth a[style*="--nr-brand"], .lpx-auth a.text-indigo-600 { color: var(--lpx-brass-dark) !important; font-weight: 650; }
        .lpx-auth .form-control { border-radius: 10px; border-color: var(--lpx-line); background: #fff; }
        .lpx-auth .form-control:focus { border-color: var(--lpx-ink); box-shadow: 0 0 0 3px rgba(194, 144, 47, .3); }
        .lpx-auth .form-check-input:checked { background-color: var(--lpx-ink); border-color: var(--lpx-ink); }
        .lpx-auth .lang-option.active { background: var(--lpx-ink) !important; color: #fff !important; }
        .lpx-auth .nr-btn { border-color: var(--lpx-line); }
        .lpx-auth ~ nav .text-indigo-400, nav .text-indigo-400 { color: var(--lpx-brass, #c2902f) !important; }
    </style>
</head>
<body class="h-full" x-data="authApp()">
    @if($fullWidth)
        <!-- Full-Width Executive Corporate Portal Layout -->
        <div class="nr-app min-vh-100 d-flex flex-column" style="background: var(--nr-canvas);">
            <header style="background: #ffffff; border-bottom: 1px solid var(--nr-line); position: sticky; top: 0; z-index: 100;">
                <div class="nr-portal-wrap py-3 d-flex justify-content-between align-items-center">
                    <a href="/" class="d-flex align-items-center text-decoration-none">
                        <div>
                            <div class="heading-font fw-bold" style="font-size: 1.25rem; color: #0f172a; letter-spacing: -0.03em; line-height: 1.1;">
                                Nolasco<span style="color: #4f46e5;">rent</span>
                            </div>
                            <div style="font-size: 0.74rem; color: var(--nr-muted); font-weight: 500;" x-text="lang === 'es' ? 'Portal del inquilino' : 'Tenant portal'">
                                Portal del inquilino
                            </div>
                        </div>
                    </a>

                    <div class="d-flex align-items-center gap-3">
                        <a href="/" class="nr-btn d-none d-sm-inline-flex" style="padding: 6px 12px;">
                            <i class="fa-solid fa-arrow-left" style="font-size: 0.72rem;"></i>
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

            <footer style="background: #ffffff; border-top: 1px solid var(--nr-line); padding: 1.1rem 0; text-align: center; color: var(--nr-faint); font-size: 0.78rem;">
                <div class="nr-portal-wrap">
                    &copy; {{ date('Y') }} Nolascorent. <span x-text="t('all_rights_reserved')">Todos los derechos reservados.</span>
                </div>
            </footer>
        </div>
    @else
        <div class="lpx-auth min-vh-100 d-flex flex-column flex-lg-row">
            <!-- Left side: photograph with the product promise (lg screens) -->
            <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 text-white position-relative auth-photo-panel">

                <!-- Brand Header -->
                <div class="position-relative" style="z-index: 2;">
                    <a href="/" class="d-inline-flex align-items-center text-decoration-none">
                        <div>
                            <div class="heading-font fw-bold" style="font-size: 1.4rem; color: #ffffff; letter-spacing: -0.03em;">
                                Nolasco<span class="lpx-auth-rent">rent</span>
                            </div>
                            <div style="font-size: 0.78rem; color: rgba(255,255,255,0.75); font-weight: 500;" x-text="lang === 'es' ? 'Gestión de rentas' : 'Rental management'">
                                Gestión de rentas
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Promise, anchored to the bottom of the photograph -->
                <div class="position-relative" style="z-index: 2; max-width: 520px;">
                    <h2 class="heading-font fw-semibold text-white mb-3" style="font-size: clamp(1.9rem, 2.6vw, 2.6rem); line-height: 1.12;" x-text="t('auth_sidebar_title')">
                        Tus propiedades, contratos y cobros en un solo lugar.
                    </h2>
                    <p class="mb-4" style="color: rgba(255,255,255,0.82); font-size: 1rem; line-height: 1.6;" x-text="t('auth_sidebar_desc')">
                        Genera los cobros del mes, aplica la mora de cada contrato y entrega recibos verificables sin hojas de cálculo.
                    </p>

                    <ul class="list-unstyled d-grid gap-2 mb-0" style="color: #ffffff; font-size: 0.92rem;">
                        <li class="d-flex align-items-center gap-3"><i class="fa-solid fa-check" style="color: var(--nr-lamp);"></i> <span x-text="lang === 'es' ? 'Cobros mensuales y recargos por mora automáticos' : 'Automatic monthly charges and late fees'">Cobros mensuales y recargos por mora automáticos</span></li>
                        <li class="d-flex align-items-center gap-3"><i class="fa-solid fa-check" style="color: var(--nr-lamp);"></i> <span x-text="lang === 'es' ? 'Recibos oficiales con código QR verificable' : 'Official receipts with verifiable QR code'">Recibos oficiales con código QR verificable</span></li>
                        <li class="d-flex align-items-center gap-3"><i class="fa-solid fa-check" style="color: var(--nr-lamp);"></i> <span x-text="lang === 'es' ? 'Portal de autoservicio para tus inquilinos' : 'Self-service portal for your tenants'">Portal de autoservicio para tus inquilinos</span></li>
                    </ul>
                </div>
            </div>

            <!-- Right Side: Clean Modern Form Panel -->
            <div class="col-lg-6 d-flex flex-column flex-grow-1 p-4 p-md-5 justify-content-between">
                <!-- Top Controls: Back to Home + Language Switcher -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="/" class="nr-btn" style="padding: 6px 12px;">
                        <i class="fa-solid fa-arrow-left" style="font-size: 0.72rem;"></i>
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
                    <div class="w-100" style="max-width: 400px;">
                        <!-- Mobile Logo (visible on small screens) -->
                        <div class="d-lg-none text-center mb-4">
                            <a href="/" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                                <span class="heading-font fw-bold text-dark fs-4">Nolasco<span class="lpx-auth-rent">rent</span></span>
                            </a>
                        </div>

                        <!-- Injected Form View Slot -->
                        <div class="auth-form-card">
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
                auth_sidebar_title: 'Tus propiedades, contratos y cobros en un solo lugar.',
                auth_sidebar_desc: 'Genera los cobros del mes, aplica la mora de cada contrato y entrega recibos verificables sin hojas de cálculo.',

                auth_security_badge: 'Cifrado & Tokenización SHA-256',
                auth_back_home: 'Volver al inicio',
                all_rights_reserved: 'Todos los derechos reservados.',
                
                // Login View
                login_title: 'Iniciar Sesión',
                login_subtitle: 'Acceso para administradores y propietarios.',
                login_email_label: 'Correo Electrónico',
                login_password_label: 'Contraseña',
                login_remember_me: 'Recordarme en este dispositivo',
                login_forgot_password: '¿Olvidaste tu contraseña?',
                login_submit_btn: 'Ingresar',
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
                tp_badge_live: 'Acceso privado',
                tp_welcome: 'Tu portal de inquilino',
                tp_token_single: 'Enlace Único de 64 Caracteres',
                tp_copy_link: 'Copiar enlace',
                tp_copied: '¡Copiado!',
                tp_req_maintenance: 'Solicitar mantenimiento',
                tp_my_leases: 'Tu vivienda y contrato',
                tp_monthly_rent: 'Renta mensual',
                tp_total_due: 'Total cobrado',
                tp_total_paid: 'Pagado',
                tp_balance: 'Saldo pendiente',
                tp_current: 'Al día',
                tp_period: 'Período',
                tp_late_fee: 'Recargo por mora',
                tp_payments_title: 'Pagos y recibos',
                tp_tbl_due: 'Vencimiento',
                tp_tbl_amount: 'Renta',
                tp_tbl_late: 'Mora',
                tp_tbl_total: 'Total',
                tp_tbl_status: 'Estado',
                tp_tbl_receipt: 'Recibo',
                tp_documents_title: 'Documentos',
                tp_no_docs: 'Tu arrendador aún no ha compartido documentos.',
                tp_download_pdf: 'Descargar',
                tp_maintenance_title: 'Mantenimiento',
                tp_no_maint: 'No tienes solicitudes abiertas.',
                tp_view_all: 'Ver todas',
                tp_back_portal: 'Volver al Portal'
            },
            en: {
                auth_badge_live: 'LIVE CONNECTED SYSTEM',
                auth_sidebar_title: 'Your properties, leases and rent collection in one place.',
                auth_sidebar_desc: 'Generate the month’s charges, apply each lease’s late fee and issue verifiable receipts without spreadsheets.',

                auth_security_badge: 'SHA-256 Tokenization & SSL',
                auth_back_home: 'Back to home',
                all_rights_reserved: 'All rights reserved.',

                // Login View
                login_title: 'Sign in',
                login_subtitle: 'Access for property owners and managers.',
                login_email_label: 'Email Address',
                login_password_label: 'Password',
                login_remember_me: 'Remember me on this device',
                login_forgot_password: 'Forgot your password?',
                login_submit_btn: 'Sign in',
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
                tp_badge_live: 'Private access',
                tp_welcome: 'Your tenant portal',
                tp_token_single: 'Secure 64-Character Token',
                tp_copy_link: 'Copy link',
                tp_copied: 'Copied!',
                tp_req_maintenance: 'Request maintenance',
                tp_my_leases: 'Your home and lease',
                tp_monthly_rent: 'Monthly rent',
                tp_total_due: 'Total charged',
                tp_total_paid: 'Paid',
                tp_balance: 'Balance due',
                tp_current: 'Paid up',
                tp_period: 'Lease period',
                tp_late_fee: 'Late fee',
                tp_payments_title: 'Payments and receipts',
                tp_tbl_due: 'Due date',
                tp_tbl_amount: 'Rent',
                tp_tbl_late: 'Late fee',
                tp_tbl_total: 'Total',
                tp_tbl_status: 'Status',
                tp_tbl_receipt: 'Receipt',
                tp_documents_title: 'Documents',
                tp_no_docs: 'Your landlord has not shared any documents yet.',
                tp_download_pdf: 'Download',
                tp_maintenance_title: 'Maintenance',
                tp_no_maint: 'You have no open requests.',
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
