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
    <div class="space pt-5 mt-3 pb-5" id="about-sec">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Terms and Conditions</h1>

                    <p>Welcome to our website. If you continue to browse and use this website, you are agreeing to comply
                        with and be bound by the following terms and conditions of use:</p>

                    <ol>
                        <li>This website's content is for general information and use only. It is subject to change without
                            notice.</li>
                        <li>Your use of any information or materials on this website is entirely at your own risk, for which
                            we shall not be liable.</li>
                        <li>This website contains material which is owned by or licensed to us. This material includes, but
                            is not limited to, the design, layout, look, appearance, and graphics.</li>
                        <li>Unauthorized use of this website may give rise to a claim for damages and/or be a criminal
                            offense.</li>
                        <li>From time to time, this website may also include links to other websites. These links are
                            provided for your convenience to provide further information. They do not signify that we
                            endorse the website(s).</li>
                    </ol>

                    <p>By using this website, you agree to the terms and conditions outlined above.</p>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
@endpush
