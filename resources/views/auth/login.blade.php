<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem</title>
</head>
<body style="background: #1a1a1a; color: #fff; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh;">
    <form action="{{ route('login.proses') }}" method="POST" style="background: #242424; padding: 30px; border-radius: 8px; width: 320px;">
        @csrf
        <h3>Silakan Login</h3>
        @if (session('pesan'))
            <p style="color: #f87171; font-size: 13px;">{{ session('pesan') }}</p>
        @endif
        <div style="margin-bottom: 15px;">
            <label>Username:</label><br>
            <input type="text" name="username" value="{{ old('username') }}" required style="width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Password:</label><br>
            <input type="password" name="password" required style="width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box;">
        </div>
        <button type="submit" style="background: #16a34a; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; width: 100%;">Login</button>
    </form>
</body>
</html>