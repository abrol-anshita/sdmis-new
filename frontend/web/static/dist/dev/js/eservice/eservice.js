
var EserviceController = (function ($) {
    return {
        createUpdate: function () {
            EserviceController.CreateUpdate.init();
        }
    };
}(jQuery));
EserviceController.CreateUpdate = (function ($) {
    
    var attachEvents = function () {
        checkEnrollmentNo();
        checkFeeChange();
        locateStudyCenter();
        checkSubject();
        $("#changeaddress-state").trigger("change");
        prev_dob = $(".previous_dob").val();
        start_date = $(".start_date").val();
        end_date = $(".end_date").val();
        
        $(".date_of_birth").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            startDate: start_date,
            endDate : end_date,
        });
        
        $('#changeaddress-state').on('change', function(){
            var state = $('#changeaddress-state').val();
            $('#changeaddress-pincode').val('');
            if (state) {
                $.ajax({
                    url: '/registration/get-district',
                    method: 'post',
                    data: {state: state},
                    success: function (data) {
                        $("select#changeaddress-district").html(data);
                        $("#changeaddress-district").trigger("chosen:updated");
                    }
                });
            } 
        });
        
        $('#changeaddress-pincode').on('change', function(){
            var  stateCode = $('#changeaddress-state').val();
            var elem = $(this);
            var pincode = elem.val();
            if(!pincode){
                return;
            }
            $.ajax({
               url: '/registration/get-pincode',
               method: 'post',
               data: {stateCode: stateCode},
               success: function(data){
                   if(data){
                        var array = data.split(",");
                        var exist = false; //$.inArray( pincode.slice(0, 2), array);var n = str.startsWith("hello");
                        $.each(array, function( index, value ) {
                            exist = pincode.startsWith(value);
                            if(exist){
                                return false;
                            }
                        });  
                        if(!exist){
                            alert('Please enter valid Pincode!!');
                            elem.val('');
                        }   
                   }
               }
            });
        });
    };
    
    
   function checkSubject()
   {
       $('.new_subject').on('change', function () {
            var subjectCode = $(this).val();
            if (!subjectCode) {
                return;
            }
            var id = $(this).attr('id');
            $('.new_subject').each(function () {
                if (id !== $(this).attr('id') && $(this).val() == subjectCode) {
                    alert('You have already selected this subject');
                    $('#' + id).val('');
                    $('#' + id).trigger("chosen:updated");
                    return false;
                }
            });
        });
   }
        
    function checkEnrollmentNo()
    {
        $('#duplicatedocumentform-enrollment_no').on('change', function(e){
            var enrollmentNo = $('#duplicatedocumentform-enrollment_no').val();
           
                if(enrollmentNo === 'undefined' || enrollmentNo === ''){
                    alert('Please enter enrollment no.');
                    return false;
                }
                
                $.ajax({
                    url: 'get-address',
                    method: 'post',
                    data: {enrollmentNo: enrollmentNo},
                    success: function(data){
                        if(data.existEnrollment == 0){
                            alert("No such enrollment exists");
                            return false;
                        }
                        if(data.existEnrollment == 1){
                            var delivery_type = $("#duplicatedocumentform-delivery_type").val();
                            if(delivery_type == 2){
                                $(".postal-address").show();
                                $('#correspondence_address').text(data.address);
                            }
                            return true;
                        }
                    }
                });
        });
    }
    
    
    function checkFeeChange()
    {
        $('#otherdetailschangeform-new_details').on('change', function(e){
            $(".change-fee").hide();
            $('#fee_amount').text('');
            var detail_id  = $(this).val();
            var eservice_id = $('#otherdetailschangeform-correction_type').val();
            if(detail_id === 'undefined' || detail_id === ''){
                alert('Please enter valid detail.');
                return false;
            }

            if((detail_id == 1 || detail_id == 4 || detail_id == 33 || detail_id == 'male')){
                $.ajax({
                    url: 'change-fees',
                    method: 'post',
                    data: {new_details: detail_id, eservice_id : eservice_id},
                    success: function(data){
                        if(data.differenceFees > 0){
                            $(".change-fee").show();
                            $('#fee_amount').text(data.differenceFees);
                        }
                    }
                });
            }
            
        });
    }
    
     function locateStudyCenter()
    {
        $('.study_center_country').on('change', function () {
            var country = $(this).val();
            if (!country) {
                $('.study_center_state').html('');
                $('.study_center_stat').trigger('chosen:updated');

                $('.study_center_district').html('');
                $('.study_center_district').trigger('chosen:updated');
                return false;
            }
            $.ajax({
                url: '/registration/get-state',
                method: 'post',
                data: {country: country, showStudyCenter: 1},
                success: function (data) {
                    $('select.study_center_state').html(data);
                    $('.study_center_state').trigger('chosen:updated');
                }
            });
        });

        $('.study_center_state').on('change', function () {
            var state = $(this).val();
            if (!state) {
                $('.study_center_district').html('');
                $('.study_center_district').trigger('chosen:updated');
                return false;
            }
            $.ajax({
                url: '/registration/get-district',
                method: 'post',
                data: {state: state},
                success: function (data) {
                    $('select.study_center_district').html(data);
                    $('.study_center_district').trigger('chosen:updated');
                }
            });
        });
        
        $('.study_center_district').on('change', function () {
            var district = $(this).val();
            if (!district) {
                return false;
            }
            getStudyCenter();
        });
        
         function getStudyCenter(options) {
            var district = $('.study_center_district').val();
            if (!district) {
                return false;
            }
            var params = {
                district: district
            }
            Object.assign(params, options);
            $.ajax({
                url: 'get-study-center',
                method: 'post',
                data: params,
                success: function (data) {
                    if (data.status == "1") {
                        $('#studyCenterList').html(data.studyCenterlist);
                    }
                    if (data.status == "0") {
                        $('#studyCenterList').html('');
                        alert(data.message);
                    }
                }
            });
        }
    }
    
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));