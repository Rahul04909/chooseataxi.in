@extends('www.layouts.app', [
    'title' => @$page->meta_title,
    'keywords' => @$page->meta_keywords,
    'description' => @$page->meta_description,
    'image' => $page ? @$page->getImage('image', 'x800') : '',
    'header' => true,
    'footer' => true,
])
@section('content')
    @include('www.layouts.hero', ['title' => @$page->name])
    @if ($packages->count())
        <div class="container my-3">
            <div class="row" id="ajax-data">
                @include('www.packages.pagination')
            </div>
        </div><!-- end of .container-->
    @else
        <div class="container-xxl py-6 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <i class="bi bi-exclamation-triangle display-1 text-primary"></i>
                        <h1 class="display-1">Sorry!</h1>
                        <h1 class="mb-4">Blog not found</h1>
                        <p class="mb-4">We’re sorry, There is no one blog for booking! Maybe go
                            to
                            our home page or try to use a search?</p>
                        <a class="btn btn-primary rounded-pill py-3 px-5" href="{{ route('www.home') }}">Go Back To Home</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('script')
    <script>
        $(document).on('click', '.pagination a', function(event) {
            event.preventDefault();
            page = $(this).attr('href').split('page=')[1];
            fetch_data();
        });
        $('[name="search"]').on('keyup', function() {
            page = '';
            fetch_data();
        });

        function getParams() {
            var inputs = {};

            search = $("[name=search]").val();

            if (typeof(page) !== "undefined")
                inputs.page = page;

            if (typeof(search) !== "undefined") {
                if (search != "")
                    inputs.search = search;
            }

            var params = [];

            for (var key in inputs) {
                if (inputs.hasOwnProperty(key)) {
                    params.push(key + "=" + encodeURIComponent(inputs[key]));
                }
            }

            if (params.length)
                return '?' + params.join("&");
            else
                return '';
        }

        function fetch_data() {
            let url = "{{ route('www.packages.index') }}" + getParams();
            var obj = {
                Title: "{{ @$page->meta_title }}",
                Url: url
            };

            history.pushState(obj, obj.Title, obj.Url);

            $.ajax({
                url: url,
                type: 'get',
                success: function(res) {
                    $('#ajax-data').html(res);
                }
            });
        }
    </script>
@endpush
