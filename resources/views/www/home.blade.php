@extends('www.layouts.app', [
    'title' => @$page->meta_title,
    'keywords' => @$page->meta_keywords,
    'description' => @$page->meta_description,
    'image' => $page ? @$page->getImage('image', 'x800') : '',
    'header' => true,
    'footer' => true,
])
@section('content')
    @include('www.layouts.booking')
    <section class="bg-smoke space ptb-50" id="about-sec">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-40 mb-xl-0">
                    <div class="img-box4 style2">
                        <div class="img1">
                            <img src="{{ asset('www') }}/img/normal/about_6_1.jpg" alt="About" />
                        </div>
                        <div class="img2">
                            <img src="{{ asset('www') }}/images/1680001900about_1_2.jpg" alt="Choose A Taxi" />
                        </div>
                        <div class="as-experience">
                            <h3 class="experience-year">
                                <span class="counter-number">10</span>+
                            </h3>
                            <p class="experience-text">Years Experience</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ps-xxl-4 ms-xxl-3">
                        <div class="title-area mb-35">
                            <span class="sub-title">More About Us</span>
                            <h2 class="sec-title text-capitalize">
                                Welcome to "Choose A Taxi"
                            </h2>
                        </div>
                        <p class="mt-n2 mb-30 text-justify">
                            We pride ourselves on providing convenient and reliable online cab booking services in India.
                            "Choose A Taxi" is offering One Way Trips, Round trips, Airport transfer, Local city, and Hourly
                            basis. Booking your ride with Choose A Taxi is simple and quick.
                            <br>
                            <br>
                            We specialize in providing seamless online cab booking services designed to meet all your travel
                            needs. Whether you're planning a one-way trip, a round trip, an airport transfer, or exploring
                            local attractions, we ensure a stress-free journey with our dedicated services.
                        </p>
                        <div class="about-feature-wrap">
                            <div class="about-feature">
                                <div class="about-feature_icon">
                                    <img src="{{ asset('www') }}/img/icon/about-feature_1.svg" alt="Icon" />
                                </div>
                                <div class="media-body">
                                    <h3 class="about-feature_title">
                                        Discover the Choose A Taxi Difference
                                    </h3>
                                    <p class="about-feature_text text-justify">
                                        Join our satisfied customers who trust
                                        us for transparent pricing, verified drivers, and exceptional customer service.
                                    </p>
                                </div>
                            </div>
                            <div class="about-feature">
                                <div class="about-feature_icon">
                                    <img src="{{ asset('www') }}/img/icon/about-feature_2.svg" alt="Icon" />
                                </div>
                                <div class="media-body">
                                    <h3 class="about-feature_title">
                                        Long Distance Trip
                                    </h3>
                                    <p class="about-feature_text text-justify">
                                        Where every mile feels like a
                                        seamless adventure on the road to
                                        excellence.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('www.static.about-us') }}" class="as-btn">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('www.products.sample')
    <section class="space ptb-50">
        <div class="container">
            <div class="title-area text-center">
                <span class="sub-title">Our Work Process & Features</span>
                <h2 class="sec-title">Why Choose Choose A Taxi</h2>
            </div>
            <div class="process-box-wrap">
                <div class="process-box">
                    <div class="process-box_icon">
                        <i class="fa-thin fa-shield-heart"></i>
                        <span class="process-box_num">01</span>
                    </div>
                    <h3 class="process-box_title">SAFE GUARANTEE</h3>
                    <p class="process-box_text">
                        We give 100% guarantee for safety, because our
                        drivers are verified.
                    </p>
                </div>
                <div class="process-box style2">
                    <div class="process-box_icon">
                        <i class="fa-thin fa-car-building"></i>
                        <span class="process-box_num">02</span>
                    </div>
                    <h3 class="process-box_title">Fastest Pickups</h3>
                    <p class="process-box_text">
                        Our drivers & teams are very fastest for pickups and
                        always on time.
                    </p>
                </div>
                <div class="process-box">
                    <div class="process-box_icon">
                        <i class="fa-thin fa-indian-rupee-sign"></i>
                        <span class="process-box_num">03</span>
                    </div>
                    <h3 class="process-box_title">Competitive Pricing</h3>
                    <p class="process-box_text">
                        We believe in providing value for your money.
                    </p>
                </div>
                <div class="process-box style2">
                    <div class="process-box_icon">
                        <i class="fa-thin fa-user-shield"></i>
                        <span class="process-box_num">04</span>
                    </div>
                    <h3 class="process-box_title">24/7 Availability</h3>
                    <p class="process-box_text">
                        We you have access to our taxi services whenever you
                        need them.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <div class="card">
        <div class="card-body">
            <ul class="why-choose">
                <li class="text-justify">
                    <b>Verified Drivers: </b>Your safety is paramount. Our drivers undergo rigorous background checks
                    and verification processes to ensure a secure and reliable ride.
                </li>
                <li class="text-justify"><b>Cheapest Price Option: </b>We offer competitive pricing options that cater to
                    your budget without
                    compromising on service quality.</li>
                <li class="text-justify"><b>Online Payment Option: </b>Enjoy the convenience of booking and paying for your
                    ride online,
                    making transactions quick, secure, and hassle-free.</li>
                <li class="text-justify"><b>Customer Support: </b>Need assistance? Our dedicated customer support team is
                    available at
                    8058602516 to help you with any queries or concerns, ensuring a smooth booking experience and
                    journey.</li>
                <li class="text-justify"><b>Transparent Pricing: </b>No surprises! We believe in transparent pricing with no
                    hidden charges,
                    so you know exactly what you're paying for upfront.</li>
                <li class="text-justify"><b>Safety First: </b>We prioritize your safety. From verified drivers to
                    well-maintained vehicles,
                    we ensure every journey with Choose A Taxi is safe and secure.</li>
                <li><b>Reliable and Pocket-Friendly: </b>Count on us for dependable service that won't break the bank.
                    We strive to make your travel experience not only reliable but also pocket-friendly.</li>
            </ul>
        </div>
    </div>


    <div class="space background-image ptb-50" style="background-image: url('{{ asset('www') }}/img/bg/cta_bg_1.jpg')">
        <div class="container">
            <div class="row">
                <div class="col-xl-7 col-lg-8 text-center text-md-start">
                    <h5 class="mt-n2 mb-20 text-white">
                        CALL US TO BOOK A TAXI
                    </h5>
                    <a href="tel:8058602516" class="call-big">8058602516</a>
                    <p class="text-white fs-lg mb-35">
                        "Book your ride now and experience the best cab
                        service in town - hassle-free and affordable!"
                    </p>
                    <a href="#booking-form" class="as-btn style-skew text-white"><span class="btn-text">Discover
                            More</span></a>
                </div>
            </div>
        </div>
    </div>
    @include('www.products.price-list')
    @include('www.collections.sample')
    @include('www.packages.sample')
    @include('www.sections.faqs')
    <section class="bg-title ptb-50 background-image" data-overlay="overlay1" data-opacity="8">
        <div class="container">
            <div class="counter-wrap">
                <div class="counter-line"></div>
                <div class="row gy-40">
                    <div class="col-sm-6 col-lg-3">
                        <div class="counter-card">
                            <div class="counter-card_icon">
                                <img src="{{ asset('www') }}/img/icon/counter_1_1.svg" alt="icon" />
                            </div>
                            <h3 class="counter-card_number">
                                <span class="counter-number">10</span>+
                            </h3>
                            <p class="counter-card_text">
                                Special Vehicles
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="counter-card">
                            <div class="counter-card_icon">
                                <img src="{{ asset('www') }}/img/icon/counter_1_2.svg" alt="icon" />
                            </div>
                            <h3 class="counter-card_number">
                                <span class="counter-number">26,642</span>
                            </h3>
                            <p class="counter-card_text">Road Trips Done</p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="counter-card">
                            <div class="counter-card_icon">
                                <img src="{{ asset('www') }}/img/icon/counter_1_3.svg" alt="icon" />
                            </div>
                            <h3 class="counter-card_number">
                                <span class="counter-number">1,000</span>+
                            </h3>
                            <p class="counter-card_text">City Covered</p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="counter-card">
                            <div class="counter-card_icon">
                                <img src="{{ asset('www') }}/img/icon/counter_1_4.svg" alt="icon" />
                            </div>
                            <h3 class="counter-card_number">
                                <span class="counter-number">25,000</span>
                            </h3>
                            <p class="counter-card_text">
                                Satisfied Clients
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('www.sections.testimonials')
@endsection

@push('script')
@endpush
