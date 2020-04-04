var ObeResultController = (function ($) {
    return {
        createUpdate: function () {
            ObeResultController.CreateUpdate.init();
        },
        exportReport: function(){
            $('.obe_result_export').click(function (e) {
               e.preventDefault();
               var querystring = window.location.search;
               window.location =  'obe-result-export' + querystring;
            });
         
        },
        
         printReport: function(){
            $('.obe_result_print').click(function (e) {
               e.preventDefault();
               var querystring = window.location.search;
               var url = 'obe-result-report' + querystring;
               window.open(url,'_blank');
               //window.location =  baseHttpPath + '/student/tma-report' + querystring;
            });
            
        },
    };
}(jQuery));

ObeResultController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        ObeResultController.exportReport();
        ObeResultController.printReport();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

