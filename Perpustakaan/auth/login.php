<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/login.css">
</head>
<body>
    <section>
        <div class="form-login">
               <?php 
        // $password = 'sammmzzs';
        // echo password_hash($password, PASSWORD_DEFAULT);

        
    ?> 
        <h3>Login ADMIN</h3>
            <form action="prosesLogin.php" method="post">
                <div>
                    <p>Masukan Username :</p>
                    <input type="username" name="username" required>
                </div>
                <div>
                    <p>Masukan Password : </p>
                    <input type="password" name="password" required>
                </div>
                <div class="btn-submit">
                    <button type="submit">Submit</button>
                </div>
                    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
            </form>
        </div>
    </section>
</body>
</html>