<?php

namespace App\Repositories;

use App\Models\StatusHistory;

class StatusHistoryRepository
{
    protected $model;

    public function __construct(StatusHistory $model)
    {
        $this->model = $model;
    }

    public function getByBukuTamuId($bukuTamuId)
    {
        return $this->model->where('buku_tamu_id', $bukuTamuId)
            ->with('user')
            ->latest()
            ->get();
    }

    public function create(array $data)
    {
        $data['user_id'] = auth()->id();
        return $this->model->create($data);
    }

    public function getById($id)
    {
        return $this->model->findOrFail($id);
    }
}
