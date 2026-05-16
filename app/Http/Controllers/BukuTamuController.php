<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBukuTamuRequest;
use App\Http\Requests\UpdateBukuTamuRequest;
use App\Repositories\BukuTamuRepository;
use App\Services\BukuTamuService;
use Illuminate\Http\Request;

class BukuTamuController extends Controller
{
    public function __construct(
        protected BukuTamuRepository $bukuTamuRepository,
        protected BukuTamuService $bukuTamuService
    ) {}

    public function index(Request $request)
    {
        $filters = [
            'status' => $request->input('status'),
            'prioritas' => $request->input('prioritas'),
            'search' => $request->input('search'),
            'tanggal_dari' => $request->input('tanggal_dari'),
            'tanggal_sampai' => $request->input('tanggal_sampai'),
        ];

        $bukuTamus = $this->bukuTamuRepository->getAllWithFilters($filters);

        return view('buku-tamu.index', [
            'bukuTamus' => $bukuTamus,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return view('buku-tamu.create');
    }

    public function store(StoreBukuTamuRequest $request)
    {
        $this->bukuTamuService->createWithFoto($request->validated());

        return redirect()->route('buku-tamu.index')->with('success', 'Data tamu berhasil ditambahkan.');
    }

    public function show($id)
    {
        $bukuTamu = $this->bukuTamuRepository->getById($id);

        return view('buku-tamu.show', ['bukuTamu' => $bukuTamu]);
    }

    public function edit($id)
    {
        $bukuTamu = $this->bukuTamuRepository->getById($id);

        return view('buku-tamu.edit', ['bukuTamu' => $bukuTamu]);
    }

    public function update(UpdateBukuTamuRequest $request, $id)
    {
        $this->bukuTamuService->updateWithFoto($id, $request->validated());

        return redirect()->route('buku-tamu.show', $id)->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->bukuTamuService->deleteWithRelations($id);

        return redirect()->route('buku-tamu.index')->with('success', 'Data tamu berhasil dihapus.');
    }
}

