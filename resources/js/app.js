

import './jquery-init.js';
import Alpine from 'alpinejs';
import $ from 'jquery';
import 'jquery-ui';
import moment from 'moment';
import Swiper from 'swiper';
import Masonry from 'masonry-layout';
import 'slick-carousel';
import 'select2/dist/js/select2.full.js';
import Odometer from 'odometer';
import Swal from 'sweetalert2';
import * as bootstrap from 'bootstrap';

// CSS imports for libraries
import 'sweetalert2/dist/sweetalert2.min.css';
import '@fortawesome/fontawesome-free/css/all.min.css';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'animate.css/animate.min.css';
import 'swiper/css';
import 'slick-carousel/slick/slick.css';
import 'slick-carousel/slick/slick-theme.css';
import 'select2/dist/css/select2.css';
import 'odometer/themes/odometer-theme-default.css';
import 'jquery-ui/themes/base/all.css';

// Expose globals for legacy code / inline scripts
window.$ = window.jQuery = $;
globalThis.$ = globalThis.jQuery = $;
window.moment = moment;
globalThis.moment = moment;
window.Swiper = Swiper;
globalThis.Swiper = Swiper;
window.Masonry = Masonry;
globalThis.Masonry = Masonry;
window.Odometer = Odometer;
globalThis.Odometer = Odometer;
window.Swal = Swal;
globalThis.Swal = Swal;
window.Sweetalert2 = Swal;
globalThis.Sweetalert2 = Swal;
window.bootstrap = bootstrap;
globalThis.bootstrap = bootstrap;

window.Alpine = Alpine;

Alpine.start();
