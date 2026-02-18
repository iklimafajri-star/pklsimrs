<!DOCTYPE html>
<html>
<head>
    <title>SIMRS</title>
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

<div class="header">
    SISTEM INFORMASI MANAJEMEN RUMAH SAKIT
</div>

<div class="container">
@if(session('error'))
<div style="color:red; text-align:center; margin-bottom:15px; font-weight:bold;">
    {{ session('error') }}
</div>
@endif


    <div class="card">

        <h1>WELCOME APLIKASI SIMRS KU</h1>

        <div class="menu">

            {{-- LOGIN --}}
            @if(!session('login'))
                <a href="{{ route('login') }}" class="btn btn-blue">
                    Login
                </a>
                <span class="btn btn-gray">Registrasi</span>
                <span class="btn btn-gray">Data Pegawai</span>
            @else
                <span class="btn btn-gray">Login</span>

                {{-- Registrasi pasien --}}
                <a href="{{ route('pasien.index') }}" class="btn btn-blue">Registrasi</a>

                {{-- Data Pegawai --}}
                @if(session('pegawai_jabatan') == 'PJ IT')
                    <a href="{{ route('pegawai.index') }}" class="btn btn-blue">Data Pegawai</a>
                @else
                    <a href="{{ route('pegawai.index') }}" class="btn btn-gray"
                    onclick="alert('Anda tidak bisa mengakses halaman ini!'); return false;">
                    Data Pegawai
                    </a>
                @endif

                {{-- Logout --}}
                <a href="{{ route('logout') }}" class="btn btn-maroon">Logout</a>
            @endif

        </div>


    </div>

</div>

<div class="footer">
    © {{ date('Y') }} SIMRS - Iklima Fajri 
</div>

</body>
</html>