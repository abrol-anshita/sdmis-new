
var StudentApiData = (function ($) {
    return {
        syncData:function () {
            $('.js-startDataApiProcess').on('click',function(){
                var  message = '<div class="form-group has-margin-top-20">'+
                    '<p class="form-conrol message"> Are you sure you want to process the pending data ?</p>'+
                '</div>';

                var sourceId = $(this).data('source-id');
                if(typeof sourceId =='undefined' || sourceId == '' ){
                    return;
                }
                
                bootbox.confirm({
                    title: "Process Pending Data",
                    message: message,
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
        
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/student-api-data/sync-data',
                                data: {sourceId: sourceId,  _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "2") {
                                        var errors = "";
                                        $.each(data.errors, function(key, val) {
                                            errors = (errors + key +' : '+ val + '<br>');
                                        });
                                        $().General_ShowErrorMessage({
                                            title: data.message,
                                            message: errors,
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    } else if (data.success == "1") {
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Process Completed',
                                            message: data.message,
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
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
                        }else{
                            window.location = window.location;
                        }
                    }
                });
            });
        }
    };
}(jQuery));
StudentApiData.SyncData = (function ($) {
    var attachEvents = function () {
        StudentApiData.syncData();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));