<?php

namespace App\Http\Controllers\Api\V2;

use AppHttpControllersController;
use App\Models\User;
use App\Models\UserShop;
use Illuminate\Http\Request;
use App\Models\GoogleNotificationToken;
use App\Http\Resources\Api\V1\UserResource;
use App\Http\Resources\Api\V1\ShopResource;

class UserController extends Controller
{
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

    public function shop()
    {
        try {
            $message = "Shop Details";
            if (auth()->user()->shop) {
                $data['shop'] = new ShopResource(auth()->user()->shop);
            } else {
                $data['shop'] = null;
            }

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email,'.$user->id,
            // 'phone' => 'required|string|digits:10|unique:users,phone,'.$user->id,
        ]);

        try {
            $user->update([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'email' => $request->email,
            ]);

            $data['user'] = new UserResource(auth()->user());
            $message = "Profile updated successfully.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function updateShop(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state_id' => 'required|numeric',
            'pin_code' => 'required|numeric',
            'gst_number' => 'nullable|string|max:255',
            'licence_no' => 'nullable|string|max:255',
        ]);

        try {
            $user = auth()->user();

            $inputs = [
                'user_id' => $user->id,
                'name' => $request->name,
                'address' => $request->address,
                'gst_number' => $request->gst_number,
                'state_id' => $request->state_id,
                'pin_code' => $request->pin_code,
                'city' => $request->city,
                'licence_no' => $request->licence_no,
            ];

            if ($user->shop) {
                $user->shop->update($inputs);
                $shop = $user->shop;
            } else {
                $shop = UserShop::create($inputs);
            }

            $data['shop'] = new ShopResource($shop);
            $message = "Shop saved successfully.";

            return $this->success($data, $message);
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

            $message = "Current location updated successfully.";
            $data['user'] = new UserResource(auth()->user());

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function deviceToken(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        try {
            $deviceToken = GoogleNotificationToken::where('token', $request->token)->first();

            if (empty($deviceToken)) {
                GoogleNotificationToken::create([
                    'user_id' => auth()->user()->id,
                    'token' => $request->token,
                ]);
            }

            $message = "Token saved successfully.";

            return $this->successMessage($message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function logout()
    {
        try {
            $user = User::where('id', auth()->id())->first();
            $user->update(['log_off' => now()]);

            auth()->user()->token()->delete();
            $message = "You have been successfully logged out.";

            return $this->successMessage($message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}