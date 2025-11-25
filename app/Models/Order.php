<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    /**
     * Assignable attributes
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'total_price',
        'status'
    ];

    public function formattedTotalPrice(): Attribute
    {
        return Attribute::make(
            get: fn() => 'Rp ' . number_format($this->total_price, 0, ',', '.')
        );
    }

    // Statuses (used in services)
    public const STATUSES = ['Pending', 'Paid', 'Shipped', 'Completed', 'Cancelled'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
}
