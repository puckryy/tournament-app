<?php
include '../core/config.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) { die("Akses ilegal!"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) { die("Token tidak valid!"); }
    
    if (isset($_POST['aksi'])) {
        $aksi = $_POST['aksi'];

        if ($aksi === 'edit_tim' || $aksi === 'tambah') {
            $nama = htmlspecialchars(trim($_POST['nama_tim']), ENT_QUOTES, 'UTF-8');
            $tren = $_POST['status_tren'] ?? '=';

            if ($aksi === 'edit_tim') {
                $id = intval($_POST['tim_id']);
                if (!empty($_FILES['logo_tim']['name'])) {
                    $file = $_FILES['logo_tim'];
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $nama_file = 'logo_' . time() . '.' . $ext;
                    move_uploaded_file($file['tmp_name'], "../assets/uploads/" . $nama_file);
                    
                    $stmt = $pdo->prepare("UPDATE tim SET nama_tim = ?, logo_tim = ?, status_tren = ? WHERE id = ?");
                    $stmt->execute([$nama, $nama_file, $tren, $id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE tim SET nama_tim = ?, status_tren = ? WHERE id = ?");
                    $stmt->execute([$nama, $tren, $id]);
                }
            } else {
                $nama_file = 'default_logo.png';
                if (!empty($_FILES['logo_tim']['name'])) {
                    $file = $_FILES['logo_tim'];
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $nama_file = 'logo_' . time() . '.' . $ext;
                    move_uploaded_file($file['tmp_name'], "../assets/uploads/" . $nama_file);
                }
                $stmt = $pdo->prepare("INSERT INTO tim (nama_tim, logo_tim, status_tren) VALUES (?, ?, ?)");
                $stmt->execute([$nama, $nama_file, $tren]);
            }
        }

        if ($aksi === 'hapus_tim') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM tim WHERE id = ?");
            $stmt->execute([$id]);
        }

        if ($aksi === 'hapus_player') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM player WHERE id = ?");
            $stmt->execute([$id]);
        }
    }
    header('Location: index.php');
    exit();
}
?>