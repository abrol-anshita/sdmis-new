
var PcpAllocationController = (function ($) {
    return {
        createUpdate: function () {
            PcpAllocationController.CreateUpdate.init();
        },
        locationUpdate: function () {
            $('.state').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var statecode = elem.val();
                if (statecode === "") {
                    $(".regional").val('');
                    $(".district").val('');
                    $(".regional").trigger("chosen:updated");
                    $(".district").trigger("chosen:updated");
                    return;
                }

                $.ajax({type: 'post',
                    // url: 'http://sdmisadmin.com/api/get-regional',
                    url: baseHttpPath + '/api/get-regional',
                    dataType: 'json',
                    data: {statecode: statecode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $(".regional").html(data.template);
                            $(".regional").trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $.fn.ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        $.fn.showScreenLoader();
                    },
                    complete: function (jqXHR, textStatus) {
                        $.fn.hideScreenLoader();
                    }
                });
            });


            $('.regional').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regional = elem.val();
                if (regional === "") {
                    $(".district").val('');
                    $(".district").trigger("chosen:updated");
                    return;
                }

                $.ajax({type: 'post',
                    // url: 'http://sdmisadmin.com/api/get-district-by-regional',
                    url: baseHttpPath + '/api/get-district-by-regional',
                    dataType: 'json',
                    data: {regional: regional, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $(".district").html(data.template);
                            $(".district").trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $.fn.ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        $.fn.showScreenLoader();
                    },
                    complete: function (jqXHR, textStatus) {
                        $.fn.hideScreenLoader();
                    }
                });
            });
        },
        getStudyCenter: function() {
            $('.ai_district').on('change', function (){
                var elem = $(this);
                var districtCode = elem.val();
                var courseCode = elem.data('coursecode');
                if (typeof districtCode === "undefined" || districtCode === "") {
                    return;
                }
                var guid = $(this).data('guid');
                var updateai = $(this).data('updateid');
                var assessmentcenter = $(this).data('assessmentcenter');
                $.ajax({
                    type: 'POST',
                    // url: 'http://sdmisadmin.com/modules/pcp-allocation/get-study-centre',
                    url: baseHttpPath + '/modules/pcp-allocation/get-study-centre',
                    dataType: 'json',
                    data: {districtCode: districtCode, courseCode: courseCode ,guid: guid, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#'+updateai).html(data.template);
                            $('#'+updateai).trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
                            var assessment = $('.'+assessmentcenter).data('assessment');
                            if(assessment){
                               $('#'+updateai).val(assessment);
                               $('#'+updateai).trigger("chosen:updated");
                            }
                        }else{
                            $('#'+updateai).html('');
                            $('#'+updateai).trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        $().showScreenLoader();
                    },
                    complete: function (jqXHR, textStatus) {
                        $().hideScreenLoader();
                    }
                });
            });
            $('.ai_district').trigger('change');
        },
        changeType: function(){
            $("input:radio[name='PcpCentreAllocation[sec_type]']").on('change', function(){

                if($(this).val() == 2 && $(this).prop('checked')){
                    $('#sec').removeClass('hide');
                }else{
                    $('#sec').addClass('hide');
                } 
            });
            $("input:radio[name='PcpCentreAllocation[sec_type]']").trigger('change');
            
            $("input:radio[name='PcpCentreAllocation[sr_sec_type]']").on('change', function(){
                if($(this).val() == 2 && $(this).prop('checked')){
                    $('#sr_sec').removeClass('hide');
                }else{
                    $('#sr_sec').addClass('hide');
                } 
            });
            $("input:radio[name='PcpCentreAllocation[sr_sec_type]']").trigger('change');
            
            $('.same_as_sec').on('click', function(){
                if ($(this).is(':checked')) {
                    $('.sr_sec_type').addClass('hide');
                }else{
                    $('.sr_sec_type').removeClass('hide');
                }
            });
        }
    };
}(jQuery));
PcpAllocationController.CreateUpdate = (function ($) {
    var attachEvents = function () {        
        PcpAllocationController.changeType();
        PcpAllocationController.getStudyCenter();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));