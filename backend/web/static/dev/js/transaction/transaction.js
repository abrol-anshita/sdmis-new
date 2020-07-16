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
            $(".from__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true
            }).on('changeDate', function (selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.to__date').datepicker('setStartDate', startDate);
            }).on('clearDate', function (selected) {
                $('.to__date').datepicker('setStartDate', null);
            });
            
            $(".to__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true
            }).on('changeDate', function (selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.from__date').datepicker('setEndDate', endDate);
            }).on('clearDate', function (selected) {
                $('.from__date').datepicker('setEndDate', null);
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
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));