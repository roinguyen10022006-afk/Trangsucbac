@extends('layouts.client')

@section('title', 'Đăng Ký Tài Khoản - Silver Luxe')

@section('content')
<div class="container py-5 my-md-3">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-7">
            {{-- Card Đăng ký phong cách Luxury Minimalist --}}
            <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white position-relative overflow-hidden">
                
                {{-- Biểu tượng & Tiêu đề --}}
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-dark text-white rounded-circle mb-3 shadow-sm" style="width: 64px; height: 64px;">
                        <i class="bi bi-gem fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-dark text-uppercase mb-1" style="font-family: 'Playfair Display', serif; letter-spacing: 2px;">
                        Đăng Ký Tài Khoản
                    </h3>
                    <p class="text-muted fs-7 mb-0">Tạo tài khoản để trải nghiệm mua sắm trang sức cao cấp tốt nhất</p>
                </div>

                {{-- Hiển thị thông báo lỗi nếu có --}}
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 fs-7 border-0 shadow-sm mb-4" role="alert">
                        <div class="d-flex align-items-center mb-1 fw-semibold">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i> Đăng ký chưa thành công
                        </div>
                        <ul class="mb-0 ps-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Form Đăng ký --}}
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    
                    <div class="row g-3">
                        {{-- Họ và tên --}}
                        <div class="col-12">
                            <label class="form-label fs-7 fw-semibold text-muted">Họ và tên <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-muted">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" name="name" value="{{ old('name') }}" 
                                       class="form-control bg-light border-start-0 rounded-end-pill fs-7 py-2" 
                                       placeholder="Nguyễn Văn A" required autofocus>
                            </div>
                        </div>

                        {{-- Địa chỉ Email --}}
                        <div class="col-12">
                            <label class="form-label fs-7 fw-semibold text-muted">Địa chỉ Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-muted">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}" 
                                       class="form-control bg-light border-start-0 rounded-end-pill fs-7 py-2" 
                                       placeholder="name@example.com" required>
                            </div>
                        </div>

                        {{-- Mật khẩu --}}
                        <div class="col-md-6">
                            <label class="form-label fs-7 fw-semibold text-muted">Mật khẩu <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-muted">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" name="password" 
                                       class="form-control bg-light border-start-0 rounded-end-pill fs-7 py-2" 
                                       placeholder="Ít nhất 6 ký tự" required>
                            </div>
                        </div>

                        {{-- Xác nhận mật khẩu --}}
                        <div class="col-md-6">
                            <label class="form-label fs-7 fw-semibold text-muted">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-muted">
                                    <i class="bi bi-shield-lock"></i>
                                </span>
                                <input type="password" name="password_confirmation" 
                                       class="form-control bg-light border-start-0 rounded-end-pill fs-7 py-2" 
                                       placeholder="Nhập lại mật khẩu" required>
                            </div>
                        </div>

                        {{-- Số điện thoại --}}
                        <div class="col-md-6">
                            <label class="form-label fs-7 fw-semibold text-muted">Số điện thoại</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-muted">
                                    <i class="bi bi-telephone"></i>
                                </span>
                                <input type="text" name="phone" value="{{ old('phone') }}" 
                                       class="form-control bg-light border-start-0 rounded-end-pill fs-7 py-2" 
                                       placeholder="0901234567">
                            </div>
                        </div>

                        {{-- Địa chỉ giao hàng --}}
                        <div class="col-md-6">
                            <label class="form-label fs-7 fw-semibold text-muted">Địa chỉ giao hàng</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-muted">
                                    <i class="bi bi-geo-alt"></i>
                                </span>
                                <input type="text" name="address" value="{{ old('address') }}" 
                                       class="form-control bg-light border-start-0 rounded-end-pill fs-7 py-2" 
                                       placeholder="Số nhà, Tên đường, TP.HCM">
                            </div>
                        </div>
                    </div>

                    {{-- Nút Đăng ký --}}
                    <div class="mt-4 pt-2">
                        <button type="submit" class="btn btn-dark w-100 rounded-pill py-2.5 fw-semibold shadow-sm text-uppercase fs-7" style="letter-spacing: 1px;">
                            <i class="bi bi-person-plus-fill me-1"></i> Đăng Ký Ngay
                        </button>
                    </div>
                </form>

                {{-- Chuyển sang Đăng nhập --}}
                <div class="text-center mt-4 pt-3 border-top fs-7">
                    <span class="text-muted">Đã có tài khoản?</span>
                    <a href="{{ route('login') }}" class="text-dark fw-bold text-decoration-none ms-1 link-hover">
                        Đăng nhập <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .fs-7 { font-size: 0.875rem; }
    .link-hover:hover { text-decoration: underline !important; }
</style>
@endsection