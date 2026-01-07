import jQuery from 'jquery';

import AOS from 'aos';
import 'aos/dist/aos.css';

(function($) {
  "use strict"; // Start of use strict

  // Toggle the side navigation
  $("#sidebarToggle, #sidebarToggleTop").on('click', function(e) {
      $("body").toggleClass("sidebar-toggled");
      $(".sidebar").toggleClass("toggled");
      if ($(".sidebar").hasClass("toggled")) {
          $('.sidebar .collapse').removeClass('show');
      };
  });

  // Close any open menu accordions when window is resized below 768px
  $(window).resize(function() {
    if ($(window).width() < 768) {
      $('.sidebar .collapse').removeClass('hide');
    };
    
    // Toggle the side navigation when window is resized below 480px
    if ($(window).width() < 480 && !$(".sidebar").hasClass("toggled")) {
      $("body").addClass("sidebar-toggled");
      $(".sidebar").addClass("toggled");
      $('.sidebar .collapse').removeClass('hide');
    };
  });

  // Prevent the content wrapper from scrolling when the fixed side navigation hovered over
  $('body.fixed-nav .sidebar').on('mousewheel DOMMouseScroll wheel', function(e) {
    if ($(window).width() > 768) {
      var e0 = e.originalEvent,
        delta = e0.wheelDelta || -e0.detail;
      this.scrollTop += (delta < 0 ? 1 : -1) * 30;
      e.preventDefault();
    }
  });

  /**
   * Easy on scroll event listener 
   */
  const onscroll = (el, listener) => {
    $(el).on('scroll', listener);
  }

  /**
  * Back to top button
  */
  let backtotop = $('a.back-to-top');
  if (backtotop.length) {
    const toggleBacktotop = () => {
        if ($(window).scrollTop() > 100) {
            backtotop.addClass('active');
        } else {
            backtotop.removeClass('active');
        }
    };
    $(window).on('load', toggleBacktotop);
    onscroll(document, toggleBacktotop);
  }

  /**
  * Loader
  */
  let preloader = $('#preloader');
  if (preloader.length) {
      $(window).on('load', () => {
          preloader.remove();
      });
  }

  // portfolio filter
  $(window).on('load', () => {
      let portfolioContainer = document.querySelector('.portfolio-container');
      if (portfolioContainer) {
          let portfolioIsotope = new Isotope(portfolioContainer, {
              itemSelector: '.portfolio-item',
              getSortData: {
                  name: '.name', // Assuming you have elements with class name in your items
                  category: '[data-category]',
                  price: function(itemElem) {
                      var price = $(itemElem).find('.price').data('price');
                      return parseFloat(price.replace(/[\(\)]/g, ''));
                  }
              }
          });

          let portfolioFilters = document.querySelectorAll('#portfolio-flters li');

          portfolioFilters.forEach(function(filter) {
              filter.addEventListener('click', function(e) {
                  e.preventDefault();
                  portfolioFilters.forEach(function(el) {
                      el.classList.remove('filter-active');
                  });
                  this.classList.add('filter-active');

                  portfolioIsotope.arrange({
                      filter: this.getAttribute('data-filter')
                  });
                  portfolioIsotope.on('arrangeComplete', function() {
                      AOS.refresh();
                  });
              });
          });

          // Bind sort button click
          $('#sorts').on('click', 'button', function() {
              var sortByValue = $(this).attr('data-sort-by');
              portfolioIsotope.arrange({ sortBy: sortByValue });
          });

          // Change is-checked class on buttons
          $('.button-group').each(function(i, buttonGroup) {
              var $buttonGroup = $(buttonGroup);
              $buttonGroup.on('click', 'button', function() {
                  $buttonGroup.find('.is-checked').removeClass('is-checked');
                  $(this).addClass('is-checked');
              });
          });
      }
  });


})(jQuery); // End of use strict
