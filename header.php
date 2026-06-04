<?php
// Header harus bisa membaca jumlah item cart dari session + DB
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_header_cart_count = 0;
if (isset($_SESSION['user'])) {
    // Gunakan koneksi $conn jika sudah ada, kalau tidak buat baru
    if (!isset($conn)) {
        include_once __DIR__ . '/db.php';
    }
    $_header_id_user = (int) $_SESSION['user'];
    $_header_res = mysqli_query($conn,
        "SELECT SUM(quantity) AS total FROM cart WHERE id_user = $_header_id_user"
    );
    if ($_header_res) {
        $_header_row = mysqli_fetch_assoc($_header_res);
        $_header_cart_count = (int) $_header_row['total'];
    }
}
?>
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
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🎮</text></svg>">
</head>

<body>
    <header>
        <a href="index.php" class="logo">ROYBE</a>
        <nav class="navbar">
            <a href="index.php">Home</a>
            <a href="product.php">Product</a>
            <a href="inventory.php">Publish Game</a>
        </nav>
        <div class="header-actions">
            <a href="checkout.php" id="cart-icon">
                <i class="ri-shopping-bag-line"></i>
                <?php if ($_header_cart_count > 0): ?>
                <span class="cart-item-count"><?= $_header_cart_count ?></span>
                <?php endif; ?>
            </a>
            <?php if (isset($_SESSION['user'])): ?>
                <div class="profile-dropdown">
                    <button class="profile-btn" id="profileBtn">
                        <i class="ri-user-3-line"></i>
                    </button>
                    <div class="dropdown-menu" id="profileDropdown">
                        <a href="profile.php"><i class="ri-user-settings-line"></i> Profile</a>
                        <a href="profile.php?logout=true" class="logout-link"><i class="ri-logout-box-r-line"></i> Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="auth-btn login-btn">Login</a>
            <?php endif; ?>
        </div>
    </header>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const profileBtn = document.getElementById('profileBtn');
            const profileDropdown = document.getElementById('profileDropdown');
            
            if(profileBtn && profileDropdown) {
                profileBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    profileDropdown.classList.toggle('active');
                });
                
                document.addEventListener('click', function(e) {
                    if(!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                        profileDropdown.classList.remove('active');
                    }
                });
            }
        });
    </script>
</body>

</html>