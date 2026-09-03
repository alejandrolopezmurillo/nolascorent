<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nolascorent — Gestión 2D Moderna para Landlords</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --primary:#6366f1; --primary-soft:#eef2ff; --accent:#f59e0b; --ink:#0f172a; --muted:#64748b; --card:#ffffff; --bg:#f8fafc; }
        body { background: var(--bg); color: var(--ink); font-family: 'Plus Jakarta Sans','Figtree',sans-serif; }
        .flat-card { background: var(--card); border: 1.5px solid #e2e8f0; border-radius: 20px; }
        .flat-card:hover { border-color: #cbd5e1; transform: translateY(-2px); transition: all .2s; }
        .flat-btn-primary { background: var(--primary); color:white; border-radius: 999px; padding: 12px 28px; font-weight: 700; border: none; }
        .flat-btn-primary:hover { background: #4f46e5; color:white; }
        .flat-btn-ghost { background: white; border: 1.5px solid #e2e8f0; border-radius: 999px; padding: 12px 28px; font-weight: 600; }
        .icon-box { width: 48px; height: 48px; border-radius: 14px; display:flex; align-items:center; justify-content:center; font-size: 20px; }
        .swiper { width: 100%; height: 520px; border-radius: 24px; overflow:hidden; }
        @media (max-width: 768px){ .swiper { height: 560px; } }
        .swiper-slide { display:flex; align-items:center; }
        .masonry-grid { margin: 0 auto; }
        .masonry-item { width: 31%; margin-bottom: 20px; }
        @media (max-width: 768px){ .masonry-item{ width:48%; } }
        @media (max-width: 576px){ .masonry-item{ width:100%; } }
        .odometer { font-size: 2.6rem; font-weight: 800; letter-spacing: -1px; }
        .flat-nav { background: rgba(255,255,255,0.9); backdrop-filter: blur(12px); border-bottom: 1.5px solid #e2e8f0; }
        .flat-badge { background: var(--primary-soft); color: var(--primary); border-radius: 999px; padding: 6px 14px; font-weight: 700; font-size: 12px; letter-spacing: .5px; }
        /* 2D flat illustration */
        .flat-illustration { background: white; border: 1.5px solid #e2e8f0; border-radius: 24px; padding: 24px; position:relative; overflow:hidden; }
        .flat-house { width: 100%; height: 220px; background: #eef2ff; border-radius: 16px; position:relative; display:flex; align-items:flex-end; justify-content:center; overflow:hidden; }
        .flat-house::before{ content:""; position:absolute; top:24px; left:50%; transform:translateX(-50%); width: 140px; height: 90px; background:#6366f1; border-radius: 12px 12px 0 0; }
        .flat-house::after{ content:""; position:absolute; top:8px; left:50%; transform:translateX(-50%); width: 0; height:0; border-left: 80px solid transparent; border-right:80px solid transparent; border-bottom: 36px solid #4f46e5; }
        .flat-window{ position:absolute; width:28px; height:28px; background:white; border-radius:6px; top:68px; }
        .flat-window.left{ left: calc(50% - 38px); } .flat-window.right{ left: calc(50% + 10px); }
        .flat-door{ position:absolute; bottom:0; left:50%; transform:translateX(-50%); width:36px; height:52px; background:#1e293b; border-radius: 8px 8px 0 0; }
        .flat-sun{ position:absolute; top:16px; right:24px; width:36px; height:36px; background:#f59e0b; border-radius:50%; }
        .flat-cloud{ position:absolute; top:32px; left:24px; width:48px; height:18px; background:white; border-radius:999px; box-shadow: 18px -8px 0 -2px white, 10px 6px 0 -4px white; }
    </style>
</head>
<body>
    <!-- Flat Navbar 2D -->
    <nav class="flat-nav sticky-top">
        <div class="container py-3">
            <div class="d-flex justify-content-between align-items-center">
                <a href="/" class="d-flex align-items-center gap-3 text-decoration-none">
                    <div class="icon-box" style="background: var(--primary); color:white;"><i class="fa-solid fa-building-columns"></i></div>
                    <div>
                        <div class="fw-bold" style="color:var(--ink); letter-spacing:-.5px;">Nolascorent</div>
                        <div class="small" style="color:var(--muted); margin-top:-4px;">landlord 2D platform</div>
                    </div>
                </a>
                <div class="d-none d-md-flex align-items-center gap-4">
                    <a href="#properties" class="text-decoration-none fw-semibold" style="color:var(--muted);">Propiedades</a>
                    <a href="#stats" class="text-decoration-none fw-semibold" style="color:var(--muted);">Stats</a>
                    <a href="#testimonials" class="text-decoration-none fw-semibold" style="color:var(--muted);">Testimonios</a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#contactModal" class="text-decoration-none fw-semibold" style="color:var(--muted);">Contacto</a>
                </div>
                <div class="d-flex gap-2">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="flat-btn-primary text-decoration-none"><i class="fa-solid fa-table-columns me-1"></i> Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="flat-btn-ghost text-decoration-none d-none d-sm-inline-flex">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="flat-btn-primary text-decoration-none">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero 2D Modern (Swiper) -->
    <section class="container py-5">
        <div class="swiper hero-swiper flat-card overflow-hidden" style="border:none; background:white;">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide" style="background: #ffffff;">
                    <div class="container">
                        <div class="row align-items-center g-4 p-4 p-md-5">
                            <div class="col-md-6">
                                <span class="flat-badge animate__animated animate__fadeIn">MODERNO 2D · FLAT DESIGN</span>
                                <h1 class="fw-bold mt-3 animate__animated animate__fadeInUp" style="font-size: clamp(32px,5vw,48px); line-height:0.95; letter-spacing:-1.5px;">Gestiona tus<br><span style="color:var(--primary);">propiedades</span><br>sin estrés.</h1>
                                <p class="mt-3" style="color:var(--muted); font-size: 18px;">Multiple propiedades y tenants — contratos, pagos, balances y <span class="fw-bold" style="color:var(--ink);">late fees por contrato</span> en un solo lugar.</p>
                                <div class="d-flex gap-3 mt-4">
                                    <a href="{{ route('register') }}" class="flat-btn-primary text-decoration-none"><i class="fa-solid fa-rocket me-2"></i>Empieza gratis</a>
                                    <button class="flat-btn-ghost" data-bs-toggle="modal" data-bs-target="#contactModal">Ver demo</button>
                                </div>
                                <p class="small mt-3" style="color:var(--muted);"><i class="fa-regular fa-calendar me-1"></i> <span id="hero-date"></span> · <span id="hero-moment"></span></p>
                            </div>
                            <div class="col-md-6">
                                <div class="flat-illustration animate__animated animate__zoomIn">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="flat-badge">2D FLAT</span><span class="small fw-semibold" style="color:var(--muted);"><i class="fa-solid fa-circle text-success me-1" style="font-size:8px;"></i> En vivo</span>
                                    </div>
                                    <div class="flat-house">
                                        <div class="flat-sun"></div>
                                        <div class="flat-cloud"></div>
                                        <div class="flat-window left"></div>
                                        <div class="flat-window right"></div>
                                        <div class="flat-door"></div>
                                    </div>
                                    <div class="d-flex gap-2 mt-3">
                                        <div class="flex-fill p-3" style="background:#f8fafc; border-radius:12px; border:1.5px solid #e2e8f0;"><div class="small fw-bold">Lease #128</div><div class="small" style="color:var(--muted);">Sunset Apts · $1,500</div></div>
                                        <div class="flex-fill p-3" style="background:#eef2ff; border-radius:12px; border:1.5px solid #c7d2fe;"><div class="small fw-bold" style="color:var(--primary);">Portal tenant</div><div class="small" style="color:var(--primary);">/tenant/abc... <i class="fa-solid fa-link ms-1"></i></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="swiper-slide" style="background:#f8fafc;">
                    <div class="container">
                        <div class="row align-items-center g-4 p-4 p-md-5">
                            <div class="col-md-6">
                                <span class="flat-badge" style="background:#dcfce7; color:#15803d;">PORTAL TENANT</span>
                                <h2 class="fw-bold mt-3" style="letter-spacing:-1px;">Un solo link<br>por inquilino.</h2>
                                <p style="color:var(--muted);">Cada tenant con token de 64 chars — pagos, documentos, mantenimiento sin cuenta.</p>
                                <div class="p-3 mt-3" style="background:white; border:1.5px solid #e2e8f0; border-radius:12px; font-family:monospace; font-size:13px;"><i class="fa-solid fa-link me-2 text-success"></i>/tenant/<span style="color:var(--muted);">a1b2c3d4e5f6...64chars</span></div>
                                <a href="#portal" class="flat-btn-primary text-decoration-none d-inline-flex mt-3">Explorar portal</a>
                            </div>
                            <div class="col-md-6">
                                <div class="flat-card p-4">
                                    <div class="d-flex justify-content-between mb-3"><span class="fw-bold"><i class="fa-solid fa-user me-2"></i>John Doe</span><span class="badge rounded-pill" style="background:#eef2ff; color:var(--primary);">Balance $1,575</span></div>
                                    <div class="p-3 mb-2" style="background:#f8fafc; border-radius:12px;"><div class="d-flex justify-content-between small"><span>Rent Due</span><span class="fw-bold">$1,500</span></div><div class="d-flex justify-content-between small"><span>Late fee (fixed $75)</span><span class="fw-bold text-danger">+$75</span></div></div>
                                    <button class="btn btn-sm w-100" style="background:var(--ink); color:white; border-radius:999px;" onclick="window.Swal.fire('Pago','Balance actualizado via BalanceCalculator','success')">Simular pago</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Slide 3 -->
                <div class="swiper-slide" style="background:#ffffff;">
                    <div class="container">
                        <div class="row align-items-center g-4 p-4 p-md-5">
                            <div class="col-md-6">
                                <span class="flat-badge" style="background:#fef3c7; color:#92400e;">DOCUMENTOS + RECORDATORIOS</span>
                                <h2 class="fw-bold mt-3" style="letter-spacing:-1px;">PDFs y<br>notificaciones<br>automáticas.</h2>
                                <p style="color:var(--muted);">Lease, addendums, notices + rent due / past due / late fee applied.</p>
                                <div class="d-flex gap-2 mt-3"><span class="flat-badge">dompdf</span><span class="flat-badge">scheduler daily 08:00</span><span class="flat-badge">database + mail</span></div>
                            </div>
                            <div class="col-md-6">
                                <div class="row g-3">
                                    <div class="col-6"><div class="flat-card p-3 text-center"><i class="fa-solid fa-file-pdf fa-2x mb-2" style="color:#6366f1;"></i><div class="fw-bold small">Lease PDF</div><div class="small" style="color:var(--muted);">A4 portrait</div></div></div>
                                    <div class="col-6"><div class="flat-card p-3 text-center"><i class="fa-solid fa-bell fa-2x mb-2" style="color:#f59e0b;"></i><div class="fw-bold small">Rent Due</div><div class="small" style="color:var(--muted);">3 días antes</div></div></div>
                                    <div class="col-6"><div class="flat-card p-3 text-center"><i class="fa-solid fa-triangle-exclamation fa-2x mb-2" style="color:#ef4444;"></i><div class="fw-bold small">Late Fee</div><div class="small" style="color:var(--muted);">per contract</div></div></div>
                                    <div class="col-6"><div class="flat-card p-3 text-center"><i class="fa-solid fa-envelope fa-2x mb-2" style="color:#06b6d4;"></i><div class="fw-bold small">Past Due</div><div class="small" style="color:var(--muted);">mail + db</div></div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <!-- Filters 2D -->
    <section class="container pb-4">
        <div class="flat-card p-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold small" style="letter-spacing:.5px; color:var(--muted);">TIPO</label>
                    <select class="form-select select2-filter" id="filter-type" style="border-radius:12px; border:1.5px solid #e2e8f0;">
                        <option value="">Todos</option><option value="apartment">Apartment</option><option value="house">House</option><option value="condo">Condo</option><option value="commercial">Commercial</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small" style="letter-spacing:.5px; color:var(--muted);">CIUDAD</label>
                    <select class="form-select select2-filter" id="filter-city" style="border-radius:12px; border:1.5px solid #e2e8f0;">
                        <option value="">Todas</option><option>New Orleans</option><option>Baton Rouge</option><option>Metairie</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small" style="letter-spacing:.5px; color:var(--muted);">DISPONIBLE</label>
                    <input type="text" id="filter-date" class="form-control" style="border-radius:12px; border:1.5px solid #e2e8f0;" placeholder="Elige fecha">
                </div>
                <div class="col-md-3">
                    <button id="btn-search" class="flat-btn-primary w-100"><i class="fa-solid fa-filter me-2"></i>Filtrar</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats 2D Flat -->
    <section id="stats" class="container py-4">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-1" style="letter-spacing:-1px;">Números que hablan</h2>
                <p class="mb-0" style="color:var(--muted);">Flat 2D · Odometer.js · Animate.css</p>
            </div>
            <span class="flat-badge"><i class="fa-regular fa-clock me-1"></i><span id="stats-moment"></span></span>
        </div>
        <div class="row g-3">
            <div class="col-md-3">
                <div class="flat-card p-4 text-center animate__animated animate__fadeInUp">
                    <div class="icon-box mx-auto mb-3" style="background:#eef2ff; color:var(--primary);"><i class="fa-solid fa-building"></i></div>
                    <div id="odometer-properties" class="odometer" style="color:var(--ink);">0</div>
                    <div class="small fw-bold" style="color:var(--ink);">Propiedades</div><div class="small" style="color:var(--muted);">gestionadas</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="flat-card p-4 text-center animate__animated animate__fadeInUp" style="animation-delay:.1s">
                    <div class="icon-box mx-auto mb-3" style="background:#dcfce7; color:#15803d;"><i class="fa-solid fa-users"></i></div>
                    <div id="odometer-tenants" class="odometer">0</div>
                    <div class="small fw-bold">Tenants</div><div class="small" style="color:var(--muted);">activos</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="flat-card p-4 text-center animate__animated animate__fadeInUp" style="animation-delay:.2s">
                    <div class="icon-box mx-auto mb-3" style="background:#fef3c7; color:#92400e;"><i class="fa-solid fa-file-contract"></i></div>
                    <div id="odometer-leases" class="odometer">0</div>
                    <div class="small fw-bold">Contratos</div><div class="small" style="color:var(--muted);">activos</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="flat-card p-4 text-center animate__animated animate__fadeInUp" style="animation-delay:.3s">
                    <div class="icon-box mx-auto mb-3" style="background:#fee2e2; color:#b91c1c;"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                    <div id="odometer-maintenance" class="odometer">0</div>
                    <div class="small fw-bold">Solicitudes</div><div class="small" style="color:var(--muted);">/ mes</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Masonry 2D -->
    <section id="properties" class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0" style="letter-spacing:-1px;"><i class="fa-solid fa-table-cells me-2" style="color:var(--primary);"></i>Propiedades destacadas</h3>
            <span class="flat-badge">MASONRY.JS · 2D FLAT</span>
        </div>
        <div class="masonry-grid">
            <div class="masonry-item"><div class="flat-card overflow-hidden"><img src="https://picsum.photos/400/300?random=1" style="height:180px; object-fit:cover; width:100%;"><div class="p-3"><div class="fw-bold">Sunset Apartments 101</div><div class="small" style="color:var(--muted);">2 bed · 1 bath · $1,500/mo · New Orleans</div><button class="flat-btn-ghost w-100 mt-3 py-2" onclick="window.Swal.fire('Interesado?','Contacta al landlord','info')">Ver</button></div></div></div>
            <div class="masonry-item"><div class="flat-card overflow-hidden"><img src="https://picsum.photos/400/500?random=2" style="height:240px; object-fit:cover; width:100%;"><div class="p-3"><div class="fw-bold">Lakeside House</div><div class="small" style="color:var(--muted);">4 bed · 3 bath · $3,200/mo · Baton Rouge</div></div></div></div>
            <div class="masonry-item"><div class="flat-card overflow-hidden"><img src="https://picsum.photos/400/350?random=3" style="height:200px; object-fit:cover; width:100%;"><div class="p-3"><div class="fw-bold">Downtown Condo</div><div class="small" style="color:var(--muted);">1 bed · 1 bath · $1,100/mo · Metairie</div></div></div></div>
            <div class="masonry-item"><div class="flat-card overflow-hidden"><img src="https://picsum.photos/400/400?random=4" style="height:210px; object-fit:cover; width:100%;"><div class="p-3"><div class="fw-bold">Commercial Loft</div><div class="small" style="color:var(--muted);">Open · $2,800/mo · Warehouse</div></div></div></div>
            <div class="masonry-item"><div class="flat-card overflow-hidden"><img src="https://picsum.photos/400/320?random=5" style="height:170px; object-fit:cover; width:100%;"><div class="p-3"><div class="fw-bold">Garden Villa</div><div class="small" style="color:var(--muted);">3 bed · 2 bath · $2,400/mo · Garden District</div></div></div></div>
            <div class="masonry-item"><div class="flat-card overflow-hidden"><img src="https://picsum.photos/400/450?random=6" style="height:230px; object-fit:cover; width:100%;"><div class="p-3"><div class="fw-bold">Riverside Apartment</div><div class="small" style="color:var(--muted);">2 bed · 2 bath · $1,800/mo · Bywater</div></div></div></div>
        </div>
    </section>

    <!-- Slick 2D -->
    <section id="testimonials" class="container py-4">
        <div class="flat-card p-4" style="background: var(--ink); color:white; border:none;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0" style="color:white;">Landlords felices</h4><span class="flat-badge" style="background:rgba(255,255,255,0.15); color:white; border:1px solid rgba(255,255,255,0.2);">SLICK · 2D</span>
            </div>
            <div class="slick-testimonials">
                <div class="p-2"><div class="p-4" style="background:white; border-radius:16px; color:var(--ink);"><p class="mb-2">“Nolascorent me ahorra 10h/semana. Late fees por contrato y portal tenant son oro.”</p><div class="d-flex align-items-center gap-2"><div class="icon-box" style="background:var(--primary-soft); color:var(--primary); width:32px; height:32px; border-radius:999px; font-size:12px;">M</div><small class="fw-bold">María — 12 propiedades</small></div></div></div>
                <div class="p-2"><div class="p-4" style="background:white; border-radius:16px; color:var(--ink);"><p class="mb-2">“Documentos en PDF y recordatorios automáticos. Nunca más persigo pagos.”</p><div class="d-flex align-items-center gap-2"><div class="icon-box" style="background:#dcfce7; color:#15803d; width:32px; height:32px; border-radius:999px; font-size:12px;">J</div><small class="fw-bold">James — 8 unidades</small></div></div></div>
                <div class="p-2"><div class="p-4" style="background:white; border-radius:16px; color:var(--ink);"><p class="mb-2">“Mantenimiento centralizado. Mis tenants aman el single link.”</p><div class="d-flex align-items-center gap-2"><div class="icon-box" style="background:#fef3c7; color:#92400e; width:32px; height:32px; border-radius:999px; font-size:12px;">L</div><small class="fw-bold">Lucía — 23 apartamentos</small></div></div></div>
                <div class="p-2"><div class="p-4" style="background:white; border-radius:16px; color:var(--ink);"><p class="mb-2">“Odometer y balances automáticos = control total.”</p><div class="d-flex align-items-center gap-2"><div class="icon-box" style="background:#fee2e2; color:#b91c1c; width:32px; height:32px; border-radius:999px; font-size:12px;">C</div><small class="fw-bold">Carlos — 5 casas</small></div></div></div>
            </div>
        </div>
    </section>

    <!-- Portal 2D -->
    <section id="portal" class="container py-4">
        <div class="flat-card p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-md-6">
                    <span class="flat-badge">PORTAL 2D FLAT</span>
                    <h3 class="fw-bold mt-3" style="letter-spacing:-1px;">Portal individual<br>por tenant.</h3>
                    <p style="color:var(--muted);">Un solo link con token único. Sin cuenta, sin fricción.</p>
                    <div class="d-flex flex-column gap-2 mt-3">
                        <div class="d-flex gap-3 align-items-center p-3" style="background:var(--bg); border-radius:12px; border:1.5px solid #e2e8f0;"><i class="fa-solid fa-check text-success"></i><code style="font-size:12px;">/tenant/&lt;64-char-token&gt;</code></div>
                        <div class="d-flex gap-3 align-items-center p-3" style="background:var(--bg); border-radius:12px; border:1.5px solid #e2e8f0;"><i class="fa-solid fa-check text-success"></i><span class="small">Motor late fees por contrato</span></div>
                        <div class="d-flex gap-3 align-items-center p-3" style="background:var(--bg); border-radius:12px; border:1.5px solid #e2e8f0;"><i class="fa-solid fa-check text-success"></i><span class="small">Recordatorios automáticos</span></div>
                    </div>
                    <a href="{{ route('login') }}" class="flat-btn-primary text-decoration-none d-inline-flex mt-4">Probar como landlord</a>
                </div>
                <div class="col-md-6">
                    <div class="flat-card p-0 overflow-hidden">
                        <div class="p-3 d-flex justify-content-between align-items-center" style="background:var(--ink); color:white;"><span><i class="fa-solid fa-mobile-screen me-2"></i> Vista tenant</span><span class="badge" style="background:rgba(255,255,255,0.2);">2D FLAT</span></div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between small p-3" style="background:var(--bg); border-radius:12px;"><span>Balance</span><span class="fw-bold text-danger">$1,575.00</span></div>
                            <div class="small mt-2" style="color:var(--muted);">Próximo: <span id="portal-next-due"></span></div>
                            <button class="flat-btn-primary w-100 mt-3" onclick="window.Swal.fire({icon:'success', title:'Pago registrado', text:'Balance actualizado via BalanceCalculator'})">Simular pago</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="container py-4">
        <div class="flat-card p-4 text-center">
            <div class="d-flex justify-content-center align-items-center gap-2 mb-2"><div class="icon-box" style="background:var(--primary); color:white; width:36px; height:36px; border-radius:10px;"><i class="fa-solid fa-building-columns"></i></div><span class="fw-bold">Nolascorent</span><span class="small" style="color:var(--muted);">· 2D Flat Modern</span></div>
            <p class="small mb-1" style="color:var(--muted);">Laravel 13 · Bootstrap 5 · Tailwind · v{{ app()->version() }}</p>
            <p class="small" style="color:var(--muted);">jQuery 3.6.1 · jQuery UI 1.12.1 · Moment 2.11.1 · Swiper · Slick · Masonry · Select2 · Odometer · Animate · FontAwesome · SweetAlert2</p>
        </div>
    </footer>

    <div class="modal fade" id="contactModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:20px; border:1.5px solid #e2e8f0;">
                <div class="modal-header" style="border-bottom:1.5px solid #e2e8f0;">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-envelope me-2" style="color:var(--primary);"></i>Contacto 2D</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small" style="color:var(--muted);">¿Listo para gestionar en 2D flat?</p>
                    <form id="contact-form">
                        <input class="form-control mb-2" style="border-radius:12px; border:1.5px solid #e2e8f0;" placeholder="Nombre">
                        <input class="form-control mb-2" style="border-radius:12px; border:1.5px solid #e2e8f0;" placeholder="Email">
                        <input type="text" id="contact-date" class="form-control mb-2" style="border-radius:12px; border:1.5px solid #e2e8f0;" placeholder="Fecha preferida (jQuery UI)">
                        <select class="form-select select2-modal" style="width:100%"><option>Interesado en</option><option>Demo</option><option>Precios</option></select>
                    </form>
                </div>
                <div class="modal-footer" style="border-top:1.5px solid #e2e8f0;">
                    <button type="button" class="btn" style="border-radius:999px; border:1.5px solid #e2e8f0;" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="flat-btn-primary" onclick="window.Swal.fire('Enviado','Te contactamos pronto','success')">Enviar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.moment) {
                document.getElementById('hero-date').textContent = window.moment().format('dddd, MMMM Do YYYY');
                document.getElementById('hero-moment').textContent = window.moment().fromNow() + ' — v2.11.1';
                document.getElementById('stats-moment').textContent = window.moment().format('LLL');
                document.getElementById('portal-next-due').textContent = window.moment().add(1, 'month').format('MMMM Do, YYYY');
            }
            if (window.$ && window.$.fn && window.$.fn.select2) {
                window.$('.select2-filter').select2({ width: '100%' });
                window.$('.select2-modal').select2({ dropdownParent: window.$('#contactModal'), width: '100%' });
                window.$('#filter-date, #contact-date').datepicker({ dateFormat: 'mm/dd/yy', minDate: 0 });
                window.$('.slick-testimonials').slick({ dots: true, autoplay: true, autoplaySpeed: 3000, slidesToShow: 2, responsive: [{ breakpoint: 768, settings: { slidesToShow: 1 }}] });
                if (window.Masonry) { new window.Masonry('.masonry-grid', { itemSelector: '.masonry-item', columnWidth: '.masonry-item', percentPosition: true, gutter: 20 }); }
                window.$('#btn-search').on('click', function() {
                    const type = window.$('#filter-type').val() || 'todos';
                    const city = window.$('#filter-city').val() || 'todas';
                    window.Swal.fire('Filtro 2D', `Tipo: ${type} — Ciudad: ${city} — Fecha: ${window.$('#filter-date').val()||'cualquiera'}`, 'info');
                });
            }
            if (window.Swiper) {
                new window.Swiper('.hero-swiper', { loop: true, pagination: { el: '.swiper-pagination', clickable: true }, navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }, autoplay: { delay: 4000 } });
            }
            setTimeout(() => {
                const set = (id, val) => { const el = document.getElementById(id); if(el) el.innerHTML = val; };
                set('odometer-properties', 47); set('odometer-tenants', 128); set('odometer-leases', 89); set('odometer-maintenance', 34);
            }, 500);
        });
    </script>
</body>
</html>
