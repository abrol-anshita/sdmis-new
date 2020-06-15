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
        }
    };
}(jQuery));

TransactionController.Summary = (function ($) {
    var attachEvents = function () {
        TransactionController.initialteRefund();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));