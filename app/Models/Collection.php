<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use App\Classes\Manipulations;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;

class Collection extends Model implements HasMedia
{
    use SoftDeletes;
    use InteractsWithMedia;
    use Sluggable;

    protected $fillable = [
        'parent_id','name','slug','tag_line','description','position', 'status','meta_title','meta_keywords','meta_description','user_id','menu_name'
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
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

    public function scopeWithAndWhereHas($query, $relation, $constraint)
    {
        return $query->whereHas($relation, $constraint)
                    ->with([$relation => $constraint]);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_options', 'option_id', 'product_id')->wherePivot('type', 'Collection')->withTimestamps();
    }

    public function parentCollection()
    {
        return $this->hasOne(Collection::class, 'id', 'parent_id');
    }

    public function subCollections()
    {
        return $this->hasMany(Collection::class, 'parent_id', 'id')->orderBy('name', 'asc');
    }
}
