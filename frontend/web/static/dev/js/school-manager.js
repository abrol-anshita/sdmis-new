
var SchoolManagerController = (function ($) {
    return {
        createUpdate: function () {
            SchoolManagerController.CreateUpdate.init();
        }
    };
}(jQuery));

SchoolManagerController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        subdomainCreateUpdate();
        AddDomains();
        deleteDomain();
        updateDomain();
        viewLogs();
    };
    
    var subdomainCreateUpdate = function () {
        $('.updateDoamin').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            var subdomain = $("input[name='subdomain']").val();
            var unqid = elem.data('unqid');
            if (typeof subdomain === 'undefined' || subdomain === '') {
                toastr.error("Subdomain can not be empty.");
                return;
            }
            if (typeof unqid === 'undefined' || unqid === '') {
                return;
            }

            $.ajax({
                type: 'post',
                url: baseHttpPath + '/school/update-subdomain?unqid=' + unqid,
                dataType: 'json',
                data: {subdomain: subdomain},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        toastr.success("Subdomain(s) updated successfully.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-floppy-o');
                    toastr.error(jqXHR.responseText);
                    //$().General_ShowErrorMessage({message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                    elem.prop('disabled', true);
                    elem.find('.fa').removeClass('fa-floppy-o').addClass('fa-spin fa-spinner');
                },
                complete: function (jqXHR, textStatus) {
                    elem.prop('disabled', false);
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-floppy-o');
                }
            });

        });
    };
    var AddDomains = function () {
        $('.adddomain').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            var domain = $("input[name='domain']").val();

            var unqid = elem.data('unqid');
            if (typeof domain === 'undefined' || domain === '') {
                toastr.error("Domain can not be empty.");
                return;
            }

            if (InvalidateURL(domain) == true) {
                toastr.error("Invalid domain.");
                return;
            }

            $.ajax({
                type: 'post',
                url: baseHttpPath + '/school/add-doamin?unqid=' + unqid,
                dataType: 'json',
                data: {domain: domain},
                success: function (data, textStatus, jqXHR) {

                    if (data.success == "1") {
                        var html = '<tr>' +
                                '<td>' + domain + '</td>' +
                                '<td></td>' +
                                '<td><input type="radio"  name="is_default[]" value="' + data.unqid + '"/></td>' +
                                '<td><a href="javascript:void(0)" class="deleteDomain icons icons__delete" data-unqid=' + data.unqid + '><i class="fa fa-trash"></i></a></td>' +
                                '</tr>';

                        $('.domainList').append(html);
                        deleteDomain();
                        updateDomain();
                        toastr.success("Domain added successfully.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-floppy-o');
                    toastr.error(jqXHR.responseText);
                    //$().General_ShowErrorMessage({message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                    elem.prop('disabled', true);
                    elem.find('.fa').removeClass('fa-floppy-o').addClass('fa-spin fa-spinner');
                },
                complete: function (jqXHR, textStatus) {
                    elem.prop('disabled', false);
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-floppy-o');
                }
            });
        });
    };
    var deleteDomain = function () {
        $('.deleteDomain').on('click', function () {
            var elem = $(this);
            var unqid = elem.data('unqid');
            if (typeof unqid === 'undefined' || unqid === '') {
                return;
            }

            $.ajax({
                type: 'post',
                url: baseHttpPath + '/school/delete-domain?unqid=' + unqid,
                dataType: 'json',
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        $(elem).closest('tr').remove();
                        toastr.success("Domain removed successfully.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-trash');
                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                    elem.prop('disabled', true);
                    elem.find('.fa').removeClass('fa-trash').addClass('fa-spin fa-spinner');
                },
                complete: function (jqXHR, textStatus) {
                    elem.prop('disabled', false);
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-trash');
                }
            });
        });
    };
    var updateDomain = function () {
        $("input[type='radio']").unbind().change(function () {

            $('table td a').each(function () {
                if ($(this).hasClass('hide')) {
                    $(this).removeClass('hide');
                }
            });

            var elem = $(this);
            var $row = $(this).closest("tr");        // Finds the closest row <tr> 
            $row.find("td:nth-child(4) a").addClass('hide'); // Finds the 4nd <td> element

            var unqid = $("input[name='is_default[]']:checked", '#schoolDomainForm').val();


            $.ajax({type: 'post',
                url: baseHttpPath + '/school/update-domain?unqid=' + unqid,
                dataType: 'json',
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        toastr.success("Domain selected as default successfully.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-trash');
                    //$().General_ShowErrorMessage({message: jqXHR.responseText});
                    console.log(jqXHR.responseText);
                },
                beforeSend: function (jqXHR, settings) {
                    elem.prop('disabled', true);
                    elem.find('.fa').removeClass('fa-trash').addClass('fa-spin fa-spinner');
                },
                complete: function (jqXHR, textStatus) {
                    elem.prop('disabled', false);
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-trash');
                }
            });
        });
    };
    function InvalidateURL(textval) {
        var urlregex = new RegExp(
                "^(http:\/\/www.|https:\/\/www.|ftp:\/\/www.|www.){1}([0-9A-Za-z]+\.)");
        return urlregex.test(textval);
    }

    var viewLogs = function () {
        $('a.viewMore').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            var url = elem.data('url');

            if (typeof url === 'undefined' || url === '') {
                return;
            }

            $.ajax({
                type: 'post',
                url: url,
                dataType: 'json',
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        $('#viewLogModal').html(data.template);
                        $('#viewLogModal').modal('show');
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-eye');
                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                    elem.find('.fa').addClass('fa-spin fa-spinner').removeClass('fa-eye');
                },
                complete: function (jqXHR, textStatus) {
                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-eye');
                }
            });
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));