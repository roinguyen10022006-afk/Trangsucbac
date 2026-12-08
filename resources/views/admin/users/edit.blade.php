@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="bg-white p-4 rounded-4 shadow-sm border border-light-subtle">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-dark mb-0" style="font-family: 'Playfair Display', serif;">Chỉnh Sửa Tài Khoản #{{ $user->id }}</h4>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-pill fs-7">
                        <i class="bi bi-arrow-left me-1"></i> Quay lại
                    </a>
                </div>

                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">Họ và tên</label>
                        <input type="text" name="name" class="form-control fs-7 rounded-3" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">Email (Không thể thay đổi)</label>
                        <input type="email" class="form-control fs-7 rounded-3 bg-light" value="{{ $user->email }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">Phân quyền Vai trò (Role)</label>
                        <select name="role_id" class="form-select fs-7 rounded-3" required>
                            <option value="2" {{ $user->role_id == 2 ? 'selected' : '' }}>Khách hàng (Customer)</option>
                            <option value="1" {{ $user->role_id == 1 ? 'selected' : '' }}>Quản trị viên (Admin)</option>
                        </select>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control fs-7 rounded-3" value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7">Địa chỉ</label>
                            <input type="text" name="address" class="form-control fs-7 rounded-3" value="{{ old('address', $user->address) }}">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-semibold fs-7">
                        <i class="bi bi-check-circle me-1"></i> Lưu Thay Đổi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection