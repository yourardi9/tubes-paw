<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Tenant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KtpFiles
{
    public static function store(UploadedFile $file): array
    {
        $path = $file->store('ktp_files', 'local');

        return [
            'ktp_original_filename' => $file->getClientOriginalName(),
            'ktp_encrypted_filename' => basename($path),
        ];
    }

    public static function download(string $filename, ?string $original, string $name): StreamedResponse
    {
        $path = 'ktp_files/'.$filename;
        abort_unless(Storage::disk('local')->exists($path), 404);
        $extension = pathinfo($original ?? 'ktp.pdf', PATHINFO_EXTENSION) ?: 'pdf';

        return Storage::disk('local')->download($path, Str::slug($name).'-ktp.'.$extension);
    }

    public static function removeIfUnused(?string $filename): void
    {
        if ($filename && ! Booking::where('ktp_encrypted_filename', $filename)->exists()
            && ! Tenant::where('ktp_encrypted_filename', $filename)->exists()) {
            Storage::disk('local')->delete('ktp_files/'.$filename);
        }
    }
}
