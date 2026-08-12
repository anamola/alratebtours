<?php

namespace App\Http\Controllers\Admin\Concerns;

trait StoresUploadedImages
{
    protected function storeImage($file, string $folder): string
    {
        $path = $file->store($folder, 'public');

        return '/storage/' . $path;
    }
}
