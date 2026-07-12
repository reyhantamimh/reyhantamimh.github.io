<?php

/**
 * Profile
 * Menyimpan data pengenalan diri pemilik portofolio:
 * nama, peran/profesi, bio, keahlian, dan tautan sosial media.
 */
class Profile
{
    private string $name;
    private string $role;
    private string $tagline;
    private string $bio;
    private array $skills;
    private array $socials; // format: ['label' => 'url']
    private string $photo;

    public function __construct(
        string $name,
        string $role,
        string $tagline,
        string $bio,
        array $skills = [],
        array $socials = [],
        string $photo = ''
    ) {
        $this->name      = $name;
        $this->role      = $role;
        $this->tagline   = $tagline;
        $this->bio       = $bio;
        $this->skills    = $skills;
        $this->socials   = $socials;
        $this->photo     = $photo;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getTagline(): string
    {
        return $this->tagline;
    }

    public function getBio(): string
    {
        return $this->bio;
    }

    public function getSkills(): array
    {
        return $this->skills;
    }

    public function getSocials(): array
    {
        return $this->socials;
    }

    public function getPhoto(): string
    {
        return $this->photo;
    }

    public function hasPhoto(): bool
    {
        return $this->photo !== '';
    }

    /**
     * Mengambil inisial nama untuk ditampilkan jika foto belum diisi.
     * Ditulis tanpa ekstensi mbstring supaya tetap jalan di hosting
     * mana pun tanpa perlu konfigurasi tambahan.
     */
    public function getInitials(): string
    {
        $words = preg_split('/\s+/', trim($this->name));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            if ($word !== '') {
                $initials .= strtoupper(substr($word, 0, 1));
            }
        }
        return $initials !== '' ? $initials : '?';
    }
}
