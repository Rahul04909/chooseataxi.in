<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use App\Classes\Manipulations;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enquiry extends Model implements HasMedia
{
    use SoftDeletes;
    use InteractsWithMedia;

    protected $fillable = [
        'request_no','product_id', 'user_id', 'care_id', 'date', 'subject', 'message', 'type','status', 'custom_data','time'
    ];

    protected $casts = [
        'custom_data' => 'object',
    ];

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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function care()
    {
        return $this->belongsTo(User::class, 'care_id');
    }

    public function item()
    {
        switch ($this->type) {
            case 'Collection':
                return $this->belongsTo(Collection::class);
                break;
            case 'Product':
                return $this->belongsTo(Product::class);
                break;
            case 'Blog':
                return $this->belongsTo(Blog::class);
                break;
            case 'Page':
                return $this->belongsTo(Page::class);
                break;

            default:
                return;
                break;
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

    public static function getQuery()
    {
        $query = self::select(['enquiries.*', 'users.name as user_name' , 'users.phone_code as user_phone_code', 'users.phone as user_phone', 'users.email as user_email', 'cares.name as care_name' , 'cares.phone_code as care_phone_code', 'cares.phone as care_phone', 'cares.email as care_email']);

        $query->join('users', function ($join) {
            $join->on('enquiries.user_id', '=', 'users.id');
        });

        $query->leftJoin('users as cares', function ($join) {
            $join->on('enquiries.care_id', '=', 'cares.id');
        });

        return $query;
    }
}
