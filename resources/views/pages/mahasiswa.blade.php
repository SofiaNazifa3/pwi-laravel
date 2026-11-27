@extends('layouts.master')

@section('content')
<div class="container mt-3">
    <h2>Daftar Nama Mahasiswa</h2>
    <hr>
    <ul>
        @foreach ($mahasiswa as $mhs)
            <li>{{ $mhs }}</li>
        @endforeach
    </ul>
</div>
@endsection