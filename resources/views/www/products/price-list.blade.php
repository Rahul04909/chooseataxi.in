 @php
     $products = App\Models\Product::where(['status' => 'Active'])
         ->whereHas('collections', function ($query) {
             $query->where(['status' => 'Active', 'option_id' => 5]);
         })
         ->orderBy('position', 'asc')
         ->limit(10)
         ->get();
 @endphp
 @if ($products->count())
     <div class="card">
         <div class="card-body">
             <h2 class="fs-5">Price List (Per Kilometer):</h2>
             <table class="table">
                 <thead>
                     <tr>
                         <th scope="col">Cab</th>
                         <th scope="col">Price</th>
                         <th scope="col">Toll & Tax</th>
                     </tr>
                 </thead>
                 <tbody>
                     @foreach ($products as $product)
                         <tr>
                             <td><b>{{ $product->name }}</b></td>
                             <td>{{ getPrice($product->extra_per_km) }} per KM</td>
                             <td>Included</td>
                         </tr>
                     @endforeach
                     <tr>
                         <td colspan="3">Note: Price list might change on basis of locations</td>
                     </tr>
                 </tbody>
             </table>

         </div>
     </div>
 @endif
