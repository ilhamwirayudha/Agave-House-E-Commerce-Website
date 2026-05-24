<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    /**
     * Menampilkan halaman wishlist.
     */
    public function index()
    {
        // Diubah ke 'id_user' sesuai nama kolommu
        $wishlistItems = Wishlist::where('id_user', Auth::id())
            ->with('product')
            ->get();

        return view('Category.wishlist', ['wishlistItems' => $wishlistItems]);
    }

    /**
     * Menambah produk ke wishlist.
     */
    public function store(Request $request)
    {
        // Ubah 'id' menjadi 'id_product' di aturan 'exists'
        $validatedData = $request->validate([
            'id_product' => 'required|exists:product,id_product',
        ]);

        // ... sisa kode kamu sudah benar ...

        $userId = Auth::id();
        $productId = $validatedData['id_product'];

        // Cek duplikat
        $exists = Wishlist::where('id_user', $userId)
            ->where('id_product', $productId)
            ->exists();

        if ($exists) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'info', 'message' => 'Produk ini sudah ada di wishlist Anda.']);
            }
            return back()->with('info', 'Produk ini sudah ada di wishlist Anda.');
        }

        // 1. Buat bagian dasar dari ID ('W' + id_user)
        $baseId = 'W' . $userId; // Contoh: 'WY250607001'

        // 2. Dapatkan nomor urut terakhir untuk user ini
        $latestWishlistItem = Wishlist::where('id_wishlist', 'LIKE', $baseId . '%')
            ->where('id_user', $userId) // Filter tambahan untuk memastikan hanya untuk user ini
            ->orderBy('id_wishlist', 'desc')
            ->first();

        $sequence = 1; // Nomor urut default
        if ($latestWishlistItem) {
            // Ambil 3 digit terakhir dari ID, ubah ke angka, tambah 1
            $lastSequence = (int) substr($latestWishlistItem->id_wishlist, -3);
            $sequence = $lastSequence + 1;
        }

        // 3. Format nomor urut menjadi 3 digit (misal: 1 -> 001)
        $formattedSequence = str_pad($sequence, 3, '0', STR_PAD_LEFT);

        // 4. Gabungkan semua bagian untuk Final ID
        $generatedIdWishlist = $baseId . $formattedSequence; // Contoh: 'WY250607001001'

        // --- AKHIR LOGIKA PEMBUATAN ID WISHLIST KUSTOM ---

        // Simpan ke database dengan ID baru
        Wishlist::create([
            'id_wishlist' => $generatedIdWishlist, // <-- Menggunakan ID yang sudah digenerate
            'id_user' => $userId,
            'id_product' => $productId,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Produk berhasil ditambahkan ke wishlist!']);
        }
        return back()->with('success', 'Produk berhasil ditambahkan ke wishlist!');
    }

    /**
     * Menghapus produk dari wishlist.
     */
    public function destroy($id_wishlist)
    {
        $wishlist = Wishlist::findOrFail($id_wishlist);

        if ($wishlist->id_user !== Auth::id()) {
            abort(403);
        }

        $wishlist->delete();

        return back()->with('success', 'Produk berhasil dihapus dari wishlist.');
    }
}
