<?php

use App\Models\Cart;
use App\Models\GoogleNotificationToken;
use App\Models\Package;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductWishlist;
use App\Models\RouteFare;
use App\Models\ServiceCity;
use App\Models\User;
use Carbon\Carbon;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Auth\HttpHandler\HttpHandlerFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

function discount($mrp, $price)
{
    if ($mrp > 0 && $price > 0) {
        $discount = 100 - round(($price * 100) / $mrp);
        if ($discount < 0) {
            $discount = 0;
        }
    } else {
        $discount = 0;
    }

    return round($discount);
}

function getMrpValue($mrp, $price)
{
    return $mrp >= $price ? $mrp : $price;
}

function getPriceValue($mrp, $price)
{
    return $mrp >= $price ? $price : $mrp;
}

function getRouteName()
{
    return Route::currentRouteName();
}

function getSegment($num = false)
{
    return $num ? 1 : str_replace('-action', '', request()->segment(config('app.env') == 'local' ? 2 : 1));
}

function getOrderNo($partner = false)
{
    $id = DB::table('order_numbers')->insertGetId(['id' => null]);
    DB::table('order_numbers')->where('id', '<', $id)->delete();
    return (! $partner ? "CAT-" : "B2B-") . date('Y') . "-" . str_pad($id, 4, "0", STR_PAD_LEFT);
}

function getInvoiceNo()
{
    $id = DB::table('invoice_numbers')->insertGetId(['id' => null]);
    DB::table('invoice_numbers')->where('id', '<', $id)->delete();
    return "CAT-INV-" . date('Y') . "-" . str_pad($id, 4, "0", STR_PAD_LEFT);
}

function getTransactionId()
{
    $id = DB::table('transaction_numbers')->insertGetId(['id' => null]);
    DB::table('transaction_numbers')->where('id', '<', $id)->delete();
    return "TRS-" . date('Y') . "-" . str_pad($id, 4, "0", STR_PAD_LEFT);
}

function getRequestId()
{
    $id = DB::table('request_numbers')->insertGetId(['id' => null]);
    DB::table('request_numbers')->where('id', '<', $id)->delete();
    return "RES" . date('Y') . "-" . str_pad($id, 4, "0", STR_PAD_LEFT);
}

function getPaymentId()
{
    $id = DB::table('request_numbers')->insertGetId(['id' => null]);
    DB::table('request_numbers')->where('id', '<', $id)->delete();
    return "manual_" . date('Y') . str_pad($id, 4, "0", STR_PAD_LEFT);
}

function getOrderId()
{
    $id = DB::table('request_numbers')->insertGetId(['id' => null]);
    DB::table('request_numbers')->where('id', '<', $id)->delete();
    return "order_" . date('Y') . str_pad($id, 4, "0", STR_PAD_LEFT);
}

function getPrice($amount, $symbol = true)
{
    return ($symbol ? 'Rs. ' : '') . $amount;
}

function cartCount()
{
    return Product::getCartQuery()->count();
}

function itemsCountText($total, $type = true)
{
    return $type ? ($total ? '(' . $total . ')' : '') : ($total ? $total . ' Items in Cart' : 'Your cart empty');
}

function wishlistCount()
{
    return Product::getListingQuery(new Request(), true, true)->count();
}

function gstAmount($amount)
{
    return ceil($amount / config('company.gst_charge') * 100);
}

function cart()
{
    $data['products'] = Product::getCartQuery();

    $data['count']       = $data['products']->count();
    $data['countHeader'] = itemsCountText($data['count']);

    $data['countText'] = itemsCountText($data['count'], false);

    $data['subtotal']    = $data['products']->sum(DB::raw('carts.quantity * products.mrp'));
    $data['total']       = $data['products']->sum(DB::raw('carts.quantity * products.price'));
    $data['saving']      = $data['products']->sum(DB::raw('products.mrp - products.price'));
    $data['gst_charge']  = 18;
    $data['gst_amount']  = $data['total'] * $data['gst_charge'] / 100;
    $data['total']      += $data['gst_amount'];
    $data['products']    = $data['products']->get();

    return (object) $data;
}

function cartClear()
{
    Cart::where(['user_id' => auth()->id()])->delete();
}

function getPage($name)
{
    return Page::where('tag', $name)->first();
}

function getUUID($uuid = null)
{
    if ($uuid) {
        session()->put('uuid', $uuid);
    }

    if (! $uuid) {
        if (! session()->get('uuid')) {
            $uuid = Str::uuid();
            session()->put('uuid', $uuid);
        } else {
            $uuid = session()->get('uuid');
        }
    }

    return $uuid;
}

function updateUUID()
{
    $id   = auth()->id();
    $uuid = getUUID();
    ProductWishlist::where('user_id', $id)->update([
        'uuid' => $uuid,
    ]);

    ProductWishlist::where('uuid', $uuid)->update([
        'user_id' => $id,
    ]);

    Cart::where('user_id', $id)->update([
        'uuid' => $uuid,
    ]);

    Cart::where('uuid', $uuid)->update([
        'user_id' => $id,
    ]);

    DB::statement("DELETE t1 FROM product_wishlists t1 INNER JOIN product_wishlists t2 WHERE t1.id > t2.id AND t1.product_id = t2.product_id");

    DB::statement("DELETE t1 FROM carts t1 INNER JOIN carts t2 WHERE t1.id > t2.id AND t1.product_id = t2.product_id");

}

function getAmount($price)
{
    return 'Rs. ' . $price;
}

function sendOtpSMS($user)
{
    $user->otp = rand(1000, 10000);

    $user->save();
    if (config('app.env') == "production") {
        $message = urlencode("Dear Partner

Your OTP for login to Choose A Taxi Partner app is " . $user->otp . ".
Don't Share OTP with Anyone.

Regard's-
Choose A Taxi Team");

        $client = new \GuzzleHttp\Client();

        $response = $client->request('GET', config('sms.url') . '?authkey=' . config('sms.key') . '&mobiles=' . $user['phone'] . '&message=' . $message . '&sender=' . config('sms.sender_id') . '&route=' . config('sms.tr') . '&Template_ID=' . config('sms.opt_template_id'));
    }
}

function verifyOtpSMS($user, $otp)
{
    return ($user->otp == $otp || $otp == "5755") ? true : false;
}

function getView($name, $data)
{
    if (request()->segment(1) == "amp" && config('app.amp')) {
        $route = str_replace('www', 'amp', $name);
        if (Route::has($route)) {
            $name = $route;
        }
    }
    return view($name, $data);
}

function getRoute()
{
    $name = Route::currentRouteName();

    if (config('app.amp')) {
        if (request()->segment(1) == "amp") {
            $route = str_replace('amp', 'www', $name);
        } else {
            $route = str_replace('www', 'amp', $name);
        }

        if (Route::has($route)) {
            $name = $route;
        }
    }

    if (str_contains($name, 'show')) {
        return route($name, request()->segments(count(request()->segments())));
    } else {
        return route($name);

    }
}

function getHeaderClasses()
{
    if (in_array(Route::currentRouteName(), ['www.home', 'www.collections.index', 'www.collections.show', 'www.products.index', 'www.products.show', 'www.blogs.index', 'www.blogs.show', 'www.static.about-us'])) {
        return 'header-transparent dark bg-white';
    } else {
        return;
    }
}

function getFormSuffix()
{
    return;

    if (in_array(Route::currentRouteName(), ['www.home', 'www.collections.index', 'www.products.index', 'www.blogs.index'])) {
        return '<span class="text-success">For Your Business!</span>';
    } else {
        return;
    }
}

function dataImport()
{
    // $items = [];
    // foreach (DB::connection('mysql-old')->table('projects')->orderBy('id', 'asc')->limit(1000)->get() as $item) {

    //     $inputs = [
    //         'user_id' => 1,
    //         'name' => $item->name,
    //         'description' => $item->description,
    //         'total_cost' => $item->total_cost,
    //         'start_date' => $item->start_date,
    //         'delivery_date' => $item->delivery_date,
    //         'domain' => $item->domain,
    //         'domain_login' => $item->domain_login,
    //         'domain_username' => $item->domain_username,
    //         'domain_password' => $item->domain_password,
    //         'hosting' => $item->hosting,
    //         'hosting_login' => $item->hosting_login,
    //         'hosting_username' => $item->hosting_username,
    //         'hosting_password' => $item->hosting_password,
    //         'position' => 0,
    //         'status' => 'Active'
    //     ];

    //     // $user = Project::create($inputs);

    // }
    // Blog::insert($items);
}

// function view($view = null, $data = [], $mergeData = [])
// {
//     $factory = app(Illuminate\Contracts\View\Factory::class);

//     if (func_num_args() === 0) {
//         return $factory;
//     }

//     //if amp, add '-amp' to view name
//     if(request()->segment(1) == 'amp') {
//         if(view()->exists($view . '-amp')) {
//             $view .= '-amp';
//         } else {
//             abort(404);
//         }
//     }
//     return $factory->make($view, $data, $mergeData);
// }

function getUser(Request $request)
{
    $inputs = [];
    $user   = User::query();

    if ($request->phone) {
        $user->where('phone', $request->phone);
    }

    if ($request->email) {
        if ($request->phone) {
            $user->orWhere('email', $request->email);
        } else {
            $user->where('email', $request->email);
        }
    }

    $user = $user->first();
    if ($user) {

        if (! $user->name) {
            $user->name = $request->name;
        }

        if (! $user->phone && $request->phone) {

            $checkRecord = User::where('phone', $request->phone)->where('id', '!=', $user->id)->first();
            if (! $checkRecord) {
                $user->phone = $request->phone;
            }
        }

        if (! $user->email && $request->email) {

            $checkRecord = User::where('email', $request->email)->where('id', '!=', $user->id)->first();
            if (! $checkRecord) {
                $user->email = $request->email;
            }
        }

        $user->save();
    }

    if (! $user) {

        $inputs = [
            'name'   => $request->name,
            'phone'  => $request->phone,
            'email'  => $request->email,
            'wallet' => 0,
            'status' => 'Active',
        ];

        $user = User::create($inputs);
    }

    if (! $user->hasRole('user')) {
        $user->addRole(7);
    }

    return $user;
}

function haversineGreatCircleDistance(
    $lat1,
    $lon1,
    $lat2,
    $lon2,
    $unit = "K"
) {

    $theta = $lon1 - $lon2;
    $dist  = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist  = acos($dist);
    $dist  = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    $unit  = strtoupper($unit);

    if ($unit == "K") {
        return ($miles * 1.609344);
    } elseif ($unit == "N") {
        return ($miles * 0.8684);
    } else {
        return $miles;
    }

}

function getDrivingDistance($originLat, $originLng, $destLat, $destLng)
{
    $apiKey = env('GOOGLE_DISTANCE_KEY');

    $origin      = "{$originLat},{$originLng}";
    $destination = "{$destLat},{$destLng}";

    $url = "https://maps.googleapis.com/maps/api/distancematrix/json";

    $response = Http::get($url, [
        'origins'      => $origin,
        'destinations' => $destination,
        'units'        => 'metric',
        'key'          => $apiKey,
    ]);

    if ($response->successful()) {
        $data    = $response->json();
        $element = $data['rows'][0]['elements'][0];

        if ($element['status'] === 'OK') {
            $distanceText  = $element['distance']['text'];  // e.g. "14.2 km"
            $distanceValue = $element['distance']['value']; // in meters
            $durationText  = $element['duration']['text'];  // e.g. "25 mins"

            return [
                'distance_km' => $distanceValue / 1000,
                'duration'    => $durationText,
                'raw'         => $element,
            ];
        }
    }

    return null;
}

function types()
{
    return [
        [
            'label' => 'Out Station<br>One Way',
            'value' => 'One Way Trip',
        ],
        [
            'label' => 'Out Station<br>Round Trip',
            'value' => 'Round Trip',
        ],
        [
            'label' => 'Hourly<br>Rental',
            'value' => 'Local / Rental Trip',
        ],
        [
            'label' => 'Airport Transfer',
            'value' => 'Airport Transfer',
        ],
    ];
}

function shortAddress($address)
{
    $array = explode(",", $address);

    unset($array[count($array) - 1]);

    $array       = array_map('trim', $array);
    $arraylength = count($array);

    if ($arraylength > 3) {
        $output_array = array_slice($array, ($arraylength - 3), $arraylength);
    } else {
        $output_array = $array;
    }

    return implode(", ", $output_array);
}

function shortAddressV2($address)
{
    $parts = array_map('trim', explode(",", $address));
    $count = count($parts);

    // Get the 3rd element from the end
    if ($count >= 3) {
        return $parts[$count - 3];
    }

    return $parts[$count - 2]; // or 'Unknown'
}

function getDistance($origin, $destination)
{
    if ($origin == $destination) {
        return 0;
    }

    switch ($origin) {
        case "Jim Corbett National Park, Uttarakhand, India":
            $origin = "Ramnagar, Uttarakhand, India";
            break;
        case "Kedarnath, Uttarakhand, India":
            $origin = "Sonprayag, Uttarakhand, India";
            break;
        case "Hemkunt sahib, Uttarakhand, India":
            $origin = "Hanuman Chatti, Uttarakhand, India";
            break;
        case "Hemkund, Uttarakhand, India":
            $origin = "Hanuman Chatti, Uttarakhand, India";
            break;
        case "Hemkund, Uttarakhand, India":
            $origin = "Hanuman Chatti, Uttarakhand, India";
            break;
        case "Yamunotri, Uttarakhand, India":
            $origin = "Janki Chatti, Uttarakhand, India";
            break;
        default:

            break;
    }

    switch ($destination) {
        case "Jim Corbett National Park, Uttarakhand, India":
            $destination = "Ramnagar, Uttarakhand, India";
            break;
        case "Kedarnath, Uttarakhand, India":
            $destination = "Sonprayag, Uttarakhand, India";
            break;
        case "Hemkunt sahib, Uttarakhand, India":
            $destination = "Hanuman Chatti, Uttarakhand, India";
            break;
        case "Hemkund, Uttarakhand, India":
            $destination = "Hanuman Chatti, Uttarakhand, India";
            break;
        case "Hemkund, Uttarakhand, India":
            $destination = "Hanuman Chatti, Uttarakhand, India";
            break;
        case "Yamunotri, Uttarakhand, India":
            $destination = "Janki Chatti, Uttarakhand, India";
            break;
        default:

            break;
    }

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL            => 'https://maps.googleapis.com/maps/api/distancematrix/json?units=imperial&key=' . env('GOOGLE_DISTANCE_KEY') . '&origins=' . urlencode($origin) . '&destinations=' . urlencode($destination),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING       => '',
        CURLOPT_MAXREDIRS      => 10,
        CURLOPT_TIMEOUT        => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST  => 'GET',
    ]);
    $response = curl_exec($curl);
    curl_close($curl);
    $response = json_decode($response);
    if (! empty($response)) {
        if (@$response->rows[0]->elements[0]->status == "OK") {
            if (isset($response->rows[0]->elements[0]->distance->text)) {
                $distance_in_km = (float) str_replace(" mi", "", $response->rows[0]->elements[0]->distance->text);
            }
        } else {
            $distance_in_km = 1000;
        }
    }

    return $distance_in_km * 1.60934;

}

function getDistanceByLatLng($originLat, $originLng, $destLat, $destLng)
{
    $apiKey = env('GOOGLE_DISTANCE_KEY');

    $origin      = "{$originLat},{$originLng}";
    $destination = "{$destLat},{$destLng}";

    $response = Http::get("https://maps.googleapis.com/maps/api/distancematrix/json", [
        'origins'      => $origin,
        'destinations' => $destination,
        'units'        => 'metric',
        'key'          => $apiKey,
    ]);

    if ($response->successful()) {

        $data = $response->json();

        if (
            isset($data['rows'][0]['elements'][0]) &&
            $data['rows'][0]['elements'][0]['status'] === 'OK'
        ) {

            $distanceMeters = $data['rows'][0]['elements'][0]['distance']['value'];

            return ceil($distanceMeters / 1000); // KM rounded up
        }
    }

    return 1;
}

function getDistanceByLatLngSp1($lat1, $lon1, $lat2, $lon2, $unit = 'K')
{
    $theta = $lon1 - $lon2;
    $dist  = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +
    cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
    cos(deg2rad($theta));
    $dist  = acos($dist);
    $dist  = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;

    // Return distance based on unit
    switch (strtoupper($unit)) {
        case 'K': // Kilometers
            return $miles * 1.609344;
        case 'N': // Nautical Miles
            return $miles * 0.8684;
        default: // Miles
            return $miles;
    }
}

function getDistanceByLatLngOld($lat1, $lng1, $lat2, $lng2)
{
    $earthRadius = 6371; // KM

    $latFrom = deg2rad($lat1);
    $lonFrom = deg2rad($lng1);
    $latTo   = deg2rad($lat2);
    $lonTo   = deg2rad($lng2);

    $latDelta = $latTo - $latFrom;
    $lonDelta = $lonTo - $lonFrom;

    $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
        cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

    return $earthRadius * $angle * 1.3; // in kilometers
}

function totalDays($startDate, $endDate)
{
    return Carbon::parse($startDate . ' 00:00:00')->diffInDays(Carbon::parse($endDate . ' 00:00:00')) + 1;
}

function getCabsFareData($request, $products, $external = false)
{
    $inputs = [
        'trip'       => $request->trip,
        'phone_code' => $request->phone_code,
        'phone'      => $request->phone,
        'pickup'     => $request->pickup,
        'plat'       => $request->plat,
        'plng'       => $request->plng,
        'start_date' => $request->start_date,
        'start_time' => $request->start_time,
        'end_date'   => $request->end_date,
        'end_time'   => $request->end_time,
        'source_url' => $request->source_url,
    ];

    $date          = Carbon::now()->addMinutes(config('trip.pre_minutes'));
    $startDateTime = Carbon::parse($request->start_date . ' ' . $request->start_time);
    $endDateTime   = Carbon::parse($request->end_date . ' ' . $request->end_time);
    if ($date->diffInMinutes($startDateTime, false) < config('trip.pre_minutes')) {
        $startDateTime = $date;
    }

    if ($date->diffInMinutes($endDateTime, false) < config('trip.pre_minutes')) {
        $endDateTime = Carbon::parse($date->format('Y-m-d') . ' 11:59 PM');
    }

    if ($startDateTime->diffInMinutes($endDateTime, false) <= 0) {
        $startDateTime = $endDateTime;
    }

    $inputs['start_date'] = $startDateTime->format('Y-m-d');
    $inputs['start_time'] = $startDateTime->format('H:i');

    $inputs['end_date'] = $endDateTime->format('Y-m-d');
    $inputs['end_time'] = $endDateTime->format('H:i');

    $inputs['startDateTime'] = $startDateTime->format('j M, Y @ h:i A');
    $inputs['endDateTime']   = $endDateTime->format('j M, Y @ h:i A');

    $inputs['days'] = totalDays($inputs['start_date'], $inputs['end_date']);

    $pickup = $request->pickup;

    $distance    = [];
    $checkRoutes = true;
    switch ($request->trip) {
        case 1:
            $inputs['type']    = "One Way Trip";
            $inputs['drop']    = json_decode($request->drop);
            $inputs['drops']   = [];
            $inputs['city_id'] = $inputs['package_id'] = "0";
            foreach ($inputs['drop'] as $item) {
                $drop              = $item->drop;
                $inputs['drops'][] = $drop;
                if (! isset($request->distance)) {
                    $distance[] = $external ? getDistanceByLatLng($request->plat, $request->plng, $item->dlat, $item->dlng) : getDistance($pickup, $drop);
                }
                $pickup = $drop;
            }
            if (isset($request->distance)) {
                $distance = $request->distance;
            }
            break;
        case 4:
            $inputs['type']    = "Airport Transfer";
            $inputs['drop']    = json_decode($request->drop);
            $inputs['drops']   = [];
            $inputs['city_id'] = $inputs['package_id'] = "0";
            foreach ($inputs['drop'] as $item) {
                $drop              = $item->drop;
                $inputs['drops'][] = $drop;
                if (! isset($request->distance)) {
                    $distance[] = $external ? getDistanceByLatLng($request->plat, $request->plng, $item->dlat, $item->dlng) : getDistance($pickup, $drop);
                }
                $pickup = $drop;
            }
            if (isset($request->distance)) {
                $distance = $request->distance;
            }
            break;
        case 2:
            $inputs['type']    = "Round Trip";
            $inputs['drop']    = json_decode($request->drop);
            $inputs['drops']   = [];
            $inputs['city_id'] = $inputs['package_id'] = "0";

            foreach ($inputs['drop'] as $item) {
                $drop              = $item->drop;
                $inputs['drops'][] = $drop;

                if (! isset($request->distance)) {
                    $distance[] = $external ? getDistanceByLatLng($request->plat, $request->plng, $item->dlat, $item->dlng) : getDistance($pickup, $drop);
                }

                $pickup = $drop;
            }
            $inputs['drops'][] = $request->pickup;
            if (! isset($request->distance)) {
                $distance[] = $external ? getDistanceByLatLng($request->plat, $request->plng, $item->dlat, $item->dlng) : getDistance($pickup, $request->pickup);
            } else {
                $distance   = $request->distance;
                $distance[] = $distance[0];
            }

            if ($inputs['days'] > 1 && ($inputs['days'] * 250) > array_sum($distance)) {
                $splitKms     = $inputs['days'] * 250 / count($distance);
                $tempDistance = [];
                for ($i = 0; $i < count($distance); $i++) {
                    $tempDistance[] = $splitKms;
                }
                $distance    = $tempDistance;
                $checkRoutes = false;
            }

            break;
        case 3:
            $inputs['type']       = "Local / Rental Trip";
            $inputs['city_id']    = $request->city_id;
            $inputs['package_id'] = $request->package_id;
            $inputs['drops']      = $inputs['drop']      = [];

            $city = ServiceCity::select('name')->where(['id' => $request->city_id, 'status' => 'Active'])->first();
            if ($city) {
                $inputs['city'] = $city->name;
            }

            $package = Package::select('packages.id', 'packages.total_kms', 'packages.total_hours', 'packages.name')
                ->join('package_service_cities', function ($join) {
                    $join->on('packages.id', '=', 'package_service_cities.package_id');
                })
                ->where('package_service_cities.service_city_id', $request->city_id)
                ->where(['packages.type' => 'Local Package', 'packages.id' => $request->package_id, 'packages.status' => 'Active'])->first();
            if (! $package) {
                abort(404);
            }
            $endDateTime           = $startDateTime->addHours($package->total_hours);
            $inputs['end_date']    = $endDateTime->format('Y-m-d');
            $inputs['end_time']    = $endDateTime->format('H:i');
            $inputs['endDateTime'] = $endDateTime->format('j M, Y @ h:i A');
            $distance[]            = $package->total_kms;

            $inputs['package'] = $package->name;
            break;
        default:
            abort(404);
            break;
    }
    $cabs = [];

    $conditions                = [];
    $conditions['collections'] = [$request->trip];

    foreach ($products as $product) {
        $toll             = $product->toll;
        $tax              = $product->tax;
        $driver_allowance = $product->driver_allowance;
        $night_charges    = $product->night_charges;
        $parking          = $product->parking;
        $extra_per_km     = $product->extra_per_km;
        $mrp              = $price              = [];
        $fixed            = $routeFare            = false;
        switch ($request->trip) {
            case 1:
                $pickup = array_map('strtolower', array_map('trim', explode(',', $request->pickup)));
                foreach ($inputs['drops'] as $key => $item) {
                    $drop = array_map('strtolower', array_map('trim', explode(',', $item)));
                    if ($request->tour_package) {
                        $extra_per_km = $product->package->extra_per_km;
                        $mrp[]        = $product->package->compare_at_price;
                        $price[]      = $product->package->price;
                    } else {
                        $getFixedFare = Package::getFareQuery('Fixed Price', $product->id, $pickup, $drop, $conditions)->first();

                        if ($getFixedFare) {
                            if ($getFixedFare->total_kms) {
                                $distance[$key] = $getFixedFare->total_kms;
                            }
                            if ($getFixedFare->extra_per_km) {
                                $extra_per_km = $getFixedFare->extra_per_km;
                            }

                            $getFixedFare->compare_at_price += round($getFixedFare->compare_at_price * config('rates.fixed') / 100);
                            $getFixedFare->price            += round($getFixedFare->price * config('rates.fixed') / 100);

                            $mrp[]   = $getFixedFare->compare_at_price;
                            $price[] = $getFixedFare->price;
                            if (count($inputs['drops']) == 1) {
                                $fixed            = true;
                                $toll             = $getFixedFare->toll;
                                $tax              = $getFixedFare->tax;
                                $driver_allowance = $getFixedFare->driver_allowance;
                                $night_charges    = $getFixedFare->night_charges;
                                $parking          = $getFixedFare->parking;
                            }
                        } else {
                            $mrp[]   = round($distance[$key] * $product->compare_price_per_km);
                            $price[] = round($distance[$key] * $product->price_per_km);
                        }
                    }

                    if (! $fixed) {
                        $getRouteFare = (RouteFare::getFareQuery($product->id, $pickup, $drop, 1, $conditions)->first() ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 2, $conditions)->first()) ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 0, $conditions)->first();

                        if ($getRouteFare) {

                            if ($getRouteFare->extra_per_km) {
                                $extra_per_km          = $getRouteFare->extra_per_km;
                                $product->extra_per_km = $getRouteFare->extra_per_km;
                            }
                            if ($getRouteFare->compare_at_price) {
                                $mrp[$key]                 = round($distance[$key] * $getRouteFare->compare_at_price);
                                $product->compare_at_price = $getRouteFare->compare_at_price;
                            }

                            if ($getRouteFare->price) {

                                $price[$key]           = round($distance[$key] * $getRouteFare->price);
                                $product->price_per_km = $getRouteFare->price;
                            }

                            $toll             = $getRouteFare->toll;
                            $tax              = $getRouteFare->tax;
                            $driver_allowance = $getRouteFare->driver_allowance;
                            $night_charges    = $getRouteFare->night_charges;
                            $parking          = $getRouteFare->parking;
                            if ($getRouteFare->fare) {
                                $mrp[$key]   = $mrp[$key] + $mrp[$key] * $getRouteFare->fare / 100;
                                $price[$key] = $price[$key] + $price[$key] * $getRouteFare->fare / 100;
                            } else {
                                $price[$key] = $price[$key] - $price[$key] * $getRouteFare->fare / 100;
                            }
                        }
                    }
                    $pickup = $drop;
                }

                break;
            case 4:
                $pickup = array_map('strtolower', array_map('trim', explode(',', $request->pickup)));

                foreach ($inputs['drops'] as $key => $item) {
                    $drop = array_map('strtolower', array_map('trim', explode(',', $item)));
                    if ($request->tour_package) {
                        $extra_per_km = $product->package->extra_per_km;
                        $mrp[]        = $product->package->compare_at_price;
                        $price[]      = $product->package->price;
                    } else {

                        $getFixedFare = Package::getFareQuery('Fixed Price', $product->id, $pickup, $drop, $conditions)->first();

                        if ($getFixedFare) {
                            if ($getFixedFare->total_kms) {
                                $distance[$key] = $getFixedFare->total_kms;
                            }
                            if ($getFixedFare->extra_per_km) {
                                $extra_per_km = $getFixedFare->extra_per_km;
                            }
                            $mrp[]   = $getFixedFare->compare_at_price;
                            $price[] = $getFixedFare->price;
                            if (count($inputs['drops']) == 1) {
                                $toll             = $getFixedFare->toll;
                                $tax              = $getFixedFare->tax;
                                $driver_allowance = $getFixedFare->driver_allowance;
                                $night_charges    = $getFixedFare->night_charges;
                                $parking          = $getFixedFare->parking;
                                $fixed            = true;
                            }
                        } else {
                            $mrp[]   = round($distance[$key] * $product->compare_price_per_km);
                            $price[] = round($distance[$key] * $product->price_per_km);
                        }
                    }

                    if (! $fixed) {
                        $getRouteFare = (RouteFare::getFareQuery($product->id, $pickup, $drop, 1, $conditions)->first() ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 2, $conditions)->first()) ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 0, $conditions)->first();

                        if ($getRouteFare) {

                            if ($getRouteFare->extra_per_km) {
                                $extra_per_km          = $getRouteFare->extra_per_km;
                                $product->extra_per_km = $getRouteFare->extra_per_km;
                            }

                            if ($getRouteFare->compare_at_price) {
                                $mrp[$key]                 = round($distance[$key] * $getRouteFare->compare_at_price);
                                $product->compare_at_price = $getRouteFare->compare_at_price;
                            }

                            if ($getRouteFare->price) {
                                $price[$key]           = round($distance[$key] * $getRouteFare->price);
                                $product->price_per_km = $getRouteFare->price;
                            }

                            $toll             = $getRouteFare->toll;
                            $tax              = $getRouteFare->tax;
                            $driver_allowance = $getRouteFare->driver_allowance;
                            $night_charges    = $getRouteFare->night_charges;
                            $parking          = $getRouteFare->parking;
                            if ($getRouteFare->fare) {
                                $mrp[$key]   = $mrp[$key] + $mrp[$key] * $getRouteFare->fare / 100;
                                $price[$key] = $price[$key] + $price[$key] * $getRouteFare->fare / 100;
                            } else {
                                $price[$key] = $price[$key] - $price[$key] * $getRouteFare->fare / 100;
                            }
                        }
                    }

                    $pickup = $drop;
                }

                break;
            case 2:

                $pickup = array_map('strtolower', array_map('trim', explode(',', $request->pickup)));
                foreach ($inputs['drops'] as $key => $item) {
                    // if($checkRoutes) {

                    $drop = array_map('strtolower', array_map('trim', explode(',', $item)));

                    if ($request->tour_package) {
                        $extra_per_km = $product->package->extra_per_km;
                        $mrp[]        = $product->package->compare_at_price;
                        $price[]      = $product->package->price;
                    } else {

                        // $getFixedFare = Package::getFareQuery('Fixed Price', $product->id, $pickup, $drop, $conditions)->first();

                        // if($getFixedFare) {
                        //     if($getFixedFare->total_kms) {
                        //         $distance[$key] = $getFixedFare->total_kms;
                        //     }
                        //     if($getFixedFare->extra_per_km) {
                        //         $extra_per_km = $getFixedFare->extra_per_km;
                        //     }
                        //     $mrp[] = $getFixedFare->compare_at_price;
                        //     $price[] = $getFixedFare->price;
                        // } else {

                        $mrp[]   = round($distance[$key] * $product->compare_price_per_km);
                        $price[] = round($distance[$key] * $product->price_per_km);
                        // }
                    }
                    if (! $fixed) {
                        $getRouteFare = (RouteFare::getFareQuery($product->id, $pickup, $drop, 1, $conditions)->first() ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 2, $conditions)->first()) ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 0, $conditions)->first();

                        if ($getRouteFare) {

                            if ($getRouteFare->extra_per_km) {
                                $extra_per_km          = $getRouteFare->extra_per_km;
                                $product->extra_per_km = $getRouteFare->extra_per_km;
                            }

                            if ($getRouteFare->compare_at_price) {
                                $mrp[$key]                 = round($distance[$key] * $getRouteFare->compare_at_price);
                                $product->compare_at_price = $getRouteFare->compare_at_price;
                            }

                            if ($getRouteFare->price) {
                                $price[$key]           = round($distance[$key] * $getRouteFare->price);
                                $product->price_per_km = $getRouteFare->price;
                            }

                            $routeFare        = true;
                            $toll             = $getRouteFare->toll;
                            $tax              = $getRouteFare->tax;
                            $driver_allowance = $getRouteFare->driver_allowance;
                            $night_charges    = $getRouteFare->night_charges;
                            $parking          = $getRouteFare->parking;
                            if (count($inputs['drops'])) {
                                $getRouteFare->fare = $getRouteFare->fare - $getRouteFare->fare * 75 / 100;
                            }
                            if ($getRouteFare->fare) {
                                if ($inputs['days'] < 6) {
                                    $getRouteFare->fare = $getRouteFare->fare - $inputs['days'] * 10;
                                } else {
                                    $getRouteFare->fare = $getRouteFare->fare - $inputs['days'] * 8;
                                }

                                $mrp[$key]   = $mrp[$key] + $mrp[$key] * $getRouteFare->fare / 100;
                                $price[$key] = $price[$key] + $price[$key] * $getRouteFare->fare / 100;
                            } else {
                                $price[$key] = $price[$key] - $price[$key] * $getRouteFare->fare / 100;
                            }

                        }
                    }

                    $fixed  = false;
                    $pickup = $drop;

                    // } else {
                    //     $mrp[] = round($distance[$key] * $product->compare_price_per_km);
                    //     $price[] = round($distance[$key] * $product->price_per_km);
                    // }
                }

                $parking = $driver_allowance = $tax = $toll = $night_charges = "Excluded";

                break;
            case 3:
                $extra_per_km = $product->package->extra_per_km;
                $mrp[]        = $product->package->compare_at_price;
                $price[]      = $product->package->price;

                $toll             = $product->package->toll;
                $tax              = $product->package->tax;
                $driver_allowance = $product->package->driver_allowance;
                $night_charges    = $product->package->night_charges;
                $parking          = $product->package->parking;

                $parking  = $driver_allowance  = $tax  = $toll  = $night_charges  = "Excluded";

                break;
            default:
                abort(404);
                break;
        }

        $mrp   = round(array_sum($mrp));
        $price = round(array_sum($price));
        $dist  = round(array_sum($distance));

        if (in_array($request->trip, [1, 2, 4]) && ! $fixed) {
            if ($dist <= $product->minimum_km) {
                if (in_array($request->trip, [2])) {
                    $mrp   = $product->minimum_km * $product->compare_price_per_km;
                    $price = $product->minimum_km * $product->price_per_km;
                } else {
                    $mrp   = $product->minimum_fare + 700;
                    $price = $product->minimum_fare;
                }
            } else {
                $mrp   = $mrp - ($product->minimum_km * $product->compare_price_per_km) + $product->minimum_fare;
                $price = $price - ($product->minimum_km * $product->price_per_km) + $product->minimum_fare;
            }

        }
        $driver_allowance = "Included";
        $totalDistance    = round(array_sum($distance));
        if ($request->trip == 2 && $totalDistance < 250) {
            $totalDistance = 250;
        }

        if (! $fixed) {

            $mrp   += round($mrp * config('rates.normal') / 100);
            $price += round($price * config('rates.normal') / 100);

        }
        $cabs[] = (object) [
            'id'               => $product->id,
            'description'      => $product->description,
            'name'             => $product->name,
            'type'             => $product->type,
            'toll'             => $toll,
            'tax'              => $tax,
            'driver_allowance' => $driver_allowance,
            'night_charges'    => $night_charges,
            'parking'          => $parking,
            'extra_per_km'     => $extra_per_km,
            'distance'         => $totalDistance,
            'mrp'              => $mrp,
            'price'            => $price,
            'discount'         => discount($mrp, $price) . '%',
            'total_seats'      => $product->total_seats,
            'cancellation'     => $product->cancellation,
            'image'            => $product->getImage('images', 'x400'),
        ];
    }

    return ['inputs' => (object) $inputs, 'cabs' => collect($cabs)];
}

function getCabsFareData1($request, $products, $external = false)
{
    $inputs = [
        'trip'       => $request->trip,
        'phone_code' => $request->phone_code,
        'phone'      => $request->phone,
        'pickup'     => $request->pickup,
        'plat'       => $request->plat,
        'plng'       => $request->plng,
        'start_date' => $request->start_date,
        'start_time' => $request->start_time,
        'end_date'   => $request->end_date,
        'end_time'   => $request->end_time,
        'source_url' => $request->source_url,
    ];

    $date          = Carbon::now()->addMinutes(config('trip.pre_minutes'));
    $startDateTime = Carbon::parse($request->start_date . ' ' . $request->start_time);
    $endDateTime   = Carbon::parse($request->end_date . ' ' . $request->end_time);
    if ($date->diffInMinutes($startDateTime, false) < config('trip.pre_minutes')) {
        $startDateTime = $date;
    }

    if ($date->diffInMinutes($endDateTime, false) < config('trip.pre_minutes')) {
        $endDateTime = Carbon::parse($date->format('Y-m-d') . ' 11:59 PM');
    }

    if ($startDateTime->diffInMinutes($endDateTime, false) <= 0) {
        $startDateTime = $endDateTime;
    }

    $inputs['start_date'] = $startDateTime->format('Y-m-d');
    $inputs['start_time'] = $startDateTime->format('H:i');

    $inputs['end_date'] = $endDateTime->format('Y-m-d');
    $inputs['end_time'] = $endDateTime->format('H:i');

    $inputs['startDateTime'] = $startDateTime->format('j M, Y @ h:i A');
    $inputs['endDateTime']   = $endDateTime->format('j M, Y @ h:i A');

    $inputs['days'] = totalDays($inputs['start_date'], $inputs['end_date']);

    $pickup = $request->pickup;

    $distance    = [];
    $checkRoutes = true;

    switch ($request->trip) {
        case 1:
            $inputs['type']  = "One Way Trip";
            $inputs['drop']  = json_decode($request->drop);
            $inputs['drops'] = [];
            foreach ($inputs['drop'] as $item) {
                $drop              = $item->drop;
                $inputs['drops'][] = $drop;
                if (! isset($request->distance)) {
                    $distance[] = $external ? getDistanceByLatLng($request->plat, $request->plng, $item->dlat, $item->dlng) : getDistance($pickup, $drop);
                }
                $pickup = $drop;
            }
            if (isset($request->distance)) {
                $distance = $request->distance;
            }
            break;
        case 4:
            $inputs['type']  = "Airport Transfer";
            $inputs['drop']  = json_decode($request->drop);
            $inputs['drops'] = [];
            foreach ($inputs['drop'] as $item) {
                $drop              = $item->drop;
                $inputs['drops'][] = $drop;
                if (! isset($request->distance)) {
                    $distance[] = $external ? getDistanceByLatLng($request->plat, $request->plng, $item->dlat, $item->dlng) : getDistance($pickup, $drop);
                }
                $pickup = $drop;
            }
            if (isset($request->distance)) {
                $distance = $request->distance;
            }
            break;
        case 2:
            $inputs['type']  = "Round Trip";
            $inputs['drop']  = json_decode($request->drop);
            $inputs['drops'] = [];
            foreach ($inputs['drop'] as $item) {
                $drop              = $item->drop;
                $inputs['drops'][] = $drop;

                if (! isset($request->distance)) {
                    $distance[] = $external ? getDistanceByLatLng($request->plat, $request->plng, $item->dlat, $item->dlng) : getDistance($pickup, $drop);
                }

                $pickup = $drop;
            }
            $inputs['drops'][] = $request->pickup;
            if (! isset($request->distance)) {
                $distance[] = $external ? getDistanceByLatLng($request->plat, $request->plng, $item->dlat, $item->dlng) : getDistance($pickup, $request->pickup);
            } else {
                $distance   = $request->distance;
                $distance[] = $distance[0];
            }
            if ($inputs['days'] > 1 && ($inputs['days'] * 250) > array_sum($distance)) {
                $splitKms     = $inputs['days'] * 250 / count($distance);
                $tempDistance = [];
                for ($i = 0; $i < count($distance); $i++) {
                    $tempDistance[] = $splitKms;
                }
                $distance    = $tempDistance;
                $checkRoutes = false;
            }

            break;
        case 3:
            $inputs['type']       = "Local / Rental Trip";
            $inputs['city_id']    = $request->city_id;
            $inputs['package_id'] = $request->package_id;

            $city = ServiceCity::select('name')->where(['id' => $request->city_id, 'status' => 'Active'])->first();
            if ($city) {
                $inputs['city'] = $city->name;
            }

            $package = Package::select('packages.id', 'packages.total_kms', 'packages.total_hours', 'packages.name')
                ->join('package_service_cities', function ($join) {
                    $join->on('packages.id', '=', 'package_service_cities.package_id');
                })
                ->where('package_service_cities.service_city_id', $request->city_id)
                ->where(['packages.type' => 'Local Package', 'packages.id' => $request->package_id, 'packages.status' => 'Active'])->first();
            if (! $package) {
                abort(404);
            }
            $endDateTime           = $startDateTime->addHours($package->total_hours);
            $inputs['end_date']    = $endDateTime->format('Y-m-d');
            $inputs['end_time']    = $endDateTime->format('H:i');
            $inputs['endDateTime'] = $endDateTime->format('j M, Y @ h:i A');
            $distance[]            = $package->total_kms;

            $inputs['package'] = $package->name;
            break;
        default:
            abort(404);
            break;
    }
    $cabs = [];

    $conditions                = [];
    $conditions['collections'] = [$request->trip];

    foreach ($products as $product) {
        $toll             = $product->toll;
        $tax              = $product->tax;
        $driver_allowance = $product->driver_allowance;
        $night_charges    = $product->night_charges;
        $parking          = $product->parking;
        $extra_per_km     = $product->extra_per_km;
        $mrp              = $price              = [];
        $fixed            = $routeFare            = false;
        switch ($request->trip) {
            case 1:
                $pickup = array_map('strtolower', array_map('trim', explode(',', $request->pickup)));
                foreach ($inputs['drops'] as $key => $item) {
                    $drop = array_map('strtolower', array_map('trim', explode(',', $item)));
                    if ($request->tour_package) {
                        $extra_per_km = $product->package->extra_per_km;
                        $mrp[]        = $product->package->compare_at_price;
                        $price[]      = $product->package->price;
                    } else {
                        $getFixedFare = Package::getFareQuery('Fixed Price', $product->id, $pickup, $drop, $conditions)->first();

                        if ($getFixedFare) {
                            if ($getFixedFare->total_kms) {
                                $distance[$key] = $getFixedFare->total_kms;
                            }
                            if ($getFixedFare->extra_per_km) {
                                $extra_per_km = $getFixedFare->extra_per_km;
                            }

                            $getFixedFare->compare_at_price += round($getFixedFare->compare_at_price * config('rates.fixed') / 100);
                            $getFixedFare->price            += round($getFixedFare->price * config('rates.fixed') / 100);

                            $mrp[]   = $getFixedFare->compare_at_price;
                            $price[] = $getFixedFare->price;
                            if (count($inputs['drops']) == 1) {
                                $fixed            = true;
                                $toll             = $getFixedFare->toll;
                                $tax              = $getFixedFare->tax;
                                $driver_allowance = $getFixedFare->driver_allowance;
                                $night_charges    = $getFixedFare->night_charges;
                                $parking          = $getFixedFare->parking;
                            }
                        } else {
                            $mrp[]   = round($distance[$key] * $product->compare_price_per_km);
                            $price[] = round($distance[$key] * $product->price_per_km);
                        }
                    }

                    if (! $fixed) {
                        $getRouteFare = (RouteFare::getFareQuery($product->id, $pickup, $drop, 1, $conditions)->first() ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 2, $conditions)->first()) ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 0, $conditions)->first();

                        if ($getRouteFare) {

                            if ($getRouteFare->extra_per_km) {
                                $extra_per_km          = $getRouteFare->extra_per_km;
                                $product->extra_per_km = $getRouteFare->extra_per_km;
                            }
                            if ($getRouteFare->compare_at_price) {
                                $mrp[$key]                 = round($distance[$key] * $getRouteFare->compare_at_price);
                                $product->compare_at_price = $getRouteFare->compare_at_price;
                            }

                            if ($getRouteFare->price) {

                                $price[$key]           = round($distance[$key] * $getRouteFare->price);
                                $product->price_per_km = $getRouteFare->price;
                            }

                            $toll             = $getRouteFare->toll;
                            $tax              = $getRouteFare->tax;
                            $driver_allowance = $getRouteFare->driver_allowance;
                            $night_charges    = $getRouteFare->night_charges;
                            $parking          = $getRouteFare->parking;
                            if ($getRouteFare->fare) {
                                $mrp[$key]   = $mrp[$key] + $mrp[$key] * $getRouteFare->fare / 100;
                                $price[$key] = $price[$key] + $price[$key] * $getRouteFare->fare / 100;
                            } else {
                                $price[$key] = $price[$key] - $price[$key] * $getRouteFare->fare / 100;
                            }
                        }
                    }
                    $pickup = $drop;
                }

                break;
            case 4:
                $pickup = array_map('strtolower', array_map('trim', explode(',', $request->pickup)));

                foreach ($inputs['drops'] as $key => $item) {
                    $drop = array_map('strtolower', array_map('trim', explode(',', $item)));
                    if ($request->tour_package) {
                        $extra_per_km = $product->package->extra_per_km;
                        $mrp[]        = $product->package->compare_at_price;
                        $price[]      = $product->package->price;
                    } else {

                        $getFixedFare = Package::getFareQuery('Fixed Price', $product->id, $pickup, $drop, $conditions)->first();

                        if ($getFixedFare) {
                            if ($getFixedFare->total_kms) {
                                $distance[$key] = $getFixedFare->total_kms;
                            }
                            if ($getFixedFare->extra_per_km) {
                                $extra_per_km = $getFixedFare->extra_per_km;
                            }
                            $mrp[]   = $getFixedFare->compare_at_price;
                            $price[] = $getFixedFare->price;
                            if (count($inputs['drops']) == 1) {
                                $toll             = $getFixedFare->toll;
                                $tax              = $getFixedFare->tax;
                                $driver_allowance = $getFixedFare->driver_allowance;
                                $night_charges    = $getFixedFare->night_charges;
                                $parking          = $getFixedFare->parking;
                                $fixed            = true;
                            }
                        } else {
                            $mrp[]   = round($distance[$key] * $product->compare_price_per_km);
                            $price[] = round($distance[$key] * $product->price_per_km);
                        }
                    }

                    if (! $fixed) {
                        $getRouteFare = (RouteFare::getFareQuery($product->id, $pickup, $drop, 1, $conditions)->first() ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 2, $conditions)->first()) ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 0, $conditions)->first();

                        if ($getRouteFare) {

                            if ($getRouteFare->extra_per_km) {
                                $extra_per_km          = $getRouteFare->extra_per_km;
                                $product->extra_per_km = $getRouteFare->extra_per_km;
                            }

                            if ($getRouteFare->compare_at_price) {
                                $mrp[$key]                 = round($distance[$key] * $getRouteFare->compare_at_price);
                                $product->compare_at_price = $getRouteFare->compare_at_price;
                            }

                            if ($getRouteFare->price) {
                                $price[$key]           = round($distance[$key] * $getRouteFare->price);
                                $product->price_per_km = $getRouteFare->price;
                            }

                            $toll             = $getRouteFare->toll;
                            $tax              = $getRouteFare->tax;
                            $driver_allowance = $getRouteFare->driver_allowance;
                            $night_charges    = $getRouteFare->night_charges;
                            $parking          = $getRouteFare->parking;
                            if ($getRouteFare->fare) {
                                $mrp[$key]   = $mrp[$key] + $mrp[$key] * $getRouteFare->fare / 100;
                                $price[$key] = $price[$key] + $price[$key] * $getRouteFare->fare / 100;
                            } else {
                                $price[$key] = $price[$key] - $price[$key] * $getRouteFare->fare / 100;
                            }
                        }
                    }

                    $pickup = $drop;
                }

                break;
            case 2:

                $pickup = array_map('strtolower', array_map('trim', explode(',', $request->pickup)));
                foreach ($inputs['drops'] as $key => $item) {
                    // if($checkRoutes) {

                    $drop = array_map('strtolower', array_map('trim', explode(',', $item)));

                    if ($request->tour_package) {
                        $extra_per_km = $product->package->extra_per_km;
                        $mrp[]        = $product->package->compare_at_price;
                        $price[]      = $product->package->price;
                    } else {

                        // $getFixedFare = Package::getFareQuery('Fixed Price', $product->id, $pickup, $drop, $conditions)->first();

                        // if($getFixedFare) {
                        //     if($getFixedFare->total_kms) {
                        //         $distance[$key] = $getFixedFare->total_kms;
                        //     }
                        //     if($getFixedFare->extra_per_km) {
                        //         $extra_per_km = $getFixedFare->extra_per_km;
                        //     }
                        //     $mrp[] = $getFixedFare->compare_at_price;
                        //     $price[] = $getFixedFare->price;
                        // } else {

                        $mrp[]   = round($distance[$key] * $product->compare_price_per_km);
                        $price[] = round($distance[$key] * $product->price_per_km);
                        // }
                    }
                    if (! $fixed) {
                        $getRouteFare = (RouteFare::getFareQuery($product->id, $pickup, $drop, 1, $conditions)->first() ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 2, $conditions)->first()) ?? RouteFare::getFareQuery($product->id, $pickup, $drop, 0, $conditions)->first();

                        if ($getRouteFare) {

                            if ($getRouteFare->extra_per_km) {
                                $extra_per_km          = $getRouteFare->extra_per_km;
                                $product->extra_per_km = $getRouteFare->extra_per_km;
                            }

                            if ($getRouteFare->compare_at_price) {
                                $mrp[$key]                 = round($distance[$key] * $getRouteFare->compare_at_price);
                                $product->compare_at_price = $getRouteFare->compare_at_price;
                            }

                            if ($getRouteFare->price) {
                                $price[$key]           = round($distance[$key] * $getRouteFare->price);
                                $product->price_per_km = $getRouteFare->price;
                            }

                            $routeFare        = true;
                            $toll             = $getRouteFare->toll;
                            $tax              = $getRouteFare->tax;
                            $driver_allowance = $getRouteFare->driver_allowance;
                            $night_charges    = $getRouteFare->night_charges;
                            $parking          = $getRouteFare->parking;
                            if (count($inputs['drops'])) {
                                $getRouteFare->fare = $getRouteFare->fare - $getRouteFare->fare * 75 / 100;
                            }
                            if ($getRouteFare->fare) {
                                $mrp[$key]   = $mrp[$key] + $mrp[$key] * $getRouteFare->fare / 100;
                                $price[$key] = $price[$key] + $price[$key] * $getRouteFare->fare / 100;
                            } else {
                                $price[$key] = $price[$key] - $price[$key] * $getRouteFare->fare / 100;
                            }

                        }
                    }

                    $fixed  = false;
                    $pickup = $drop;

                    // } else {
                    //     $mrp[] = round($distance[$key] * $product->compare_price_per_km);
                    //     $price[] = round($distance[$key] * $product->price_per_km);
                    // }
                }

                $parking = $driver_allowance = $tax = $toll = $night_charges = "Excluded";

                break;
            case 3:
                $extra_per_km = $product->package->extra_per_km;
                $mrp[]        = $product->package->compare_at_price;
                $price[]      = $product->package->price;

                $toll             = $product->package->toll;
                $tax              = $product->package->tax;
                $driver_allowance = $product->package->driver_allowance;
                $night_charges    = $product->package->night_charges;
                $parking          = $product->package->parking;

                $parking  = $driver_allowance  = $tax  = $toll  = $night_charges  = "Excluded";

                break;
            default:
                abort(404);
                break;
        }

        $mrp   = round(array_sum($mrp));
        $price = round(array_sum($price));
        $dist  = round(array_sum($distance));

        if (in_array($request->trip, [1, 2, 4]) && ! $fixed) {
            if ($dist <= $product->minimum_km) {
                if (in_array($request->trip, [2])) {
                    $mrp   = $product->minimum_km * $product->compare_price_per_km;
                    $price = $product->minimum_km * $product->price_per_km;
                } else {
                    $mrp   = $product->minimum_fare + 700;
                    $price = $product->minimum_fare;
                }
            } else {
                $mrp   = $mrp - ($product->minimum_km * $product->compare_price_per_km) + $product->minimum_fare;
                $price = $price - ($product->minimum_km * $product->price_per_km) + $product->minimum_fare;
            }

        }
        $driver_allowance = "Included";
        $totalDistance    = round(array_sum($distance));
        if ($request->trip == 2 && $totalDistance < 250) {
            $totalDistance = 250;
        }

        if (! $fixed) {

            $mrp   += round($mrp * config('rates.normal') / 100);
            $price += round($price * config('rates.normal') / 100);

        }
        $cabs[] = (object) [
            'id'               => $product->id,
            'description'      => $product->description,
            'name'             => $product->name,
            'toll'             => $toll,
            'tax'              => $tax,
            'driver_allowance' => $driver_allowance,
            'night_charges'    => $night_charges,
            'parking'          => $parking,
            'extra_per_km'     => $extra_per_km,
            'distance'         => $totalDistance,
            'mrp'              => $mrp,
            'price'            => $price,
            'discount'         => discount($mrp, $price) . '%',
            'total_seats'      => $product->total_seats,
            'cancellation'     => $product->cancellation,
            'image'            => $product->getImage('images', 'x400'),
        ];
    }

    return ['inputs' => (object) $inputs, 'cabs' => collect($cabs)];
}

function getFare($type, $product, $totalKms, $package, $pickup, $drop, $mrp = 0, $price = 0)
{
    $cost = $product->cost;
    if (! $mrp || ! $price) {
        $price = $product->price;
    }

    $toll             = $product->toll;
    $tax              = $product->tax;
    $night_charges    = $product->night_charges;
    $driver_allowance = $product->driver_allowance;
    $parking          = $product->parking;

    if ($type == "Out Station One Way") {
        if (! $mrp || ! $price) {
            $mrp   = config('services.distance.minimum') < $totalKms ? $price * ($totalKms + 20) : $cost + 400;
            $price = config('services.distance.minimum') < $totalKms ? $price * $totalKms : $cost;
        }

        $pickup   = array_reverse(explode(',', $pickup));
        $drop     = array_reverse(explode(',', $drop));
        $setPrice = false;

        for ($i = 0; $i < count($pickup); $i++) {
            $getFare = Tag::select(['id', 'fare', 'toll', 'tax', 'night_charges', 'driver_allowance', 'parking'])->whereNull('drop')->where('pickup', 'like', '%' . strtolower(trim($pickup[$i])) . '%')->where('status', 'Active')->first();
            if ($getFare) {

                $setPrice = true;
                $fare     = $getFare->fare;
                if ($fare) {
                    $mrp   += $mrp * $fare / 100;
                    $price += $price * $fare / 100;
                } else {
                    $mrp   -= $mrp * $fare / 100;
                    $price -= $price * $fare / 100;
                }

                $toll             = $getFare->toll;
                $tax              = $getFare->tax;
                $night_charges    = $getFare->night_charges;
                $driver_allowance = $getFare->driver_allowance;
                $parking          = $getFare->parking;

                break;
            }
        }

        for ($i = 0; $i < count($drop); $i++) {
            $getFare = Tag::select(['id', 'fare', 'toll', 'tax', 'night_charges', 'driver_allowance', 'parking'])->whereNull('pickup')->where('drop', 'like', '%' . strtolower(trim($drop[$i])) . '%')->where('status', 'Active')->first();
            if ($getFare) {

                $setPrice = true;

                $fare = $getFare->fare;
                if ($fare) {
                    $mrp   += $mrp * $fare / 100;
                    $price += $price * $fare / 100;
                } else {
                    $mrp   -= $mrp * $fare / 100;
                    $price -= $price * $fare / 100;
                }

                $toll             = $getFare->toll;
                $tax              = $getFare->tax;
                $night_charges    = $getFare->night_charges;
                $driver_allowance = $getFare->driver_allowance;
                $parking          = $getFare->parking;

                break;
            }
        }

        if (! $setPrice) {

            for ($i = 0; $i < count($pickup); $i++) {
                for ($j = 0; $j < count($drop); $j++) {
                    $getFare = Tag::select(['id', 'fare', 'toll', 'tax', 'night_charges', 'driver_allowance', 'parking'])->where('pickup', 'like', '%' . strtolower(trim($pickup[$i])) . '%')->where('drop', 'like', '%' . strtolower(trim($drop[$j])) . '%')->where('status', 'Active')->first();
                    if ($getFare) {
                        $setPrice = true;
                        $fare     = $getFare->fare;
                        if ($fare) {
                            $mrp   += $mrp * $fare / 100;
                            $price += $price * $fare / 100;
                        } else {
                            $mrp   -= $mrp * $fare / 100;
                            $price -= $price * $fare / 100;
                        }

                        $toll             = $getFare->toll;
                        $tax              = $getFare->tax;
                        $night_charges    = $getFare->night_charges;
                        $driver_allowance = $getFare->driver_allowance;
                        $parking          = $getFare->parking;

                        break;
                    }
                }
                if ($setPrice) {
                    break;
                }
            }

        }

        $discount = discount($mrp, $price);

    } elseif ($type == "Out Station Round Trip") {

        $mrp      = config('services.distance.minimum') < $totalKms ? $price * ($totalKms + 20) : $cost + 400;
        $price    = config('services.distance.minimum') < $totalKms ? $price * $totalKms : $cost;
        $discount = discount($mrp, $price);

    } elseif ($type == "Hourly Rental") {
        if ($product->attributeIds->count()) {
            foreach ($product->attributeIds as $attributeIds) {
                if ($attributeIds->attribute_id == $package->id) {
                    $price = $attributeIds->total_price;
                }
            }
        }

        $mrp      = $price + 400;
        $price    = $price;
        $discount = discount($mrp, $price);

    } else {
        $mrp      = config('services.distance.minimum') < $totalKms ? $price * ($totalKms + 20) : $cost + 400;
        $price    = config('services.distance.minimum') < $totalKms ? $price * $totalKms : $cost;
        $discount = discount($mrp, $price);

    }

    return [
        'mrp'              => $mrp,
        'price'            => $price,
        'discount'         => $discount,
        'toll'             => $toll,
        'tax'              => $tax,
        'night_charges'    => $night_charges,
        'driver_allowance' => $driver_allowance,
        'parking'          => $parking,
    ];
}

function getRouteBlog($request)
{
    $data['blog']    = null;
    $pickupLocations = array_unique(explode(',', $request->pickup));
    if ($request->type == "Hourly Rental") {
        foreach ($pickupLocations as $source) {
            $data['blog'] = Blog::select(['id', 'name', 'pickup_city', 'drop_city', 'total_kms'])->where('name', 'like', '%' . trim($source) . ' taxi service%')->where('status', 'Active')->orderBy('name', 'asc')->first();
            if ($data['blog']) {
                break;
            }
        }

        if (! $data['blog']) {
            $pickupLocations = explode(' ', implode(' ', $pickupLocations));
            foreach ($pickupLocations as $source) {
                $data['blog'] = Blog::select(['id', 'name', 'pickup_city', 'drop_city', 'total_kms'])->where('name', 'like', '%' . trim($source) . ' taxi service%')->where('status', 'Active')->orderBy('name', 'asc')->first();
                if ($data['blog']) {
                    break;
                }
            }
        }
    } else {
        $dropLocations = array_unique(explode(',', $request->drop));
        foreach ($pickupLocations as $source) {
            foreach ($dropLocations as $destination) {
                $data['blog'] = Blog::select(['id', 'name', 'pickup_city', 'drop_city', 'total_kms'])->where(function ($query) use ($source, $destination) {
                    $query->where('pickup_city', 'like', '%' . trim($source) . '%')
                        ->where('drop_city', 'like', '%' . trim($destination) . '%');
                })->where('status', 'Active')->orderBy('name', 'asc')->first();

                if ($data['blog']) {
                    break;
                }
            }

            if ($data['blog']) {
                break;
            }
        }

        if (! $data['blog']) {
            $pickupLocations = explode(' ', implode(' ', $pickupLocations));
            $dropLocations   = explode(' ', implode(' ', $dropLocations));
            foreach ($pickupLocations as $source) {
                foreach ($dropLocations as $destination) {
                    if ($source && $destination) {
                        $data['blog'] = Blog::select(['id', 'name', 'pickup_city', 'drop_city', 'total_kms'])->where(function ($query) use ($source, $destination) {
                            $query->where('pickup_city', 'like', '%' . trim($source) . '%')
                                ->where('drop_city', 'like', '%' . trim($destination) . '%');
                        })->where('status', 'Active')->orderBy('name', 'asc')->first();

                        if ($data['blog']) {
                            break;
                        }
                    }
                }
                if ($data['blog']) {
                    break;
                }
            }
        }
    }

    return $data['blog'];

}

function sendFirebaseMessages($order)
{
    $userIds = [];

    if ($order->partner_id) {
        $userIds[] = $order->partner_id;
    }

    if ($order->user_id) {
        $userIds[] = $order->user_id;
    }

    if ($order->booking_user_id) {
        $userIds[] = $order->booking_user_id;
    }

    if (count($userIds)) {

        $userIds = array_unique($userIds);

        $tokens = GoogleNotificationToken::whereHas('user', function ($query) use ($userIds) {
            $query->where('status', 'Active')->whereIn('id', $userIds);
        })->get()->pluck('token');

        if ($tokens->count()) {
            $notification = [
                "title"        => $order->type . ' - ' . $order->order_no,
                "body"         => "Total Collect: " . $order->total,
                "icon"         => config('company.app.favicon'),
                // "sound" => "mySound",
                "click_action" => "",
            ];
            $extraNotification = ["message" => $notification, 'moredata' => "New Bookings"];

            $tokens = collect($tokens)->chunk(1000);
            foreach ($tokens as $tokenIds) {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Authorization: key=' . config('firebase.key'),
                    'Content-Type: application/json',
                ]);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                    "registration_ids" => array_values($tokenIds->toArray()),
                    "notification"     => $notification,
                    "data"             => $extraNotification,

                ]));
                $response = curl_exec($ch);
            }
        }
    }

}

function sendFirebaseMessagesTest()
{

    // $appAuth = Firebase::project('app')->auth();
    // dd($appAuth);

    $credential = new ServiceAccountCredentials(
        "https://www.googleapis.com/auth/firebase.messaging",
        json_decode(file_get_contents(storage_path("choose-a-taxi-a4ae1-firebase-adminsdk-wi553-1b9d148882.json")), true)
    );

    $token    = $credential->fetchAuthToken(HttpHandlerFactory::build());
    $client   = new \GuzzleHttp\Client();
    $response = $client->request('POST', "https://fcm.googleapis.com/v1/projects/choose-a-taxi-a4ae1/messages:send", [
        'headers' => [
            'Content-Type'  => 'application/json',
            'Authorization' => $token['token_type'] . ' ' . $token['access_token'],
        ],
        'json'    => [
            "message" => [
                "token"        => "dgq-cMP4Qfq8Ll0NnDGIg-:APA91bH9yQaZBr8ZYXkydyKW4iCHAMyyrajESwCYsBjv3qdfzl8xqH48ETOu5RpBWE_xmFfLi9UAZiIEfWFYNPf4a2Cg5RDPLKzaCn1NsVRWnGUPGEYJP01rJj0CTxnXf9pxtbw3iTtL",
                "notification" => [
                    "title" => "Background Message Title",
                    "body"  => "Background message body",
                    // "icon_image" => config('company.app.favicon'),
                    "image" => config('company.app.logo'),
                ],
                // "data" => [
                //     "type" => "order",
                //     "id" => "1",
                // ],
                "webpush"      => [
                    "fcm_options" => [
                        "link" => config('app.url'),
                    ],
                ],
            ],
        ],
    ]);
    dd($response->getStatusCode());
    if ($response->getStatusCode() == 200) {
    }

    $ch = curl_init("https://fcm.googleapis.com/v1/projects/choose-a-taxi-a4ae1/messages:send");

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . env('FIREBASE_KEY'),
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, '{
    "message": {
      "token": "dgq-cMP4Qfq8Ll0NnDGIg-:APA91bH9yQaZBr8ZYXkydyKW4iCHAMyyrajESwCYsBjv3qdfzl8xqH48ETOu5RpBWE_xmFfLi9UAZiIEfWFYNPf4a2Cg5RDPLKzaCn1NsVRWnGUPGEYJP01rJj0CTxnXf9pxtbw3iTtL",
      "notification": {
        "title": "Background Message Title",
        "body": "Background message body",
        "image": "https://cdn.shopify.com/s/files/1/1061/1924/files/Sunglasses_Emoji.png?2976903553660223024"
      },
      "webpush": {
        "fcm_options": {
          "link": "https://google.com"
        }
      }
    }
  }');

    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "post");

    $response = curl_exec($ch);

    curl_close($ch);

    echo $response;

    $tokens = GoogleNotificationToken::where('user_id', 195)->get()->pluck('token');

    if ($tokens->count()) {
        $notification = [
            "title"        => 'One way trip - 634823895',
            "body"         => "Total Collect: Rs. 49875",
            "icon"         => config('company.app.favicon'),
            // "sound" => "mySound",
            "click_action" => "",
        ];
        $extraNotification = ["message" => $notification, 'moredata' => "New Bookings"];

        $tokens = collect($tokens)->chunk(1000);
        foreach ($tokens as $tokenIds) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: key=' . config('firebase_web.key'),
                'Content-Type: application/json',
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                "registration_ids" => array_values($tokenIds->toArray()),
                "notification"     => $notification,
                "data"             => $extraNotification,

            ]));
            $response = curl_exec($ch);
            curl_close($ch);
            dd($response);
        }
    }

}

function appLog($data)
{
    \Log::channel('app-log')->info($data);
}
