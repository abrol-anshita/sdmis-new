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
        tmaCheckBox: function () {
            $(".js-tmaChecked").on('click', function (e) {
                //alert('sdfg');
                var elem = $(".js-tmaMarkingContainer");
                if(this.checked) {
                    elem.removeClass('hide');
                    elem.find('input').first().focus();
                }else{
                    elem.addClass('hide');
                }
            });
        },
    };
}(jQuery));

TmaController.CreateUpdate = (function ($) {
    var attachEvents = function () {
       
        TmaController.changeMediumDownload();
        TmaController.tmaCheckBox();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

