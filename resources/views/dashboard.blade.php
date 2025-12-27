@extends('layouts.app')

@section('content')

{{-- ================= TOP BAR ================= --}}
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <div class="breadcrumb-text mb-1">Pages / Dashboard</div>
        <h1 class="page-title">Dashboard</h1>
    </div>

    <div class="d-flex align-items-center gap-3">
        {{-- SEARCH --}}
        <div class="dashboard-search">
            <input type="text" placeholder="Type here...">
        </div>

        {{-- SIGN IN --}}
    <a href="{{ route('login') }}" class="btn btn-signin">
        Sign
    </a>

    </div>

</div>

{{-- ================= STAT CARDS ================= --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card-stat d-flex justify-content-between align-items-center">
            <div>
                <div class="label">Talent Baru</div>
                <div class="value">42</div>
            </div>
            <span class="badge-pill badge-gray">+23</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat d-flex justify-content-between align-items-center">
            <div>
                <div class="label">Talent Setuju</div>
                <div class="value">653</div>
            </div>
            <span class="badge-pill badge-gray">+12%</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat d-flex justify-content-between align-items-center">
            <div>
                <div class="label">Talent Menolak</div>
                <div class="value">78</div>
            </div>
            <span class="badge-pill badge-gray">-4%</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat d-flex justify-content-between align-items-center">
            <div>
                <div class="label">Total Talent</div>
                <div class="value">524</div>
            </div>
            <span class="badge-pill badge-gray">All time</span>
        </div>
    </div>
</div>

{{-- ================= HERO ================= --}}
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card-shell p-4 h-100 d-flex flex-column">
            <div class="text-uppercase text-muted small mb-1">Built by developers</div>
            <h2 class="h5 fw-bold">PrimeTalent Dashboard</h2>
            <p class="text-muted small">
                Platform that helps you organize, track, and collaborate with KOL.
            </p>

            <div class="mt-auto d-flex justify-content-between align-items-center">
                <span class="small text-muted">Read more →</span>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
    <div class="card-shell p-4 h-100 d-flex flex-column">

        {{-- IMAGE CARD --}}
        <div class="partner-card">

            {{-- overlay --}}
            <div class="partner-overlay"></div>

            {{-- TEXT INSIDE IMAGE --}}
            <div class="partner-text">
                <h6>Partnership With Us</h6>
                <p>Driving innovation through collaboration.</p>

                <button class="btn btn-light btn-sm rounded-pill px-4">
                    Learn more
                </button>
            </div>

        </div>

    </div>
</div>
</div>

{{-- ================= OVERVIEW + PERFORMANCE ================= --}}
<div class="row g-3 mb-3">

    {{-- Talent Overview CHART --}}
    <div class="col-lg-7">
        <div class="card-shell p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <div class="fw-semibold">Talent overview</div>
                    <div class="small text-muted">+23 done this week</div>
                </div>
                <div class="small text-muted">Last 12 months</div>
            </div>

            <div style="
                border-radius: 16px;
                background: radial-gradient(circle at 0 0, #1e293b 0, #020617 40%);
                height: 160px;
                position: relative;
                overflow: hidden;
            ">
                @for($i = 0; $i < 12; $i++)
                    <div style="
                        position: absolute;
                        bottom: 16px;
                        left: {{ 6 + $i * 7 }}%;
                        width: 4px;
                        height: {{ 40 + ($i % 4) * 12 }}px;
                        border-radius: 999px;
                        background: rgba(248, 250, 252, 0.8);
                    "></div>
                @endfor
            </div>
        </div>
    </div>

    {{-- Talent Performance CHART --}}
<div class="col-lg-5">
    <div class="card-shell p-3 h-100">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <div class="fw-semibold">Talent Performance</div>
                <div class="small text-muted">(+5) more in 2025</div>
            </div>
            <div class="small text-muted">Last 6 months</div>
        </div>

        {{-- CHART --}}
        <div style="
            position: relative;
            height: 160px;
            border-radius: 16px;
            background: linear-gradient(
                to top,
                rgba(34,193,195,0.15),
                rgba(34,193,195,0.02)
            );
            overflow: hidden;
        ">

            {{-- LINE --}}
            <svg viewBox="0 0 300 120"
                 preserveAspectRatio="none"
                 style="width:100%;height:100%;">
                <polyline
                    fill="none"
                    stroke="#22c1c3"
                    stroke-width="3"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    points="
                        0,90
                        40,80
                        80,60
                        120,65
                        160,45
                        200,55
                        240,35
                        280,30
                    "
                />
            </svg>

            {{-- LABEL BULAN --}}
            <div class="d-flex justify-content-between small text-muted px-2"
                 style="position:absolute;bottom:6px;width:100%;">
                <span>Jan</span>
                <span>Feb</span>
                <span>Mar</span>
                <span>Apr</span>
                <span>May</span>
                <span>Jun</span>
            </div>
        </div>
    </div>
</div>

</div>

{{-- ================= BOTTOM ================= --}}
<div class="row g-3">

    {{-- Talent Overview TABLE --}}
    <div class="col-lg-7">
        <div class="card-shell p-3">
            <div class="d-flex justify-content-between mb-2">
                <div class="fw-semibold">Talent overview</div>
                <div class="small text-muted">30 done this month</div>
            </div>

            <table class="table align-middle">
                <thead>
                <tr>
                    <th>Companies</th>
                    <th class="text-center">Hak Akses</th>
                    <th class="text-center">Budget</th>
                    <th class="text-center">Agreement</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>Chakra Soft UI</td>
                    <td class="text-center">Premium</td>
                    <td class="text-center">$14,000</td>
                    <td class="text-center text-danger fw-semibold">Menolak</td>
                </tr>
                <tr>
                    <td>Add Progress Track</td>
                    <td class="text-center">Non Premium</td>
                    <td class="text-center">$3,000</td>
                    <td class="text-center text-primary fw-semibold">Setuju</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Orders Overview --}}
    <div class="col-lg-5">
        <div class="card-shell p-3 h-100">
            <div class="d-flex justify-content-between mb-2">
                <div>
                    <div class="fw-semibold">Orders overview</div>
                    <div class="small text-muted">+30% this month</div>
                </div>
                <span class="badge-pill badge-green">2025</span>
            </div>

            <ul class="list-unstyled small">
                <li class="mb-2">🟢 $2400, Design changes</li>
                <li class="mb-2">🟢 New order #2413923</li>
                <li class="mb-2">⚪ Server payment</li>
                <li class="mb-2">⚪ New card added</li>
            </ul>
        </div>
    </div>

</div>

@endsection