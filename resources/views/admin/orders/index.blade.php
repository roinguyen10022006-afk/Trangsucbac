@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold text-dark mb-1" style="font-family: 'Playfair Display', serif;">Quản Lý Đơn Hàng & Giao Hàng</h3>
            <p class="text-muted fs-7 mb-0">Theo dõi khách hàng đặt đơn và cập nhật trạng thái đơn hàng trực tiếp</p>
        </div>
    </div>

    <!-- Card Bảng Danh Sách -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-uppercase fs-8 text-muted fw-bold">
                        <tr>
                            <th class="ps-4 py-3">Mã Đơn</th>
                            <th class="py-3">Khách Hàng</th>
                            <th class="py-3">Tổng Tiền</th>
                            <th class="py-3">Thanh Toán</th>
                            <th class="py-3">Trạng Thái Giao Hàng</th>
                            <th class="py-3">Ngày Đặt</th>
                            <th class="pe-4 py-3 text-end" style="width: 140px;">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark font-monospace">#DH-{{ $order->id }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6">{{ $order->receiver_name ?? $order->user_name ?? $order->user?->name ?? 'Khách vãng lai' }}</div>
                                <div class="text-muted fs-8"><i class="bi bi-telephone me-1"></i>{{ $order->receiver_phone ?? 'Chưa có SĐT' }}</div>
                            </td>
                            <td>
                                <span class="fw-bold text-dark fs-6">{{ number_format($order->total_amount, 0, ',', '.') }} đ</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fs-8">
                                    {{ $order->payment_method ?? 'COD' }}
                                </span>
                            </td>
                            <td>
                                <!-- Form đổi trạng thái nhanh trực tiếp -->
                                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()" class="form-select form-select-sm rounded-pill fw-semibold border-0 shadow-sm px-3 py-1 text-center" 
                                            style="width: 140px; cursor: pointer;
                                            @if($order->status == 'Chờ duyệt') background-color: #fff3cd; color: #664d03;
                                            @elseif($order->status == 'Đang giao') background-color: #cff4fc; color: #055160;
                                            @elseif($order->status == 'Đã giao') background-color: #d1e7dd; color: #0f5132;
                                            @else background-color: #f8d7da; color: #842029; @endif">
                                        <option value="Chờ duyệt" {{ $order->status == 'Chờ duyệt' ? 'selected' : '' }}>⏳ Chờ duyệt</option>
                                        <option value="Đang giao" {{ $order->status == 'Đang giao' ? 'selected' : '' }}>🚚 Đang giao</option>
                                        <option value="Đã giao" {{ $order->status == 'Đã giao' ? 'selected' : '' }}>✅ Đã giao</option>
                                        <option value="Đã hủy" {{ $order->status == 'Đã hủy' ? 'selected' : '' }}>❌ Đã hủy</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-muted fs-7">
                                {{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : 'Mới đặt' }}
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-dark rounded-pill px-3 py-1 fs-8 fw-semibold" title="Xem chi tiết">
                                    <i class="bi bi-eye-fill me-1"></i> Chi tiết
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-receipt-cutoff fs-1 d-block mb-2"></i>
                                Chưa có đơn hàng nào trong hệ thống.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(method_exists($orders, 'links'))
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection