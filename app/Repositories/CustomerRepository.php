<?php

namespace App\Repositories;

use App\Models\Customer;
use App\ValueObjects\CustomerSearch;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class CustomerRepository {
    public function __construct(private readonly Customer $model) {}

    public function get(int $customerId): ?Customer
    {
        return $this->model->query()->find($customerId);
    }

    public function create(Customer $customer): Customer
    {
        $customer->save();
        return $customer;
    }

    public function update(Customer $customer): Customer
    {
        $customer->save();
        return $customer;
    }

    public function search(CustomerSearch $search): Paginator
    {
        return $this
            ->model
            ->query()
            ->when($search->name, fn (Builder $query) => $query->whereRaw('lower(name) like ?', ['%' . strtolower($search->name) . '%']))
            ->when($search->phone, fn (Builder $query) => $query->whereRaw('lower(phone) like ?', ['%' . strtolower($search->phone) . '%']))
            ->when($search->email, fn (Builder $query) => $query->whereRaw('lower(email) like ?', ['%' . strtolower($search->email) . '%']))
            ->when($search->address, fn (Builder $query) => $query->whereRaw('lower(address) like ?', ['%' . strtolower($search->address) . '%']))
            ->paginate()
            ->withQueryString();
    }

    public function listAll(): Collection
    {
        return $this
            ->model
            ->query()
            ->orderBy('name')
            ->get();
    }

    public function getExistingCustomer(string $customerName, string $customerPhone): ?Customer
    {
        return $this
            ->model
            ->query()
            ->where([
                'name' => $customerName,
                'phone' => $customerPhone
            ])
            ->first();
    }
}
