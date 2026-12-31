<?php

namespace FlipPlay\Models;

abstract class Media
{
    protected string $title;
    protected string $genre;

    public function __construct(string $title, string $genre)
    {
        $this->title = $title;
        $this->genre = $genre;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    // Setiap jenis media wajib memiliki method getDetail().
    abstract public function getDetail(): string;
}
