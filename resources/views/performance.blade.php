@extends('layouts.app')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="mb-4">
    <div class="breadcrumb-text mb-1">Pages / Performance</div>
    <h1 class="page-title mb-1">Performance Talent</h1>
    <p class="text-muted" style="font-size:14px;">
        Monitor performa talent berdasarkan kategori, status, dan periode.
    </p>
</div>

{{-- ================= FILTER BAR (NO CARD) ================= --}}
<div class="d-flex flex-wrap gap-2 mb-4">

    <select class="filter-pill">
        <option>Category</option>
        <option>Healthy</option>
        <option>Tech</option>
        <option>Food</option>
    </select>

    <select class="filter-pill">
        <option>Status</option>
        <option>Active</option>
        <option>Non Active</option>
    </select>

    <select class="filter-pill">
        <option>Date</option>
        <option>Last 7 Days</option>
        <option>Last 30 Days</option>
        <option>This Year</option>
    </select>

</div>

{{-- ================= SCORE CARD ================= --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-info-soft">📊</div>
            <div>
                <div class="stat-label">Performance Score</div>
                <div class="stat-value">87 / 100</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-success-soft">📈</div>
            <div>
                <div class="stat-label">Total Profit</div>
                <div class="stat-value text-success">+32%</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-danger-soft">📉</div>
            <div>
                <div class="stat-label">Total Loss</div>
                <div class="stat-value text-danger">-7%</div>
            </div>
        </div>
    </div>

</div>

{{-- ================= CHART AREA ================= --}}
<div class="row g-3 mb-4">

    {{-- GRAPH --}}
    <div class="col-lg-7">
        <div class="card-shell p-3 h-100">
            <div class="fw-semibold mb-2">Graphic Performance</div>

            <div class="chart-dummy">
                <svg viewBox="0 0 300 120">
                    <polyline fill="none" stroke="#22c55e" stroke-width="3"
                        points="0,80 40,60 80,70 120,40 160,50 200,30 240,45 280,20"/>
                    <polyline fill="none" stroke="#0ea5e9" stroke-width="3"
                        points="0,90 40,85 80,95 120,75 160,80 200,70 240,80 280,65"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- PIE --}}
    <div class="col-lg-5">
        <div class="card-shell p-3 h-100">
            <div class="fw-semibold mb-3">Category Distribution</div>

            <div class="d-flex justify-content-center mb-3">
                <div class="pie-dummy"></div>
            </div>

            <ul class="list-unstyled small mb-0">
                <li>● Healthy</li>
                <li>● Tech</li>
                <li>● Food</li>
                <li>● Consultation</li>
            </ul>
        </div>
    </div>

</div>

{{-- ================= TABLE ================= --}}
<div class="card-shell p-3">
    <div class="fw-semibold mb-3">Talent Performance</div>

    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th>Talent</th>
                <th>Category</th>
                <th class="text-center">Score</th>
                <th class="text-center">Profit</th>
                <th class="text-center">Loss</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Ahmad Arifin</td>
                <td>Healthy</td>
                <td class="text-center">78</td>
                <td class="text-center text-success">+43%</td>
                <td class="text-center text-danger">-9%</td>
                <td class="text-center">
                    <span class="badge-pill badge-green">Active</span>
                </td>
            </tr>
            <tr>
                <td>Bianca Sulistia</td>
                <td>Contractor</td>
                <td class="text-center">85</td>
                <td class="text-center text-success">+21%</td>
                <td class="text-center text-danger">-3%</td>
                <td class="text-center">
                    <span class="badge-pill badge-green">Active</span>
                </td>
            </tr>
            <tr>
                <td>Siti Nurhani</td>
                <td>Food</td>
                <td class="text-center">67</td>
                <td class="text-center text-success">+34%</td>
                <td class="text-center text-danger">-17%</td>
                <td class="text-center">
                    <span class="badge-pill badge-green">Active</span>
                </td>
            </tr>
        </tbody>
    </table>
</div>

@endsection