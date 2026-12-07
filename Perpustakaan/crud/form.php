<?php

require_once '../controller/Buku.php';

$buku = new Buku();

$id = $_GET['id'] ?? null;
$data = null;
$error = '';

if ($id !== null) {
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if ($id === false || $id < 1) {
        die("ID buku tidak valid.");
    }

    $data = $buku->getById($id);

    if (!$data) {
        die("Data buku tidak ditemukan.");
    }
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul = trim($_POST['judul_buku'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $penerbit = trim($_POST['penerbit'] ?? '');
    $edisi = trim($_POST['edisi'] ?? '');
    $stok = filter_var($_POST['stok'] ?? null, FILTER_VALIDATE_INT);

    if ($judul === '' || $penulis === '' || $penerbit === '') {
        $error = "Judul, penulis, dan penerbit wajib diisi.";
    } elseif ($stok === false || $stok < 0) {
        $error = "Stok harus berupa angka bulat dan tidak boleh negatif.";
    } else {

        if ($id !== null) {
            $hasil = $buku->update(
                $id, $judul, $penulis, $penerbit, $edisi, $stok
            );
            $pesan = 'edit';
        } else {
            $hasil = $buku->insert(
                $judul, $penulis, $penerbit, $edisi, $stok
            );
            $pesan = 'tambah';
        }

        if ($hasil) {
            header("Location: ../index.php?pesan=$pesan");
            exit;
        }

        $error = "Gagal menyimpan data buku.";
    }

    // Menjaga nilai input jika validasi gagal
    $data = [
        'judul_buku' => $judul,
        'penulis' => $penulis,
        'penerbit' => $penerbit,
        'edisi' => $edisi,
        'stok' => $_POST['stok'] ?? ''
    ];
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$judulHalaman = $id !== null ? 'Edit Buku' : 'Tambah Buku';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman) ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<section>
    <div class="form-buku">

        <h2><?= e($judulHalaman) ?></h2>

        <?php if ($error !== ''): ?>
            <p class="pesan-error"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="POST">

            <label>Judul Buku</label>
            <input type="text" name="judul_buku"
                   value="<?= e($data['judul_buku'] ?? '') ?>" required>

            <label>Penulis</label>
            <input type="text" name="penulis"
                   value="<?= e($data['penulis'] ?? '') ?>" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit"
                   value="<?= e($data['penerbit'] ?? '') ?>" required>

            <label>Edisi</label>
            <input type="text" name="edisi"
                   value="<?= e($data['edisi'] ?? '') ?>">

            <label>Stok</label>
            <input type="number" name="stok" min="0"
                   value="<?= e($data['stok'] ?? 0) ?>" required>

            <div class="aksi-form">
                <button type="submit" class="btn-simpan">
                    Simpan
                </button>

                <a href="../index.php" class="btn-kembali">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</section>

</body>
</html>