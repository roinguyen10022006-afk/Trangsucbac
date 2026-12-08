@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1" style="font-family: 'Playfair Display', serif;">Quản Lý Người Dùng</h3>
            <p class="text-muted fs-7 mb-0">Danh sách tài khoản khách hàng và quản trị viên hệ thống</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 fs-7" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 fs-7" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Bộ lọc & Tìm kiếm -->
    <div class="bg-white p-3 rounded-4 shadow-sm border border-light-subtle mb-4">
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="keyword" class="form-control fs-7 rounded-pill" 
                       placeholder="Tìm kiếm tên, email, sđt..." value="{{ request('keyword') }}">
            </div>
            <div class="col-md-4">
                <select name="role_id" class="form-select fs-7 rounded-pill">
                    <option value="">-- Tất cả vai trò --</option>
                    <option value="1" {{ request('role_id') == '1' ? 'selected' : '' }}>Quản trị viên (Admin)</option>
                    <option value="2" {{ request('role_id') == '2' ? 'selected' : '' }}>Khách hàng (Customer)</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100 rounded-pill fs-7">
                    <i class="bi bi-search me-1"></i> Lọc
                </button>
            </div>
        </form>
    </div>

    <!-- Bảng danh sách người dùng -->
    <div class="bg-white rounded-4 shadow-sm border border-light-subtle overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="text-uppercase fs-8 text-muted">
                        <th class="ps-3">ID</th>
                        <th>HỌ VÀ TÊN</th>
                        <th>EMAIL / SĐT</th>
                        <th>VAI TRÒ</th>
                        <th>NGÀY TẠO</th>
                        <th class="text-end pe-3">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="ps-3 fw-bold fs-7">#{{ $user->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-dark text-white rounded-circle me-2 d-flex align-items-center justify-content-center fw-bold" style="width: 35px; height: 35px; font-size: 0.8rem;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold text-dark fs-7">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="fs-7">
                                <div><i class="bi bi-envelope me-1 text-muted"></i>{{ $user->email }}</div>
                                <div class="text-muted fs-8"><i class="bi bi-telephone me-1"></i>{{ $user->phone ?? 'Chưa cập nhật' }}</div>
                            </td>
                            <td>
                                @if($user->role_id == 1)
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-3 py-1 fs-8">
                                        <i class="bi bi-shield-lock-fill me-1"></i>Admin
                                    </span>
                                @else
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-3 py-1 fs-8">
                                        <i class="bi bi-person-fill me-1"></i>Khách hàng
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted fs-8">{{ $user->created_at ? $user->created_at->format('d/m/Y') : '---' }}</td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-dark rounded-circle me-1" title="Sửa">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Xóa">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted fs-7">Không tìm thấy người dùng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection