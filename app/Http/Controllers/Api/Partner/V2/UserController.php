<?php
namespace App\Http\Controllers\Api\Partner\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Partner\V2\SliderResource;
use App\Http\Resources\Api\Partner\V2\UserResource;
use App\Models\City;
use App\Models\NotificationPreference;
use App\Models\OfferCab;
use App\Models\Order;
use App\Models\Product;
use App\Models\Slider;
use App\Models\Type;
use App\Models\User;
use App\Models\UserDriver;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public $msg;

    public function __construct()
    {
        $this->msg = "Driver";
    }

    public function dashboard(Request $request)
    {
        try {

            $user = auth()->user();

            $user->latitude = $request->latitude;
            $user->longitude = $request->longitude;
            $user->current_location = $request->current_location;
            $user->last_login_at = now();
            $user->save();
            $data['user'] = new UserResource($user);
            $data['profile'] = false;
            $profile = [
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'driving_license_number' => $user->driving_license_number,
                'aadhar_card_number' => $user->aadhar_card_number,
                'image' => $user->getImage('image', 'x200'),
                'aadhar_card_image' => $user->getImage('aadhar_card_image', 'x200'),
                'aadhar_card_image2' => $user->getImage('aadhar_card_image2', 'x200'),
                'driving_license_image' => $user->getImage('driving_license_image', 'x200'),
            ];

            foreach ($profile as $value) {

                if (!$value) {
                    $data['profile'] = true;
                }
            }

            $data['sliders'] = SliderResource::collection(Slider::where(['status' => 'Active', 'type' => 'Partner App'])->get());

            $data['bookingsNewCount'] = Order::whereNull('partner_id')->where(DB::raw("CONCAT(`start_date`,' ', `start_time`)"), '>=', Carbon::now()->format('Y-m-d H:i:s'))->whereIn('status', ['Booking Confirmed', 'Booking Accepted'])->where('show_in_app', 'Yes')->count();
            // ->where(DB::raw("CONCAT(`start_date`,' ', `start_time`)"), '>=', Carbon::now()->subDays(5)->format('Y-m-d H:i:s'))
            $data['bookingsAcceptedCount'] = Order::where('partner_id', $user->id)->where('status', 'Booking Accepted')->where('show_in_app', 'Yes')->count();

            $data['bookingsActiveCount'] = Order::where('partner_id', $user->id)->where(DB::raw("CONCAT(`start_date`,' ', `start_time`)"), '<=', Carbon::now()->format('Y-m-d H:i:s'))->where(DB::raw("CONCAT(`end_date`,' ', `end_time`)"), '>=', Carbon::now()->format('Y-m-d H:i:s'))->where('show_in_app', 'Yes')->count();

            $data['bookingsCompletedCount'] = Order::where('partner_id', $user->id)->where(DB::raw("CONCAT(`end_date`,' ', `end_time`)"), '<=', Carbon::now()->format('Y-m-d H:i:s'))->where('status', 'Booking Completed')->where('show_in_app', 'Yes')->count();

            $data['bookingsPostedCount'] = Order::where('creator_id', $user->id)->where(DB::raw("CONCAT(`start_date`,' ', `start_time`)"), '>=', Carbon::now()->format('Y-m-d H:i:s'))->count();

            $data['bookingsAssignedCount'] = Order::where('driver_id', $user->id)->whereIn('orders.status', ['Booking Accepted', 'Booking Completed'])->where('show_in_app', 'Yes')->count();
            $conditions = [];
            $conditions['user_id'] = auth()->id();
            $data['driversCount'] = User::getDrivers($request, $conditions)->whereHasRole(['driver'])->count();

            $data['carsCount'] = Product::where(['user_id' => $conditions['user_id'], 'booking' => "Yes"])->count();

            $data['offeringCabsCount'] = OfferCab::whereNull('order_id')->where(DB::raw("CONCAT(`end_date`,' ', `end_time`)"), '>=', Carbon::now()->format('Y-m-d H:i:s'))->count();

            $data['rewards'] = (int) Order::where('creator_id', $user->id)->sum('rewards');

            return $this->success($data, "List found.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'page' => 'required|numeric',
            'limit' => 'numeric',
        ]);

        try {
            $conditions = [];
            $conditions['user_id'] = auth()->id();
            $users = User::getDrivers($request, $conditions)->paginate($request->limit ? $request->limit : config('app.records_limit'));

            $data['users'] = UserResource::collection($users);
            $data['count'] = UserResource::collection($users);
            $data['hasData'] = User::getDrivers($request, $conditions)->count() > config('app.records_limit') * $request->page ? true : false;

            return $this->success($data, "List found.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
        ]);

        try {

            $user = User::where('phone', $request->phone)->first();

            if (!$user) {
                $user = User::create([
                    'phone' => $request->phone,
                    'status' => 'Active',
                ]);
            }
            $data['id'] = $user->id;
            $data['locked'] = $user->locked;
            $inputs = ['user_id' => auth()->id(), 'driver_id' => $user->id];

            $checkUser = UserDriver::where($inputs)->first();

            if ($checkUser) {
                return $this->success($data, $this->msg . " added successfully.");
            }

            UserDriver::create($inputs);

            if (!$user->hasRole('user')) {
                $user->addRole(7);
            }

            if (!$user->hasRole('partner')) {
                $user->addRole(15);
            }

            if (!$user->hasRole('driver')) {
                $user->addRole(16);
            }
            return $this->success($data, $this->msg . " added successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $rules = [
            'id' => 'required|numeric',
            'name' => 'required|string|max:255',
            'phone' => 'required|numeric|digits:10',
            'aadhar_card_number' => 'required|digits:12',
            'driving_license_number' => 'required|string',
        ];

        $conditions['user_id'] = auth()->id();

        if ($request->id == $conditions['user_id']) {
            $rules['email'] = 'required|string|email|max:255';
        }

        $request->validate($rules);

        try {
            $data = [];
            $user = User::getDrivers(new Request(), $conditions)->where('users.id', $request->id)->first();

            if (!$user) {
                return $this->error($this->msg . " not found.");
            }

            if ($user->locked == "Yes") {
                return $this->error($this->msg . " profile is locked.");
            }

            $inputs = [
                'name' => $request->name,
                'aadhar_card_number' => $request->aadhar_card_number,
                'driving_license_number' => $request->driving_license_number,
                'locked' => 'No',
            ];

            if ($request->id == $conditions['user_id']) {
                $inputs['email'] = $request->email;
            }

            $user->update($inputs);

            ini_set('upload_max_filesize', 100);
            ini_set('post_max_size', 200);
            ini_set('max_execution_time', 500);
            ini_set('memory_limit', '512M');

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($user->getMedia('image')->count()) {
                    $user->clearMediaCollection('image');
                }

                if (env('MEDIA_UPLOAD') == "s3") {
                    $user->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $user->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            if ($request->hasFile('aadhar_card_image') && $request->file('aadhar_card_image')->isValid()) {
                if ($user->getMedia('aadhar_card_image')->count()) {
                    $user->clearMediaCollection('aadhar_card_image');
                }

                if (env('MEDIA_UPLOAD') == "s3") {
                    $user->addMediaFromRequest('aadhar_card_image')->usingFileName(time() . '.' . $request->aadhar_card_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('aadhar_card_image', 's3');
                } else {
                    $user->addMediaFromRequest('aadhar_card_image')->usingFileName(time() . '.' . $request->aadhar_card_image->extension())->toMediaCollection('aadhar_card_image');
                }
            }

            if ($request->hasFile('aadhar_card_image2') && $request->file('aadhar_card_image2')->isValid()) {
                if ($user->getMedia('aadhar_card_image2')->count()) {
                    $user->clearMediaCollection('aadhar_card_image2');
                }

                if (env('MEDIA_UPLOAD') == "s3") {
                    $user->addMediaFromRequest('aadhar_card_image2')->usingFileName(time() . '.' . $request->aadhar_card_image2->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('aadhar_card_image2', 's3');
                } else {
                    $user->addMediaFromRequest('aadhar_card_image2')->usingFileName(time() . '.' . $request->aadhar_card_image2->extension())->toMediaCollection('aadhar_card_image2');
                }
            }

            if ($request->hasFile('driving_license_image') && $request->file('driving_license_image')->isValid()) {
                if ($user->getMedia('driving_license_image')->count()) {
                    $user->clearMediaCollection('driving_license_image');
                }

                if (env('MEDIA_UPLOAD') == "s3") {
                    $user->addMediaFromRequest('driving_license_image')->usingFileName(time() . '.' . $request->driving_license_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('driving_license_image', 's3');
                } else {
                    $user->addMediaFromRequest('driving_license_image')->usingFileName(time() . '.' . $request->driving_license_image->extension())->toMediaCollection('driving_license_image');
                }
            }

            $data['user'] = new UserResource($user);

            $message = $this->msg . " saved successfully.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $conditions['user_id'] = auth()->id();

            $user = User::getDrivers(new Request(), $conditions)->where('users.id', $id)->first();

            if (!$user) {
                return $this->error($this->msg . " details not found.");
            }

            $data['user'] = new UserResource($user);
            $message = $this->msg . " details.";
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            if ($id == 1) {
                return $this->error("Sorry! You don't have permission to delete this driver.");
            }

            if (auth()->id() == $id) {
                return $this->error("Sorry! You can delete itself.");
            }

            UserDriver::where(['user_id' => auth()->id(), 'driver_id' => $id])->delete();
            $message = $this->msg . " deleted successfully.";
            return $this->successMessage($message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function notificationPreferences()
    {
        try {
            $message = "Notification Preferences Details";

            $data['notificationPreference'] = NotificationPreference::where('user_id', auth()->id())->first();

            $data['tripTypes'] = [
                ['label' => 'Local Trip', 'value' => 'Local Trip'],
                ['label' => 'One Way Trip', 'value' => 'One Way Trip'],
                ['label' => 'Round Trip', 'value' => 'Round Trip'],
                ['label' => 'Hourly / Rental', 'value' => 'Local / Rental Trip'],
                ['label' => 'Airport Transfer', 'value' => 'Airport Transfer'],
                ['label' => 'All', 'value' => 'All'],
            ];

            $data['vehicles'] = Type::select('name')->where('status', 'Active')->orderBy('name', 'asc')->limit('5')->get();
            $data['cities'] = City::select('name')->where('status', 'Active')->orderBy('name', 'asc')->get();

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function updateNotificationPreferences(Request $request)
    {

        $request->validate([
            'vehicle_types' => 'array',
            'trip_types' => 'array',
            'pickup_locations' => 'array',
            'drop_locations' => 'array',
            'is_enabled' => 'required|boolean',
        ]);

        try {

            // $input = [
            //     'user_id'           => auth()->id(),
            //     'vehicle_types'     => ['SUV', 'Sedan'],
            //     'trip_types'        => ['Round Trip'],
            //     'pickup_locations'  => ['Delhi'],
            //     'drop_locations'    => ['Chennai'],
            // ];

            $input = [
                'vehicle_types' => $request->vehicle_types,
                'trip_types' => $request->trip_types,
                'pickup_locations' => $request->pickup_locations,
                'drop_locations' => $request->drop_locations,
                'is_enabled' => $request->is_enabled,
            ];

            $notificationPreference = NotificationPreference::where('user_id', auth()->id())->first();
            if ($notificationPreference) {
                $notificationPreference->update($input);
            } else {
                $notificationPreference = NotificationPreference::create($input);
            }

            $data['notificationPreference'] = $notificationPreference;

            return $this->success($data, "Notification preferences set successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function profile()
    {
        try {
            $message = "User Details";
            $data['user'] = new UserResource(auth()->user());
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function updateProfile(Request $request)
    {
        $request->validate(User::rulesDriver());

        try {
            $user = auth()->user();

            User::saveDriver($request, $user);

            $data['user'] = new UserResource(auth()->user());

            $message = "Profile updated successfully.";

            return $this->successMessage($message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function updateCurrentLocation(Request $request)
    {
        $request->validate([
            'longitude' => 'required',
            'latitude' => 'required',
            'current_location' => 'required',
        ]);

        try {
            $user = auth()->user();

            $user->longitude = $request->longitude;
            $user->latitude = $request->latitude;
            $user->current_location = $request->current_location;
            $user->save();

            return $this->successMessage("Current location updated successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

}