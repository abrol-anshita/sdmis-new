var PcpController = (function ($) {
    return {
        createUpdate: function () {
            PcpController.CreateUpdate.init();
        },
        batchScreen: function () {
            PcpController.BatchScreen.init();
        },
        calendarScreen: function () {
            PcpController.CalendarScreen.init();
        },
        createBatch: function () {
            
            $('.createBatchClass').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === "") {
                    return;
                }

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: 'json',
                    success: function (data) {
                        if (data.success == '1') {
                            var $modal = $('#ShowModal');
                            $modal.html(data.template);
                            $modal.modal('show');
                            $(".chzn-select").chosen({width: '100%', disable_search: true});

                            $('#createBatchForm').unbind().on('submit', function(e){
                                e.preventDefault();
                                var message = 'Batch Save Successfully!';
                                sectionAjaxForm($(this), $modal, message);
                                return false;
                            });
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-book');
                    },
                    beforeSend: function (jqXHR, settings) {
                        elem.find('.fa').addClass('fa-spin fa-spinner').removeClass('fa-book');
                    },
                    complete: function (jqXHR, textStatus) {
                        elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-book');
                    }
                });
            });
        },
        batch: function () {
            
            $('.createCalendarClass').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === "") {
                    return;
                }

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: 'json',
                    success: function (data) {
                        if (data.success == '1') {
                            var $modal = $('#ShowModal');
                            $modal.html(data.template);
                            $modal.modal('show');
                            $(".chzn-select").chosen({width: '100%', disable_search: true});

                            $('#createCalendarForm').unbind().on('submit', function(e){
                                e.preventDefault();
                                var message = 'Batch Save Successfully!';
                                sectionAjaxForm($(this), $modal, message);
                                return false;
                            });
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-book');
                    },
                    beforeSend: function (jqXHR, settings) {
                        elem.find('.fa').addClass('fa-spin fa-spinner').removeClass('fa-book');
                    },
                    complete: function (jqXHR, textStatus) {
                        elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-book');
                    }
                });
            });
        },
        calendar: function () {
            
            $('.addStudentClass').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === "") {
                    return;
                }

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: 'json',
                    success: function (data) {
                        if (data.success == '1') {
                            var $modal = $('#ShowModal');
                            $modal.html(data.template);
                            $modal.modal('show');
                            $(".chzn-select").chosen({width: '100%', disable_search: true});

                            $('#createPcpBatchStudentForm').unbind().on('submit', function(e){
                                $('#lstBox2 option').prop('selected', true);
                                e.preventDefault();
                                var message = 'Batch Save Successfully!';
                                sectionAjaxForm($(this), $modal, message);
                                return false;
                            });
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-book');
                    },
                    beforeSend: function (jqXHR, settings) {
                        elem.find('.fa').addClass('fa-spin fa-spinner').removeClass('fa-book');
                    },
                    complete: function (jqXHR, textStatus) {
                        elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-book');
                    }
                });
            });
        },
        updateCalendarClassModal: function () {
            $('.updateClass').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === "") {
                    return;
                }

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: 'json',
                    success: function (data) {
                        if (data.success == '1') {
                            var $modal = $('#ShowModal');
                            $modal.html(data.template);
                            $modal.modal('show');
                            $(".chzn-select").chosen({width: '100%', disable_search: true});
                            $('#createCalendarForm').unbind().on('submit', function(e){
                                e.preventDefault();
                                var message = 'Calendar Updated Successfully!';
                                sectionAjaxForm($(this), $modal, message);
                                return false;
                            });
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-pencil');
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        elem.find('.fa').addClass('fa-spin fa-spinner').removeClass('fa-pencil');
                    },
                    complete: function (jqXHR, textStatus) {
                        elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-pencil');
                    }
                });
            });
        },
        manageStudent: function () {
            
            $('#btnRight').on('click', function (e) {
                $('select').moveToListAndDelete('#lstBox1', '#lstBox2');
                e.preventDefault();
            });

            $('#btnAllRight').on('click', function (e) {
                $('select').moveAllToListAndDelete('#lstBox1', '#lstBox2');
                e.preventDefault();
            });

            $('#btnLeft').on('click', function (e) {
                $('select').moveToListAndDelete('#lstBox2', '#lstBox1');
                e.preventDefault();
            });

            $('#btnAllLeft').on('click', function (e) {
                $('select').moveAllToListAndDelete('#lstBox2', '#lstBox1');
                e.preventDefault();
            });
        },
        printCalendarDetail: function(){
            $('.printCalendarDetail').click(function(){
                var querystring = window.location.search;
                window.location = $(this).attr('formaction')+querystring;
            });
        }
    };
}(jQuery));

var sectionAjaxForm = function (elem, $modal, message) {
    var url = elem.attr("action");
    var formId = elem.attr("id");
    var postData = elem.serialize();

    if (elem.find('.has-error').length) {
        return false;
    }

    $.ajax({
        url: url,
        type: "POST",
        data: postData,
        dataType: 'json',
        success: function (data) {
            if (data.success == '1') { 
                $(elem).trigger('reset');
                $modal.modal('hide');
                bootbox.alert({
                    title: "Alert",
                    className: "modal__wrapper",
                    message: message
                });
                $.pjax.reload({container: '#pcpBatchList', async: false});
            }
            else {
                $.each(data.errors, function(key, val) {
                    $( "#"+formId+" .field-state-"+key ).addClass('has-error').find('p').text(val);
                });
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            $('.classSubmitBtn').prop('disabled', false).html('Update');
            $().General_ShowErrorMessage({message: jqXHR.responseText});
        },
        beforeSend: function (jqXHR, settings) {
            $('.classSubmitBtn').prop('disabled', true).html('Please Wait...');
        },
        complete: function (jqXHR, textStatus) {
            $('.classSubmitBtn').prop('disabled', false).html('Save');
        }
    });
};

PcpController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        AcademicYearController.fromDatePicker();
        AcademicYearController.toDatePicker();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

PcpController.BatchScreen = (function ($) {
    var attachEvents = function () {
        PcpController.batch();
        PcpController.calendar();
        
        $(document).on('pjax:complete', function (event, xhr, textStatus, options) {
            PcpController.batch();
            PcpController.calendar();
        });

        $(document).on('pjax:beforeSend', function (event, xhr, textStatus, options) {
            //@todo
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

PcpController.CalendarScreen = (function ($) {
    var attachEvents = function () {
        PcpController.updateCalendarClassModal();
        PcpController.printCalendarDetail();
        
        $(document).on('pjax:complete', function (event, xhr, textStatus, options) {
            PcpController.updateCalendarClassModal();
            PcpController.printCalendarDetail();
        });

        $(document).on('pjax:beforeSend', function (event, xhr, textStatus, options) {
            //@todo
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));
