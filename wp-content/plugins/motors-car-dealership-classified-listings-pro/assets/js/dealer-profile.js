jQuery(document).ready(function ($) {
    $('#stm_submit_review .submit-review').on('click', function (e) {
        e.preventDefault()

        if (!$(this).hasClass('disabled')) {
            $.ajax({
                url: ajaxurl,
                dataType: 'json',
                context: this,
                data:
                    $(this).closest('form').serialize() +
                    '&action=mvl_submit_review&security=' +
                    stm_security_nonce,
                beforeSend: function () {
                    $(this)
                        .closest('form')
                        .find('.stm-icon-load1')
                        .addClass('activated')
                    $('#write-review-message ').slideUp()
                },
                success: function (data) {
                    $(this)
                        .closest('form')
                        .find('.stm-icon-load1')
                        .removeClass('activated')

                    if (data.message) {
                        $('#write-review-message ').text(data.message).slideDown()
                    }

                    if (data.updated) {
                        if (data.message) {
                            setTimeout(function () {
                                window.location.href = data.updated
                                location.reload()
                            }, 1500)
                        } else {
                            window.location.href = data.updated
                            location.reload()
                        }
                    }
                },
            })
        }
    })
    $( '.stm-comment-dealer-wrapper .stm-bottom .stm-report-review a' ).on(
        'click',
        function (e) {
            e.preventDefault();

            if ( ! $( this ).hasClass( 'reported' )) {
                var stmID = $( this ).data( 'id' );
                $.ajax(
                    {
                        type: "POST",
                        url: ajaxurl,
                        dataType: 'json',
                        context: this,
                        data: {
                            'id': stmID,
                            'action': 'mvl_report_review',
                            'security': stm_security_nonce
                        },
                        beforeSend: function () {
                            $( this ).addClass( 'reported' );
                        },
                        success: function (data) {
                            if (data.message) {
                                $( this ).text( data.message );
                            }
                        }
                    }
                );
            }
        }
    );

    $('body').on('click', '.stm-load-more-dealer-reviews a', function (e) {
        e.preventDefault()

        if (
            $(this)
                .closest('.stm-load-more-dealer-reviews')
                .hasClass('not-clickable')
        ) {
            return false
        }

        var offset = $(this).attr('data-offset')
        var user_id = $(this).data('user')

        $.ajax({
            url: ajaxurl,
            data: {
                action: 'mvl_ajax_dealer_load_reviews',
                offset: offset,
                user_id: user_id,
                security: stm_security_nonce,
            },
            method: 'POST',
            dataType: 'json',
            context: this,
            beforeSend: function () {
                $(this)
                    .closest('.stm-load-more-dealer-reviews')
                    .addClass('not-clickable')
            },
            success: function (data) {
                $(this)
                    .closest('.stm-load-more-dealer-reviews')
                    .removeClass('not-clickable')
                if (data.html) {
                    $(this)
                        .closest('.tab-pane')
                        .find('#stm-dealer-reviews-units')
                        .append(data.html)
                }
                if (data.new_offset) {
                    $(this).attr('data-offset', data.new_offset)
                }
                if (data.button == 'hide') {
                    $(this).closest('.stm-load-more-dealer-reviews').slideUp()
                }
            },
        })
    })

})


