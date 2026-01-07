
// jQuery
import jQuery from 'jquery';
window.$ = jQuery;

// Bootstrap js;
import 'bootstrap';
// import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// fontawsome icons
import '@/assets/fontawesome-free-6.5.2-web/css/all.css';
import '@/assets/fontawesome-free-6.5.2-web/css/solid.css';
import '@/assets/fontawesome-free-6.5.2-web/css/fontawesome.css';

// Toastr
import 'toastr/build/toastr.css';
import toastr from 'toastr/build/toastr.min.js';
toastr.options = {
  closeButton: true,
  progressBar: true,
  positionClass: 'toast-bottom-right',
  timeOut: 3000
};
window.toastr = toastr;

// Swiper slides / carousel
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

// Count the number of slides
const slidesCount = document.querySelectorAll('.swiper .swiper-slide').length;

// Set the loop property based on the number of slides
const shouldLoop = slidesCount > 4; 

const swiper = new Swiper('.swiper', {
  speed: 600,
  loop: shouldLoop,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false
  },
  slidesPerView: 'auto',
  pagination: {
    el: '.swiper-pagination',
    type: 'bullets',
    clickable: true
  },
  breakpoints: {
    320: {
      slidesPerView: 1,
      spaceBetween: 20
    },
    1200: {
      slidesPerView: 4,
      spaceBetween: 20
    }
  }
});

window.swiper = swiper;



// Aniamtion on Scroll
import AOS from 'aos';
import 'aos/dist/aos.css';
AOS.init({
  duration: 1000,
  easing: 'ease-in-out',
  once: true,
  mirror: false
});

// Ajax token to submit
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
}); 

// Data tables
import 'datatables.net';
import 'datatables.net-dt/css/dataTables.dataTables.css'; // If you installed the CSS
$.fn.dataTable.ext.errMode = 'throw';

// lightbox
import 'fslightbox';

// HighCharts
import highcharts from 'highcharts';
import highchartsmore from 'highcharts/highcharts-more';
import exporting from 'highcharts/modules/exporting';
import highchartsacessibility from 'highcharts/modules/accessibility';
highchartsmore(highcharts);
exporting(highcharts);
highchartsacessibility(highcharts);
window.Highcharts = highcharts;

// all number
$(document).on('input', 'input.number', function() {
  $(this).val(function(_, value) {
      return value.replace(/[^0-9.]/g, ''); // Replace non-numeric characters except dot with empty string
  });
});


// show password
$(document).on('change', 'input#show_password', function() {
  var passwordField = $('input.password');
  if (passwordField.length > 0) {
      var fieldType = passwordField.attr('type');
      passwordField.attr('type', fieldType === 'password' ? 'text' : 'password');
  }
});

// Counter 
$('.jscounter').each(function() {
  var $this = $(this);
  var start = parseInt($this.attr('data-jscounter-start'));
  var end = parseInt($this.attr('data-jscounter-end'));
  var duration = parseFloat($this.attr('data-jscounter-duration')) * 1000; // convert to milliseconds
  var current = start;
  var increment = (end - start) / (duration / 25); // calculate the increment step
  var counter = function() {
      current += increment;
      if (current >= end) {
          current = end;
          $this.text(current.toFixed(0));
      } else {
          $this.text(current.toFixed(0));
          setTimeout(counter, 25);
      }
  };
  counter();
});








