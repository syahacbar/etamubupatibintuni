<?php

namespace App\Services;

use App\Models\BukuTamu;
use App\Repositories\StatusHistoryRepository;

class StatusHistoryService
{
    protected $repository;

    public function __construct(StatusHistoryRepository $repository)
    {
        $this->repository = $repository;
    }

    public function updateStatus($bukuTamuId, $status, $keterangan = null)
    {
        $bukuTamu = BukuTamu::findOrFail($bukuTamuId);
        
        // Update status on BukuTamu
        $bukuTamu->update(['status' => $status]);

        // Create history record
        return $this->repository->create([
            'buku_tamu_id' => $bukuTamuId,
            'status' => $status,
            'keterangan' => $keterangan,
        ]);
    }

    public function getHistory($bukuTamuId)
    {
        return $this->repository->getByBukuTamuId($bukuTamuId);
    }
}
