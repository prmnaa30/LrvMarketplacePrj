<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;

class ProductPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function before(User $user, $ability)
    {
        if ($user->userable_type === 'App\Models\Admin') {
            return true;
        }
    }

    public function update(User $user, Product $product)
    {
        if ($user->userable_type !== Vendor::class) {
            return false;
        }

        return $user->userable_id === $product->vendor_id;
    }

    public function delete(User $user, Product $product)
    {
        if ($user->userable_type !== Vendor::class) {
            return false;
        }

        return $user->userable_id === $product->vendor_id;
    }
}
