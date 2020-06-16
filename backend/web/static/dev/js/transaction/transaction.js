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
        }
    };
}(jQuery));

TransactionController.Summary = (function ($) {
    var attachEvents = function () {
        TransactionController.initialteRefund();
        TransactionController.processRefund();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));