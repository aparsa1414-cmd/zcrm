<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public function upload(UploadedFile $file, string $folder, string $disk = 'public'): array
    {
        $filename  = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path      = $file->storeAs($folder, $filename, $disk);

        return [
            'file_path'  => $path,
            'mime_type'  => $file->getMimeType(),
            'file_size'  => $file->getSize(),
            'disk'       => $disk,
        ];
    }

    public function delete(string $path, string $disk = 'public'): void
    {
        if (Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }

    public function isImage(UploadedFile $file): bool
    {
        return in_array($file->getMimeType(), [
            'image/jpeg', 'image/png', 'image/webp', 'image/gif',
        ]);
    }

    public function isVideo(UploadedFile $file): bool
    {
        return in_array($file->getMimeType(), [
            'video/mp4', 'video/avi', 'video/quicktime',
        ]);
    }

    public function getAttachmentType(UploadedFile $file): string
    {
        if ($this->isImage($file)) return 'image';
        if ($this->isVideo($file)) return 'video';
        return 'document';
    }
}
