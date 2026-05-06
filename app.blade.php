<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

<!-- NAVBAR -->
<nav class="bg-slate-900 text-white px-6 py-4 flex justify-between">
    <h1 class="font-bold">HMIT</h1>

    <div class="space-x-6">
        <a href="/" class="hover:text-sky-400">Beranda</a>
        <a href="/daftar" class="hover:text-sky-400">Pendaftaran</a>
        <a href="/aspirasi" class="hover:text-sky-400">Aspirasi</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="p-6">
    @yield('content')
</div>

</body>
</html>