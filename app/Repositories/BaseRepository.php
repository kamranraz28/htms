<?php

namespace App\Repositories;

use App\Interfaces\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;

    public function __construct()
    {
        $this->model = app($this->getModelClass());
    }

    abstract protected function getModelClass(): string;

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find($id): ?Model
    {
        return $this->model->find($id);
    }

    public function findOrFail($id): Model
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update($id, array $data): Model
    {
        $record = $this->findOrFail($id);
        $record->update($data);
        return $record->fresh();
    }

    public function delete($id): bool
    {
        return $this->findOrFail($id)->delete();
    }

    public function paginate($perPage = 15, array $with = [], array $withCount = [], array $orderBy = []): LengthAwarePaginator
    {
        $query = $this->model->with($with)->withCount($withCount);

        if (!empty($orderBy)) {
            foreach ($orderBy as $column => $direction) {
                $query->orderBy($column, $direction);
            }
        }

        return $query->paginate($perPage);
    }

    public function findByField($field, $value): Collection
    {
        return $this->model->where($field, $value)->get();
    }

    public function where(array $conditions): Collection
    {
        return $this->model->where($conditions)->get();
    }

    protected function query()
    {
        return $this->model->newQuery();
    }
}
