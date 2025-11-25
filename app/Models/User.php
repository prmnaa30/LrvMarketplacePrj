<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function userable()
    {
        return $this->morphTo();
    }

    public function favorites()
    {
        return $this->belongsToMany(Product::class, 'favorites')->withTimestamps();
    }

    public function getRoleAttribute()
    {
        // cth: 'App\Models\Admin' diubah ke 'admin'
        return strtolower(class_basename($this->userable_type));
    }

    public function getNameAttribute()
    {
        if (!$this->userable)
            return 'User';

        return match (class_basename($this->userable_type)) {
            'Admin', 'Customer' => $this->userable->name,
            'Vendor' => $this->userable->{'store_name'},
            default => 'User',
        };
    }

    public function getDashboardRouteAttribute()
    {
        return match ($this->role) {
            'admin' => route('admin.dashboard'),
            'vendor' => route('vendor.dashboard'),
            'customer' => route('dashboard')
        };
    }
}
