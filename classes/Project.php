<?php

/**
 * Project
 * Merepresentasikan satu entri/karya di dalam portofolio.
 * Setiap objek Project bersifat immutable (data-nya tidak berubah
 * setelah dibuat) supaya aman ditampilkan berulang kali.
 */
class Project
{
    private string $title;
    private string $category;
    private string $year;
    private string $description;
    private array $tags;
    private array $images;
    private ?string $link;

    public function __construct(
        string $title,
        string $category,
        string $year,
        string $description,
        array $tags = [],
        array $images = [],
        ?string $link = null
    ) {
        $this->title       = $title;
        $this->category    = $category;
        $this->year        = $year;
        $this->description = $description;
        $this->tags        = $tags;
        $this->images      = array_values(array_filter($images, fn($img) => $img !== '' && $img !== null));
        $this->link        = $link;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getYear(): string
    {
        return $this->year;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    /**
     * @return string[]
     */
    public function getImages(): array
    {
        return $this->images;
    }

    public function hasImage(): bool
    {
        return count($this->images) > 0;
    }

    public function getLink(): ?string
    {
        return $this->link;
    }

    public function hasLink(): bool
    {
        return $this->link !== null && $this->link !== '';
    }
}
