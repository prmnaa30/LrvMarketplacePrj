<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory, SoftDeletes, Sluggable;

    /**
     * Assignable attributes
     *
     * @var list<string>
     */
    protected $fillable = [
        'vendor_id',
        'product_name',
        'slug',
        'price',
        'stock',
        'status',
        'description'
    ];

    /**
     * Slug attribute
     *
     * @var string */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'product_name'
            ]
        ];
    }


    /**
     * Hidden attributes
     *
     * @var list<string>
     */
    protected $hidden = [
        'deleted_at'
    ];

    public function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn() => 'Rp ' . number_format($this->price, 0, ',', '.')
        );
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    public function onWishlistBy()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    public function productImage()
    {
        return $this->hasOne(ProductImage::class, 'product_id');
    }
}

