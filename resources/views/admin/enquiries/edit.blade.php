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
                                EID: {{ $enquiry->request_no }}
                            </h5>
                            <div class="row gy-2">
                                <div class="col-12">
                                    <b>Name: </b>{{ $enquiry->user->name }}
                                </div>
                                <div class="col-12">
                                    <b>Phone:</b> <a
                                        href="tel:{{ $enquiry->user->phone_code . $enquiry->user->phone }}">{{ $enquiry->user->phone_code . ' ' . $enquiry->user->phone }}</a>
                                </div>
                                @empty(!$enquiry->user->email)
                                    <div class="col-12">
                                        <b>Email: </b> <a
                                            href="mailto:{{ $enquiry->user->email }}">{{ $enquiry->user->email }}</a>
                                    </div>
                                @endempty
                                <div class="col-12">
                                    <label class="form-label">Subject</label>
                                    <input type="text" class="form-control" name="subject"
                                        value="{{ $enquiry->subject }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message</label>
                                    <textarea id="textarea" class="form-control" name="message" placeholder="Message" rows="3">{{ $enquiry->message }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty(!$enquiry->product)
                        @php
                            $product = $enquiry->product;
                        @endphp
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Property Details
                                </h5>
                                <div>
                                    <h1 class="display-5 fw-semi-bold text-uppercase">{{ $product->name }}</h1>
                                    <p class="display-7 my-3 fw-normal ls-3 text-uppercase"> {{ $product->article_no }} |
                                        Service By:
                                        <b>{{ $product->brand->name }}</b>
                                    </p>
                                    <p class="display-6 fw-normal ls-3 text-uppercase">Rs.
                                        {{ $product->mrp . ' - Rs. ' . $product->price }}
                                    </p>
                                    <div class="row gy-3">
                                        <div class="col-12" style="font-size:12px;">{{ $product->tag_line }}
                                        </div>
                                        @if ($product->types->count())
                                            <div class="col-12 ">
                                                <div class="light-red text-uppercase fw-bold fs--1">Insights Building</div>
                                            </div>
                                            @foreach ($product->types as $type)
                                                <div class="col-12 ">
                                                    <div class="text-uppercase fw-normal fs--1"><i
                                                            class="icon-check-circle  text-primary"></i>
                                                        {{ $type->name }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                        @if ($product->tags->count())
                                            <div class="col-12 ">
                                                <div class="light-red text-uppercase fw-bold fs--1">Amenities</div>
                                            </div>
                                            @foreach ($product->tags as $tag)
                                                <div class="col-12 ">
                                                    <div class="text-uppercase fw-normal fs--1"><i
                                                            class="icon-check-circle text-primary"></i>
                                                        {{ $tag->name }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif

                                        @empty(!strip_tags($product->description))
                                            <div class="col-12 border-top pt-4 mt-4">
                                                <p>Property Overview</p>
                                                {!! $product->description !!}
                                            </div>
                                        @endempty
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endempty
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
                                        <option value="Unassigned"
                                            {{ $enquiry->status == 'Unassigned' ? 'selected' : '' }}>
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
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Type
                                </h5>
                                <div>
                                    <select name="type" class="form-control">
                                        <option value="Contact Us"
                                            {{ $enquiry->status == 'Contact Us' ? 'selected' : '' }}>
                                            Contact Us
                                        </option>
                                        <option value="Facebook Ads"
                                            {{ $enquiry->type == 'Facebook Ads' ? 'selected' : '' }}>
                                            Facebook Ads</option>
                                        <option value="Google Ads" {{ $enquiry->type == 'Google Ads' ? 'selected' : '' }}>
                                            Google Ads</option>
                                        <option value="Product" {{ $enquiry->type == 'Product' ? 'selected' : '' }}>
                                            Product</option>
                                        <option value="Product" {{ $enquiry->type == 'Product' ? 'selected' : '' }}>
                                            Collection</option>
                                        <option value="Collection" {{ $enquiry->type == 'Collection' ? 'selected' : '' }}>
                                            Product</option>
                                        <option value="Career" {{ $enquiry->type == 'Career' ? 'selected' : '' }}>
                                            Career</option>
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
