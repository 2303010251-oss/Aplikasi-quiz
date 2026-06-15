@extends('layouts.app')

@section('content')

<div class="page-wrapper">

    <div class="d-flex align-items-center gap-3">

        <div class="loading-circle"></div>

        <div>
            <h2>Loading...</h2>
            <small>Soal sedang dipersiapkan...</small>
        </div>

    </div>

</div>

<script>

setTimeout(function(){

    window.location.href = "{{ route('quiz') }}";

},3000);

</script>

@endsection