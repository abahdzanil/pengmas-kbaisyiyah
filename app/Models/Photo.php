<?php

namespace App\Models;

use Database\Factories\PhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['gallery_category_id', 'program_id', 'image_path', 'caption', 'description', 'sort_order', 'status', 'is_home_activity'])]
class Photo extends Model
{
    /** @use HasFactory<PhotoFactory> */
    use HasFactory, SoftDeletes;

    public function category()
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    protected function casts(): array
    {
        return ['is_home_activity' => 'boolean'];
    }

    /**
     * Only one photo can fill the home activity card: ticking it on one
     * photo clears it from every other.
     */
    protected static function booted(): void
    {
        static::saved(function (self $photo) {
            if ($photo->is_home_activity && ($photo->wasRecentlyCreated || $photo->wasChanged('is_home_activity'))) {
                static::query()
                    ->whereKeyNot($photo->getKey())
                    ->where('is_home_activity', true)
                    ->update(['is_home_activity' => false]);
            }
        });
    }
}
