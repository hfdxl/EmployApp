<?php

namespace App\Services\Tools;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

final class FileUploadService
{
    private const int MAX_SIZE = 5 * 1024 * 1024;

    public function upload(
        UploadedFile $file,
        string $directory,
        array $allowed = ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
    ): string {
        if (! $file->isValid()) {
            throw new InvalidArgumentException('File tidak valid atau rusak.');
        }

        if ($file->getSize() > self::MAX_SIZE) {
            throw new InvalidArgumentException('Ukuran file maksimal 5 MB.');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (! in_array($extension, $allowed, true)) {
            throw new InvalidArgumentException('Format file tidak diizinkan: .'.$extension);
        }

        $fileName = Str::uuid()->toString().'.'.$extension;
        Storage::disk('public')->putFileAs($directory, $file, $fileName);

        return $fileName;
    }

    public function delete(?string $fileName, string $directory): void
    {
        if ($fileName) {
            Storage::disk('public')->delete($directory.'/'.$fileName);
        }
    }

    public function url(?string $fileName, string $directory): ?string
    {
        return $fileName ? asset('storage/'.$directory.'/'.$fileName) : null;
    }
}
