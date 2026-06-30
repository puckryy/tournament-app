<?php
include '../core/config.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) { header('Location: login.php'); exit(); }
if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

$edit_tim_id = ''; $edit_tim_nama = ''; $edit_tim_tren = ''; $is_edit_tim = false;
if (isset($_GET['edit_tim'])) {
    $edit_tim_id = intval($_GET['edit_tim']);
    $st = $pdo->prepare("SELECT * FROM tim WHERE id = ?"); $st->execute([$edit_tim_id]);
    $dt = $st->fetch(); if($dt){ $is_edit_tim = true; $edit_tim_nama = $dt['nama_tim']; $edit_tim_tren = $dt['status_tren'] ?? '='; }
}

$edit_p_id = ''; $edit_p_nama = ''; $edit_p_role = ''; $edit_p_tim = ''; $is_edit_player = false;
if (isset($_GET['edit_player'])) {
    $edit_p_id = intval($_GET['edit_player']);
    $sp = $pdo->prepare("SELECT * FROM player WHERE id = ?"); $sp->execute([$edit_p_id]);
    $dp = $sp->fetch(); if($dp){ $is_edit_player = true; $edit_p_nama = $dp['nama_player']; $edit_p_role = $dp['role_player']; $edit_p_tim = $dp['tim_id']; }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin Pro MPL - Realtime Tournament</title>
    <style>
        body { background: #edf1f5; color: #333; font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 25px; }
        .container { max-width: 1400px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; background:#111111; color:white; padding:18px 25px; border-radius:8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header h2 { margin: 0; font-size: 20px; font-weight: 800; letter-spacing: 0.5px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-top: 25px; }
        .card { background: #FFFFFF; padding: 24px; border-radius: 10px; box-shadow: 0 5px 18px rgba(0,0,0,0.05); border: 1px solid #e3e8ee; position: relative;}
        h3 { margin-top: 0; border-bottom: 2px solid #FFD404; padding-bottom: 8px; font-size:14px; text-transform:uppercase; color: #111; font-weight: 800; letter-spacing: 0.5px; }
        
        .flex-preview-container { display: flex; gap: 20px; align-items: flex-start; }
        .form-panel { flex: 1; }
        .preview-wrapper-box { display: flex; flex-direction: column; align-items: center; gap: 8px; }
        .preview-panel-iframe { width: 330px; height: 240px; background: #fff; border: 1px solid #ced4da; border-radius: 8px; overflow: auto; position: relative; box-shadow: 0 3px 10px rgba(0,0,0,0.04); resize: both; }
        
        .preview-panel-iframe iframe { width: 1366px; height: 950px; transform: scale(0.24); transform-origin: 0 0; border: none; transition: transform 0.2s ease; }
        
        .zoom-controls { display: flex; gap: 5px; }
        .zoom-btn { background: #111; color: #fff; border: none; padding: 3px 10px; font-size: 11px; font-weight: bold; border-radius: 4px; cursor: pointer; width: auto; margin: 0; }
        .zoom-btn:hover { background: #FFD404; color: #111; }
        .iframe-label-tag { background: rgba(0,0,0,0.8); color:#fff; font-size:10px; padding:3px 8px; font-weight:bold; border-radius:4px; }
        
        input, select, button { display: block; width: 100%; margin: 12px 0; padding: 11px; box-sizing: border-box; border-radius: 6px; border: 1px solid #ced4da; font-size: 13px; }
        input:focus, select:focus { border-color: #FFD404; outline: none; box-shadow: 0 0 8px rgba(255,212,4,0.2); }
        button { background: #FFD404; color: #111; font-weight: bold; border: none; cursor: pointer; transition: background 0.2s; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
        button:hover { background: #e6be03; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size:12px; border-radius: 6px; overflow: hidden; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #eef2f5; vertical-align: middle; }
        th { background-color: #111111; color: white; font-weight: 700; }
        tr:hover { background-color: #f8fafc; }
        .del-btn { background:#ff4d4d; color:white; padding:5px 10px; border:none; border-radius:4px; font-weight:bold; font-size: 11px; cursor:pointer; display:inline-block; width:auto; margin:0; text-transform:none; }
        .edit-link { background:#007bff; color:white; padding:5px 10px; text-decoration:none; border-radius:4px; font-weight:bold; margin-right:3px; font-size: 11px; display:inline-block; }
        .date-group-box { background: #fff; border-radius: 8px; padding: 20px; margin-top: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid #e3e8ee; border-left: 5px solid #FFD404; }
        .date-title { font-size: 13px; font-weight: bold; color: #111; margin-bottom: 12px; background: #f1f5f9; padding: 10px; border-radius: 6px; letter-spacing: 0.5px; }
        
        .modal-overlay { position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:99999; display:flex; justify-content:center; align-items:center; backdrop-filter: blur(3px); }
        .modal-content { background: #fff; padding: 30px; border-radius:10px; width: 450px; box-shadow:0 10px 30px rgba(0,0,0,0.15); border-top: 6px solid #FFD404; }
        .inline-form { display:inline-block; margin:0; padding:0; width:auto; }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="header">
            <h2>CONTROL PANEL MPL TOURNAMENT SYSTEM</h2>
            <a href="logout.php" style="color:#ff4d4d; font-weight:bold; text-decoration:none; background:white; padding:6px 12px; border-radius:4px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">LOGOUT</a>
        </div>

        <div class="grid">
            <div class="card">
                <h3>🖼️ 開 Manajemen Poster Slider</h3>
                <div class="flex-preview-container">
                    <div class="form-panel">
                        <form method="POST" action="proses-poster.php" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <input type="hidden" name="aksi" value="tambah">
                            <input type="file" name="gambar_poster" accept="image/*" required>
                            <button type="submit">Upload Poster Baru</button>
                        </form>
                    </div>
                    <div class="preview-wrapper-box">
                        <div class="preview-panel-iframe">
                            <iframe id="framePoster" src="../index.php"></iframe>
                        </div>
                        <div class="zoom-controls">
                            <button class="zoom-btn" onclick="zoomIframe('framePoster', 0.05)">+</button>
                            <button class="zoom-btn" onclick="zoomIframe('framePoster', -0.05)">-</button>
                            <span class="iframe-label-tag">SLIDER INDEX</span>
                        </div>
                    </div>
                </div>
                <div style="max-height:120px; overflow-y:auto; margin-top:10px; border: 1px solid #eef2f5; border-radius: 6px;">
                    <table>
                        <?php $s = $pdo->query("SELECT * FROM poster ORDER BY id DESC"); while($p = $s->fetch()){ ?>
                        <tr>
                            <td><?php echo $p['gambar_poster']; ?></td>
                            <td>
                                <form method="POST" action="proses-poster.php" class="inline-form" onsubmit="return confirm('Yakin hapus poster?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                    <button type="submit" class="del-btn">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>

            <div class="card">
                <h3>🛡️ 1. Registrasi & Manajemen Tim</h3>
                <div class="flex-preview-container">
                    <div class="form-panel">
                        <form method="POST" action="proses-tim.php" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <input type="hidden" name="aksi" value="tambah">
                            <input type="text" name="nama_tim" placeholder="Nama Singkat Tim" required>
                            <select name="status_tren" required>
                                <option value="=">Peringkat Tetap (=)</option>
                                <option value="NAIK">Peringkat Naik (▲)</option>
                                <option value="TURUN">Peringkat Turun (▼)</option>
                            </select>
                            <input type="file" name="logo_tim" accept="image/*">
                            <button type="submit">Daftarkan Tim</button>
                        </form>
                    </div>
                    <div class="preview-wrapper-box">
                        <div class="preview-panel-iframe">
                            <iframe id="frameTim" src="../index.php"></iframe>
                        </div>
                        <div class="zoom-controls">
                            <button class="zoom-btn" onclick="zoomIframe('frameTim', 0.05)">+</button>
                            <button class="zoom-btn" onclick="zoomIframe('frameTim', -0.05)">-</button>
                            <span class="iframe-label-tag">TABLE POIN</span>
                        </div>
                    </div>
                </div>
                <div style="max-height:120px; overflow-y:auto; margin-top:10px; border: 1px solid #eef2f5; border-radius: 6px;">
                    <table>
                        <?php $s = $pdo->query("SELECT * FROM tim ORDER BY nama_tim ASC"); while($t = $s->fetch()){ ?>
                        <tr>
                            <td><b><?php echo $t['nama_tim']; ?></b> [Tren: <?php echo $t['status_tren'] ?? '='; ?>]</td>
                            <td>
                                <a href="index.php?edit_tim=<?php echo $t['id']; ?>" class="edit-link">Edit</a>
                                <form method="POST" action="proses-tim.php" class="inline-form" onsubmit="return confirm('Hapus tim akan berdampak pada jadwal dan player terkait. Lanjutkan?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="aksi" value="hapus_tim">
                                    <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                                    <button type="submit" class="del-btn">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>

        <div class="grid" style="margin-top:25px;">
            <div class="card">
                <h3>👤 2. Entry & Edit Roster Player</h3>
                <div class="flex-preview-container">
                    <div class="form-panel">
                        <form method="POST" action="proses-player-foto.php" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <input type="hidden" name="aksi" value="tambah">
                            <select name="tim_id" required>
                                <option value="">-- Pilih Tim Roster --</option>
                                <?php $s = $pdo->query("SELECT * FROM tim ORDER BY nama_tim ASC"); while($r = $s->fetch()){ echo "<option value='".$r['id']."'>".$r['nama_tim']."</option>"; } ?>
                            </select>
                            <input type="text" name="nama_player" placeholder="Nama Nickname Player" required>
                            <select name="role_player" required>
                                <?php $roles = ['HEAD COACH','ANALYST','ROAMER','MIDLANE','EXP LANE','GOLD LANE','JUNGLER']; foreach($roles as $rl){ echo "<option value='$rl'>$rl</option>"; } ?>
                            </select>
                            <input type="file" name="foto_player" accept="image/*" required>
                            <button type="submit">Upload Roster Baru</button>
                        </form>
                    </div>
                    <div class="preview-wrapper-box">
                        <div class="preview-panel-iframe">
                            <iframe id="frameRoster" src="../index.php?page=tim"></iframe>
                        </div>
                        <div class="zoom-controls">
                            <button class="zoom-btn" onclick="zoomIframe('frameRoster', 0.05)">+</button>
                            <button class="zoom-btn" onclick="zoomIframe('frameRoster', -0.05)">-</button>
                            <span class="iframe-label-tag">ROSTER VIEW</span>
                        </div>
                    </div>
                </div>
                <div style="max-height:120px; overflow-y:auto; margin-top:10px; border: 1px solid #eef2f5; border-radius: 6px;">
                    <table>
                        <?php $s = $pdo->query("SELECT p.*, t.nama_tim FROM player p JOIN tim t ON p.tim_id=t.id ORDER BY t.nama_tim ASC"); while($p = $s->fetch()){ ?>
                        <tr>
                            <td>[<?php echo $p['nama_tim']; ?>] <b><?php echo $p['nama_player']; ?></b></td>
                            <td>
                                <a href="index.php?edit_player=<?php echo $p['id']; ?>" class="edit-link">Edit</a>
                                <form method="POST" action="proses-tim.php" class="inline-form" onsubmit="return confirm('Yakin hapus player ini?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="aksi" value="hapus_player">
                                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                    <button type="submit" class="del-btn">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>

            <div class="card">
                <h3>📅 3. Pengaturan Urutan Hari (Day)</h3>
                <div class="flex-preview-container">
                    <div class="form-panel">
                        <form method="POST" action="proses-day.php">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <input type="hidden" name="aksi" value="tambah">
                            <input type="number" name="angka_day" placeholder="Nomor Day (Contoh: 1)" required>
                            <input type="date" name="tanggal" required>
                            <button type="submit">Publish Day Baru</button>
                        </form>
                    </div>
                    <div class="preview-wrapper-box">
                        <div class="preview-panel-iframe">
                            <iframe id="frameDay" src="../index.php"></iframe>
                        </div>
                        <div class="zoom-controls">
                            <button class="zoom-btn" onclick="zoomIframe('frameDay', 0.05)">+</button>
                            <button class="zoom-btn" onclick="zoomIframe('frameDay', -0.05)">-</button>
                            <span class="iframe-label-tag">DAY TIMELINE</span>
                        </div>
                    </div>
                </div>
                <div style="max-height:120px; overflow-y:auto; margin-top: 10px; border: 1px solid #eef2f5; border-radius: 6px;">
                    <table>
                        <thead>
                            <tr><th>Urutan Hari</th><th>Tanggal</th><th>Opsi</th></tr>
                        </thead>
                        <tbody>
                            <?php $s = $pdo->query("SELECT * FROM day ORDER BY tanggal ASC"); while($d = $s->fetch()){ ?>
                            <tr>
                                <td><b><?php echo $d['nama_day']; ?></b></td>
                                <td><?php echo date('d-m-Y', strtotime($d['tanggal'])); ?></td>
                                <td>
                                    <form method="POST" action="proses-day.php" class="inline-form" onsubmit="return confirm('Menghapus Day akan menghapus sinkronisasi jadwal terkait hari tersebut. Lanjutkan?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <input type="hidden" name="aksi" value="hapus_day">
                                        <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                                        <button type="submit" class="del-btn">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top:25px;">
            <h3>⚔️ 4. BUAT JADWAL PERTANDINGAN</h3>
            <form method="POST" action="proses-jadwal.php">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="aksi" value="tambah">
                
                <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:15px;">
                    <select name="day_id" required>
                        <option value="">-- Tentukan Day --</option>
                        <?php $s = $pdo->query("SELECT * FROM day ORDER BY tanggal ASC"); while($r = $s->fetch()){ echo "<option value='".$r['id']."'>".$r['nama_day']."</option>"; } ?>
                    </select>
                    <select name="nomor_match" required>
                        <option value="">-- Pilih Nomor Match --</option>
                        <?php for($i=1; $i<=15; $i++){ echo "<option value='$i'>MATCH $i</option>"; } ?>
                    </select>
                    <input type="text" name="jam_tanding_24h" placeholder="Jam Tanding (Format 24 Jam -> 19:45)" pattern="(?:[01]\d|2[0123]):(?:[012345]\d)" title="Format wajib HH:MM 24 jam" required>
                </div>
                
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-top:10px;">
                    <select name="tim_1" required><option value="">-- Pilih Tim 1 --</option><?php $s=$pdo->query("SELECT * FROM tim ORDER BY nama_tim ASC"); while($r=$s->fetch()){ echo "<option value='".$r['id']."'>".$r['nama_tim']."</option>"; } ?></select>
                    <select name="tim_2" required><option value="">-- Pilih Tim 2 --</option><?php $s=$pdo->query("SELECT * FROM tim ORDER BY nama_tim ASC"); while($r=$s->fetch()){ echo "<option value='".$r['id']."'>".$r['nama_tim']."</option>"; } ?></select>
                </div>

                <div style="margin-top:10px;">
                    <label style="font-size:11px; font-weight:bold; color:#666;">CUSTOM STREAM LINK PER MATCH (KOSONGKAN JIKA INGIN PAKAI FALLBACK PUKRYY):</label>
                    <input type="url" name="link_live" placeholder="https://youtube.com/live/xxx atau https://tiktok.com/..." autocomplete="off">
                </div>
                
                <button type="submit" style="margin-top:10px;">Publish Ke Jadwal Publik</button>
            </form>

            <h3 style="margin-top:30px;">📊 MONITOR & SCORE REALTIME</h3>
            <?php
            $sd = $pdo->query("SELECT DISTINCT DATE(waktu_tanding) as tgl FROM jadwal GROUP BY DATE(waktu_tanding) HAVING COUNT(id) > 0 ORDER BY tgl ASC");
            while($dr = $sd->fetch()){
                ?>
                <div class="date-group-box">
                    <div class="date-title">📅 JADWAL PERTANDINGAN TANGGAL: <?php echo date('d-m-Y', strtotime($dr['tgl'])); ?></div>
                    <table>
                        <thead>
                            <tr><th>Match Nodes</th><th>Skor</th><th>Status</th><th>Opsi</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $sm = $pdo->prepare("SELECT j.*, t1.nama_tim as t1n, t2.nama_tim as t2n FROM jadwal j JOIN tim t1 ON j.tim_1_id=t1.id JOIN tim t2 ON j.tim_2_id=t2.id WHERE DATE(j.waktu_tanding) = ? ORDER BY j.waktu_tanding ASC");
                            $sm->execute([$dr['tgl']]); 
                            while($m = $sm->fetch()){
                            ?>
                            <tr>
                                <td style="vertical-align: middle;"><b>MATCH <?php echo $m['nomor_match']; ?>: <?php echo $m['t1n']; ?> VS <?php echo $m['t2n']; ?></b></td>
                                <td style="vertical-align: middle;">
                                    <form method="POST" action="proses-jadwal.php" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <input type="hidden" name="aksi" value="update_score">
                                        <input type="hidden" name="match_id" value="<?php echo $m['id']; ?>">
                                        <input type="number" name="score_1" value="<?php echo $m['score_tim_1']; ?>" style="width:45px; display:inline; margin:0;"> : 
                                        <input type="number" name="score_2" value="<?php echo $m['score_tim_2']; ?>" style="width:45px; display:inline; margin:0;">
                                </td>
                                <td style="vertical-align: middle;">
                                        <select name="status" style="width:110px; display:inline-block; margin:0; padding:5px;">
                                            <option value="mendatang" <?php if($m['status']=='mendatang')echo'selected';?>>Upcoming</option>
                                            <option value="selesai" <?php if($m['status']=='selesai')echo'selected';?>>Replay</option>
                                        </select>
                                </td>
                                <td style="vertical-align: middle;">
                                        <button type="submit" style="padding:5px 10px; width:auto; display:inline-block; margin:0;">Save</button>
                                    </form> 
                                    <form method="POST" action="proses-jadwal.php" class="inline-form" onsubmit="return confirm('Hapus pertandingan dari jadwal?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <input type="hidden" name="aksi" value="hapus_match">
                                        <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                                        <button type="submit" class="del-btn">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>

        <div class="card" style="margin-top:25px; border-left: 5px solid #007bff;">
            <h3>⚙️ Saklar Tampilan Bracket Halaman Depan</h3>
            <?php 
            $sc = $pdo->query("SELECT status_bracket, link_youtube FROM site_config WHERE id = 1"); 
            $cf = $sc->fetch(); $st_now = $cf['status_bracket'] ?? 'OFF'; $yt_now = $cf['link_youtube'] ?? '';
            ?>
            <p style="font-size:12px; color:#555;">Status Tampilan Saat Ini: <b style="color:<?php echo $st_now=='ON'?'green':'red';?>;"><?php echo $st_now; ?></b></p>
            <form method="POST" action="proses-sponsor.php">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="aksi" value="toggle_bracket">
                <select name="status_bracket" style="display:inline-block; width:200px; margin-right:10px;">
                    <option value="OFF" <?php echo $st_now=='OFF'?'selected':'';?>>OFF (Sembunyikan Bagan)</option>
                    <option value="ON" <?php echo $st_now=='ON'?'selected':'';?>>ON (Tampilkan Bagan)</option>
                </select>
                <button type="submit" style="display:inline-block; width:auto; background:#007bff; color:white; padding:10px 20px;">Simpan Status</button>
            </form>
            
            <h3 style="margin-top:20px; font-size:12px;">🔗 GLOBAL DEFAULT AUTOPLAY YOUTUBE LINK</h3>
            <form method="POST" action="proses-sponsor.php">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="aksi" value="update_youtube">
                <input type="url" name="link_youtube" value="<?php echo htmlspecialchars($yt_now, ENT_QUOTES, 'UTF-8'); ?>" placeholder="https://www.youtube.com/watch?v=3wjjF4kp2IY" required>
                <button type="submit" style="background:#007bff; color:white; width:auto; padding:10px 20px;">Update Video & Fallback Link</button>
            </form>
        </div>
    </div>

    <?php if($is_edit_tim): ?>
    <div class="modal-overlay" id="modalTim">
        <div class="modal-content">
            <h3>📝 EDIT DATA TIM</h3>
            <form method="POST" action="proses-tim.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="aksi" value="edit_tim">
                <input type="hidden" name="tim_id" value="<?php echo $edit_tim_id; ?>">
                
                <label>Nama Singkat Tim</label>
                <input type="text" name="nama_tim" value="<?php echo htmlspecialchars($edit_tim_nama, ENT_QUOTES, 'UTF-8'); ?>" required>
                
                <label>Tren Klasemen</label>
                <select name="status_tren" required>
                    <option value="=" <?php echo $edit_tim_tren=='='?'selected':''; ?>>Peringkat Tetap (=)</option>
                    <option value="NAIK" <?php echo $edit_tim_tren=='NAIK'?'selected':''; ?>>Peringkat Naik (▲)</option>
                    <option value="TURUN" <?php echo $edit_tim_tren=='TURUN'?'selected':''; ?>>Peringkat Turun (▼)</option>
                </select>
                
                <label>Ganti Logo Tim</label>
                <input type="file" name="logo_tim" accept="image/*">
                
                <button type="submit">Simpan Perubahan</button>
                <button type="button" onclick="window.location='index.php'" style="background:#aaa; color:#fff; margin-top:5px;">Batal</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <?php if($is_edit_player): ?>
    <div class="modal-overlay" id="modalPlayer">
        <div class="modal-content">
            <h3>📝 EDIT ROSTER PLAYER</h3>
            <form method="POST" action="proses-player-foto.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="aksi" value="edit_player">
                <input type="hidden" name="player_id" value="<?php echo $edit_p_id; ?>">
                
                <label>Pilih Tim Roster</label>
                <select name="tim_id" required>
                    <?php $s = $pdo->query("SELECT * FROM tim ORDER BY nama_tim ASC"); while($r = $s->fetch()){ $sl = ($r['id']==$edit_p_tim)?'selected':''; echo "<option value='".$r['id']."' $sl>".$r['nama_tim']."</option>"; } ?>
                </select>
                
                <label>Nickname Player</label>
                <input type="text" name="nama_player" value="<?php echo htmlspecialchars($edit_p_nama, ENT_QUOTES, 'UTF-8'); ?>" required>
                
                <label>Role Player</label>
                <select name="role_player" required>
                    <?php $roles = ['HEAD COACH','ANALYST','ROAMER','MIDLANE','EXP LANE','GOLD LANE','JUNGLER']; foreach($roles as $rl){ $sl=($rl==$edit_p_role)?'selected':''; echo "<option value='$rl' $sl>$rl</option>"; } ?>
                </select>
                
                <label>Ganti Foto Player</label>
                <input type="file" name="foto_player" accept="image/*">
                
                <button type="submit">Update Data Data</button>
                <button type="button" onclick="window.location='index.php'" style="background:#aaa; color:#fff; margin-top:5px;">Batal</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script>
        let zoomLevels = {};
        function zoomIframe(iframeId, amount) {
            const frame = document.getElementById(iframeId);
            if(!frame) return;
            if(!zoomLevels[iframeId]) zoomLevels[iframeId] = 0.24;
            
            zoomLevels[iframeId] += amount;
            if(zoomLevels[iframeId] < 0.1) zoomLevels[iframeId] = 0.1;
            if(zoomLevels[iframeId] > 1.0) zoomLevels[iframeId] = 1.0;
            
            frame.style.transform = `scale(${zoomLevels[iframeId]})`;
        }
    </script>
</body>
</html>