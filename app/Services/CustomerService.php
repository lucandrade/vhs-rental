<?php

namespace App\Services;

use App\Models\Customer;
use App\Repositories\CustomerRepository;
use App\ValueObjects\CustomerSearch;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CustomerService
{
    public function __construct(
        private readonly CustomerRepository $customerRepository,
    ) {}

    public function create(Customer $customer): Customer
    {
        return $this->customerRepository->create($customer);
    }

    public function update(Customer $customer): Customer
    {
        return $this->customerRepository->update($customer);
    }
    
    public function search(CustomerSearch $search): Paginator
    {
        return $this->customerRepository->search($search);
    }
    
    public function listAll(): Collection
    {
        return $this->customerRepository->listAll();
    }
    
    public function get(int $customerId): ?Customer
    {
        return $this->customerRepository->get($customerId);
    }

    public function findExistingCustomer(array $customerData): ?Customer
    {
        $customerName = Arr::get($customerData, 'name');
        $customerPhone = Arr::get($customerData, 'phone');

        if (empty($customerName) || empty($customerPhone)) {
            return null;
        }

        return $this->customerRepository->getExistingCustomer($customerName, $customerPhone);
    }

    public function validate(array $customerData): ValidatorContract
    {
        return Validator::make($customerData, [
            'name' => 'required|bail|string|max:255',
            'email' => 'nullable|email|unique:customers',
            'phone' => 'required|string|max:20',
            'phone' => [
                'required',
                'bail',
                'string',
                'max:20',
                Rule::unique('customers')->where(fn (Builder $query) => $query->where([
                    'name' => $customerData['name'],
                    'phone' => $customerData['phone']
                ])->when(array_key_exists('id', $customerData) && $customerData['id'], fn (Builder $query) => $query->where('id', '<>', $cusotmerData['id'])))
            ],
            'address' => 'nullable|string'
        ], [
            'phone.unique' => 'A member account with this name and phone number already exists'
        ]);
    }
}
