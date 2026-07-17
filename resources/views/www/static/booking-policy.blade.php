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
                    <h1>Booking Policy</h1>

                    <p>At Choose A Taxi, we strive to provide a seamless and transparent booking experience for our valued
                        customers. To ensure a smooth ride, we have established a straightforward booking policy that
                        prioritizes convenience, fairness, and clarity.</p>

                    <p>Booking a taxi with us is easy and can be done through our user-friendly website, dedicated mobile
                        app, or a simple phone call. We value punctuality, and our drivers are committed to arriving
                        promptly at the designated pick-up location. Our pricing is fair and transparent, with no hidden
                        fees, allowing you to know the cost of your ride upfront. We also prioritize safety, with a fleet of
                        well-maintained vehicles equipped with the latest safety features, and our drivers undergo regular
                        training and background checks.</p>

                    <p>For more details on our booking policy or any inquiries, feel free to contact our customer support.
                        Thank you for choosing Choose A Taxi for your transportation needs!</p>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
@endpush
