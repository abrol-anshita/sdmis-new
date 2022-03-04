var DigitalLibraryController = (function ($) {
    return {
        createUpdate: function () {
            DigitalLibraryController.CreateUpdate.init();
        },
        
       
    };
}(jQuery));
DigitalLibraryController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        toggleStudents();
        

    };
    function toggleStudents() {  
        var students = $('.js-students');
        var working = $('.js-working');
        students.hide();
        working.hide();
        $('#libraryusersregistrationform-profession').on('change', function(){
            var profession = document.getElementById('libraryusersregistrationform-profession');
            var professionValue = profession.value;

            if(professionValue == 1){
               students.show();
               working.hide();
            }
            if(professionValue == 2){
                working.show();
                students.hide();
            }
            if(professionValue == 3){
                students.hide();
                working.hide();
            }
        });
    };
    
    return {
        init: function () {
            attachEvents();
            
        }
    };
}(jQuery));