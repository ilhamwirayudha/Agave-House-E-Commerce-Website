<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    public function Home()
    {
        $products = DB::table('product')->take(3)->get(); // get 3 featured products
        return view('Category.Home', compact('products'));
    }

    public function Sales()
    {
        return view('Category.Sales');
    }

    public function Cart()
    {
        return view('Category.cart');
    }

    public function PesananSaya()
    {
        $id_user = Auth::id(); // Mendapatkan id_user yang sedang login

        // Ambil data sales yang sesuai dengan id_user yang sedang login
        $sales = Sale::where('id_user', $id_user)
            ->with('pickupOrder', 'Product') // Memuat data pickup_order yang terkait
            ->get();

        return view('Category.pesananSaya', ['sales' => $sales]); // Kirim data ke view
    }

    public function Wishlist()
    {
        return view('Category.wishlist');
    }
}
