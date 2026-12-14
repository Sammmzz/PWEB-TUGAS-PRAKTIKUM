<?php
require_once 'controller/Buku.php';

$buku = new Buku();
$dataBuku = $buku->getAll();

// Pesan notifikasi
$pesan = $_GET['pesan'] ?? '';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<section>
    <div class="list-buku">

        <h2>Daftar Buku Perpustakaan</h2>

        <a href="crud/form.php" class="btn-tambah">
            + Tambah Buku
        </a>

        <a href="auth/login.php" class="btn-login">
            Login
        </a>

        <?php if ($pesan === 'tambah'): ?>
            <p class="pesan">Buku berhasil ditambahkan!</p>
        <?php elseif ($pesan === 'edit'): ?>
            <p class="pesan">Buku berhasil diperbarui!</p>
        <?php elseif ($pesan === 'hapus'): ?>
            <p class="pesan">Buku berhasil dihapus!</p>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Edisi</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($dataBuku && $dataBuku->num_rows > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($row = $dataBuku->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($row['judul_buku']) ?></td>
                            <td><?= e($row['penulis']) ?></td>
                            <td><?= e($row['penerbit']) ?></td>
                            <td><?= e($row['edisi']) ?></td>
                            <td><?= e($row['stok']) ?></td>
                            <td>
                                <a href="crud/form.php?id=<?= e($row['id_buku']) ?>"
                                   class="btn-edit">Edit</a>

                                <form action="crud/delete.php" method="POST"
                                      class="form-hapus"
                                      onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                    <input type="hidden" name="id"
                                           value="<?= e($row['id_buku']) ?>">

                                    <button type="submit" class="btn-hapus">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7">Belum ada data buku.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
</section>

</body>
</html>