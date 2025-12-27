@extends('layouts.app')

@section('content')

    {{-- ================= BREADCRUMB ================= --}}
    <div class="breadcrumb-text mb-1">
        Pages / Product
    </div>

    <h1 class="page-title mb-1">Product</h1>
    <p class="text-muted mb-4" style="font-size:14px;">
        Description
    </p>

    {{-- ================= TOP ACTION ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div class="d-flex align-items-center gap-2">
            <div class="search-box">
    <span class="search-icon">🔍</span>
    <input type="text" placeholder="Search product...">
</div>
        </div>

        <button class="btn btn-info text-white px-4 rounded-pill">
            + Add Product
        </button>

    </div>

    {{-- ================= FILTER ================= --}}
<div class="d-flex gap-2 mb-4">

    <select class="form-select form-select-sm" style="max-width:160px;">
        <option>Price</option>
        <option>Lowest</option>
        <option>Highest</option>
    </select>

    <select class="form-select form-select-sm" style="max-width:160px;">
        <option>Type Product</option>
        <option>F&B</option>
        <option>Beauty</option>
    </select>

</div>

    {{-- ================= PRODUCT LIST ================= --}}
    <div class="d-flex flex-column gap-3">

        {{-- Product Card --}}
        <div class="product-card">
            <div class="product-thumb"></div>

            <div class="flex-grow-1">
                <div class="fw-semibold">Product 1</div>
                <div class="fw-semibold">Rp. 250.000</div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="badge-status ready">Ready</span>

                <button class="btn btn-info btn-sm text-white rounded-pill px-3">
                    Detail
                </button>

                <button class="btn btn-outline-danger btn-sm rounded-pill px-2">
                    🗑
                </button>
            </div>
        </div>

        {{-- Product Card --}}
        <div class="product-card">
            <div class="product-thumb"></div>

            <div class="flex-grow-1">
                <div class="fw-semibold">Product 2</div>
                <div class="fw-semibold">Rp. 80.000</div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="badge-status ready">Ready</span>

                <button class="btn btn-info btn-sm text-white rounded-pill px-3">
                    Detail
                </button>

                <button class="btn btn-outline-danger btn-sm rounded-pill px-2">
                    🗑
                </button>
            </div>
        </div>

    </div>

@endsection