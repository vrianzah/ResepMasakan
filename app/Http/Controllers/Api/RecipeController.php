<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RecipeJsonStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function __construct(
        private RecipeJsonStorage $storage
    ) {}

    // Menampilkan semua resep
    public function index(): JsonResponse
    {
        $recipes = array_map(
            fn ($recipe) => $recipe->toArray(),
            $this->storage->getAll()
        );

        return response()->json([
            'success' => true,
            'message' => 'Daftar resep berhasil ditampilkan.',
            'data' => $recipes,
        ]);
    }

    // Menampilkan satu resep berdasarkan ID
    public function show(int $id): JsonResponse
    {
        $recipe = $this->storage->findById($id);

        if (!$recipe) {
            return response()->json([
                'success' => false,
                'message' => 'Resep tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail resep berhasil ditampilkan.',
            'data' => $recipe->toArray(),
        ]);
    }

    // Menambahkan resep baru
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'bahan' => 'required|array|min:1',
            'bahan.*' => 'required|string',
            'langkah' => 'required|array|min:1',
            'langkah.*' => 'required|string',
            'waktu_menit' => 'required|integer|min:1',
            'porsi' => 'required|integer|min:1',
        ]);

        $recipe = $this->storage->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Resep berhasil ditambahkan.',
            'data' => $recipe->toArray(),
        ], 201);
    }

    // Mengubah resep berdasarkan ID
    public function update(Request $request, int $id): JsonResponse
    {
        $existing = $this->storage->findById($id);

        if (!$existing) {
            return response()->json([
                'success' => false,
                'message' => 'Resep tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'kategori' => 'sometimes|required|string|max:100',
            'deskripsi' => 'sometimes|required|string',
            'bahan' => 'sometimes|required|array|min:1',
            'bahan.*' => 'required|string',
            'langkah' => 'sometimes|required|array|min:1',
            'langkah.*' => 'required|string',
            'waktu_menit' => 'sometimes|required|integer|min:1',
            'porsi' => 'sometimes|required|integer|min:1',
        ]);

        $data = array_merge($existing->toArray(), $validated);
        $recipe = $this->storage->update($id, $data);

        return response()->json([
            'success' => true,
            'message' => 'Resep berhasil diperbarui.',
            'data' => $recipe->toArray(),
        ]);
    }

    // Menghapus resep berdasarkan ID
    public function destroy(int $id): JsonResponse
    {
        if (!$this->storage->delete($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Resep tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Resep berhasil dihapus.',
        ]);
    }

    // Mencari resep berdasarkan nama atau kategori
    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'keyword' => 'required|string|min:1',
        ]);

        $recipes = array_map(
            fn ($recipe) => $recipe->toArray(),
            $this->storage->search($validated['keyword'])
        );

        return response()->json([
            'success' => true,
            'message' => 'Pencarian resep berhasil.',
            'data' => $recipes,
        ]);
    }
}
