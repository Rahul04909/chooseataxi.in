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
    <div class="container">
        <section class="py-5">
            <div class="container p-0">
                <div class="row">
                    <div class="col-lg-3 order-2 order-lg-1">
                        @include('www.account.sidebar')
                    </div>
                    <div class="col-lg-9 order-1 order-lg-2 mb-5 mb-lg-0">
                        <form id="ajax-form">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="name">Current password</label>
                                    <input type="password" class="form-control" name="current_password">
                                </div>
                                <div class="col-12">
                                    <label for="phone">New password</label>
                                    <input type="password" class="form-control" name="password" id="password">
                                </div>
                                <div class="col-12">
                                    <label for="email">Confirm password</label>
                                    <input type="password" class="form-control" name="confirm_password">
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary rounded-pill py-3 px-5" type="submit">Save</button>
                                </div>
                                <div class="col-12">
                                    <div class="ajax-message"></div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('script')
    <script>
        $("#ajax-form").validate({
            rules: {
                current_password: {
                    required: true,
                },
                password: {
                    required: true,
                    minlength: 8
                },
                confirm_password: {
                    required: true,
                    minlength: 8,
                    equalTo: "#password"
                },
            },
            messages: {
                current_password: {
                    required: "Please enter current password",
                },
                password: {
                    required: "Please enter new password",
                    minlength: "Password must be at least 8 characters long",
                },
                confirm_password: {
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

                $.ajax({
                    url: "{{ route('www.change-password') }}",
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
