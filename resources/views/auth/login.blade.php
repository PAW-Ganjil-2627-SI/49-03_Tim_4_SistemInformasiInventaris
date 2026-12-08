<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/form-rak.css') }}">
</head>
<body>
    <form action="{{ route('login.proses') }}" method="POST">
        @csrf
        <h1>Login Gudang</h1>
        <p>Masuk dulu buat akses modul Rak</p>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@gudang.test">
        <span style="color: red;">{{ $errors->first('email') }}</span>

        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        <span style="color: red;">{{ $errors->first('password') }}</span>

        <label style="display:flex; align-items:center; gap:6px;">
            <input type="checkbox" name="ingat" style="width:auto;"> Ingat saya
        </label>

        <button type="submit" class="simpan">Masuk</button>
    </form>
</body>
</html>
