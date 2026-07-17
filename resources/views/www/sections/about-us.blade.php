<!-- About Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5 pt-4" style="min-height: 400px;">
                <div class="position-relative h-100 wow fadeIn" data-wow-delay="0.1s">
                    <img class="position-absolute img-fluid w-100 rounded-3"
                        src="{{ $page ? @$page->getImage('image', 'x800') : '' }}" alt="">
                    {{-- <div class="position-absolute top-0 end-0 mt-n4 me-n4 py-4 px-5"
                        style="background: rgba(0, 0, 0, .08);">
                        <h1 class="display-4 text-white mb-0">15 <span class="fs-4">Years</span></h1>
                        <h4 class="text-white">Experience</h4>
                    </div> --}}
                </div>
            </div>
            <div class="col-lg-7">
                <h6 class="text-primary text-uppercase">// About Us //</h6>
                <h1 class="mb-4">About the <span class="text-primary">{{ config('app.name') }}</span></h1>
                {{-- <p class="mb-4">{{ @$page->tag_line }}</p> --}}

                <div class="mb-4">{!! @$page->description !!}</div>

            </div>

        </div>
    </div>
</div>
<!-- About End -->
