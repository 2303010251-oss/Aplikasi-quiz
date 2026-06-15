<div>
    <form action="{{ route('pengajar.dashboard') }}">
    <button class="btn btn-light rounded-pill px-5">
        Login
    </button>
</form>

<a href="{{ route('pengajar.register') }}">
    Buat akun pengajar
</a>

<a href="#">
    Lupa password?
</a>

<a href="{{ route('role') }}" class="back-btn">
    ←
</a>

</div>
