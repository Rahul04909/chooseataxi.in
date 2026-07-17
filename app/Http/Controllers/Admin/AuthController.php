<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use DB;
use Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // User::where('id', 1)->update(['password' => Hash::make('chooseataxi$2025')]);
        return view('admin.auth.login');
    }

    public function authenticate(Request $request)
    {

        $request->validate([
            'email'    => 'required|string',
            'password' => 'required|string',
        ]);
        try {
            $user = User::whereHasRole(['admin'])->where([
                'email'  => $request->email,
                'status' => 'Active',
                'verify' => 'Yes',
            ])->first();

            if ($user) {
                if (! Hash::check($request->password, $user->password)) {
                    return $this->error('Sorry! Username or Password is incorrect.');
                }
                DB::table("oauth_access_tokens")->where('name', 'Admin token')->where('user_id', $user->id)->delete();
                $token = "Bearer " . $user->createToken('Admin token')->accessToken;
                session(['token' => $token]);
                Auth::login($user);
                return $this->successMessage("You have registered successfully.");
            } else {
                return $this->error('Sorry! Username or Password is incorrect.');
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function register()
    {
        return view('admin.auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|numeric|digits:10|unique:users,phone',
            // 'email' => 'required|string|email|unique:users,email,'.$user->id,
            // 'phone' => 'required|string|digits:10|unique:users,phone,'.$user->id,
        ]);
        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
            ]);

            $user = new UserResource(auth()->user());

            return $this->success($user, "You have registered successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function forgotPassword()
    {
        return view('admin.auth.forgot-password');
    }

    public function passwordResetLink(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return response()->json(['error' => 'Email ID doesn\'t exist. Please try again'], 401);
        }

        DB::table('password_resets')->where(['email' => $request->email])->delete();

        $token = Str::random(64);

        $tokenData = DB::table('password_resets')->insert([
            'email'      => $request->email,
            'token'      => $token,
            'created_at' => Carbon::now(),
        ]);

        if (! $tokenData) {
            return response()->json(['error' => 'Something went wrong. Please try again'], 401);
        }

        $user->token = $token;

        Mail::to($request->email)->send(new ForgotPasswordMail($user));

        return response()->json([
            'message' => 'Password reset link has been sent to you at ' . $user->email,
            'user'    => $user,
        ]);
    }

    public function resetPassword($token)
    {
        return view('admin.auth.reset-password', ['token' => $token]);
    }

    public function setNewPassword(Request $request)
    {
        $request->validate([
            'token'                 => 'required',
            'password'              => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ]);

        $tokenData = DB::table('password_resets')->where(['token' => $request->token])->first();

        if (! $tokenData) {
            return response()->json(['error' => 'Invalid token!'], 401);
        }

        $user = User::where('email', $tokenData->email)
            ->update(['password' => Hash::make($request->password)]);

        DB::table('password_resets')->where(['email' => $tokenData->email])->delete();

        return response()->json([
            'message' => 'Your password has been changed!',
            'user'    => $user,
        ]);
    }

    public function verifyEmail()
    {
        return view('admin.auth.verify-email');
    }
}