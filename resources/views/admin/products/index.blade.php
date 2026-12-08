@extends('layouts.app') {{-- Hoặc layouts.app tùy tên layout admin của bạn --}}

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">
    <!-- 1. HEADER TIÊU ĐỀ -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold text-dark mb-1" style="font-family: 'Playfair Display', serif;">Quản Lý Sản Phẩm Trang Sức</h3>
            <p class="text-muted fs-7 mb-0">Quản lý kho hàng, tìm kiếm, giá bán và cập nhật thông tin trang sức bạc S925</p>
        </div>
    </div>

    <!-- 2. THÔNG BÁO FLASH MESSAGE -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 3. Ô TÌM KIẾM SẢN PHẨM -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3">
            <form action="{{ route('admin.products.index') }}" method="GET">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control bg-light border-start-0 border-end-0 fs-7" 
                           placeholder="Tìm tên trang sức..." value="{{ request('search') }}">
                    <button class="btn btn-dark rounded-end-pill px-4 fw-semibold fs-7" type="submit">
                        Tìm kiếm
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill ms-2 px-3 fs-7" title="Xóa tìm kiếm">
                            <i class="bi bi-arrow-counterclockwise"></i> tất cả
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- 4. FORM THÊM TRANG SỨC MỚI (CÓ UPLOAD ẢNH) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-header bg-white py-3 px-4 border-bottom-0">
            <h6 class="fw-bold text-dark mb-0">
                <i class="bi bi-plus-circle-fill text-primary me-2"></i>Thêm Trang Sức Mới
            </h6>
        </div>
        <div class="card-body p-4 pt-0">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <!-- Tên sản phẩm -->
                    <div class="col-md-6">
                        <label class="form-label text-muted fs-7 fw-semibold">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-pill px-3 fs-7" placeholder="VD: Nhẫn Bạc S925 Đính Đá Luxe" required>
                    </div>

                    <!-- Danh mục -->
                    <div class="col-md-6">
                        <label class="form-label text-muted fs-7 fw-semibold">Danh mục <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select rounded-pill px-3 fs-7" required>
                            <option value="">-- Chọn danh mục trang sức --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Giá (VNĐ) -->
                    <div class="col-md-4">
                        <label class="form-label text-muted fs-7 fw-semibold">Giá (VNĐ) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="price" class="form-control rounded-start-pill px-3 fs-7" placeholder="VD: 450000" min="0" required>
                            <span class="input-group-text rounded-end-pill bg-light text-muted fs-7">đ</span>
                        </div>
                    </div>

                    <!-- Số lượng kho -->
                    <div class="col-md-4">
                        <label class="form-label text-muted fs-7 fw-semibold">Số lượng kho <span class="text-danger">*</span></label>
                        <input type="number" name="stock_quantity" class="form-control rounded-pill px-3 fs-7" placeholder="VD: 20" min="0" required>
                    </div>

                    <!-- Hình ảnh sản phẩm -->
                    <div class="col-md-4">
                        <label class="form-label text-muted fs-7 fw-semibold">Hình ảnh sản phẩm</label>
                        <input type="file" name="image" class="form-control rounded-pill fs-7" accept="image/*">
                    </div>

                    <!-- Nút bấm Submit -->
                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold fs-7 shadow-sm">
                            <i class="bi bi-save me-1"></i> Lưu Sản Phẩm
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- 5. BẢNG HIỂN THỊ DANH SÁCH SẢN PHẨM -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-header bg-white py-3 px-4 border-bottom-0">
            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-gem text-warning me-2"></i>Danh Sách Trang Sức Trong Kho</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-uppercase fs-8 text-muted fw-bold">
                        <tr>
                            <th class="ps-4 py-3" style="width: 80px;">Hình Ảnh</th>
                            <th class="py-3">Tên Trang Sức</th>
                            <th class="py-3">Danh Mục</th>
                            <th class="py-3">Giá Bán</th>
                            <th class="py-3 text-center">Số Lượng</th>
                            <th class="pe-4 py-3 text-end" style="width: 140px;">Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td class="ps-4">
                                @if($product->image)
                                    <div class="rounded-3 overflow-hidden border shadow-sm" style="width: 52px; height: 52px; background: #f8f9fa;">
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-100 h-100 object-fit-cover">
                                    </div>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border rounded-pill fs-8">Chưa có ảnh</span>
                                @endif
                            </td>
                            <td>
                                <strong class="text-dark fs-6 d-block">{{ $product->name }}</strong>
                                <span class="badge bg-light text-muted border rounded-pill fs-8">Bạc S925</span>
                            </td>
                            <td>
                                <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill px-3 py-1 fs-7">
                                    {{ $product->category->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-dark fs-6">{{ number_format($product->price) }} đ</span>
                            </td>
                            <td class="text-center">
                                @if(($product->stock_quantity ?? 0) > 5)
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fs-7 fw-semibold">
                                        {{ $product->stock_quantity }} món
                                    </span>
                                @elseif(($product->stock_quantity ?? 0) > 0)
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1 fs-7 fw-semibold">
                                        Còn {{ $product->stock_quantity }}
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fs-7 fw-semibold">
                                        Hết hàng
                                    </span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    {{-- Nút Sửa --}}
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-warning rounded-circle p-2" title="Sửa sản phẩm">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>

                                    {{-- Nút Xóa --}}
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-2" onclick="return confirm('Xóa sản phẩm này?')" title="Xóa sản phẩm">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam fs-1 d-block mb-2 text-secondary"></i>
                                Chưa có sản phẩm nào trong kho.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 6. PHÂN TRANG -->
        @if(method_exists($products, 'links'))
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection