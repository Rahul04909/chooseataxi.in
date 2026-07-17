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

                    <h2>Refund Policy</h2>

                    <p>At Choose A Taxi, we understand the importance of transparency and customer satisfaction. Our refund
                        policy is designed to ensure fairness and clarity in all transactions, reflecting our commitment to
                        providing a reliable and trustworthy service.</p>
                    <p><b>Once the refund is approved, amount will be credited to the original payment method within 7 or 10
                            working days.</b></p>
                    <p>If, for any reason, you need to cancel your reservation or encounter an issue with our service, our
                        refund policy is as follows: Full refunds will be provided for cancellations made at least 7 or 10
                        working days
                        before the scheduled pick-up time. Cancellations made within 7 or 10 working days of the scheduled
                        pick-up time
                        may be subject to a cancellation fee. In the event of any service-related issues, please contact our
                        customer support team promptly, and we will work diligently to address and resolve the matter.</p>

                    <p>Choose A Taxi values your trust, and our refund policy aims to uphold the highest standards of
                        customer service. Your satisfaction is our priority, and we appreciate the opportunity to serve you
                        with integrity and fairness.</p>

                </div>
            </div>
        </div>
    </div>
@endsection
