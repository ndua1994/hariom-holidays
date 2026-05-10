(function ($) {
    "use strict";

    $(document).ready(function () {

        // Dropdown on hover
        function toggleNavbarMethod() {
            if ($(window).width() > 992) {
                $('.navbar .dropdown').on('mouseover', function () {
                    $('.dropdown-toggle', this).trigger('click');
                }).on('mouseout', function () {
                    $('.dropdown-toggle', this).trigger('click').blur();
                });
            } else {
                $('.navbar .dropdown').off('mouseover').off('mouseout');
            }
        }
        toggleNavbarMethod();
        $(window).resize(toggleNavbarMethod);

        // Back to top button
        $(window).scroll(function () {
            if ($(this).scrollTop() > 100) {
                $('.back-to-top').fadeIn('slow');
            } else {
                $('.back-to-top').fadeOut('slow');
            }
        });

        $('.back-to-top').click(function () {
            $('html, body').animate({ scrollTop: 0 }, 1500, 'easeInOutExpo');
            return false;
        });

        // Date and time picker
        $('.date').datetimepicker({ format: 'L' });
        $('.time').datetimepicker({ format: 'LT' });

        // Testimonials carousel
        $(".testimonial-carousel").owlCarousel({
            autoplay: true,
            smartSpeed: 1500,
            margin: 30,
            dots: true,
            loop: true,
            center: true,
            responsive: {
                0: { items: 1 },
                576: { items: 1 },
                768: { items: 2 },
                992: { items: 3 }
            }
        });

        // Header carousel
        $('#header-carousel').carousel({
            interval: 3500,
            ride: 'carousel',
            pause: false
        });

        // Smooth scroll for anchor links
        $(document).on('click', 'a[href^="#"]', function (e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: $($(this).attr('href')).offset().top - 80
            }, 900);
        });

        // ===== Add active class to current page =====
        var currentPath = window.location.pathname.replace(/\/$/, ""); // remove trailing slash
        $('.navbar-nav .nav-link').each(function () {
            var linkPath = $(this).attr('href').replace(window.location.origin, '').replace(/\/$/, "");

            if (currentPath === linkPath) {
                $(this).addClass('active');

                // If inside dropdown, also highlight parent
                var parentDropdown = $(this).closest('.nav-item.dropdown');
                if (parentDropdown.length) {
                    parentDropdown.find('.nav-link.dropdown-toggle').addClass('active');
                }
            } else {
                $(this).removeClass('active');
            }
        });

    });

})(jQuery);
