@extends('admin.layouts.app', [
    'title' => 'Admin Login | ' . config('app.name'),
])
@section('content')
    <main>
        <div class="container">

            <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5 col-md-8 d-flex flex-column align-items-center justify-content-center">

                            <div class="d-flex justify-content-center py-4">
                                <a href="{{ config('app.admin_url') }}" class="logo d-flex align-items-center w-auto">
                                    <img src="{{ config('company.app.logo') }}" alt="">
                                </a>
                            </div><!-- End Logo -->

                            <div class="card mb-3">

                                <div class="card-body">

                                    <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
                                        <p class="text-center small">Admin can only login here</p>
                                    </div>

                                    <form class="row g-3" id="ajax-form">
                                        <div class="col-12">
                                            <label for="yourUsername" class="form-label">Username</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                                <input type="text" name="email"
                                                    class="form-control shadow-none rounded-0" data-error=".email-error">
                                            </div>
                                            <div class="email-error"></div>
                                        </div>

                                        <div class="col-12">
                                            <label for="yourPassword" class="form-label">Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                                <input type="password" name="password"
                                                    class="form-control shadow-none rounded-0" data-error=".password-error">
                                                <button class="btn btn-danger rounded-0" type="button" id="show-pass"><i
                                                        class="bi bi-eye-slash"></i></button>

                                            </div>
                                            <div class="password-error"></div>
                                        </div>
                                        <div class="col-12">
                                            <button class="btn btn-primary w-100" type="submit">Login</button>
                                        </div>
                                        <div class="col-12">
                                            <div class="ajax-message"></div>
                                        </div>
                                    </form>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </section>

        </div>
    </main>
@endsection

@push('script')
    <script>
        $('#show-pass').on('click', function() {
            let showPass = $(this).find('i');
            showPass.removeClass("bi-eye-slash").removeClass('bi-eye');
            let passInput = $('[name="password"]');
            if (passInput.attr('type') === 'password') {
                passInput.attr('type', 'text');
                showPass.addClass('bi-eye');
            } else {
                passInput.attr('type', 'password');
                showPass.addClass("bi-eye-slash");
            }
        });
        $("#ajax-form").validate({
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
                    url: "{{ route('authenticate') }}",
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
                            window.location.href =
                                "{{ route('dashboard') }}";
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
    </script>
@endpush
