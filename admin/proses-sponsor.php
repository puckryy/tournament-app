<?php
include '../core/config.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) { die("Akses ilegal!"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) { die("Token tidak valid!"); }
    
    // Aksi Baru: Meng-update URL YouTube dinamis
    if (isset($_POST['aksi']) && $_POST['aksi'] === 'update_youtube') {
        $url = filter_var($_POST['link_youtube'], FILTER_SANITIZE_URL);
        $stmt = $pdo->prepare("UPDATE site_config SET link_youtube = ? WHERE id = 1");
        $stmt->execute([$url]);
        echo "<script>alert('Link YouTube Streaming Berhasil Diubah!'); window.location='index.php';</script>";
        exit();
    }

    if (isset($_POST['aksi']) && $_POST['aksi'] === 'toggle_bracket') {
        $status = ($_POST['status_bracket'] === 'ON') ? 'ON' : 'OFF';
        $stmt = $pdo->prepare("UPDATE site_config SET status_bracket = ? WHERE id = 1");
        $stmt->execute([$status]);
        echo "<script>alert('Status Bracket Berhasil Diubah!'); window.location='index.php';</script>";
        exit();
    }
    
    if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah_sponsor') {
        $nama = htmlspecialchars(trim($_POST['nama_sponsor']), ENT_QUOTES, 'UTF-8');
        $file = $_FILES['logo_sponsor'];
        if (!empty($file['name'])) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $nama_file = 'sponsor_' . time() . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], "../assets/uploads/" . $nama_file)) {
                $stmt = $pdo->prepare("INSERT INTO sponsor (nama_sponsor, logo_sponsor) VALUES (?, ?)");
                $stmt->execute([$nama, $nama_file]);
            }
        }
        echo "<script>window.location='index.php';</script>";
        exit();
    }
}

if (isset($_GET['hapus_sponsor'])) {
    $id = intval($_GET['hapus_sponsor']);
    $st = $pdo->prepare("SELECT logo_sponsor FROM sponsor WHERE id = ?"); $st->execute([$id]);
    $d = $st->fetch();
    if($d) {
        if (file_exists("../assets/uploads/" . $d['logo_sponsor'])) { unlink("../assets/uploads/" . $d['logo_sponsor']); }
        $stmt = $pdo->prepare("DELETE FROM sponsor WHERE id = ?"); $stmt->execute([$id]);
    }
    echo "<script>window.location='index.php';</script>";
    exit();
}
?>