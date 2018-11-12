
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
        prev_dob = $(".previous_dob").val();
        start_date = $(".start_date").val();
        end_date = $(".end_date").val();
        
        $(".date_of_birth").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            startDate: start_date,
            endDate : end_date,
        });
    };
    
   
        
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
    
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));