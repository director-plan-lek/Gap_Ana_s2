<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GoogleDriveService
{
    public function upload(UploadedFile $file, string $folderPath): array
    {
        $storedPath = $file->storeAs('evidence/'.trim($folderPath, '/'), Str::uuid().'-'.$file->getClientOriginalName(), 'local');

        return [
            'drive_file_id' => 'mvp-'.Str::uuid(),
            'drive_folder_id' => sha1($folderPath),
            'webViewLink' => url('/storage/'.ltrim($storedPath, '/')),
            'mimeType' => $file->getClientMimeType(),
            'size' => $file->getSize() ?? 0,
            'sha256' => hash_file('sha256', Storage::disk('local')->path($storedPath)),
        ];
    }
}
