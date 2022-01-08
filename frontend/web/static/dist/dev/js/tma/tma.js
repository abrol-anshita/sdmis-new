var TmaController = (function ($) {
    return {
        createUpdate: function () {
            TmaController.CreateUpdate.init();
        },
        changeMediumDownload: function () {
            $('.medium-code').on('change', function (e) {
                var elem = $(this);
                var mediumCode = elem.val();
                var subjectTmaContainer = elem.closest('.js-tmaSubjectSection');
                if(typeof mediumCode != 'undefined' && mediumCode != ''){
                    subjectTmaContainer.find(".js-tmaMediums").addClass('d-none');
                    subjectTmaContainer.find(".js-tmaMedium" + mediumCode).removeClass('d-none');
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

