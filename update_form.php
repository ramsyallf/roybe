<?php
include 'db.php'; //menyambungkan update_form.php dengan database
if (!isset($_GET['id'])) {
    die("Game ID not found."); //jika produk tidak ditemukan id nya pada database maka akan muncul warning game id not found
}
$id = (int) $_GET['id']; //menyimpan id dari game tersebut ke dalam variabel id
$query = mysqli_query($conn, "SELECT * FROM game WHERE id_game = $id"); //menyimpan semua data dari tabel game yang berkaitan dengan variabel id
$data = mysqli_fetch_assoc($query); //menyimpan data tadi pada variabel data
if (!$data) {
    die("Game not found."); //jika data tidak ditemukan maka akan muncul warning game not found
}
$platforms = mysqli_query($conn, "SELECT * FROM platform"); //ambil semua data dari platform 
$developers = mysqli_query($conn, "SELECT * FROM developer"); //ambil semua data dari developers
$categories = mysqli_query($conn, "SELECT * FROM category"); //ambil semua data dari categories
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id         = (int) $_POST['id']; //simpan data hasil inputan id dalam variabel id
    $name       = mysqli_real_escape_string($conn, $_POST['name']); //simpan data hasil inputan name dalam variabel name dengan ketelitian tinggi (sama persis)
    $price      = (int) $_POST['price']; //simpan data hasil inputan harga dalam variabel price
    $platform   = (int) $_POST['platform']; //simpan platform dalam variabel platform (namun yang digunakan disini adalah id_platform makanya int, karena bentuknya adalah drop down, jika pilihannya ditekan maka website akan menyimpan datanya dalam bentuk id bukan varchar)
    $developer  = (int) $_POST['developer']; //simpan developer dalam variabel developer (namun yang digunakan disini adalah id_developer makanya int)
    $category   = (int) $_POST['category']; //simpan category dalam variabel category (namun yang digunakan disini adalah id_platform makanya int)
    
    //logika untuk update data, dengan if = true nya terdapat update image sedangkan if = else nya tidak terdapat update image
    if (!empty($_FILES['image']['tmp_name'])) {
        $image = addslashes(file_get_contents($_FILES['image']['tmp_name']));
        $sql = "UPDATE game SET
                    name_game='$name',
                    price='$price',
                    id_platform='$platform',
                    id_developer='$developer',
                    id_category='$category',
                    image='$image'
                WHERE id_game=$id"; //update data sesuai dengan id_game dengan gambar
    } else {

        $sql = "UPDATE game SET
                    name_game='$name',
                    price='$price',
                    id_platform='$platform',
                    id_developer='$developer',
                    id_category='$category'
                WHERE id_game=$id"; //update data sesuai dengan id_game tanpa gambar
    }
    mysqli_query($conn, $sql);
    header("Location: inventory.php");
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ROYBE - Edit Game</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css"
        rel="stylesheet" />

</head>

<body>
    <?php include 'header.php'; ?>
    <main>
        <section class="form-section">
            <div class="form-container">
                <a href="inventory.php" class="back-btn">
                    <i class="ri-arrow-left-line"></i> Back
                </a>
                <h2>Edit Game</h2>
                <p>
                    Correct your game's identity before the database remembers forever.
                </p>
                <form method="POST"
                    enctype="multipart/form-data">
                    <input type="hidden"
                        name="id"
                        value="<?= $data['id_game'] ?>">
                    <div class="input-box">
                        <label>Game Name</label>
                        <input type="text"
                            name="name"
                            value="<?= htmlspecialchars($data['name_game']) ?>"
                            required>
                    </div>
                    <div class="input-box">
                        <label>Price</label>
                        <input type="number"
                            name="price"
                            value="<?= $data['price'] ?>"
                            required>
                    </div>
                    <div class="input-box">
                        <label>Platform</label>
                        <select name="platform" required>
                            <?php while ($p = mysqli_fetch_assoc($platforms)): ?>
                                <option value="<?= $p['id_platform'] ?>"
                                    <?= $p['id_platform'] == $data['id_platform'] ? 'selected' : '' ?>>
                                    <?= $p['name_platform'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="input-box">
                        <label>Developer</label>
                        <select name="developer" required>
                            <?php while ($d = mysqli_fetch_assoc($developers)): ?>
                                <option value="<?= $d['id_developer'] ?>"
                                    <?= $d['id_developer'] == $data['id_developer'] ? 'selected' : '' ?>>
                                    <?= $d['name_developer'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="input-box">
                        <label>Category</label>
                        <select name="category" required>
                            <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?= $c['id_category'] ?>"
                                    <?= $c['id_category'] == $data['id_category'] ? 'selected' : '' ?>>
                                    <?= $c['name_category'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="current-image">
                        <label>Current Image</label>
                        <img src="data:image/jpeg;base64,<?= base64_encode($data['image']) ?>">
                    </div>
                    <div class="upload-box">
                        <label for="image-upload" class="upload-label">
                            <i class="ri-image-edit-line"></i>
                            Upload New Image
                        </label>
                        <input type="file"
                            name="image"
                            id="image-upload">
                    </div>
                    <button type="submit" class="submit-btn">
                        Update Game
                    </button>
                </form>
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>

</html>