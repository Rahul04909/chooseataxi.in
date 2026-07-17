@extends('www.layouts.app', [
    'title' => @$page->meta_title,
    'keywords' => @$page->keywords_description,
    'description' => @$page->meta_description,
    'image' => @$page->image,
    'header' => true,
    'footer' => true,
])
@section('content')
    @include('www.layouts.hero', ['title' => @$page->meta_title])
    <section class="pt-5" id="destination">

        <div class="container">
            <div class="position-absolute start-100 bottom-0 translate-middle-x d-none d-xl-block ms-xl-n4"></div>

            <div class="row g-5 justify-content-center">
                <div class="col-12 wow fadeInUp" data-wow-delay="0.5s">

                    <form id="ajax-form">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="phone">New password</label>
                                <input type="password" class="form-control" name="password" id="password">
                            </div>
                            <div class="col-12">
                                <label for="email">Confirm password</label>
                                <input type="password" class="form-control" name="password_confirmation">
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary rounded-pill py-3 px-5" type="submit">Submit</button>
                            </div>
                            <div class="col-12">
                                <div class="ajax-message"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- end of .container-->

    </section>
@endsection

@push('script')
    <script>
        $("#ajax-form").validate({
            rules: {
                password: {
                    required: true,
                    minlength: 8
                },
                password_confirmation: {
                    required: true,
                    minlength: 8,
                    equalTo: "#password"
                },
            },
            messages: {
                password: {
                    required: "Please enter new password",
                    minlength: "Password must be at least 8 characters long",
                },
                password_confirmation: {
                    required: "Please enter new confirm password",
                    minlength: "Password must be at least 8 characters long",
                    equalTo: "Confirm Password didn't match",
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
                formdata.append("token", '{{ $token }}');

                $.ajax({
                    url: "{{ route('www.set-new-password') }}",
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
                        $(ajaxMessage).html('<div class="alert alert-success">' + res.message +
                            '</div>');
                        setTimeout(function() {
                            window.location.href = "{{ route('www.home') }}";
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
@endpush
