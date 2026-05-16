<?php

namespace App\Services;

use App\Models\BukuTamu;
use App\Repositories\BukuTamuRepository;
use Illuminate\Support\Facades\Storage;

class BukuTamuService
{
    protected $repository;

    public function __construct(BukuTamuRepository $repository)
    {
        $this->repository = $repository;
    }

    public function createWithFoto(array $data)
    {
        if (isset($data['foto'])) {
            $fotoPath = $data['foto']->store('tamu-photos', 'public');
            $data['foto'] = $fotoPath;
        }

        return $this->repository->create($data);
    }

    public function updateWithFoto($id, array $data)
    {
        $bukuTamu = $this->repository->getById($id);

        if (isset($data['foto'])) {
            // Delete old photo if exists
            if ($bukuTamu->foto && Storage::disk('public')->exists($bukuTamu->foto)) {
                Storage::disk('public')->delete($bukuTamu->foto);
            }
            $fotoPath = $data['foto']->store('tamu-photos', 'public');
            $data['foto'] = $fotoPath;
        } else {
            unset($data['foto']);
        }

        return $this->repository->update($id, $data);
    }

    public function deleteWithRelations($id)
    {
        $bukuTamu = $this->repository->getById($id);

        // Delete photo
        if ($bukuTamu->foto && Storage::disk('public')->exists($bukuTamu->foto)) {
            Storage::disk('public')->delete($bukuTamu->foto);
        }

        // Delete related files (will cascade delete with soft delete)
        if ($bukuTamu->berkas) {
            foreach ($bukuTamu->berkas as $berkas) {
                if (Storage::disk('public')->exists($berkas->file_path)) {
                    Storage::disk('public')->delete($berkas->file_path);
                }
            }
        }

        return $this->repository->delete($id);
    }

    public function getDashboardStatistics()
    {
        return [
            'hari_ini' => $this->repository->getTodayCount(),
            'bulan_ini' => $this->repository->getMonthCount(),
            'status' => $this->repository->getStatusCount(),
            'bulanan' => $this->repository->getMonthlyStatistics(),
            'terbaru' => $this->repository->getRecentGuests(),
        ];
    }
}
