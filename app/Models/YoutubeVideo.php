<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use App\Classes\Manipulations;
use Illuminate\Database\Eloquent\SoftDeletes;

class YoutubeVideo extends Model implements HasMedia
{
    use SoftDeletes;
    use InteractsWithMedia;

    protected $fillable = [
        'name','tag_line','youtube_link', 'position', 'status'
    ];


    protected $appends = ['youtube_image'];

    public function getImageAttribute()
    {
        return 'http://img.youtube.com/vi/'.explode('https://www.youtube.com/embed/', $this->youtube_link)[1].'/0.jpg';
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
