<?php

namespace App\Http\Controllers\Admin\Karyawan;

use App\Exports\KaryawanExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Karyawan\KaryawanFotoRequest;
use App\Http\Requests\Karyawan\KaryawanStoreRequest;
use App\Http\Requests\Karyawan\KaryawanUpdateRequest;
use App\Services\Karyawan\KaryawanService;
use App\Services\Tools\ResponseService;
use App\Services\Tools\TransactionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class KaryawanController extends Controller
{
    public function __construct(
        private readonly KaryawanService $service,
        private readonly TransactionService $transaction,
        private readonly ResponseService $response,
    ) {}

    public function index(): View
    {
        return view('admin.karyawan.index');
    }

    public function list(): JsonResponse
    {
        return $this->response->successResponse('Data karyawan', $this->service->getListData());
    }

    public function show(string $id): JsonResponse
    {
        $data = $this->service->getDetailData((int) $id);

        return $data
            ? $this->response->successResponse('Data ditemukan', $data)
            : $this->response->errorResponse('Data tidak ditemukan', 404);
    }

    public function store(KaryawanStoreRequest $request): JsonResponse
    {
        return $this->transaction->handle(function () use ($request) {
            $data = $this->service->create($request->validated(), $request->file('foto'));

            return $this->response->successResponse('Karyawan berhasil ditambahkan', $data, 201);
        });
    }

    public function update(KaryawanUpdateRequest $request, string $id): JsonResponse
    {
        $karyawan = $this->service->findById((int) $id);
        if (! $karyawan) {
            return $this->response->errorResponse('Data tidak ditemukan', 404);
        }

        return $this->transaction->handle(function () use ($request, $karyawan) {
            $data = $this->service->update($karyawan, $request->validated());

            return $this->response->successResponse('Data karyawan berhasil diperbarui', $data);
        });
    }

    public function destroy(string $id): JsonResponse
    {
        $karyawan = $this->service->findById((int) $id);
        if (! $karyawan) {
            return $this->response->errorResponse('Data tidak ditemukan', 404);
        }

        return $this->transaction->handle(function () use ($karyawan) {
            $this->service->delete($karyawan);

            return $this->response->successResponse('Data karyawan berhasil dihapus');
        });
    }

    public function export(): BinaryFileResponse
    {
        return Excel::download(new KaryawanExport(), 'data-karyawan-'.date('Ymd-His').'.xlsx');
    }

    public function foto(KaryawanFotoRequest $request, string $id): JsonResponse
    {
        $karyawan = $this->service->findById((int) $id);
        if (! $karyawan) {
            return $this->response->errorResponse('Data tidak ditemukan', 404);
        }

        return $this->transaction->handle(function () use ($request, $karyawan) {
            $data = $this->service->updateFoto($karyawan, $request->file('foto'));

            return $this->response->successResponse('Foto berhasil diperbarui', $data);
        });
    }

    public function exportCsv(): BinaryFileResponse
    {
        return Excel::download(new KaryawanExport(), 'data-karyawan-'.date('Ymd-His').'.csv', ExcelFormat::CSV);
    }
}
