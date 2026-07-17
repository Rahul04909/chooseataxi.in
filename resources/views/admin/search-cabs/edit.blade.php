@extends('admin.layouts.app', [
    'title' => 'Edit ' . $tnm,
    'header' => true,
    'aside' => true,
])

@section('content')
    <main id="main" class="main">
        <form class="section dashboard" id="ajax-form">
            <div class="row">
                @include('admin.components.title-bar', [
                    'name' => 'Edit ' . $tnm,
                    'routeName' => $rnm,
                    'submit' => true,
                ])
                @stack('title-bar-form')
                <div class="col-12 col-sm-8">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                SEARCHID: {{ $enquiry->request_no }}
                            </h5>
                            <div class="row gy-2">
                                <div class="col-4">
                                    <b>Name: </b>{{ $enquiry->user->name }}
                                </div>
                                <div class="col-4">
                                    <b>Phone:</b> <a
                                        href="tel:{{ $enquiry->user->phone_code . $enquiry->user->phone }}">{{ $enquiry->user->phone_code . ' ' . $enquiry->user->phone }}</a>
                                </div>
                                @empty(!$enquiry->user->email)
                                    <div class="col-4">
                                        <b>Email: </b> <a
                                            href="mailto:{{ $enquiry->user->email }}">{{ $enquiry->user->email }}</a>
                                    </div>
                                @endempty

                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-12 col-sm-4">
                    <div class="position-sticky" style="top:11%;">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Status
                                </h5>
                                <div>
                                    <select name="status" class="form-control">
                                        <option value="Unassigned" {{ $enquiry->status == 'Unassigned' ? 'selected' : '' }}>
                                            Unassigned
                                        </option>
                                        <option value="Work in progress"
                                            {{ $enquiry->status == 'Work in progress' ? 'selected' : '' }}>
                                            Work in progress</option>
                                        <option value="Resolved" {{ $enquiry->status == 'Resolved' ? 'selected' : '' }}>
                                            Resolved</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        @if (Route::has($rnm . '.media'))
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Image</div>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    @if ($enquiry->getImage('image', 'x200'))
                                        <div class="mt-3 position-relative">
                                            <button type="button"
                                                class="ml-1 btn btn-sm btn-danger shadow-sm position-absolute end-0 destroy-media"
                                                data-id="{{ $enquiry->id }}" data-media="image"><i
                                                    class="bi bi-trash"></i></button>
                                            <img class="img-account-profile img-fluid mb-2"
                                                src="{{ $enquiry->getImage('image', 'x200') }}" alt="">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="col-12">
                                @include('www.products.search', ['date' => true])
                            </div>
                            <div class="col-lg-12 order-1 order-lg-2 mb-5 mb-lg-0">
                                <div class="row justify-content-center align-items-center gy-3" id="ajax-data">
                                    @include('www.products.pagination')
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subject</label>
                                <input type="text" class="form-control" name="subject" value="{{ $enquiry->subject }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message</label>
                                <textarea id="textarea" class="form-control" name="message" placeholder="Message" rows="3">{{ $enquiry->message }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>
@endsection

@push('script')
    @stack('media-script')
    @stack('text-area')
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
                type: {
                    required: true,
                },
                status: {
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
                type: "*Please select a type",
                status: "*Please select status",
            },
            submitHandler: function(form) {

                $(this).find('[type=submit]').attr('disabled', '');

                let formdata = new FormData(form);

                formdata.append("id", {{ $enquiry->id }});
                @stack('get-text-area')

                @stack('call-ajax')
                return false;
            }
        });
    </script>
@endpush
