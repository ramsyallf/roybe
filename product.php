<?php
session_start(); //session untuk user yang sudah login dimulai
include 'db.php'; //menyambungkan halaman product.php dengan database
$logged_in = isset($_SESSION['user']); 
$id_user   = $logged_in ? (int) $_SESSION['user'] : null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    if (!$logged_in) {
        header("Location: login.php"); //jika user belum login maka akan dialihkan ke halaman login jika menekan keranjang
        exit();
    }

    $id_game = (int) $_POST['id_game']; 

    //variabel check untuk logika if else, nilai check adalah jumlah barang dalam cart dengan nama yang sama dengan nama game yang baru saja di masukkan keranjang. 
    $check = mysqli_query($conn, "
        SELECT id_cart, quantity FROM cart
        WHERE id_user = $id_user AND id_game = $id_game
    ");

    if (mysqli_num_rows($check) > 0) {
        //jika game yang di add ke cart sudah ada maka kuantitasnya akan ditambah
        $row = mysqli_fetch_assoc($check);
        $new_qty = $row['quantity'] + 1;
        mysqli_query($conn, "
            UPDATE cart SET quantity = $new_qty
            WHERE id_user = $id_user AND id_game = $id_game
        ");
    } else {
        //jika game yang di add ke cart belum ada maka datanya masuk ke table cart sesuai dengan informasi user
        mysqli_query($conn, "
            INSERT INTO cart (id_user, id_game, quantity)
            VALUES ($id_user, $id_game, 1)
        ");
    }
// fungsi logika if else tadi untuk mencegah duplikasi, jika barangnya sebelumnya sudah ada di cart tinggal ditambahkan saja kuantitasnya.

//untuk search dan filtering
       $query_string = http_build_query(array_filter([
        'search'    => $_POST['search']    ?? '',
        'platform'  => $_POST['platform']  ?? '',
        'developer' => $_POST['developer'] ?? '',
        'category'  => $_POST['category']  ?? '',
    ]));

    header("Location: product.php" . ($query_string ? "?$query_string" : '')); //setelah melakukan filtering maka kembali ke halaman product.php
    exit();

}

//untuk query hasil fungsi filtering, diurutkan berdasarkan alphabet dari name_platform, name_developer, name_category
$platforms  = mysqli_query($conn, "SELECT * FROM platform  ORDER BY name_platform");
$developers = mysqli_query($conn, "SELECT * FROM developer ORDER BY name_developer");
$categories = mysqli_query($conn, "SELECT * FROM category  ORDER BY name_category"); 

//untuk menghitung ada berapa banyak barang dalam keranjang user
$cart_count = 0;
if ($logged_in) {
    $count_res  = mysqli_query($conn, "SELECT SUM(quantity) AS total FROM cart WHERE id_user = $id_user");
    $count_row  = mysqli_fetch_assoc($count_res);
    $cart_count = (int) $count_row['total'];
}

//untuk search dan filtering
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
        g.id_game,
        g.name_game,
        g.price,
        g.image,
        p.name_platform,
        d.name_developer,
        c.name_category
    FROM game g
    JOIN platform  p ON g.id_platform  = p.id_platform
    JOIN developer d ON g.id_developer = d.id_developer
    JOIN category  c ON g.id_category  = c.id_category
    $where_clause
    ORDER BY g.name_game
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROYBE - Your Gaming Site</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>

<section class="shop" id="product">


    <form method="GET" action="product.php" class="filter-group" style="margin: 20px 0;">
        <input
            type="text"
            name="search"
            placeholder="Search game..."
            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
        >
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
            <a href="product.php">Clear</a>
        <?php endif; ?>
    </form>
    <div class="product-content">
        <?php if (mysqli_num_rows($result) === 0): ?>
            <p>No games found.</p>
        <?php else: ?>
            <?php while ($game = mysqli_fetch_assoc($result)): ?>
                <div class="product-box">
                    <div class="img-box">
                        <img
                            src="data:image/jpeg;base64,<?= base64_encode($game['image']) ?>"
                            alt="<?= htmlspecialchars($game['name_game']) ?>"
                        >
                    </div>
                    <h2 class="product-title">
                        <?= htmlspecialchars($game['name_game']) ?>
                    </h2>
                    <div class="price-and-cart">
                        <span class="price">$<?= $game['price'] ?></span>
                        <form method="POST" action="product.php">
                            <input type="hidden" name="id_game"   value="<?= $game['id_game'] ?>">
                            <input type="hidden" name="search"    value="<?= htmlspecialchars($_GET['search']    ?? '') ?>">
                            <input type="hidden" name="platform"  value="<?= htmlspecialchars($_GET['platform']  ?? '') ?>">
                            <input type="hidden" name="developer" value="<?= htmlspecialchars($_GET['developer'] ?? '') ?>">
                            <input type="hidden" name="category"  value="<?= htmlspecialchars($_GET['category']  ?? '') ?>">
                            <button type="submit" name="add_to_cart" class="add-cart" title="Add to Cart" style="display: flex; align-items: center; justify-content: center; gap: 2px; padding: 0 10px; width: auto;">
                                <i class="ri-shopping-cart-2-line"></i>
                                <i class="ri-add-line" style="font-size: 14px; margin-left: -2px;"></i>
                            </button>
                        </form>
                    </div>
                    <div class="info-product">
                        <h5 class="category">Category: <?= htmlspecialchars($game['name_category']) ?></h5>
                        <h5 class="platform">Platform: <?= htmlspecialchars($game['name_platform']) ?></h5>
                        <h5 class="developer">By: <?= htmlspecialchars($game['name_developer']) ?></h5>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>
<?php include 'footer.php'; ?>
</body>
</html>