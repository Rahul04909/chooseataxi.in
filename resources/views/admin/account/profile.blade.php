@extends('admin.layouts.app', [
    'title' => 'My profile',
    'header' => true,
    'aside' => true,
])
@section('content')
    <main id="main" class="main">
        <form class="section dashboard" id="ajax-form">
            <div class="row">
                @include('admin.components.title-bar', [
                    'name' => 'My profile',
                    'routeName' => 'profile',
                ])
                @stack('title-bar-form')
                <div class="col-12 col-sm-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="row gy-2">
                                <div class="col-12">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" value="{{ $user->name }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Phone</label>
                                    <input type="number" class="form-control" name="phone" value="{{ $user->phone }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="{{ $user->email }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">Image <button type="submit"
                                    class="float-end btn btn-primary btn-sm">Submit</button></div>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            @if ($user->getImage('image', 'x200'))
                                <div class="mt-3 position-relative">
                                    <img class="img-account-profile img-fluid mb-2"
                                        src="{{ $user->getImage('image', 'x200') }}" alt="">
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Show in app booking
                            </h5>
                            <div>
                                <select name="show_in_app" class="form-control">
                                    <option value="No" {{ $user->show_in_app == 'No' ? 'selected' : '' }}>No
                                    </option>
                                    <option value="Yes" {{ $user->show_in_app == 'Yes' ? 'selected' : '' }}>
                                        Yes</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Set Rates
                            </h5>
                            <div class="row gy-2">
                                <div class="col-12">
                                    <label class="form-label">Fixed</label>
                                    <input type="number" class="form-control" name="fixed"
                                        value="{{ config('rates.fixed') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Normal</label>
                                    <input type="number" class="form-control" name="normal"
                                        value="{{ config('rates.normal') }}">
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>
@endsection

@push('script')
    <script>
        $("#ajax-form").validate({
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
                name: "*Please enter name",
                email: {
                    required: "Please registered email id",
                    email: "Please enter valid email id",
                },
                phone: "Please enter phone number",
            },
            submitHandler: function(form) {

                $(this).find('[type=submit]').attr('disabled', '');

                let formdata = new FormData(form);

                $.ajax({
                    url: "{{ route('profile') }}",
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
