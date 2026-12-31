<?php

namespace FlipPlay\Services;

use FlipPlay\Models\Media;

class MediaLibrary
{
    /** @var Media[] */
    private array $mediaList = [];

    // Menambahkan media ke library.
    public function addMedia(Media $media): void
    {
        foreach ($this->mediaList as $existingMedia) {
            if ($existingMedia->getTitle() === $media->getTitle()) {
                echo "Media '{$media->getTitle()}' sudah terdaftar di library.\n";
                return;
            }
        }

        $this->mediaList[] = $media;

        echo "Berhasil menambahkan '{$media->getTitle()}' ke library.\n";
    }

    // Mengambil seluruh media.
    public function getAll(): array
    {
        return $this->mediaList;
    }

    // Mencari media berdasarkan judul.
    public function searchByTitle(string $keyword): ?Media
    {
        foreach ($this->mediaList as $media) {
            if (stripos($media->getTitle(), $keyword) !== false) {
                return $media;
            }
        }

        return null;
    }

    // Menampilkan seluruh media.
    public function showAll(): void
    {
        echo "\n=== DAFTAR MEDIA FLIPPLAY ===\n";

        if (count($this->mediaList) === 0) {
            echo "Belum ada media di library.\n";
            return;
        }

        foreach ($this->mediaList as $index => $media) {
            // Polymorphism: detail mengikuti jenis objek.
            echo ($index + 1) . ". " . $media->getDetail() . "\n";
        }
    }
}
