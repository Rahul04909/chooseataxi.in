@extends('www.layouts.app', [
    'title' => @$page->meta_title,
    'keywords' => @$page->meta_keywords,
    'description' => @$page->meta_description,
    'image' => $page ? @$page->getImage('image', 'x800') : '',
    'header' => true,
    'footer' => true,
])
@section('content')
    <!-- ABOUT US SECTION -->
    <div class="space pt-5 mt-3 pb-5" id="about-sec">
        <div class="container">
            <div class="row">
                <div class="col-md-5 mb-5 mb-xl-0">
                    <div class="img-box1">
                        <div class="img1">
                            <img src="{{ asset('www') }}/images/1680001900about_1_2.jpg" alt="Choose A Taxi" />
                        </div>
                    </div>
                </div>
                <div class="col-md-7 ps-3 ps-xxl-5">
                    <div class="ps-xl-3">
                        <div class="title-area mb-1 text-md-start text-center">
                            <span class="sub-title mb-0">ABOUT Choose A Taxi</span>
                            <h4>Most Trusted Cab Company in India</h4>
                        </div>
                        <p>
                            "Choose A Taxi" stands out as a premier
                            transportation service committed to providing an
                            unparalleled travel experience. Boasting a
                            diverse fleet of meticulously maintained
                            vehicles, the service caters to various
                            preferences, from sleek sedans to spacious SUVs.
                            What truly sets "Choose A Taxi" apart is its
                            team of professional chauffeurs. Beyond their
                            driving expertise, these individuals are trained
                            to prioritize customer service, ensuring a warm
                            greeting and a helpful attitude throughout your
                            journey.
                        </p>
                        <p>
                            Safety is paramount at "Choose A Taxi." The
                            fleet is equipped with the latest safety
                            features, and drivers undergo rigorous
                            background checks and regular training sessions
                            to uphold the highest safety standards. The
                            commitment to passenger well-being extends to a
                            user-friendly booking experience, allowing
                            customers to secure a ride swiftly through the
                            website, mobile app, or a simple phone call.
                        </p>
                        <p>
                            Punctuality is a cornerstone of the service,
                            recognizing the importance of timeliness for
                            passengers with commitments ranging from crucial
                            business meetings to catching flights.
                            Transparent pricing is another hallmark of
                            "Choose A Taxi," with a fair and clear pricing
                            structure that eliminates any surprises.
                        </p>
                        <p></p>
                        <p></p>
                        <p></p>
                        <p></p>
                        <!--<div class="text-md-start text-center"><a href="about.html" class="as-btn style-skew small-btn"><span class="btn-text">Read More</span></a></div>-->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- WHAT WE ARE OFFERING SECTION -->

    <section class="bg-smoke space pt-3 pb-5">
        <div class="container">
            <div class="title-area text-center">
                <span class="sub-title">Our Services</span>
                <h2 class="sec-title">What we’re offering</h2>
            </div>

            <div class="services-for-sliders">
                <div class="row as-carousel" data-slide-show="3" data-md-slide-show="2" data-arrows="true"
                    id="inner_services">
                    <div class="col-md-6 col-lg-4">
                        <div class="service-box">
                            <div class="service-box_img">
                                <a href="service/city-rental.html">
                                    <img src="{{ asset('www') }}/images/1698928268cab-service-in-indore.jpg"
                                        alt="City Rental" />
                                </a>
                            </div>
                            <div class="service-box_content">
                                <div class="service-box_icon">
                                    <i class="fa-light fa-car-building"></i>
                                </div>
                                <h3 class="service-box_title">
                                    <a href="service/city-rental.html">City Rental</a>
                                </h3>
                                <p class="service-box_text">
                                    Grab the Best De..
                                </p>
                            </div>
                            <a href="service/city-rental.html" class="as-btn">Read More <i
                                    class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="service-box">
                            <div class="service-box_img">
                                <a href="service/oneway-taxi.html">
                                    <img src="{{ asset('www') }}/images/1702999978%e2%80%94Pngtree%e2%80%94delivery%20taxi%20service%20with%20smartphone_7256672.png"
                                        alt="OneWay Taxi" />
                                </a>
                            </div>
                            <div class="service-box_content">
                                <div class="service-box_icon">
                                    <i class="fa-light fa-car-building"></i>
                                </div>
                                <h3 class="service-box_title">
                                    <a href="service/oneway-taxi.html">OneWay Taxi</a>
                                </h3>
                                <p class="service-box_text">
                                    Choose a taxi is one of the best one way
                                    tax..
                                </p>
                            </div>
                            <a href="service/oneway-taxi.html" class="as-btn">Read More <i
                                    class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="as-icon-box testi-1 services-slider-arrow">
                    <button data-slick-prev="#inner_services" class="icon-btn arrow-left">
                        <i class="far fa-chevron-left"></i>
                    </button>
                    <button data-slick-next="#inner_services" class="icon-btn arrow-right">
                        <i class="far fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW WE WORKS -->
    <section class="pt-5 pb-5">
        <div class="container">
            <div class="title-area text-center">
                <span class="sub-title">Our Work Process</span>
                <h2 class="sec-title">How We Works</h2>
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
                    <a href="taxis.html" class="as-btn style-skew text-white"><span class="btn-text">Discover
                            More</span></a>
                </div>
            </div>
        </div>
    </div>
    <section class="space ptb-50" data-bg-src="{{ asset('www') }}/img/bg/testi_bg_1.jpg">
        <div class="container">
            <div class="row justify-content-center justify-content-lg-between align-items-center">
                <div class="col-lg-6">
                    <div class="title-area text-center text-lg-start">
                        <span class="sub-title">Client’s Testimonial</span>
                        <h2 class="sec-title">Our Happy Client’s Review</h2>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="sec-btn mb-0">
                        <div class="icon-box">
                            <button data-slick-prev="#testi-slide-1" class="slick-arrow default">
                                <i class="far fa-arrow-left"></i>
                            </button>
                            <button data-slick-next="#testi-slide-1" class="slick-arrow default">
                                <i class="far fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container as-container">
            <div class="row slider-shadow as-carousel" id="testi-slide-1" data-slide-show="3" data-lg-slide-show="2"
                data-md-slide-show="2">
                <div class="col-md-4">
                    <div class="testi-card">
                        <p class="testi-card_text">
                            “"Outstanding service from Choose A Taxi!
                            Impeccably maintained cars, courteous drivers,
                            and always on time. A top-tier choice for
                            reliable and comfortable transportation."”
                        </p>
                        <div class="testi-card_profile">
                            <div class="testi-card_img">
                                <img src="{{ asset('www') }}/images/1680093057avater_1.jpg" alt="Aryan Kumar"
                                    class="img-fluid review-img" />
                            </div>
                            <div class="testi-card_info">
                                <h3 class="testi-card_name">Aryan Kumar</h3>
                                <span class="testi-card_desig">Chandigarh</span>
                            </div>
                        </div>
                        <div class="testi-card_icon">
                            <i class="fas fa-quote-right"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testi-card">
                        <p class="testi-card_text">
                            “"Choose A Taxi exceeded my expectations! The
                            driver was not only punctual but also friendly
                            and knowledgeable about the city. The
                            transparent pricing and ease of booking make
                            them my go-to transportation option."”
                        </p>
                        <div class="testi-card_profile">
                            <div class="testi-card_img">
                                <img src="{{ asset('www') }}/images/1680093046avater_3.jpg" alt="Deepika "
                                    class="img-fluid review-img" />
                            </div>
                            <div class="testi-card_info">
                                <h3 class="testi-card_name">Deepika</h3>
                                <span class="testi-card_desig">New Delhi</span>
                            </div>
                        </div>
                        <div class="testi-card_icon">
                            <i class="fas fa-quote-right"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testi-card">
                        <p class="testi-card_text">
                            “"Five stars for Choose A Taxi! The fleet
                            diversity is impressive, and the safety measures
                            are reassuring. Whether it's a quick trip or an
                            airport transfer, they consistently deliver a
                            seamless and enjoyable ride."”
                        </p>
                        <div class="testi-card_profile">
                            <div class="testi-card_img">
                                <img src="{{ asset('www') }}/images/1680093030avater_2.jpg" alt="Rakesh Gupta"
                                    class="img-fluid review-img" />
                            </div>
                            <div class="testi-card_info">
                                <h3 class="testi-card_name">
                                    Rakesh Gupta
                                </h3>
                                <span class="testi-card_desig">Delhi</span>
                            </div>
                        </div>
                        <div class="testi-card_icon">
                            <i class="fas fa-quote-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
@endpush
