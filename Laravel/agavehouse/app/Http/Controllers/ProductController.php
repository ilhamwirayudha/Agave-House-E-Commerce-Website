<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    protected $table = 'product';
    protected $primaryKey = 'id_product';

    public function Product()
    {
        $products = Product::all();
        return view('Category.Product.product', compact('products'));
    }

    public function create()
    {
        return view('Category.Product.productCreate');
    }

    private function generateProductId()
    {
        // 1. Ambil produk terakhir berdasarkan id_product secara descending
        $lastProduct = Product::orderBy('id_product', 'desc')->first();

        if ($lastProduct) {
            // 2. Ambil nomor dari ID terakhir (misal: 'PR0015' -> '0015')
            $lastNumber = (int) substr($lastProduct->id_product, 2);

            // 3. Tambah 1 ke nomor tersebut
            $newNumber = $lastNumber + 1;
        } else {
            // Jika tidak ada produk sama sekali, mulai dari 1
            $newNumber = 1;
        }

        // 4. Format nomor baru dengan padding nol di depan (total 4 digit)
        // dan tambahkan prefix 'PR'
        return 'PR' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_product' => 'required|string|max:255',
            'price_product' => 'required|numeric',
            'description_product_cart' => 'nullable|string',
            'description_product_detail' => 'required|string|max:1000',
            'manufacture_date_product' => 'required|date|before_or_equal:today',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');
        $data['id_product'] = $this->generateProductId();

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            // 1. Buat nama file yang unik (misal: timestamp + nama asli)
            $fileName = time() . '-' . $file->getClientOriginalName();

            // 2. Pindahkan file ke folder public/Photos
            $file->move(public_path('Photos'), $fileName);

            // 3. Simpan hanya nama filenya ke database
            $data['image_product'] = $fileName;
        }

        Product::create($data);

        return redirect()->route('products')->with('success', 'Product added successfully.');
    }

    public function edit($id_product)
    {
        $product = Product::findOrFail($id_product);
        return view('Category.Product.productEdit', compact('product'));
    }



    public function update(Request $request, $id_product)
    {
        $request->validate([
            'name_product' => 'required|string|max:255',
            'price_product' => 'required|numeric',
            // Tambahkan validasi lain yang relevan saat update
            'description_product_detail' => 'required|string|max:1000',
            'manufacture_date_product' => 'required|date|before_or_equal:today',
            'image' => 'nullable|image|max:2048',
        ]);

        $product = Product::findOrFail($id_product);
        $data = $request->except('image');

        if ($request->hasFile('image')) {
            // Hapus file lama jika ada
            if ($product->image_product) {
                $oldImagePath = public_path('Photos/' . $product->image_product);
                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }

            // Upload file baru
            $file = $request->file('image');
            $fileName = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('Photos'), $fileName);

            // Simpan nama file baru ke data
            $data['image_product'] = $fileName;
        }

        $product->update($data);
        return redirect()->route('products')->with('success', 'Product updated successfully.');
    }

    public function deleteProduct($id_product)
    {
        $product = Product::findOrFail($id_product);

        // Cek dan hapus file gambar jika ada
        if ($product->image_product) {
            $imagePath = public_path('Photos/' . $product->image_product);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        $product->delete();
        return response()->json(['success' => true]);
    }


    public function ProdukDetail($id_product) // Nama parameter $id mungkin berbeda di kodemu
    {
        // Ambil data produk dari database
        $product = Product::findOrFail($id_product);

        $isWishlisted = false;

        if (Auth::check()) {
            // Cek di tabel 'wishlists' apakah ada record yang cocok
            // dengan user yang login dan produk yang sedang dilihat
            $isWishlisted = Wishlist::where('id_user', Auth::id())
                ->where('id_product', $product->id) // Sesuaikan 'id_product' jika nama kolommu berbeda
                ->exists();
        }
        // --- AKHIR LOGIKA TAMBAHAN ---

        return view('Category.Product.produkDetail', [
            'product' => $product,
            'isWishlisted' => $isWishlisted // <-- KIRIM sVARIABEL INI KE VIEW
        ]);
    }

    public function search(Request $request)
    {
        $keyword = $request->input('search');

        $products = \App\Models\Product::where('name_product', 'like', "%$keyword%")->get();

        return view('Category.searchResult', compact('products', 'keyword'));
    }
}
