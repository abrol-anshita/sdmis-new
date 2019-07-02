var ResultController = (function ($) {
    return {
        createUpdate: function () {
            ResultController.CreateUpdate.init();
        },
        getResult: function () {
			
            $('body').on("beforeSubmit", "form#resultSearchForm", function (e) {
                
                var elem = $(this);
                var form = $('#resultSearchForm');
                if ($('#searchmodel-roll_number').val() === "") {
                    $('#searchmodel-roll_number').closest('.form-group').addClass('has-error');
                    $('.help-block').html('Roll Number cannot be blank.');
                }
				

                if (form.find('.has-error').length >= 1) {
                    return;
                }

                $.ajax({
                    url: baseHttpPath + '/home/search',
                    type: 'post',
                    data: form.serialize(),
                    success: function (response) {
                        if (response.status == "1") {
                            $('.result__form').addClass('hide');
                            $('.result__view').removeClass('hide');
                            $('.result__view').html(response.data);
                        }
                        if (response.status == "0") {
                            var message =
                                    '<div class="alert alert-danger alert-dismissible">' +
                                    '<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>' +
                                    response.data +
                                    '</div>';
                            $('.messages').html(message);
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        var message =
                                '<div class="alert alert-danger alert-dismissible">' +
                                '<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>' +
                                jqXHR.responseText +
                                '</div>';
                        $('.messages').append(message);
                    },
                    beforeSend: function (jqXHR, settings) {
                        $('#submitButton').prop('disabled', true).html('Please Wait...')
                    },
                    complete: function (jqXHR, textStatus) {
                       $('#submitButton').prop('disabled', false).html('Submit')
                    }
                });
				
				return false;
            }).on('submit', function(e){
				e.preventDefault();
			});

        }
    };
}(jQuery));
ResultController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        ResultController.getResult();
        $(".birth__date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true
        });
    };

    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


