<?php

namespace App\Repositories;

use App\Models\ArsipBerkas;

class ArsipBerkasRepository
{
    protected $model;

    public function __construct(ArsipBerkas $model)
    {
        $this->model = $model;
    }

    public function getByBukuTamuId($bukuTamuId)
    {
        return $this->model->where('buku_tamu_id', $bukuTamuId)->get();
    }

    public function create(array $data)
    {
        $data['uploaded_by'] = auth()->id();
        return $this->model->create($data);
    }

    public function getById($id)
    {
        return $this->model->findOrFail($id);
    }

    public function delete($id)
    {
        $berkas = $this->getById($id);
        $berkas->delete();
        return true;
    }

    public function deleteByBukuTamuId($bukuTamuId)
    {
        return $this->model->where('buku_tamu_id', $bukuTamuId)->delete();
    }
}
