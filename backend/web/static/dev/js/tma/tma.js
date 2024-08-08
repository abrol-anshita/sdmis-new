var TmaController = (function ($) {
    return {
        listing: function() {
            TmaController.Listing.init();
        },
        createUpdate: function () {
            TmaController.CreateUpdate.init();
        },
        updateStatus: function () {
            $('.updateTma').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }

                var  message = '<div class="form-group has-margin-top-20">'+
                "Are You Sure You Want To Verify This TMA"
                '</div>';

                bootbox.confirm({
                    title: "Verify TMA",
                    message: message,
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Verify',
                            className: 'button blue small'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button grey small'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            var message = $('.message').val();
                            $.ajax({
                                type: 'GET',
                                url: url,
                                dataType: 'json',
                                data: {message: message, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        window.location = window.location;
                                    }
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    elem.find('.badge').removeClass('badge--spins');
                                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                                },
                                beforeSend: function (jqXHR, settings) {
                                    elem.find('.badge').addClass('badge--spins');
                                },
                                complete: function (jqXHR, textStatus) {
                                    elem.find('.badge').removeClass('badge--spins');
                                }
                            });
                        }
                    }
                });

                
            });
            $('.js-activeTma').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }

                var  message = '<div class="form-group has-margin-top-20">'+
                "Are You Sure You Want To Active This TMA"
                '</div>';

                bootbox.confirm({
                    title: "Active TMA",
                    message: message,
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Active',
                            className: 'button blue small'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button grey small'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            var message = $('.message').val();
                            $.ajax({
                                type: 'GET',
                                url: url,
                                dataType: 'json',
                                data: {message: message, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        window.location = window.location;
                                    }
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    elem.find('.badge').removeClass('badge--spins');
                                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                                },
                                beforeSend: function (jqXHR, settings) {
                                    elem.find('.badge').addClass('badge--spins');
                                },
                                complete: function (jqXHR, textStatus) {
                                    elem.find('.badge').removeClass('badge--spins');
                                }
                            });
                        }
                    }
                });

                
            });
        },
        tmaCheckBox: function () {
            $(".js-tmaChecked").on('click', function (e) {
                //alert('sdfg');
                var elem = $(".js-tmaMarkingContainer");
                if(this.checked) {
                    elem.removeClass('hide');
                    elem.find('input').first().focus();
                }else{
                    elem.addClass('hide');
                }
            });
        },

        unallocateStudent: function () {
            $(".js-unallocate_student").on('click', function (e) {
                e.preventDefault();

                var elem =  $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === "") {
                    return;
                }

                var enrollmentNo = elem.data('enrollment-no');
                if (typeof enrollmentNo === 'undefined' || enrollmentNo === "") {
                    return;
                }

                var subjectCode = elem.data('subject-code');
                if (typeof subjectCode === 'undefined' || subjectCode === "") {
                    return;
                }

                var postData = {
                    enrollmentNo: enrollmentNo,
                    subjectCode: subjectCode,
                    _csrf: yii.getCsrfToken()
                };
                bootbox.confirm({
                    title: "Un-Allocate Student TMA",
                    message: 'Are you sure you want to un-allocate student Tma?',
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'button blue small'
                        },
                        cancel: {
                            label: 'No',
                            className: 'button grey small'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            $.ajax({
                                type: 'POST',
                                url: url,
                                dataType: 'json',
                                data: postData,
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        
                                            $.fn.General_ShowErrorMessage({
                                                title: 'Message',
                                                message: 'Student TMA Un-Allocated successfully.',
                                                eventCallback: function () {
                                                    window.location = window.location;
                                                }
                                            });  
                                            
                                    } else {
                                        
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Alert',
                                            message: 'Failed To Un-Allocate Student Tma.',
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    }
                                    
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    elem.find('.badge').removeClass('badge--spins');
                                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                                },
                                beforeSend: function (jqXHR, settings) {
                                    elem.find('.badge').addClass('badge--spins');
                                },
                                complete: function (jqXHR, textStatus) {
                                    elem.find('.badge').removeClass('badge--spins');
                                }
                            });
                        }
                    }
                });
                

                // bootbox.confirm({
                //     title: "Un-Allocate Student TMA",
                //     message: 'Are you sure you want to un-allocate student Tma?',
                //     className: "modal__wrapper",
                //     buttons: {
                //         confirm: {
                //             label: 'Yes',
                //             className: 'button blue small'
                //         },
                //         cancel: {
                //             label: 'No',
                //             className: 'button grey small'
                //         }
                //     },
                //     callback: function (result) {
                //         if (result == true) {
                //             window.location = url;
                //         }
                //     }
                // });
            });
        },

        bulkunallocateStudent: function () {
            $(".js-bulk_unallocate_student_tma").on('click', function (e) {
                e.preventDefault();

                var elem =  $(this);

                var students = [];
                $('.checkboxMessages:checked').each(function () {
                    students.push(this.value);
                });

                if (students.length <= 0) {
                    $().General_ShowErrorMessage({message: "Oops! no students selected for perform this action."});
                    return;
                }
                var selected = $('.selectAction :selected').val();
                //alert(students);
                if (selected === 'bulkTmaUnallocate') {
                    TmaController.bulkUnallocateStudentTma(students);
                    return;
                }

            });
        },

        bulkUnallocateStudentTma : function (students) {
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to UnAllocate TMA of selected students?',
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function (result) {
                    if (result == true) {
                        
                        var url = baseHttpPath + '/student/bulk-un-allocate-student-tma'
                        
                        
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {students: students, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    if (data.failedMessages.length <= 0) {
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Message',
                                            message: 'Student(s) TMA Marks Unallocated successfully.',
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    } else {
                                        var messages = 'Some Student(s) TMA Un-Allocated successfully.</br> TMA Un-Allocation raise error below. </br>';
                                        for (var i in data.failedMessages) {
                                            messages += data.failedMessages[i] + '</br>';
                                        }
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Alert',
                                            message: messages,
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    }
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
                    }
                }
            });

        },

        mappedButton: function () {
            $(".js-mappedStudents").on('click', function (e) {
                //alert('sdfg');
                // var button = $(this);
                var elem = $(".js-mappedStudentSearch");
                if(elem.val() == 1) {
                    elem.val(0);
                }else{
                    elem.val(1);
                }
                $('#TmaSearchForm').submit();
            });
        },

        tmaAddQusetions: function (){
            $('.add-question').off('click', '.add-question').on('click', function (e) {
                e.stopPropagation();
                e.preventDefault();
                e.stopImmediatePropagation();

                var divClone = $("#template-question").clone();
                divClone.find('.row').append('<div class="form-grider cop-form design1" style="padding-top: 45px;"><span class="button grey small deleteRow" onclick="$(this).closest(\'.row\').remove();">Delete</span></div>');
                var divData = divClone.html();
                var formNo = $("#template-question").clone().data("form");
                var newFormNo = formNo + 1;
                $("#template-question").attr("data-form", newFormNo);
                $(".question-data").append(divData);
                $(".question-data").children("#row_1").attr("id", "rowQues" + newFormNo);
                $("#rowQues" + newFormNo).find("#question_no-input").attr("name", "TmaDetailForm[question]["+ newFormNo  +"][question_no]");
                $("#rowQues" + newFormNo).find("#max_marks-input").attr("name", "TmaDetailForm[question]["+ newFormNo  +"][max_marks]");
                
                return;
            });

        },

        tmaMarksTotal: function () {
            var maxMarks = $(".js-tmaMarkingContainer").data('max-marks');
            $(".js-calc").on('keyup', function (e) {
                var totalSum = 0;
                var currentInput = $(this);
                if(currentInput.val() != '' && parseInt(currentInput.val()) < 0){
                    $.fn.General_ShowErrorMessage({
                        title: 'Alert',
                        message: "Negative marks not allowed."
                    });
                    currentInput.val('');
                    $(".js-calc").trigger('keyup');
                    return;
                }

                $(".js-calc").each(function(index,item) {
                    var maxQuestMarks = $(this).data('max-quest-marks');
                    var questMarks = $(this);
                    var questMarksValue = questMarks.val();
                    if(questMarksValue > maxQuestMarks){
                        $.fn.General_ShowErrorMessage({
                            title: 'Alert',
                            message: "Marks cannot be greater than Max Marks"
                        });
                        questMarks.val('');
                        $(".js-calc").trigger('keyup');
                        return;
                    }
                });
               
                $(".js-calc").each(function(index,item) {
                    var item = $(this);
                    var itemValue = item.val();
                    if(itemValue){
                        totalSum += parseInt(itemValue);
                    }
                });
                if(totalSum > maxMarks){
                    $.fn.General_ShowErrorMessage({
                        title: 'Alert',
                        message: "Total Marks cannot be greater than Max Marks"
                    });
                    currentInput.val('');
                    $(".js-calc").trigger('keyup');
                    return;
                }
                var subMaxMarks = $('.js-weightageMarks').data('sub-max-marks');
                var weightageMarks = $('.js-weightageMarks').data('weightage-marks');
                var yourWeightageMarks = (totalSum/subMaxMarks)*weightageMarks;
                
                $('.js-totalTmaMarks').val(totalSum);
                $('.js-weightageMarks').val(yourWeightageMarks.toFixed(1));
                
            });
        },
        tmaChecked: function () {
            $('.checkTma').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }

                var guid = elem.data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                var subjectCode = (elem.data('subject-code')).toString();
                if (typeof subjectCode === 'undefined' || subjectCode === '') {
                    return;
                }
                var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                var encryptedsubjectCode = CryptoJS.AES.encrypt(subjectCode, encriptionKey).toString();

                var postData = {
                    guid: encryptedguid,
                    subjectCode: encryptedsubjectCode,
                    _csrf: yii.getCsrfToken()
                };

                $.ajax({
                    type: 'POST',
                    url: url,
                    dataType: 'json',
                    data: postData,
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            if (data.status == "1") {
                                elem.attr('title', 'Verified');
                                elem.removeClass('checkTma');
                                elem.html("<span class='badge badge-success'><span class='title'>TMA Checked</span> <i class='fa fa-spin fa-spinner spinner'></i></span>");
                                $.fn.ShowFlashMessages({
                                    type: 'success',
                                    message: 'Tma checked successfully'
                                })
                            } else {
                                elem.attr('title', 'Pending');
                                elem.html("<span class='badge badge-danger'><span class='title'>Tma Not Checked</span> <i class='fa fa-spin fa-spinner spinner'></i></span>");
                            }
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        elem.find('.badge').removeClass('badge--spins');
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        elem.find('.badge').addClass('badge--spins');
                    },
                    complete: function (jqXHR, textStatus) {
                        elem.find('.badge').removeClass('badge--spins');
                    }
                });
            });
        },
        tmaCommentRequired: function () {
            $('#tmaMarksForm').on('beforeSubmit', function () {
                //alert('asdf');die;
                // Tma Comments is required
                var tmaComment = $('.js-tmaComments');
                if(tmaComment.val().trim() == '' ){
                    var tmaError = 'Tma Comments is required';
                    
                        // Tma Comments is required
                        bootbox.alert(tmaError);
                        return false;
                    
                }    
            });
        },
        confirmSubmitMarks: function () {
            $('.js-confirmSubmitMarks').off().on('click', function (event) {
                event.preventDefault();
                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to submit tma marks? <br>Note: Once submitted can not be edited again',
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'button blue small'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button grey small'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            $( "#tmaMarksForm" ).submit();
                        }
                    }
                });
            });
           
        },
        changeStudyCenter: function () {
            $('.regionalCenter').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCenterCode = (elem.val()).toString();
                
                var encryptedregionalCenterCode = CryptoJS.AES.encrypt(regionalCenterCode, encriptionKey).toString();
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/get-study-center',
                    dataType: 'json',
                    data: {regionalCenterCode: encryptedregionalCenterCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.dropdownStudyCenter').html(data.template);
                            $('.chzn-select').trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    }
                });
            });
        },
         bulkFreeze : function (students, isMakerRole, existing) {
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to freeze TMA Marks of selected students?',
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function (result) {
                    if (result == true) {
                        var freezUrl = existing ? '/existing-student/bulk-freeze-tma' : '/student/bulk-freeze-tma';
                        var url = baseHttpPath + freezUrl;
                        if(isMakerRole) {
                            url = baseHttpPath + '/ondemand/maker/bulk-confirm-admission'
                        }
                        
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {students: students, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    if (data.failedMessages.length <= 0) {
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Message',
                                            message: 'Student(s) TMA Marks freezed successfully.',
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    } else {
                                        var messages = 'Some Student(s) TMA Marks freezed successfully.</br> TMA Marks freeze raise error below. </br>';
                                        for (var i in data.failedMessages) {
                                            messages += data.failedMessages[i] + '</br>';
                                        }
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Alert',
                                            message: messages,
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    }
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
                    }
                }
            });

        },
        
         bulkReceived : function (students, isMakerRole, existing) {
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to mark TMA received of selected students?',
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function (result) {
                    if (result == true) {
                        var receiveUrl = existing ? '/existing-student/bulk-receive-tma' : '/student/bulk-receive-tma';
                        var url = baseHttpPath + receiveUrl;
                                               
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {students: students, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    if (data.failedMessages.length <= 0) {
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Message',
                                            message: 'Student(s) TMA Received entered successfully.',
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    } else {
                                        var messages = 'Some Student(s) TMA received entered successfully.</br> TMA received marks raise error below. </br>';
                                        for (var i in data.failedMessages) {
                                            messages += data.failedMessages[i] + '</br>';
                                        }
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Alert',
                                            message: messages,
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    }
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
                    }
                }
            });

        },
        changeSubject: function () {
            $('.course-code').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var courseCode = (elem.val()).toString();
                var encryptedcourseCode = CryptoJS.AES.encrypt(courseCode, encriptionKey).toString();
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/get-subject',
                    dataType: 'json',
                    data: {courseCode: encryptedcourseCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.dropdownSubject').html(data.template);
                            $('.chzn-select').trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    }
                });
            });
        },
        
        checkNumber: function(){
             $('.tmaMarks').on('keypress', function(e){
                  var keycode = e.which;
                if (!(keycode >= 48 && keycode <= 57)) {
                    e.preventDefault();
                }
             });
        },
        
        exportReport: function(){
            $('.tma_export').click(function (e) {
               e.preventDefault();
               var querystring = window.location.search;
               window.location =  'export-tma' + querystring;
            });
            $('.tma_previous_export').click(function (e) {
               e.preventDefault();
               var querystring = window.location.search;
               window.location =  'export-previous-tma' + querystring;
            });
            $('.tma_late_export').click(function (e) {
               e.preventDefault();
               var querystring = window.location.search;
               window.location =  'export-late-tma' + querystring;
            });
        },
        
         printReport: function(){
            $('.tma_report').click(function (e) {
               e.preventDefault();
               var querystring = window.location.search;
               var url = 'tma-report' + querystring;
               window.open(url,'_blank');
               //window.location =  baseHttpPath + '/student/tma-report' + querystring;
            });
            $('.tma_previous_report').click(function (e) {
               e.preventDefault();
               var querystring = window.location.search;
               var url = 'tma-previous-report' + querystring;
               window.open(url,'_blank');
               //window.location =  baseHttpPath + '/student/tma-report' + querystring;
            });
            $('.tma_late_report').click(function (e) {
               e.preventDefault();
               var querystring = window.location.search;
               var url = 'tma-late-report' + querystring;
               window.open(url,'_blank');
               //window.location =  baseHttpPath + '/student/tma-report' + querystring;
            });
        },
        
        updateTmaMarks: function() {
          $('.tmaMarks').on('change', function(e) {
              e.preventDefault();
              var elem = $(this);
              var isExisting = elem.attr('isexisting');
              var subjectCode = (elem.data('subject-code')).toString();
              var studentId = (elem.data('student-id')).toString();
              var maxMarks = elem.data('max-marks');
              var tmaMarks = (elem.val()).toString();

              var encryptedsubjectCode = CryptoJS.AES.encrypt(subjectCode, encriptionKey).toString();
              var encryptedstudentId = CryptoJS.AES.encrypt(studentId, encriptionKey).toString();
              var encryptedtmaMarks = CryptoJS.AES.encrypt(tmaMarks, encriptionKey).toString();
              if(tmaMarks < 0){
                  $().General_ShowErrorMessage({message: "Marks cannot be negative"}); 
                  $(this).focus();
                  return;
              }
              
              if(maxMarks > 0 && tmaMarks > maxMarks){
                  $().General_ShowErrorMessage({message: "Marks cannot be greater than maximum marks"}); 
                  $(this).focus();
                  return;
              }
              if(typeof subjectCode === "undefined" || subjectCode === "") {
                  return;
              }
              var updateUrl = isExisting ? '/existing-student/update-tma-marks' : '/student/update-tma-marks';
              var url = baseHttpPath + updateUrl;
              $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json',
                data: {
                    subjectCode: encryptedsubjectCode, 
                    studentId: encryptedstudentId, 
                    tmaMarks: encryptedtmaMarks,
                    _csrf: yii.getCsrfToken()
                },
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        window.location.reload();
                       /* $.fn.ShowFlashMessages({
                            type: 'success',
                            message: 'Marks updated successfully'
                        })*/;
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
    };
}(jQuery));
TmaController.Listing = (function ($) {
    var attachEvents = function () {
        
        $('.triggerAction').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            var students = [];
            $('.checkboxMessages:checked').each(function () {
                students.push(this.value);
            });
            
//            var oldStudyCenter = $("#studycentershiftsearch-study_center_id").val();
//            if (oldStudyCenter === "undefined" || oldStudyCenter === "") {
//                $().General_ShowErrorMessage({message: "Oops! No study Center selected"});
//                return;
//            }
            if (students.length <= 0) {
                $().General_ShowErrorMessage({message: "Oops! no students selected for perform this action."});
                return;
            }
            
            var role = $('.selectAction').data('role');
            var existing = $('.selectAction').data('existing');
            var isMaker = (role === 'maker') ? 1 : 0;
            
            var selected = $('.selectAction :selected').val();
            if (selected === 'freeze') {
                TmaController.bulkFreeze(students,  isMaker, existing);
                return;
            }
            if (selected === 'received_entry') {
                TmaController.bulkReceived(students,  isMaker, existing);
                return;
            }
            
        });
        
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));
TmaController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        TmaController.updateTmaMarks();
        TmaController.changeStudyCenter();
        TmaController.changeSubject();
        TmaController.checkNumber();
        TmaController.exportReport();
        TmaController.printReport();
        TmaController.updateStatus();
        TmaController.tmaChecked();
        TmaController.tmaCheckBox();
        TmaController.tmaMarksTotal();
        TmaController.confirmSubmitMarks();
        TmaController.mappedButton();
        TmaController.tmaCommentRequired();
        TmaController.unallocateStudent();
        TmaController.bulkunallocateStudent();
        TmaController.tmaAddQusetions();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

