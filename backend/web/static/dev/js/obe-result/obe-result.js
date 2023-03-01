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
        
        popUp : function(){    
            $('.image_link').click(function (e) {
                e.preventDefault();
               $('#obeImageModalForAll').modal('show');
            });
        },
        
        otherNames: function() {
//          $('.other_talent1').hide();
//          $('.other_talent2').hide();
          $('.talent1').on('change', function(e) {
              $val = $('#studentresultform-subjects-3144').val();
              if($val == 9){
                  $('.other_talent1').show();
                  $('.txtOtherTalent1').prop("required", true);
              }else{
                  $('.other_talent1').hide();
                  $('.txtOtherTalent1').prop("required", false);
              }
             
          });
          $('.talent2').on('change', function(e) {
              $val = $('#studentresultform-subjects-3148').val();
              if($val == 9){
                  $('.other_talent2').show();
                  $('.txtOtherTalent2').prop("required", true);
              }else{
                  $('.other_talent2').hide();
                  $('.txtOtherTalent2').prop("required", false);
              }
             
          });
        },
    };
}(jQuery));

ObeResultController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        $('.talent1').trigger('change');
        $('.talent1').trigger('change');
        ObeResultController.exportReport();
        ObeResultController.printReport();
        ObeResultController.otherNames();
        ObeResultController.popUp();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

