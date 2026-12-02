@extends('layouts.admin') <!-- Hoặc layout admin của bạn -->

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4">Quản Lý Đơn Hàng</h3>

    <!-- @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif -->

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Số điện thoại</th>
                            <th>Tổng tiền</th>
                            <th>Ngày đặt</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>{{ $order->customer_name ?? $order->user_name ?? 'Khách mua hàng' }}</td>
                            <td>{{ $order->phone ?? 'N/A' }}</td>
                            <td class="text-danger fw-bold">{{ number_format($order->total_price ?? $order->total) }} đ</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if(($order->status ?? 'pending') == 'pending')
                                    <span class="badge bg-warning text-dark">Chờ xử lý</span>
                                @elseif($order->status == 'shipping')
                                    <span class="badge bg-info text-dark">Đang giao</span>
                                @elseif($order->status == 'completed')
                                    <span class="badge bg-success">Đã giao</span>
                                @else
                                    <span class="badge bg-danger">Đã hủy</span>
                                @endif
                            </td>
                            <td>
                                <!-- Form đổi trạng thái nhanh -->
                                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="d-inline-flex gap-2">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="pending" {{ ($order->status ?? '') == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                        <option value="shipping" {{ ($order->status ?? '') == 'shipping' ? 'selected' : '' }}>Đang giao</option>
                                        <option value="completed" {{ ($order->status ?? '') == 'completed' ? 'selected' : '' }}>Đã giao</option>
                                        <option value="cancelled" {{ ($order->status ?? '') == 'cancelled' ? 'selected' : '' }}>Hủy đơn</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Chưa có đơn hàng nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($orders->hasPages())
        <div class="card-footer bg-white border-0">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection