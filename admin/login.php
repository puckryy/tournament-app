<?php
include '../core/config.php';

// Jika admin sudah login sebelumnya, langsung lempar ke dashboard utama admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username'], ENT_QUOTES, 'UTF-8');
    $password = $_POST['password'];

    // Ambil data admin berdasarkan username dengan Prepared Statements (Anti SQL Injection)
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    // Verifikasi hash password
    if ($admin && password_verify($password, $admin['password'])) {
        // Login Sukses, buat session keamanan
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: index.php');
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Secure Tournament</title>
    <style>
        body { 
            background: #383838; /* Warna Gelap sesuai konsep */
            color: #FFFFFF; 
            font-family: Arial, sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-box { 
            background: #FFFFFF; 
            color: #383838; 
            padding: 30px; 
            border-radius: 8px; 
            width: 320px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.5); 
            border-top: 5px solid #FFD404; /* Aksen Kuning */
        }
        input { 
            display:block; 
            width: 100%; 
            margin: 10px 0 20px 0; 
            padding: 10px; 
            box-sizing: border-box; 
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button { 
            display:block; 
            width: 100%; 
            padding: 12px; 
            background: #FFD404; /* Tombol Kuning */
            color: #383838;
            font-weight: bold; 
            border: none; 
            border-radius: 4px;
            cursor: pointer; 
            transition: background 0.2s;
        }
        button:hover {
            background: #e6be03;
        }
        .error-msg { color: #ff4d4d; font-size: 13px; margin-bottom: 10px; text-align: center;}
    </style>
</head>
<body>
    <div class="login-box">
        <h3 style="text-align: center; margin-top:0; letter-spacing: 1px;">PANEL ADMIN</h3>
        
        <?php if(isset($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Username</label>
            <input type="text" name="username" required autocomplete="off">
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <button type="submit">MASUK SYSTEM</button>
        </form>
    </div>
</body>
</html>