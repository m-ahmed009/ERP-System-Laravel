

function submitFormAjax(formId, submitBtn, btnText = 'Submit') {
    $.ajax({
        url: formId.attr("action"),
        type: formId.attr("method"),
        dataType: "JSON",
        data: new FormData(formId[0]),
        processData: false,
        contentType: false,
        beforeSend: function() {
            submitBtn.prop('disabled', true);
            submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Process');
        },
        success: function(data) {
            successFunction(data);
        },
        complete: function() {
            submitBtn.prop('disabled', false);
            submitBtn.html(btnText);
        },
        error: function(reject) {
            submitBtn.prop('disabled', false);
            submitBtn.html(btnText);
            let errors = $.parseJSON(reject.responseText);
            errorFunction(errors, reject);
        }
    });
}


function successFunction(data, reload) {
    if (data.errors) {
        for (var i = 0; i < data.errors.length; i++) {
            toastr.error(data.errors[i].message, {
                CloseButton: true,
                ProgressBar: true,
            });
        }
    }
    if (data.status == false) {
        toastr.error(data.message, {
            CloseButton: true,
            ProgressBar: true,
        });
    }
    if (data.status == true) {
        toastr.success(data.message, {
            CloseButton: true,
            ProgressBar: true,
        });

        setInterval(function () {
            if(typeof(data.redirect) != "undefined" && data.redirect !== null) {
                window.location.href = data.redirect;
            } else {
                window.location.reload()
            }
        }, 2000);
    }
}

function errorFunction(errors, reject) {
    if (reject.status == 422) {
        $.each(errors.errors, function(key, val) {
            toastr.error(val, {
                CloseButton: true,
                ProgressBar: true
            });
        });
    } else {
        toastr.error(errors.message, {
            CloseButton: true,
            ProgressBar: true
        });
    }
}
