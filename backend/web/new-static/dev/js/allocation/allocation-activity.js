var AllocationActivityController = (function ($) {
    return {
        summary: function () {
            AllocationActivityController.Summary.init();
        },
        updateDistance: function () {

            $('.js-updateButton').off('click', '.js-updateButton').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                AllocationActivityController.distanceAjax(elem);
            });
            
            $('.js-distance').off('change', '.js-distance').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                AllocationActivityController.distanceAjax(elem);
            });
            
            $('.js-distanceType').off('change', '.js-distanceType').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                AllocationActivityController.distanceAjax(elem);
            });
        },
        distanceAjax: function (elem) {
            var distance = elem.parents('tr').find('.js-distance').val();
            var guid = elem.parents('tr').find('.js-distance').data('guid');
            var distanceType = elem.parents('tr').find('.js-distanceType option:selected').val();
            if (typeof distance === "undefined" || distance === "") {
                return;
            }

            if (typeof guid === "undefined" || guid === "") {
                return;
            }

            if (distanceType == 1) {
                distance = (distance * 1000);
            }

            $.ajax({
                type: 'POST',
                url: baseHttpPath + '/api/allocation-activity/update-distance',
                dataType: 'json',
                data: {guid: guid, distance: distance, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        var updateDistance = (data.distance / 1000) + ' KM';
                        elem.parents('tr').find('.distance').html(updateDistance);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                    $().showScreenLoader();
                },
                complete: function (jqXHR, textStatus) {
                    $().hideScreenLoader();
                },
                async: false // <- this turns it into synchronous
            });
        }
    };
}(jQuery));
AllocationActivityController.Summary = (function ($) {
    var attachEvents = function () {
        AllocationActivityController.updateDistance();

    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));