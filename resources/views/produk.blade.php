@extends('layouts.app')

@section('title', 'Halaman Product')

@section('content')
    <h1>Ini Adalah Halaman Product</h1>
    <p>Product ID: {{ $nama }}</p>

    <div class="alert alert-{{ $alertType }}">
        {{ $alertMessage }}
@endsection
