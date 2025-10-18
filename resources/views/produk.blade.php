<!DOCTYPE html>
<html>
<head>
    <title>Halaman Produk</title>
    <!-- Bootstrap biar alert-nya rapi -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

    <h2>Nilai: {{ $nilai }}</h2>

    {{-- Panggil komponen Alert --}}
    <x-alert type="{{ $type }}">
        {{ $pesan }}
    </x-alert>

</body>
</html>
