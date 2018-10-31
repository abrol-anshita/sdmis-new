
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
        prev_dob = $(".previous_dob").val();
        start_date = $(".start_date").val();
        end_date = $(".end_date").val();
        //month_year = prev_dob.substring(3,2);
       // start_date = '01-'+ month_year;
        //end_date = '31-' + month_year;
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
    
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));