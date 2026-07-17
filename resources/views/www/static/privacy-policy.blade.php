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
    <!-- ABOUT US SECTION -->
    <div class="space pt-5 mt-3 pb-5" id="about-sec">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Privacy Policy</h1>

                    <p>At Choose A Taxi, we prioritize the privacy and security of our users. This Privacy Policy outlines
                        the information we collect, how it is used, and the measures we take to safeguard your personal
                        data. By using our services, you consent to the practices described in this policy.</p>

                    <p>We collect basic user information, such as name, contact details, and location, to facilitate the
                        booking process and enhance your overall experience. This information is securely stored and used
                        solely for service-related purposes. We do not share, sell, or disclose your personal data to third
                        parties without your explicit consent.</p>

                    <p>Our website and app may use cookies to improve functionality and personalize your experience. These
                        cookies do not contain personally identifiable information and can be managed through your browser
                        settings. We also employ industry-standard security protocols to protect against unauthorized
                        access, ensuring the confidentiality of your data.</p>

                    <p>Choose A Taxi reserves the right to update this Privacy Policy as needed. Users will be notified of
                        any significant changes. For queries or concerns regarding your privacy, please contact our support
                        team.</p>


                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
@endpush
