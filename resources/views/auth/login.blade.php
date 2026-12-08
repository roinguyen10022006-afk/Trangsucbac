@extends('layouts.client')

@section('title', 'Đăng Nhập - Silver Luxe')

@section('content')
<div class="container py-5 my-md-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">
            {{-- Card Đăng nhập phong cách Glassmorphism & Minimalist --}}
            <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white position-relative overflow-hidden">
                
                {{-- Biểu tượng & Tiêu đề --}}
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-dark text-white rounded-circle mb-3 shadow-sm" style="width: 64px; height: 64px;">
                        <i class="bi bi-gem fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-dark text-uppercase mb-1" style="font-family: 'Playfair Display', serif; letter-spacing: 2px;">
                        Đăng Nhập
                    </h3>
                    <p class="text-muted fs-7 mb-0">Chào mừng bạn quay trở lại với <strong>Silver Luxe</strong></p>
                </div>

                {{-- Hiển thị thông báo lỗi nếu có --}}
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 fs-7 border-0 shadow-sm mb-4" role="alert">
                        <div class="d-flex align-items-center mb-1 fw-semibold">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i> Đăng nhập không thành công
                        </div>
                        <ul class="mb-0 ps-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Form Đăng nhập --}}
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    
                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label fs-7 fw-semibold text-muted">Địa chỉ Email <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-muted">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" 
                                   class="form-control bg-light border-start-0 rounded-end-pill fs-7 py-2" 
                                   placeholder="name@example.com" required autofocus>
                        </div>
                    </div>

                    {{-- Mật khẩu --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fs-7 fw-semibold text-muted mb-0">Mật khẩu <span class="text-danger">*</span></label>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-muted">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" 
                                   class="form-control bg-light border-start-0 rounded-end-pill fs-7 py-2" 
                                   placeholder="••••••••" required>
                        </div>
                    </div>

                    {{-- Ghi nhớ đăng nhập --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label fs-7 text-muted" for="remember">
                                Ghi nhớ đăng nhập
                            </label>
                        </div>
                    </div>

                    {{-- Nút Đăng nhập --}}
                    <button type="submit" class="btn btn-dark w-100 rounded-pill py-2.5 fw-semibold shadow-sm text-uppercase fs-7" style="letter-spacing: 1px;">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Đăng Nhập
                    </button>
                </form>

                {{-- Chuyển sang Đăng ký --}}
                <div class="text-center mt-4 pt-3 border-top fs-7">
                    <span class="text-muted">Chưa có tài khoản?</span>
                    <a href="{{ route('register') }}" class="text-dark fw-bold text-decoration-none ms-1 link-hover">
                        Đăng ký ngay <i class="bi bi-arrow-right"></i>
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