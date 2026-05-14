<?php
namespace App;

class Book {
    public int    $id;
    public string $title;
    public string $author;
    public int    $year;
    public bool   $available;
    public string $format;

    public function __construct(int $id, string $title, string $author, int $year, bool $available = true, string $format = 'print') {
        $this->id        = $id;
        $this->title     = $title;
        $this->author    = $author;
        $this->year      = $year;
        $this->available = $available;
        $this->format    = $format;
    }

    public function toArray(): array {
        return [
            'id'        => $this->id,
            'title'     => $this->title,
            'author'    => $this->author,
            'year'      => $this->year,
            'available' => $this->available,
            'format'    => $this->format,
        ];
    }

    public function getFormatLabel(): string {
        return $this->format === 'ebook' ? 'Электронная' : 'Бумажная';
    }

    public function isAvailable(): bool {
        return $this->available;
    }
}
