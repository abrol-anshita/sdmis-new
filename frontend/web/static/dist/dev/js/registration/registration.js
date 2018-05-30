
var RegistrationController = (function ($) {
    return {
        createUpdate: function () {
            RegistrationController.CreateUpdate.init();
        }
    };
}(jQuery));
RegistrationController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        $('#registrationform-name').on('change', function () {
            var name = $('#registrationform-name').val();
            name = name.split(" ");
            $('#first-name').html(name[0]);
            $('#middle-name').html(name[1]);
            $('#last-name').html(name.splice(2).join(' '));
        });

        $('#registrationform-father_name').on('change', function () {
            var fatherName = $('#registrationform-father_name').val();
            fatherName = fatherName.split(" ");
            $('#father-first-name').html(fatherName[0]);
            $('#father-middle-name').html(fatherName[1]);
            $('#father-last-name').html(fatherName.splice(2).join(' '));
        });

        $('#registrationform-mother_name').on('change', function () {
            var motherName = $('#registrationform-mother_name').val();
            motherName = motherName.split(" ");
            $('#mother-first-name').html(motherName[0]);
            $('#mother-middle-name').html(motherName[1]);
            $('#mother-last-name').html(motherName.splice(2).join(' '));
        });
        console.log('log this');
        if ($('#BasicDetailForm').find('.has-error').length) {
            alert('form Has Errors');
        }
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));