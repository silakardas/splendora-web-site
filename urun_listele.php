<?php
session_start();
if (!isset($_SESSION['admin_giris'])) {
    header("Location: login.php");
    exit;
}

// 1. Veritabanı bağlantısını dahil et
include 'baglan.php';

// 2. Veritabanından ürünleri çek — en son eklenenler önce (ORDER BY DESC)
//    Meydan Okuma: WHERE stok > 0 yerine tüm ürünler görünsün (admin sayfası)
$sorgu = $db->prepare("
    SELECT u.*, k.kategori_adi 
    FROM urunler u 
    LEFT JOIN kategoriler k ON u.kategori_id = k.kategori_id 
    ORDER BY u.urun_id DESC
");
$sorgu->execute();
$urunler = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Splendora - Ürün Listesi</title>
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

        /* İçerik Alanı */
        .content { padding: 36px; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        /* Butonlar */
        .btn-add { background: var(--rose-dark); color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 0.9rem; transition: background 0.2s; }
        .btn-add:hover { background: #b89196; }

        /* Tablo */
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 20px rgba(201,162,168,0.08); }
        th { background: var(--pink); padding: 15px; text-align: left; color: var(--rose-dark); font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 15px; border-bottom: 1px solid var(--border); font-size: 14px; }
        
        /* Resim düzenlemesi */
        img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        
        .actions a { margin-right: 10px; color: var(--rose-dark); text-decoration: none; font-size: 0.9rem; font-weight: bold; }
        .actions a:hover { color: var(--danger); }

        @media (max-width: 900px) {
            .sidebar { display: none; }
            .main    { margin-left: 0; }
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
            <i class="fas fa-list"></i> Ürün Yönetimi
        </a>
        <a href="urun_ekle.php" class="nav-item">
            <i class="fas fa-plus-circle"></i> Ürün Ekle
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
        <h1 class="topbar-title">Ürün Listesi</h1>
    </div>

    <div class="content">
        <div class="header">
            <a href="urun_ekle.php" class="btn-add">+ Yeni Ürün Ekle</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Görsel</th>
                    <th>ID</th>
                    <th>Ürün Adı</th>
                    <th>Kategori</th>
                    <th>Fiyat</th>
                    <th>Stok</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($urunler as $urun): ?>
                <tr>
                    <td><img src="uploads/<?php echo htmlspecialchars($urun['gorsel']); ?>" alt="Ürün Görseli" onerror="this.style.display='none'"></td>
                    <td><?php echo $urun['urun_id']; ?></td>
                    <td><?php echo htmlspecialchars($urun['urun_adi']); ?></td>
                    <td><?php echo htmlspecialchars($urun['kategori_adi'] ?? '-'); ?></td>
                    <td><?php echo number_format($urun['fiyat'], 2, ',', '.'); ?> ₺</td>
                    <td>
                        <span style="color:<?php echo $urun['stok'] > 0 ? '#7abf9a' : '#e07070'; ?>; font-weight:600;">
                            <?php echo $urun['stok'] > 0 ? '✅ Stokta Var' : '❌ Stokta Yok'; ?>
                        </span>
                    </td>
                    <td class="actions">
                        <a href="index.php?stok=<?php echo $urun['urun_id']; ?>&val=<?php echo $urun['stok'] > 0 ? 0 : 1; ?>" title="<?php echo $urun['stok'] > 0 ? 'Stoktan Kaldır' : 'Stoğa Ekle'; ?>">
                            <?php echo $urun['stok'] > 0 ? '👁 Pasif Yap' : '✅ Aktif Yap'; ?>
                        </a>
                        <a href="index.php?sil=<?php echo $urun['urun_id']; ?>" onclick="return confirm('Bu ürünü silmek istediğine emin misin?')" style="color:#e07070">Sil</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>