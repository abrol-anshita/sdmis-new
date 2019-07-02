var ResultController = (function ($) {
    return {
        summary: function () {
            ResultController.Summary.init();
        }
    };
}(jQuery));
ResultController.Summary = (function ($) {
    var attachEvents = function () {

        $('.viewResult').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            
            var guid = elem.data('guid');
            if(typeof guid === "undefined" || guid === "") {
                return;
            }
            
            
            $.fn.modal.defaults.spinner = $.fn.modalmanager.defaults.spinner =
                    '<div class="loading-spinner" style="width: 200px; margin-left: -100px;">' +
                    '<div class="loader">' +
                    '<span><img width="24" height="24" src="' + staticPath + '/dist/images/loading.svg"></span>' +
                    '<span class="text">please wait...</span>' +
                    '</div>' +
                    '</div>';


            $('body').modalmanager('loading');
            setTimeout(function () {
                $.get(baseHttpPath + '/result/load-modal',{guid: guid}, function (data) {
                    $('#loadModal').html(data).modal('show');
                });
            }, 500);

        });

    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

