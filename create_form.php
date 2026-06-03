<?php
include 'db.php'; //menyambungkan create_form.php dengan database

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name_game    = trim($_POST['name_game'] ?? ''); //data inputan name_game yang dimasukkan di form akan disimpan pada variabel name_game
    $price        = trim($_POST['price'] ?? ''); //data inputan price yang dimasukkan di form akan disimpan pada variabel price
    $id_platform  = trim($_POST['id_platform'] ?? ''); //id platform yang dipilih pada form akan disimpan pada variabel id_platform
    $id_developer = trim($_POST['id_developer'] ?? ''); //id developer yang dipilih pada form akan disimpan pada variabel id_developer
    $id_category  = trim($_POST['id_category'] ?? ''); //id category yang dipilih pada form akan disimpan pada variabel id_category

    if (
        $name_game === '' ||
        $price === '' ||
        $id_platform === '' ||
        $id_developer === '' ||
        $id_category === ''
    ) {
        die("All fields must be filled properly."); //jika ada bagian yang tidak diisi maka akan terkena warning tersebut
    }

      $imageData = null; //untuk nge add gambar

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageData = file_get_contents($_FILES['image']['tmp_name']);
        $imageData = mysqli_real_escape_string($conn, $imageData);
    }

      $sql = "
        INSERT INTO game 
        (name_game, price, id_platform, id_developer, id_category, image)
        VALUES 
        ('$name_game', '$price', '$id_platform', '$id_developer', '$id_category', '$imageData')
    "; //data variabel name_game, price, id_platform, id_developer, id_category, image disimpan pada tabel game di database

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>
            alert('Game added successfully');
            window.location='inventory.php'; 
        </script>"; //jika add game berhasil maka akan muncul notif game added successfully dan halaman akan dialihkan ke inventory.php
    } else {
        echo "Database error: " . mysqli_error($conn); //jika tidak kan muncul warning error
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Game</title>

    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet">
</head>

<body>

    <?php include 'header.php'; ?>

    <section class="form-section">
        <div class="form-container">
            <a href="inventory.php" class="back-btn">
                <i class="ri-arrow-left-line"></i> Back
            </a>
            <h2>Add Game</h2>
            <p>Yes, this feeds your database. Try not to break it this time.</p>

            <form action="" method="POST" enctype="multipart/form-data">

                <div class="input-box">
                    <label>Game Name</label>
                    <input type="text" name="name_game" required>
                </div>

                <div class="input-box">
                    <label>Price</label>
                    <input type="number" name="price" required>
                </div>

                <div class="input-box">
                    <label>Platform</label>
                    <select name="id_platform" required>
                        <option value="">Select Platform</option>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM platform");
                        while ($row = mysqli_fetch_assoc($res)) {
                            echo "<option value='{$row['id_platform']}'>{$row['name_platform']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="input-box">
                    <label>Developer</label>
                    <select name="id_developer" required>
                        <option value="">Select Developer</option>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM developer");
                        while ($row = mysqli_fetch_assoc($res)) {
                            echo "<option value='{$row['id_developer']}'>{$row['name_developer']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="input-box">
                    <label>Category</label>
                    <select name="id_category" required>
                        <option value="">Select Category</option>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM category");
                        while ($row = mysqli_fetch_assoc($res)) {
                            echo "<option value='{$row['id_category']}'>{$row['name_category']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="upload-box">
                    <label for="image-upload" class="upload-label">
                        <i class="ri-image-add-line"></i>
                        Upload Image
                    </label>

                    <input type="file" name="image" id="image-upload">
                </div>

                <button type="submit" class="submit-btn">
                    Save Game
                </button>

            </form>

        </div>
    </section>

    <?php include 'footer.php'; ?>

</body>

</html>