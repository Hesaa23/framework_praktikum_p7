<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Project - @yield('title', 'Halaman Utama')</title>
    <style>
        .header { background-color: #f8f8f8; padding: 15px; border-bottom: 1px solid #eee; }
        .footer { background-color: #333; color: white; text-align: center; padding: 10px; position: fixed; bottom: 0; width: 100%; }
        .content { padding: 20px; min-height: 80vh; }
    </style>
</head>
<body>
    
    {{-- BAGIAN HEADER --}}
    <div class="header">
        <h1>Header Aplikasi Laravel UTS</h1>
        <nav>
            <a href="/uts">Halaman UTS</a> | 
            <a href="/">Beranda</a>
        </nav>
    </div>

    {{-- BAGIAN BODY (Konten Spesifik) --}}
    {{-- Ini adalah tempat konten dari halaman anak akan disisipkan --}}
    <div class="content">
        @yield('content')
    </div>

    {{-- BAGIAN FOOTER --}}
    <div class="footer">
        &copy; {{ date('Y') }} Project UTS Laravel. Dibuat dengan Blade Layouts.
    </div>

</body>
</html>