
var BlockDateController = (function ($) {
    return {
        createUpdate: function () {
            BlockDateController.CreateUpdate.init();
        }
    };
}(jQuery));
BlockDateController.CreateUpdate = (function ($) {
    var attachEvents = function () {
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
            $('.extension__date').datetimepicker('setStartDate', endDate);
        }).on('clearDate', function (selected) {
            $('.from__date').datetimepicker('setEndDate', null);
            $('.extension__date').datetimepicker('setEndDate', null);
        });
        
        $(".extension__date").datetimepicker({
            format: 'DD-MM-YYYY',
            
        });
        
        $(".exam_from__date").datetimepicker({
            format: 'DD-MM-YYYY',
            
        }).on('changeDate', function (selected) {
            var examStartDate = new Date(selected.date.valueOf());
            $('.exam_to__date').datetimepicker('setStartDate', examStartDate);
        }).on('clearDate', function (selected) {
            $('.exam_to__date').datetimepicker('setStartDate', null);
        });

        $(".exam_to__date").datetimepicker({
            format: 'DD-MM-YYYY',
            
        }).on('changeDate', function (selected) {
            var examEndDate = new Date(selected.date.valueOf());
            $('.exam_from__date').datetimepicker('setEndDate', examEndDate);
            $('.exam_extension__date').datetimepicker('setStartDate', examEndDate);
        }).on('clearDate', function (selected) {
            $('.exam_from__date').datetimepicker('setEndDate', null);
            $('.exam_extension__date').datetimepicker('setEndDate', null);
        });
        
        $(".exam_extension__date").datetimepicker({
            format: 'DD-MM-YYYY',
            
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));