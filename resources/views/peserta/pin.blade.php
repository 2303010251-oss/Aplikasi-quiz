@extends('layouts.app')

@section('content')

<div class="container py-5">

    <a href="{{ route('role') }}"
   class="text-white fs-1">
   ←
</a>
<form action="{{ route('loading') }}" method="POST">

    @csrf

    <input type="hidden" name="pin" id="pin">

    <button type="submit" class="play-btn">
        ▶ Mulai Kuis
    </button>

</form>

    <div class="d-flex justify-content-center mt-5">

        <div class="card p-4 rounded-4">

            <h3 class="text-dark">
                Masukkan 4 digit PIN Kuis
            </h3>

            <div class="d-flex gap-3">

    <input class="pin-box" maxlength="1">
    <input class="pin-box" maxlength="1">
    <input class="pin-box" maxlength="1">
    <input class="pin-box" maxlength="1">

</div>

        </div>

    </div>

    <div class="text-center mt-5">

        <a href="/loading" class="play-btn btn">
            ▶ Mulai Kuis
        </a>

    </div>

</div>
<script>

const inputs = document.querySelectorAll('.pin-box');

inputs.forEach((input,index)=>{

    input.addEventListener('input',()=>{

        if(input.value.length === 1){

            if(index < inputs.length - 1){
                inputs[index + 1].focus();
            }

        }

    });

});

</script>

@endsection