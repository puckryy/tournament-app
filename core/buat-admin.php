<?php
include 'config.php';

// Akun admin default kamu
$username_admin = 'admin_turnamen'; 
$password_aman = password_hash('PasswordKamu123', PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
    $stmt->execute([$username_admin, $password_aman]);
    echo "Akun Admin Berhasil Dibuat!<br>";
    echo "Username: <b>" . $username_admin . "</b><br>";
    echo "Password: <b>PasswordKamu123</b><br><br>";
    echo "Silakan hapus file <b>buat-admin.php</b> ini setelah berhasil.";
} catch (\PDOException $e) {
    echo "Gagal membuat admin: " . $e->getMessage();
}
?>