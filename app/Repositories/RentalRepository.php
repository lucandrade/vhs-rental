<?php

namespace App\Repositories;

use App\Models\Rental;
use App\ValueObjects\RentalSearch;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class RentalRepository {
    public function __construct(private readonly Rental $model) {}

    public function create(array $data): Rental
    {
        return $this->model->create($data);
    }

    public function createItem(Rental $rental, array $itemData)
    {
        return $rental->items()->create($itemData);
    }

    public function update(Rental $rental, array $data): Rental
    {
        $rental->update($data);
        return $rental;
    }

    public function search(RentalSearch $search): Paginator
    {
        return $this
            ->model
            ->query()
            ->when($search->fromDate, fn (Builder $query) => $query->where('due_date', '>=', $search->fromDate))
            ->when($search->toDate, fn (Builder $query) => $query->where('due_date', '<=', $search->toDate))
            ->paginate()
            ->withQueryString();
    }

    public function listDueToday(): Collection
    {
        return $this
            ->model
            ->query()
            ->whereNull('returned_at')
            ->whereRaw('due_date = curdate()')
            ->get();
    }

    public function listDue(): Collection
    {
        return $this
            ->model
            ->query()
            ->whereNull('returned_at')
            ->whereRaw('due_date < curdate()')
            ->get();
    }

    public function listByMovie(int $movieId): Collection
    {
        return $this
            ->model
            ->query()
            ->whereNull('returned_at')
            ->whereHas('items', fn (Builder $query) => $query->where('movie_id', $movieId))
            ->get();
    }
}
