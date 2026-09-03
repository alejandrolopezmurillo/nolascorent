

import Alpine from 'alpinejs';
import $ from 'jquery';
import 'jquery-ui';
import moment from 'moment';
import Swiper from 'swiper';
import Masonry from 'masonry-layout';
import 'slick-carousel';
import 'select2';
import Odometer from 'odometer';
import * as bootstrap from 'bootstrap';

// CSS imports for libraries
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
window.moment = moment;
window.Swiper = Swiper;
window.Masonry = Masonry;
window.Odometer = Odometer;
window.bootstrap = bootstrap;

window.Alpine = Alpine;

Alpine.start();
