$('body').on('click', '#rzp-centre-member', function(e) {
    e.preventDefault();
    $('.text-danger').html('');
    $('.form-control').removeClass('is-invalid');
    let isValid = true;
    const requiredFields = [
        'package',
        'phone',
        'fname',
        'gender',
        'password',
        'agree',
        'address',
        'city',
        'state',
        'pincode',
        'terms',
        'confirm_password'
    ];
    $.each(requiredFields, function(index, field) {

        let input = $('[name="' + field + '"]');
        let value = $.trim(input.val());

        if (value === '') {
            input.addClass('is-invalid');
            $('.error-' + field).html('This field is required.');
            isValid = false;
        }
    });
    if (!$('#terms-mb').is(':checked')) {
        $('.error-terms').html('This field is required.');
        isValid = false;
    }
    if (!$('#privacy-mb').is(':checked')) {
        $('.error-agree').html('This field is required.');
        isValid = false;
    }
    let mobile = $.trim($('[name="phone"]').val());
    if (mobile !== '' && !/^[0-9]{10}$/.test(mobile)) {
        $('[name="phone"]').addClass('is-invalid');
        $('.error-phone').html('Please enter a valid 10-digit mobile number.');
        isValid = false;
    }
    let amount = parseFloat($('#package option:selected').data('price'));
    if (isNaN(amount) || amount <= 0) {
        $('#package').addClass('is-invalid');
        $('.error-amount').html('Amount must be greater than 0.');
        isValid = false;
    }
    if (!isValid) {

        setTimeout(function() {
            $('.text-danger').html('');
            $('.form-control').removeClass('is-invalid');
        }, 5000);

        return false;
    }
    let formData = new FormData($('#registerForm')[0]);
    let btn = $(this);
    btn.prop('disabled', true);
    $('#paymentLoader').css('display', 'flex');
    $.ajax({
        type: 'POST',
        url: 'centre-member-store',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },

        success: function(resp) {
            $('#paymentLoader').hide();
            // Assuming controller returns JSON
            var res = JSON.parse(resp);

            if (res.status !== true) {

                btn.prop('disabled', false);

                Swal.fire('Error!', res.msg, 'error');
                return;
            }
            // Saved member/user ID returned from controller
            let userId = res.user_id;
            let razorpay_amount = res.razorpay_amount;
            // SECOND STEP: Open Razorpay
            let options = {
                key: window.razorpayKey,
                amount: razorpay_amount,
                currency: 'INR',
                name: 'YES CARE FOUNDATION',
                description: 'YES CARE FOUNDATION',
                image: window.donationLogo,
                // Razorpay success callback
                handler: function(response) {
                    $('#paymentLoader').css('display', 'flex');
                    // SECOND AJAX: Update payment status
                    $.ajax({
                        type: 'POST',
                        url: 'centre-member-payment-success',
                        data: {
                            user_id: userId,
                            razorpay_payment_id: response.razorpay_payment_id,
                            payment_method: response.payment_method,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(res) {
                            $('#paymentLoader').hide();
                            var paymentRes = JSON.parse(res);
                            if (paymentRes.status === true) {

                                Swal.fire({
                                    title: 'Success!',
                                    text: paymentRes.msg,
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then(function() {
                                    location.reload();
                                });

                            } else {

                                Swal.fire(
                                    'Error!',
                                    paymentRes.msg,
                                    'error'
                                );

                                btn.prop('disabled', false);
                            }
                        },

                        error: function(xhr) {
                        $('#paymentLoader').hide();
                            Swal.fire(
                                'Error!',
                                'Payment received but status update failed. Please contact support.',
                                'error'
                            );

                            btn.prop('disabled', false);
                        }

                    });

                },

                modal: {
                    ondismiss: function() {
                        btn.prop('disabled', false);
                    }
                }

            };

            let rzp1 = new Razorpay(options);

            // Payment failure callback
            rzp1.on('payment.failed', function(response) {

                btn.prop('disabled', false);

                Swal.fire(
                    'Payment Failed!',
                    response.error.description,
                    'error'
                );

            });

            rzp1.open();

        },

        error: function(xhr) {
            $('#paymentLoader').hide();
            btn.prop('disabled', false);
            btn.prop('disabled', false);

            if (xhr.status == 422) {

                $.each(xhr.responseJSON.errors, function(field, messages) {

                    $('.error-' + field).html(messages[0]);

                    $('[name="' + field + '"]').addClass('is-invalid');

                });

            } else {

                Swal.fire(
                    'Error!',
                    'Something went wrong while saving member details.',
                    'error'
                );
            }
        }

    });

});

function validateMobile(input){

    input.value = input.value.replace(/\D/g,'');

    if(input.value.length > 10){

        input.value = input.value.slice(0,10);

    }
}


// save bank details
$('body').on('click', '#save-account-details', function(e) {
    e.preventDefault();
    $('.text-danger').html('');
    let isValid = true;
    const requiredFields = [
        'account_holder_name',
        'account_number',
        'account_number_confirmation',
        'ifsc_code',
        'bank_name'
    ];
    $.each(requiredFields, function(index, field) {
        let input = $('[name="' + field + '"]');
        let value = $.trim(input.val());
        if (value === '') {
            input.addClass('is-invalid');
            $('.error-' + field).html('This field is required.');
            isValid = false;
        }
    });
    if (!isValid) {
        setTimeout(function() {
            $('.text-danger').html('');
            $('.form-control').removeClass('is-invalid');
        }, 5000);
        return false;
    }

    let formData = new FormData($('#accountDetailsForm')[0]);
    let btn = $(this);
    btn.prop('disabled', true);
    $('#paymentLoader').css('display', 'flex');

    $.ajax({
        type:'POST',
        url:"save-account-detail",
        data: formData,
        processData:false,
        contentType:false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success:function(res){
            $('#paymentLoader').hide();
            btn.prop('disabled', false);
            btn.prop('disabled', false);
            var resp = JSON.parse(res);
            if(resp.status == true)
            {
                Swal.fire({
                    title: 'Success!',
                    text: resp.msg,
                    icon: 'success',
                    confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload();
                        }
                });

            }
            else
            {
                Swal.fire({
                    title: 'Error!',
                    text: resp.msg,
                    icon: 'danger',
                    confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // location.reload();
                        }
                });
            }
        },
        error:function(xhr){
            $('#paymentLoader').hide();
            btn.prop('disabled', false);
            btn.prop('disabled', false);
            console.log("xhr.responseText");
            console.log(xhr.responseText);
        }
    });
});

// upload report
$('body').on('click', '#assign_staff', function(e) {
    e.preventDefault();
    $('.text-danger').html('');
    let isValid = true;
    const requiredFields = [
        'booking_id'
    ];
    $.each(requiredFields, function(index, field) {
        let input = $('[name="' + field + '"]');
        let value = $.trim(input.val());
        if (value === '') {
            input.addClass('is-invalid');
            $('.error-' + field).html('This field is required.');
            isValid = false;
        }
    });
    if (!isValid) {
        setTimeout(function() {
            $('.text-danger').html('');
            $('.form-control').removeClass('is-invalid');
        }, 5000);
        return false;
    }

    let formData = new FormData($('#upload_report_form')[0]);
    let btn = $(this);
    btn.prop('disabled', true);
    $('#paymentLoader').css('display', 'flex');

    $.ajax({
        type:'POST',
        url:"centre-upload-report",
        data: formData,
        processData:false,
        contentType:false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success:function(res){
            $('#paymentLoader').hide();
            btn.prop('disabled', false);
            btn.prop('disabled', false);
            var resp = JSON.parse(res);
            if(resp.status == true)
            {
                Swal.fire({
                    title: 'Success!',
                    text: resp.msg,
                    icon: 'success',
                    confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload();
                        }
                });

            }
            else
            {
                Swal.fire({
                    title: 'Error!',
                    text: resp.msg,
                    icon: 'danger',
                    confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // location.reload();
                        }
                });
            }
        },
        error:function(xhr){
            $('#paymentLoader').hide();
            btn.prop('disabled', false);
            btn.prop('disabled', false);
            console.log("xhr.responseText");
            console.log(xhr.responseText);
        }
    });
});