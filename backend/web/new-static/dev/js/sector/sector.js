var SectorController = (function ($) {
    return {
        summary: function () {
            SectorController.Summary.init();
        }
    };
}(jQuery));

SectorController.Summary = (function ($) {
    var attachEvents = function () {
        $('.uploadSectorPhoto').uploadFile({
            onSuccess: function (file, response) {
                if(response.success == "1") {
                   $('.uploadSectorPhoto').append('<img src="'+response.media.cdnPath+'"  />');
                   $('#mstsectorform-sector_media_id').val(response.media.orig);
                   $('.c-uploadwrap__textsection').addClass("d-none");
                   
                } 
            }
        });
        $('.deleteSectorMedia').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            var elem = $(this);
            
            var mediaId = elem.data('mediaid');
            var sectorGuid = $('#mstsectorform-guid').val();
            if(typeof mediaId === "undefined" || mediaId === "" || typeof sectorGuid === "undefined" || sectorGuid === "" ) {
                return;
            }
            
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to delete this sector media?',
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'c-button c-button-rounded c-button-success'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'c-button c-button-rounded c-button-inverse'
                    }
                },
                callback: function (result) {
                    if (result == true) {
                        $.ajax({type: 'post',
                            url: baseHttpPath + '/sector/delete-media',
                            dataType: 'json',
                            data: {mediaId: mediaId, sectorGuid: sectorGuid, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                   window.location = window.location ;
                                }
                            },
                            error: function (jqXHR, textStatus, errorThrown) {
                                $.fn.ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                            },
                            beforeSend: function (jqXHR, settings) {
                                $.fn.showScreenLoader();
                            },
                            complete: function (jqXHR, textStatus) {
                                $.fn.hideScreenLoader();
                            }
                        });
                    }
                }
            });
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));