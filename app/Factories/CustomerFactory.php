<?php

namespace App\Factories;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

final class CustomerFactory
{
    public function fromRequest(Request $request): Customer
    {
        $customer = new Customer();
        $customer->fill($request->except('_token'));

        return $customer;
    }

    public function make(array $customerData): Customer
    {
        $customer = new Customer();
        $customer->fill(Arr::only($customerData, $customer->getFillable()));

        return $customer;
    }
}
