<?php
include '../core/config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die("Akses ilegal!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Token keamanan tidak valid!");
    }

    $aksi = $_POST['aksi'];

    if ($aksi === 'tambah') {
        $angka_day = intval($_POST['angka_day']);
        $nama_day = "DAY " . $angka_day;
        $tanggal = $_POST['tanggal'];
        
        $stmt = $pdo->prepare("INSERT INTO day (nama_day, tanggal) VALUES (?, ?)");
        $stmt->execute([$nama_day, $tanggal]);
        echo "<script>alert('Day Berhasil Ditambahkan!'); window.location='index.php';</script>";
        exit();
    }

    if ($aksi === 'edit') {
        $day_id = intval($_POST['day_id']);
        $angka_day = intval($_POST['angka_day']);
        $nama_day = "DAY " . $angka_day;
        $tanggal = $_POST['tanggal'];

        $stmt = $pdo->prepare("UPDATE day SET nama_day = ?, tanggal = ? WHERE id = ?");
        $stmt->execute([$nama_day, $tanggal, $day_id]);
        echo "<script>alert('Day Berhasil Diperbarui!'); window.location='index.php';</script>";
        exit();
    }

    if ($aksi === 'hapus_day') {
        $id = intval($_POST['id']);
        $stmt = $pdo->prepare("DELETE FROM day WHERE id = ?");
        $stmt->execute([$id]);
        echo "<script>alert('Day Berhasil Dihapus!'); window.location='index.php';</script>";
        exit();
    }
}
?>