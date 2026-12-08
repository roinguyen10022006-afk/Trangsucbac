<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Lấy 8 sản phẩm mới nhất hiển thị ra Trang chủ
        $products = Product::latest()->take(8)->get(); 

        // 2. Lấy Top 4 sản phẩm bán chạy nhất (Mục 4.38)
        $bestSellingProducts = OrderDetail::select(
                'product_id',
                DB::raw('SUM(quantity) as total_sold')
            )
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit(4)
            ->with('product')
            ->get();

        // 🟢 Trả về giao diện Trang chủ client.home với cả 2 biến
        return view('client.home', compact('products', 'bestSellingProducts'));
    }
}