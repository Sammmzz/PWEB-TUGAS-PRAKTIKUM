<?php

require_once '../controller/Buku.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: ../index.php');
    exit;
}

$buku = new Buku();
$buku->delete($id);

header('Location: ../index.php?pesan=hapus');
exit;