<?php
require_once __DIR__ . "/../../class/Database.php";

$db = new Database();

$id = $_GET["id"] ?? 0;
$artikel = $db->getArticleById($id);

if (!$artikel) {
    $db->close();
    die("Artikel tidak ditemukan.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"]);
    $isi = trim($_POST["isi"]);

    if ($judul !== "" && $isi !== "") {
        $berhasil = $db->updateArticle($id, $judul, $isi);
        $db->close();

        if ($berhasil) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        }

        die("Gagal mengubah artikel.");
    }

    echo "Judul dan isi artikel harus diisi.";
}
?>

<h2>Ubah Artikel</h2>

<form method="post">
    <label>Judul Artikel</label><br>
    <input type="text" name="judul"
        value="<?= htmlspecialchars($artikel['judul']); ?>" required>
    <br><br>

    <label>Isi Artikel</label><br>
    <textarea name="isi" required><?= htmlspecialchars($artikel['isi']); ?></textarea>
    <br><br>

    <button type="submit">Simpan Perubahan</button>
</form>

<?php $db->close(); ?>