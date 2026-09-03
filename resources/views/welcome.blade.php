<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nolascorent — Gestión de Propiedades para Landlords</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&family=instrument-sans:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .swiper { width: 100%; height: 520px; }
        .swiper-slide { display:flex; align-items:center; justify-content:center; }
        .masonry-grid { margin: 0 auto; }
        .masonry-item { width: 31%; margin-bottom: 16px; }
        @media (max-width: 768px) { .masonry-item { width: 48%; } }
        @media (max-width: 576px) { .masonry-item { width: 100%; } }
        .odometer { font-size: 2.5rem; font-weight: 700; }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">
    <!-- Bootstrap Navbar + Tailwind -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/">
                <i class="fa-solid fa-building-columns text-warning"></i> Nolascorent
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#properties">Propiedades</a></li>
                    <li class="nav-item"><a class="nav-link" href="#stats">Stats</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonios</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#contactModal">Contacto</a></li>
                </ul>
                <div class="d-flex gap-2">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-warning fw-semibold animate__animated animate__pulse animate__infinite"><i class="fa-solid fa-table-columns me-1"></i> Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light"><i class="fa-solid fa-right-to-bracket me-1"></i> Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-warning fw-semibold">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Swiper (Swiper.js) -->
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide" style="background: linear-gradient(135deg,#0f172a,#1e40af); color:white;">
                <div class="container text-center animate__animated animate__fadeIn">
                    <h1 class="display-4 fw-bold mb-3"><i class="fa-solid fa-house-chimney me-2"></i>Gestiona tus propiedades sin estrés</h1>
                    <p class="lead mb-4">Landlord que gestiona múltiples propiedades y tenants — contratos, pagos, balances y late fees por contrato.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('register') }}" class="btn btn-warning btn-lg fw-bold"><i class="fa-solid fa-rocket me-1"></i> Empieza gratis</a>
                        <button class="btn btn-outline-light btn-lg" data-bs-toggle="modal" data-bs-target="#contactModal">Ver demo</button>
                    </div>
                    <p class="mt-3 small opacity-75"><i class="fa-regular fa-calendar me-1"></i> Hoy es <span id="hero-date"></span> — <span id="hero-moment"></span></p>
                </div>
            </div>
            <div class="swiper-slide" style="background: linear-gradient(135deg,#064e3b,#059669); color:white;">
                <div class="container text-center">
                    <h1 class="display-4 fw-bold mb-3">Portal individual por tenant</h1>
                    <p class="lead mb-4">Cada inquilino con un solo link de acceso — pagos, documentos, mantenimiento.</p>
                    <a href="#portal" class="btn btn-light btn-lg">Explorar portal</a>
                </div>
            </div>
            <div class="swiper-slide" style="background: linear-gradient(135deg,#7c2d12,#ea580c); color:white;">
                <div class="container text-center">
                    <h1 class="display-4 fw-bold mb-3">Documentos y recordatorios automáticos</h1>
                    <p class="lead mb-4">Lease, addendums, notices en PDF + rent due / past due / late fee applied.</p>
                    <span class="badge bg-light text-dark fs-6">Bootstrap 5 + Animate.css</span>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    <!-- Search Filters (Select2 + jQuery UI) -->
    <section class="py-4 bg-white shadow-sm">
        <div class="container">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold"><i class="fa-solid fa-magnifying-glass me-1"></i> Tipo de propiedad</label>
                    <select class="form-select select2-filter" id="filter-type">
                        <option value="">Todos</option>
                        <option value="apartment">Apartment</option>
                        <option value="house">House</option>
                        <option value="condo">Condo</option>
                        <option value="commercial">Commercial</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold"><i class="fa-solid fa-location-dot me-1"></i> Ciudad</label>
                    <select class="form-select select2-filter" id="filter-city">
                        <option value="">Todas</option>
                        <option>New Orleans</option><option>Baton Rouge</option><option>Metairie</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold"><i class="fa-regular fa-calendar me-1"></i> Disponible desde</label>
                    <input type="text" id="filter-date" class="form-control" placeholder="Elige fecha">
                </div>
                <div class="col-md-3">
                    <button id="btn-search" class="btn btn-dark w-100"><i class="fa-solid fa-filter me-1"></i> Filtrar (jQuery)</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Odometer.js + Animate.css -->
    <section id="stats" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5 animate__animated animate__fadeInUp">Números que hablan</h2>
            <div class="row text-center g-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100 animate__animated animate__zoomIn">
                        <div class="card-body">
                            <i class="fa-solid fa-building fa-2x text-primary mb-2"></i>
                            <div id="odometer-properties" class="odometer">0</div>
                            <p class="text-muted mb-0">Propiedades gestionadas</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100 animate__animated animate__zoomIn" style="animation-delay:0.1s">
                        <div class="card-body">
                            <i class="fa-solid fa-users fa-2x text-success mb-2"></i>
                            <div id="odometer-tenants" class="odometer">0</div>
                            <p class="text-muted mb-0">Tenants activos</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100 animate__animated animate__zoomIn" style="animation-delay:0.2s">
                        <div class="card-body">
                            <i class="fa-solid fa-file-contract fa-2x text-warning mb-2"></i>
                            <div id="odometer-leases" class="odometer">0</div>
                            <p class="text-muted mb-0">Contratos</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100 animate__animated animate__zoomIn" style="animation-delay:0.3s">
                        <div class="card-body">
                            <i class="fa-solid fa-screwdriver-wrench fa-2x text-danger mb-2"></i>
                            <div id="odometer-maintenance" class="odometer">0</div>
                            <p class="text-muted mb-0">Solicitudes / mes</p>
                        </div>
                    </div>
                </div>
            </div>
            <p class="text-center text-muted mt-3 small"><i class="fa-regular fa-clock me-1"></i> Actualizado <span id="stats-moment"></span></p>
        </div>
    </section>

    <!-- Masonry Properties -->
    <section id="properties" class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0"><i class="fa-solid fa-table-cells me-2"></i>Propiedades destacadas (Masonry)</h2>
                <span class="badge bg-dark">Masonry.js</span>
            </div>
            <div class="masonry-grid">
                <div class="masonry-item"><div class="card shadow-sm"><img src="https://picsum.photos/400/300?random=1" class="card-img-top"><div class="card-body"><h5 class="card-title">Sunset Apartments 101</h5><p class="card-text small">2 bed · 1 bath · $1,500/mo · New Orleans</p><button class="btn btn-sm btn-outline-primary" onclick="Swal.fire('Interesado?','Contacta al landlord','info')">Ver</button></div></div></div>
                <div class="masonry-item"><div class="card shadow-sm"><img src="https://picsum.photos/400/500?random=2" class="card-img-top"><div class="card-body"><h5 class="card-title">Lakeside House</h5><p class="card-text small">4 bed · 3 bath · $3,200/mo · Baton Rouge</p></div></div></div>
                <div class="masonry-item"><div class="card shadow-sm"><img src="https://picsum.photos/400/350?random=3" class="card-img-top"><div class="card-body"><h5 class="card-title">Downtown Condo</h5><p class="card-text small">1 bed · 1 bath · $1,100/mo · Metairie</p></div></div></div>
                <div class="masonry-item"><div class="card shadow-sm"><img src="https://picsum.photos/400/400?random=4" class="card-img-top"><div class="card-body"><h5 class="card-title">Commercial Loft</h5><p class="card-text small">Open · $2,800/mo · Warehouse District</p></div></div></div>
                <div class="masonry-item"><div class="card shadow-sm"><img src="https://picsum.photos/400/320?random=5" class="card-img-top"><div class="card-body"><h5 class="card-title">Garden Villa</h5><p class="card-text small">3 bed · 2 bath · $2,400/mo · Garden District</p></div></div></div>
                <div class="masonry-item"><div class="card shadow-sm"><img src="https://picsum.photos/400/450?random=6" class="card-img-top"><div class="card-body"><h5 class="card-title">Riverside Apartment</h5><p class="card-text small">2 bed · 2 bath · $1,800/mo · Bywater</p></div></div></div>
            </div>
        </div>
    </section>

    <!-- Slick Testimonials (Slick) -->
    <section id="testimonials" class="py-5 bg-dark text-white">
        <div class="container">
            <h2 class="text-center fw-bold mb-4">Lo que dicen nuestros landlords</h2>
            <div class="slick-testimonials">
                <div class="p-3"><div class="card text-dark"><div class="card-body"><p>“Nolascorent me ahorra 10h/semana. Late fees por contrato y portal tenant son oro.”</p><small>— María, 12 propiedades</small></div></div></div>
                <div class="p-3"><div class="card text-dark"><div class="card-body"><p>“Documentos en PDF y recordatorios automáticos. Nunca más persigo pagos.”</p><small>— James, 8 unidades</small></div></div></div>
                <div class="p-3"><div class="card text-dark"><div class="card-body"><p>“Mantenimiento centralizado. Mis tenants aman el single link.”</p><small>— Lucía, 23 apartamentos</small></div></div></div>
                <div class="p-3"><div class="card text-dark"><div class="card-body"><p>“Odometer y balances automáticos = control total.”</p><small>— Carlos, 5 casas</small></div></div></div>
            </div>
        </div>
    </section>

    <!-- Portal teaser -->
    <section id="portal" class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h3 class="fw-bold"><i class="fa-solid fa-link me-2"></i>Portal individual por tenant</h3>
                    <p>Un solo link con token único. El tenant ve su balance, pagos, documentos y solicita mantenimiento sin crear cuenta.</p>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item"><i class="fa-solid fa-check text-success me-2"></i>Ejemplo: <code>/tenant/&lt;64-char-token&gt;</code></li>
                        <li class="list-group-item"><i class="fa-solid fa-check text-success me-2"></i>Motor late fees configurable por contrato</li>
                        <li class="list-group-item"><i class="fa-solid fa-check text-success me-2"></i>Recordatorios rent due / past due / late fee applied</li>
                    </ul>
                    <a href="{{ route('login') }}" class="btn btn-dark">Probar como landlord</a>
                </div>
                <div class="col-md-6">
                    <div class="card shadow">
                        <div class="card-header bg-dark text-white"><i class="fa-solid fa-mobile-screen me-1"></i> Vista tenant (demo)</div>
                        <div class="card-body">
                            <p class="small text-muted">Balance: <span class="fw-bold text-danger">$1,575.00</span> (incluye $75 late fee)</p>
                            <p class="small">Próximo vencimiento: <span id="portal-next-due"></span></p>
                            <button class="btn btn-sm btn-outline-dark" onclick="Swal.fire({icon:'success', title:'Pago registrado', text:'Balance actualizado via BalanceCalculator'})">Simular pago</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 bg-dark text-white text-center">
        <div class="container">
            <p class="mb-1"><i class="fa-solid fa-building-columns me-1"></i> Nolascorent — Laravel 13 · Bootstrap 5 · Tailwind · v{{ app()->version() }}</p>
            <p class="small text-white-50">jQuery 3.6.1 · jQuery UI 1.12.1 · Moment 2.11.1 · Swiper · Slick · Masonry · Select2 · Odometer · Animate · FontAwesome · SweetAlert2</p>
        </div>
    </footer>

    <!-- Bootstrap Modal (Bootstrap.js) -->
    <div class="modal fade" id="contactModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-envelope me-1"></i> Contacto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>¿Listo para gestionar tus propiedades?</p>
                    <form id="contact-form">
                        <input class="form-control mb-2" placeholder="Nombre">
                        <input class="form-control mb-2" placeholder="Email">
                        <input type="text" id="contact-date" class="form-control mb-2" placeholder="Fecha preferida (jQuery UI)">
                        <select class="form-select select2-modal" style="width:100%"><option>Interesado en</option><option>Demo</option><option>Precios</option></select>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-warning" onclick="Swal.fire('Enviado','Te contactamos pronto','success')">Enviar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Moment.js
            if (window.moment) {
                document.getElementById('hero-date').textContent = moment().format('dddd, MMMM Do YYYY');
                document.getElementById('hero-moment').textContent = moment().fromNow() + ' — v2.11.1';
                document.getElementById('stats-moment').textContent = moment().format('LLL');
                document.getElementById('portal-next-due').textContent = moment().add(1, 'month').format('MMMM Do, YYYY');
            }
            // jQuery ready
            if (window.$) {
                // Select2
                $('.select2-filter').select2({ width: '100%', placeholder: 'Selecciona' });
                $('.select2-modal').select2({ dropdownParent: $('#contactModal'), width: '100%' });
                // jQuery UI Datepicker
                $('#filter-date, #contact-date').datepicker({ dateFormat: 'mm/dd/yy', minDate: 0 });
                // Slick
                $('.slick-testimonials').slick({ dots: true, autoplay: true, autoplaySpeed: 3000, slidesToShow: 2, responsive: [{ breakpoint: 768, settings: { slidesToShow: 1 }}] });
                // Masonry
                if (window.Masonry) {
                    new Masonry('.masonry-grid', { itemSelector: '.masonry-item', columnWidth: '.masonry-item', percentPosition: true, gutter: 16 });
                }
                // Button jQuery demo
                $('#btn-search').on('click', function() {
                    const type = $('#filter-type').val() || 'todos';
                    const city = $('#filter-city').val() || 'todas';
                    Swal.fire('Filtro aplicado', `Tipo: ${type} — Ciudad: ${city} — Fecha: ${$('#filter-date').val()||'cualquiera'}`, 'info');
                });
                // SweetAlert2 demo for hero
                $('.hero-swiper').on('click', '.btn-warning', function(){});
            }
            // Swiper
            if (window.Swiper) {
                new Swiper('.hero-swiper', {
                    loop: true,
                    pagination: { el: '.swiper-pagination', clickable: true },
                    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
                    autoplay: { delay: 4000 }
                });
            }
            // Odometer
            setTimeout(() => {
                const setOdometer = (id, val) => {
                    const el = document.getElementById(id);
                    if (el) el.innerHTML = val;
                };
                setOdometer('odometer-properties', 47);
                setOdometer('odometer-tenants', 128);
                setOdometer('odometer-leases', 89);
                setOdometer('odometer-maintenance', 34);
            }, 500);
        });
    </script>
</body>
</html>
