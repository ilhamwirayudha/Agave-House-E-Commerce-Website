<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{

    public function cart()
    {
        $userId = Auth::id(); // ambil ID user yang login

        $cartItems = DB::table('cart')
            ->join('product', 'cart.id_product_cart', '=', 'product.id_product')
            ->where('cart.id_user', $userId) // filter hanya cart user saat ini
            ->select(
                'cart.id_cart as id',
                'cart.id_user',
                'product.name_product as name',
                'cart.description_product_cart as description',
                'cart.price_cart as price',
                'cart.quantity_cart as quantity',
                'cart.total_price_cart as total'
            )
            ->get();

        $subtotal = $cartItems->sum('total');
        $shipping = 10000;
        $tax = $subtotal * 0.10;
        $total = $subtotal + $shipping + $tax;

        return view('Category.cart', compact('cartItems', 'subtotal', 'shipping', 'tax', 'total'));
    }


    public function index()
    {
        $cartItems = DB::table('cart')
            ->join('product', 'cart.id_product_cart', '=', 'product.id_product')
            ->select(
                'cart.id_cart as id',
                'cart.id_user',
                'product.name_product as name',
                'cart.description_product_cart as description',
                'cart.price_cart as price',
                'cart.quantity_cart as quantity',
                'cart.total_price_cart as total',
                'cart.created_at'
            )
            ->get();

        // Tambahan perhitungan
        $subtotal = $cartItems->sum('total');
        $shipping = 10000; // misalnya tetap
        $tax = $subtotal * 0.10;
        $total = $subtotal + $shipping + $tax;

        return view('Category.cart', compact('cartItems', 'subtotal', 'shipping', 'tax', 'total'));
    }


    public function delete($id)
    {
        Cart::where('id_cart', $id)->delete();
        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang');
    }


    public function store(Request $request)
    {
        $userId = Auth::id();
        $productId = $request->input('id_product');
        $quantity = $request->input('quantity');
        $price = $request->input('price_product');
        $description = $request->input('description');

        // 1. Cek apakah produk ini sudah ada di cart user
        $existingCartItem = Cart::where('id_user', $userId)
            ->where('id_product_cart', $productId)
            ->first();

        if ($existingCartItem) {
            // 2. Jika sudah ada, tambahkan quantity dan total
            $existingCartItem->quantity_cart += $quantity;
            $existingCartItem->total_price_cart = $existingCartItem->quantity_cart * $price;
            $existingCartItem->save();
        } else {
            // 3. Jika belum ada, tambahkan produk baru
            $newId = 'C' . $userId . str_pad(Cart::where('id_user', $userId)->count() + 1, 2, '0', STR_PAD_LEFT);

            Cart::create([
                'id_cart' => $newId,
                'id_user' => $userId,
                'id_payment' => 'CSH',
                'id_product_cart' => $productId,
                'description_product_cart' => $description,
                'price_cart' => $price,
                'quantity_cart' => $quantity,
                'total_price_cart' => $price * $quantity,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang.'
        ]);
    }
}
