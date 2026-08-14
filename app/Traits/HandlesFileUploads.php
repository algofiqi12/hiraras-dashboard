<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesFileUploads
{
    /**
     * Upload file ke storage dan kembalikan path-nya.
     * Secara opsional hapus file lama jika ada.
     *
     * @param  UploadedFile  $file        File baru yang diupload
     * @param  string        $directory   Direktori tujuan di storage/public (mis. 'produk', 'users')
     * @param  string|null   $oldFilePath Path file lama yang akan dihapus (jika ada)
     * @return string                     Path file baru yang tersimpan
     */
    protected function uploadFile(
        UploadedFile $file,
        string $directory,
        ?string $oldFilePath = null
    ): string {
        $this->deleteFileIfExists($oldFilePath);

        return $file->store($directory, 'public');
    }

    /**
     * Hapus file dari storage jika ada dan file tersebut benar-benar ada.
     *
     * @param  string|null  $filePath  Path file di storage/public
     * @return void
     */
    protected function deleteFileIfExists(?string $filePath): void
    {
        if ($filePath && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }
    }
}
