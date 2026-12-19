<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'description', 'body', 'image_path', 'sort_order', 'status'])]
class Program extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::creating(function (self $program): void {
            if (blank($program->slug)) {
                $baseSlug = Str::slug($program->title) ?: 'program';
                $slug = $baseSlug;
                $suffix = 2;

                while (static::withTrashed()->where('slug', $slug)->exists()) {
                    $slug = "{$baseSlug}-{$suffix}";
                    $suffix++;
                }

                $program->slug = $slug;
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function photos()
    {
        return $this->hasMany(Photo::class)->orderBy('sort_order');
    }

    /** id => title pairs for the gallery admin select. */
    public static function selectOptions()
    {
        return static::published()->ordered()->pluck('title', 'id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
