<?php
include 'db.php'; //menyambungkan halaman inventory.php ke database

$platforms  = mysqli_query($conn, "SELECT * FROM platform  ORDER BY name_platform"); //
$developers = mysqli_query($conn, "SELECT * FROM developer ORDER BY name_developer");
$categories = mysqli_query($conn, "SELECT * FROM category  ORDER BY name_category");

$where = [];

if (!empty($_GET['search'])) {
        $search  = mysqli_real_escape_string($conn, $_GET['search']);
        $where[] = "g.name_game LIKE '%$search%'";
}
if (!empty($_GET['platform'])) {
        $where[] = "g.id_platform = " . (int) $_GET['platform'];
}
if (!empty($_GET['developer'])) {
        $where[] = "g.id_developer = " . (int) $_GET['developer'];
}
if (!empty($_GET['category'])) {
        $where[] = "g.id_category = " . (int) $_GET['category'];
}


$where_clause = count($where) ? "WHERE " . implode(" AND ", $where) : "";

$result = mysqli_query($conn, "
    SELECT
        g.*,
        p.name_platform,
        d.name_developer,
        c.name_category
    FROM game g
    JOIN platform  p ON g.id_platform  = p.id_platform
    JOIN developer d ON g.id_developer = d.id_developer
    JOIN category  c ON g.id_category  = c.id_category
    $where_clause
    ORDER BY g.name_game
"); //kode huruf disana itu dari huruf depan tabel, misal g itu game, p itu platform, d itu developer, c itu category

/*
cara bacanya tuh
variabel result adalah hasil query yang sudah disambungin ke database dengan:

pilih seluruh variabel dalam tabel game, 
data name_platform dari tabel platform, 
data name_developer dari tabel developer,
data name_category dari tabel category

dengan nama_platform diambil dari tabel platform dimana id_platform dalam tabel game memiliki nilai yang sama dengan id_platfrom dalam tabel platfrom
dengan name_developer diambil dari tabel developer dimana id_developer dalam tabel game memiliki nilai yang sama dengan id_developer dalam tabel developer
dengan name_category diambil dari tabel category dimana id_category dalam tabel game memiliki nilai yang sama dengan id_category dalam tabel category

(contoh: dalam tabel game, id_game = 1 memiliki id_platform = 1, lalu kita pengen panggil nama dari dari platfrom 1 ini, ofc kita juga nyari id_platform = 1 di tabel platfrom buat tau namanya kan. dan ketemu lah nama platformnya yaitu PC. jadi  id_game = 1 menggunakan PC sebagai platformnya.)

dengan where cluse (fungsi search dan filter)

dan card game yang ditampilkan diurutkan berdasarkan alphabetic dari nama game
*/

?>

<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ROYBE - Game Inventory</title>

        <link rel="stylesheet" href="style.css">

        <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet" />
</head>

<body>
        <?php include 'header.php'; ?>
        <section class="inventory-section">
                <h1 class="inventory-title">Game Inventory</h1>
                <form method="GET" action="inventory.php" class="filter-group" style="margin: 20px 0;">

                        <input
                                type="text"
                                name="search"
                                placeholder="Search game..."
                                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

                        <select name="platform">
                                <option value="">All Platforms</option>
                                <?php while ($row = mysqli_fetch_assoc($platforms)): ?>
                                        <option value="<?= $row['id_platform'] ?>"
                                                <?= (isset($_GET['platform']) && $_GET['platform'] == $row['id_platform']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($row['name_platform']) ?>
                                        </option>
                                <?php endwhile; ?>
                        </select>

                        <select name="developer">
                                <option value="">All Developers</option>
                                <?php while ($row = mysqli_fetch_assoc($developers)): ?>
                                        <option value="<?= $row['id_developer'] ?>"
                                                <?= (isset($_GET['developer']) && $_GET['developer'] == $row['id_developer']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($row['name_developer']) ?>
                                        </option>
                                <?php endwhile; ?>
                        </select>

                        <select name="category">
                                <option value="">All Categories</option>
                                <?php while ($row = mysqli_fetch_assoc($categories)): ?>
                                        <option value="<?= $row['id_category'] ?>"
                                                <?= (isset($_GET['category']) && $_GET['category'] == $row['id_category']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($row['name_category']) ?>
                                        </option>
                                <?php endwhile; ?>
                        </select>

                        <button type="submit">Filter</button>

                        <?php if (!empty($_GET['search']) || !empty($_GET['platform']) || !empty($_GET['developer']) || !empty($_GET['category'])): ?>
                                <a href="inventory.php">Clear</a>
                        <?php endif; ?>

                </form>
                <a href="create_form.php" class="add-game-btn">
                        <i class="ri-add-line"></i>
                        Add Game
                </a>
                <div class="game-container">
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <div class="game-card">
                                        <img src="data:image/jpeg;base64,<?= base64_encode($row['image']) ?>">
                                        <h3 class="game-title">
                                                <?= $row['name_game'] ?>
                                        </h3>
                                        <div class="game-info">
                                                <p><span>Price:</span> $<?= $row['price'] ?></p>
                                                <p><span>Platform:</span> <?= $row['name_platform'] ?></p>
                                                <p><span>Developer:</span> <?= $row['name_developer'] ?></p>
                                                <p><span>Category:</span> <?= $row['name_category'] ?></p>
                                        </div>
                                        <div class="game-actions">
                                                <a href="update_form.php?id=<?= $row['id_game'] ?>" class="edit-btn">
                                                        Edit
                                                </a>
                                                <a href="delete.php?id=<?= $row['id_game'] ?>"
                                                        class="delete-btn"
                                                        onclick="return confirm('Are you sure you want to delete this game?')">
                                                        Delete
                                                </a>
                                        </div>
                                </div>
                        <?php endwhile; ?>
                </div>
        </section>
        <?php include 'footer.php'; ?>
</body>

</html>