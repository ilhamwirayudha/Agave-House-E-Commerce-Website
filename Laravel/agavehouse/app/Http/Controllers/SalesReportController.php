<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    public function index()
    {
        $orders = DB::table('sales')
            ->leftJoin('users', 'sales.id_user', '=', 'users.id_user')
            ->select(
                'sales.id_sales',
                'sales.price_sales',
                'sales.date_sales',
                'sales.status_sales',
                'users.username as customer_name',
                'users.id_user as customer_id',
                'users.email',
                'users.phone_user as phone'
            )
            ->orderBy('sales.date_sales', 'asc')
            ->get();

        $totalRevenue = $orders->sum('price_sales');
        $totalOrders = $orders->count();
        $customerCount = $orders->unique('customer_id')->count();

        $topProductsData = DB::table('sales')
            ->join('product', 'sales.id_product', '=', 'product.id_product')
            ->select('product.name_product', DB::raw('COUNT(sales.id_product) as total_sold'))
            ->groupBy('product.name_product')
            ->orderBy('total_sold', 'desc')
            ->limit(3)
            ->get();


        $maxSold = $topProductsData->max('total_sold') ?: 1;

        $topProducts = $topProductsData->map(function ($product) use ($maxSold) {
            $product->percentage = ($product->total_sold / $maxSold) * 100;
            return $product;
        });

        return view('Category.Sales', [
            'orders'        => $orders,
            'totalRevenue'  => $totalRevenue,
            'totalOrders'   => $totalOrders,
            'customerCount' => $customerCount,
            'topProducts'   => $topProducts,
        ]);
    }

    public function completeSale($id_sales)
    {
        $sale = DB::table('sales')->where('id_sales', $id_sales);


        if ($sale) {
            $sale->update(['status_sales' => 1]);

            return redirect()->route('sales')->with('success', 'Sale marked as completed!');
        }

        // If the sale wasn't found, redirect back with an error
        return redirect()->route('sales')->with('error', 'Sale not found.');
    }
}
