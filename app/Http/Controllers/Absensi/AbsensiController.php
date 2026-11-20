<?php

namespace App\Http\Controllers\Absensi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Absensi\AbsensiStoreRequest;
use App\Http\Requests\Absensi\AbsensiUpdateRequest;
use App\Services\Absensi\AbsensiService;
use App\Services\Tools\ResponseService;
use App\Services\Tools\TransactionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

final class AbsensiController extends Controller
{
    public function __construct(
        private readonly AbsensiService $service,
        private readonly TransactionService $transaction,
        private readonly ResponseService $response,
    ) {}

    public function index(): View
    {
        return view('admin.absensi.index');
    }

    public function list(): JsonResponse
    {
        return $this->response->successResponse('Data absensi', $this->service->getListData());
    }

    public function show(string $id): JsonResponse
    {
        $data = $this->service->getDetailData((int) $id);

        return $data
            ? $this->response->successResponse('Data ditemukan', $data)
            : $this->response->errorResponse('Data tidak ditemukan', 404);
    }

    public function store(AbsensiStoreRequest $request): JsonResponse
    {
        return $this->transaction->handle(function () use ($request) {
            $data = $this->service->create($request->validated(), $request->file('lampiran'));

            return $this->response->successResponse('Absensi berhasil disimpan', $data, 201);
        });
    }

    public function update(AbsensiUpdateRequest $request, string $id): JsonResponse
    {
        $absensi = $this->service->findById((int) $id);
        if (! $absensi) {
            return $this->response->errorResponse('Data tidak ditemukan', 404);
        }

        return $this->transaction->handle(function () use ($request, $absensi) {
            $data = $this->service->update($absensi, $request->validated(), $request->file('lampiran'));

            return $this->response->successResponse('Absensi berhasil diperbarui', $data);
        });
    }

    public function destroy(string $id): JsonResponse
    {
        $absensi = $this->service->findById((int) $id);
        if (! $absensi) {
            return $this->response->errorResponse('Data tidak ditemukan', 404);
        }

        return $this->transaction->handle(function () use ($absensi) {
            $this->service->delete($absensi);

            return $this->response->successResponse('Absensi berhasil dihapus');
        });
    }
}
