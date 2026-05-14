<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasSlug;

    protected $fillable = [
        'category_id', 'name', 'slug', 'excerpt', 'description',
        'featured_image', 'gallery', 'specifications', 'is_published', 'sort_order',
    ];

    protected $casts = [
        'gallery'        => 'array',
        'specifications' => 'array',
        'is_published'   => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
