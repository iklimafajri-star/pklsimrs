<!DOCTYPE html>
<html>
<head>
    <title>Login SIMRS</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

</head>
<body>

<div class="login-box">

    <h2>Login SIMRS</h2>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="text" name="nik" placeholder="Masukkan NIK" value="{{ old('nik') }}" required>
        <input type="password" name="password" placeholder="Masukkan Password (No KTP)" required>
        <button type="submit">Login</button>
    </form>

    <a href="{{ route('welcome') }}" class="back">Kembali ke Dashboard</a>

</div>

</body>
</html>