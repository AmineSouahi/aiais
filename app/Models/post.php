<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'image1',
        'image2',
        'image3',
        'image4',
        'image5',
        'post_date',
        'video',
        'is_published',
        'views_count',
    ];

    protected $casts = [
        'post_date' => 'date',
        'is_published' => 'boolean',
        'views_count' => 'integer',
    ];

    public function comments()
    {
        return $this->hasMany(PostComment::class);
    }

    /**
     * Scope a query to only include published posts.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<self>  $query
     * @return \Illuminate\Database\Eloquent\Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where(function (Builder $query) {
            $query->where('is_published', true)
                ->orWhereNull('is_published');
        });
    }
}
