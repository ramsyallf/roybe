<?php
session_start();
include 'db.php'; //menyambungkan halaman checkout.php dengan database

if (!isset($_SESSION['user'])) {
    header("Location: login.php"); //jika user belum login maka dialihkan pada login.php
    exit();
}
$id_user = (int) $_SESSION['user'];

//jika ditekan tombol delete product pada keranjang
if (isset($_POST['remove_cart'])) {
    $id_cart = (int) $_POST['id_cart'];
    mysqli_query($conn, "
        DELETE FROM cart
        WHERE id_cart = $id_cart
        AND id_user = $id_user
    ");
    header("Location: checkout.php");
    exit();
}

//jika update kuantitas item
if (isset($_POST['update_qty'])) {
    $id_cart = (int) $_POST['id_cart'];
    $action = $_POST['update_qty']; // 'increase' or 'decrease'
    
    if ($action === 'increase') {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE id_cart = $id_cart AND id_user = $id_user");
    } elseif ($action === 'decrease') {
        mysqli_query($conn, "UPDATE cart SET quantity = GREATEST(1, quantity - 1) WHERE id_cart = $id_cart AND id_user = $id_user");
    }
    header("Location: checkout.php");
    exit();
}

//jika ditekan tombol checkout
if (isset($_POST['checkout'])) {
    $check = mysqli_query($conn, "
        SELECT * FROM cart WHERE id_user = $id_user
    ");
    if (mysqli_num_rows($check) == 0) {
        echo "<script>alert('Your cart is empty!'); window.location='product.php';</script>";
        exit(); //jika keranjang kosong
    }
    while ($game = mysqli_fetch_assoc($check)) {
        $id_game = (int) $game['id_game'];
        //jika sudah di check out maka akan masuk ke table owned_game
        mysqli_query($conn, "
            INSERT IGNORE INTO owned_game (id_user, id_game)
            VALUES ($id_user, $id_game)
        ");
        //jika sudah di checkout maka akan masuk ke table purchase_log
        mysqli_query($conn, "
            INSERT INTO purchase_log (id_user, id_game)
            VALUES ($id_user, $id_game)
        ");
    }

    //karena sudah dicheckout maka game tersebut dihapus dari table cart dan juga tampilan website checkout.php
    mysqli_query($conn, "
        DELETE FROM cart WHERE id_user = $id_user
    ");

    echo "<script>alert('Checkout successful!'); window.location='profile.php';</script>";
    exit(); //notif jika checkout berhasil
}

$query = mysqli_query($conn, "
    SELECT
        cart.id_cart,
        cart.quantity,
        game.id_game,
        game.name_game,
        game.price,
        game.image,
        platform.name_platform,
        developer.name_developer,
        category.name_category
    FROM cart
    JOIN game ON cart.id_game = game.id_game
    JOIN platform ON game.id_platform = platform.id_platform
    JOIN developer ON game.id_developer = developer.id_developer
    JOIN category ON game.id_category = category.id_category
    WHERE cart.id_user = $id_user
");

//menghitung total jumlah game yang akan dicheckout
$games = [];
while ($row = mysqli_fetch_assoc($query)) {
    $games[] = $row;
}

//menghitung total harga yang akan dicheckout
$total = 0;
foreach ($games as $game) {
    $total += $game['price'] * $game['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ROYBE - Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="checkout-section">
    <div class="checkout-container">

        <h1>Your Checkout</h1>

        <?php if (empty($games)): ?>

            <p class="empty-cart">Your cart is empty. Go grab some games.</p>
            <a href="product.php">Browse Games</a>

        <?php else: ?>

            <div class="checkout-list">

                <?php foreach ($games as $game): ?>

                    <div class="checkout-card">

                        <img
                            src="data:image/jpeg;base64,<?= base64_encode($game['image']) ?>"
                            alt="<?= htmlspecialchars($game['name_game']) ?>"
                        >

                        <div class="checkout-info">
                            <h2><?= htmlspecialchars($game['name_game']) ?></h2>
                            
                            <div class="owned-game-meta" style="margin: 8px 0 12px;">
                                <span class="og-tag og-cat"><?= htmlspecialchars($game['name_category']) ?></span>
                                <span class="og-tag og-pl"><?= htmlspecialchars($game['name_platform']) ?></span>
                                <span class="og-tag og-dev">By <?= htmlspecialchars($game['name_developer']) ?></span>
                            </div>

                            <div class="checkout-meta-details">
                                <form method="POST" class="cart-quantity">
                                    <input type="hidden" name="id_cart" value="<?= $game['id_cart'] ?>">
                                    <button type="submit" name="update_qty" value="decrease">-</button>
                                    <span class="number"><?= $game['quantity'] ?></span>
                                    <button type="submit" name="update_qty" value="increase">+</button>
                                </form>
                            </div>

                            <form method="POST" style="margin-top:10px;">
                                <input type="hidden" name="id_cart" value="<?= $game['id_cart'] ?>">
                                <button type="submit" name="remove_cart" class="remove-btn">
                                    Remove
                                </button>
                            </form>

                        </div>

                        <div class="checkout-price">
                            $<?= $game['price'] * $game['quantity'] ?>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="checkout-total">
                <h2>Total: $<?= $total ?></h2>

                <form method="POST">
                    <button type="submit" name="checkout" class="checkout-btn">
                        Confirm Purchase
                    </button>
                </form>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>