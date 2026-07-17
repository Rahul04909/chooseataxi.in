<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput-jquery.min.js'></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('www') }}/js/particles-config.js"></script>
<script src="{{ asset('www') }}/js/jquery-ui.js"></script>
<script src="{{ asset('www') }}/js/jquery.timepicker.min.js"></script>
<script src="{{ asset('www') }}/js/main.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var lazyloadImages = document.querySelectorAll("img.lazy");
        var lazyloadThrottleTimeout;

        function lazyload() {
            if (lazyloadThrottleTimeout) {
                clearTimeout(lazyloadThrottleTimeout);
            }

            lazyloadThrottleTimeout = setTimeout(function() {
                var scrollTop = window.pageYOffset;
                lazyloadImages.forEach(function(img) {
                    if (img.offsetTop < (window.innerHeight + scrollTop)) {
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                    }
                });
                if (lazyloadImages.length == 0) {
                    document.removeEventListener("scroll", lazyload);
                    window.removeEventListener("resize", lazyload);
                    window.removeEventListener("orientationChange", lazyload);
                }
            }, 20);
        }

        document.addEventListener("scroll", lazyload);
        window.addEventListener("resize", lazyload);
        window.addEventListener("orientationChange", lazyload);
    });
    // ------------------------------------------------------- //
    //   Inject SVG Sprite -
    //   see more here
    //   https://css-tricks.com/ajaxing-svg-sprite/
    // ------------------------------------------------------ //
    // function injectSvgSprite(path) {
    //     var ajax = new XMLHttpRequest();
    //     ajax.open("GET", path, true);
    //     ajax.send();
    //     ajax.onload = function(e) {
    //         var div = document.createElement("div");
    //         div.className = "d-none";
    //         div.innerHTML = ajax.responseText;
    //         document.body.insertBefore(
    //             div,
    //             document.body.childNodes[0]
    //         );
    //     };
    // }
    // injectSvgSprite(
    //     "https://bootstraptemple.com/files/icons/orion-svg-sprite.svg"
    // );
</script>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var ajaxMessage = ".ajax-message",
        phone_code = "91";

    // $('[name="phone"]').intlTelInput({
    //     initialCountry: "in",
    //     separateDialCode: true,
    // }).on('countrychange', function(e, countryData) {
    //     phone_code = $(this).intlTelInput("getSelectedCountryData").dialCode;
    // });

    $(".href").on("click", function() {
        alert("hello");
        window.location.href = $(this).data('href');
    });

    $('[name="phone"], .phone').on("keyup", function() {
        $(this).val($(this).val().replace(/^0*(.+)/, '$1'));
    });

    var refUrl = window.location.href,
        referralCode = "referral_code";

    function getCookie(cname) {
        let name = cname + "=";
        let ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) == ' ') {
                c = c.substring(1);
            }
            if (c.indexOf(name) == 0) {
                return c.substring(name.length, c.length);
            }
        }
        return "";
    }

    function setCookie(cname, params) {
        let now = new Date();
        now.setTime(now.getTime() + 1 * 3600 * 1000);
        document.cookie = cname + "=" + params;
        document.cookie = "expires=" + now.toUTCString() + ";";
    }

    function deleteCookie(cname) {
        document.cookie = cname + "=;expires=Thu, 01 Jan 1970 00:00:00 GMT";
    }

    var getUrlParameter = function getUrlParameter(sParam) {
        var sPageURL = window.location.search.substring(1),
            sURLVariables = sPageURL.split('&'),
            sParameterName,
            i;

        for (i = 0; i < sURLVariables.length; i++) {
            sParameterName = sURLVariables[i].split('=');

            if (sParameterName[0] === sParam) {
                return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
            }
        }
        return false;
    };

    if (refUrl.match(referralCode + '=')) {
        if (getUrlParameter(referralCode) != "") {
            setCookie(referralCode, getUrlParameter(referralCode))
        }
    }

    function deleteAllCookies() {
        const cookies = document.cookie.split(";");

        for (let i = 0; i < cookies.length; i++) {
            const cookie = cookies[i];
            const eqPos = cookie.indexOf("=");
            const name = eqPos > -1 ? cookie.substr(0, eqPos) : cookie;
            document.cookie = name + "=;expires=Thu, 01 Jan 1970 00:00:00 GMT";
        }
    }


    $("#ajax-form-subscriber").validate({
        rules: {
            email: {
                required: true,
                email: true,
            },
        },
        messages: {
            email: {
                required: "Please enter email id",
                email: "Please enter valid email id",
            },
        },
        errorPlacement: function(error, element) {
            var placement = $(element).data('error');
            if (placement) {
                $(placement).html(error)
            } else {
                error.insertAfter(element);
            }
        },
        submitHandler: function(form) {

            $(this).find('[type=submit]').attr('disabled', '');

            let formdata = new FormData(form);

            $.ajax({
                url: "{{ route('www.account.subscriber') }}",
                type: 'POST',
                data: formdata,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".email-error").html(
                        '<div class="alert alert-info"><i class="fa fa-refresh fa-spin"></i> Please wait... </div>'
                    );
                },
                success: function(res) {
                    $(form)[0].reset();
                    $(".email-error").html(
                        '<div class="alert alert-success"><i class="fa fa-refresh fa-spin"></i> ' +
                        res.message + ' </div>'
                    );
                },
                complete: function() {
                    $(this).find('[type=submit]').removeAttr('disabled');
                    setTimeout(function() {
                        $(".email-error").html('');
                    }, 2000);
                },
                error: function(data) {
                    let response = JSON.parse(data.responseText);
                    if (data.status === 422) {
                        let errorString = '<ul class="ps-3 m-0">';
                        $.each(response.errors, function(key, value) {
                            errorString += '<li>' + value + '</li>';
                        });
                        errorString += '</ul>';
                        response = errorString;
                    } else {
                        response = response.message;
                    }

                    $(".email-error").html('<div class="alert alert-danger">' + response +
                        '</div>');
                }
            });
            return false;
        }
    });
    @if (!auth()->check())
        $("#ajax-form-login").validate({
            rules: {
                email: {
                    required: true,
                    email: true,
                },
                password: {
                    required: true,
                }
            },
            messages: {
                email: {
                    required: "*Please registered email id",
                    email: "*Please enter valid email id",
                },
                password: "*Please enter password",
            },
            errorPlacement: function(error, element) {
                var placement = $(element).data('error');
                if (placement) {
                    $(placement).html(error)
                } else {
                    error.insertAfter(element);
                }
            },
            submitHandler: function(form) {
                $(this).find('[type=submit]').attr('disabled', '');
                $.ajax({
                    url: "{{ route('www.login') }}",
                    type: 'POST',
                    data: new FormData(form),
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $(ajaxMessage).html(
                            '<div class="alert alert-info"><i class="fa fa-refresh fa-spin"></i> Please wait... </div>'
                        );
                    },
                    success: function(res) {
                        $(form)[0].reset();
                        $(ajaxMessage).html('<div class="alert alert-success">' + res.message +
                            '</div>');
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    },
                    complete: function() {
                        $(this).find('[type=submit]').removeAttr('disabled');
                        setTimeout(function() {
                            $(ajaxMessage).html('');
                        }, 20000);
                    },
                    error: function(data) {
                        var response = JSON.parse(data.responseText);
                        if (data.status === 422) {
                            var errorString = '<ul class="ps-3 m-0">';
                            $.each(response.errors, function(key, value) {
                                errorString += '<li>' + value + '</li>';
                            });
                            errorString += '</ul>';
                            response = errorString;
                        } else {
                            response = response.message;
                        }

                        $(ajaxMessage).html('<div class="alert alert-danger">' + response +
                            '</div>');
                    }
                });
                return false;
            }
        });
        $("#ajax-form-forgot-password").validate({
            rules: {
                email: {
                    required: true,
                    email: true,
                },
            },
            messages: {
                email: {
                    required: "*Please registered email id",
                    email: "*Please enter valid email id",
                },
            },
            errorPlacement: function(error, element) {
                var placement = $(element).data('error');
                if (placement) {
                    $(placement).html(error)
                } else {
                    error.insertAfter(element);
                }
            },
            submitHandler: function(form) {
                $(this).find('[type=submit]').attr('disabled', '');
                $.ajax({
                    url: "{{ route('www.forgot-password') }}",
                    type: 'POST',
                    data: new FormData(form),
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $(ajaxMessage).html(
                            '<div class="alert alert-info"><i class="fa fa-refresh fa-spin"></i> Please wait... </div>'
                        );
                    },
                    success: function(res) {
                        $(ajaxMessage).html('<div class="alert alert-success">' + res.message +
                            '</div>');
                    },
                    complete: function() {
                        $(this).find('[type=submit]').removeAttr('disabled');
                        setTimeout(function() {
                            $(ajaxMessage).html('');
                        }, 20000);
                    },
                    error: function(data) {
                        var response = JSON.parse(data.responseText);
                        if (data.status === 422) {
                            var errorString = '<ul class="ps-3 m-0">';
                            $.each(response.errors, function(key, value) {
                                errorString += '<li>' + value + '</li>';
                            });
                            errorString += '</ul>';
                            response = errorString;
                        } else {
                            response = response.message;
                        }

                        $(ajaxMessage).html('<div class="alert alert-danger">' + response +
                            '</div>');
                    }
                });
                return false;
            }
        });
        $("#ajax-form-register").validate({
            rules: {
                name: {
                    required: true,
                },
                email: {
                    required: true,
                    email: true,
                },
                password: {
                    required: true,
                }
            },
            messages: {
                name: "*Please enter your name",
                email: {
                    required: "*Please registered email id",
                    email: "*Please enter valid email id",
                },
                password: "*Please enter password",
            },
            errorPlacement: function(error, element) {
                var placement = $(element).data('error');
                if (placement) {
                    $(placement).html(error)
                } else {
                    error.insertAfter(element);
                }
            },
            submitHandler: function(form) {
                $(this).find('[type=submit]').attr('disabled', '');
                $.ajax({
                    url: "{{ route('www.register') }}",
                    type: 'POST',
                    data: new FormData(form),
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $(ajaxMessage).html(
                            '<div class="alert alert-info"><i class="fa fa-refresh fa-spin"></i> Please wait... </div>'
                        );
                    },
                    success: function(res) {
                        $(ajaxMessage).html('<div class="alert alert-success">' + res.message +
                            '</div>');
                        setTimeout(function() {
                            $("#register").modal('hide');
                            $("#login").modal('show');
                        }, 1000);
                    },
                    complete: function() {
                        $(this).find('[type=submit]').removeAttr('disabled');
                        setTimeout(function() {
                            $(ajaxMessage).html('');
                        }, 20000);
                    },
                    error: function(data) {
                        var response = JSON.parse(data.responseText);
                        if (data.status === 422) {
                            var errorString = '<ul class="ps-3 m-0">';
                            $.each(response.errors, function(key, value) {
                                errorString += '<li>' + value + '</li>';
                            });
                            errorString += '</ul>';
                            response = errorString;
                        } else {
                            response = response.message;
                        }

                        $(ajaxMessage).html('<div class="alert alert-danger">' + response +
                            '</div>');
                    }
                });
                return false;
            }
        });
        // ============================================
        // OTP Login Feature
        // ============================================
        (function() {
            const otpModal = document.getElementById('login-with-otp');
            if (!otpModal) return;

            let resendTimer = null;
            let resendCountdown = 30;
            let currentPhone = '';

            // Elements
            const stepPhone = document.getElementById('otp-step-phone');
            const stepVerify = document.getElementById('otp-step-verify');
            const sendOtpForm = document.getElementById('ajax-form-send-otp');
            const verifyOtpForm = document.getElementById('ajax-form-verify-otp');
            const otpInputs = document.querySelectorAll('.otp-input');
            const resendBtn = document.getElementById('otp-resend-btn');
            const resendText = document.getElementById('resend-text');
            const resendTimerSpan = document.getElementById('resend-timer');
            const displayPhone = document.getElementById('otp-display-phone');
            const hiddenPhone = document.getElementById('otp-hidden-phone');
            const changePhoneBtn = document.getElementById('otp-change-phone');
            const combinedOtp = document.getElementById('otp-combined-value');

            // Reset modal on close
            otpModal.addEventListener('hidden.bs.modal', function() {
                resetOtpModal();
            });

            // Send OTP Form
            $('#ajax-form-send-otp').validate({
                rules: {
                    phone: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    }
                },
                messages: {
                    phone: {
                        required: "Please enter your mobile number",
                        digits: "Please enter only digits",
                        minlength: "Please enter a valid 10-digit mobile number",
                        maxlength: "Please enter a valid 10-digit mobile number"
                    }
                },
                errorPlacement: function(error, element) {
                    var placement = $(element).data('error');
                    if (placement) {
                        $(placement).html(error);
                    } else {
                        error.insertAfter(element);
                    }
                },
                submitHandler: function(form) {
                    const btn = $(form).find('button[type="submit"]');
                    const btnText = btn.find('.btn-text');
                    const btnLoader = btn.find('.btn-loader');

                    $.ajax({
                        url: "{{ route('www.send-otp') }}",
                        type: 'POST',
                        data: new FormData(form),
                        contentType: false,
                        processData: false,
                        beforeSend: function() {
                            btn.prop('disabled', true);
                            btnText.addClass('d-none');
                            btnLoader.removeClass('d-none');
                            $(form).find('.ajax-message').html('');
                        },
                        success: function(res) {
                            currentPhone = $(form).find('[name="phone"]').val();
                            displayPhone.textContent = '+91 ' + currentPhone.substring(0, 2) + 'XXXXXX' + currentPhone.substring(8);
                            hiddenPhone.value = currentPhone;
                            
                            // Switch to verify step
                            stepPhone.classList.add('d-none');
                            stepVerify.classList.remove('d-none');
                            
                            // Focus first OTP input
                            setTimeout(() => {
                                otpInputs[0].focus();
                            }, 100);
                            
                            // Start resend timer
                            startResendTimer(res.resend_after || 30);
                        },
                        complete: function() {
                            btn.prop('disabled', false);
                            btnText.removeClass('d-none');
                            btnLoader.addClass('d-none');
                        },
                        error: function(data) {
                            handleAjaxError(data, $(form).find('.ajax-message'));
                        }
                    });
                    return false;
                }
            });

            // Verify OTP Form
            $('#ajax-form-verify-otp').validate({
                rules: {
                    otp: {
                        required: true,
                        digits: true,
                        minlength: 4,
                        maxlength: 4
                    }
                },
                messages: {
                    otp: "Please enter a valid 4-digit OTP"
                },
                errorPlacement: function(error, element) {
                    $('.otp-error').html(error);
                },
                submitHandler: function(form) {
                    const btn = $(form).find('button[type="submit"]');
                    const btnText = btn.find('.btn-text');
                    const btnLoader = btn.find('.btn-loader');

                    // Combine OTP inputs
                    let otpValue = '';
                    otpInputs.forEach(input => {
                        otpValue += input.value;
                    });
                    combinedOtp.value = otpValue;

                    if (otpValue.length !== 4) {
                        $('.otp-error').html('<span class="text-danger">Please enter complete 4-digit OTP</span>');
                        otpInputs.forEach(input => input.classList.add('error'));
                        setTimeout(() => {
                            otpInputs.forEach(input => input.classList.remove('error'));
                        }, 500);
                        return false;
                    }

                    $.ajax({
                        url: "{{ route('www.verify-otp') }}",
                        type: 'POST',
                        data: new FormData(form),
                        contentType: false,
                        processData: false,
                        beforeSend: function() {
                            btn.prop('disabled', true);
                            btnText.addClass('d-none');
                            btnLoader.removeClass('d-none');
                            $(form).find('.ajax-message').html('');
                            $('.otp-error').html('');
                        },
                        success: function(res) {
                            // Success animation
                            otpInputs.forEach(input => {
                                input.classList.add('otp-success');
                                input.style.borderColor = '#10b981';
                                input.style.backgroundColor = 'rgba(16, 185, 129, 0.1)';
                            });
                            
                            $(form).find('.ajax-message').html(
                                '<div class="alert alert-success d-flex align-items-center">' +
                                '<svg class="me-2" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">' +
                                '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>' +
                                '</svg>' + res.message + '</div>'
                            );
                            
                            setTimeout(function() {
                                window.location.reload();
                            }, 1500);
                        },
                        complete: function() {
                            btn.prop('disabled', false);
                            btnText.removeClass('d-none');
                            btnLoader.addClass('d-none');
                        },
                        error: function(data) {
                            otpInputs.forEach(input => input.classList.add('error'));
                            setTimeout(() => {
                                otpInputs.forEach(input => input.classList.remove('error'));
                            }, 500);
                            handleAjaxError(data, $(form).find('.ajax-message'));
                        }
                    });
                    return false;
                }
            });

            // OTP Input Handling
            otpInputs.forEach((input, index) => {
                // Handle input
                input.addEventListener('input', function(e) {
                    const value = e.target.value.replace(/[^0-9]/g, '');
                    e.target.value = value;

                    if (value) {
                        e.target.classList.add('filled');
                        // Move to next input
                        if (index < otpInputs.length - 1) {
                            otpInputs[index + 1].focus();
                        }
                    } else {
                        e.target.classList.remove('filled');
                    }

                    // Auto-submit when all fields are filled
                    let allFilled = true;
                    otpInputs.forEach(inp => {
                        if (!inp.value) allFilled = false;
                    });
                    if (allFilled) {
                        $('#ajax-form-verify-otp').submit();
                    }
                });

                // Handle paste
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const pasteData = e.clipboardData.getData('text').replace(/[^0-9]/g, '').substring(0, 4);
                    if (pasteData.length === 4) {
                        pasteData.split('').forEach((char, i) => {
                            otpInputs[i].value = char;
                            otpInputs[i].classList.add('filled');
                        });
                        otpInputs[3].focus();
                        // Auto-submit after paste
                        setTimeout(() => {
                            $('#ajax-form-verify-otp').submit();
                        }, 100);
                    }
                });

                // Handle backspace
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && !e.target.value && index > 0) {
                        otpInputs[index - 1].focus();
                        otpInputs[index - 1].value = '';
                        otpInputs[index - 1].classList.remove('filled');
                    }
                    // Handle arrow keys
                    if (e.key === 'ArrowLeft' && index > 0) {
                        otpInputs[index - 1].focus();
                    }
                    if (e.key === 'ArrowRight' && index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                    }
                });

                // Select all on focus
                input.addEventListener('focus', function() {
                    e.target.select();
                });
            });

            // Change phone button
            if (changePhoneBtn) {
                changePhoneBtn.addEventListener('click', function() {
                    resetOtpModal();
                    stepVerify.classList.add('d-none');
                    stepPhone.classList.remove('d-none');
                    sendOtpForm.querySelector('[name="phone"]').focus();
                });
            }

            // Resend OTP
            if (resendBtn) {
                resendBtn.addEventListener('click', function() {
                    if (this.disabled) return;

                    $.ajax({
                        url: "{{ route('www.resend-otp') }}",
                        type: 'POST',
                        data: { phone: currentPhone },
                        beforeSend: function() {
                            resendBtn.disabled = true;
                            resendText.textContent = 'Sending...';
                        },
                        success: function(res) {
                            // Clear OTP inputs
                            otpInputs.forEach(input => {
                                input.value = '';
                                input.classList.remove('filled');
                            });
                            otpInputs[0].focus();
                            
                            // Show success message
                            $('#ajax-form-verify-otp .ajax-message').html(
                                '<div class="alert alert-success">OTP resent successfully!</div>'
                            );
                            setTimeout(() => {
                                $('#ajax-form-verify-otp .ajax-message').html('');
                            }, 3000);
                            
                            // Start timer again
                            startResendTimer(res.resend_after || 30);
                        },
                        error: function(data) {
                            resendBtn.disabled = false;
                            resendText.textContent = 'Resend OTP';
                            handleAjaxError(data, $('#ajax-form-verify-otp .ajax-message'));
                        }
                    });
                });
            }

            // Timer functions
            function startResendTimer(seconds) {
                resendCountdown = seconds;
                resendBtn.disabled = true;
                resendText.classList.add('d-none');
                resendTimerSpan.classList.remove('d-none');
                
                updateTimerDisplay();
                
                if (resendTimer) clearInterval(resendTimer);
                
                resendTimer = setInterval(function() {
                    resendCountdown--;
                    updateTimerDisplay();
                    
                    if (resendCountdown <= 0) {
                        clearInterval(resendTimer);
                        resendBtn.disabled = false;
                        resendText.classList.remove('d-none');
                        resendText.textContent = 'Resend OTP';
                        resendTimerSpan.classList.add('d-none');
                    }
                }, 1000);
            }

            function updateTimerDisplay() {
                const mins = Math.floor(resendCountdown / 60);
                const secs = resendCountdown % 60;
                resendTimerSpan.textContent = `Resend in ${mins > 0 ? mins + ':' : ''}${secs.toString().padStart(2, '0')}s`;
            }

            function resetOtpModal() {
                // Clear timers
                if (resendTimer) clearInterval(resendTimer);
                
                // Reset phone input
                if (sendOtpForm) {
                    sendOtpForm.reset();
                    $(sendOtpForm).find('.ajax-message').html('');
                    $(sendOtpForm).find('.phone-error').html('');
                }
                
                // Reset OTP inputs
                otpInputs.forEach(input => {
                    input.value = '';
                    input.classList.remove('filled', 'error', 'otp-success');
                    input.style.borderColor = '';
                    input.style.backgroundColor = '';
                });
                
                // Reset verify form
                if (verifyOtpForm) {
                    $(verifyOtpForm).find('.ajax-message').html('');
                    $('.otp-error').html('');
                }
                
                // Reset resend button
                if (resendBtn) {
                    resendBtn.disabled = false;
                    resendText.textContent = 'Resend OTP';
                    resendText.classList.remove('d-none');
                    resendTimerSpan.classList.add('d-none');
                }
                
                // Show phone step
                stepPhone.classList.remove('d-none');
                stepVerify.classList.add('d-none');
                
                currentPhone = '';
            }

            function handleAjaxError(data, messageContainer) {
                let response;
                try {
                    response = JSON.parse(data.responseText);
                } catch (e) {
                    response = { message: 'Something went wrong. Please try again.' };
                }
                
                if (data.status === 422 && response.errors) {
                    let errorString = '<ul class="ps-3 m-0">';
                    $.each(response.errors, function(key, value) {
                        errorString += '<li>' + value + '</li>';
                    });
                    errorString += '</ul>';
                    response = errorString;
                } else {
                    response = response.message || response.error || 'Something went wrong.';
                }
                
                messageContainer.html('<div class="alert alert-danger">' + response + '</div>');
            }
        })();
    @endif
    $("#ajax-form-distributor").validate({
        rules: {
            name: {
                required: true,
            },
            email: {
                required: true,
                email: true,
            },
            phone: {
                required: true,
            },
        },
        messages: {
            name: "Please enter your name",
            email: {
                required: "Please enter email id",
                email: "Please enter valid email id",
            },
            phone: "Please enter phone number",
        },
        errorPlacement: function(error, element) {
            var placement = $(element).data('error');
            if (placement) {
                $(placement).html(error)
            } else {
                error.insertAfter(element);
            }
        },
        submitHandler: function(form) {

            $(this).find('[type=submit]').attr('disabled', '');

            let formdata = new FormData(form);
            formdata.append("source_url", '{{ Request::url() }}');
            formdata.append("type", 'Contact Us');
            formdata.append("subject", 'Become A Distributor');

            $.ajax({
                url: "{{ route('www.support.contact-us') }}",
                type: 'POST',
                data: formdata,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(ajaxMessage).html(
                        '<div class="alert alert-info"><i class="fa fa-refresh fa-spin"></i> Please wait... </div>'
                    );
                },
                success: function(res) {
                    $(form)[0].reset();
                    setTimeout(function() {
                        window.location.href =
                            "{{ route('www.support.thankyou') }}";
                    }, 1000);
                },
                complete: function() {
                    $(this).find('[type=submit]').removeAttr('disabled');
                    setTimeout(function() {
                        $(ajaxMessage).html('');
                    }, 20000);
                },
                error: function(data) {
                    let response = JSON.parse(data.responseText);
                    if (data.status === 422) {
                        let errorString = '<ul class="ps-3 m-0">';
                        $.each(response.errors, function(key, value) {
                            errorString += '<li>' + value + '</li>';
                        });
                        errorString += '</ul>';
                        response = errorString;
                    } else {
                        response = response.message;
                    }

                    $(ajaxMessage).html('<div class="alert alert-danger">' + response +
                        '</div>');
                }
            });
            return false;
        }
    });
</script>
@stack('sub-script')
