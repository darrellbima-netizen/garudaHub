<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - GarudaHub</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f5f7; margin: 0; }
        .box { max-width: 380px; margin: 80px auto; padding: 25px; background: white; border: 1px solid #ddd; border-radius: 6px; }
        h2 { margin-top: 0; color: #24458d; }
        label { display:block; margin: 14px 0 6px; }
        input { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #bbb; border-radius: 4px; }
        button { margin-top: 18px; width: 100%; padding: 10px; background: #24458d; color: white; border: 0; border-radius: 4px; cursor: pointer; }
        .error { color: #b42318; margin: 10px 0; }
        a { color: #24458d; }
    </style>
</head>
<body>
<div class="box">
    <h2>Login GarudaHub</h2>
    <p>Masuk menggunakan akun klien, developer, atau admin.</p>
    @if ($errors->any()) <div class="error">{{ $errors->first() }}</div> @endif
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p><a href="{{ route('home') }}">Kembali ke beranda</a></p>
</div>
</body>
</html>
