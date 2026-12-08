<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // 1. Hiển thị danh sách đơn hàng (Tối ưu nạp kèm quan hệ User)
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // 2. Xem chi tiết 1 đơn hàng
    public function show($id)
    {
        $order = Order::with(['user', 'orderDetails.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    // 3. Cập nhật trạng thái đơn hàng
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái đơn hàng thành công!');
    }
    public function dashboard()
{
    // 4.37. Thống kê tổng doanh thu từ đơn hàng đã giao thành công
    $revenue = Order::where('status', 'Đã giao')->sum('total_amount');

    return view('admin.dashboard', compact('revenue'));
}
}