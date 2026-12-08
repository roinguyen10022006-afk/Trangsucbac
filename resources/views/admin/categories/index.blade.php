@extends('layouts.admin') {{-- Hoặc layouts.app tùy cấu hình dự án của bạn --}}

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">
    <!-- 1. HEADER TIÊU ĐỀ -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold text-dark mb-1" style="font-family: 'Playfair Display', serif;">Quản Lý Danh Mục Trang Sức</h3>
            <p class="text-muted fs-7 mb-0">Quản lý và thêm mới phân loại trang sức bạc (Nhẫn, Dây chuyền, Bông tai, Lắc tay...)</p>
        </div>
    </div>

    <!-- 2. THÔNG BÁO FLASH MESSAGE -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 3. FORM THÊM NHANH DANH MỤC -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white p-2">
        <div class="card-body p-3">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Thêm Danh Mục Mới</h6>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="input-group">
                    <input type="text" name="name" class="form-control rounded-start-pill border-end-0 px-4 py-2" placeholder="Tên danh mục (VD: Lắc Chân Bạc S925)" required>
                    <button type="submit" class="btn btn-dark rounded-end-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i> Thêm Danh Mục
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 4. BẢNG DANH SÁCH DANH MỤC -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-uppercase fs-8 text-muted fw-bold">
                        <tr>
                            <th class="ps-4 py-3" style="width: 80px;">ID</th>
                            <th class="py-3">Tên Danh Mục</th>
                            <th class="py-3">Slug (Đường dẫn)</th>
                            <th class="py-3 text-center">Số Sản Phẩm</th>
                            <th class="pe-4 py-3 text-end" style="width: 120px;">Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                        <tr>
                            <td class="ps-4 fw-bold text-muted">#{{ $cat->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fs-5"></span>
                                    <span class="fw-bold text-dark fs-6">{{ $cat->name }}</span>
                                </div>
                            </td>
                            <td>
                                <code class="bg-light text-dark px-2 py-1 rounded fs-8">{{ $cat->slug ?? Str::slug($cat->name) }}</code>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-3 py-1 fs-7 border">
                                    {{ $cat->products_count ?? $cat->products->count() ?? 0 }} sản phẩm
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-2" title="Xóa danh mục">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                                Chưa có danh mục nào được tạo.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 5. PHÂN TRANG -->
        @if(method_exists($categories, 'links'))
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $categories->links() }}
        </div>
        @endif
    </div>
</div>
@endsection