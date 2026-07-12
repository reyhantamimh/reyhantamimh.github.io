<?php

require_once __DIR__ . '/Project.php';

/**
 * Portfolio
 * Kumpulan (collection) objek Project.
 * Menyediakan cara untuk menambah, mengambil, dan memfilter
 * proyek berdasarkan kategori tanpa perlu menyentuh tampilan (index.php).
 */
class Portfolio
{
    /** @var Project[] */
    private array $projects = [];

    public function addProject(Project $project): void
    {
        $this->projects[] = $project;
    }

    /**
     * @return Project[]
     */
    public function getAllProjects(): array
    {
        // Proyek terbaru (tahun terbesar) ditampilkan lebih dulu.
        $projects = $this->projects;
        usort($projects, fn(Project $a, Project $b) => $b->getYear() <=> $a->getYear());
        return $projects;
    }

    /**
     * Mengambil semua kategori unik yang ada, untuk dipakai sebagai filter.
     * @return string[]
     */
    public function getCategories(): array
    {
        $categories = array_map(fn(Project $p) => $p->getCategory(), $this->projects);
        $unique = array_values(array_unique($categories));
        sort($unique);
        array_unshift($unique, 'Semua');
        return $unique;
    }
}
