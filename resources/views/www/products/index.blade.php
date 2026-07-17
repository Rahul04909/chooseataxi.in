@extends('www.layouts.app', [
    'title' => @$page->meta_title,
    'keywords' => @$page->meta_keywords,
    'description' => @$page->meta_description,
    'image' => $page ? @$page->getImage('image', 'x800') : '',
    'header' => true,
    'footer' => @$tourPackage ? ($tourPackage->topIds->count() ? false : true) : true,
])
@section('content')
    @isset($tourPackage)
        @include('www.layouts.booking', [
            'image' => $tourPackage->getImage('image', 'x800'),
            'heading' => $tourPackage->name,
            'tagLine' => $tourPackage->tag_line,
        ])
    @endisset
    @include('www.products.container', [
        'conTitle' => @$page->meta_title,
        'conRoute' => route('www.products.index'),
    ])
    @isset($tourPackage)
        <div class="container mt-3">
            <div class="row">
                <div class="col-12">
                    <div class="jbs-content">
                        <h1>{{ $tourPackage->name }}</h1>
                        @if ($tourPackage->id > 20546)
                        @else
                            {{-- <h1>Book a {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} Cab on ChooseATaxi</h1> --}}
                        @endif


                        @if (strip_tags($tourPackage->description))
                            {!! $tourPackage->description !!}
                        @else
                            <p>{{ $tourPackage->drop }} is a beautiful place in India that's perfect for a fun trip with family
                                and
                                friends.
                                If you're starting from {{ $tourPackage->pickup }}, you have lots of ways to reach
                                {{ $tourPackage->drop }}, like taking a cab or
                                using public transportation. <br>

                                Taking a cab from {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} is great because you
                                get to
                                enjoy the beautiful views
                                along the way. You can even book a cab from {{ $tourPackage->pickup }} airport to
                                {{ $tourPackage->drop }} for a smooth ride.
                                Booking is easy and affordable, especially with services like ChooseATaxi where you can do
                                it online.</p>
                            <h2 class="fs-5">Distance Covered by {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} Cab
                            </h2>
                            <p>The car journey from {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} spans approximately
                                518
                                km, though the distance may vary
                                based on the chosen route. The duration of the trip is influenced by factors like driving
                                speed and any stops made along the way. Along the journey, there are several rest stops
                                available where travelers can take breaks and freshen up before continuing their drive.</p>
                            <h2 class="fs-5">{{ $tourPackage->pickup }} to {{ $tourPackage->drop }} Cab Fare</h2>
                            <p>You'll find a variety of car rental services offering {{ $tourPackage->pickup }} to
                                {{ $tourPackage->drop }} cab options. Booking
                                through ChooseATaxi can land you exciting discounts and deals. For a one-way journey,
                                {{ $tourPackage->pickup }}
                                to {{ $tourPackage->drop }} taxi fares typically start from INR 4910. However, charges for
                                outstation cabs may
                                vary based on factors such as travel date, time, and the type of vehicle chosen for your
                                {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} trip. Additionally, ChooseATaxi also
                                facilitates bookings for a return trip,
                                allowing you to easily reserve a {{ $tourPackage->drop }} to {{ $tourPackage->pickup }} cab as
                                well.</p>
                            <h2 class="fs-5">{{ $tourPackage->pickup }} to {{ $tourPackage->drop }} Car Rental Services</h2>
                            <p>Cab services from {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} are available
                                year-round,
                                offering customizable tour
                                packages to suit your preferences. Alongside cabs, you can explore taxi bookings at varying
                                price points to find the best fit for your budget. ChooseATaxi stands out as a trusted car
                                rental service, providing a seamless journey with a range of options. <br>

                                You can choose from hatchbacks, sedans, or SUVs based on your needs, with various car models
                                like Swift Dzire, Ertiga, and Innova listed on ChooseATaxi. Each cab's rating and driver
                                profile are also available for your review before booking, ensuring a comfortable and
                                reliable travel experience. All drivers listed on the ChooseATaxi platform are polite,
                                well-trained, and committed to ensuring a smooth journey for every traveler.</p>
                            <h2 class="fs-5">Choose ChooseATaxi's Top-Rated Cab Services from {{ $tourPackage->pickup }} to
                                {{ $tourPackage->drop }} </h2>
                            <p>If you're looking for the best {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} car
                                rental
                                with a driver, ChooseATaxi has got
                                you covered. We are a top-rated and affordable car rental company, offering chauffeur-driven
                                cabs for travelers seeking a comfortable road travel experience. Whether you're planning an
                                adventure trip, a yoga retreat, traveling with family, partners, or solo, booking a cab with
                                ChooseATaxi ensures a smooth and enjoyable journey. Here are the key advantages of choosing
                                our {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} cab services:</p>
                            <ul>
                                <li><b>All-inclusive Fare:</b> ChooseATaxi follows an all-inclusive pricing system, covering
                                    driver
                                    allowance, state and toll taxes, and GST. We do not add any hidden or extra charges to
                                    your bill, ensuring transparency and clarity.</li>
                                <li><b>24/7 Customer Support:</b> Our taxi service is available 24/7, allowing you to book a
                                    ride
                                    easily whenever you require. With a presence in over 2000 cities across India, we offer
                                    extensive coverage, accessibility, and seamless transportation services.</li>
                                <li><b>Flexible Itineraries:</b> ChooseATaxi accommodates flexible itineraries, welcoming
                                    multiple
                                    stops or short detours to explore hidden gems along the {{ $tourPackage->pickup }} to
                                    {{ $tourPackage->drop }} route. You can
                                    make stops at famous restaurants for meals or scenic spots for photography.</li>
                                <li><b>Transparent Billing:</b> We maintain a transparent billing process, where customers pay
                                    only
                                    the trip fare, including tolls and driver charges, without any hidden or additional
                                    amounts in the bill. What you see is what you pay.</li>
                                <li><b>Expert Chauffeurs:</b> Our chauffeurs are skilled drivers with expertise in local
                                    culture,
                                    language, and destinations. They can take you to hidden gems, assist with shopping or
                                    local interactions, and act as tour guides throughout the journey, enhancing your
                                    overall experience.</li>
                            </ul>
                            <h2 class="fs-5">Online Cab Booking with ChooseATaxi</h2>
                            <p>To book your cab, head over to ChooseATaxi's official travel portal and fill in all the
                                necessary details, including your destination and departure date. You'll then see a list of
                                available {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} cabs for your journey.
                                ChooseATaxi offers options for both one-way
                                and round trips, providing flexibility to travelers. For a hassle-free booking experience,
                                you can also reach out to ChooseATaxi's customer service.<br>

                                In light of the Covid-19 situation, strict safety protocols are in place. All cabs are
                                thoroughly sanitized, and both drivers and passengers must wear masks as per regulations.
                                Cabs that adhere to these guidelines receive the 'MySafety Promise' certification, ensuring
                                peace of mind for travelers.<br>

                                Booking a {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} cab is straightforward on
                                ChooseATaxi's official portal. Simply
                                log in, provide your details, and browse available car options at different prices. Select
                                your preferred ride for your travel date, and enjoy a smooth journey with confidence in
                                safety measures.</p>
                            <hr>
                            <h2 class="fs-5">
                                {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} Cab Booking on ChooseATaxi
                            </h2>
                            <hr>
                            <h2 class="fs-5">Booking {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} cabs with
                                ChooseATaxi</h2>
                            <p>Experience a comfortable road trip from {{ $tourPackage->pickup }} to {{ $tourPackage->drop }}
                                with
                                ChooseATaxi's reliable taxi
                                rental service. Our platform offers a variety of vehicles and expert drivers, all at
                                affordable rates. Choose the vehicle that suits your needs and enjoy a hassle-free journey
                                to {{ $tourPackage->drop }} with us.</p>
                            <h2 class="fs-5">Type of {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} taxis we provide
                            </h2>
                            <p>
                                When you book {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} cabs through ChooseATaxi,
                                you
                                can select from a range of
                                vehicles including 4-seater sedans, hatchbacks, and 6-seater SUVs like Amaze, Swift, Xylo,
                                or similar models. Depending on your luggage, you can choose the most suitable option: a
                                hatchback for 2 bags, a sedan for up to 3 bags, or an SUV for up to 6 bags. <br>

                                All our cabs are air-conditioned and undergo regular sanitization for your safety and
                                comfort during the journey.
                            </p>
                            <h2 class="fs-5">Why take a road trip on a {{ $tourPackage->pickup }} to
                                {{ $tourPackage->drop }}
                                cab</h2>
                            <p>Our {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} taxi service is designed to make
                                your
                                journey enjoyable, allowing you to
                                stop at the best eating and sightseeing destinations along the way. The most popular route
                                for this trip is via National Highway and the {{ $tourPackage->drop }} Highway, offering
                                stunning
                                views on
                                travel time.</p>
                            <ul>
                                <li>Food en-route</li>
                            </ul>
                            <p>When you book our {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} cabs, make sure to
                                plan
                                your journey with stops at Tourist
                                Dhaba for delicious meals.</p>
                            <ul>
                                <li>Attractions en-route</li>
                            </ul>
                            <p>Between {{ $tourPackage->pickup }} and {{ $tourPackage->drop }}, there are numerous attractions
                                worth exploring. Don't miss out on
                                visiting tourist places, two must-visit hotspots that you can conveniently enjoy with our
                                {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} taxis.</p>
                            <h2 class="fs-5">Best things to do in {{ $tourPackage->drop }} with our
                                {{ $tourPackage->pickup }}
                                to
                                {{ $tourPackage->drop }} cab service</h2>
                            <ul>
                                <li>Attractions</li>
                            </ul>
                            <p>Upon reaching {{ $tourPackage->drop }} with our {{ $tourPackage->pickup }} to
                                {{ $tourPackage->drop }} cabs, make sure to explore the enchanting
                                attractions the city has to offer.</p>
                            <ul>
                                <li>Why Us?</li>
                            </ul>
                            <p>We not only provide comfortable cab rides from {{ $tourPackage->pickup }} to
                                {{ $tourPackage->drop }} but also ensure fair pricing.
                                You can conveniently cancel your {{ $tourPackage->pickup }} to {{ $tourPackage->drop }} cab
                                booking up to 6 hours before the
                                scheduled departure time.</p>
                        @endif
                    </div>
                </div>
                <div class="col-12">
                    @include('www.packages.routes', ['package' => $tourPackage])
                </div>
            </div>
        </div>
        @if ($tourPackage->topIds->count())
            @include('www.layouts.footer', ['footerPackages' => $tourPackage->topIds])
        @endif
    @endisset
@endsection

@push('script')
@endpush
