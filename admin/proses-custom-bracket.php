<?php
include '../core/config.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) { die("Akses ilegal!"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) { die("Token tidak valid!"); }
    
    $babak = $_POST['babak'];
    $slot = htmlspecialchars(trim($_POST['slot_name']), ENT_QUOTES, 'UTF-8');
    $tim_id = !empty($_POST['tim_id']) ? intval($_POST['tim_id']) : null;
    $score = intval($_POST['score']);
    
    // Cek apakah slot sudah ada
    $cek = $pdo->prepare("SELECT id FROM custom_bracket WHERE slot_name = ? AND babak = ?");
    $cek->execute([$slot, $babak]);
    
    if ($cek->fetch()) {
        $stmt = $pdo->prepare("UPDATE custom_bracket SET tim_id = ?, score = ? WHERE slot_name = ? AND babak = ?");
        $stmt->execute([$tim_id, $score, $slot, $babak]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO custom_bracket (slot_name, babak, tim_id, score) VALUES (?, ?, ?, ?)");
        $stmt->execute([$slot, $babak, $tim_id, $score]);
    }
    
    echo "<script>alert('Bagan Bracket Berhasil Di-update!'); window.location='index.php';</script>";
    exit();
}
?>