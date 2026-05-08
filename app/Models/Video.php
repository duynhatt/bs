<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Video extends Model
{
    use HasFactory;

    protected $table = 'videos';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'video_path',
        'cover_image',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($video) {
            if (empty($video->slug)) {
                $video->slug = Str::slug($video->title);
            }
        });

        static::updating(function ($video) {
            if ($video->isDirty('title')) {
                $video->slug = Str::slug($video->title);
            }
        });
    }

    public function tags()
    {
        return $this->belongsToMany(VideoTag::class, 'tag_video', 'video_id', 'video_tag_id')->withTimestamps();
    }
}
