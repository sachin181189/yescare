// Donaion save
$('body').on('click', '#rzp-buttonnew', function(e) {
    e.preventDefault();
    $('.text-danger').html('');
    let isValid = true;
    const requiredFields = [
        'donor_name',
        'donor_email',
        'donor_mobile',
        'donor_address',
        'amount'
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
    let mobile = $.trim($('[name="donor_mobile"]').val());
    if (mobile !== '' && !/^[0-9]{10}$/.test(mobile)) {
        $('[name="donor_mobile"]').addClass('is-invalid');
        $('.error-donor_mobile').html('Please enter a valid 10-digit mobile number.');
        isValid = false;
    }
    let amount = $.trim($('#amount').val());
    if (amount !== '' && parseFloat(amount) <= 0) {
        $('#amount').addClass('is-invalid');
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

    let formData = new FormData($('#donationFormnew')[0]);
    let btn = $(this);
    btn.prop('disabled', true);
    $('#paymentLoader').css('display', 'flex');
    $.ajax({
        type: 'POST',
        url: 'donation-store',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(resp) {
            $('#paymentLoader').hide();
            var res = JSON.parse(resp);
            if (res.status !== true) {
                btn.prop('disabled', false);
                Swal.fire('Error!', res.msg, 'error');
                return;
            }
            let id = res.id;
            let razorpay_amount = res.razorpay_amount;
            let options = {
                key: window.razorpayKey,
                amount: razorpay_amount,
                currency: 'INR',
                name: 'YES CARE FOUNDATION',
                description: 'YES CARE FOUNDATION',
                image: window.donationLogo,
                handler: function(response) {
                    $('#paymentLoader').css('display', 'flex');
                    $.ajax({
                        type: 'POST',
                        url: 'donation-store-success',
                        data: {
                            id: id,
                            razorpay_payment_id: response.razorpay_payment_id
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
                    'Something went wrong while saving donation details.',
                    'error'
                );
            }
        }
    });
});

// member register

$('body').on('click', '#rzp-button1', function(e) {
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
        'address',
        'city',
        'state',
        'pincode',
        'agree',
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
    // Calculate total family members
    // let totalFamilyCount = 1 + $('div.family_member_div').length;
    // let totalAmount = amount * totalFamilyCount;
    // let amountInPaise = Math.round(totalAmount * 100);
    let formData = new FormData($('#registerForm')[0]);
    // Disable button to prevent duplicate submissions
    let btn = $(this);
    btn.prop('disabled', true);
    // FIRST AJAX: Save member data
    // formData.append('total_family_count', totalFamilyCount);
    $('#paymentLoader').css('display', 'flex');
    $.ajax({
        type: 'POST',
        url: 'yes-member-store',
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

                        url: 'yes-member-payment-success',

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
                                    window.location.href = '/login';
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


// Health worker registration
$('body').on('click','#rzp-button_health',function(e){

    e.preventDefault();

    $('.text-danger').html('');

    $('.form-control').removeClass('is-invalid');

    let isValid = true;

    const requiredFields = [

        'phone',

        'fname',

        'email',

        'gender',

        'password',

        'confirm_password',

        'address',

        'city',

        'state',

        'pincode',

        'address_proof',
        
        'agree'

    ];

    $.each(requiredFields, function (index, field) {

        let input = $('[name="' + field + '"]');

        let value = $.trim(input.val());

        if (value === '') {

            input.addClass('is-invalid');

            $('.error-' + field).html('This field is required.');

            isValid = false;

        }

    });
    if (!$('#terms-hw').is(':checked')) {
        $('.error-agree').html('This field is required.');

        isValid = false;
    }

    let mobile = $.trim($('[name="phone"]').val());

    if (mobile !== '' && !/^[0-9]{10}$/.test(mobile)) {

        $('[name="phone"]').addClass('is-invalid');

        $('.error-phone').html('Please enter a valid 10-digit mobile number.');

        isValid = false;

    }

    if (!isValid) {

        // Remove errors after 5 seconds

        setTimeout(function () {

            $('.text-danger').html('');

            $('.form-control').removeClass('is-invalid');

        }, 5000);

        return false;

    }

    var formData = new FormData($('#registerForm')[0]);

    $.ajax({


                type:'POST',

                url:"save-health-worker",

                data: formData,

                processData:false,

                contentType:false,

                headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
                },

                success:function(res){

                    // console.log(res);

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
                                    window.location.href = '/login';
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
                                    window.location.href = '/health-worker';
                                }
                        });

                    }



                },

                error:function(xhr){


                $('.text-danger').html('');

                    if(xhr.status == 422){

                        $.each(xhr.responseJSON.errors, function(field, messages){

                            $('.error-' + field).html(messages[0]);

                        });

                    }

                    setTimeout(function () {

                        $('.text-danger').html('');

                        $('.is-invalid').removeClass('is-invalid');

                    }, 5000);

                }

            });
});

// field worker registration
$('body').on('click','#rzp-button_field_worker',function(e){

    e.preventDefault();

    $('.text-danger').html('');

    $('.form-control').removeClass('is-invalid');

    let isValid = true;

    const requiredFields = [

        'phone',

        'fname',

        'email',

        'gender',

        'password',

        'confirm_password',

        'address',

        'city',

        'state',

        'pincode',

        'address_proof',

        'agree',

        'terms'

    ];

    $.each(requiredFields, function (index, field) {

        let input = $('[name="' + field + '"]');

        let value = $.trim(input.val());

        if (value === '') {

            input.addClass('is-invalid');

            $('.error-' + field).html('This field is required.');

            isValid = false;

        }

    });

    if (!$('#agree-fw').is(':checked')) {
        $('.error-agree').html('This field is required.');

        isValid = false;
    }
    if (!$('#terms-fw').is(':checked')) {
        $('.error-terms').html('This field is required.');

        isValid = false;
    }

    let mobile = $.trim($('[name="phone"]').val());

    if (mobile !== '' && !/^[0-9]{10}$/.test(mobile)) {

        $('[name="phone"]').addClass('is-invalid');

        $('.error-phone').html('Please enter a valid 10-digit mobile number.');

        isValid = false;

    }

    if (!isValid) {

        // Remove errors after 5 seconds

        setTimeout(function () {

            $('.text-danger').html('');

            $('.form-control').removeClass('is-invalid');

        }, 5000);

        return false;

    }

    var formData = new FormData($('#registerForm')[0]);

    $.ajax({

                type:'POST',

                url:"save-field-worker",

                data: formData,

                processData:false,

                contentType:false,

                success:function(res){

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
                                    window.location.href = '/login';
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
                                    window.location.href = '/field-worker';
                                }
                        });

                    }



                },

                error:function(xhr){


                    $('.text-danger').html('');

                    if(xhr.status == 422){

                        $.each(xhr.responseJSON.errors, function(field, messages){

                            $('.error-' + field).html(messages[0]);

                        });

                    }

                    setTimeout(function () {

                        $('.text-danger').html('');

                        $('.is-invalid').removeClass('is-invalid');

                    }, 5000);

                }

            });
});

// centre registration
$('body').on('click','#rzp-button_centre',function(e){

    e.preventDefault();

    $('.text-danger').html('');

    $('.form-control').removeClass('is-invalid');

    let isValid = true;

    const requiredFields = [

        'phone',

        'centre_name',

        'email',

        'owner_name',

        'password',

        'confirm_password',

        'address',

        'city',

        'state',

        'pincode',
        
        'collection_charge',

        'agree',

        'terms'

    ];

    $.each(requiredFields, function (index, field) {

        let input = $('[name="' + field + '"]');

        let value = $.trim(input.val());

        if (value === '') {

            input.addClass('is-invalid');

            $('.error-' + field).html('This field is required.');

            isValid = false;

        }

    });

    if (!$('#privacy-fw').is(':checked')) {
        $('.error-agree').html('This field is required.');

        isValid = false;
    }
    if (!$('#terms-fw').is(':checked')) {
        $('.error-terms').html('This field is required.');

        isValid = false;
    }

    let mobile = $.trim($('[name="phone"]').val());

    if (mobile !== '' && !/^[0-9]{10}$/.test(mobile)) {

        $('[name="phone"]').addClass('is-invalid');

        $('.error-phone').html('Please enter a valid 10-digit mobile number.');

        isValid = false;

    }

    if (!isValid) {

        // Remove errors after 5 seconds

        setTimeout(function () {

            $('.text-danger').html('');

            $('.form-control').removeClass('is-invalid');

        }, 5000);

        return false;

    }

    var formData = new FormData($('#centreRegisterForm')[0]);

    let btn = $(this);
    btn.prop('disabled', true);
    $('#paymentLoader').css('display', 'flex');
    $.ajax({

                type:'POST',

                url:"save-centre",

                data: formData,

                processData:false,

                contentType:false,

                success:function(res){
                btn.prop('disabled', false);
                $('#paymentLoader').hide();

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
                                    window.location.href = '/yescare-centre';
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
                                    window.location.href = '/centre-tie-up';
                                }
                        });

                    }



                },

                error:function(xhr){
                    $('#paymentLoader').css('display', 'flex');
                    btn.prop('disabled', false);
                    $('.text-danger').html('');

                    if(xhr.status == 422){

                        $.each(xhr.responseJSON.errors, function(field, messages){

                            $('.error-' + field).html(messages[0]);

                        });

                    }

                    setTimeout(function () {

                        $('.text-danger').html('');

                        $('.is-invalid').removeClass('is-invalid');

                    }, 5000);

                }

            });
});

// Contact us save
$('body').on('click','#sendMessageButton',function(e){

    e.preventDefault();

    var formData = new FormData($('#contactform')[0]);

            $.ajax({

                type:'POST',

                url:"save-contact-us",

                data: formData,

                processData:false,

                contentType:false,

                success:function(res){

                    document.getElementById("contactform").reset();

                    if(res.status == true)

                    {

                        Swal.fire({

                            title: 'Success!',

                            text: res.msg,

                            icon: 'success',

                            confirmButtonText: 'OK'

                        });

                    }

                    else

                    {

                        Swal.fire({

                            title: 'Failed!',

                            text: res.msg,

                            icon: 'error',

                            confirmButtonText: 'OK'

                        });

                    }

                },

                error:function(xhr){

                    $('.text-danger').html('');

                    if(xhr.status == 422){

                        $.each(xhr.responseJSON.errors, function(field, messages){

                            $('.error-' + field).html(messages[0]);

                        });

                    }

                    setTimeout(function () {

                        $('.text-danger').html('');

                        $('.is-invalid').removeClass('is-invalid');

                    }, 5000);


                }

            });
});

function validateMobile(input){

    input.value = input.value.replace(/\D/g,'');

    if(input.value.length > 10){

        input.value = input.value.slice(0,10);

    }
}

$('body').on('click','#saveaddress',function(e){



    e.preventDefault();



    var formData = new FormData($('#addressform')[0]);



    $.ajax({



                type:'POST',



                url:"update-user-address",



                data: formData,



                processData:false,



                contentType:false,
                headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
                },

                success:function(res){

                    console.log(res);

                    var resp = JSON.parse(res);

                    if(resp.status == true)

                    {

                        Swal.fire({

                            title: 'Success!',

                            text: resp.msg,

                            icon: 'success',

                            confirmButtonText: 'OK'

                        });

                    }

                    else

                    {

                        Swal.fire({

                            title: 'Error!',

                            text: resp.msg,

                            icon: 'danger',

                            confirmButtonText: 'OK'

                        });

                    }



                },



                error:function(xhr){

                    console.log("xhr.responseText");

                    console.log(xhr.responseText);

                }



            });
});


$('body').on('click','#updateprofilebtn',function(e){



    e.preventDefault();



    var formData = new FormData($('#profileform')[0]);



    $.ajax({



                type:'POST',



                url:"update-profile",



                data: formData,



                processData:false,



                contentType:false,

                headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
                },



                success:function(res){

                    console.log(res);

                    var resp = JSON.parse(res);

                    if(resp.status == true)

                    {

                        Swal.fire({

                            title: 'Success!',

                            text: resp.msg,

                            icon: 'success',

                            confirmButtonText: 'OK'

                        });

                    }

                    else

                    {

                        Swal.fire({

                            title: 'Error!',

                            text: resp.msg,

                            icon: 'danger',

                            confirmButtonText: 'OK'

                        });

                    }



                },



                error:function(xhr){

                    console.log("xhr.responseText");

                    console.log(xhr.responseText);

                }



            });
});

$('body').on('click','#updatepasswordbtn',function(e){



    e.preventDefault();



    var formData = new FormData($('#changepasswordform')[0]);



    $.ajax({



                type:'POST',



                url:"update-password",



                data: formData,



                processData:false,



                contentType:false,

                headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
                },



                success:function(res){

                    console.log(res);

                    var resp = JSON.parse(res);

                    if(resp.status == true)

                    {

                        Swal.fire({

                            title: 'Success!',

                            text: resp.msg,

                            icon: 'success',

                            confirmButtonText: 'OK'

                        });

                    }

                    else

                    {

                        Swal.fire({

                            title: 'Error!',

                            text: resp.msg,

                            icon: 'danger',

                            confirmButtonText: 'OK'

                        });

                    }



                },



                error:function(xhr){

                    console.log("xhr.responseText");

                    console.log(xhr.responseText);

                }



            });
});

// memeber registration by helath worker
$('body').on('click','#rzp-button2',function(e){

    // validation start here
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
        
        'payment_method',

        'confirm_password'

    ];

    $.each(requiredFields, function (index, field) {

        let input = $('[name="' + field + '"]');

        let value = $.trim(input.val());

        if (value === '') {

            input.addClass('is-invalid');

            $('.error-' + field).html('This field is required.');

            isValid = false;

        }

    });

    let mobile = $.trim($('[name="phone"]').val());

    if (mobile !== '' && !/^[0-9]{10}$/.test(mobile)) {

        $('[name="phone"]').addClass('is-invalid');

        $('.error-phone').html('Please enter a valid 10-digit mobile number.');

        isValid = false;

    }

    let amount = $.trim($('#package option:selected').data('price'));

    if (amount !== '' && parseFloat(amount) <= 0) {

        $('#amount').addClass('is-invalid');

        $('.error-amount').html('Amount must be greater than 0.');

        isValid = false;

    }

    if (!isValid) {

        // Remove errors after 5 seconds

        setTimeout(function () {

            $('.text-danger').html('');

            $('.form-control').removeClass('is-invalid');

        }, 5000);

        return false;

    }
    // validation end here

    var payment_method = $('#payment_method').val();
    if(payment_method == 'Online')
    {

        var formData = new FormData($('#registerForm')[0]);

        var total_amount = amount * 100;

        var options = {


            "key": window.razorpayKey,


            "amount": total_amount,


            "currency": "INR",


            "name": "YES CARE FOUNDATION",


            "description": "YES CARE FOUNDATION",


            "image": window.donationLogo,


            "handler": function (response){

                formData.append('razorpay_payment_id', response.razorpay_payment_id);


                $.ajax({



                    type:'POST',



                    url:"yes-member-store",



                    data: formData,



                    processData:false,



                    contentType:false,

                    headers: {

                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                    },


                    success:function(res){

                        // document.getElementById("registerForm").reset();             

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
                                        location.reload();
                                    }
                            });

                        }



                    },



                    error:function(xhr){

                        console.log("xhr.responseText");

                        console.log(xhr.responseText);

                    }



                });



            }

        };

        var rzp1 = new Razorpay(options);

        rzp1.open();
    }
    else
    {
            var formData = new FormData($('#registerForm')[0]);
            $.ajax({

                    type:'POST',

                    url:"yes-member-store",

                    data: formData,

                    processData:false,

                    contentType:false,

                    success:function(res){

                        // document.getElementById("registerForm").reset();             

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
                                        location.reload();
                                    }
                            });

                        }



                    },

                    error:function(xhr){

                        console.log("xhr.responseText");

                        console.log(xhr.responseText);

                    }
            });
    }
});

$('body').on('click','#btnSaveVitals',function(e){

    e.preventDefault();


    var formData = new FormData($('#hwVitalsLogForm')[0]);



    $.ajax({

                type:'POST',

                url:"save-vitals-logs",

                data: formData,

                processData:false,

                contentType:false,
                headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
                },

                success:function(res){

                    console.log(res);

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
                                        location.reload();
                                    }
                            });

                    }



                },



                error:function(xhr){

                    console.log("xhr.responseText");

                    console.log(xhr.responseText);

                }



            });
});

// save booking
$('body').on('click', '#rzp-booking', function(e) {
    e.preventDefault();
    $('.text-danger').html('');
    let isValid = true;
    const requiredFields = [
        'test_type',
        'visit_type',
        'centre_type',
        'centre',
        'member_name',
        'booking_date',
        'booking_time'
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

    let formData = new FormData($('#bookingForm')[0]);
    let btn = $(this);
    btn.prop('disabled', true);
    $('#paymentLoader').css('display', 'flex');
    let visitType = $('input[name="visit_type"]:checked').val();

    if(visitType == 'Home')
    {
        $.ajax({
            type: 'POST',
            url: 'save-booking',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(resp) {
                $('#paymentLoader').hide();
                var res = JSON.parse(resp);
                if (res.status !== true) {
                    btn.prop('disabled', false);
                    Swal.fire('Error!', res.msg, 'error');
                    return;
                }
                let id = res.booking_id;
                let userId = res.user_id;
                let razorpay_amount = res.razorpay_amount;
                let options = {
                    key: window.razorpayKey,
                    amount: razorpay_amount,
                    currency: 'INR',
                    name: 'YES CARE FOUNDATION',
                    description: 'YES CARE FOUNDATION',
                    image: window.donationLogo,
                    handler: function(response) {
                        $('#paymentLoader').css('display', 'flex');
                        $.ajax({
                            type: 'POST',
                            url: 'yes-booking-success',
                            data: {
                                id: id,
                                user_id: userId,
                                razorpay_payment_id: response.razorpay_payment_id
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
    }
    else
    {
        $.ajax({
            type:'POST',
            url:"save-booking",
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
    }
});

// apply job
$('body').on('click', '#rzp-apply-job', function(e) {
    e.preventDefault();
    $('.text-danger').html('');
    let isValid = true;
    const requiredFields = [
        'position_applied',
        'mobile_number',
        'candidate_name',
        'father_husband_name',
        'date_of_birth',
        'email',
        'gender',
        'address',
        'city',
        'state',
        'pincode',
        'qualification',
        'candidate_photo',
        'identity_proof',
        'declaration_accepted'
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
    let mobile = $.trim($('[name="mobile_number"]').val());

    if (mobile !== '' && !/^[0-9]{10}$/.test(mobile)) {

        $('[name="mobile_number"]').addClass('is-invalid');

        $('.error-mobile_number').html('Please enter a valid 10-digit mobile number.');

        isValid = false;

    }
    if (!$('#declaration_accepted').is(':checked')) {
        $('.error-declaration_accepted').html('This field is required.');
        isValid = false;
    }
    if (!isValid) {
        setTimeout(function() {
            $('.text-danger').html('');
            $('.form-control').removeClass('is-invalid');
        }, 5000);
        return false;
    }

    let formData = new FormData($('#jobForm')[0]);
    let btn = $(this);
    btn.prop('disabled', true);
    $(".submittxt").text('Processing...');
    $('#paymentLoader').css('display', 'flex');

        $.ajax({
            type: 'POST',
            url: 'apply-job',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(resp) {
                $(".submittxt").text('Submit Application');
                $('#paymentLoader').hide();
                var res = JSON.parse(resp);
                if (res.status !== true) {
                    btn.prop('disabled', false);
                    Swal.fire('Error!', res.msg, 'error');
                    return;
                }
                let id = res.id;
                let razorpay_amount = res.razorpay_amount;
                let options = {
                    key: window.razorpayKey,
                    amount: razorpay_amount,
                    currency: 'INR',
                    name: 'YES CARE FOUNDATION',
                    description: 'YES CARE FOUNDATION',
                    image: window.donationLogo,
                    handler: function(response) {
                        $('#paymentLoader').css('display', 'flex');
                        $.ajax({
                            type: 'POST',
                            url: 'apply-job-success',
                            data: {
                                id: id,
                                razorpay_payment_id: response.razorpay_payment_id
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
                        'Something went wrong while saving details.',
                        'error'
                    );
                }
            }
        });
});

