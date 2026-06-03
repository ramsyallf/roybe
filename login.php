<?php session_start(); //start session untuk pengguna
include 'db.php'; //penyambungan dengan database
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $name = mysqli_real_escape_string($conn, $_POST['name']); //untuk data yang terinput dalam name akan disimpan variabel name dengan sama persis
    $password = mysqli_real_escape_string($conn, $_POST['password']); //untuk data yang terinput dalam name akan disimpan variabel name dengan sama persis
    $query = mysqli_query($conn, "SELECT * FROM users WHERE name='$name' AND password='$password'"); //memanggil data user sesuai dengan yang telah diinput
    $user = mysqli_fetch_assoc($query);
    if ($user) {
        $_SESSION['user'] = $user['id_user']; //jika penyambungan berhasil atau pemanggilan data berhasil maka session user tersebut akan menggunakan data user yang telah dipanggil
        header("Location: profile.php"); //lalu halaman berpindah ke profile.php
        exit();
    } else {
        echo "<script> alert('❌ Wrong username or password'); </script>"; //jika informasi salah maka akan muncul informasi error
    }
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROYBE - Your Gaming Site</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Cham:wght@100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
</head>

<body>
    <?php include 'header.php'; ?>
    <section class="auth-section">
        <div class="login-container">
            <h1>Login</h1>
            <form action="" method="POST">
                <div class="input-box">
                    <label>Name</label>
                    <input type="text" name="name" placeholder="Enter your name" required>
                </div>
                <div class="input-box">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn-login">Login</button>
                <div class="signup-link">
                    Don't have an account?
                    <a href="sign-up.php">Sign Up</a>
                </div>
            </form>
        </div>
    </section>
    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>

</html>