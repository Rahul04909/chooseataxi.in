<!-- Booking Start -->
<div class="container-fluid bg-secondary booking mt-5 wow fadeInUp" id="lead-form" data-wow-delay="0.1s">
    <div class="container">
        <div class="row gx-5">
            <div class="col-lg-6 py-5">
                <div class="py-5">
                    <h1 class="text-white mb-4">
                        WHY STARMAX ?
                    </h1>
                    <p class="text-white">
                        <i class="fa fa-certificate text-primary flex-shrink-0 me-2"></i> MAKE IN INDIA- BEST QUALITY
                        PRODUCTS UNDER THE MISSION MAKE IN INDIA
                    </p>
                    <p class="text-white">
                        <i class="fa fa-certificate text-primary flex-shrink-0 me-2"></i> BEST QUALITY PRODUCTS- All
                        products are certified and manufactured as per ASTM standards.
                    </p>
                    <p class="text-white">
                        <i class="fa fa-certificate text-primary flex-shrink-0 me-2"></i> HIGHEST SATISFACTION We assure
                        the customers for 100% statisfaction in terms of price and
                        quality
                    </p>
                    <p class="text-white">
                        <i class="fa fa-certificate text-primary flex-shrink-0 me-2"></i> BEST BUSINESS STANDARDS- we
                        have the mission of providings the products in best business
                        standards i.e.
                    </p>

                </div>
            </div>
            <div class="col-lg-6">
                <div class="bg-primary h-100 d-flex flex-column justify-content-center p-2 px-3 p-sm-5 wow zoomIn"
                    data-wow-delay="0.6s">
                    <h1 class="text-white mb-4 text-center">Free! Get A Quote</h1>
                    <form id="ajax-form-quote">
                        <div class="row g-3">
                            <div class="col-12">
                                <input type="text" class="form-control border-0" name="name"
                                    placeholder="Your Name" style="height: 55px" />
                            </div>
                            <div class="col-12">
                                <input type="tel" class="form-control border-0" name="phone"
                                    placeholder="Your Phone" style="height: 55px" />
                            </div>

                            <div class="col-12">
                                <button class="btn btn-secondary w-100 py-3" type="submit">
                                    Book Now
                                </button>
                            </div>
                            <div class="col-12">
                                <div class="ajax-message"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Booking End -->

@push('sub-script')
    <script>
        $("#ajax-form-quote").validate({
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

                @isset($product)
                    formdata.append("item_id", {{ $product->id }});
                    formdata.append("subject", '{{ $product->name }}');
                    formdata.append("type", 'Product');
                @endisset
                @isset($collection)
                    formdata.append("item_id", {{ $collection->id }});
                    formdata.append("subject", '{{ $collection->name }}');
                    formdata.append("type", 'Collection');
                @endisset
                @isset($blog)
                    formdata.append("item_id", {{ $blog->id }});
                    formdata.append("subject", '{{ $blog->name }}');
                    formdata.append("type", 'Blog');
                @endisset
                @isset($page)
                    formdata.append("item_id", {{ $page->id }});
                    formdata.append("subject", '{{ $page->name }}');
                    formdata.append("type", 'Page');
                @endisset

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
@endpush
