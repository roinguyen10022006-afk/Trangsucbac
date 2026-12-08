@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">
    <!-- 1. HEADER NÚT QUAY LẠI VÀ TIÊU ĐỀ -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-decoration-none text-muted fs-7 mb-2 d-inline-block">
                <i class="bi bi-arrow-left me-1"></i> Quay lại Danh sách Đơn hàng
            </a>
            <h3 class="fw-bold text-dark mb-1" style="font-family: 'Playfair Display', serif;">
                Chi Tiết Đơn Hàng #DH-{{ $order->id }}
            </h3>
            <span class="text-muted fs-7">Ngày đặt: {{ $order->created_at ? $order->created_at->format('d/m/Y - H:i:s') : 'Mới đặt' }}</span>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold fs-7">
                <i class="bi bi-printer me-1"></i> In Đơn Hàng
            </button>
        </div>
    </div>

    <!-- 2. THÔNG BÁO FLASH MESSAGE -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- CỘT TRÁI (8 COLS): DANH SÁCH SẢN PHẨM TRONG ĐƠN -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom-0">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-bag-check-fill text-primary me-2"></i>Danh Sách Trang Sức Đã Đặt</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-uppercase fs-8 text-muted fw-bold">
                                <tr>
                                    <th class="ps-4 py-3">Sản Phẩm</th>
                                    <th class="py-3 text-center">Đơn Giá</th>
                                    <th class="py-3 text-center">Số Lượng</th>
                                    <th class="pe-4 py-3 text-end">Thành Tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->orderDetails as $detail)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-3 overflow-hidden border shadow-sm" style="width: 56px; height: 56px; background: #f8f9fa;">
                                                <img src="{{ asset('storage/' . ($detail->product->image ?? '')) }}" 
                                                     alt="{{ $detail->product->name ?? 'Sản phẩm' }}" 
                                                     class="w-100 h-100 object-fit-cover"
                                                     onerror="this.src='[suspicious link removed]'">
                                            </div>
                                            <div>
                                                <h6 class="fw-bold text-dark mb-1 fs-6">{{ $detail->product->name ?? 'Sản phẩm trang sức' }}</h6>
                                                <span class="badge bg-light text-secondary border rounded-pill fs-8">Bạc S925</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center fw-semibold text-dark fs-7">
                                        {{ number_format($detail->price ?? $detail->product->price ?? 0, 0, ',', '.') }} đ
                                    </td>
                                    <td class="text-center fw-bold text-dark">
                                        x{{ $detail->quantity }}
                                    </td>
                                    <td class="pe-4 text-end fw-bold text-dark fs-6">
                                        {{ number_format(($detail->price ?? $detail->product->price ?? 0) * $detail->quantity, 0, ',', '.') }} đ
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted fs-7">Không tìm thấy chi tiết sản phẩm trong đơn này.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- TỔNG TIỀN -->
                <div class="card-footer bg-light p-4 border-top-0">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted fs-7">Tạm tính sản phẩm:</span>
                        <span class="fw-semibold text-dark fs-6">{{ number_format($order->total_amount, 0, ',', '.') }} đ</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted fs-7">Phí vận chuyển:</span>
                        <span class="text-success fw-semibold fs-7">Miễn phí (Freeship)</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark fs-6">Tổng thanh toán:</span>
                        <h4 class="fw-bold text-danger mb-0">{{ number_format($order->total_amount, 0, ',', '.') }} đ</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- CỘT PHẢI (4 COLS): THÔNG TIN KHÁCH HÀNG & CẬP NHẬT TRẠNG THÁI -->
        <div class="col-lg-4">
            <!-- CARD TRẠNG THÁI ĐƠN HÀNG -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history me-2 text-warning"></i>Cập Nhật Trạng Thái Đơn</h6>
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label text-muted fs-7 font-monospace text-uppercase">Trạng thái hiện tại</label>
                            <select name="status" class="form-select rounded-pill fw-semibold border-0 shadow-sm px-3 py-2 text-center fs-6" 
                                    style="@if($order->status == 'Chờ duyệt') background-color: #fff3cd; color: #664d03;
                                    @elseif($order->status == 'Đang giao') background-color: #cff4fc; color: #055160;
                                    @elseif($order->status == 'Đã giao') background-color: #d1e7dd; color: #0f5132;
                                    @else background-color: #f8d7da; color: #842029; @endif">
                                <option value="Chờ duyệt" {{ $order->status == 'Chờ duyệt' ? 'selected' : '' }}>⏳ Chờ duyệt</option>
                                <option value="Đang giao" {{ $order->status == 'Đang giao' ? 'selected' : '' }}>🚚 Đang giao</option>
                                <option value="Đã giao" {{ $order->status == 'Đã giao' ? 'selected' : '' }}>✅ Đã giao</option>
                                <option value="Đã hủy" {{ $order->status == 'Đã hủy' ? 'selected' : '' }}>❌ Đã hủy</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-semibold fs-7">
                            <i class="bi bi-check-lg me-1"></i> Lưu Trạng Thái
                        </button>
                    </form>
                </div>
            </div>

            <!-- CARD THÔNG TIN GIAO HÀNG -->
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-person-lines-fill text-primary me-2"></i>Thông Tin Giao Hàng</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0 fs-7">
                        <li class="d-flex align-items-center gap-3">
                            <div class="icon-square bg-light rounded-circle p-2 text-muted">
                                <i class="bi bi-person fs-5"></i>
                            </div>
                            <div>
                                <span class="text-muted d-block fs-8">Người nhận:</span>
                                <strong class="text-dark fs-6">{{ $order->receiver_name ?? $order->user_name ?? $order->user?->name ?? 'Khách vãng lai' }}</strong>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <div class="icon-square bg-light rounded-circle p-2 text-muted">
                                <i class="bi bi-telephone fs-5"></i>
                            </div>
                            <div>
                                <span class="text-muted d-block fs-8">Số điện thoại:</span>
                                <strong class="text-dark fs-6">{{ $order->receiver_phone ?? 'Chưa cập nhật' }}</strong>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <div class="icon-square bg-light rounded-circle p-2 text-muted mt-1">
                                <i class="bi bi-geo-alt fs-5"></i>
                            </div>
                            <div>
                                <span class="text-muted d-block fs-8">Địa chỉ nhận hàng:</span>
                                <strong class="text-dark fs-7">{{ $order->shipping_address ?? 'Nhận tại cửa hàng' }}</strong>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <div class="icon-square bg-light rounded-circle p-2 text-muted">
                                <i class="bi bi-credit-card fs-5"></i>
                            </div>
                            <div>
                                <span class="text-muted d-block fs-8">Hình thức thanh toán:</span>
                                <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fs-8">
                                    {{ $order->payment_method ?? 'Thanh toán khi nhận hàng (COD)' }}
                                </span>
                            </div>
                        </li>
                        @if(!empty($order->note))
                        <li class="d-flex align-items-start gap-3">
                            <div class="icon-square bg-light rounded-circle p-2 text-muted mt-1">
                                <i class="bi bi-chat-left-text fs-5"></i>
                            </div>
                            <div>
                                <span class="text-muted d-block fs-8">Ghi chú của khách:</span>
                                <span class="fst-italic text-dark fs-7">"{{ $order->note }}"</span>
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection