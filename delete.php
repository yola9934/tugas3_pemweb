<?php
require 'confiq.php';

if (!isset($_GET['id'])) {
    header('location: index.php');
    exit;
}


$id = (int) $_GET['id'];

$stmt = $koneksi->prepare("DELETE FROM mahasiswa WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();

header('Location: index.php');
exit;
?>