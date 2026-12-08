@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">
    
    {{-- 1. BANNER CHÀO MỪNG SANG TRỌNG (LUXURY WELCOME BANNER) --}}
    <div class="welcome-card position-relative p-4 p-md-5 mb-4 rounded-4 text-white overflow-hidden shadow-lg" 
         style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);">
        {{-- Họa tiết nền chìm cao cấp --}}
        <div class="position-absolute end-0 top-0 bottom-0 opacity-10 d-none d-lg-block pe-5">
            <i class="bi bi-gem" style="font-size: 15rem; color: #ffffff;"></i>
        </div>
        
        <div class="position-relative z-1 col-lg-8">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 backdrop-blur border border-white border-opacity-20 mb-3 fs-7">
                <span class="pulse-dot"></span>
                <span class="text-uppercase fw-semibold tracking-wide" style="font-size: 0.75rem; letter-spacing: 1.5px;">Silver Luxe Management Console</span>
            </div>
            <h1 class="display-6 fw-bold mb-2" style="font-family: 'Playfair Display', serif;">
                Xin chào, Admin! <span class="wave">👋</span>
            </h1>
            <p class="fs-6 opacity-75 mb-4 font-light">
                Hệ thống sẵn sàng. Dưới đây là tình hình hoạt động của cửa hàng trang sức bạc hôm nay.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.products.index') }}" class="btn btn-silver-light rounded-pill px-4 py-2 fw-semibold fs-7 shadow-sm">
                    <i class="bi bi-plus-circle-fill me-2"></i>Thêm Sản Phẩm Mới
                </a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold fs-7">
                    <i class="bi bi-shop me-2"></i>Xem Website
                </a>
            </div>
        </div>
    </div>

    {{-- 2. THỐNG KÊ CHỈ SỐ THÔNG MINH (4 KPI STAT CARDS WITH PROGRESS & BADGES) --}}
    <div class="row g-3 mb-4">
        <!-- Card 1: Tổng Danh Mục -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card bg-white p-4 rounded-4 shadow-sm border border-light-subtle h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-uppercase text-muted fw-bold fs-8 tracking-wider">Danh Mục Trang Sức</span>
                        <h2 class="fw-bold text-dark mt-1 mb-0">4</h2>
                    </div>
                    <div class="icon-box rounded-4 bg-primary bg-opacity-10 text-primary p-3">
                        <i class="bi bi-grid-fill fs-4"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 fs-7">
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">
                        <i class="bi bi-arrow-up-short"></i> Hoạt động tốt
                    </span>
                    <span class="text-muted">Phân loại chuẩn</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Tổng Sản Phẩm Trong Kho -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card bg-white p-4 rounded-4 shadow-sm border border-light-subtle h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-uppercase text-muted fw-bold fs-8 tracking-wider">Sản Phẩm Trong Kho</span>
                        <h2 class="fw-bold text-dark mt-1 mb-0">Đa dạng</h2>
                    </div>
                    <div class="icon-box rounded-4 bg-success bg-opacity-10 text-success p-3">
                        <i class="bi bi-box-seam-fill fs-4"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 fs-7">
                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2 py-1">
                        S925 Bạc Cao Cấp
                    </span>
                    <span class="text-muted">Đã sẵn sàng</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Quản Lý Đơn Hàng -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card bg-white p-4 rounded-4 shadow-sm border border-light-subtle h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-uppercase text-muted fw-bold fs-8 tracking-wider">Đơn Hàng Mới</span>
                        <h2 class="fw-bold text-dark mt-1 mb-0">Cập nhật 24/7</h2>
                    </div>
                    <div class="icon-box rounded-4 bg-warning bg-opacity-10 text-warning p-3">
                        <i class="bi bi-bag-check-fill fs-4"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 fs-7">
                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2 py-1">
                        <i class="bi bi-clock-history me-1"></i>Thời gian thực
                    </span>
                </div>
            </div>
        </div>

        <!-- Card 4: THỐNG KÊ TỔNG DOANH THU (MỤC 4.37) -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card bg-white p-4 rounded-4 shadow-sm border border-light-subtle h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-uppercase text-muted fw-bold fs-8 tracking-wider">Tổng Doanh Thu</span>
                        <h2 class="fw-bold text-success mt-1 mb-0 fs-4">{{ number_format($revenue ?? 0) }} đ</h2>
                    </div>
                    <div class="icon-box rounded-4 bg-success bg-opacity-10 text-success p-3">
                        <i class="bi bi-cash-stack fs-4"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 fs-7">
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">
                        <i class="bi bi-check2-circle me-1"></i>Đã giao
                    </span>
                    <span class="text-muted">Đơn hàng hoàn tất</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. KHU VỰC CHÍNH (SPLIT CONTENT: 8 COLS CHỨC NĂNG & 4 COLS TÁC VỤ) --}}
    <div class="row g-4">
        <!-- Cột trái (8 Cols): Danh mục chức năng quản lý chính -->
        <div class="col-lg-8">
            <div class="bg-white p-4 rounded-4 shadow-sm border border-light-subtle h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold text-dark mb-1" style="font-family: 'Playfair Display', serif;">Chức Năng Quản Lý Chính</h4>
                        <p class="text-muted fs-7 mb-0">Lựa chọn phân vùng bạn muốn làm việc</p>
                    </div>
                </div>

                <div class="row g-3">
                    <!-- Module 1: Quản lý Danh mục -->
                    <div class="col-md-6">
                        <div class="module-card p-4 rounded-4 border border-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="icon-square bg-primary text-white rounded-3 p-3">
                                        <i class="bi bi-tags fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-0">Quản Lý Danh Mục</h5>
                                        <span class="fs-8 text-muted">Categories Management</span>
                                    </div>
                                </div>
                                <p class="text-muted fs-7 mb-4">
                                    Thêm, sửa, xóa các nhóm sản phẩm (Nhẫn S925, Dây chuyền, Bông tai, Vòng & Lắc tay).
                                </p>
                            </div>
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark rounded-pill w-100 fw-semibold fs-7 py-2">
                                Đi tới Quản lý Danh mục <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Module 2: Quản lý Sản phẩm -->
                    <div class="col-md-6">
                        <div class="module-card p-4 rounded-4 border border-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="icon-square bg-success text-white rounded-3 p-3">
                                        <i class="bi bi-gem fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-0">Quản Lý Sản Phẩm</h5>
                                        <span class="fs-8 text-muted">Products Management</span>
                                    </div>
                                </div>
                                <p class="text-muted fs-7 mb-4">
                                    Cập nhật danh sách trang sức, giá bán, độ tinh khiết bạc và tải ảnh sản phẩm lên hệ thống.
                                </p>
                            </div>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark rounded-pill w-100 fw-semibold fs-7 py-2">
                                Đi tới Quản lý Sản phẩm <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                   <!-- Module 3: Quản lý Đơn hàng -->
<div class="col-md-6 mt-3">
    <div class="module-card p-4 rounded-4 border border-light h-100 d-flex flex-column justify-content-between">
        <div>
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="icon-square bg-warning text-dark rounded-3 p-3">
                    <i class="bi bi-receipt fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-0">Quản Lý Đơn Hàng</h5>
                    <span class="fs-8 text-muted">Orders & Delivery</span>
                </div>
            </div>
            <p class="text-muted fs-7 mb-4">
                Theo dõi khách hàng đặt đơn, duyệt trạng thái giao hàng và xem thông tin chi tiết.
            </p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-dark rounded-pill w-100 fw-semibold fs-7 py-2">
            Đi tới Quản lý Đơn hàng <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>

<!-- Module 4: Quản lý Người dùng -->
<div class="col-md-6 mt-3">
    <div class="module-card p-4 rounded-4 border border-light h-100 d-flex flex-column justify-content-between">
        <div>
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="icon-square bg-info text-white rounded-3 p-3">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-0">Quản Lý Người Dùng</h5>
                    <span class="fs-8 text-muted">Users & Roles</span>
                </div>
            </div>
            <p class="text-muted fs-7 mb-4">
                Xem danh sách tài khoản khách hàng, phân quyền Admin và quản lý thông tin tài khoản.
            </p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark rounded-pill w-100 fw-semibold fs-7 py-2">
            Đi tới Quản lý Người dùng <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>


                </div>
            </div>
        </div>

 

        <!-- Cột phải (4 Cols): Mẹo & Thông tin nhanh hệ thống -->
        <div class="col-lg-4">
            <div class="bg-white p-4 rounded-4 shadow-sm border border-light-subtle h-100 d-flex flex-column justify-content-between">
                <div>
                    <h5 class="fw-bold text-dark mb-3" style="font-family: 'Playfair Display', serif;">
                        <i class="bi bi-lightning-charge-fill text-warning me-2"></i>Hướng Dẫn Nhanh
                    </h5>
                    
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-4 fs-7">
                        <li class="d-flex gap-3 align-items-start p-3 bg-light rounded-3">
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            <div>
                                <strong class="d-block text-dark">Tải ảnh sản phẩm</strong>
                                <span class="text-muted">Nên dùng ảnh sản phẩm tỉ lệ 1:1 (ảnh vuông) để hiển thị đẹp nhất.</span>
                            </div>
                        </li>
                        <li class="d-flex gap-3 align-items-start p-3 bg-light rounded-3">
                            <i class="bi bi-shield-check text-dark fs-5"></i>
                            <div>
                                <strong class="d-block text-dark">Phân quyền Admin</strong>
                                <span class="text-muted">Hệ thống được bảo vệ an toàn qua Middleware CheckAdmin.</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="p-3 rounded-4 text-center border border-dashed text-muted fs-8">
                    <i class="bi bi-code-slash me-1"></i> Silver Luxe Version 2.0 (Laravel Framework)
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 4. BỘ CSS TÙY CHỈNH HIỆU ỨNG CAO CẤP --}}
<style>
    /* Font chữ & khoảng cách nhỏ */
    .fs-7 { font-size: 0.875rem; }
    .fs-8 { font-size: 0.75rem; }
    .tracking-wide { letter-spacing: 1px; }
    .tracking-wider { letter-spacing: 1.5px; }

    /* Nút Silver Luxe sang trọng */
    .btn-silver-light {
        background-color: #ffffff;
        color: #0f172a;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-silver-light:hover {
        background-color: #f1f5f9;
        transform: translateY(-2px);
    }

    /* Hiệu ứng Pulse Dot màu xanh lá báo Online */
    .pulse-dot {
        width: 8px;
        height: 8px;
        background-color: #10b981;
        border-radius: 50%;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: pulse 1.8s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    }

    /* Wave vẫy tay animation */
    .wave {
        display: inline-block;
        animation: wave-anim 2.5s infinite;
        transform-origin: 70% 70%;
    }
    @keyframes wave-anim {
        0% { transform: rotate(0deg); }
        10% { transform: rotate(14deg); }
        20% { transform: rotate(-8deg); }
        30% { transform: rotate(14deg); }
        40% { transform: rotate(-4deg); }
        50% { transform: rotate(10deg); }
        60% { transform: rotate(0deg); }
        100% { transform: rotate(0deg); }
    }

    /* Hiệu ứng Hover nổi cho các thẻ KPI & Module */
    .kpi-card, .module-card {
        transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .kpi-card:hover, .module-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 30px rgba(15, 23, 42, 0.08) !important;
        border-color: rgba(15, 23, 42, 0.2) !important;
    }
</style>
@endsection