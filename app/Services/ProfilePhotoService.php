<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfilePhotoService
{
    private const DISK = 'public';

    private const DIRECTORY = 'profile-photos';

    public function store(?string $base64OrPath, ?UploadedFile $file = null, ?string $existingPath = null): ?string
    {
        if ($file) {
            return $this->storeUploadedFile($file, $existingPath);
        }

        if ($base64OrPath === null || $base64OrPath === '') {
            return null;
        }

        if (str_starts_with($base64OrPath, 'data:image')) {
            return $this->storeBase64($base64OrPath, $existingPath);
        }

        if ($this->isExistingStoredReference($base64OrPath)) {
            $path = $this->extractStoragePath($base64OrPath);
            if (Storage::disk(self::DISK)->exists($path)) {
                return $path;
            }
            return $existingPath;
        }

        return $existingPath;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    public function url(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'data:')) {
            return $path;
        }

        $storagePath = $this->normalizeStoragePath($path);

        if (!Storage::disk(self::DISK)->exists($storagePath)) {
            return null;
        }

        return '/storage/' . ltrim($storagePath, '/');
    }

    private function normalizeStoragePath(string $path): string
    {
        if (str_starts_with($path, self::DIRECTORY . '/')) {
            return $path;
        }

        if (preg_match('#/storage/(.+)$#', $path, $matches)) {
            return $matches[1];
        }

        if (!str_contains($path, '/') && !str_starts_with($path, self::DIRECTORY)) {
            return self::DIRECTORY . '/' . $path;
        }

        return $path;
    }

    private function storeUploadedFile(UploadedFile $file, ?string $existingPath): string
    {
        $this->delete($existingPath);

        return $file->store(self::DIRECTORY, self::DISK);
    }

    private function storeBase64(string $dataUrl, ?string $existingPath): string
    {
        if (!preg_match('/^data:image\/(\w+);base64,/', $dataUrl, $matches)) {
            throw new \InvalidArgumentException('Invalid profile photo format.');
        }

        $extension = match (strtolower($matches[1])) {
            'jpeg', 'jpg' => 'jpg',
            'png' => 'png',
            'gif' => 'gif',
            'webp' => 'webp',
            default => throw new \InvalidArgumentException('Unsupported image type.'),
        };

        $decoded = base64_decode(
            substr($dataUrl, strpos($dataUrl, ',') + 1),
            true
        );

        if ($decoded === false) {
            throw new \InvalidArgumentException('Could not decode profile photo.');
        }

        if (strlen($decoded) > 2 * 1024 * 1024) {
            throw new \InvalidArgumentException('Profile photo must be 2MB or smaller.');
        }

        $this->delete($existingPath);

        $path = self::DIRECTORY . '/' . Str::uuid() . '.' . $extension;
        Storage::disk(self::DISK)->put($path, $decoded);

        return $path;
    }

    private function isExistingStoredReference(string $value): bool
    {
        return str_starts_with($value, self::DIRECTORY . '/')
            || str_contains($value, '/storage/' . self::DIRECTORY . '/');
    }

    private function extractStoragePath(string $value): string
    {
        if (str_starts_with($value, self::DIRECTORY . '/')) {
            return $value;
        }

        if (preg_match('#/storage/(.+)$#', $value, $matches)) {
            return $matches[1];
        }

        return $value;
    }
}
