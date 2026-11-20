<?php

namespace App\Http\Controllers\Admin\Absensi;

use App\Http\Controllers\Controller;
use App\Services\Absensi\AbsensiService;
use App\Services\Tools\ResponseService;
use App\Services\Tools\TransactionService;
use Illuminate\Http\JsonResponse;

final class AbsensiApprovalController extends Controller
{
    public function __construct(
        private readonly AbsensiService $service,
        private readonly TransactionService $transaction,
        private readonly ResponseService $response,
    ) {}

    public function approve(string $id): JsonResponse
    {
        $absensi = $this->service->findById((int) $id);
        if (! $absensi) {
            return $this->response->errorResponse('Data tidak ditemukan', 404);
        }
        if ($absensi->status !== 'PENDING') {
            return $this->response->errorResponse('Pengajuan ini tidak menunggu persetujuan.');
        }

        return $this->transaction->handle(function () use ($absensi) {
            $data = $this->service->approve($absensi);

            return $this->response->successResponse('Pengajuan disetujui', $data);
        });
    }

    public function reject(string $id): JsonResponse
    {
        $absensi = $this->service->findById((int) $id);
        if (! $absensi) {
            return $this->response->errorResponse('Data tidak ditemukan', 404);
        }
        if ($absensi->status !== 'PENDING') {
            return $this->response->errorResponse('Pengajuan ini tidak menunggu persetujuan.');
        }

        return $this->transaction->handle(function () use ($absensi) {
            $data = $this->service->reject($absensi);

            return $this->response->successResponse('Pengajuan ditolak', $data);
        });
    }
}
