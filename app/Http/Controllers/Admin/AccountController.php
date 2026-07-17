<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Media;
use App\Models\Order;
use App\Models\Package;
use App\Models\Product;
use App\Models\RouteFare;
use App\Models\UniqueNumber;
use App\Models\User;
use App\Rules\MatchOldPassword;
use Auth;
use DB;
use Hash;
use Illuminate\Http\Request;

// use Illuminate\Support\Facades\Redis;

class AccountController extends Controller
{
    public function dashboard(Request $request)
    {
        $data['ordersCount']         = Order::where('posted_from', '!=', "Partner App")->count();
        $data['partnerOrdersCount']  = Order::where('posted_from', "Partner App")->count();
        $data['fixedPricesCount']    = Package::where('type', "Fixed Price")->count();
        $data['tourPackagesCount']   = Package::where('type', "Tour Package")->count();
        $data['localPackagesCount']  = Package::where('type', "Local Package")->count();
        $data['routeFaresCount']     = RouteFare::count();
        $data['partnersCount']       = User::whereHasRole(['partner'])->where('id', '!=', 1)->count();
        $data['searchBookingsCount'] = Enquiry::where('type', 'Search Cab')->count();
        $data['productsCount']       = Product::where('user_id', auth()->id())->count();

        return view('admin.account.dashboard', $data);
    }

    public function profile(Request $request)
    {
        $data['user'] = auth()->user();
        return view('admin.account.profile', $data);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|string|email|unique:users,email,' . $user->id,
            'phone'  => 'required|string|digits:10|unique:users,phone,' . $user->id,
            'fixed'  => 'nullable|numeric',
            'normal' => 'nullable|numeric',
        ]);

        try {
            $inputs = [
                'name'        => $request->name,
                'email'       => $request->email,
                'phone'       => $request->phone,
                'show_in_app' => $request->show_in_app,
            ];

            $user->update($inputs);

            config(['rates.fixed' => (int) ($request->fixed ?? '0')]);
            config(['rates.normal' => (int) ($request->normal ?? '0')]);
            $text = '<?php
return ' . var_export(config('rates'), true) . ';';
            file_put_contents(config_path('rates.php'), $text);

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($user->getMedia('image')->count()) {
                    $user->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $user->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $user->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage('Profile updated successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function editorImageStore(Request $request)
    {
        $uniqueNumber = UniqueNumber::create();
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if (config('app.media_upload') == "s3") {
                $uniqueNumber->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
            } else {
                $uniqueNumber->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
            }
        }

        if ($uniqueNumber->getMedia('image')->count()) {
            echo $uniqueNumber->getFirstMediaUrl('image');
            UniqueNumber::query()->delete();
        }
    }

    public function media(Request $request)
    {
        $request->validate([
            'id'      => 'required|numeric',
            'img_alt' => 'required|string',
        ]);
        try {
            Media::where('id', $request->id)->update(['name' => $request->img_alt]);
            return $this->successMessage('Image alt name updated successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function changePassword()
    {

        return view('admin.account.change-password');
    }

    public function storePassword(Request $request)
    {

        $request->validate([
            'current_password' => ['required', new MatchOldPassword()],
            'password'         => ['required'],
            'confirm_password' => ['same:password'],
        ]);

        try {
            auth()->user()->update(['password' => Hash::make($request->password)]);

            return $this->successMessage('Password changed successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function needHelp()
    {
        // Redis::set('user:1:name', 'Amit');

        // // 🔵 Read from Redis
        // $name = Redis::get('user:1:name');

        // // 🔵 Write hash
        // Redis::hset('user:1', 'email', 'amit@e23xample.com');

        // // 🔵 Read hash
        // $data = Redis::hgetall('user:1');

        return view('admin.account.need-help');
    }

    public function logout(Request $request)
    {
        DB::table("oauth_access_tokens")->where('name', 'Admin token')->where('user_id', auth()->user()->id)->delete();
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect(route('login'));
    }
}