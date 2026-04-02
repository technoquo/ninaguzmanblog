<?php

namespace App\Services;

use Cloudinary\Cloudinary;

class CloudinaryService
{
    private Cloudinary $cloudinary;

    public function __construct()
    {
        $this->cloudinary = new Cloudinary(
            sprintf(
                'cloudinary://%s:%s@%s',
                config('cloudinary.api_key'),
                config('cloudinary.api_secret'),
                config('cloudinary.cloud_name'),
            )
        );
    }

    public function upload(string $filePath, string $folder): string
    {
        $result = $this->cloudinary->uploadApi()->upload($filePath, [
            'folder' => $folder,
        ]);

        return $result['public_id'];
    }

    public function destroy(string $publicId): void
    {
        $this->cloudinary->uploadApi()->destroy($publicId);
    }
}
