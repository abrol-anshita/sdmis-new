var IntegrationController = (function ($) {
    return {
        summary: function () {
            IntegrationController.Summary.init();
        },
        loadPaymentForm: function () {
            $('#integrationType, #integrationSmSType').off().on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var type = elem.val();
                var unqid = elem.data('unqid');
                if (typeof unqid === "undefined" || unqid === "") {
                    return;
                }
                if (typeof type === "undefined" || type === "") {
                    $('.loadFormData').html('');
                    $('.loadSmsFormData').html('');
                    return;
                }
                IntegrationController.loadModal(elem, unqid, type);
            });
        },
        loadModal: function (elem, unqid, type) {
            $.ajax({type: 'post',
                url: baseHttpPath + '/payment/load-form',
                dataType: 'json',
                data: {unqid: unqid, type: type, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        if (type === 'JUSTSMS' || type === "FOXXGLOVE") {
                            $('.loadSmsFormData').html(data.template);
                        } else {
                            $('.loadFormData').html(data.template);
                        }
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    toastr.error(jqXHR.responseText);
                },
                beforeSend: function (jqXHR, settings) {
                    $('#globalLoader').show();
                },
                complete: function (jqXHR, textStatus) {
                    $('#globalLoader').hide();
                }
            });
        }
    };
}(jQuery));

IntegrationController.Summary = (function ($) {
    var attachEvents = function () {
     IntegrationController.loadPaymentForm();
     
     $('.deleteIntegration').off().on('click', function(e){
         var elem = $(this);
         bootbox.confirm({
                title: "Confirm",
                message: "Do you really want to delete this integration setting(s)?",
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'small button peach'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'small button grey'
                    }
                },
                callback: function (result) {
                    if (result === true) {
                       window.location = $(elem).data('url');
                    }
                }
            });
     })
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));