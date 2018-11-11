var MpddController = (function ($) {
    return {
        summary: function () {
            MpddController.Summary.init();
        },
        sendBooks: function () {
            
            $('.bookStatusClass').on('click', function (e) {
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

                            $(".datepicker").datepicker({
                                format: 'dd-mm-yyyy',
                                autoclose: true
                            });

                            $('#editStudentForm').unbind().on('submit', function(e){
                                e.preventDefault();
                                var message = 'State Updated Successfully!';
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
        exportStudents: function(){
            $('.exportStudent').click(function(){
                var querystring = window.location.search;
                window.location = '/admin/modules/mpdd/export'+querystring;
            });
        }
    };
}(jQuery));

MpddController.Summary = (function ($) {
    var attachEvents = function () {
        MpddController.sendBooks();
        MpddController.exportStudents();
    };
    return {
        init: function () {
            attachEvents();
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
                location.reload();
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
            $('.classSubmitBtn').prop('disabled', false).html('Update');
        }
    });
};