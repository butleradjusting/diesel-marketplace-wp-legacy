(function ($) {
    $(document).ready(function () {
        // hoverable gallery preview using Brazzers Carousel library
        var brazzers_carousel = $('.brazzers-carousel');
        if (brazzers_carousel.length > 0) {
            brazzers_carousel.brazzersCarousel();

            brazzers_carousel.each(function () {
                // remaining number of photos
                if (typeof $(this).data('remaining') !== undefined && $(this).data('remaining') > 0) {
                    let remaining_number = parseInt($(this).data('remaining'));
                    var remaining_label = remaining_number + ' ' + photo_remaining_singular;
                    if (remaining_number > 1) {
                        var remaining_label = remaining_number + ' ' + photo_remaining_plural;
                    }

                    $(this).find('.tmb-wrap').append('<div class="remaining"><i class="stm-icon-album"></i><p>' + remaining_label + '</p></div>');
                }
            });

            $('.brazzers-carousel .tmb-wrap-table > div:nth-child(5)').on('mouseenter', function () {
                $(this).parent().siblings('.remaining').addClass('active');
            });

            $('.brazzers-carousel .tmb-wrap-table > div:nth-child(5)').on('mouseleave', function () {
                $(this).parent().siblings('.remaining').removeClass('active');
            });

            $('.brazzers-carousel .tmb-wrap').on('mouseleave', function () {
                $(this).find('.tmb-wrap-table > div').removeClass('active');
                $(this).find('.tmb-wrap-table > div:first-child').trigger('mouseenter');
            });
        }
        function adjustImageInnerHeight() {
            $('.mvl-card-skins.listing-list-loop').each(function () {
                let cardHeight = $(this).outerHeight()
                $(this)
                    .find('.image-inner, .interactive-hoverable')
                    .css('height', cardHeight + 'px')
            })
        }

        $(window).on('load resize', adjustImageInnerHeight)
    });
})(jQuery)