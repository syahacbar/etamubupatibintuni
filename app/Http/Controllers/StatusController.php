<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateStatusRequest;
use App\Services\StatusHistoryService;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function __construct(protected StatusHistoryService $statusHistoryService) {}

    public function update(UpdateStatusRequest $request, $bukuTamuId)
    {
        $this->statusHistoryService->updateStatus(
            $bukuTamuId,
            $request->input('status'),
            $request->input('keterangan')
        );

        return redirect()->back()->with('success', 'Status tamu berhasil diperbarui.');
    }
}
