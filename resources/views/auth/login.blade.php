<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            height: 100vh;
            margin: 0;

            /* BACKGROUND */
            background: 
                url('images/login.png');
            background-size: cover;
            background-position: center;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: #ffffff;
            width: 360px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #1e40af;
        }

        label {
            font-weight: bold;
            color: #1e3a8a;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #b0c4de;
            border-radius: 6px;
            margin-top: 5px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0px 0px 6px rgba(37,99,235,0.6);
        }

        button {
            width: 100%;
            background: #2563eb;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            margin-top: 15px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #1d4ed8;
        }

        .register-text {
            text-align: center;
            margin-top: 15px;
            color: #1e3a8a;
        }

        .register-text a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>

</head>
<body>

    <div class="card">
        <h2>Login</h2>

        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <form method="POST" action="/login">
            @csrf

            <label>Email</label>
            <input type="email" name="email" placeholder="Contoh: pnb@gmail.com" required>

            <br><br>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>

        <p class="register-text">
            Belum punya akun?
            <a href="/register">Daftar di sini</a>
        </p>
    </div>

</body>
</html>
