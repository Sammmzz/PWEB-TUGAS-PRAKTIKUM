<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../assets/login.css">
    <style>
        .auth-switch {
            text-align: center;
            margin-top: 6px;
            font-size: 13px;
        }
        .auth-switch a {
            color: #ffffff;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <section>
        <div class="form-login">
            <h3>Registrasi Akun</h3>
            <form action="prosesRegister.php" method="post">
                <div>
                    <p>Masukan Username :</p>
                    <input type="text" name="username" required>
                </div>
                <div>
                    <p>Masukan Password :</p>
                    <input type="password" name="password" required>
                </div>
                <div>
                    <p>Konfirmasi Password :</p>
                    <input type="password" name="confirm_password" required>
                </div>
                <div class="btn-submit">
                    <button type="submit">Daftar</button>
                </div>
                <div class="auth-switch">
                    <p>Sudah punya akun? <a href="login.php">Login</a></p>
                </div>
            </form>
        </div>
    </section>
</body>
</html>