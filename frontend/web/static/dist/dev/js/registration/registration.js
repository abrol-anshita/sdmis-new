
var RegistrationController = (function ($) {
    return {
        createUpdate: function () {
            RegistrationController.CreateUpdate.init();
        }
    };
}(jQuery));
RegistrationController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        nameHint();
        copyAddress();
        uploadFile();
        $('#BasicDetailForm').on('afterValidate', function (event, messages, errorAttributes) {
            if ($('#BasicDetailForm').find('.has-error').length) {
                $("#accordion .collapse").each(function (index, value) {
                    if (!$(this).hasClass('show')) {
                        $(this).addClass('show');
                    }
                });
            }
        });
        
    };
    
    function nameHint(){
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
    }
    function copyAddress(){
        $("#registrationform-same_as_permanent_address").change(function() {
            var value = $(this).prop("checked") ? true : false;                     
            if(value){
                $('#registrationform-correspondence_house_no').val($('#registrationform-permanent_house_no').val());
                $('#registrationform-correspondence_street').val($('#registrationform-permanent_street').val());
                $('#registrationform-correspondence_village').val($('#registrationform-permanent_village').val());
                
                $('#registrationform-correspondence_state').val($('#registrationform-permanent_state').val());
                $("#registrationform-correspondence_state").trigger("chosen:updated");
                
                $('#registrationform-correspondence_district').val($('#registrationform-permanent_district').val());
                $("#registrationform-correspondence_district").trigger("chosen:updated");
                
                $('#registrationform-correspondence_pin_code').val($('#registrationform-permanent_pin_code').val());
                $('#registrationform-correspondence_telephone_code').val($('#registrationform-permanent_telephone_code').val());
                $('#registrationform-correspondence_telephone_no').val($('#registrationform-permanent_telephone_no').val());
            }else{
                $('#registrationform-correspondence_house_no').val('');
                $('#registrationform-correspondence_street').val('');
                $('#registrationform-correspondence_village').val('');
                
                $('#registrationform-correspondence_state').val('');
                $("#registrationform-correspondence_state").trigger("chosen:updated");
                
                $('#registrationform-correspondence_district').val('');
                $("#registrationform-correspondence_district").trigger("chosen:updated");
                
                $('#registrationform-correspondence_pin_code').val('');
                $('#registrationform-correspondence_telephone_code').val('');
                $('#registrationform-correspondence_telephone_no').val('');
            }
        });
    }
    
    function uploadFile(){
        $('button.uploadFileBtn').uploadFile({
            maxImage:1,
            cloudUpload: false,
            addRemoveLinks: false,
            acceptedFiles: ".jpg,.png,.gif",
            onSuccess: function (file, data) {
                console.log(data);
            }
        });
        
        $('.upload__category').on('click', function(){
            $('#registrationform-category_certificate').val(file);
            $('.input__category').html(file);
        });
        $('.upload__disability').on('click', function(){
            $('#registrationform-disability_certificate').val(file);
            $('.input__disability').html(file);
        });
        $('.upload__ex_serviceman').on('click', function(){
            $('#registrationform-ex_serviceman_certificate').val(file);
            $('.input__ex_serviceman').html(file);
        });
        $('.upload__ex_serviceman').on('click', function(){
            $('#registrationform-ex_serviceman_certificate').val(file);
            $('.input__ex_serviceman').html(file);
        });
        $('.upload__photo').on('click', function(){
            $('#registrationform-photo').val(file);
            $('.input__photo').html(file);
        });
        $('.upload__identity_document').on('click', function(){
            $('#registrationform-identity_document').val(file);
            $('.input__identity_document').html(file);
        });
        $('.upload__signature').on('click', function(){
            $('#registrationform-signature').val(file);
            $('.input__signature').html(file);
        });
        $('.upload__birth__certificate').on('click', function(){
            $('#registrationform-birth_certificate').val(file);
            $('.input__birth__certificate').html(file);
        });
        $('.upload__previous_qual__certificate').on('click', function(){
            $('#registrationform-previous_qualification_certificate').val(file);
            $('.input__previous_qual__certificate').html(file);
        });
        $('.upload__correspondence__certificate').on('click', function(){
            $('#registrationform-correspondence_certificate').val(file);
            $('.input__correspondence__certificate').html(file);
        });
        $('.upload__other__certificate').on('click', function(){
            $('#registrationform-other_certificate').val(file);
            $('.input__other__certificate').html(file);
        });
    }
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));