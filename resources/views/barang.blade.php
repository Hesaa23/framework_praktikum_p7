@extends('utama')

@section('judul-menu')
    <p>ini ditampilkan dari section judul menu, dengan data: {{$isi_data}}</p>

@if ($isi_data > 20)
    <p>isi data lebih dari 20</p>
@elseif ($isi_data > 25)
    <p>isi data lebih dari 25</p>
@else
    <p>isi data kurang dari 20</p>
@endif
@endsection

@section('isi menu')
    <p>ini isi dari section isi menu</p>
@endsection