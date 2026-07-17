<?php

namespace App\Models;

use App\Classes\Manipulations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class RouteFare extends Model implements HasMedia
{
    use SoftDeletes;
    use InteractsWithMedia;

    protected $fillable = [
        'pickup', 'drop', 'fare', 'toll', 'tax', 'night_charges', 'driver_allowance', 'parking', 'status', 'name', 'match',
    ];

    protected $appends = ['name'];

    public function getNameAttribute()
    {
        $name = "";
        $name .= $this->pickup ? $this->pickup : '* ';
        $name .= ' To ' . ($this->drop ? $this->drop : '*');
        return $name;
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

    public function collections()
    {
        return $this->belongsToMany(Collection::class, 'route_fare_collections', 'route_fare_id', 'collection_id')->withTimestamps();
    }

    public static function getFareQuery($productId, $pickup, $drop, $type = 0, $conditions = [])
    {
        $query = self::select(['route_fares.id', 'route_fares.pickup', 'route_fares.drop', 'route_fares.fare', 'route_fares.toll', 'route_fares.tax', 'route_fares.night_charges', 'route_fares.driver_allowance', 'route_fares.parking', 'product_route_fares.extra_per_km', 'product_route_fares.compare_at_price', 'product_route_fares.price']);
        switch ($type) {
            case 1:
                $query->whereNull('route_fares.drop');
                $query->whereIn('route_fares.pickup', $pickup);
                break;
            case 2:
                $query->whereNull('route_fares.pickup');
                $query->whereIn('route_fares.drop', $drop);
                break;

            default:
                $query->whereNotNull('route_fares.pickup')->whereNotNull('route_fares.drop')->whereIn('route_fares.pickup', $pickup)->whereIn('route_fares.drop', $drop);
                break;
        }

        $query->leftJoin('product_route_fares', function ($join) use ($productId) {
            $join->on('route_fares.id', '=', 'product_route_fares.route_fare_id')->where('product_route_fares.product_id', $productId);
        });

        if (@$conditions['collections']) {
            $query->join('route_fare_collections', function ($join) {
                $join->on('route_fares.id', '=', 'route_fare_collections.route_fare_id');
            })->whereIn('route_fare_collections.collection_id', $conditions['collections']);
        }

        $query->where('route_fares.status', 'Active')->orderBy('route_fares.id', 'desc');

        return $query;
    }
}
