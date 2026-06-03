<?php include 'db.php'; //penyambungan dengan database 
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $name       = $_POST['name']; //untuk data yang terinput dalam name akan disimpan variabel name 
    $country    = $_POST['country']; //untuk data yang terinput dalam country akan disimpan pada variabel country
    $age        = $_POST['age']; //untuk data yang terinput dalam age akan disimpan pada variabel age
    $password = $_POST['password']; //untuk data yang terinput dalam password akan disimpan pada variabel password
    if (
        empty($name) ||
        empty($country) ||
        empty($age) ||
        empty($password)
    ) {
        die("❌ Error: All fields must be filled correctly."); //jika terdapat data yang kosong dalam name, country, age, atau password maka akan muncul notifikasi error
    }
    $profile_pict = null;
    if (!empty($_FILES['profile_pict']['tmp_name'])) {
        $profile_pict = addslashes(file_get_contents($_FILES['profile_pict']['tmp_name'])); //ini code untuk mengatur penamaan file profile_pict agar tidak panjang
    }

    $sql = "INSERT INTO users (name, country, age, password, profile_pict) 
            VALUES ('$name', '$country', '$age', '$password', '$profile_pict')"; // data variabel name, country, age, password, dan profile_pict disimpan dalam table users dengan nama variabel yang sama

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('✅ account added successfully!');
                window.location='profile.php';
              </script>"; //jika proses sign up berhasil maka akan muncul notifikasi "account added successfully!"
    } else {
        echo "❌ Error: " . mysqli_error($conn); //jika proses gagal maka akan muncul notifikasi "error"
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROYBE - Sign Up</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
</head>

<body>
    <?php include 'header.php'; ?>
    <section class="auth-section">
        <div class="signup-container">
            <h1>Create Account</h1>
            <p>Another account joins the digital abyss. Beautiful.</p>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="profile-upload">
                    <label for="profile-pic" class="upload-label">
                        <i class="ri-image-add-line"></i>
                        Upload Profile Picture
                    </label>
                    <input type="file" name="profile_pict" id="profile-pic" accept="image/*">
                </div>
                <div class="input-box">
                    <label>Name</label>
                    <input type="text" name="name" placeholder="Enter your name" required>
                </div>
                <div class="input-box">
                    <label>Country</label>
                    <input type="text" name="country" placeholder="Enter your country" required>
                </div>
                <div class="input-box">
                    <label>Age</label>
                    <input type="number" name="age" placeholder="Enter your age" required>
                </div>
                <div class="input-box">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Create password" required>
                </div>
                <button type="submit" class="btn-signup">
                    Sign Up
                </button>
                <div class="login-link">
                    Already have an account?
                    <a href="login.php">Login</a>
                </div>
            </form>
        </div>
    </section>
    <?php include 'footer.php'; ?>
</body>

</html>