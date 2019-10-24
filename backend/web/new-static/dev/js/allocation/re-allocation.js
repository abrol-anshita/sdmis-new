
var ReAllocationController = (function ($) {
    return {
        summary: function () {
            ReAllocationController.Summary.init();
        },
        loadModal: function () {
            $('.js-loadReallocationModal').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCode = elem.data('regional');
                if (typeof regionalCode === "undefined" || regionalCode === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Message',
                        message: 'Sorry, Please pick regional Centre.',
                    });
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/allocation/load-reallocation-modal',
                    dataType: 'json',
                    data: {regionalCode: regionalCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {

                            $('#examCenterModal').html(data.template);
                            $('#examCenterModal').modal('show');

                            $('.js-reallocate').prop("disabled", true);
                            $(".chzn-select").chosen({width: '100%'});
                            ReAllocationController.loadStudyCenterDataAndExamCentre(regionalCode);
                            ReAllocationController.reallocateCenter(regionalCode);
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
        },
        reallocateCenter: function () {
            $('.js-reallocate').off('click', '.js-reallocate').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                
                var reason = $('.js-reason').val();
                var studyCenterId = $('#js-studyCentreModal option:selected').val();
                if (typeof studyCenterId === "undefined" || studyCenterId === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Error',
                        message: 'Study Centre can not be blank.',
                    });
                    return;
                }
                
                var examCenters = [];
                $.each($('#js-examCentreModal option:selected'), function (indx, obj) {
                    examCenters.push($(obj).val());
                });

                // var examCentreId = $('#js-mediumExamCentreInput option:selected').val();
                if (examCenters.length <= 0) {
                    $().General_ShowErrorMessage({message: "Please select atleast one exam centre."});
                    return;
                }
                
               
                if (typeof reason === "undefined" || reason === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Error',
                        message: 'Exam Centre reallocation reason can not be blank.',
                    });
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/allocation/update-reallocation-center',
                    dataType: 'json',
                    data: {studyCenterId: studyCenterId, examCenters: examCenters, reason: reason, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            location.reload();
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        $().showScreenLoader();
                        elem.prop('disabled', true).html('Please wait..');
                    },
                    complete: function (jqXHR, textStatus) {
                        $().hideScreenLoader();
                        elem.prop('disabled', false).html('Reallocate')
                    }
                });
            });
        },
        loadStudyCenterDataAndExamCentre: function (regionalCode) {
            $('#js-studyCentreModal').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var studyCenterId = elem.val();
                if (typeof studyCenterId === "undefined" || studyCenterId === "") {
                    $("#js-examCentreModal").val('');
                    $("#js-examCentreModal").trigger("chosen:updated");
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/allocation/get-study-center-data',
                    dataType: 'json',
                    data: {regionalCode: regionalCode, studyCenterId: studyCenterId, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#js-loadCenterData').html(data.centerTemplate)
                            $('#js-examCentreModal').html(data.template);
                            $("#js-examCentreModal").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
                            $('.examCenterBlock').removeClass('d-none');
                            $('.js-reallocate').prop("disabled", false);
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
        }
    };
}(jQuery));
ReAllocationController.Summary = (function ($) {
    var attachEvents = function () {
        ReAllocationController.loadModal();

    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));