<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArsipBerkasRequest;
use App\Repositories\ArsipBerkasRepository;
use App\Services\ArsipBerkasService;
use Illuminate\Http\Request;

class ArsipBerkasController extends Controller
{
    public function __construct(
        protected ArsipBerkasRepository $arsipBerkasRepository,
        protected ArsipBerkasService $arsipBerkasService
    ) {}

    public function upload(StoreArsipBerkasRequest $request, $bukuTamuId)
    {
        $this->arsipBerkasService->uploadFiles($bukuTamuId, $request->file('berkas'));

        return redirect()->back()->with('success', 'File berhasil diupload.');
    }

    public function download($id)
    {
        $berkas = $this->arsipBerkasRepository->getById($id);

        return response()->download(
            storage_path('app/public/' . $berkas->file_path),
            $berkas->nama_berkas
        );
    }

    public function destroy($id)
    {
        $berkas = $this->arsipBerkasRepository->getById($id);
        $bukuTamuId = $berkas->buku_tamu_id;

        $this->arsipBerkasService->deleteFile($id);

        return redirect()->back()->with('success', 'File berhasil dihapus.');
    }
}
