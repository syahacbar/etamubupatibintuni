<?php

namespace App\Repositories;

use App\Models\BukuTamu;
use Illuminate\Pagination\Paginator;

class BukuTamuRepository
{
    protected $model;

    public function __construct(BukuTamu $model)
    {
        $this->model = $model;
    }

    public function getAll($perPage = 15)
    {
        return $this->model->with('user', 'berkas', 'statusHistories')
            ->latest()
            ->paginate($perPage);
    }

    public function getAllWithFilters($filters = [], $perPage = 15)
    {
        $query = $this->model->with('user', 'berkas', 'statusHistories');

        if (isset($filters['status']) && $filters['status']) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['prioritas']) && $filters['prioritas']) {
            $query->where('prioritas', $filters['prioritas']);
        }

        if (isset($filters['search']) && $filters['search']) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                    ->orWhere('nik', 'like', "%$search%")
                    ->orWhere('instansi', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        if (isset($filters['tanggal_dari']) && $filters['tanggal_dari']) {
            $query->whereDate('tanggal_kunjungan', '>=', $filters['tanggal_dari']);
        }

        if (isset($filters['tanggal_sampai']) && $filters['tanggal_sampai']) {
            $query->whereDate('tanggal_kunjungan', '<=', $filters['tanggal_sampai']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function getById($id)
    {
        return $this->model->with('user', 'berkas', 'statusHistories.user')->findOrFail($id);
    }

    public function create(array $data)
    {
        $data['user_id'] = auth()->id();
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $bukuTamu = $this->getById($id);
        $bukuTamu->update($data);
        return $bukuTamu;
    }

    public function delete($id)
    {
        $bukuTamu = $this->getById($id);
        $bukuTamu->delete();
        return true;
    }

    public function getTodayCount()
    {
        return $this->model->whereDate('tanggal_kunjungan', today())->count();
    }

    public function getMonthCount()
    {
        return $this->model->whereMonth('tanggal_kunjungan', now()->month)
            ->whereYear('tanggal_kunjungan', now()->year)
            ->count();
    }

    public function getStatusCount()
    {
        return $this->model->select('status')
            ->selectRaw('count(*) as total')
            ->groupBy('status')
            ->get()
            ->keyBy('status');
    }

    public function getMonthlyStatistics()
    {
        return $this->model->selectRaw('MONTH(tanggal_kunjungan) as bulan, COUNT(*) as total')
            ->whereYear('tanggal_kunjungan', now()->year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();
    }

    public function getRecentGuests($limit = 10)
    {
        return $this->model->with('user')
            ->latest()
            ->limit($limit)
            ->get();
    }
}
