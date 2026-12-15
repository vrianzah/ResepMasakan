<?php

namespace App\Models;

class Recipe
{
    public function __construct(
        private int $id,
        private string $nama,
        private string $kategori,
        private string $deskripsi,
        private array $bahan,
        private array $langkah,
        private int $waktu_menit,
        private int $porsi
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            (int) $data['id'],
            (string) $data['nama'],
            (string) $data['kategori'],
            (string) $data['deskripsi'],
            $data['bahan'],
            $data['langkah'],
            (int) $data['waktu_menit'],
            (int) $data['porsi']
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'kategori' => $this->kategori,
            'deskripsi' => $this->deskripsi,
            'bahan' => $this->bahan,
            'langkah' => $this->langkah,
            'waktu_menit' => $this->waktu_menit,
            'porsi' => $this->porsi,
        ];
    }
}
