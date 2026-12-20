<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Category;
use App\Models\GameGuide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CardWebController extends Controller
{
    // 1. HALAMAN DEPAN WEB PRODUK AR (Sinopsis, Game Guide, Katalog Kartu)
    public function landing(Request $request)
    {
        $guides = GameGuide::all()->groupBy('section');
        $categories = Category::all();

        $cardsQuery = Card::with('category');
        if ($request->filled('category')) {
            $cardsQuery->where('category_id', $request->category);
        }
        $cards = $cardsQuery->get();

        return view('voyagers.landing', compact('guides', 'categories', 'cards'));
    }

   // 2. HALAMAN ADMIN: DAFTAR KARTU PER KATEGORI (READ)
    public function index(Request $request)
    {
        $categories = Category::withCount('cards')->get();
        $totalAll = Card::count();

        $cardsQuery = Card::with('category')->orderBy('target_name', 'asc');

        if ($request->filled('category')) {
            $cardsQuery->where('category_id', $request->category);
        }

        $cards = $cardsQuery->get();

        return view('voyagers.admin.index', compact('cards', 'categories', 'totalAll'));
    }

    // 3. HALAMAN ADMIN: FORM TAMBAH KARTU (CREATE)
    public function create()
    {
        $categories = Category::all();
        return view('voyagers.admin.create', compact('categories'));
    }

    // 4. SIMPAN KARTU BARU + VALIDASI (STORE)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'target_name'   => 'required|string|unique:cards,target_name|max:100',
            'name'          => 'required|string|max:255',
            'effect'        => 'required|string',
            'point_or_coin' => 'nullable|integer',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('cards', 'public');
        }

        Card::create($validated);

        return redirect()->route('cards.index')->with('success', 'Kartu baru berhasil ditambahkan!');
    }

    // 5. HALAMAN ADMIN: FORM EDIT KARTU (EDIT)
    public function edit(Card $card)
    {
        $categories = Category::all();
        return view('voyagers.admin.edit', compact('card', 'categories'));
    }

    // 6. UPDATE KARTU + VALIDASI (UPDATE)
    public function update(Request $request, Card $card)
    {
        $validated = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'target_name'   => 'required|string|max:100|unique:cards,target_name,' . $card->id,
            'name'          => 'required|string|max:255',
            'effect'        => 'required|string',
            'point_or_coin' => 'nullable|integer',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($card->image) {
                Storage::disk('public')->delete($card->image);
            }
            $validated['image'] = $request->file('image')->store('cards', 'public');
        }

        $card->update($validated);

        return redirect()->route('cards.index')->with('success', 'Data kartu berhasil diperbarui!');
    }

    // 7. HAPUS KARTU (DELETE)
    public function destroy(Card $card)
    {
        if ($card->image) {
            Storage::disk('public')->delete($card->image);
        }
        $card->delete();

        return redirect()->route('cards.index')->with('success', 'Kartu berhasil dihapus!');
    }

    // HALAMAN WEBAR SCANNER & RIWAYAT KARTU PEMAIN
    public function scanner()
    {
        $cards = Card::with('category')->orderBy('target_name', 'asc')->get();
        return view('voyagers.scanner', compact('cards'));
    }
}

