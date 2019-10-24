
var DatesheetEditController = (function ($) {
    return {
        createUpdate: function () {
            DatesheetEditController.CreateUpdate.init();
        }
    };
}(jQuery));
DatesheetEditController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        $(".from__date").datetimepicker({
            format: 'yyyy-mm-dd hh:ii',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.to__date').datetimepicker('setStartDate', startDate);
        }).on('clearDate', function (selected) {
            $('.to__date').datetimepicker('setStartDate', null);
        });


        $(".to__date").datetimepicker({
            format: 'yyyy-mm-dd hh:ii',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.from__date').datetimepicker('setEndDate', endDate);
        }).on('clearDate', function (selected) {
            $('.from__date').datetimepicker('setEndDate', null);
        });

        $(".practical_from__date").datetimepicker({
            format: 'yyyy-mm-dd hh:ii',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var examStartDate = new Date(selected.date.valueOf());
            $('.practical_to__date').datetimepicker('setStartDate', examStartDate);
        }).on('clearDate', function (selected) {
            $('.practical_to__date').datetimepicker('setStartDate', null);
        });

        $(".practical_to__date").datetimepicker({
            format: 'yyyy-mm-dd hh:ii',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var examEndDate = new Date(selected.date.valueOf());
            $('.practical_from__date').datetimepicker('setEndDate', examEndDate);

        }).on('clearDate', function (selected) {
            $('.practical_from__date').datetimepicker('setEndDate', null);

        });

        $(".foreign_from__date_theory").datetimepicker({
            format: 'yyyy-mm-dd hh:ii',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var examStartDate = new Date(selected.date.valueOf());
            $('.foreign_end__date_theory').datetimepicker('setStartDate', examStartDate);
        }).on('clearDate', function (selected) {
            $('.foreign_end__date_theory').datetimepicker('setStartDate', null);
        });

        $(".foreign_end__date_theory").datetimepicker({
            format: 'yyyy-mm-dd hh:ii',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var examEndDate = new Date(selected.date.valueOf());
            $('.foreign_from__date_theory').datetimepicker('setEndDate', examEndDate);

        }).on('clearDate', function (selected) {
            $('.foreign_from__date_theory').datetimepicker('setEndDate', null);

        });

        $(".foreign_from__date_practical").datetimepicker({
            format: 'yyyy-mm-dd hh:ii',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var examStartDate = new Date(selected.date.valueOf());
            $('.foreign_end__date_practical').datetimepicker('setStartDate', examStartDate);
        }).on('clearDate', function (selected) {
            $('.foreign_end__date_practical').datetimepicker('setStartDate', null);
        });

        $(".foreign_end__date_practical").datetimepicker({
            format: 'yyyy-mm-dd hh:ii',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var examEndDate = new Date(selected.date.valueOf());
            $('.foreign_from__date_practical').datetimepicker('setEndDate', examEndDate);

        }).on('clearDate', function (selected) {
            $('.foreign_from__date_practical').datetimepicker('setEndDate', null);

        });


    };

    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));