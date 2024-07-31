var RegionalController = (function ($) {
    return {
        summary: function () {
            RegionalController.Summary.init();
        },
         getState: function () {
            $('.country').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var countrycode = (elem.val()).toString();
                if (countrycode === "") {
                    $(".district,.state").val('');
                    $(".district,.state").trigger("chosen:updated");
                    return;
                }
                var encryptedcountrycode = CryptoJS.AES.encrypt(countrycode, encriptionKey).toString();
                $.ajax({type: 'post',
                    url: baseHttpPath + '/loc/get-state',
                    dataType: 'json',
                    data: {countrycode: encryptedcountrycode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.state').html(data.template);
                            $(".state").trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                         $().showScreenLoader();
                    },
                    complete: function (jqXHR, textStatus) {
                        $().hideScreenLoader();
                    }
                });
            });
        },
        getDistrict: function () {
            
            $('.state').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var statecode = (elem.val()).toString();
                if (statecode === "") {
                    $(".district").val('');
                    $(".district").trigger("chosen:updated");
                    return;
                }
                var encryptedstatecode = CryptoJS.AES.encrypt(statecode, encriptionKey).toString();
                $.ajax({type: 'post',
                    url: baseHttpPath + '/loc/get-district',
                    dataType: 'json',
                    data: {statecode: encryptedstatecode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $(".district").html(data.template);
                            $(".district").trigger("chosen:updated");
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
            });
        },
    };
}(jQuery));

RegionalController.Summary = (function ($) {
    var attachEvents = function () {
       RegionalController.getState();
        RegionalController.getDistrict();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


