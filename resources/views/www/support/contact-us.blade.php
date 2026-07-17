@extends('www.layouts.app', [
    'title' => @$page->meta_title,
    'keywords' => @$page->meta_keywords,
    'description' => @$page->meta_description,
    'image' => $page ? @$page->getImage('image', 'x800') : '',
    'header' => true,
    'footer' => true,
])
@push('style')
    <style>
        #lead-form {
            display: none;
        }
    </style>
@endpush
@section('content')
    <div class="form-section-flowbase">
        <div class="container">
            <div class="title-wrap text-center">
                <h1 class="form-heading mb-0">Contact Us</h1>
                <p class="form-paragraph">
                    Fill up the form and our Team will get back to you
                    within 24 hours.
                </p>
            </div>
            <div class="form-block-flowbase">
                <div class="w-layout-grid form-grid">
                    <div class="block">
                        <div>
                            <h4 class="h2-white mb-1 text-white">
                                Contact Information
                            </h4>
                            <p class="paragraph-form text-white">
                                Fill up the form and our Team will get back
                                to you within 24 hours.
                            </p>
                        </div>
                        <div class="contact-detail-wrap">
                            <a href="tel:8058602516" class="contact-detail w-inline-block">
                                <i class="fa-solid fa-phone-volume"></i>
                                <div>8058602516</div>
                            </a>
                            <a href="mailto:info@chooseataxi.in" class="contact-detail w-inline-block">
                                <i class="fa-solid fa-envelopes"></i>
                                <div>info@chooseataxi.in</div>
                            </a>
                            <a class="contact-detail w-inline-block">
                                <i class="fa-solid fa-location-dot"></i>
                                <div>
                                    40, Ashok Vihar Phase-3 Ext.
                                    Gurgaon-122001
                                </div>
                            </a>
                        </div>
                        <div class="social-wrap">
                            <a href="#" target="_blank" class="social-circle-small w-inline-block">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" target="_blank" class="social-circle-small w-inline-block">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" target="_blank" class="social-circle-small w-inline-block">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" target="_blank" class="social-circle-small w-inline-block">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>

                    <div class="form-content">
                        <div class="form-block w-form">
                            <form name="email-form" id="ajax-form">
                                <div class="w-layout-grid input-grid">
                                    <div class="field-wrap">
                                        <label for="Name" class="detail-dark">Your Name</label>
                                        <input type="text" class="text-field w-input" name="name"
                                            placeholder="Enter Name" />
                                    </div>
                                    <div class="field-wrap">
                                        <label for="Email" class="detail-dark">Email</label>
                                        <input type="email" class="text-field w-input" name="email"
                                            placeholder="Enter Email" />
                                    </div>
                                    <div class="field-wrap">
                                        <label for="Email" class="detail-dark">Mobile No.</label>
                                        <input type="number" class="text-field w-input" name="phone"
                                            placeholder="Enter Mobile No." />
                                    </div>
                                </div>
                                <div class="field-wrap mt-3">
                                    <label for="Message" class="detail-dark">Message</label>
                                    <input type="text" class="text-field w-input" name="message"
                                        placeholder="Write your message.." />
                                </div>

                                <button type="submit" name="search_btn" class="as-btn small-btn d-block mt-3"
                                    style="color: #fff !important">
                                    Submit
                                    <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
                                </button>
                                <div class="field-wrap mt-3">
                                    <div class="ajax-message"></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
                subject: {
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
                subject: "Please enter subject",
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
