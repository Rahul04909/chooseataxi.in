@php
    use App\Models\Product;
    use App\Models\Collection;
    use App\Models\Package;
    $collections = Collection::where('status', 'Active')
        ->whereIn('id', [1, 2, 3, 4, 6])
        ->orderBy('position', 'asc')
        ->limit(6)
        ->get();
    if (isset($footerPackages)) {
        $packages = $footerPackages;
    } else {
        $packages = Package::select('name', 'slug')
            ->where(['status' => 'Active', 'type' => 'Tour Package'])
            ->orderBy('position', 'asc')
            ->limit(100)
            ->get();
    }
@endphp
<div class="z-index-common mt-3" data-pos-for=".footer-wrapper" data-sec-pos="bottom-half">
    <div class="container">
        <div class="contact-card" data-bg-src="{{ asset('www') }}/img/bg/pattern_bg_3.png">
            <div class="info-card style3">
                <div class="info-card_icon"><i class="fal fa-envelope"></i></div>
                <div class="info-card_content">
                    <p class="info-card_text">Email Address</p>
                    <a href="mailto:info@chooseataxi.in" class="info-card_link">info@chooseataxi.in</a>
                </div>
            </div>
            <div class="info-card style3 active">
                <div class="info-card_icon"><i class="fal fa-phone"></i></div>
                <div class="info-card_content">
                    <p class="info-card_text">Phone Number</p>
                    <a href="tel:8058602516" class="info-card_link">8058602516</a>
                    <br>
                    <a href="tel:8619144832" class="info-card_link">8619144832</a>
                </div>
            </div>
            <div class="info-card style3">
                <div class="info-card_icon"><i class="fal fa-location-dot"></i></div>
                <div class="info-card_content">
                    <p class="info-card_text">Our Address</p>
                    <a href="javascript:void(0)" class="info-card_link">40, Ashok Vihar Phase-3 Ext. Gurgaon-122001</a>
                </div>
            </div>
        </div>
    </div>
</div>
<footer class="footer-wrapper footer-layout1">
    <div class="widget-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md-3">
                    <div class="widget footer-widget">
                        <h3 class="widget_title">
                            About Choose A Taxi
                        </h3>
                        <div class="as-widget-about">
                            <p class="footer-text mb-0">
                                “"Choose A Taxi" stands out as a premier
                                transportation service committed to
                                providing an unparalleled travel
                                experien..”
                            </p>
                            <a href="{{ route('www.static.about-us') }}" class="text-white">Read More</a>
                            <div class="as-social style2 mt-3">
                                <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                                <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">Our Services</h3>
                        <div class="menu-all-pages-container">
                            <ul class="menu">
                                @if ($collections->count())
                                    @foreach ($collections as $item)
                                        <li>
                                            <a
                                                href="{{ route('www.collections.show', $item->slug) }}">{{ $item->menu_name }}</a>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">Quick Links</h3>
                        <div class="menu-all-pages-container">
                            <ul class="menu">
                                <li>
                                    <a href="{{ route('www.home') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('www.static.about-us') }}">About Us</a>
                                </li>
                                <li><a href="{{ route('www.packages.index') }}">Our Destinations</a></li>
                                <li>
                                    <a href="{{ route('www.support.contact-us') }}">Contact Us</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">Our Policy</h3>
                        <div class="menu-all-pages-container">
                            <ul class="menu">
                                <li>
                                    <a href="{{ route('www.static.terms-and-conditions') }}">Terms of Use</a>
                                </li>
                                <li>
                                    <a href="{{ route('www.static.privacy-policy') }}">Privacy Policy</a>
                                </li>
                                <li>
                                    <a href="{{ route('www.static.refund-policy') }}">Refund Policy</a>
                                </li>
                                <li>
                                    <a href="{{ route('www.static.booking-policy') }}">Booking Policy</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-2 col-6">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">Contact Us</h3>
                        <div class="menu-all-pages-container footer-other-address">
                            <span>Address:-</span>
                            <p>
                                40, Ashok Vihar Phase-3 Ext.
                                Gurgaon-122001
                            </p>
                            <p>
                                <a href="tel:8058602516">8058602516</a>
                                <a href="tel:8619144832">8619144832</a>
                            </p>
                            <p>
                                <a href="mailto:info@chooseataxi.in">info@chooseataxi.in</a>
                            </p>
                        </div>
                    </div>
                </div>
                @if ($packages->count())
                    <div class="col-12">
                        <div class="row">
                            @foreach ($packages as $item)
                                <div class="col-12 col-sm-3">
                                    <a class="btn btn-link desti-link" style="font-size: 14px"
                                        href="{{ route('www.packages.show', $item->slug) }}"> <i
                                            class="bi bi-arrow-right text-primary"></i>
                                        {{ $item->name }}</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="copyright-wrap">
        <div class="container">
            <p class="copyright-text">
                © {{ date('Y') }} <a href="#">Choose A Taxi</a>. All
                Rights Reserved. Designed By
                <a href="https://mineib.com" class="text-white" rel="nofollow">Rahul Dhiman</a>
            </p>
        </div>
    </div>
</footer>

<a href="#" class="scrollToTop scroll-btn">
    <i class="far fa-arrow-up"></i>
</a>

<a href="http://api.whatsapp.com/send?phone=918058602516&amp;text" class="whatsapp-fixed" target="_blank">
    <img src="{{ asset('www') }}/img/whatsapp-icon.png" class="contact-whatsapp" />
</a>

<a href="tel:8058602516" target="_blank" class="whatsapp-fixed-fixed">
    <img src="{{ asset('www') }}/img/call-icon.png" class="contact-call" />
</a>
