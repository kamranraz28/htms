<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    public function all(): Collection;

    public function find($id): ?Model;

    public function findOrFail($id): Model;

    public function create(array $data): Model;

    public function update($id, array $data): Model;

    public function delete($id): bool;

    public function paginate($perPage = 15): LengthAwarePaginator;

    public function findByField($field, $value): Collection;

    public function where(array $conditions): Collection;
}
