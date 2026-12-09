<?php
require_once __DIR__ . "/../../class/Database.php";

$db = new Database();

$id = $_GET["id"] ?? 0;

if ($id > 0) {
    $berhasil = $db->deleteArticle($id);
    $db->close();

    if ($berhasil) {
        header("Location: /lab10_php_oop/artikel/index");
        exit;
    }

    die("Gagal menghapus artikel.");
}

$db->close();
die("ID artikel tidak valid.");
?>