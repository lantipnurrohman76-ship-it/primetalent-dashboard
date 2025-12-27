@extends('layouts.app')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="mb-4">
    <div class="breadcrumb-text mb-1">Pages / Setting</div>
    <h1 class="page-title mb-1">Setting</h1>
    <p class="text-muted" style="font-size:14px;">
        Manage your campaign
    </p>
</div>

{{-- ================= SETTING LIST ================= --}}
<div class="setting-list">

    <div class="setting-item">
        <div class="fw-semibold">Profile</div>
        <div class="text-muted small">
            Edit profile information
        </div>
    </div>

    <div class="setting-item">
        <div class="fw-semibold">Security</div>
        <div class="text-muted small">
            Change number phone, email, password
        </div>
    </div>

    <div class="setting-item">
        <div class="fw-semibold">Accessibility settings</div>
        <div class="text-muted small">
            Edit profile information
        </div>
    </div>

    <div class="setting-item">
        <div class="fw-semibold">Notifications</div>
        <div class="text-muted small">
            Edit profile information
        </div>
    </div>

</div>

@endsection