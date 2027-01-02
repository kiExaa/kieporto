<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center;
               background: #0B1A24; color: #e8f1f4; font-family: system-ui, sans-serif; }
        form { width: min(92vw, 360px); padding: 28px; border-radius: 14px;
               background: #12283a; border: 1px solid #1d3a50; }
        h1 { margin: 0 0 20px; font-size: 1.25rem; }
        label { display: block; margin: 14px 0 6px; font-size: .875rem; }
        input[type=email], input[type=password] { width: 100%; padding: 10px 12px; border-radius: 8px;
               border: 1px solid #2a4a63; background: #0B1A24; color: inherit; font-size: 1rem; }
        input:focus-visible, button:focus-visible { outline: 2px solid #0ABBCF; outline-offset: 2px; }
        .remember { display: flex; gap: 8px; align-items: center; margin-top: 14px; font-size: .875rem; }
        button { width: 100%; margin-top: 20px; padding: 11px; border: 0; border-radius: 8px;
                 background: #0ABBCF; color: #04222a; font-weight: 600; font-size: 1rem; cursor: pointer; }
        .error { margin-top: 6px; color: #ff8a8a; font-size: .85rem; }
    </style>
</head>
<body>
    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <h1>Admin Login</h1>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        @error('email') <div class="error" role="alert">{{ $message }}</div> @enderror

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">

        <label class="remember"><input type="checkbox" name="remember" value="1"> Ingat saya</label>

        <button type="submit">Masuk</button>
    </form>
</body>
</html>