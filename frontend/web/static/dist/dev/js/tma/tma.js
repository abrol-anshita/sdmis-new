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
                    elem.removeClass('d-none');
                    elem.find('input').first().focus();
                }else{
                    elem.addClass('hide');
                }
            });
        },
        onTmaSelectDraft: function(){
            $('.photoUpload').on('change', function () {
                var filename = $(".photoUpload").val();
                $('.js-buttonFinalDraft').text('Next');
                if (/^\s*$/.test(filename)) {
                    $("#newTma").val('');
                } else {
                    $("#newTma").val(filename.replace("C:\\fakepath\\", ""));
                    $(".js-isTmaDraft").val(0);
                }
                //RegistrationController.previewImage(this, 'identity-document-image');
            });
        },
        onFinalSubmit: function(){
            $('.js-finalSubmit').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                bootbox.confirm({
                    title: "Confirm",
                    message: 'Are you sure you want to Final Submit your TMA? Before final submit please preview your TMA, Once you final submit you can\'t upload Again',
                    className: "modal__wrapperV2",
                    buttons: {
                        confirm: {
                            label: 'Yes, Final Submit Tma',
                            className: 'btn btn-info white--color btn-sm'
                        },
                        cancel: {
                            label: 'No, Preview Tma',
                            className: 'btn btn-danger white--color btn-sm'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            $('#TmaForm').submit();
                        } else {
                            $('.js-tmaDraftPreview').trigger('click');
                        }
                    }
                });
            });
        }
    };
}(jQuery));

TmaController.CreateUpdate = (function ($) {
    var attachEvents = function () {
       
        TmaController.changeMediumDownload();
        TmaController.tmaCheckBox();
        TmaController.onTmaSelectDraft();
        TmaController.onFinalSubmit();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

