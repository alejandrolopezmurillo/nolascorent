<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }} — Nolascorent</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .guest-masonry { margin: 0 auto; }
            .guest-masonry-item { width: 32%; margin-bottom: 10px; }
            @media (max-width: 576px) { .guest-masonry-item { width: 100%; } }
            .guest-swiper { height: 160px; }
            .guest-odometer { font-size: 1.8rem; font-weight: 700; }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-900 dark:to-gray-800 min-h-screen">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-4 text-center animate__animated animate__fadeInDown">
                <a href="/" class="text-decoration-none">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-building-columns fa-2x text-primary"></i>
                        <span class="fs-4 fw-bold text-dark dark:text-white">Nolascorent</span>
                    </div>
                    <small class="text-muted"><i class="fa-regular fa-clock me-1"></i><span id="guest-moment"></span></small>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-6 py-6 bg-white dark:bg-gray-800 shadow-lg overflow-hidden sm:rounded-3 border animate__animated animate__zoomIn">
                {{ $slot }}
            </div>

            <!-- Demo de las 8 librerías en auth (jQuery, jQuery UI, Moment, Swiper, Odometer, Masonry, Slick, Select2) -->
            <div class="w-full sm:max-w-md mt-4">
                <!-- jQuery + Select2 demo -->
                <div class="bg-white dark:bg-gray-800 rounded-3 shadow p-3 mb-3">
                    <label class="form-label small fw-semibold"><i class="fa-solid fa-language me-1"></i> Idioma (Select2 + jQuery)</label>
                    <select class="form-select select2-guest" style="width:100%">
                        <option>Español</option><option>English</option><option>Français</option>
                    </select>
                </div>

                <!-- jQuery UI datepicker + Moment -->
                <div class="bg-white dark:bg-gray-800 rounded-3 shadow p-3 mb-3">
                    <label class="form-label small fw-semibold"><i class="fa-regular fa-calendar me-1"></i> Demo fecha (jQuery UI + Moment 2.11.1)</label>
                    <input type="text" id="guest-datepicker" class="form-control form-control-sm" placeholder="mm/dd/yyyy">
                    <small class="text-muted"><span id="guest-datepicker-moment"></span></small>
                </div>

                <!-- Swiper -->
                <div class="bg-white dark:bg-gray-800 rounded-3 shadow p-3 mb-3">
                    <p class="small fw-semibold mb-2"><i class="fa-solid fa-images me-1"></i> Swiper demo</p>
                    <div class="swiper guest-swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide d-flex align-items-center justify-content-center bg-primary text-white rounded">Slide 1 — Swiper</div>
                            <div class="swiper-slide d-flex align-items-center justify-content-center bg-success text-white rounded">Slide 2 — jQuery 3.6.1</div>
                            <div class="swiper-slide d-flex align-items-center justify-content-center bg-warning text-dark rounded">Slide 3 — Bootstrap</div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>

                <!-- Odometer -->
                <div class="bg-white dark:bg-gray-800 rounded-3 shadow p-3 mb-3 text-center">
                    <p class="small fw-semibold mb-1"><i class="fa-solid fa-stopwatch me-1"></i> Odometer.js</p>
                    <div class="guest-odometer odometer" id="guest-odometer">0</div>
                    <small class="text-muted">propiedades gestionadas</small>
                </div>

                <!-- Masonry -->
                <div class="bg-white dark:bg-gray-800 rounded-3 shadow p-3 mb-3">
                    <p class="small fw-semibold mb-2"><i class="fa-solid fa-table-cells me-1"></i> Masonry demo</p>
                    <div class="guest-masonry">
                        <div class="guest-masonry-item"><div class="card"><img src="https://picsum.photos/100/80?random=10" class="card-img-top"><div class="card-body p-2"><small>Casa A</small></div></div></div>
                        <div class="guest-masonry-item"><div class="card"><img src="https://picsum.photos/100/120?random=11" class="card-img-top"><div class="card-body p-2"><small>Apto B</small></div></div></div>
                        <div class="guest-masonry-item"><div class="card"><img src="https://picsum.photos/100/100?random=12" class="card-img-top"><div class="card-body p-2"><small>Loft C</small></div></div></div>
                    </div>
                </div>

                <!-- Slick -->
                <div class="bg-white dark:bg-gray-800 rounded-3 shadow p-3 mb-3">
                    <p class="small fw-semibold mb-2"><i class="fa-solid fa-quote-left me-1"></i> Slick demo</p>
                    <div class="slick-guest">
                        <div class="p-2"><div class="border rounded p-2 small">“Nolascorent fácil” — landlord</div></div>
                        <div class="p-2"><div class="border rounded p-2 small">“Portal single link genial” — tenant</div></div>
                        <div class="p-2"><div class="border rounded p-2 small">“Late fees automáticos” — admin</div></div>
                    </div>
                </div>

                <p class="text-center small text-muted">jQuery 3.6.1 · jQuery UI 1.12.1 · Moment 2.11.1 · Swiper · Odometer · Masonry · Slick · Select2 · Bootstrap · Animate.css</p>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function(){
                if(window.moment){
                    const el = document.getElementById('guest-moment');
                    if(el) el.textContent = window.moment().format('dddd, MMM Do — h:mm a');
                }
                if(window.$ && window.$.fn && window.$.fn.select2){
                    // Select2
                    window.$('.select2-guest').select2({ width:'100%' });
                    // jQuery UI
                    window.$('#guest-datepicker').datepicker({
                        dateFormat:'mm/dd/yy',
                        onSelect: function(dateText){
                            if(window.moment){
                                const m = window.moment(dateText, 'MM/DD/YYYY');
                                document.getElementById('guest-datepicker-moment').textContent = m.format('dddd, MMMM Do YYYY') + ' ('+m.fromNow()+')';
                            }
                        }
                    });
                    // Slick
                    window.$('.slick-guest').slick({ dots:true, slidesToShow:1, autoplay:true, autoplaySpeed:2500 });
                    // Masonry
                    if(window.Masonry){
                        new window.Masonry('.guest-masonry', { itemSelector:'.guest-masonry-item', columnWidth:'.guest-masonry-item', percentPosition:true, gutter:8 });
                    }
                }
                if(window.Swiper){
                    new window.Swiper('.guest-swiper', { loop:true, pagination:{ el:'.swiper-pagination', clickable:true }, autoplay:{ delay:2500 } });
                }
                // Odometer
                setTimeout(()=>{
                    const el = document.getElementById('guest-odometer');
                    if(el) el.innerHTML = '47';
                }, 600);
                // SweetAlert2 demo for auth errors
                if(window.Swal){
                    const success = document.querySelector('[data-success]');
                    if(success) window.Swal.fire({icon:'success', title: success.getAttribute('data-success'), timer: 2500, showConfirmButton:false});
                }
            });
        </script>
    </body>
</html>
