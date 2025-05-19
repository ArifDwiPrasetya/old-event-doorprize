<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Prize extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'event_id',
        'prize_name',
        'quantity',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        $media = $this->getFirstMedia('prize');
        return $media ? '/storage/prize/' . $media->id . '/' . $media->file_name : null;
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function winners()
    {
        return $this->hasMany(PrizeWinner::class);
    }

    public function registerMediaCollections(): void
    {

        $this->addMediaCollection('prize')
            ->useDisk('prize');
    }
}
