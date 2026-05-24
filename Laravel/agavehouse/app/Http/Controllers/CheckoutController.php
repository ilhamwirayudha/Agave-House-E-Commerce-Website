<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Cart;

use Midtrans\Snap;
use Midtrans\Config;

class CheckoutController extends Controller
{
    // Inisialisasi Midtrans
    public function __construct()
    {
        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Memulai proses pembayaran
     */
    public function process(Request $request)
    {
        $request->validate([
            'delivery_date' => 'required|date',
            'delivery_time' => 'required'
        ]);

        $user = Auth::user();
        $cartItems = Cart::where('id_user', $user->id_user)->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $subtotal = $cartItems->sum(fn($item) => $item->total_price_cart);
        $shipping = 10000;
        $tax = $subtotal * 0.10;
        $total = $subtotal + $shipping + $tax;

        $orderId = 'ORDER-' . now()->format('YmdHis');

        // Simpan sementara ke session
        session([
            'delivery_date' => $request->delivery_date,
            'delivery_time' => $request->delivery_time,
            'order_id' => $orderId,
            'grand_total' => $total,
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => $user->username,
                'email' => $user->email,
            ],
        ];

        // Ini akan memberi URL Midtrans untuk redirect
        $snapToken = Snap::getSnapToken($params);

        // Kirim Snap Token ke view midtrans
        return view('Category.midtrans', ['snapToken' => $snapToken]);
    }

    /**
     * Callback setelah pembayaran sukses
     */
    public function storePayment(Request $request)
    {
        $user = Auth::user();
        $cartItems = Cart::where('id_user', $user->id_user)->get();

        if ($cartItems->isEmpty()) {
            return redirect('/')->with('error', 'Tidak ada item dalam keranjang.');
        }

        $pickupId = 'PU' . now()->format('ymdHis') . Str::upper(Str::random(3));

        DB::table('pickup_order')->insert([
            'id_pickup'    => $pickupId,
            'id_user'      => $user->id_user,
            'date_pickup'  => session('delivery_date'),
            'time_pickup'  => session('delivery_time'),
            'status_sales' => 0,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        foreach ($cartItems as $item) {

            $salesId = 'S' . now()->format('ymdHis') . Str::upper(Str::random(3));

            DB::table('sales')->insert([
                'id_sales'       => $salesId,
                'id_user'        => $user->id_user,
                'id_pickup'      => $pickupId,
                'id_cart'        => $item->id_cart,
                'id_product'     => $item->id_product_cart,
                'price_sales'    => session('grand_total'),
                'discount_sales' => 0,
                'id_payment'     => $item->id_payment,
                'date_sales'     => now(),
                'status_sales'   => 0,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        session()->forget(['delivery_date', 'delivery_time', 'order_id', 'grand_total']);

        return redirect()->route('pesananSaya')->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
    }

    public function payExisting($id)
    {
        $user = Auth::user();

        $order = DB::table('sales')->where('id_sales', $id)->where('id_user', $user->id_user)->first();

        if (!$order) {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        }

        // Hitung ulang total, atau bisa ambil dari pickup_order jika ada
        $total = $order->price_sales;

        $params = [
            'transaction_details' => [
                'order_id' => $order->id_sales,
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => $user->username,
                'email' => $user->email,
            ],
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);
        return view('Category.midtrans', compact('snapToken'));
    }
}
