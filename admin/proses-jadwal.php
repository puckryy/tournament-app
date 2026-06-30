<?php
include '../core/config.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) { die("Akses ilegal!"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) { die("Token tidak valid!"); }
    
    if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
        $day_id = intval($_POST['day_id']);
        $nomor_match = intval($_POST['nomor_match']);
        $t1 = intval($_POST['tim_1']);
        $t2 = intval($_POST['tim_2']);
        $link_live = !empty($_POST['link_live']) ? filter_var($_POST['link_live'], FILTER_SANITIZE_URL) : null;
        
        $stmt_day = $pdo->prepare("SELECT tanggal FROM day WHERE id = ?");
        $stmt_day->execute([$day_id]);
        $day_data = $stmt_day->fetch();
        $tanggal_parent = $day_data['tanggal'] ?? date('Y-m-d');
        
        $jam_input = trim($_POST['jam_tanding_24h']); 
        $waktu_final = $tanggal_parent . ' ' . $jam_input . ':00';
        
        if($t1 === $t2) { echo "<script>alert('Tim tidak boleh sama!'); window.location='index.php';</script>"; exit(); }
        
        $getSC = $pdo->query("SELECT link_youtube FROM site_config WHERE id = 1")->fetch();
        $fallback_url = $getSC['link_youtube'] ?? 'https://www.youtube.com/@Pukryy';
        
        $stmt = $pdo->prepare("INSERT INTO jadwal (day_id, nomor_match, tim_1_id, tim_2_id, waktu_tanding, score_tim_1, score_tim_2, status, link_live, link_stream_fallback) VALUES (?, ?, ?, ?, ?, 0, 0, 'mendatang', ?, ?)");
        $stmt->execute([$day_id, $nomor_match, $t1, $t2, $waktu_final, $link_live, $fallback_url]);
    }
    
    if (isset($_POST['aksi']) && $_POST['aksi'] === 'update_score') {
        $id = intval($_POST['match_id']);
        $s1 = intval($_POST['score_1']);
        $s2 = intval($_POST['score_2']);
        $status = $_POST['status'] === 'selesai' ? 'selesai' : 'mendatang';
        
        $stmt = $pdo->prepare("UPDATE jadwal SET score_tim_1 = ?, score_tim_2 = ?, status = ? WHERE id = ?");
        $stmt->execute([$s1, $s2, $status, $id]);
    }

    if (isset($_POST['aksi']) && $_POST['aksi'] === 'hapus_match') {
        $id = intval($_POST['id']);
        $stmt = $pdo->prepare("DELETE FROM jadwal WHERE id = ?");
        $stmt->execute([$id]);
    }
    
    header('Location: index.php');
    exit();
}
?>