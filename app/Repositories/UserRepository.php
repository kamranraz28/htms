<?php

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    protected function getModelClass(): string
    {
        return User::class;
    }

    public function findByEmail($email)
    {
        return $this->model->where('email', $email)->first();
    }

    public function getUsersByRole($role)
    {
        return $this->model->role($role)->get();
    }

    public function getUsersByProperty($propertyId)
    {
        return $this->model->where('property_id', $propertyId)->get();
    }
}
