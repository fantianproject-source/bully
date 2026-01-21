<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    const MAX_FILE_SIZE = 10 * 1024 * 1024; // 10MB
    const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/gif'];
    const ALLOWED_PDF_TYPES = ['application/pdf'];
    const ALLOWED_DOCUMENT_TYPES = [
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ];

    public static function uploadPengaduanBukti(UploadedFile $file): array
    {
        // Validate file size
        if ($file->getSize() > self::MAX_FILE_SIZE) {
            throw new \Exception('File terlalu besar. Maksimal 10MB.');
        }

        $mimeType = $file->getMimeType();
        $fileType = self::getFileType($mimeType);

        if (!$fileType) {
            throw new \Exception('Tipe file tidak diperbolehkan. Gunakan: JPG, PNG, PDF, atau dokumen Office.');
        }

        // Generate unique filename
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('pengaduan-bukti', $filename, 'public');

        return [
            'file_url' => $path,
            'file_type' => $fileType,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
        ];
    }

    private static function getFileType(string $mimeType): ?string
    {
        if (in_array($mimeType, self::ALLOWED_IMAGE_TYPES)) {
            return 'image';
        }

        if (in_array($mimeType, self::ALLOWED_PDF_TYPES)) {
            return 'pdf';
        }

        if (in_array($mimeType, self::ALLOWED_DOCUMENT_TYPES)) {
            return 'document';
        }

        return null;
    }

    public static function deleteBukti(string $filePath): bool
    {
        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->delete($filePath);
        }
        return false;
    }
}
