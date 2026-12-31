<?php

namespace FlipPlay\Models;

class User
{
    private string $name;

    /** @var Media[] */
    private array $collection = [];

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addToCollection(Media $media): void
    {
        foreach ($this->collection as $item) {
            if ($item->getTitle() === $media->getTitle()) {
                echo "Media '{$media->getTitle()}' sudah ada di koleksi {$this->name}.\n";
                return;
            }
        }

        $this->collection[] = $media;

        echo "Berhasil menambahkan '{$media->getTitle()}' ke koleksi {$this->name}.\n";
    }

    public function showCollection(): void
    {
        echo "\n=== KOLEKSI MILIK {$this->name} ===\n";

        if (count($this->collection) === 0) {
            echo "Koleksi masih kosong.\n";
            return;
        }

        foreach ($this->collection as $index => $media) {
            echo ($index + 1) . ". " . $media->getDetail() . "\n";
        }
    }
}
