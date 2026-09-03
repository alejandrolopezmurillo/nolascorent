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
            <p class="mt-4 text-center small text-muted">jQuery 3.6.1 · Bootstrap 5 · Animate.css · FontAwesome · Moment 2.11.1</p>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function(){
                if(window.moment){
                    const el = document.getElementById('guest-moment');
                    if(el) el.textContent = moment().format('dddd, MMM Do — h:mm a');
                }
                if(window.Swal){
                    const success = document.querySelector('[data-success]');
                    if(success) Swal.fire({icon:'success', title: success.getAttribute('data-success'), timer: 2500, showConfirmButton:false});
                }
            });
        </script>
    </body>
</html>
