<!DOCTYPE html>
<html>
<head>
    <title>SIMRS</title>
    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#f6f1eb;
        }

        .header{
            background:#800000;
            color:white;
            padding:18px;
            text-align:center;
            font-size:22px;
            font-weight:bold;
            letter-spacing:1px;
        }

        .container{
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            height:80vh;
            text-align:center;
        }

        h1{
            color:#800000;
            margin-bottom:40px;
        }

        .menu{
            display:flex;
            gap:20px;
            flex-wrap:wrap;
            justify-content:center;
        }

        .btn{
            padding:12px 22px;
            border-radius:8px;
            text-decoration:none;
            font-weight:bold;
            font-size:14px;
            min-width:150px;
            text-align:center;
            transition:0.3s;
        }

        .btn-blue{
            background:#007bff;
            color:white;
        }

        .btn-maroon{
            background:#800000;
            color:white;
        }

        .btn-gray{
            background:#ccc;
            color:#666;
            pointer-events:none;
            cursor:not-allowed;
        }

        .btn:hover{
            opacity:0.85;
        }

        .footer{
            text-align:center;
            padding:12px;
            font-size:12px;
            color:#555;
        }

        .card{
            background:white;
            padding:40px;
            border-radius:12px;
            box-shadow:0 5px 20px rgba(0,0,0,0.08);
        }
    </style>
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