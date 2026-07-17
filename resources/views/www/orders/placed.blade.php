@extends('www.layouts.app', [
    'title' => $order->meta_title,
    'keywords' => $order->keywords_description,
    'description' => $order->meta_description,
    'image' => $order->image,
    'header' => true,
    'footer' => true,
])
@section('content')
    <section class="p-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="jumbotrom text-center">
                        <img src="{{ config('company.app.order_placed') }}" alt="Order Placed">
                        <h2>YOUR BOOKING HAS BEEN RECEIVED</h2>
                        @if ($order->payment_mode != 'Pay Later')
                            <h6>Thank you for your payment, it's processing</h6>
                        @endif
                        <p>You will receive an booking confirmation email with details of your booking and a link to get
                            status.</p>

                    </div>
                    @include('www.orders.card', ['details' => true])
                    <center>
                        <div class="btn-group my-3">
                            <a href="{{ route('www.orders.show', $order->order_no) }}" class="btn btn-lg btn-warning">View
                                booking details</a>
                        </div>
                    </center>
                </div>
            </div>

        </div>
    </section>
@endsection

@push('script')
    <script src="https://cdn.socket.io/4.7.0/socket.io.min.js"></script>
    <script>
        // try {
        //     let socket = io('https://socket.chooseataxi.in/order', {
        //         auth: {
        //             token: '{{ session('token') }}'
        //         }
        //     });

        //     socket.on('connect', () => {
        //         console.log('✅ Connected successfully!', 'success');
        //         socket.emit('order:create:web', {
        //             order_id: res.data.order.id
        //         });
        //     });

        //     socket.on('disconnect', () => {
        //         console.log('❌ Disconnected', 'error');
        //     });

        //     socket.on('connect_error', (error) => {
        //         console.log('❌ Connection error: ' + error.message, 'error');
        //     });

        //     socket.on('error', (data) => {
        //         console.log('❌ Server error: ' + JSON.stringify(data), 'error');
        //     });

        //     {{-- socket.on('booking:new', (data) => {
        //     console.log('🚗 Booking new: ' + JSON.stringify(data), 'success');
        //     });

        //     socket.on('booking:created', (data) => {
        //     console.log('🚗 Booking created: ' + JSON.stringify(data), 'success');
        //     }); --}}

        // } catch (error) {
        //     console.log('❌ Error connecting: ' + error.message, 'error');
        // }
    </script>
@endpush
