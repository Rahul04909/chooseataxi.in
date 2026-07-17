<?php
namespace App\Models;

use App\Classes\Manipulations;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Type extends Model implements HasMedia
{
    use SoftDeletes;
    use InteractsWithMedia;
    use Sluggable;

    protected $fillable = [
        'name', 'slug', 'position', 'status', 'tag_line', 'description', 'compatibility',
    ];

    protected $casts = [
        'compatibility' => 'array',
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

    public function products()
    {
        return $this->hasManyThrough(
            Product::class,
            ProductType::class,
            'type_id',   // Foreign key on the product collections table...
            'id',        // Foreign key on the products table...
            'id',        // Local key on the collections table...
            'product_id' // Local key on the product collections table...
        );
    }
}
