<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Card;
use Illuminate\Http\Request;

class CardApiController extends Controller
{
    // GET /api/cards -> Ambil semua kartu beserta kategorinya
    public function index()
    {
        $cards = Card::with('category')->get();

        return response()->json([
            'status' => 'success',
            'total' => $cards->count(),
            'data' => $cards
        ], 200);
    }

    // GET /api/cards/{target_name} -> Khusus Unity AR (contoh: /api/cards/Action1)
    public function show($target_name)
    {
        $card = Card::with('category')
            ->where('target_name', $target_name)
            ->first();

        if (!$card) {
            return response()->json([
                'status' => 'error',
                'message' => "Kartu dengan target_name '$target_name' tidak ditemukan."
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $card
        ], 200);
    }

    // POST /api/cards -> Tambah kartu baru via API + Validasi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'target_name'   => 'required|string|unique:cards,target_name',
            'name'          => 'required|string|max:255',
            'effect'        => 'required|string',
            'point_or_coin' => 'nullable|integer',
        ]);

        $card = Card::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Kartu berhasil ditambahkan.',
            'data' => $card->load('category')
        ], 201);
    }

    // PUT /api/cards/{id} -> Update kartu via API + Validasi
    public function update(Request $request, $id)
    {
        $card = Card::find($id);

        if (!$card) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data kartu tidak ditemukan.'
            ], 404);
        }

        $validated = $request->validate([
            'category_id'   => 'sometimes|required|exists:categories,id',
            'target_name'   => 'sometimes|required|string|unique:cards,target_name,' . $card->id,
            'name'          => 'sometimes|required|string|max:255',
            'effect'        => 'sometimes|required|string',
            'point_or_coin' => 'nullable|integer',
        ]);

        $card->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Kartu berhasil diperbarui.',
            'data' => $card->load('category')
        ], 200);
    }

    // DELETE /api/cards/{id} -> Hapus kartu via API
    public function destroy($id)
    {
        $card = Card::find($id);

        if (!$card) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data kartu tidak ditemukan.'
            ], 404);
        }

        $card->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Kartu berhasil dihapus.'
        ], 200);
    }
}