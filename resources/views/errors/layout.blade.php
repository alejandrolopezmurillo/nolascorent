<!--
██╗  ██╗ █████╗ ███╗   ███╗███████╗████████╗███████╗██████╗     ███████╗ ██████╗ ███████╗████████╗██╗    ██╗ █████╗ ██████╗ ███████╗
██║  ██║██╔══██╗████╗ ████║██╔════╝╚══██╔══╝██╔════╝██╔══██╗    ██╔════╝██╔═══██╗██╔════╝╚══██╔══╝██║    ██║██╔══██╗██╔══██╗██╔════╝
███████║███████║██╔████╔██║███████╗   ██║   █████╗  ██████╔╝    ███████╗██║   ██║█████╗     ██║   ██║ █╗ ██║███████║██████╔╝█████╗  
██╔══██║██╔══██║██║╚██╔╝██║╚════██║   ██║   ██╔══╝  ██╔══██╗    ╚════██║██║   ██║██╔══╝     ██║   ██║███╗██║██╔══██║██╔══██╗██╔══╝  
██║  ██║██║  ██║██║ ╚═╝ ██║███████║   ██║   ███████╗██║  ██║    ███████║╚██████╔╝██║        ██║   ╚███╔███╔╝██║  ██║██║  ██║███████╗
╚═╝  ╚═╝╚═╝  ╚═╝╚═╝     ╚═╝╚══════╝   ╚═╝   ╚══════╝╚═╝  ╚═╝    ╚══════╝ ╚═════╝ ╚═╝        ╚═╝    ╚══╝╚══╝ ╚═╝  ╚═╝╚═╝  ╚═╝╚══════╝
-->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — @yield('title') · Nolascorent Enterprise</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@600;700;800;900&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <style>
        :root {
            --brand-primary: #4f46e5;
            --brand-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #090d16 0%, #0f172a 50%, #1e1b4b 100%);
            min-height: 100vh;
            color: #f8fafc;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .heading-font {
            font-family: 'Outfit', sans-serif;
        }
        .mono-font {
            font-family: 'JetBrains Mono', monospace;
        }
        .error-card {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 40px rgba(79, 70, 229, 0.15);
        }
        .glow-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 1;
            pointer-events: none;
        }
        .lang-switch-btn {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #cbd5e1;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .lang-switch-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }
        .error-code-glow {
            font-size: clamp(5rem, 15vw, 9rem);
            line-height: 1;
            font-weight: 900;
            letter-spacing: -2px;
            background: linear-gradient(135deg, #ffffff 30%, #a5b4fc 70%, #6366f1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 80px rgba(99, 102, 241, 0.4);
        }
    </style>
</head>
<body x-data="{ currentLang: localStorage.getItem('nolascorent_lang') || 'es' }">
    <!-- Ambient Lighting -->
    <div class="glow-orb" style="top: -100px; left: 10%; width: 350px; height: 350px; background: rgba(79, 70, 229, 0.2);"></div>
    <div class="glow-orb" style="bottom: 50px; right: 10%; width: 320px; height: 320px; background: rgba(244, 63, 94, 0.15);"></div>

    <!-- Header / Brand Nav -->
    <header class="py-4 px-4 px-md-5 position-relative" style="z-index: 10;">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2.5 text-decoration-none text-white">
                <div class="w-10 h-10 rounded-3 bg-gradient-to-tr from-indigo-600 to-violet-500 d-flex align-items-center justify-content-center fw-black fs-5 shadow-sm" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                    N
                </div>
                <div class="d-flex flex-column">
                    <span class="fw-bold tracking-tight text-white heading-font fs-5 leading-none">Nolasco<span class="text-indigo-400">rent</span></span>
                    <span class="text-slate-400 fw-medium text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.08em;">Enterprise Real Estate</span>
                </div>
            </a>

            <!-- Bilingual Switcher -->
            <button type="button" @click="currentLang = (currentLang === 'es' ? 'en' : 'es'); localStorage.setItem('nolascorent_lang', currentLang)" class="lang-switch-btn d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-globe"></i>
                <span x-text="currentLang === 'es' ? '🇪🇸 Español' : '🇺🇸 English'"></span>
            </button>
        </div>
    </header>

    <!-- Main Center Error Container -->
    <main class="my-auto py-5 position-relative" style="z-index: 10;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-7">
                    <div class="error-card p-4 p-md-5 text-center position-relative">
                        <!-- HTTP Code Badge -->
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill mb-3" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); font-size: 0.8rem;">
                            <span class="d-inline-block rounded-circle" style="width: 8px; height: 8px; background: @yield('color', '#4f46e5');"></span>
                            <span class="text-uppercase fw-bold tracking-wider text-slate-300">HTTP Status @yield('code')</span>
                        </div>

                        <!-- Big Illuminated Code -->
                        <div class="error-code-glow heading-font mb-2">
                            @yield('code')
                        </div>

                        <!-- Title (Bilingual) -->
                        <h2 class="heading-font fw-bold fs-2 text-white mb-2">
                            <span x-show="currentLang === 'es'">@yield('title_es', View::yieldContent('title'))</span>
                            <span x-show="currentLang === 'en'">@yield('title_en', View::yieldContent('title'))</span>
                        </h2>

                        <!-- Explanatory Message (Bilingual) -->
                        <p class="text-slate-300 fs-6 mb-4 mx-auto" style="max-width: 520px; line-height: 1.6;">
                            <span x-show="currentLang === 'es'">@yield('message_es')</span>
                            <span x-show="currentLang === 'en'">@yield('message_en')</span>
                        </p>

                        <!-- Diagnostic / Context Box -->
                        <div class="p-3 rounded-3 bg-slate-950 bg-opacity-60 border border-slate-800 text-slate-400 small mb-4 mx-auto text-start mono-font" style="max-width: 520px; font-size: 0.78rem;">
                            <div class="d-flex justify-content-between align-items-center border-bottom border-slate-800 pb-1.5 mb-1.5">
                                <span class="text-slate-400"><i class="fa-solid fa-server me-1"></i> Incident Audit ID:</span>
                                <span class="text-indigo-400 fw-bold">ERR-{{ strtoupper(substr(md5(url()->current() . now()->format('YmdH')), 0, 8)) }}</span>
                            </div>
                            <div class="text-truncate">
                                <span class="text-slate-500">Path:</span> {{ request()->path() ?: '/' }}
                            </div>
                            <div>
                                <span class="text-slate-500">Timestamp:</span> {{ now()->toIso8601String() }}
                            </div>
                        </div>

                        <!-- Navigation Action Buttons -->
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <button type="button" onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ route('home') }}'" class="btn btn-outline-light rounded-pill px-4 py-2.5 small fw-semibold shadow-2xs">
                                <i class="fa-solid fa-arrow-left me-1.5"></i>
                                <span x-text="currentLang === 'es' ? 'Regresar a la página anterior' : 'Go back to previous page'">Regresar</span>
                            </button>

                            @auth
                                <a href="{{ route('dashboard') }}" class="btn text-white rounded-pill px-4 py-2.5 small fw-semibold shadow-sm" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); border: 1px solid rgba(255, 255, 255, 0.2);">
                                    <i class="fa-solid fa-chart-line me-1.5"></i>
                                    <span x-text="currentLang === 'es' ? 'Ir al Panel Principal' : 'Go to Dashboard'">Ir al Panel</span>
                                </a>
                            @else
                                <a href="{{ route('home') }}" class="btn text-white rounded-pill px-4 py-2.5 small fw-semibold shadow-sm" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); border: 1px solid rgba(255, 255, 255, 0.2);">
                                    <i class="fa-solid fa-house me-1.5"></i>
                                    <span x-text="currentLang === 'es' ? 'Ir al Inicio' : 'Go to Home'">Ir al Inicio</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-4 text-center text-slate-500 small position-relative" style="z-index: 10; font-size: 0.75rem;">
        &copy; {{ date('Y') }} Nolascorent. Enterprise PropTech Security Architecture.
    </footer>
</body>
</html>
