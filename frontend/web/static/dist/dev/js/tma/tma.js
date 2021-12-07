var TmaController = (function ($) {
    return {
        createUpdate: function () {
            TmaController.CreateUpdate.init();
        },
        changeMediumDownload: function () {
            $('.medium-code').on('change', function (e) {
                var elem = $(this);
                var mediumCode = elem.val();
                if(typeof mediumCode != 'undefined' && mediumCode != ''){
                    $(".js-tmaMediums").addClass('d-none');
                    $(".js-tmaMedium" + mediumCode).removeClass('d-none');
                }
            });
        },
    };
}(jQuery));

TmaController.CreateUpdate = (function ($) {
    var attachEvents = function () {
       
        TmaController.changeMediumDownload();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

