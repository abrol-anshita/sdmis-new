var TradeController = (function ($) {
    return {
        summary: function () {
            TradeController.Summary.init();
        }
    };
}(jQuery));

TradeController.Summary = (function ($) {
    var attachEvents = function () {
        $('.uploadTradePhoto').uploadFile({
            onSuccess: function (file, response) {
                if(response.success == "1") {
                   $('.uploadTradePhoto').append('<img src="'+response.media.cdnPath+'"  />');
                   $('#msttradeform-trade_media_id').val(response.media.orig);
                   $('.c-uploadwrap__textsection').addClass("d-none");
                   
                } 
            }
        });
        $('.deleteTradeMedia').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            var elem = $(this);
            
            var mediaId = elem.data('mediaid');
            var tradeGuid = $('#msttradeform-guid').val();
            if(typeof mediaId === "undefined" || mediaId === "" || typeof tradeGuid === "undefined" || tradeGuid === "" ) {
                return;
            }
            
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to delete this trade media?',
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
                            url: baseHttpPath + '/trade/delete-media',
                            dataType: 'json',
                            data: {mediaId: mediaId, tradeGuid: tradeGuid, _csrf: yii.getCsrfToken()},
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