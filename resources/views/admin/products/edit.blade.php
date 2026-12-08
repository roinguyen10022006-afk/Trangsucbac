@extends('layouts.admin') {{-- Hoặc layouts.app tùy tên layout admin của bạn --}}

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">
    <!-- 1. HEADER NÚT QUAY LẠI VÀ TIÊU ĐỀ -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <a href="{{ route('admin.products.index') }}" class="text-decoration-none text-muted fs-7 mb-2 d-inline-block">
                <i class="bi bi-arrow-left me-1"></i> Quay Lại Danh Sách
            </a>
            <h3 class="fw-bold text-dark mb-1" style="font-family: 'Playfair Display', serif;">Chỉnh Sửa Sản Phẩm Trang Sức</h3>
            <p class="text-muted fs-7 mb-0">Cập nhật thông tin chi tiết, giá bán, số lượng tồn kho và hình ảnh sản phẩm</p>
        </div>
        <div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold fs-7">
                <i class="bi bi-arrow-left me-1"></i> Quay Lại Danh Sách
            </a>
        </div>
    </div>

    <!-- 2. THÔNG BÁO FLASH MESSAGE -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 3. FORM CHỈNH SỬA SẢN PHẨM -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-header bg-white py-3 px-4 border-bottom-0">
            <h6 class="fw-bold text-dark mb-0">
                <i class="bi bi-pencil-square text-warning me-2"></i>Thông Tin Trang Sức #SP-{{ $product->id }}
            </h6>
        </div>
        <div class="card-body p-4 pt-0">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Tên sản phẩm -->
                    <div class="col-md-6">
                        <label class="form-label text-muted fs-7 fw-semibold">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-pill px-3 fs-7" 
                               value="{{ old('name', $product->name) }}" required>
                    </div>

                    <!-- Danh mục -->
                    <div class="col-md-6">
                        <label class="form-label text-muted fs-7 fw-semibold">Danh mục <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select rounded-pill px-3 fs-7" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Giá (VNĐ) -->
                    <div class="col-md-4">
                        <label class="form-label text-muted fs-7 fw-semibold">Giá (VNĐ) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="price" class="form-control rounded-start-pill px-3 fs-7" 
                                   value="{{ old('price', $product->price) }}" min="0" required>
                            <span class="input-group-text rounded-end-pill bg-light text-muted fs-7">đ</span>
                        </div>
                    </div>

                    <!-- Số lượng kho -->
                    <div class="col-md-4">
                        <label class="form-label text-muted fs-7 fw-semibold">Số lượng kho <span class="text-danger">*</span></label>
                        <input type="number" name="stock_quantity" class="form-control rounded-pill px-3 fs-7" 
                               value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" required>
                    </div>

                    <!-- Hình ảnh mới -->
                    <div class="col-md-4">
                        <label class="form-label text-muted fs-7 fw-semibold">Hình ảnh mới (Để trống nếu giữ ảnh cũ)</label>
                        <input type="file" name="image" class="form-control rounded-pill fs-7" accept="image/*">
                        
                        @if($product->image)
                            <div class="mt-3 p-2 bg-light rounded-3 border d-inline-block">
                                <small class="text-muted d-block fs-8 mb-1 fw-semibold">Ảnh hiện tại:</small>
                                <div class="rounded-2 overflow-hidden border shadow-sm" style="width: 80px; height: 80px;">
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-100 h-100 object-fit-cover">
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Nút Lưu Thay Đổi -->
                    <div class="col-12 text-end mt-4 pt-3 border-top">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold fs-7 me-2">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold fs-7 shadow-sm">
                            <i class="bi bi-check-lg me-1"></i> Lưu Thay Đổi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection