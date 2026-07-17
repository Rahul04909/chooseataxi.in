<?php

namespace App\Models;

use App\Classes\Manipulations;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Package extends Model implements HasMedia
{
    use SoftDeletes;
    use InteractsWithMedia;
    use Sluggable;

    protected $fillable = [
        'name', 'slug', 'pickup', 'drop', 'tag_line', 'description', 'total_hours', 'total_kms', 'position', 'status', 'type', 'meta_title', 'meta_keywords', 'meta_description', 'show_on_footer', 'toll', 'tax', 'night_charges', 'driver_allowance', 'parking', 'match',
    ];
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name',
            ],
        ];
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

    public function scopeWithAndWhereHas($query, $relation, $constraint)
    {
        return $query->whereHas($relation, $constraint)
            ->with([$relation => $constraint]);
    }

    public function faqs()
    {
        return $this->hasMany(PackageFrequentlyAskedQuestion::class);
    }

    public function collections()
    {
        return $this->belongsToMany(Collection::class, 'package_collections', 'package_id', 'collection_id')->withTimestamps();
    }

    public function serviceCities()
    {
        return $this->belongsToMany(ServiceCity::class, 'package_service_cities', 'package_id', 'service_city_id')->withTimestamps();
    }

    public function products()
    {
        return $this->hasMany(ProductPackage::class);
    }

    public function collectionIds()
    {
        return $this->belongsToMany(Collection::class, 'package_collections', 'package_id', 'collection_id')->withTimestamps();
    }

    public function sourceIds()
    {
        return $this->belongsToMany(Package::class, 'package_links', 'package_id', 'link_id')->select(['packages.id', 'packages.name', 'packages.slug', 'package_links.link_id'])->wherePivot('type', 'Source')->withTimestamps();
    }

    public function destinationIds()
    {
        return $this->belongsToMany(Package::class, 'package_links', 'package_id', 'link_id')->select(['packages.id', 'packages.name', 'packages.slug', 'package_links.link_id'])->wherePivot('type', 'Destination')->withTimestamps();
    }

    public function sourceTopCitiesIds()
    {
        return $this->belongsToMany(Package::class, 'package_links', 'package_id', 'link_id')->select(['packages.id', 'packages.name', 'packages.slug', 'package_links.link_id'])->wherePivot('type', 'Source Top City')->withTimestamps();
    }

    public function destinationTopCitiesIds()
    {
        return $this->belongsToMany(Package::class, 'package_links', 'package_id', 'link_id')->select(['packages.id', 'packages.name', 'packages.slug', 'package_links.link_id'])->wherePivot('type', 'Destination Top City')->withTimestamps();
    }

    public function sourceNearbyCitiesIds()
    {
        return $this->belongsToMany(Package::class, 'package_links', 'package_id', 'link_id')->select(['packages.id', 'packages.name', 'packages.slug', 'package_links.link_id'])->wherePivot('type', 'Source Nearby City')->withTimestamps();
    }

    public function destinationNearbyCitiesIds()
    {
        return $this->belongsToMany(Package::class, 'package_links', 'package_id', 'link_id')->select(['packages.id', 'packages.name', 'packages.slug', 'package_links.link_id'])->wherePivot('type', 'Destination Nearby City')->withTimestamps();
    }

    public function sourceAirportIds()
    {
        return $this->belongsToMany(Package::class, 'package_links', 'package_id', 'link_id')->select(['packages.id', 'packages.name', 'packages.slug', 'package_links.link_id'])->wherePivot('type', 'Source Airport')->withTimestamps();
    }

    public function destinationAirportIds()
    {
        return $this->belongsToMany(Package::class, 'package_links', 'package_id', 'link_id')->select(['packages.id', 'packages.name', 'packages.slug', 'package_links.link_id'])->wherePivot('type', 'Destination Airport')->withTimestamps();
    }

    public function topIds()
    {
        return $this->belongsToMany(Package::class, 'package_links', 'package_id', 'link_id')->select(['packages.id', 'packages.name', 'packages.slug', 'package_links.link_id'])->wherePivot('type', 'Top City')->withTimestamps();
    }

    public static function getCityQuery()
    {
        return self::select(['packages.id', 'packages.name', 'package_service_cities.service_city_id'])
            ->join('package_service_cities', function ($join) {
                $join->on('packages.id', '=', 'package_service_cities.package_id');
            });
    }

    public static function getFareQuery($type, $productId, $pickup, $drop, $conditions = [])
    {
        $query = self::select(['packages.id', 'packages.total_kms', 'product_packages.extra_per_km', 'product_packages.compare_at_price', 'product_packages.price', 'packages.toll', 'packages.tax', 'packages.night_charges', 'packages.driver_allowance', 'packages.parking']);

        $query->join('product_packages', function ($join) {
            $join->on('packages.id', '=', 'product_packages.package_id');
        });

        if (@$conditions['collections']) {
            $query->join('package_collections', function ($join) {
                $join->on('packages.id', '=', 'package_collections.package_id');
            })->whereIn('package_collections.collection_id', $conditions['collections']);
        }

        if (@$conditions['cities']) {
            $query->join('package_service_cities', function ($join) {
                $join->on('packages.id', '=', 'package_service_cities.package_id');
            })->whereIn('package_service_cities.service_city_id', $conditions['cities']);
        }

        $query->whereIn('packages.pickup', $pickup)
            ->whereIn('packages.drop', $drop)
            ->where(['packages.status' => 'Active', 'packages.type' => $type, 'product_packages.product_id' => $productId])
            ->where('compare_at_price', '>', 0)
            ->where('price', '>', 0)->orderBy('packages.id', 'desc');

        return $query;
    }
}
