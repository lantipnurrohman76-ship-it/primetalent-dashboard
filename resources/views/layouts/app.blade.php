<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PrimeTalent Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>

<div class="layout-wrapper">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        @include('partials.sidebar')
    </aside>

    {{-- CONTENT --}}
    <div class="content-wrapper">

        <main class="page-content">
            <div class="content-inner">
                @yield('content')
            </div>
        </main>

    </div>

</div>

</body>
</html>
