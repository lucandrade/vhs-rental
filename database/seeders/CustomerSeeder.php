<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $maxCustomers = 50;
        $noCustomers = Customer::query()->count();
        $remainingCustomers = $maxCustomers - $noCustomers;

        if ($remainingCustomers < 0) {
            return;
        }

        Customer::factory()->count($remainingCustomers)->create();
    }
}
