<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width,
initial-scale=1.0" />
<title>My Polsa LMS - @yield('title', 'Dashboard')</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('styles')
</head>
<body class="box-border font-satoshi text-base font-normal text-body
bg-whiten dark:bg-boxdark-2 dark:text-bodydark">
<!-- ===== Page Wrapper Start ===== -->
<div class="flex h-screen overflow-hidden">
<!-- ===== Sidebar Start ===== -->
@include('layouts.partials.sidebar')
<!-- ===== Sidebar End ===== -->
<!-- ===== Content Area Start ===== -->
<div class="relative flex flex-1 flex-col overflow-y-auto

overflow-x-hidden">

<!-- ===== Header Start ===== -->

@include('layouts.partials.header')
<!-- ===== Header End ===== -->
<!-- ===== Main Content Start ===== -->
<main>
<div class="mx-auto max-w-screen-2xl p-4 md:p-6

2xl:p-10">

@yield('content')
</div>
</main>
<!-- ===== Main Content End ===== -->
<!-- ===== Footer Start ===== -->
@include('layouts.partials.footer')
<!-- ===== Footer End ===== -->
</div>
<!-- ===== Content Area End ===== -->
</div>
<!-- ===== Page Wrapper End ===== -->
@stack('scripts')
<script>
        // Logika sederhana untuk toggle sidebar jika diakses via mobile
        const sidebar = document.querySelector('aside');
        const header = document.querySelector('header');
        
        // Pakdhe bisa salin script alpine.js atau vanilla JS bawaan dari index.html TailAdmin ke sini nanti
    </script>
</body>
<html>