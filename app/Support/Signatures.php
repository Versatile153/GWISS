<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class Signatures
{
    private const DISK = 'public';
    private const DIR = 'signatures';
    private const EXTENSIONS = ['png', 'jpg', 'jpeg', 'webp'];

    /**
     * Returns the image itself as a data URI, so it displays
     * without the public/storage link or a correct APP_URL.
     */
    public static function url(?string $path): ?string
    {
        $disk = Storage::disk(self::DISK);

        if (! $path || ! $disk->exists($path)) {
            return null;
        }

        $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp'        => 'image/webp',
            default       => 'image/png',
        };

        return "data:{$mime};base64," . base64_encode($disk->get($path));
    }

    public static function storeForClass(UploadedFile $file, ?string $oldPath = null): string
    {
        $path = $file->store(self::DIR . '/classes', self::DISK);

        if (! $path) {
            throw new \RuntimeException('Could not save the signature.');
        }

        // Remove the old file only after the new one is saved
        self::delete($oldPath);

        return $path;
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    public static function principalUrl(): ?string
    {
        return self::url(self::principalPath());
    }

    public static function storePrincipal(UploadedFile $file): void
    {
        self::deletePrincipal();

        $file->storeAs(self::DIR, 'principal.' . $file->extension(), self::DISK);
    }

    public static function deletePrincipal(): void
    {
        self::delete(self::principalPath());
    }

    private static function principalPath(): ?string
    {
        foreach (self::EXTENSIONS as $ext) {
            $path = self::DIR . "/principal.{$ext}";

            if (Storage::disk(self::DISK)->exists($path)) {
                return $path;
            }
        }

        return null;
    }
}