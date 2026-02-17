<!DOCTYPE html>
<html>
<head>
    <title>Login SIMRS</title>
    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#f6f1eb;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .login-box{
            background:white;
            padding:30px;
            border-radius:10px;
            width:300px;
            text-align:center;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        h2{
            color:#800000;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:8px;
            margin:8px 0;
            border-radius:5px;
            border:1px solid #ccc;
        }

        button{
            width:100%;
            padding:8px;
            background:#800000;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-weight:bold;
        }

        button:hover{
            opacity:0.85;
            background:#a00000;
        }

        .error{
            color:red;
            margin-bottom:10px;
        }

        a.back{
            display:block;
            margin-top:10px;
            color:#007bff;
            text-decoration:none;
            font-size:13px;
        }

        a.back:hover{
            text-decoration:underline;
        }
    </style>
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