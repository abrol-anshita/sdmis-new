var CalendarController = (function ($) {
    return {
        summary: function () {
            CalendarController.Summary.init();
        },
        allocation: function () {
            $('.allocation').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var date = $(elem).data('date');
                var guid = $('.examcenter').data('guid');
                if (typeof guid === "undefined" || guid === "") {
                    return;
                }
                if (typeof date === "undefined" || date === "") {
                    return;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/calendar/allocation-date',
                    dataType: 'json',
                    data: {guid: guid, date: date, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {

                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                    },
                    complete: function (jqXHR, textStatus) {
                        ;
                    }
                });
            });
        }
    };
}(jQuery));

CalendarController.Summary = (function ($) {
    var attachEvents = function () {
        CalendarController.allocation();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));