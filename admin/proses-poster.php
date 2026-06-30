<?php
include '../core/config.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) { die("Akses ilegal!"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) { die("Token tidak valid!"); }
    
    if ($_POST['aksi'] === 'tambah') {
        $file_gambar = $_FILES['gambar_poster'];
        $ext = strtolower(pathinfo($file_gambar['name'], PATHINFO_EXTENSION));
        $nama_file_baru = 'poster_' . time() . '_' . uniqid() . '.' . $ext;
        
        $target_folder = "../assets/uploads/";
        if (!file_exists($target_folder)) {
            mkdir($target_folder, 0777, true);
        }
        
        $target_dir = $target_folder . $nama_file_baru;

        if (move_uploaded_file($file_gambar['tmp_name'], $target_dir)) {
            $stmt = $pdo->prepare("INSERT INTO poster (gambar_poster) VALUES (?)");
            $stmt->execute([$nama_file_baru]);
            echo "<script>alert('Poster Berhasil Ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal memindahkan file! Cek izin folder assets Anda.'); window.location='index.php';</script>";
        }
    }

    if ($_POST['aksi'] === 'hapus') {
        $id = intval($_POST['id']);
        $stmt = $pdo->prepare("SELECT gambar_poster FROM poster WHERE id = ?");
        $stmt->execute([$id]);
        $p = $stmt->fetch();
        if ($p) {
            if (file_exists("../assets/uploads/" . $p['gambar_poster'])) { 
                unlink("../assets/uploads/" . $p['gambar_poster']); 
            }
            $stmtD = $pdo->prepare("DELETE FROM poster WHERE id = ?");
            $stmtD->execute([$id]);
        }
        echo "<script>alert('Poster Berhasil Dihapus!'); window.location='index.php';</script>";
    }
    exit();
}
?>