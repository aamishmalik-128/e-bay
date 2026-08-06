<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'slug',
        'description',
        'base_price',
        'stock',
        'sku',
        'images',
        'is_active',
    ];

    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
        'base_price' => 'decimal:2',
    ];

    protected $appends = ['main_image', 'image_urls'];

    public function getMainImageAttribute()
    {
        if (empty($this->images) || !is_array($this->images) || count($this->images) === 0) {
            return null;
        }

        $img = $this->images[0];
        if (Str::startsWith($img, ['http://', 'https://'])) {
            return $img;
        }

        return asset('storage/' . $img);
    }

    public function getImageUrlsAttribute()
    {
        if (empty($this->images) || !is_array($this->images)) {
            return [];
        }

        return array_map(function ($img) {
            if (Str::startsWith($img, ['http://', 'https://'])) {
                return $img;
            }
            return asset('storage/' . $img);
        }, $this->images);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
