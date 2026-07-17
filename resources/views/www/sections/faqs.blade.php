 @php
     use App\Models\FrequentlyAskedQuestion;
     $faqs = FrequentlyAskedQuestion::where(['status' => 'Active'])
         ->orderBy('position', 'asc')
         ->get();
 @endphp
 @if ($faqs->count())
     <div class="card">
         <div class="card-body">
             <h2 class="fs-5">Frequently Asked Questions:</h2>
             <ul>
                 @foreach ($faqs as $item)
                     <li>
                         <h3 class="fs-6 text-justify">{{ $item->question }}</h3>
                         <div class="text-justify">{!! $item->answer !!}</div>
                     </li>
                 @endforeach
             </ul>
         </div>
     </div>
 @endif
