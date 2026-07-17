 @php
     use App\Models\Collection;
     $collections = Collection::where(['status' => 'Active'])
         ->whereIn('id', [1, 2, 3, 4])
         ->orderBy('position', 'asc')
         ->limit(10)
         ->get();
 @endphp
 @if ($collections->count())
     <section class="bg-smoke bg-top-center space ptb-50">
         <div class="container-fluid position-relative">
             <div class="title-area text-center">
                 <span class="sub-title">WE PROVIDE SERVICES</span>
                 <h2 class="sec-title">OUR SERVICES</h2>
             </div>

             <div class="row">
                 @foreach ($collections as $collection)
                     <div class="col-12 col-sm-3">
                         @include('www.collections.card', ['lazy' => false])
                     </div>
                 @endforeach
             </div>
         </div>
     </section>
 @endif
