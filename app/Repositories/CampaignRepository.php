<?php

namespace App\Repositories;

use App\Models\Campaign;

class CampaignRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Campaign::class;
    }

    public function findByStatus($status)
    {
        return $this->model->where('status', $status)->get();
    }

    public function getActiveCampaigns()
    {
        return $this->model->where('status', 'active')->get();
    }
}
