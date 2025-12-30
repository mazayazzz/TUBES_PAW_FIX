<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Cinema App')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- Header --}}
    <header class="bg-[#FB6602] text-white p-5 text-center">
        <h1 class="text-2xl font-semibold" style="color: #CFAB7A;">@yield('header-title', 'My Cinema App')</h1>
        @auth
        <p style="color: #CFAB7A;">Selamat datang</p>
        @endauth
    </header>

    <body>
        @php
        // daftar route yang TIDAK perlu tombol back
        $noBackRoutes = ['admin.dashboard', 'login', 'register.form'];
        $showBack = !in_array(Route::currentRouteName(), $noBackRoutes);
    @endphp

    @if($showBack)
        <div class="layout-back">
            <button type="button" class="back-btn fixed top-3 left-6 z-50" onclick="history.back()">
                ← Kembali
            </button>
        </div>
    @endif
</body>

    {{-- Konten utama --}}
    <main class="flex-grow p-6 flex justify-center items-start">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="text-center text-gray-500 text-sm p-4">
        &copy; {{ date('Y') }} My Cinema App
    </footer>

</body>
</html>

<style>
    .layout-back{
    margin: 18px 0 12px;
}

.back-btn{
    background: transparent;
    border: 1px solid #CFAB7A;
    color: #CFAB7A;
    padding: 8px 14px;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
}
.back-btn:hover{
    background: #CFAB7A;
    color: #fff;
}
</style>
