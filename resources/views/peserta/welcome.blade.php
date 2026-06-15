@extends('layouts.app')

@section('content')

<div class="page-wrapper">

    <h1 class="fw-bold mb-3">
        Selamat Datang!
    </h1>

    <h4 class="text-center mb-5">
        Asah otakmu,<br>
        capai skor tertinggi
    </h4>

   <a href="{{ route('role') }}" class="btn btn-custom">
    Masuk
</a>
</div>

@endsection