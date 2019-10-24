
var TransactionController = (function ($) {
    return {
        summary: function () {
            TransactionController.Summary.init();
        },
        checkTransaction: function () {
            $('.checkTransactionStatus').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var transactionId = elem.data('id');
                if (typeof transactionId === "undefined" || transactionId === "" || transactionId <= 0) {
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/transaction/check-status',
                    dataType: 'json',
                    data: {id: transactionId, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {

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
                    }
                });

            });
        },
      viewTrans : function () {
        $('.checkPayment').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            var url = elem.data('url');

            if (typeof url === 'undefined' || url === '') {
                return;
            }

            $.ajax({
                type: 'post',
                url: url,
                dataType: 'json',
                data:{
                    id:$(this).attr('data-id')
                },
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        $('#viewTransactionModal').html(data.template);
                        $('#viewTransactionModal').modal('show');
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-eye');
                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                    elem.find('.fa').addClass('fa-spin fa-spinner').removeClass('fa-eye');
                },
                complete: function (jqXHR, textStatus) {
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-eye');
                }
            });
        });
    }, 
    };
    
}(jQuery));
TransactionController.Summary = (function ($) {
    var attachEvents = function () {
        TransactionController.checkTransaction();
        TransactionController.viewTrans();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));