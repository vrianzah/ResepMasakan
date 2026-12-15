<?php

namespace App\Services;

use App\Models\Recipe;
use RuntimeException;

class RecipeJsonStorage
{
    private string $filePath;

    public function __construct()
    {
        $this->filePath = storage_path('app/data/resep.json');

        $directory = dirname($this->filePath);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        if (!file_exists($this->filePath)) {
            file_put_contents($this->filePath, '[]');
        }
    }

    private function readData(): array
    {
        $content = file_get_contents($this->filePath);
        $data = json_decode($content, true);

        if (!is_array($data)) {
            throw new RuntimeException('Format data JSON tidak valid.');
        }

        return $data;
    }

    private function writeData(array $data): void
    {
        $json = json_encode(
            $data,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );

        if ($json === false ||
            file_put_contents($this->filePath, $json, LOCK_EX) === false) {
            throw new RuntimeException('Gagal menyimpan data resep.');
        }
    }

    public function getAll(): array
    {
        return array_map(
            fn (array $item) => Recipe::fromArray($item),
            $this->readData()
        );
    }

    public function findById(int $id): ?Recipe
    {
        foreach ($this->readData() as $item) {
            if ((int) $item['id'] === $id) {
                return Recipe::fromArray($item);
            }
        }

        return null;
    }

    public function create(array $data): Recipe
    {
        $items = $this->readData();

        $nextId = empty($items)
            ? 1
            : max(array_column($items, 'id')) + 1;

        $data['id'] = $nextId;

        $recipe = Recipe::fromArray($data);
        $items[] = $recipe->toArray();

        $this->writeData($items);

        return $recipe;
    }

    public function update(int $id, array $data): ?Recipe
    {
        $items = $this->readData();

        foreach ($items as $index => $item) {
            if ((int) $item['id'] === $id) {
                $data['id'] = $id;
                $recipe = Recipe::fromArray($data);

                $items[$index] = $recipe->toArray();
                $this->writeData($items);

                return $recipe;
            }
        }

        return null;
    }

    public function delete(int $id): bool
    {
        $items = $this->readData();
        $filtered = array_values(array_filter(
            $items,
            fn (array $item) => (int) $item['id'] !== $id
        ));

        if (count($filtered) === count($items)) {
            return false;
        }

        $this->writeData($filtered);

        return true;
    }

    public function search(string $keyword): array
    {
        $keyword = mb_strtolower($keyword);

        $results = array_filter($this->getAll(), function (Recipe $recipe) use ($keyword) {
            $data = $recipe->toArray();

            return str_contains(mb_strtolower($data['nama']), $keyword)
                || str_contains(mb_strtolower($data['kategori']), $keyword);
        });

        return array_values($results);
    }
}
