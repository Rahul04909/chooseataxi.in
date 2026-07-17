<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\Api\V1\UserResource;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
            'phone' => 'required|numeric|digits:10'
        ]);
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password)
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
            'phone' => 'required|numeric|digits:10'
        ]);
        try {
            $user = User::where(['phone' => $request->phone, 'type' => 'User', 'status' => 'Active', 'verify' => 'Verified'])->first();

            if (!$user) {
                return $this->error("Sorry! Phone number doesn't exist.");
            }

            $user->otp_sms = rand(1000, 10000);
            $user->save();

            $this->sendSms($user->phone, $user->otp_sms);

            $message = "OTP sent successfully.";
            return $this->successMessage($message);
        } catch (Exception $e) {
            dd($e->getMessage());
            return $this->error($e->getMessage());
        }
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|digits:10'
        ]);
        try {
            $user = User::where(['phone' => $request->phone, 'type' => 'User','status' => 'Active', 'verify' => 'Verified'])->first();

            if (!$user) {
                return  $this->error("Sorry! Phone number doesn't exist.");
            }

            $user->otp_sms = rand(1000, 10000);
            $user->save();
            $this->sendSms($user->phone, $user->otp_sms);

            return $this->successMessage("OTP re-sent successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function sendSms($phone, $otp)
    {
        try {
            $message = urlencode("Use OTP " . $otp . " to log into your KART4U account. Do not share the OTP with anyone.");

            // $client = new \GuzzleHttp\Client();

            // $response = $client->request('GET', env('SMS_API_URL').'?authkey='.env('SMS_KEY').'&mobiles='.$phone.'&message='.$message.'&sender='.env('SENDER_ID').'&route='.env('SMS_ROUTE_TR').'&Template_ID=1507166969816992212');
        } catch (Exception $e) {
            return $this->error($e->getMessage);
        }
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|digits:10',
            'otp' => 'required',
        ]);

        try {
            $user = User::where(['phone' => $request->phone, 'type' => 'User','status' => 'Active', 'verify' => 'Verified'])->first();

            if (!$user) {
                return $this->error("Sorry! Phone number doesn't exist.");
            }

            if ($request->otp != 1111) {
                return $this->error("Sorry! OTP not verified");
            }

            $user->otp_sms = null;
            $user->last_login = now();
            $user->save();

            $auth = Auth::login($user);

            $user = auth()->user();

            $token = $user->createToken('Buyer Password Grant Client')->accessToken;

            $token = "Bearer " . $token;
            $data['user'] = new UserResource($user);
            $data['token'] = $token;
            return $this->success($data, "Logged in successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}