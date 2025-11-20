<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * We reuse the existing "posts" table so the public site continues to work.
     *
     * @var string
     */
    protected $table = 'posts';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'image',
        'image1',
        'image2',
        'image3',
        'image4',
        'image5',
        'video',
        'post_date',
        'is_published',
        'views_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'post_date' => 'date',
        'is_published' => 'boolean',
        'views_count' => 'integer',
    ];

    /**
     * Scope a query to only include published items.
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

    /**
     * Increment the view counter safely.
     *
     * @return void
     */
    public function recordView(): void
    {
        $this->increment('views_count');
    }
}

