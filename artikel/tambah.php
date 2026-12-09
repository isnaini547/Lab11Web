
<?php
require_once __DIR__ . "/../../class/Database.php";
require_once __DIR__ . "/../../class/Form.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul !== "" && $isi !== "") {
        $db = new Database();
        $berhasil = $db->insertArticle($judul, $isi);
        $db->close();

        if ($berhasil) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        }

        $pesan = "Gagal menyimpan artikel.";
    } else {
        $pesan = "Judul dan isi artikel harus diisi.";
    }
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel");
$form->addField("isi", "Isi Artikel", "textarea");
?>

<h2>Tambah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan); ?></p>
<?php endif; ?>

<?php $form->displayForm(); ?>
