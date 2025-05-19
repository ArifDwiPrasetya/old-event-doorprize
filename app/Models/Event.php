<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model implements HasMedia
{
    use InteractsWithMedia;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'status',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        $media = $this->getFirstMedia('background');
        // return $media ? $media->getUrl() : null;
        return $media ? '/storage/background/' . $media->id . '/' . $media->file_name : '/storage/defaults/defaultBG.png';
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }


    public function prizes()
    {
        return $this->hasMany(Prize::class);
    }



    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('background')
            ->useDisk('background');
    }
}
