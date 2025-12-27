@extends('layouts.app')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="mb-4">
    <div class="breadcrumb-text mb-1">Pages / Talent</div>
    <h1 class="page-title mb-1">Talent</h1>
    <p class="text-muted" style="font-size:14px;">
        Manage your opinion leaders efficiently
    </p>
</div>

{{-- ================= ACTION BUTTON ================= --}}
<div class="d-flex justify-content-end gap-2 mb-4">
    <button class="btn btn-outline-info rounded-pill px-4">
        <span class="me-1">+</span> History
    </button>
    <button class="btn btn-info text-white rounded-pill px-4">
        <span class="me-1">+</span> Add Talent
    </button>
</div>

{{-- ================= SEARCH & FILTER ================= --}}
<div class="d-flex flex-wrap gap-2 align-items-center mb-4 talent-filter-bar">

    <div class="search-pill">
        🔍 <input type="text" placeholder="Search here">
    </div>

    <select class="filter-pill">
        <option>Categories</option>
        <option>Healthy</option>
        <option>Tech</option>
        <option>Food</option>
    </select>

    <select class="filter-pill">
        <option>Social Media</option>
        <option>Instagram</option>
        <option>TikTok</option>
        <option>Twitter</option>
    </select>

    <select class="filter-pill">
        <option>Followers Range</option>
        <option>0 - 100K</option>
        <option>100K - 1M</option>
    </select>

    <select class="filter-pill">
        <option>Status</option>
        <option>Active</option>
        <option>Non Active</option>
    </select>

</div>

{{-- ================= TALENT GRID ================= --}}
<div class="row g-4">

@php
$talents = [
    ['name'=>'Ahmad Arifin','cat'=>'Healthy','ig'=>'130 rb','tt'=>'130 rb','tw'=>'130 rb','status'=>'Active'],
    ['name'=>'Siti Nurhani','cat'=>'Food','ig'=>'1.2 jt','tt'=>'102 rb','tw'=>'180 rb','status'=>'Active'],
    ['name'=>'Bianca Sulistia','cat'=>'Contractor','ig'=>'630 rb','tt'=>'80 rb','tw'=>'100 rb','status'=>'Active'],
    ['name'=>'Husein Ali','cat'=>'Tech','ig'=>'350 rb','tt'=>'90 rb','tw'=>'120 rb','status'=>'Non Active'],
];
@endphp

@foreach($talents as $talent)
<div class="col-lg-6">
    <div class="talent-card">

        <div class="avatar"></div>

        <div class="fw-semibold mt-2">{{ $talent['name'] }}</div>
        <div class="text-muted small mb-3">{{ $talent['cat'] }}</div>

        <div class="stat-row">
            <div><strong>{{ $talent['ig'] }}</strong><span>IG</span></div>
            <div><strong>{{ $talent['tt'] }}</strong><span>TIKTOK</span></div>
            <div><strong>{{ $talent['tw'] }}</strong><span>TWITTER</span></div>
        </div>

        <div class="status mt-3">
            <span class="dot {{ $talent['status']=='Active' ? 'active' : 'inactive' }}"></span>
            {{ $talent['status'] }}
        </div>

        <button class="btn btn-info text-white w-100 rounded-pill mt-3">
            View Profile
        </button>

    </div>
</div>
@endforeach

</div>

@endsection