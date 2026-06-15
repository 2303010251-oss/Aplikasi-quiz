@extends('layouts.app')

@section('content')

<div class="page-wrapper">

    <div class="role-container">

        <h3 class="text-white mb-5">
            Pilih Peran sebagai:
        </h3>

        <div class="card-role mb-5">

            <a href="{{ route('pin') }}"
               class="text-decoration-none text-dark">

                <div class="role-btn peserta">
                    👤 Peserta Kuis
                </div>

            </a>

            <small class="text-dark">
                Masuk untuk menjawab kuis
            </small>

        </div>

        <div class="card-role">

            <a href="{{ route('pengajar.login') }}"
   class="text-decoration-none text-dark">

    <div class="role-btn pengajar">
        👨‍🏫 Pengajar
    </div>

</a>

            <small class="text-dark">
                Buat soal dan bagikan kuis
            </small>

        </div>

    </div>

</div>

@endsection