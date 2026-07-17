<?php

namespace App\Http\Controllers\Api\Partner\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Partner\V1\UserResource;
use App\Models\GoogleNotificationToken;
use App\Models\User;
use App\Models\UserDriver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use DB;

class AuthController extends Controller
{
    /**
     * Registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'phone' => 'required|numeric|digits:10',
        ]);
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
            ]);

            $user = new UserResource(auth()->user());

            return $this->success($user, "You have registered successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * Login
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|digits:10',
        ]);
        try {
            $user = getUser($request);

            $user->otp = rand(1000, 10000);
            $user->save();

            sendOtpSMS($user);

            $message = "OTP sent successfully.";
            return $this->successMessage($message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
    public function resendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|digits:10',
        ]);
        try {
            $user = getUser($request);

            $user->otp = rand(1000, 10000);
            $user->save();

            sendOtpSMS($user);

            $message = "OTP re-sent successfully.";
            return $this->successMessage($message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|digits:10',
            'otp' => 'required',
        ]);

        try {
            $user = getUser($request);
            if (!verifyOtpSMS($user, $request->otp)) {
                return $this->error("Sorry! Entered Wrong OTP");
            }
            $user->otp = null;
            $user->last_login_at = now();
            $user->save();
            if ($request->token) {
                $firebaseToken = GoogleNotificationToken::where('user_id', $user->id)->first();
                $inputs = [
                    'user_id' => $user->id,
                    'token' => $request->token,
                ];
                if ($firebaseToken) {
                    $firebaseToken->update($inputs);
                } else {
                    GoogleNotificationToken::create($inputs);
                }
            }

            $auth = Auth::login($user);

            $user = auth()->user();

            DB::table("oauth_access_tokens")->where('user_id', $user->id)->delete();

            $inputs = ['user_id' => $user->id, 'driver_id' => $user->id];

            if (!UserDriver::where($inputs)->first()) {
                UserDriver::create($inputs);
            }

            if (!$user->hasRole('partner')) {
                $user->addRole(15);
            }

            if (!$user->hasRole('driver')) {
                $user->addRole(16);
            }

            $token = "Bearer " . $user->createToken('Partner token')->accessToken;
            // $token = $user->createToken('Partner token')->plainTextToken;
            $token = $token;
            $data['user'] = new UserResource($user);
            $data['token'] = $token;
            return $this->success($data, "Logged in successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        try {
            $user = $request->user();
            $user->token()->delete();
            $user->update(['last_logout_at' => now()]);
            $message = "You have been successfully logged out.";
            return $this->successMessage($message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function deviceToken(Request $request)
    {
        $request->validate([
            'token' => 'required',
        ]);
        try {

            $firebaseToken = GoogleNotificationToken::where('user_id', auth()->id())->first();
            $inputs = [
                'user_id' => auth()->id(),
                'token' => $request->token,
            ];
            if ($firebaseToken) {
                $firebaseToken->update($inputs);
            } else {
                GoogleNotificationToken::create($inputs);
            }

            return $this->successMessage("Token saved in successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function appVersion()
    {
        try {
            $message = "2.2.3";
            return $this->successMessage($message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
