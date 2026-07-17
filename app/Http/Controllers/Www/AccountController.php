<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Rules\MatchOldPassword;
use Hash;

class AccountController extends Controller
{
    public function dashboard()
    {
        return redirect(route('www.orders.index'));
        $data['page'] = getPage('Dashboard');

        $data['user'] = auth()->user();
        return view('www.account.dashboard', $data);
    }
    public function profile()
    {
        $data['page'] = getPage('Profile');

        $data['user'] = auth()->user();
        return view('www.account.profile', $data);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|unique:users,phone,' . $user->id,
        ]);

        try {
            $inputs = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ];

            $user->update($inputs);

            return $this->successMessage('Profile updated successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function changePassword()
    {
        $data['page'] = getPage('Change Password');

        return view('www.account.change-password', $data);
    }

    public function storePassword(Request $request)
    {

        $request->validate([
            'current_password' => ['required', new MatchOldPassword()],
            'password' => ['required'],
            'confirm_password' => ['same:password'],
        ]);

        try {
            auth()->user()->update(['password' => Hash::make($request->password)]);

            return $this->successMessage('Password changed successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }


    public function subscriber(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email'
        ]);

        try {
            $inputs = [
                'email' => $request->email,
                'status' => 'Inactive',
            ];

            $user = User::where('email', $request->email)->first();

            if($user) {
                $user->update($inputs);
            } else {
                $user = User::create($inputs);
            }

            if (!$user->hasRole('subscriber')) {
                $user->addRole(9);
            }

            return $this->successMessage('You have subscribed successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        $uuid = getUUID();

        auth()->guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        getUUID($uuid);

        return redirect('/');
    }
}
