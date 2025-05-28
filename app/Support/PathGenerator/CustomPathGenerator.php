<?php

namespace App\Support\PathGenerator;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

class CustomPathGenerator implements PathGenerator
{
    /*
     * Get the path for the given media, relative to the root storage path.
     */
    public function getPath(Media $media): string
    {
        // Contoh: Simpan semua gambar di direktori 'uploads'
        // return 'uploads/' . $media->file_name;

        // Contoh: Simpan berdasarkan nama koleksi (jika Anda menggunakan koleksi)
        // return $media->collection_name . '/' . $media->file_name;

        // Contoh: Simpan berdasarkan tanggal upload (misalnya: 2024/05/nama_file.jpg)
        // return date('Y/m/', strtotime($media->created_at)) . $media->file_name;

        // Contoh: Simpan di direktori 'images' tanpa sub-folder ID
        return '/';
    }

    /*
     * Get the path for conversions of the given media, relative to the root storage path.
     */
    public function getPathForConversions(Media $media): string
    {
        // Anda bisa menyesuaikan path untuk konversi juga.
        // Biasanya, konversi disimpan di sub-direktori 'conversions' di dalam path utama.
        return $this->getPath($media) . 'conversions/';
    }

    /*
     * Get the path for responsive images of the given media, relative to the root storage path.
     */
    public function getPathForResponsiveImages(Media $media): string
    {
        // Path untuk responsive images
        return $this->getPath($media) . 'responsive/';
    }
}
