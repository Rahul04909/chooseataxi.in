<?php

namespace App\Models;

use App\Classes\Manipulations;
use Carbon\Carbon;
use Cviebrock\EloquentSluggable\Sluggable;
// use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laratrust\Contracts\LaratrustUser;
use Laratrust\Traits\HasRolesAndPermissions;
use Laravel\Passport\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class User extends Authenticatable implements HasMedia, LaratrustUser
{
    use HasRolesAndPermissions;
    use HasApiTokens;
    use SoftDeletes;
    use Notifiable;
    use InteractsWithMedia;
    use Sluggable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'email', 'phone_code', 'phone', 'password', 'verify', 'status', 'otp', 'slug', 'position', 'last_login_at', 'last_logout_at', 'verify', 'wallet', 'latitude', 'longitude', 'current_location', 'user_id', 'aadhar_card_number', 'driving_license_number', 'locked', 'block', 'subscribed_at', 'show_in_app'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ['password', 'otp', 'remember_token'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'last_logout_at' => 'datetime',
    ];

    protected $appends = ['first_name'];

    public function getFirstNameAttribute()
    {
        return $this->name ? explode(' ', $this->name)[0] : '';
    }

    public function getImage($name = "image", $size = null)
    {
        return $size ? $this->getFirstMediaUrl($name, $size) : $this->getFirstMediaUrl($name);
    }

    public function getImageAlt($name = "image", $type)
    {
        if ($this->getMedia($name)->count()) {
            return $type == 1 ? $this->getMedia($name)[0]['id'] : $this->getMedia($name)[0]['name'];
        } else {
            return;
        }
    }

    public function assignedRoles()
    {
        $roles = $this->roles->pluck('display_name')->toArray();
        return count($roles) ? implode(', ', $roles) : '';
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_options', 'option_id', 'product_id')->wherePivot('type', 'User')->withTimestamps();
    }

    public function payments()
    {
        return $this->hasMany(OrderPayment::class)->where('type', 'Wallet');
    }

    public function cars()
    {
        return $this->hasMany(Product::class)->where('booking', 'Yes');
    }

    public function plan()
    {
        return $this->hasOne(UserPlan::class)->where('expired_at', '>', date('Y-m-d H:i:s'));
    }

    public function notificationPreference()
    {
        return $this->hasOne(NotificationPreference::class);
    }

    public function business()
    {
        return $this->hasOne(UserBusiness::class);
    }

    public function bankAccount()
    {
        return $this->hasOne(BankAccount::class);
    }

    public function profession()
    {
        return $this->hasOne(Profession::class);
    }

    public function addresses()
    {
        return $this->hasMany(Address::class)->orderBy('default', 'desc');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('x200')->format(Manipulations::FORMAT_WEBP)->width(200)->nonQueued();
        $this->addMediaConversion('x400')->format(Manipulations::FORMAT_WEBP)->width(400)->nonQueued();
        $this->addMediaConversion('x600')->format(Manipulations::FORMAT_WEBP)->width(600)->nonQueued();
        $this->addMediaConversion('x700')->format(Manipulations::FORMAT_WEBP)->width(700)->nonQueued();
        $this->addMediaConversion('x800')->format(Manipulations::FORMAT_WEBP)->width(800)->nonQueued();
        $this->addMediaConversion('x900')->format(Manipulations::FORMAT_WEBP)->width(900)->nonQueued();
        $this->addMediaConversion('x1000')->format(Manipulations::FORMAT_WEBP)->width(1000)->nonQueued();
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name',
            ],
        ];
    }

    public static function canAccept($user)
    {
        if ($user->subscribed_at) {
            return round(Carbon::parse(date('Y-m-d H:i:s'))->diffInMinutes($user->subscribed_at, false));
        } else {
            return 0;
        }
    }

    public static function getDrivers($request, $conditions = [])
    {
        $users = self::select(['users.*']);

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $users->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('phone', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users->join('user_drivers', function ($join) {
            $join->on('users.id', '=', 'user_drivers.driver_id');
        })->where(['users.status' => 'Active'])->orderBy('users.id', 'desc');

        if (@$conditions['user_id']) {
            $users->where('user_drivers.user_id', $conditions['user_id']);
        }

        if (@$conditions['driver_id']) {
            $users->where('user_drivers.driver_id', $conditions['driver_id']);
        }

        return $users;
    }

    public static function rulesDriver()
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|numeric|digits:10',
            'aadhar_card_number' => 'required|string',
            'driving_license_number' => 'required|string',
        ];
    }

    public static function saveDriver($request, $driver)
    {

        ini_set('upload_max_filesize', 100);
        ini_set('post_max_size', 200);
        ini_set('max_execution_time', 500);
        ini_set('memory_limit', '512M');

        if (!$driver->hasRole('user')) {
            $driver->attachRole(7);
        }

        if (!$driver->hasRole('partner')) {
            $driver->attachRole(15);
        }

        if (!$driver->hasRole('driver')) {
            $driver->attachRole(16);
        }

        $inputs = ['user_id' => auth()->id(), 'driver_id' => $driver->id];

        if (!UserDriver::where($inputs)->first()) {
            UserDriver::create($inputs);
        }

        $driver->aadhar_card_number = $request->aadhar_card_number;
        $driver->driving_license_number = $request->driving_license_number;
        $driver->save();

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($driver->getMedia('image')->count()) {
                $driver->clearMediaCollection('image');
            }

            if (env('MEDIA_UPLOAD') == "s3") {
                $driver->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
            } else {
                $driver->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
            }
        }

        if ($request->hasFile('aadhar_card_image') && $request->file('aadhar_card_image')->isValid()) {
            if ($driver->getMedia('aadhar_card_image')->count()) {
                $driver->clearMediaCollection('aadhar_card_image');
            }

            if (env('MEDIA_UPLOAD') == "s3") {
                $driver->addMediaFromRequest('aadhar_card_image')->usingFileName(time() . '.' . $request->aadhar_card_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('aadhar_card_image', 's3');
            } else {
                $driver->addMediaFromRequest('aadhar_card_image')->usingFileName(time() . '.' . $request->aadhar_card_image->extension())->toMediaCollection('aadhar_card_image');
            }
        }

        if ($request->hasFile('aadhar_card_image2') && $request->file('aadhar_card_image2')->isValid()) {
            if ($driver->getMedia('aadhar_card_image2')->count()) {
                $driver->clearMediaCollection('aadhar_card_image2');
            }

            if (env('MEDIA_UPLOAD') == "s3") {
                $driver->addMediaFromRequest('aadhar_card_image2')->usingFileName(time() . '.' . $request->aadhar_card_image2->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('aadhar_card_image2', 's3');
            } else {
                $driver->addMediaFromRequest('aadhar_card_image2')->usingFileName(time() . '.' . $request->aadhar_card_image2->extension())->toMediaCollection('aadhar_card_image2');
            }
        }

        if ($request->hasFile('driving_license_image') && $request->file('driving_license_image')->isValid()) {
            if ($driver->getMedia('driving_license_image')->count()) {
                $driver->clearMediaCollection('driving_license_image');
            }

            if (env('MEDIA_UPLOAD') == "s3") {
                $driver->addMediaFromRequest('driving_license_image')->usingFileName(time() . '.' . $request->driving_license_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('driving_license_image', 's3');
            } else {
                $driver->addMediaFromRequest('driving_license_image')->usingFileName(time() . '.' . $request->driving_license_image->extension())->toMediaCollection('driving_license_image');
            }
        }

    }
}
