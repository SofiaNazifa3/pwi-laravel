@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h1>Selamat datang!!</h1>
    <h2>Perkenalkan saya {{ $nama }}, dari kelas {{ $kelas }} dengan nim {{ $nim }}</h2>
</div>
@endsection