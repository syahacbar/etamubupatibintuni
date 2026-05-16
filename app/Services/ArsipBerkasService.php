<?php

namespace App\Services;

use App\Repositories\ArsipBerkasRepository;
use Illuminate\Support\Facades\Storage;

class ArsipBerkasService
{
    protected $repository;

    public function __construct(ArsipBerkasRepository $repository)
    {
        $this->repository = $repository;
    }

    public function uploadFiles($bukuTamuId, $files)
    {
        $uploadedFiles = [];

        foreach ($files as $file) {
            $filePath = $file->store("berkas/tamu-{$bukuTamuId}", 'public');
            $data = [
                'buku_tamu_id' => $bukuTamuId,
                'nama_berkas' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
            ];
            $uploadedFiles[] = $this->repository->create($data);
        }

        return $uploadedFiles;
    }

    public function deleteFile($id)
    {
        $berkas = $this->repository->getById($id);

        // Delete from storage
        if (Storage::disk('public')->exists($berkas->file_path)) {
            Storage::disk('public')->delete($berkas->file_path);
        }

        // Delete from database
        return $this->repository->delete($id);
    }

    public function getFileUrl($id)
    {
        $berkas = $this->repository->getById($id);
        return Storage::disk('public')->url($berkas->file_path);
    }
}
