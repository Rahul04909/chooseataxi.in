@push('sub-script')
    {{-- <script>
        $("#ajax-form-enquiry").validate({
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
    </script> --}}
@endpush
