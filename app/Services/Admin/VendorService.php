<?php

namespace App\Services\Admin;

use App\Models\Vendor;
use Hash;
use Illuminate\Support\Facades\DB;

class VendorService
{
    public function getAllVendors()
    {
        return Vendor::with('user')->paginate(10);
    }

    public function getVendorsDropdown()
    {
        return Vendor::get();
    }

    public function getVendorById(Vendor $vendor)
    {
        return $vendor->load('user');
    }

    public function createVendor(array $data)
    {
        return DB::transaction(function () use ($data) {
            $vendor = Vendor::create([
                'store_name' => $data['store_name'],
            ]);

            $vendor->user()->create([
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            return $vendor;
        });
    }

    public function updateVendor(Vendor $vendor, array $data)
    {
        return DB::transaction(function () use ($vendor, $data) {
            $vendor->update([
                'store_name' => $data['store_name'],
            ]);

            if (isset($data['email']) && $vendor->user) {
                $vendor->user->update(['email' => $data['email']]);
            }

            if (isset($data['password']) && $vendor->user) {
                $vendor->user->update(['password' => $data['password']]);
            }

            return $vendor;
        });
    }

    public function deleteVendor(Vendor $vendor)
    {
        return DB::transaction(function () use ($vendor) {
            $vendor->user->delete();
            return $vendor->delete();
        });
    }
}
?>
