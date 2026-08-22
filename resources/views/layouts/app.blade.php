<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>@yield('title', 'GadgetPoint')</title>

    <meta name="description" content="@yield('meta_description', 'GadgetPoint electronics store')">
    <meta name="keywords" content="@yield('meta_keywords', 'electronics, mobile, laptop, accessories')">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/homepage.css') }}">
     <link rel="stylesheet" href="{{ asset('frontend/css/addcart.css') }}">
      <link rel="stylesheet" href="{{ asset('frontend/css/checkout.css') }}">

      <link rel="stylesheet" href="{{ asset('frontend/css/ditelsshow.css') }}">

      <link rel="stylesheet" href="{{ asset('frontend/css/productindex.css') }}">

      <link rel="stylesheet" href="{{ asset('frontend/css/header-categories.css') }}">
      <link
    rel="stylesheet"
    href="{{ asset('frontend/css/header-categories.css') }}?v={{ time() }}"
>

      
    

    @stack('styles')
</head>
<body>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.login-modal')

    <script src="{{ asset('frontend/js/script.js') }}"></script>
    <script src="{{ asset('frontend/js/category-product-slider.js') }}"></script>
    
    <script
    src="{{ asset('frontend/js/header-categories.js') }}?v={{ time() }}"
></script>

    
    @stack('scripts')
</body>
</html>
