<?php
include 'db.php'; //menyambungkan halaman delete.php dengan database

$id = $_GET['id']; //menyimpan id game tersebut dalam variabel id 

mysqli_query($conn, "DELETE FROM game WHERE id_game = $id"); //penghapusan satu baris data dalam table game dengan id terkait

header("Location: inventory.php"); //setelah melakukan penghapusan maka website akan membuka halaman inventory.php
?>