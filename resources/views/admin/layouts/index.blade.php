<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EmployApp')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    @yield('css')
</head>
<body>
<div class="app">
    @include('admin.layouts.header')
    <div class="app-body">
        @include('admin.layouts.menu')
        <main class="main">
            <nav class="breadcrumb">@yield('list')</nav>
            @yield('content')
        </main>
    </div>
    @include('admin.layouts.footer')
</div>
<div id="toast" class="toast" hidden></div>
<script src="{{ asset('assets/js/app.js') }}" defer></script>
@yield('javascript')
</body>
</html>
