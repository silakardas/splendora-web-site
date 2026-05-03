<?php
/**
 * Splendora — Ürün Ekleme Sayfası (urun_ekle.php)
 * Görev 1: Veri Giriş Formu + Görev 2: Veritabanına Yazma + Görev 3: Medya Yönetimi
 */

session_start();

// Oturum kontrolü — giriş yapılmamışsa login'e yönlendir
if (!isset($_SESSION['admin_giris'])) {
    header("Location: login.php");
    exit;
}

include 'baglan.php';

// Kategorileri veritabanından çek
$kategoriler = $db->query("SELECT * FROM kategoriler ORDER BY kategori_id")->fetchAll(PDO::FETCH_ASSOC);

// ----------------------------------------------------------------
// FORM GÖNDERİLDİYSE: Görev 2 + Görev 3
// ----------------------------------------------------------------
$mesaj      = '';
$mesaj_tip  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Görev 2 — $_POST ile verileri yakala
    $urun_adi    = trim($_POST['urun_adi']    ?? '');
    $fiyat       = trim($_POST['fiyat']       ?? '');
    $kategori_id = (int)($_POST['kategori_id'] ?? 0);
    $aciklama    = trim($_POST['aciklama']    ?? '');
    $stok        = isset($_POST['stok_durumu']) ? (int)$_POST['stok_durumu'] : 1;

    // --- Temel alan doğrulaması ---
    if ($urun_adi === '' || $fiyat === '' || $kategori_id === 0) {
        $mesaj     = 'Ürün adı, kategori ve fiyat alanları zorunludur.';
        $mesaj_tip = 'hata';
    } elseif (!is_numeric($fiyat) || floatval($fiyat) <= 0) {
        $mesaj     = 'Fiyat geçerli ve pozitif bir sayı olmalıdır.';
        $mesaj_tip = 'hata';
    } else {
        $fiyat_float = floatval($fiyat);
        $gorsel_adi  = '';

        // ----------------------------------------------------------------
        // Görev 3 — Medya yönetimi: $_FILES ile görseli yakala
        // ----------------------------------------------------------------
        if (!empty($_FILES['gorsel']['name'])) {

            $tmp_name  = $_FILES['gorsel']['tmp_name']; // Geçici yol
            $asil_adi  = $_FILES['gorsel']['name'];     // Asıl dosya adı
            $dosya_boy = $_FILES['gorsel']['size'];
            $hatakod   = $_FILES['gorsel']['error'];

            // Yükleme hatası kontrolü
            if ($hatakod !== UPLOAD_ERR_OK) {
                $mesaj     = 'Dosya yüklenirken bir hata oluştu. (Hata kodu: ' . $hatakod . ')';
                $mesaj_tip = 'hata';
            }

            // Meydan Okuma (Orta Seviye) — Dosya boyutu kontrolü (max 5 MB)
            elseif ($dosya_boy > 5 * 1024 * 1024) {
                $mesaj     = 'Görsel dosyası 5 MB\'dan büyük olamaz.';
                $mesaj_tip = 'hata';
            }

            else {
                // Meydan Okuma (Orta Seviye) — Sadece jpg, jpeg, png'ye izin ver
                // MIME type doğrulaması (uzantı manipülasyonuna karşı daha güvenli)
                $izin_verilen_mime = ['image/jpeg', 'image/jpg', 'image/png'];
                $izin_verilen_uzanti = ['jpg', 'jpeg', 'png'];

                $gercek_mime = mime_content_type($tmp_name); // Dosyanın gerçek MIME tipi
                $uzanti      = strtolower(pathinfo($asil_adi, PATHINFO_EXTENSION));

                if (!in_array($gercek_mime, $izin_verilen_mime) || !in_array($uzanti, $izin_verilen_uzanti)) {
                    $mesaj     = 'Geçersiz dosya türü! Yalnızca .jpg, .jpeg ve .png dosyaları yüklenebilir.';
                    $mesaj_tip = 'gorsel_hata';
                } else {
                    // Meydan Okuma (İleri Seviye) — Benzersiz dosya adı oluştur
                    // uniqid() ile isim çakışmasını önle: Örn: urun_67890abc1d2e3_kahve.jpg
                    $temiz_adi  = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($asil_adi, PATHINFO_FILENAME));
                    $gorsel_adi = 'urun_' . uniqid() . '_' . $temiz_adi . '.' . $uzanti;

                    // uploads klasörü yoksa oluştur
                    $uploads_klasor = 'uploads/';
                    if (!is_dir($uploads_klasor)) {
                        mkdir($uploads_klasor, 0755, true);
                    }

                    $hedef_yol = $uploads_klasor . $gorsel_adi;

                    // move_uploaded_file() ile geçici hafızadan uploads/ klasörüne taşı
                    if (!move_uploaded_file($tmp_name, $hedef_yol)) {
                        $mesaj     = 'Görsel yüklenemedi. Klasör izinlerini kontrol edin.';
                        $mesaj_tip = 'hata';
                        $gorsel_adi = ''; // Hata varsa boş bırak
                    }
                }
            }
        }

        // ----------------------------------------------------------------
        // Görev 2 — PDO ile INSERT INTO sorgusu (hata yoksa)
        // ----------------------------------------------------------------
        if ($mesaj_tip !== 'hata' && $mesaj_tip !== 'gorsel_hata') {
            try {
                // Güvenlik: değişkenler doğrudan sorguya değil, PDO execute array'e yazılır
                $stmt = $db->prepare(
                    "INSERT INTO urunler (urun_adi, fiyat, stok, kategori_id, aciklama, gorsel)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                $stmt->execute([
                    $urun_adi,
                    $fiyat_float,
                    $stok,
                    $kategori_id,
                    $aciklama,
                    $gorsel_adi
                ]);

                // Ürün başarıyla eklendi
                header("Location: urun_ekle.php?mesaj=ok");
                exit;

            } catch (PDOException $e) {
                $mesaj     = 'Veritabanı hatası: ' . $e->getMessage();
                $mesaj_tip = 'hata';
            }
        }
    }
}

// URL'den mesaj parametresi
if (isset($_GET['mesaj']) && $_GET['mesaj'] === 'ok') {
    $mesaj     = 'Ürün başarıyla eklendi!';
    $mesaj_tip = 'ok';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Splendora Admin | Ürün Ekle</title>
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
            --warn:      #d4a840;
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

        /* ── SIDEBAR ─────────────────────────────── */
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

        /* ── MAIN ────────────────────────────────── */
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

        .topbar-right { display: flex; gap: 10px; align-items: center; }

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
            transition: all 0.2s;
        }
        .stat-pill:hover { background: var(--rose); color: var(--text); }

        /* ── CONTENT ─────────────────────────────── */
        .content {
            padding: 36px;
            display: flex;
            justify-content: center;
        }

        .form-card {
            background: var(--white);
            border-radius: 24px;
            border: 1px solid var(--border);
            overflow: hidden;
            width: 100%;
            max-width: 680px;
            box-shadow: 0 4px 20px rgba(201,162,168,0.08);
        }

        .card-header {
            padding: 22px 32px 18px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--pink);
        }

        .card-header i { font-size: 16px; color: var(--rose-dark); }

        .card-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .card-body { padding: 32px; }

        /* ── ALERTS ──────────────────────────────── */
        .alert {
            padding: 13px 18px;
            border-radius: 12px;
            font-size: 12px;
            letter-spacing: 0.5px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert i { font-size: 14px; flex-shrink: 0; }
        .alert-ok          { background: #e8f5ee; color: #5a9e7a; border: 1px solid #c3dece; }
        .alert-hata        { background: #fef2f2; color: var(--danger); border: 1px solid #f5c5c5; }
        .alert-gorsel_hata { background: #fff8e1; color: var(--warn);   border: 1px solid #ffe082; }

        /* ── GÖRSEL YÜKLEME ALANI ────────────────── */
        .upload-zone {
            width: 100%;
            aspect-ratio: 16/7;
            background: var(--pink);
            border: 2px dashed var(--rose);
            border-radius: 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .upload-zone:hover {
            border-color: var(--rose-dark);
            background: #fce8ec;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(201,162,168,0.15);
        }

        .upload-zone.has-image { border-style: solid; border-color: var(--rose-dark); }
        .upload-zone i         { font-size: 36px; color: var(--rose); pointer-events: none; }

        .upload-zone .upload-label {
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            pointer-events: none;
        }

        .upload-zone .upload-hint {
            font-size: 10px;
            color: #bbb;
            letter-spacing: 1px;
            pointer-events: none;
        }

        .upload-preview {
            position: absolute;
            inset: 0;
            width: 100%; height: 100%;
            object-fit: cover;
            display: none;
        }

        .upload-zone.has-image .upload-preview { display: block; }
        .upload-zone.has-image i,
        .upload-zone.has-image .upload-label,
        .upload-zone.has-image .upload-hint  { display: none; }

        .upload-overlay {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            background: linear-gradient(transparent, rgba(46,34,34,0.55));
            padding: 14px 18px 12px;
            display: none;
            align-items: center;
            justify-content: space-between;
        }

        .upload-zone.has-image .upload-overlay { display: flex; }

        .upload-filename {
            font-size: 10px;
            color: rgba(255,255,255,0.9);
            letter-spacing: 1px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 220px;
        }

        .upload-change-btn {
            background: rgba(255,255,255,0.92);
            border: none;
            border-radius: 8px;
            padding: 5px 12px;
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--rose-dark);
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            transition: all 0.2s;
        }
        .upload-change-btn:hover { background: #fff; }

        /* ── FORM ELEMENTLERİ ────────────────────── */
        .form-section-title {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--rose-dark);
            margin: 24px 0 16px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border);
        }
        .form-section-title:first-of-type { margin-top: 0; }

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

        .form-group .required-star { color: var(--danger); margin-left: 2px; }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            background: var(--bg);
            color: var(--text);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            appearance: none;
        }

        .form-group select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23c9a2a8' stroke-width='1.5' fill='none'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 40px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--rose-dark);
            box-shadow: 0 0 0 3px rgba(201,162,168,0.14);
        }

        .form-group textarea { resize: vertical; min-height: 100px; line-height: 1.7; }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        /* Fiyat alanı prefix */
        .input-prefix-wrap { position: relative; }
        .input-prefix {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: var(--muted);
            font-weight: 500;
            pointer-events: none;
        }
        .input-prefix-wrap input { padding-left: 36px; }

        /* ── STOK TOGGLE ─────────────────────────── */
        .stock-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--bg);
            cursor: pointer;
            transition: all 0.2s;
            user-select: none;
        }
        .stock-toggle:hover { border-color: var(--rose); }

        .stock-toggle-left { display: flex; align-items: center; gap: 10px; }
        .stock-toggle-icon { font-size: 14px; color: var(--rose-dark); }
        .stock-toggle-text { font-size: 13px; }

        .toggle-sw {
            width: 42px; height: 24px;
            background: var(--border);
            border-radius: 12px;
            position: relative;
            transition: background 0.25s;
            flex-shrink: 0;
        }
        .toggle-sw::after {
            content: '';
            position: absolute;
            width: 18px; height: 18px;
            border-radius: 50%;
            background: #fff;
            top: 3px; left: 3px;
            transition: transform 0.25s;
            box-shadow: 0 1px 4px rgba(0,0,0,0.18);
        }
        .toggle-sw.on { background: var(--success); }
        .toggle-sw.on::after { transform: translateX(18px); }

        /* ── BUTONLAR ────────────────────────────── */
        .btn-row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            margin-top: 28px;
        }

        .btn-save {
            padding: 15px;
            background: var(--rose);
            border: none;
            border-radius: 14px;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--text);
            cursor: pointer;
            transition: all 0.25s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-save:hover {
            background: #ddb0b4;
            box-shadow: 0 8px 22px rgba(201,162,168,0.38);
            transform: translateY(-2px);
        }
        .btn-save:active { transform: translateY(0); }

        .btn-cancel {
            padding: 15px 20px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 14px;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .btn-cancel:hover { border-color: var(--rose-dark); color: var(--rose-dark); }

        /* ── RESPONSIVE ──────────────────────────── */
        @media (max-width: 900px) {
            .sidebar { display: none; }
            .main    { margin-left: 0; }
        }
        @media (max-width: 600px) {
            .content   { padding: 20px; }
            .card-body { padding: 22px; }
            .form-row  { grid-template-columns: 1fr; }
            .btn-row   { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- ══ SIDEBAR ══════════════════════════════════════════════ -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <span>Splendora</span>
        <small>Admin Paneli</small>
    </div>
    <nav class="sidebar-nav">
        <a href="index.php" class="nav-item">
            <i class="fas fa-list"></i> Ürün Yönetimi
        </a>
        <a href="urun_ekle.php" class="nav-item active">
            <i class="fas fa-plus-circle"></i> Ürün Ekle
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Çıkış Yap
        </a>
    </div>
</aside>

<!-- ══ MAIN ═════════════════════════════════════════════════ -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar">
        <h1 class="topbar-title">Yeni Ürün Ekle</h1>
        <div class="topbar-right">
            <a href="index.php" class="stat-pill">
                <i class="fas fa-list" style="margin-right:6px;font-size:9px"></i>Ürün Listesi
            </a>
            <a href="anasayfa.php" class="stat-pill">
                <i class="fas fa-arrow-left" style="margin-right:6px;font-size:9px"></i>Siteye Dön
            </a>
        </div>
    </div>

    <!-- İçerik -->
    <div class="content">
        <div class="form-card">

            <div class="card-header">
                <i class="fas fa-gem"></i>
                <h2>Ürün Bilgileri</h2>
            </div>

            <div class="card-body">

                <!-- Mesajlar -->
                <?php if ($mesaj !== ''): ?>
                    <?php if ($mesaj_tip === 'ok'): ?>
                        <div class="alert alert-ok">
                            <i class="fas fa-check-circle"></i>
                            <?= htmlspecialchars($mesaj) ?>
                        </div>
                    <?php elseif ($mesaj_tip === 'gorsel_hata'): ?>
                        <div class="alert alert-gorsel_hata">
                            <i class="fas fa-exclamation-triangle"></i>
                            <?= htmlspecialchars($mesaj) ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-hata">
                            <i class="fas fa-exclamation-circle"></i>
                            <?= htmlspecialchars($mesaj) ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!--
                    GÖREV 1 — Veri Giriş Formu
                    enctype="multipart/form-data" → dosya yüklemek için ZORUNLU
                    method="POST" → verileri güvenli gönderir
                -->
                <form action="urun_ekle.php" method="POST" enctype="multipart/form-data">

                    <!-- ── GÖRSEL ──────────────────────────── -->
                    <p class="form-section-title">Ürün Görseli</p>

                    <!--
                        GÖREV 1 — Kritik Kural: file input ile görsel yükleme
                        GÖREV 3 — Bu alan $_FILES['gorsel'] ile sunucuya gönderilir
                    -->
                    <input type="file"
                           id="fileInput"
                           name="gorsel"
                           accept=".jpg,.jpeg,.png"
                           style="display:none">

                    <div class="upload-zone" id="uploadZone">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span class="upload-label">Görsel yüklemek için tıklayın</span>
                        <span class="upload-hint">Yalnızca JPG, JPEG, PNG — Maks. 5 MB</span>
                        <img class="upload-preview" id="previewImg" src="" alt="Önizleme">
                        <div class="upload-overlay">
                            <span class="upload-filename" id="uploadFilename"></span>
                            <button type="button" class="upload-change-btn">Değiştir</button>
                        </div>
                    </div>

                    <!-- ── TEMEL BİLGİLER ──────────────────── -->
                    <p class="form-section-title">Temel Bilgiler</p>

                    <div class="form-group">
                        <label>Ürün Adı <span class="required-star">*</span></label>
                        <input type="text"
                               name="urun_adi"
                               placeholder="Örn: Ay Taşı Damla Kolye"
                               value="<?= htmlspecialchars($_POST['urun_adi'] ?? '') ?>"
                               maxlength="100"
                               required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Kategori <span class="required-star">*</span></label>
                            <select name="kategori_id" required>
                                <option value="">— Seçiniz —</option>
                                <?php foreach ($kategoriler as $k): ?>
                                    <option value="<?= $k['kategori_id'] ?>"
                                        <?= (isset($_POST['kategori_id']) && $_POST['kategori_id'] == $k['kategori_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($k['kategori_adi']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Fiyat (TL) <span class="required-star">*</span></label>
                            <div class="input-prefix-wrap">
                                <span class="input-prefix">₺</span>
                                <input type="number"
                                       name="fiyat"
                                       placeholder="0,00"
                                       step="0.01"
                                       min="0.01"
                                       value="<?= htmlspecialchars($_POST['fiyat'] ?? '') ?>"
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- ── AÇIKLAMA ────────────────────────── -->
                    <p class="form-section-title">Açıklama</p>

                    <div class="form-group">
                        <label>Ürün Açıklaması</label>
                        <textarea name="aciklama"
                                  placeholder="Örn: 925 Ayar Gümüş, el yapımı, ay taşı kolye. Her bir taş eşsizdir..."><?= htmlspecialchars($_POST['aciklama'] ?? '') ?></textarea>
                    </div>

                    <!-- ── STOK DURUMU ─────────────────────── -->
                    <p class="form-section-title">Stok Durumu</p>

                    <div class="form-group">
                        <input type="hidden" name="stok_durumu" id="stockInput" value="1">
                        <div class="stock-toggle" id="stockToggle">
                            <div class="stock-toggle-left">
                                <i class="fas fa-box-open stock-toggle-icon"></i>
                                <span class="stock-toggle-text" id="stockLabel">Stokta Var</span>
                            </div>
                            <div class="toggle-sw on" id="toggleSw"></div>
                        </div>
                    </div>

                    <!-- ── BUTONLAR ────────────────────────── -->
                    <div class="btn-row">
                        <button type="submit" class="btn-save">
                            <i class="fas fa-check"></i> Ürünü Kaydet
                        </button>
                        <a href="index.php" class="btn-cancel">
                            <i class="fas fa-times"></i> İptal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // ── Görsel önizleme & yükleme ────────────────────────────
    const uploadZone    = document.getElementById('uploadZone');
    const fileInput     = document.getElementById('fileInput');
    const previewImg    = document.getElementById('previewImg');
    const uploadFilename = document.getElementById('uploadFilename');

    // Tıklama ile dosya seç
    uploadZone.addEventListener('click', function(e) {
        if (!e.target.classList.contains('upload-change-btn')) {
            fileInput.click();
        }
    });

    // "Değiştir" butonu
    document.querySelector('.upload-change-btn')?.addEventListener('click', function(e) {
        e.stopPropagation();
        fileInput.click();
    });

    // Dosya seçildiğinde önizleme göster
    fileInput.addEventListener('change', function() {
        if (!this.files[0]) return;

        const file   = this.files[0];
        const reader = new FileReader();

        reader.onload = function(e) {
            previewImg.src    = e.target.result;
            uploadFilename.textContent = file.name;
            uploadZone.classList.add('has-image');
        };
        reader.readAsDataURL(file);
    });

    // Sürükle-bırak desteği
    uploadZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = 'var(--rose-dark)';
        this.style.background  = '#fce8ec';
    });

    uploadZone.addEventListener('dragleave', function() {
        this.style.borderColor = '';
        this.style.background  = '';
    });

    uploadZone.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.borderColor = '';
        this.style.background  = '';

        const droppedFile = e.dataTransfer.files[0];
        if (!droppedFile) return;

        // Sadece izin verilen türleri kabul et
        const izinliTipler = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!izinliTipler.includes(droppedFile.type)) {
            alert('Yalnızca JPG ve PNG dosyaları yüklenebilir.');
            return;
        }

        // DataTransfer ile fileInput'a ata
        const dt = new DataTransfer();
        dt.items.add(droppedFile);
        fileInput.files = dt.files;

        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            uploadFilename.textContent = droppedFile.name;
            uploadZone.classList.add('has-image');
        };
        reader.readAsDataURL(droppedFile);
    });

    // ── Stok toggle ──────────────────────────────────────────
    const stockToggle = document.getElementById('stockToggle');
    const toggleSw    = document.getElementById('toggleSw');
    const stockLabel  = document.getElementById('stockLabel');
    const stockInput  = document.getElementById('stockInput');

    stockToggle.addEventListener('click', function() {
        const isOn = toggleSw.classList.toggle('on');
        stockLabel.textContent = isOn ? 'Stokta Var' : 'Stokta Yok';
        stockInput.value       = isOn ? '1' : '0';
    });
</script>

</body>
</html>