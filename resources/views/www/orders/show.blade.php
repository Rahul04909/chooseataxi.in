@extends('www.layouts.app', [
    'title' => $order->order_no,
    'keywords' => $order->keywords_description,
    'description' => $order->meta_description,
    'image' => $order->image,
    'header' => true,
    'footer' => true,
])
@section('content')
    {{-- @include('www.layouts.hero', ['title' => $order->order_no]) --}}
    <div class="container">
        <section class="py-5">
            <div class="container p-0">
                <div class="row">
                    <div class="col-lg-3 order-2 order-lg-1">
                        @include('www.account.sidebar')
                    </div>
                    <div class="col-lg-9 order-1 order-lg-2 mb-5 mb-lg-0">
                        <div class="row g-5 justify-content-center">
                            <div class="col-12" id="ajax-data">
                                @include('www.orders.card', ['details' => true])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
