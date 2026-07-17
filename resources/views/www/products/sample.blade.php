 @php
     use App\Models\Product;
     //  if (!isset($products)) {
     $products = Product::where(['status' => 'Active'])
         ->whereHas('collections', function ($query) {
             $query->where(['status' => 'Active', 'option_id' => 5]);
         })
         ->orderBy('position', 'asc')
         ->limit(10)
         ->get();
     //  }
     $rates = [
         ['extra' => 10, 'fare' => 2750],
         ['extra' => 11, 'fare' => 3202],
         ['extra' => 14, 'fare' => 3937],
         ['extra' => 20, 'fare' => 5643],
         ['extra' => 28, 'fare' => 7935],
     ];
 @endphp
 @if ($products->count())
     <section class="space ptb-50">
         <div class="container position-relative">
             <div class="title-area text-center">
                 <span class="sub-title">Our Service Taxi</span>
                 <h2 class="sec-title">Our Taxi Rate</h2>
             </div>


             <div class="row gy-3">
                 @foreach ($products as $key => $product)
                     @include('www.products.card2', [
                         'lazy' => false,
                         'extra' => $rates[$key]['extra'],
                         'fare' => $rates[$key]['fare'],
                     ])
                 @endforeach
             </div>
         </div>
     </section>
 @endif
