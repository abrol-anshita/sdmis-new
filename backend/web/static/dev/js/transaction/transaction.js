var TransactionController = (function ($) {
    return {
        summary: function () {
            TransactionController.Summary.init();
        },
        initialteRefund: function(){
            $('.initiate-refund').on('click', function(){
                $('#processTransactionModal').modal();
                $('#processrefundform-comment').val('');
                $('#processrefundform-transaction_id').val('');
                $('.transaction').val($(this).attr('transactionId'));
            });
        },
        processRefund: function(){
            $('.process-refund').on('click', function(){
                $('#processTransactionModal').modal();
                $('#processrefundform-comment').val('');
                $('#processrefundform-transaction_refund_id').val('');
                $('.transaction__refund').val($(this).attr('transactionRefundId'));
            });
        },
        initialiseDate: function(){
            $(".from__date").datetimepicker({
                format: 'DD-MM-YYYY',
            }).on('changeDate', function (selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.to__date').datetimepicker('setStartDate', startDate);
            }).on('clearDate', function (selected) {
                $('.to__date').datetimepicker('setStartDate', null);
            });
            
            $(".to__date").datetimepicker({
                format: 'DD-MM-YYYY',
            }).on('changeDate', function (selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.from__date').datetimepicker('setEndDate', endDate);
            }).on('clearDate', function (selected) {
                $('.from__date').datetimepicker('setEndDate', null);
            });
        },
        checkTransaction: function () {
            $('.checkBulkTransactionStatus').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var transactionId = elem.data('id');
                if (typeof transactionId === "undefined" || transactionId === "" || transactionId <= 0) {
                    return;
                }
                var encryptedtransactionId = CryptoJS.AES.encrypt(transactionId, encriptionKey).toString();
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/bulk-transaction/check-status',
                    dataType: 'json',
                    data: {id: encryptedtransactionId, _csrf: yii.getCsrfToken()},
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
        checkOtherTransaction: function () {
            $('.checkOtherTransactionStatus').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var transactionId = elem.data('id');
                if (typeof transactionId === "undefined" || transactionId === "" || transactionId <= 0) {
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/other-transaction/check-status',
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
            $('.bulkScheduler').on('click', function (e) {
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
                        location.reload();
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
        }
    };
}(jQuery));

TransactionController.Summary = (function ($) {
    var attachEvents = function () {
        TransactionController.initialteRefund();
        TransactionController.processRefund();
        TransactionController.initialiseDate();
        CommonStudentController.changeIsConsumed();
        TransactionController.checkTransaction();
        TransactionController.viewTrans();
        TransactionController.checkOtherTransaction();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));