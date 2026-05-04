<?php
require_once '../../config/database.php';

$id = (int)$_GET['id'];

// ambil foto
$stmt = $conn->prepare("SELECT foto FROM anggota WHERE id_anggota=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if ($data && $data['foto']) {
    unlink("uploads/".$data['foto']);
}

// hapus
$stmt = $conn->prepare("DELETE FROM anggota WHERE id_anggota=?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: index.php?success=Data dihapus");
?>