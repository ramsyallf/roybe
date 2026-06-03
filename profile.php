<?php
session_start(); //session dimulai
include 'db.php'; //menyambungkan halaman profile.php dengan database 
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");  //jika user menekan tombol logout maka hapus session, kembali ke halaman login
    exit();
}
if (!isset($_SESSION['user'])) {
    header("Location: login.php"); //jika user belum login maka dialihkan ke halaman login
    exit();
}
$id_user = (int) $_SESSION['user']; //mengambil id_user dari user yang login
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = $id_user"); //menyambungkan id user tadi dengan database users
$user  = mysqli_fetch_assoc($query);
if (!$user) {
    session_destroy();
    header("Location: login.php"); //jika id user tadi tidak ditemukan di database
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') { //intinya ini buat updating data di profile
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $country  = mysqli_real_escape_string($conn, $_POST['country']);
    $age      = (int) $_POST['age'];
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    if (!empty($_FILES['profile_pict']['tmp_name'])) {
        $image = addslashes(file_get_contents($_FILES['profile_pict']['tmp_name']));
        mysqli_query($conn, "
            UPDATE users SET
                name         = '$name',
                country      = '$country',
                age          = $age,
                password     = '$password',
                profile_pict = '$image'
            WHERE id_user = $id_user
        ");
    } else {
        mysqli_query($conn, "
            UPDATE users SET
                name     = '$name',
                country  = '$country',
                age      = $age,
                password = '$password'
            WHERE id_user = $id_user
        ");
    }
    header("Location: profile.php"); //kembali ke halaman profile.php setelah mengedit data profile
    exit();
}

//section owned game
$owned_where = ["og.id_user = $id_user"];

//untuk fungsi search
if (!empty($_GET['owned_search'])) {
    $s = mysqli_real_escape_string($conn, $_GET['owned_search']);
    $owned_where[] = "g.name_game LIKE '%$s%'";
}

//untuk fungsi filtering platform
if (!empty($_GET['owned_platform'])) {
    $owned_where[] = "p.id_platform = " . (int) $_GET['owned_platform'];
}

//untuk fungsi filtering developer
if (!empty($_GET['owned_developer'])) {
    $owned_where[] = "d.id_developer = " . (int) $_GET['owned_developer'];
}

//untuk fungsi filtering category
if (!empty($_GET['owned_category'])) {
    $owned_where[] = "c.id_category = " . (int) $_GET['owned_category'];
}

$owned_clause = "WHERE " . implode(" AND ", $owned_where);

$owned_result = mysqli_query($conn, "
    SELECT
        g.id_game,
        g.name_game,
        g.image,
        p.name_platform,
        d.name_developer,
        c.name_category
    FROM owned_game og
    JOIN game      g ON og.id_game      = g.id_game
    JOIN platform  p ON g.id_platform   = p.id_platform
    JOIN developer d ON g.id_developer  = d.id_developer
    JOIN category  c ON g.id_category   = c.id_category
    $owned_clause
    ORDER BY g.name_game
");

//section purchase log
$log_where = ["pl.id_user = $id_user"];

//untuk fungsi search
if (!empty($_GET['log_search'])) {
    $s = mysqli_real_escape_string($conn, $_GET['log_search']);
    $log_where[] = "g.name_game LIKE '%$s%'";
}

//untuk fungsi filtering platform
if (!empty($_GET['log_platform'])) {
    $log_where[] = "p.id_platform = " . (int) $_GET['log_platform'];
}

//untuk fungsi filtering developer
if (!empty($_GET['log_developer'])) {
    $log_where[] = "d.id_developer = " . (int) $_GET['log_developer'];
}

//untuk fungsi filtering category
if (!empty($_GET['log_category'])) {
    $log_where[] = "c.id_category = " . (int) $_GET['log_category'];
}

$log_clause = "WHERE " . implode(" AND ", $log_where);

$log_result = mysqli_query($conn, "
    SELECT
        g.name_game,
        g.price,
        p.name_platform,
        d.name_developer,
        c.name_category,
        pl.purchase_date
    FROM purchase_log pl
    JOIN game      g ON pl.id_game     = g.id_game
    JOIN platform  p ON g.id_platform  = p.id_platform
    JOIN developer d ON g.id_developer = d.id_developer
    JOIN category  c ON g.id_category   = c.id_category
    $log_clause
    ORDER BY pl.purchase_date DESC
");

//untuk drop down filter 
$platforms  = mysqli_query($conn, "SELECT * FROM platform  ORDER BY name_platform");
$developers = mysqli_query($conn, "SELECT * FROM developer ORDER BY name_developer");
$categories = mysqli_query($conn, "SELECT * FROM category  ORDER BY name_category");
$platform_list  = mysqli_fetch_all($platforms,  MYSQLI_ASSOC);
$developer_list = mysqli_fetch_all($developers, MYSQLI_ASSOC);
$category_list  = mysqli_fetch_all($categories, MYSQLI_ASSOC);
function filter_select($name, $label, $items, $id_key, $name_key)
{
    $current = $_GET[$name] ?? '';

    echo "<select name=\"$name\">";
    echo "<option value=\"\">$label</option>";

    foreach ($items as $row) {
        $sel = ($current == $row[$id_key]) ? 'selected' : '';
        echo "<option value=\"{$row[$id_key]}\" $sel>"
            . htmlspecialchars($row[$name_key]) .
            "</option>";
    }
    echo "</select>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROYBE - Profile</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>
    <?php include 'header.php'; ?>
    <main>
        <section class="profile-section">
            <form method="POST" enctype="multipart/form-data">
                <div class="profile-header">
                    <div class="profile-left">
                        <div class="profile-picture-wrapper">
                            <?php if (!empty($user['profile_pict'])): ?>
                                <img src="data:image/jpeg;base64,<?= base64_encode($user['profile_pict']) ?>" class="profile-image">
                            <?php else: ?>
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['name']) ?>&size=200&background=7e22ce&color=fff&bold=true" class="profile-image">
                            <?php endif; ?>
                            <label class="edit-picture-btn" title="Change Photo">
                                <i class="ri-camera-line"></i>
                                <input type="file" name="profile_pict" accept="image/*" hidden>
                            </label>
                        </div>
                        <div class="profile-info">
                            <div class="profile-fields-grid">
                                <div class="profile-field">
                                    <label>Name</label>
                                    <div class="field-row">
                                        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>">
                                    </div>
                                </div>
                                <div class="profile-field">
                                    <label>Country</label>
                                    <div class="field-row">
                                        <input type="text" name="country" value="<?= htmlspecialchars($user['country']) ?>">
                                    </div>
                                </div>
                                <div class="profile-field">
                                    <label>Age</label>
                                    <div class="field-row">
                                        <input type="number" name="age" value="<?= (int) $user['age'] ?>">
                                    </div>
                                </div>
                                <div class="profile-field">
                                    <label>Password</label>
                                    <div class="field-row password-row">
                                        <input type="password" name="password" value="<?= htmlspecialchars($user['password']) ?>" id="password-field">
                                        <button type="button" class="show-password-btn" onclick="togglePassword()">
                                            <i class="ri-eye-line" id="eye-icon"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="profile-actions" style="justify-content: flex-end;">
                                <button type="submit" class="change-btn">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="profile-block">
                <div class="block-top">
                    <h2>Owned Games</h2>
                    <form method="GET" class="filter-group">
                        <?php
                        // Preserve purchase log filters when submitting owned games filter
                        $log_params = ['log_search','log_platform','log_developer','log_category'];
                        foreach ($log_params as $lp) {
                            $val = htmlspecialchars($_GET[$lp] ?? '');
                            echo "<input type='hidden' name='$lp' value='$val'>";
                        }
                        ?>
                        <input type="text" name="owned_search" placeholder="Search game..." value="<?= htmlspecialchars($_GET['owned_search'] ?? '') ?>">
                        <?php filter_select('owned_platform',  'All Platforms',  $platform_list,  'id_platform',  'name_platform'); ?>
                        <?php filter_select('owned_developer', 'All Developers', $developer_list, 'id_developer', 'name_developer'); ?>
                        <?php filter_select('owned_category',  'All Categories', $category_list,  'id_category',  'name_category'); ?>
                        <button type="submit">Filter</button>
                        <button type="button" class="clear-btn" onclick="
                            this.form.owned_search.value='';
                            this.form.owned_platform.value='';
                            this.form.owned_developer.value='';
                            this.form.owned_category.value='';
                            this.form.submit();
                        ">Clear</button>
                    </form>
                </div>
                <div class="owned-games-container">
                    <?php if (mysqli_num_rows($owned_result) === 0): ?>
                        <p>No owned games found.</p>
                    <?php else: ?>
                        <?php while ($og = mysqli_fetch_assoc($owned_result)): ?>
                            <div class="owned-game-card">
                                <img src="data:image/jpeg;base64,<?= base64_encode($og['image']) ?>" alt="<?= htmlspecialchars($og['name_game']) ?>">
                                <h3><?= htmlspecialchars($og['name_game']) ?></h3>
                                <div class="owned-game-meta">
                                    <span class="og-tag og-cat"><?= htmlspecialchars($og['name_category']) ?></span>
                                    <span class="og-tag og-pl"><?= htmlspecialchars($og['name_platform']) ?></span>
                                    <span class="og-tag og-dev">By <?= htmlspecialchars($og['name_developer']) ?></span>
                                </div>
                                <button class="play-btn" type="button">
                                    <i class="ri-play-fill"></i> Play
                                </button>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="profile-block">
                <div class="block-top">
                    <h2>Purchase Log</h2>
                    <form method="GET" class="filter-group">
                        <?php
                        // Preserve owned games filters when submitting purchase log filter
                        $owned_params = ['owned_search','owned_platform','owned_developer','owned_category'];
                        foreach ($owned_params as $op) {
                            $val = htmlspecialchars($_GET[$op] ?? '');
                            echo "<input type='hidden' name='$op' value='$val'>";
                        }
                        ?>
                        <input type="text" name="log_search" placeholder="Search purchase..." value="<?= htmlspecialchars($_GET['log_search'] ?? '') ?>">
                        <?php filter_select('log_platform',  'All Platforms',  $platform_list,  'id_platform',  'name_platform'); ?>
                        <?php filter_select('log_developer', 'All Developers', $developer_list, 'id_developer', 'name_developer'); ?>
                        <?php filter_select('log_category',  'All Categories', $category_list,  'id_category',  'name_category'); ?>
                        <button type="submit">Filter</button>
                        <button type="button" class="clear-btn" onclick="
                            this.form.log_search.value='';
                            this.form.log_platform.value='';
                            this.form.log_developer.value='';
                            this.form.log_category.value='';
                            this.form.submit();
                        ">Clear</button>
                    </form>
                </div>
                <div class="purchase-table">
                    <div class="purchase-row purchase-head">
                        <span>Name</span>
                        <span>Price</span>
                        <span>Date</span>
                        <span>Platform</span>
                        <span>Developer</span>
                        <span>Category</span>
                    </div>
                    <?php if (mysqli_num_rows($log_result) === 0): ?>
                        <p>No purchase records found.</p>
                    <?php else: ?>
                        <?php while ($log = mysqli_fetch_assoc($log_result)): ?>
                            <div class="purchase-row">
                                <span><?= htmlspecialchars($log['name_game']) ?></span>
                                <span>$<?= $log['price'] ?></span>
                                <span><?= date('Y-m-d', strtotime($log['purchase_date'])) ?></span>
                                <span><?= htmlspecialchars($log['name_platform']) ?></span>
                                <span><?= htmlspecialchars($log['name_developer']) ?></span>
                                <span><?= htmlspecialchars($log['name_category']) ?></span>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>
    <script>
        function togglePassword() {
            const field = document.getElementById('password-field');
            const icon = document.getElementById('eye-icon');
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.replace('ri-eye-line', 'ri-eye-off-line');
            } else {
                field.type = 'password';
                icon.classList.replace('ri-eye-off-line', 'ri-eye-line');
            }
        }
    </script>
</body>

</html>