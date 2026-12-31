<?php

namespace FlipPlay\Models;

class Anime extends Media
{
    private int $episodes;
    private string $status;

    public function __construct(
        string $title,
        string $genre,
        int $episodes,
        string $status
    ) {
        parent::__construct($title, $genre);

        $this->episodes = $episodes;
        $this->status = $status;
    }

    public function getDetail(): string
    {
        return "[ANIME] {$this->title} | Genre: {$this->genre} | Episode: {$this->episodes} | Status: {$this->status}";
    }
}
