<?php

namespace FlipPlay\Models;

class Manga extends Media
{
    private int $chapters;
    private string $status;

    public function __construct(
        string $title,
        string $genre,
        int $chapters,
        string $status
    ) {
        parent::__construct($title, $genre);

        $this->chapters = $chapters;
        $this->status = $status;
    }

    public function getDetail(): string
    {
        return "[MANGA] {$this->title} | Genre: {$this->genre} | Chapter: {$this->chapters} | Status: {$this->status}";
    }
}
