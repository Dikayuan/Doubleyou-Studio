<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DoubleYou Studio</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- NAVBAR --}}
    @include('layouts.navbar')

    {{-- CONTENT (ambil sisa tinggi layar) --}}
    <main class="flex-1 pt-10">
        @yield('content')
    </main>

    {{-- FOOTER (selalu di bawah) --}}
    @include('layouts.footer')

</body>
</html>
