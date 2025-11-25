<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    /** @use HasFactory<\Database\Factories\VendorFactory> */
    use HasFactory;

    /**
     * Assignable attributes
     *
     * @var list<string>
     */
    protected $fillable = [
        'store_name'
    ];

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
