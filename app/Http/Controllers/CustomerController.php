<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Factories\CustomerFactory;
use App\ValueObjects\CustomerSearch;
use App\Services\CustomerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    public function __construct(
        private readonly CustomerService $service,
        private readonly CustomerFactory $factory,
    ) {}

    public function index(Request $request) {
        $customers = [];

        try {
            $customers = $this->service->search(
                new CustomerSearch(
                    name: $request->get('name'),
                    phone: $request->get('phone'),
                    email: $request->get('email'),
                    address: $request->get('address'),
                )
            );
        } catch (\Throwable $e) {
            Log::error('Error fetching customers', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);
        }

        return view('customers.index', compact('customers'));
    }

    public function create() {
        return view('customers.form');
    }

    public function store(Request $request) {
        try {
            $validator = $this->service->validate($request->all());

            if ($validator->fails()) {
                return redirect()->route('customers.create')->withInput()->with('error', 'Error creating customer account')->withErrors($validator);
            }

            $customer = $this->factory->fromRequest($request);
            $this->service->create($customer);

            return redirect()->route('customers.index')->with('success', 'Customer account created.');
        } catch (\Throwable $e) {
            Log::error('Error creating customer', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);
            return redirect()->route('customers.create')->withInput()->with('error', 'Error creating customer.');
        }
    }

    public function edit(Customer $customer) {
        return view('customers.form', compact('customer'));
    }

    public function update(Request $request, Customer $customer) {
        try {
            $validator = $this->service->validate($request->all());

            if ($validator->fails()) {
                return redirect()->route('customers.edit', $customer)->withInput()->with('error', 'Error updating customer.')->withErrors($validator);
            }

            $customer->fill($request->all());
            $updatedCustomer = $this->service->update($customer);

            return redirect()->route('customers.edit', $updatedCustomer)->with('success', 'Customer updated.');
        } catch (\Throwable $e) {
            Log::error('Error creating customer', [
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);
            return redirect()->route('customers.edit', ['id' => $customer->id])->withInput()->with('error', 'Error updating customer.');
        }
    }

    public function destroy(Customer $customer) {
        $customer->delete();
        return back()->with('success', 'Customer removed.');
    }
}
