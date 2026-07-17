<?php
namespace App\Models;

use App\Classes\Manipulations;
use Cviebrock\EloquentSluggable\Sluggable;
use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{
    use SoftDeletes;
    use InteractsWithMedia;
    use Sluggable;

    protected $fillable = [
        'name', 'menu_name', 'vehicle_no', 'cancellation', 'slug', 'tag_line', 'description', 'extra_per_km', 'compare_price_per_km', 'price_per_km', 'minimum_km', 'parking', 'driver_allowance', 'night_charges', 'tax', 'toll', 'total_seats', 'minimum_fare', 'size_id', 'color_id', 'material_id', 'has_timer', 'timer_start_date', 'timer_start_time', 'timer_end_date', 'timer_end_time', 'has_shipping', 'width', 'height', 'breadth', 'weight', 'position', 'views', 'liked', 'meta_title', 'meta_keywords', 'meta_description', 'has_faqs', 'has_youtube_videos', 'has_reviews', 'status', 'parent_id', 'brand_id', 'user_id', 'booking', 'insurance_expiry_date', 'type', 'app_minimum_km', 'app_price_per_km', 'app_compare_price_per_km', 'app_extra_per_km', 'app_minimum_fare', 'type',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name',
            ],
        ];
    }

    protected $casts = [
        'insurance_expiry_date' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'parent_id', 'id');
    }

    public function package()
    {
        return $this->hasOne(ProductPackage::class);
    }

    public function model()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function fuelType()
    {
        return $this->belongsTo(Size::class, 'size_id');
    }

    public function tag()
    {
        return $this->belongsTo(Color::class, 'color_id');
    }

    public function cab()
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function collections()
    {
        return $this->belongsToMany(Collection::class, 'product_options', 'product_id', 'option_id')->wherePivot('type', 'Collection')->withTimestamps();
    }

    public function similarProducts()
    {
        return $this->belongsToMany(Product::class, 'product_options', 'product_id', 'option_id')->wherePivot('type', 'Similar Product')->withTimestamps();
    }

    public function serviceCities()
    {
        return $this->belongsToMany(ServiceCity::class, 'product_options', 'product_id', 'option_id')->wherePivot('type', 'Service City')->withTimestamps();
    }

    public function packages()
    {
        return $this->belongsToMany(Product::class, 'product_options', 'product_id', 'product_id')->wherePivot('type', 'Package')->withTimestamps();
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'product_options', 'product_id', 'option_id')->wherePivot('type', 'Tag')->withTimestamps();
    }

    public function types()
    {
        return $this->belongsToMany(Type::class, 'product_options', 'product_id', 'option_id')->wherePivot('type', 'Type')->withTimestamps();
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'product_options', 'product_id', 'option_id')->wherePivot('type', 'User')->withTimestamps();
    }

    public function inventories()
    {
        return $this->hasMany(ProductInventory::class)->orderBy('id', 'desc');
    }

    public function inventory()
    {
        return $this->hasOne(ProductInventory::class)->orderBy('id', 'desc');
    }

    public function variants()
    {
        return $this->hasMany(Product::class, 'parent_id', 'id')->orderBy('name', 'asc');
    }

    public function youtubeVideos()
    {
        return $this->hasMany(ProductYoutubeVideo::class);
    }

    public function faqs()
    {
        return $this->hasMany(ProductFrequentlyAskedQuestion::class);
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

    public function scopeWithAndWhereHas($query, $relation, $constraint)
    {
        return $query->whereHas($relation, $constraint)
            ->with([$relation => $constraint]);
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

    public static function getQuery($slug)
    {
        return self::select(['products.*', 'product_wishlists.product_id AS wishlist_product_id', 'carts.product_id AS cart_product_id', 'carts.quantity AS cart_quantity'])->where('products.status', 'Active')
            ->leftJoin('product_wishlists', function ($join) {
                $join->on('products.id', '=', 'product_wishlists.product_id')->where('product_wishlists.' . (auth()->check() ? 'user_id' : 'uuid'), (auth()->check() ? auth()->id() : getUUID()));
            })
            ->leftJoin('carts', function ($join) {
                $join->on('products.id', '=', 'carts.product_id')->where('carts.' . (auth()->check() ? 'user_id' : 'uuid'), (auth()->check() ? auth()->id() : getUUID()));
            })->where('products.slug', $slug)->first();
    }

    public static function getPackageQuery($conditions = [])
    {
        if (@$conditions['packages']) {
            $products = self::select(['products.name', 'products.id', 'product_packages.extra_per_km', 'product_packages.compare_at_price', 'product_packages.price', 'product_packages.api_extra_per_km', 'product_packages.api_compare_at_price', 'product_packages.api_price'])
                ->leftJoin('product_packages', function ($join) use ($conditions) {
                    $join->on('products.id', '=', 'product_packages.product_id')
                        ->whereIn('product_packages.package_id', $conditions['packages']);
                });
        } else {
            $products = self::select(['products.name', 'products.id']);
        }

        if (@$conditions['collections']) {
            $products->whereHas('collections', function ($query) use ($conditions) {
                $query->whereIn('option_id', $conditions['collections'])->where('type', 'Collection');
            });
        }

        return $products->orderBy('products.position', 'asc');
    }

    public static function getRouteFareQuery($conditions = [])
    {
        if (@$conditions['routeFares']) {
            $products = self::select(['products.name', 'products.id', 'product_route_fares.extra_per_km', 'product_route_fares.compare_at_price', 'product_route_fares.price'])
                ->leftJoin('product_route_fares', function ($join) use ($conditions) {
                    $join->on('products.id', '=', 'product_route_fares.product_id')
                        ->whereIn('product_route_fares.route_fare_id', $conditions['routeFares']);
                });
        } else {
            $products = self::select(['products.name', 'products.id']);
        }

        if (@$conditions['collections']) {
            $products->whereHas('collections', function ($query) use ($conditions) {
                $query->whereIn('option_id', $conditions['collections'])->where('type', 'Collection');
            });
        }

        return $products->orderBy('products.position', 'asc');
    }

    public static function getListingQuery(Request $request, $conditions = [])
    {
        $products = self::select()->where('products.status', 'Active');

        if ($request->search) {
            $request->search = trim($request->search);
            $products->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (@$conditions['collections']) {
            $products->whereHas('collections', function ($query) use ($conditions) {
                $query->whereIn('option_id', $conditions['collections']);
            });
        }

        if (@$conditions['packages']) {
            $products->withAndWhereHas('package', function ($query) use ($conditions) {
                $query->whereIn('package_id', $conditions['packages']);
            });
        }

        switch (@$conditions['order_by']) {
            case 1:
                $products->orderBy('products.position', 'asc');
                break;

            default:
                $products->orderBy('products.id', 'desc');
                break;
        }

        return $products;
    }

    public static function getCartQuery()
    {
        $products = self::select(['products.id', 'products.name', 'products.slug', 'products.compare_price_per_km', 'products.price_per_km', 'products.cancellation', 'products.total_seats', 'products.cancellation', 'products.minimum_fare', 'carts.id AS cart_id', 'carts.quantity AS cart_quantity', DB::raw('carts.quantity * products.compare_price_per_km AS subtotal'), DB::raw('carts.quantity * products.price_per_km AS total'), DB::raw('products.compare_price_per_km - products.price_per_km AS saving')])->where('products.status', 'Active')->whereNotNull('price_per_km')->whereNotNull('compare_price_per_km');

        $products->join('carts', function ($join) {
            $join->on('products.id', '=', 'carts.product_id');
        })->where('carts.' . (auth()->check() ? 'user_id' : 'uuid'), (auth()->check() ? auth()->id() : getUUID()))->orderBy('carts.id', 'desc');

        return $products;
    }

    public static function rulesCar()
    {
        return [
            'product_id' => 'required|numeric',
            'vehicle_no' => 'required|string',
        ];
    }

}
