<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use App\Classes\Manipulations;

class Discount extends Model implements HasMedia
{
    use SoftDeletes;
    use InteractsWithMedia;

    protected $fillable = [
        'name', 'code', 'type', 'applied_to', 'value', 'up_to_value', 'has_requirements', 'requirements_value', 'has_eligibility', 'usage_limit', 'user_limit', 'start_date', 'start_time', 'end_date', 'end_time', 'position', 'status'
    ];

    public function collections()
    {
        return $this->belongsToMany(Collection::class, 'discount_options', 'discount_id', 'option_id')->wherePivot('type', 'Collection')->withTimestamps();
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'discount_options', 'discount_id', 'option_id')->wherePivot('type', 'Product')->withTimestamps();
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'discount_options', 'discount_id', 'option_id')->wherePivot('type', 'User')->withTimestamps();
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'discount_options', 'discount_id', 'option_id')->wherePivot('type', 'Role')->withTimestamps();
    }

    public function getImage($name = "image", $size = null)
    {
        return $size ? $this->getFirstMediaUrl($name, $size) : $this->getFirstMediaUrl($name);
    }

    public function getImageAlt($name = "image", $type)
    {
        if($this->getMedia($name)->count()) {
            return $type == 1 ? $this->getMedia($name)[0]['id'] : $this->getMedia($name)[0]['name'];
        } else {
            return;
        }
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
}
