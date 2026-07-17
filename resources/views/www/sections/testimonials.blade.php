 @php
     use App\Models\Testimonial;
     $testimonials = Testimonial::where(['status' => 'Active', 'type' => 'Testimonial'])
         ->orderBy('position', 'asc')
         ->limit(5)
         ->get();
 @endphp

 {{-- @if ($testimonials->count())

     <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
         <div class="container">
             <div class="text-center">
                 <h6 class="text-primary text-uppercase">
                     // Testimonial //
                 </h6>
                 <h1 class="mb-5">Our Clients Say!</h1>
             </div>
             <div class="owl-carousel testimonial-carousel position-relative">
                 @foreach ($testimonials as $testimonial)
                     <div class="testimonial-item text-center">
                         <img src="{{ $testimonial->getImage('image', 'x200') }}"
                             class="bg-light rounded-circle p-2 mx-auto mb-3" style="width: 80px; height: 80px"
                             alt="{{ $testimonial->getImageAlt('image', 2) ?? $testimonial->name }}">
                         <h5 class="mb-0">{{ $testimonial->name }}</h5>
                         @for ($i = 0; $i < $testimonial->ratings; $i++)
                             <i class="fas fa-star text-warning mx-2"></i>
                         @endfor
                         <div class="testimonial-text bg-light text-center p-4">
                             {!! $testimonial->description !!}
                         </div>
                     </div>
                 @endforeach

             </div>
         </div>
     </div>
 @endif --}}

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
