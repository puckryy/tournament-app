<?php
include '../core/config.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) { die("Akses ilegal!"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) { die("Token kedaluwarsa!"); }

    $aksi = $_POST['aksi'] ?? 'tambah';
    $tim_id = intval($_POST['tim_id']);
    $nama_player = htmlspecialchars(trim($_POST['nama_player']), ENT_QUOTES, 'UTF-8');
    $role_player = $_POST['role_player'];

    if ($aksi === 'edit_player') {
        $p_id = intval($_POST['player_id']);
        
        if (!empty($_FILES['foto_player']['name'])) {
            $file_foto = $_FILES['foto_player'];
            $ext = strtolower(pathinfo($file_foto['name'], PATHINFO_EXTENSION));
            $nama_foto_baru = time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($file_foto['tmp_name'], "../assets/uploads/" . $nama_foto_baru);
            
            $stmt = $pdo->prepare("UPDATE player SET tim_id = ?, nama_player = ?, role_player = ?, foto_player = ? WHERE id = ?");
            $stmt->execute([$tim_id, $nama_player, $role_player, $nama_foto_baru, $p_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE player SET tim_id = ?, nama_player = ?, role_player = ? WHERE id = ?");
            $stmt->execute([$tim_id, $nama_player, $role_player, $p_id]);
        }
        echo "<script>alert('Data Roster Berhasil Diperbarui!'); window.location='index.php';</script>";
        exit();
    }

    // Aksi Tambah Baru
    $file_foto = $_FILES['foto_player'];
    $ext = strtolower(pathinfo($file_foto['name'], PATHINFO_EXTENSION));
    $nama_foto_baru = time() . '_' . uniqid() . '.' . $ext;
    
    if (move_uploaded_file($file_foto['tmp_name'], "../assets/uploads/" . $nama_foto_baru)) {
        $stmt = $pdo->prepare("INSERT INTO player (tim_id, nama_player, role_player, foto_player) VALUES (?, ?, ?, ?)");
        $stmt->execute([$tim_id, $nama_player, $role_player, $nama_foto_baru]);
        echo "<script>alert('Roster Berhasil Ditambahkan!'); window.location='index.php';</script>";
    }
}
?>