<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    >

    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- Dashboard CSS -->
    <link
        rel="stylesheet"
        href="{{ asset('css/admin/dashboard.css') }}"
    >
    <link
        rel="stylesheet"
        href="{{ asset('css/admin/product.css') }}"
    >
    <link
        rel="stylesheet"
        href="{{ asset('css/admin/orders.css') }}"
    >
    

    @stack('styles')
</head>
<body>

<div class="dashboard index-dashboard">

    @include('admin.partials.sidebar')

    <main class="main index-main">

        @include('admin.partials.header')

        @yield('content')

    </main>

</div>

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Dashboard JS -->
<script src="{{ asset('js/admin/dashboard.js') }}"></script>

@stack('scripts')

<script src="{{ asset('frontend/js/script.js') }}"></script>



</body>
</html>