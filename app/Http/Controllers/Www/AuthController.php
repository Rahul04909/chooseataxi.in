<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Mail\ForgotPasswordMail;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use DB;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Mail;

class AuthController extends Controller
{
    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);
        try {
            $user = User::where([
                'email' => $request->email,
                'status' => 'Active',
                // 'verify' => 'Yes',
            ])->first();

            if ($user) {
                if (!Hash::check($request->password, $user->password)) {
                    return $this->error('Sorry! Username or Password is incorrect.');
                }

                if (!$user->hasRole('user')) {
                    $user->addRole(4);
                }

                Auth::login($user);
                updateUUID();
                return $this->successMessage("You have logged in successfully.");
            } else {
                return $this->error('Sorry! Username or Password is incorrect.');
            }
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
        ]);

        try {
            $phone = $request->phone;

            // Generate 4-digit OTP
            $otp = rand(1000, 9999);

            // Store OTP in cache with 5 minutes expiry
            $cacheKey = 'otp_' . $phone;
            $attemptsKey = 'otp_attempts_' . $phone;

            // Check rate limiting (max 3 OTPs per phone per 10 minutes)
            $attempts = \Cache::get($attemptsKey, 0);
            if ($attempts >= 3) {
                return $this->error('Too many OTP requests. Please try again after 10 minutes.');
            }

            // Store OTP with 5 minutes expiry
            \Cache::put($cacheKey, [
                'otp' => $otp,
                'created_at' => now(),
                'verified' => false,
            ], now()->addMinutes(5));

            // Increment attempts counter (expires in 10 minutes)
            \Cache::put($attemptsKey, $attempts + 1, now()->addMinutes(10));

            // Send OTP via SMS
            $this->sendSmsOtp($phone, $otp);

            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully to +91 ' . substr($phone, 0, 2) . 'XXXXXX' . substr($phone, -2),
                'expires_in' => 300, // 5 minutes in seconds
                'resend_after' => 30, // Resend cooldown in seconds
            ]);

        } catch (\Exception $e) {
            \Log::error('Send OTP Error: ' . $e->getMessage());
            return $this->error('Failed to send OTP. Please try again.');
        }
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
        ]);

        try {
            $phone = $request->phone;
            $cacheKey = 'otp_' . $phone;
            $resendKey = 'otp_resend_' . $phone;

            // Check if resend cooldown is active
            if (\Cache::has($resendKey)) {
                $remainingTime = \Cache::get($resendKey);
                return $this->error('Please wait before requesting a new OTP.');
            }

            // Generate new 4-digit OTP
            $otp = rand(1000, 9999);

            // Store OTP with 5 minutes expiry
            \Cache::put($cacheKey, [
                'otp' => $otp,
                'created_at' => now(),
                'verified' => false,
            ], now()->addMinutes(5));

            // Set resend cooldown (30 seconds)
            \Cache::put($resendKey, true, now()->addSeconds(30));

            // Send OTP via SMS
            $this->sendSmsOtp($phone, $otp);

            return response()->json([
                'success' => true,
                'message' => 'OTP resent successfully',
                'resend_after' => 30,
            ]);

        } catch (\Exception $e) {
            \Log::error('Resend OTP Error: ' . $e->getMessage());
            return $this->error('Failed to resend OTP. Please try again.');
        }
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'otp' => 'required|digits:4',
        ]);

        try {
            $phone = $request->phone;
            $inputOtp = $request->otp;
            $cacheKey = 'otp_' . $phone;
            $verifyAttemptsKey = 'otp_verify_attempts_' . $phone;

            // Check verification attempts (max 5 attempts)
            $verifyAttempts = \Cache::get($verifyAttemptsKey, 0);
            if ($verifyAttempts >= 5) {
                \Cache::forget($cacheKey);
                return $this->error('Too many failed attempts. Please request a new OTP.');
            }

            // Get stored OTP
            $otpData = \Cache::get($cacheKey);

            if (!$otpData) {
                return $this->error('OTP has expired. Please request a new one.');
            }

            // Verify OTP
            if ($otpData['otp'] != $inputOtp) {
                // Increment failed attempts
                \Cache::put($verifyAttemptsKey, $verifyAttempts + 1, now()->addMinutes(10));

                $remainingAttempts = 5 - ($verifyAttempts + 1);
                return $this->error("Invalid OTP. {$remainingAttempts} attempts remaining.");
            }

            // OTP verified - Clear cache
            \Cache::forget($cacheKey);
            \Cache::forget($verifyAttemptsKey);
            \Cache::forget('otp_attempts_' . $phone);
            \Cache::forget('otp_resend_' . $phone);

            // Find or create user
            $user = User::where('phone', $phone)->first();

            if (!$user) {
                $user = User::create([
                    'phone' => $phone,
                    'status' => 'Active',
                    'verify' => 'Yes',
                ]);
            }

            // Assign user role if not exists
            if (!$user->hasRole('user')) {
                $user->addRole(4);
            }

            // Login user
            Auth::login($user);

            // Update UUID if function exists
            if (function_exists('updateUUID')) {
                updateUUID();
            }

            return response()->json([
                'success' => true,
                'message' => 'Login successful! Redirecting...',
                'redirect' => route('www.home'),
            ]);

        } catch (\Exception $e) {
            \Log::error('Verify OTP Error: ' . $e->getMessage());
            return $this->error('Verification failed. Please try again.');
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'phone' => 'required|string|digits:10|unique:users',
        ]);

        try {
            $inputs = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'status' => 'Active',
                'verify' => 'Yes',
            ];

            $user = User::create($inputs);

            $user->addRole(4);

            return $this->successMessage('Account created successfully.');

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function subscriber(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
        ]);

        try {
            if (!User::where('email', $request->email)->first()) {
                $user = User::create([
                    'email' => $request->email,
                    'status' => 'Active',
                    'verify' => 'Yes',
                ]);
                $user->addRole(4);
            }
            return $this->successMessage('You have subscribed successfully.');

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function passwordResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
        ]);

        try {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json(['error' => 'Email ID doesn\'t exist. Please try again'], 401);
            }

            DB::table('password_resets')->where(['email' => $request->email])->delete();

            $token = Str::random(64);

            $tokenData = DB::table('password_resets')->insert([
                'email' => $request->email,
                'token' => $token,
                'created_at' => Carbon::now(),
            ]);

            if (!$tokenData) {
                return response()->json(['error' => 'Something went wrong. Please try again'], 401);
            }

            $user->token = $token;

            Mail::to($request->email)->send(new ForgotPasswordMail($user));

            return $this->successMessage('Password reset link has been sent to you at ' . $user->email);

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function resetPassword($token)
    {
        $data['page'] = getPage('Reset Password');
        $data['token'] = $token;
        return view('www.account.reset-password', $data);
    }

    public function setNewPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ]);

        try {

            $tokenData = DB::table('password_resets')->where(['token' => $request->token])->first();

            if (!$tokenData) {
                return $this->error('Sorry! Invalid token.');
            }

            $user = User::where('email', $tokenData->email)
                ->update(['password' => Hash::make($request->password)]);

            DB::table('password_resets')->where(['email' => $tokenData->email])->delete();

            return $this->successMessage('Your password has been changed!');

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * Send OTP via SMS
     */
    private function sendSmsOtp($phone, $otp)
    {
        // Log OTP for development/testing
        \Log::info("OTP for {$phone}: {$otp}");

        // Only send SMS in production
        if (config('app.env') !== 'production') {
            return true;
        }

        try {
            $message = urlencode("Dear Partner

Your OTP for login to Choose A Taxi Partner app is " . $otp . ".
Don't Share OTP with Anyone.

Regard's-
Choose A Taxi Team");

            $client = new \GuzzleHttp\Client();

            $response = $client->request('GET', config('sms.url') . '?authkey=' . config('sms.key') . '&mobiles=' . $phone . '&message=' . $message . '&sender=' . config('sms.sender_id') . '&route=' . config('sms.tr') . '&Template_ID=' . config('sms.opt_template_id'));

            return true;
        } catch (\Exception $e) {
            \Log::error('SMS Send Error: ' . $e->getMessage());
            return false;
        }
    }

}
