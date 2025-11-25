<?php

namespace App\Services\Admin;

use App\Models\Customer;
use Hash;
use Illuminate\Support\Facades\DB;

class CustomerService
{
    public function getAllCustomers()
    {
        return Customer::with('user')->paginate(10);
    }

    public function getCustomerById(Customer $customer)
    {
        return $customer->load('user');
    }

    public function createCustomer(array $data)
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::create([
                'name' => $data['name'],
                'address' => $data['address'],
                'phone' => $data['phone'],
            ]);

            $customer->user()->create([
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            return $customer;
        });
    }

    public function updateCustomer(Customer $customer, array $data)
    {
        return DB::transaction(function () use ($customer, $data) {
            $customer->update([
                'name' => $data['name'],
                'address' => $data['address'],
                'phone' => $data['phone'],
            ]);

            if (isset($data['email']) && $customer->user) {
                $customer->user->update(['email' => $data['email']]);
            }

            if (isset($data['password']) && $customer->user) {
                $customer->user->update(['password' => $data['password']]);
            }

            return $customer;
        });
    }

    public function deleteCustomer(Customer $customer)
    {
        return DB::transaction(function () use ($customer) {
            $customer->user->delete();
            return $customer->delete();
        });
    }
}

?>
