 @php
     use App\Models\Package;
     $packages = Package::where(['status' => 'Active', 'type' => 'Tour Package'])
         ->orderBy('id', 'desc')
         ->limit(4)
         ->get();
 @endphp
 @if ($packages->count())
     <section class="space ptb-50">
         <div class="container-fluid position-relative">
             <div class="title-area text-center">
                 <span class="sub-title">Our Service Taxi</span>
                 <h2 class="sec-title">Our Taxi Rate</h2>
             </div>

             <div class="row gy-3">
                 @foreach ($packages as $package)
                     <div class="col-md-3 col-12">
                         @include('www.packages.card', ['package' => $package])
                     </div>
                 @endforeach
             </div>
         </div>
     </section>
 @endif
