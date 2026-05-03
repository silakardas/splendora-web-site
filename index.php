<?php
session_start();

// Oturum kontrolü — giriş yapılmamışsa login'e yönlendir
if (!isset($_SESSION['admin_giris'])) {
    header("Location: login.php");
    exit;
}

include('baglan.php');

// Kategorileri veritabanından çek
$kategoriler = $db->query("SELECT * FROM kategoriler ORDER BY kategori_id")->fetchAll(PDO::FETCH_ASSOC);

// Kategoriler tablosu boşsa varsayılan kategorileri ekle
if (empty($kategoriler)) {
    $db->exec("INSERT INTO kategoriler (kategori_adi) VALUES ('Yüzük'), ('Küpe'), ('Kolye'), ('Bileklik')");
    $kategoriler = $db->query("SELECT * FROM kategoriler ORDER BY kategori_id")->fetchAll(PDO::FETCH_ASSOC);
}

// Ürün silme işlemi
if (isset($_GET['sil'])) {
    $sil_id = (int)$_GET['sil'];
    $db->prepare("DELETE FROM urunler WHERE urun_id = ?")->execute([$sil_id]);
    header("Location: index.php");
    exit;
}

// Stok güncelleme
if (isset($_GET['stok'])) {
    $stok_id  = (int)$_GET['stok'];
    $stok_val = (int)$_GET['val'];
    $db->prepare("UPDATE urunler SET stok = ? WHERE urun_id = ?")->execute([$stok_val, $stok_id]);
    header("Location: index.php");
    exit;
}

// Ürün ekleme
$mesaj = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['urun_adi'])) {
    $urun_adi    = trim($_POST['urun_adi']);
    $fiyat       = floatval($_POST['fiyat']);
    $kategori_id = (int)$_POST['kategori_id'];
    $aciklama    = trim($_POST['aciklama']);
    $stok        = isset($_POST['stok_durumu']) ? (int)$_POST['stok_durumu'] : 1;
    $gorsel_adi  = '';

    // Güvenli görsel yükleme
    if (!empty($_FILES['gorsel']['name'])) {
        $izin_verilen_tipler = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $gercek_tip = mime_content_type($_FILES['gorsel']['tmp_name']);

        if (in_array($gercek_tip, $izin_verilen_tipler)) {
            $uzanti     = pathinfo($_FILES['gorsel']['name'], PATHINFO_EXTENSION);
            $gorsel_adi = uniqid('urun_') . '.' . strtolower($uzanti);
            $hedef      = 'uploads/' . $gorsel_adi;
            if (!is_dir('uploads')) mkdir('uploads', 0755, true);
            move_uploaded_file($_FILES['gorsel']['tmp_name'], $hedef);
        } else {
            $mesaj = 'gorsel_hata';
        }
    }

    if ($mesaj !== 'gorsel_hata' && $urun_adi && $fiyat > 0) {
        $stmt = $db->prepare("INSERT INTO urunler (urun_adi, fiyat, stok, kategori_id, aciklama, gorsel) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$urun_adi, $fiyat, $stok, $kategori_id, $aciklama, $gorsel_adi]);
        header("Location: index.php?mesaj=ok");
        exit;
    } elseif ($mesaj !== 'gorsel_hata') {
        $mesaj = 'hata';
    }
}

if (isset($_GET['mesaj'])) $mesaj = $_GET['mesaj'];

// Ürünleri çek (kategori adıyla birlikte)
$urunler = $db->query("
    SELECT u.*, k.kategori_adi
    FROM urunler u
    LEFT JOIN kategoriler k ON u.kategori_id = k.kategori_id
    ORDER BY u.urun_id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$toplam = count($urunler);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Splendora Admin | Ürün Yönetimi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap');

        :root {
            --pink:      #fdf1f3;
            --rose:      #e8c4c7;
            --rose-dark: #c9a2a8;
            --border:    #ecdede;
            --text:      #2e2222;
            --muted:     #999;
            --bg:        #faf8f8;
            --white:     #ffffff;
            --danger:    #e07070;
            --success:   #7abf9a;
            --sidebar-w: 220px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--white);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 28px 24px 22px;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-logo span {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            letter-spacing: 5px;
            color: var(--rose-dark);
            text-transform: uppercase;
        }

        .sidebar-logo small {
            display: block;
            font-size: 10px;
            letter-spacing: 2px;
            color: var(--muted);
            margin-top: 3px;
            text-transform: uppercase;
        }

        .sidebar-nav { flex: 1; padding: 20px 0; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 24px;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            border-left: 3px solid transparent;
        }

        .nav-item i { font-size: 15px; width: 18px; }

        .nav-item.active {
            color: var(--rose-dark);
            background: var(--pink);
            border-left-color: var(--rose-dark);
            font-weight: 600;
        }

        .nav-item:hover:not(.active) {
            color: var(--rose-dark);
            background: var(--pink);
        }

        .sidebar-footer {
            padding: 18px 24px;
            border-top: 1px solid var(--border);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
            text-decoration: none;
            transition: color 0.2s;
        }
        .logout-btn:hover { color: var(--danger); }

        /* MAIN */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 16px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 400;
        }

        .topbar-stats { display: flex; gap: 12px; align-items: center; }

        .stat-pill {
            background: var(--pink);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 11px;
            letter-spacing: 1px;
            color: var(--rose-dark);
            font-weight: 500;
            text-decoration: none;
        }

        /* CONTENT */
        .content {
            padding: 32px 36px;
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 28px;
            align-items: start;
        }

        .card {
            background: var(--white);
            border-radius: 22px;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 26px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header i { font-size: 15px; color: var(--rose-dark); }

        .card-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .card-body { padding: 26px; }

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-ok         { background: #e8f5ee; color: #5a9e7a; border: 1px solid #c3dece; }
        .alert-hata       { background: #fef2f2; color: var(--danger); border: 1px solid #f5c5c5; }
        .alert-gorsel_hata{ background: #fef2f2; color: var(--danger); border: 1px solid #f5c5c5; }

        /* Görsel yükleme */
        .upload-zone {
            width: 100%;
            aspect-ratio: 4/3;
            background: var(--pink);
            border: 2px dashed var(--rose);
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.25s;
            position: relative;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .upload-zone:hover { border-color: var(--rose-dark); background: #fce8ec; }
        .upload-zone.has-image { border-style: solid; }
        .upload-zone i { font-size: 30px; color: var(--rose); }
        .upload-zone > span {
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .upload-preview {
            position: absolute;
            inset: 0;
            width: 100%; height: 100%;
            object-fit: cover;
            border-radius: 14px;
            display: none;
        }

        .upload-zone.has-image .upload-preview { display: block; }
        .upload-zone.has-image i,
        .upload-zone.has-image > span { display: none; }

        .upload-change {
            position: absolute;
            bottom: 10px; right: 10px;
            background: rgba(255,255,255,0.92);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--rose-dark);
            display: none;
            cursor: pointer;
        }
        .upload-zone.has-image .upload-change { display: block; }

        /* Form */
        .form-group { margin-bottom: 16px; }

        .form-group label {
            display: block;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 7px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 11px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            background: var(--bg);
            color: var(--text);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--rose-dark);
            box-shadow: 0 0 0 3px rgba(201,162,168,0.12);
        }

        .form-group textarea { resize: vertical; min-height: 80px; }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        /* Stok toggle */
        .stock-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: var(--bg);
            cursor: pointer;
        }

        .stock-toggle span { font-size: 13px; }

        .toggle-sw {
            width: 40px; height: 22px;
            background: var(--border);
            border-radius: 11px;
            position: relative;
            transition: background 0.25s;
        }

        .toggle-sw::after {
            content: '';
            position: absolute;
            width: 16px; height: 16px;
            border-radius: 50%;
            background: #fff;
            top: 3px; left: 3px;
            transition: transform 0.25s;
            box-shadow: 0 1px 4px rgba(0,0,0,0.15);
        }

        .toggle-sw.on { background: var(--success); }
        .toggle-sw.on::after { transform: translateX(18px); }

        .btn-save {
            width: 100%;
            padding: 14px;
            background: var(--rose);
            border: none;
            border-radius: 13px;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--text);
            cursor: pointer;
            transition: all 0.25s;
            margin-top: 4px;
        }

        .btn-save:hover {
            background: #ddb0b4;
            box-shadow: 0 6px 18px rgba(201,162,168,0.35);
            transform: translateY(-2px);
        }

        /* Liste */
        .list-header {
            padding: 20px 26px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .list-header-left { display: flex; align-items: center; gap: 12px; }
        .list-header-left i { font-size: 15px; color: var(--rose-dark); }

        .list-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .list-count {
            background: var(--pink);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 3px 12px;
            font-size: 11px;
            color: var(--rose-dark);
            font-weight: 600;
        }

        /* Filtre */
        .list-filter {
            padding: 14px 26px;
            border-bottom: 1px solid var(--border);
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 5px 14px;
            border-radius: 20px;
            border: 1px solid var(--border);
            background: transparent;
            font-family: 'Poppins', sans-serif;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--pink);
            border-color: var(--rose);
            color: var(--rose-dark);
        }

        /* Ürün satırı */
        .prod-list { padding: 6px 0; max-height: 620px; overflow-y: auto; }

        .prod-row {
            display: grid;
            grid-template-columns: 52px 1fr auto auto;
            align-items: center;
            gap: 14px;
            padding: 12px 26px;
            border-bottom: 1px solid #faf5f5;
            transition: background 0.2s;
        }

        .prod-row:last-child { border-bottom: none; }
        .prod-row:hover { background: var(--pink); }

        .prod-thumb {
            width: 52px; height: 52px;
            border-radius: 11px;
            background: var(--pink);
            border: 1px solid var(--border);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--rose);
            font-size: 18px;
            flex-shrink: 0;
        }

        .prod-thumb img { width: 100%; height: 100%; object-fit: cover; }

        .prod-meta strong {
            display: block;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 3px;
        }

        .prod-meta span { font-size: 10px; color: var(--muted); }

        .prod-price {
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            text-align: right;
        }

        .prod-actions { display: flex; gap: 6px; }

        .action-btn {
            width: 30px; height: 30px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
            color: var(--muted);
            text-decoration: none;
        }

        .action-btn:hover { border-color: var(--rose-dark); color: var(--rose-dark); background: var(--pink); }
        .action-btn.del:hover { border-color: var(--danger); color: var(--danger); background: #fef2f2; }

        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 9px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 5px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-left: 6px;
        }

        .stock-badge.var { background: #e8f5ee; color: #5a9e7a; }
        .stock-badge.yok { background: #fef2f2; color: var(--danger); }

        .empty-state { padding: 50px 26px; text-align: center; }
        .empty-state i { font-size: 38px; color: var(--border); margin-bottom: 14px; display: block; }
        .empty-state p { font-size: 12px; color: var(--muted); letter-spacing: 1px; line-height: 1.8; }

        @media (max-width: 1100px) {
            .content { grid-template-columns: 1fr; }
        }

        @media (max-width: 700px) {
            .sidebar { display: none; }
            .main { margin-left: 0; }
            .content { padding: 20px; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <span>Splendora</span>
        <small>Admin Paneli</small>
    </div>
    <nav class="sidebar-nav">
        <a href="index.php" class="nav-item active">
            <i class="fas fa-gem"></i> Ürün Yönetimi
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Çıkış Yap
        </a>
    </div>
</aside>

<div class="main">

    <div class="topbar">
        <h1 class="topbar-title">Ürün Yönetimi</h1>
        <div class="topbar-stats">
            <span class="stat-pill"><i class="fas fa-gem" style="margin-right:6px;font-size:9px"></i><?= $toplam ?> Ürün</span>
            <a href="anasayfa.php" class="stat-pill" style="cursor:pointer">
                <i class="fas fa-arrow-left" style="margin-right:6px;font-size:9px"></i>Siteye Dön
            </a>
        </div>
    </div>

    <div class="content">

        <!-- ÜRÜN EKLEME FORMU -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle"></i>
                <h2>Yeni Ürün Ekle</h2>
            </div>
            <div class="card-body">

                <?php if ($mesaj === 'ok'): ?>
                    <div class="alert alert-ok"><i class="fas fa-check-circle"></i> Ürün başarıyla eklendi!</div>
                <?php elseif ($mesaj === 'hata'): ?>
                    <div class="alert alert-hata"><i class="fas fa-exclamation-circle"></i> Ürün adı ve fiyat zorunludur.</div>
                <?php elseif ($mesaj === 'gorsel_hata'): ?>
                    <div class="alert alert-gorsel_hata"><i class="fas fa-exclamation-circle"></i> Geçersiz görsel dosyası. Yalnızca JPG, PNG, WEBP, GIF yüklenebilir.</div>
                <?php endif; ?>

                <form action="index.php" method="POST" enctype="multipart/form-data">

                    <input type="file" id="fileInput" name="gorsel" accept="image/*" style="display:none">
                    <div class="upload-zone" id="uploadZone">
                        <i class="fas fa-image"></i>
                        <span>Görsel yüklemek için tıklayın</span>
                        <img class="upload-preview" id="previewImg" src="" alt="">
                        <span class="upload-change">Değiştir</span>
                    </div>

                    <div class="form-group">
                        <label>Ürün Adı</label>
                        <input type="text" name="urun_adi" placeholder="Örn: Ay Taşı Damla Kolye" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group" style="margin:0">
                            <label>Kategori</label>
                            <select name="kategori_id">
                                <?php foreach ($kategoriler as $k): ?>
                                    <option value="<?= $k['kategori_id'] ?>"><?= htmlspecialchars($k['kategori_adi']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group" style="margin:0">
                            <label>Fiyat (TL)</label>
                            <input type="number" name="fiyat" placeholder="" step="0.01" min="0" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top:16px">
                        <label>Açıklama</label>
                        <textarea name="aciklama" placeholder="925 Ayar Gümüş, el yapımı..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>Stok Durumu</label>
                        <div class="stock-toggle" id="stockToggle">
                            <span id="stockLabel">Stokta Var</span>
                            <input type="hidden" name="stok_durumu" id="stockInput" value="1">
                            <div class="toggle-sw on" id="toggleSw"></div>
                        </div>
                    </div>

                    <button type="submit" class="btn-save">
                        <i class="fas fa-check" style="margin-right:8px"></i>Ürünü Kaydet
                    </button>

                </form>
            </div>
        </div>

        <!-- ÜRÜN LİSTESİ -->
        <div class="card">
            <div class="list-header">
                <div class="list-header-left">
                    <i class="fas fa-list"></i>
                    <h2>Ürünler</h2>
                </div>
                <span class="list-count"><?= $toplam ?> ürün</span>
            </div>

            <div class="list-filter">
                <a href="index.php" class="filter-btn <?= !isset($_GET['kat']) ? 'active' : '' ?>">Hepsi</a>
                <?php foreach ($kategoriler as $k): ?>
                    <a href="index.php?kat=<?= $k['kategori_id'] ?>"
                       class="filter-btn <?= (isset($_GET['kat']) && $_GET['kat'] == $k['kategori_id']) ? 'active' : '' ?>">
                        <?= htmlspecialchars($k['kategori_adi']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="prod-list">
                <?php
                $goster = $urunler;
                if (isset($_GET['kat'])) {
                    $goster = array_filter($urunler, fn($u) => $u['kategori_id'] == $_GET['kat']);
                }
                ?>

                <?php if (empty($goster)): ?>
                    <div class="empty-state">
                        <i class="fas fa-gem"></i>
                        <p>Henüz ürün eklenmedi.<br>Sol formu kullanarak başlayın.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($goster as $u): ?>
                        <div class="prod-row">
                            <div class="prod-thumb">
                                <?php if (!empty($u['gorsel'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($u['gorsel']) ?>" alt="<?= htmlspecialchars($u['urun_adi']) ?>">
                                <?php else: ?>
                                    <i class="fas fa-gem"></i>
                                <?php endif; ?>
                            </div>
                            <div class="prod-meta">
                                <strong><?= htmlspecialchars($u['urun_adi']) ?></strong>
                                <span>
                                    <?= htmlspecialchars($u['kategori_adi'] ?? '-') ?>
                                    <span class="stock-badge <?= $u['stok'] > 0 ? 'var' : 'yok' ?>">
                                        <?= $u['stok'] > 0 ? 'Stokta Var' : 'Stokta Yok' ?>
                                    </span>
                                </span>
                            </div>
                            <div class="prod-price">
                                <?= number_format($u['fiyat'], 2, ',', '.') ?> ₺
                            </div>
                            <div class="prod-actions">
                                <a href="index.php?stok=<?= $u['urun_id'] ?>&val=<?= $u['stok'] > 0 ? 0 : 1 ?>"
                                   class="action-btn" title="<?= $u['stok'] > 0 ? 'Stoktan Kaldır' : 'Stoğa Ekle' ?>">
                                    <i class="fas <?= $u['stok'] > 0 ? 'fa-eye' : 'fa-eye-slash' ?>"></i>
                                </a>
                                <a href="index.php?sil=<?= $u['urun_id'] ?>"
                                   class="action-btn del" title="Sil"
                                   onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<script>
    // Görsel yükleme önizleme
    const uploadZone = document.getElementById('uploadZone');
    const fileInput  = document.getElementById('fileInput');
    const previewImg = document.getElementById('previewImg');

    uploadZone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', function() {
        if (!this.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => {
            previewImg.src = e.target.result;
            uploadZone.classList.add('has-image');
        };
        reader.readAsDataURL(this.files[0]);
    });

    // Stok toggle
    const stockToggle = document.getElementById('stockToggle');
    const toggleSw    = document.getElementById('toggleSw');
    const stockLabel  = document.getElementById('stockLabel');
    const stockInput  = document.getElementById('stockInput');

    stockToggle.addEventListener('click', () => {
        const isOn = toggleSw.classList.toggle('on');
        stockLabel.textContent = isOn ? 'Stokta Var' : 'Stokta Yok';
        stockInput.value = isOn ? '1' : '0';
    });
</script>

</body>
</html>