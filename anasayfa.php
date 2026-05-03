<?php include 'baglan.php'; ?>
<?php
// Tüm ürünleri + kategorileri çek
$urunler_tumu = $db->query("
    SELECT u.*, k.kategori_adi
    FROM urunler u
    LEFT JOIN kategoriler k ON u.kategori_id = k.kategori_id
    WHERE u.stok > 0
    ORDER BY u.urun_id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$kategoriler = $db->query("SELECT * FROM kategoriler ORDER BY kategori_id")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Splendora | Jewelry</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Cormorant+Garamond:wght@300;400;500&family=Poppins:wght@300;400;500&display=swap');

        html { scroll-behavior: smooth; }

        :root {
            --main-pink:   #fdf0f4;
            --button-bg:   #e8c4c7;
            --text-color:  #4a4a4a;
            --header-height: 75px;
            --logo-color:  #c9a2a8;
            --accent-pink: #f9f0f2;
            --border-color:#ecdede;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            background-color: #fff;
            overflow-x: hidden;
        }

        /* --- HEADER --- */
        header {
            height: var(--header-height);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 4%;
            background: rgba(255,255,255,0.97);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 400;
            letter-spacing: 8px;
            color: var(--logo-color);
            text-decoration: none;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        nav { flex: 1; display: flex; justify-content: center; }

        nav ul {
            list-style: none;
            display: flex;
            gap: 45px;
            margin: 0;
            padding: 0;
        }

        nav ul li a {
            text-decoration: none;
            color: #555;
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 2.5px;
            transition: color 0.3s;
            position: relative;
            padding-bottom: 4px;
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 0; height: 1px;
            background: var(--logo-color);
            transition: width 0.3s ease;
        }

        nav ul li a:hover { color: var(--logo-color); }
        nav ul li a:hover::after { width: 100%; }

        .header-right { display: flex; align-items: center; gap: 20px; }

        .header-right i {
            font-size: 18px;
            cursor: pointer;
            color: #555;
            transition: color 0.3s;
        }
        .header-right i:hover { color: var(--logo-color); }

        /* Sepet ikonu badge */
        .cart-btn-wrap {
            position: relative;
            cursor: pointer;
        }
        .cart-btn-wrap i {
            font-size: 18px;
            color: #555;
            transition: color 0.3s;
        }
        .cart-btn-wrap:hover i { color: var(--logo-color); }

        .cart-badge {
            position: absolute;
            top: -7px;
            right: -8px;
            background: var(--logo-color);
            color: #fff;
            font-size: 9px;
            font-weight: 700;
            min-width: 17px;
            height: 17px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            display: none;
        }

        /* --- ARAMA OVERLAY --- */
        .search-overlay {
            position: fixed;
            inset: 0;
            background: rgba(253, 240, 244, 0.92);
            backdrop-filter: blur(16px);
            z-index: 2000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .search-overlay.active { opacity: 1; pointer-events: all; }

        .search-overlay-inner {
            width: 90%;
            max-width: 620px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 28px;
        }

        .search-overlay-title {
            font-family: 'Playfair Display', serif;
            font-size: 13px;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--logo-color);
        }

        .search-input-row {
            width: 100%;
            display: flex;
            align-items: center;
            border-bottom: 1.5px solid var(--logo-color);
            padding-bottom: 10px;
            gap: 14px;
        }

        .search-input-row i { font-size: 18px; color: var(--logo-color); }

        #searchInput {
            flex: 1;
            border: none;
            background: transparent;
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 400;
            color: #444;
            outline: none;
            letter-spacing: 1.5px;
        }

        #searchInput::placeholder { color: #cbb4b8; font-style: italic; }

        .search-close {
            font-size: 22px;
            color: #aaa;
            cursor: pointer;
            transition: color 0.3s, transform 0.3s;
            background: none;
            border: none;
            padding: 0;
        }
        .search-close:hover { color: var(--logo-color); transform: rotate(90deg); }

        .search-results {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: 280px;
            overflow-y: auto;
        }

        .search-result-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            color: inherit;
        }

        .search-result-item:hover {
            border-color: var(--logo-color);
            box-shadow: 0 4px 14px rgba(201,162,168,0.18);
            transform: translateX(4px);
        }

        .search-result-item i { color: var(--logo-color); font-size: 14px; width: 18px; text-align: center; }
        .search-result-item span { font-size: 12px; letter-spacing: 2px; text-transform: uppercase; color: #555; font-weight: 500; }
        .search-no-result { text-align: center; font-family: 'Cormorant Garamond', serif; font-size: 16px; color: #bbb; letter-spacing: 1.5px; font-style: italic; }

        /* --- SEPETİM POPUP --- */
        .cart-overlay {
            position: fixed;
            inset: 0;
            background: rgba(46, 34, 34, 0.35);
            z-index: 3000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }
        .cart-overlay.active { opacity: 1; pointer-events: all; }

        .cart-panel {
            position: fixed;
            top: 0; right: 0; bottom: 0;
            width: 420px;
            max-width: 100vw;
            background: #fff;
            z-index: 3001;
            display: flex;
            flex-direction: column;
            transform: translateX(100%);
            transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: -8px 0 40px rgba(201,162,168,0.18);
        }
        .cart-panel.active { transform: translateX(0); }

        .cart-panel-header {
            padding: 26px 28px 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--main-pink);
        }

        .cart-panel-title {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--logo-color);
        }

        .cart-close-btn {
            background: none;
            border: none;
            font-size: 20px;
            color: #aaa;
            cursor: pointer;
            transition: color 0.2s, transform 0.2s;
            padding: 0;
        }
        .cart-close-btn:hover { color: var(--logo-color); transform: rotate(90deg); }

        .cart-items-wrap {
            flex: 1;
            overflow-y: auto;
            padding: 20px 28px;
        }

        .cart-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            gap: 14px;
            color: #ccc;
        }
        .cart-empty-state i { font-size: 48px; }
        .cart-empty-state p {
            font-family: 'Cormorant Garamond', serif;
            font-size: 16px;
            letter-spacing: 2px;
            font-style: italic;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid #faf5f5;
        }
        .cart-item:last-child { border-bottom: none; }

        .cart-item-img {
            width: 64px; height: 64px;
            border-radius: 12px;
            background: var(--accent-pink);
            border: 1px solid var(--border-color);
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--logo-color);
            font-size: 20px;
        }
        .cart-item-img img { width: 100%; height: 100%; object-fit: cover; }

        .cart-item-info { flex: 1; min-width: 0; }
        .cart-item-name {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cart-item-cat { font-size: 10px; color: #aaa; letter-spacing: 1.5px; text-transform: uppercase; }

        .cart-item-right { display: flex; flex-direction: column; align-items: flex-end; gap: 8px; }
        .cart-item-price { font-size: 13px; font-weight: 600; white-space: nowrap; }

        .cart-qty-row { display: flex; align-items: center; gap: 8px; }
        .cart-qty-btn {
            width: 24px; height: 24px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            background: #fff;
            font-size: 13px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: #777;
            transition: all 0.2s;
            padding: 0;
        }
        .cart-qty-btn:hover { border-color: var(--logo-color); color: var(--logo-color); }
        .cart-qty-num { font-size: 13px; font-weight: 600; min-width: 20px; text-align: center; }

        .cart-remove-btn {
            background: none;
            border: none;
            font-size: 12px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.2s;
            padding: 0;
        }
        .cart-remove-btn:hover { color: #e07070; }

        .cart-panel-footer {
            padding: 20px 28px 28px;
            border-top: 1px solid var(--border-color);
            background: var(--main-pink);
        }

        .cart-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .cart-total-label {
            font-size: 11px;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: #888;
        }
        .cart-total-price {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--logo-color);
            font-weight: 500;
        }

        .btn-checkout {
            width: 100%;
            padding: 15px;
            background: var(--button-bg);
            border: none;
            border-radius: 14px;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #555;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-checkout:hover {
            background: #ddb0b4;
            box-shadow: 0 6px 18px rgba(201,162,168,0.35);
            transform: translateY(-2px);
        }

        /* Sepete ekle toast */
        .add-toast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(80px);
            background: #2e2222;
            color: #fff;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 12px;
            letter-spacing: 1.5px;
            z-index: 9999;
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s;
            opacity: 0;
            white-space: nowrap;
        }
        .add-toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        /* --- HERO BANNER --- */
        .hero-container { padding: 25px 4%; }

        .hero-banner {
            background: linear-gradient(135deg, #fff8f9 0%, #fdf0f4 60%, #fce8ec 100%);
            border: 1px solid var(--border-color);
            border-radius: 32px;
            display: flex;
            align-items: center;
            padding: 35px 55px;
            position: relative;
            min-height: 290px;
            overflow: hidden;
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            top: -50px; right: 30%;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(201,162,168,0.12) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero-left {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            width: 32%;
            padding-left: 10px;
        }

        .promo-wrapper { display: flex; align-items: center; gap: 18px; }
        .hero-logo-box img { width: 160px; height: auto; }

        .hero-promo-text { font-family: 'Playfair Display', serif; text-align: left; }

        .hero-promo-text h2 {
            font-size: 38px;
            margin: 0;
            line-height: 1.1;
            font-weight: 600;
            color: #c9a2a8;
            text-shadow: 0 2px 8px rgba(201,162,168,0.2);
        }

        .hero-promo-desc {
            font-family: 'Cormorant Garamond', serif;
            font-size: 15px;
            text-align: left;
            margin-top: 22px;
            color: #7a6060;
            letter-spacing: 1.5px;
            line-height: 1.7;
            font-weight: 500;
        }

        .hero-right {
            width: 68%;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding-right: 10px;
        }

        .hero-jewelry-img {
            max-height: 240px;
            width: auto;
            object-fit: contain;
            mix-blend-mode: multiply;
            filter: drop-shadow(0px 10px 20px rgba(201,162,168,0.35));
            transition: transform 0.4s ease;
        }

        .hero-jewelry-img:hover { transform: scale(1.03) translateY(-6px); }

        /* --- KATEGORİLER --- */
        section {
            scroll-margin-top: var(--header-height);
            padding: 55px 4%;
        }

        .section-title {
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            letter-spacing: 5px;
            text-transform: uppercase;
            margin-bottom: 45px;
            font-weight: 400;
            color: #444;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 50px; height: 1px;
            background: var(--logo-color);
            margin: 14px auto 0;
        }

        .cat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }

        .cat-card {
            background: var(--accent-pink);
            padding: 35px 20px 28px;
            text-align: center;
            transition: all 0.35s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            border-radius: 24px;
            border: 2px solid transparent;
        }

        .cat-card:hover, .cat-card.active-cat {
            background: #fff;
            border-color: var(--logo-color);
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(201,162,168,0.18);
        }

        .cat-card img { height: 145px; margin-bottom: 22px; object-fit: contain; transition: transform 0.35s ease; }
        .cat-card:hover img, .cat-card.active-cat img { transform: scale(1.05); }

        .cat-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 13px;
            letter-spacing: 3.5px;
            margin: 0;
            font-weight: 500;
            color: #555;
        }

        /* --- ÜRÜNLER --- */
        #koleksiyonlar { background-color: #fdfafb; }

        /* Filtre tabs */
        .prod-filter {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 36px;
            flex-wrap: wrap;
        }

        .prod-filter-btn {
            padding: 8px 20px;
            border-radius: 50px;
            border: 1px solid var(--border-color);
            background: transparent;
            font-family: 'Poppins', sans-serif;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #888;
            cursor: pointer;
            transition: all 0.25s;
        }

        .prod-filter-btn:hover,
        .prod-filter-btn.active {
            background: var(--button-bg);
            border-color: var(--button-bg);
            color: #555;
            box-shadow: 0 4px 12px rgba(201,162,168,0.25);
        }

        .prod-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 22px; }

        .prod-card {
            background: #fff;
            border-radius: 22px;
            padding: 16px;
            text-align: left;
            border: 1px solid var(--border-color);
            transition: box-shadow 0.3s, transform 0.3s;
        }

        .prod-card:hover {
            box-shadow: 0 10px 28px rgba(201,162,168,0.15);
            transform: translateY(-4px);
        }

        .prod-img-box {
            background: #f5eeec;
            border-radius: 18px;
            height: 185px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            position: relative;
            overflow: hidden;
        }

        .prod-img-box::before {
            content: '\f3ff';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 36px;
            color: #e0d0d0;
            position: absolute;
        }

        .prod-img {
            max-height: 78%;
            max-width: 78%;
            position: absolute;
            object-fit: contain;
            transition: transform 0.4s ease;
            z-index: 1;
        }

        .prod-card:hover .prod-img { transform: scale(1.08); }

        .prod-info { padding: 0 5px; }

        .prod-info h4 {
            margin: 5px 0 3px;
            font-size: 13px;
            font-family: 'Playfair Display', serif;
            font-weight: 500;
            letter-spacing: 1.5px;
            color: #444;
        }

        .prod-info small { color: #aaa; font-size: 10px; letter-spacing: 1.5px; }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 5px;
            margin: 12px 0 10px;
            font-weight: 500;
            font-size: 14px;
            color: #555;
        }

        .price-row i { color: #f0c040; font-size: 15px; }

        .btn-action {
            background: var(--button-bg);
            border: none;
            padding: 13px 0;
            width: 100%;
            border-radius: 14px;
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s;
            letter-spacing: 2px;
            color: #555;
            text-transform: uppercase;
        }

        .btn-action:hover {
            background: #ddb0b4;
            color: #333;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(201,162,168,0.3);
        }

        .btn-action:active { transform: scale(0.97); }

        /* Boş durum */
        .prod-empty {
            grid-column: 1/-1;
            text-align: center;
            padding: 60px 0;
            color: #ccc;
        }
        .prod-empty i { font-size: 44px; margin-bottom: 14px; display: block; }
        .prod-empty p { font-family: 'Cormorant Garamond', serif; font-size: 16px; font-style: italic; letter-spacing: 2px; }

        /* --- FOOTER --- */
        footer {
            background-color: var(--main-pink);
            padding: 28px 4%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--border-color);
        }

        .footer-left { display: flex; flex-direction: column; gap: 14px; }
        .socials { display: flex; gap: 22px; font-size: 20px; }

        .socials i {
            color: var(--logo-color);
            cursor: pointer;
            transition: color 0.3s, transform 0.3s;
        }
        .socials i:hover { color: #a07070; transform: scale(1.15); }

        .location { display: flex; align-items: center; gap: 8px; font-weight: 400; font-size: 12px; letter-spacing: 1.5px; color: #888; }
        .location i { color: var(--logo-color); font-size: 15px; }

        .footer-nav {
            display: flex;
            justify-content: center;
            gap: 45px;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 2.5px;
            color: #777;
        }

        .footer-nav span { cursor: pointer; transition: color 0.3s; }
        .footer-nav span:hover { color: var(--logo-color); }

        .footer-cart { display: flex; align-items: center; gap: 14px; }
        .cart-icon { font-size: 22px; color: #888; }

        .sepet-pill {
            background: var(--button-bg);
            padding: 12px 45px;
            border-radius: 12px;
            font-weight: 500;
            cursor: pointer;
            color: #555;
            transition: all 0.3s;
            letter-spacing: 2.5px;
            font-size: 12px;
            text-transform: uppercase;
            border: none;
            font-family: 'Poppins', sans-serif;
        }
        .sepet-pill:hover { background: #ddb0b4; box-shadow: 0 4px 14px rgba(201,162,168,0.3); }

        @media (max-width: 1100px) { nav ul { gap: 28px; } }

        @media (max-width: 900px) {
            nav { display: none; }
            .prod-grid, .cat-grid { grid-template-columns: repeat(2, 1fr); }
            footer { flex-direction: column; gap: 25px; text-align: center; }
            .footer-left { align-items: center; }
            .hero-banner { flex-direction: column; padding: 30px 22px; }
            .hero-left { width: 100%; align-items: center; padding-left: 0; margin-bottom: 28px; }
            .promo-wrapper { justify-content: center; }
            .hero-promo-text, .hero-promo-desc { text-align: center; }
            .hero-right { width: 100%; justify-content: center; padding-right: 0; }
            .hero-jewelry-img { max-height: 160px; }
            .cart-panel { width: 100vw; }
        }

        @media (max-width: 576px) {
            .prod-grid, .cat-grid { grid-template-columns: 1fr; }
            .footer-nav { flex-direction: column; gap: 14px; }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header>
    <a href="anasayfa.php" class="logo">Splendora</a>
    <nav>
        <ul>
            <li><a href="anasayfa.php">Ana Sayfa</a></li>
            <li><a href="#kategoriler">Kategoriler</a></li>
            <li><a href="#koleksiyonlar">Koleksiyonlar</a></li>
            <li><a href="hakkimizda.php">Hakkımızda</a></li>
            <li><a href="#iletisim">İletişim</a></li>
        </ul>
    </nav>
    <div class="header-right">
        <i class="fas fa-search" id="searchIconBtn"></i>
        <div class="cart-btn-wrap" id="cartOpenBtn">
            <i class="fas fa-shopping-bag"></i>
            <span class="cart-badge" id="cartBadge">0</span>
        </div>
    </div>
</header>

<!-- HERO -->
<div class="hero-container">
    <div class="hero-banner">
        <div class="hero-left">
            <div class="promo-wrapper">
                <div class="hero-logo-box">
                    <img src="img/logo.png" alt="Splendora Logo">
                </div>
                <div class="hero-promo-text">
                    <h2>%40<br>İNDİRİM</h2>
                </div>
            </div>
            <div class="hero-promo-desc">
                EN TREND PARÇALARDA SEZON<br>SONU İNDİRİMİNİ KAÇIRMAYIN
            </div>
        </div>
        <div class="hero-right">
            <img src="img/2.png" alt="Takı Koleksiyonu" class="hero-jewelry-img">
        </div>
    </div>
</div>

<!-- KATEGORİLER -->
<section id="kategoriler">
    <h2 class="section-title">Kategorilerimiz</h2>
    <div class="cat-grid">
        <a href="#koleksiyonlar" class="cat-card" data-kat="0" onclick="filterByKat(0, this)">
            <img src="img/yüzük2.png" alt="Yüzük">
            <h3>YÜZÜK</h3>
        </a>
        <a href="#koleksiyonlar" class="cat-card" data-kat="1" onclick="filterByKat(1, this)">
            <img src="img/küpe2.png" alt="Küpe">
            <h3>KÜPE</h3>
        </a>
        <a href="#koleksiyonlar" class="cat-card" data-kat="2" onclick="filterByKat(2, this)">
            <img src="img/kolye2.png" alt="Kolye">
            <h3>KOLYE</h3>
        </a>
        <a href="#koleksiyonlar" class="cat-card" data-kat="3" onclick="filterByKat(3, this)">
            <img src="img/bileklik.png" alt="Bileklik">
            <h3>BİLEKLİK</h3>
        </a>
    </div>
</section>

<!-- ÜRÜNLER -->
<section id="koleksiyonlar">
    <h2 class="section-title">Öne Çıkan Ürünler</h2>

    <!-- Filtre butonları -->
    <div class="prod-filter">
        <button class="prod-filter-btn active" data-filter="hepsi" onclick="filterProds('hepsi', this)">Tümü</button>
        <?php foreach ($kategoriler as $k): ?>
        <button class="prod-filter-btn" data-filter="<?= $k['kategori_id'] ?>" onclick="filterProds('<?= $k['kategori_id'] ?>', this)">
            <?= htmlspecialchars($k['kategori_adi']) ?>
        </button>
        <?php endforeach; ?>
    </div>

    <div class="prod-grid" id="prodGrid">
        <?php if (empty($urunler_tumu)): ?>
            <div class="prod-empty">
                <i class="fas fa-gem"></i>
                <p>Henüz ürün eklenmedi.</p>
            </div>
        <?php else: ?>
            <?php foreach ($urunler_tumu as $u): ?>
            <div class="prod-card" data-kat="<?= $u['kategori_id'] ?>">
                <div class="prod-img-box">
                    <?php if (!empty($u['gorsel'])): ?>
                        <img src="uploads/<?= htmlspecialchars($u['gorsel']) ?>"
                             alt="<?= htmlspecialchars($u['urun_adi']) ?>" class="prod-img">
                    <?php else: ?>
                        <i class="fas fa-gem" style="font-size:40px;color:#e8c4c7;position:relative;z-index:1;"></i>
                    <?php endif; ?>
                </div>
                <div class="prod-info">
                    <h4><?= htmlspecialchars($u['urun_adi']) ?></h4>
                    <small><?= htmlspecialchars($u['kategori_adi'] ?? '') ?></small>
                </div>
                <div class="price-row">
                    <span><?= number_format($u['fiyat'], 2, ',', '.') ?> ₺</span>
                    <i class="fas fa-star"></i>
                </div>
                <button class="btn-action"
                    onclick="addToCart({
                        id: <?= $u['urun_id'] ?>,
                        adi: '<?= addslashes(htmlspecialchars($u['urun_adi'])) ?>',
                        fiyat: <?= $u['fiyat'] ?>,
                        gorsel: '<?= htmlspecialchars($u['gorsel'] ?? '') ?>',
                        kat: '<?= htmlspecialchars($u['kategori_adi'] ?? '') ?>'
                    })">
                    <i class="fas fa-shopping-bag" style="margin-right:6px;font-size:11px;"></i>Sepete Ekle
                </button>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- FOOTER -->
<footer id="iletisim">
    <div class="footer-left">
        <div class="socials">
            <i class="fab fa-instagram" title="Instagram"></i>
            <i class="fab fa-pinterest" title="Pinterest"></i>
            <i class="fab fa-tiktok" title="TikTok"></i>
        </div>
        <div class="location">
            <i class="fas fa-map-marker-alt"></i>
            Adapazarı, Sakarya — Türkiye
        </div>
    </div>

    <nav class="footer-nav">
        <span onclick="window.location='anasayfa.php'">Ana Sayfa</span>
        <span onclick="window.location='anasayfa.php#kategoriler'">Kategoriler</span>
        <span onclick="window.location='anasayfa.php#koleksiyonlar'">Koleksiyonlar</span>
        <span onclick="window.location='hakkimizda.php'">Hakkımızda</span>
        <span onclick="document.getElementById('iletisim').scrollIntoView({behavior:'smooth'})">İletişim</span>
    </nav>

    <div class="footer-cart">
        <i class="fas fa-shopping-bag cart-icon"></i>
        <button class="sepet-pill" onclick="openCart()">Sepetim</button>
    </div>
</footer>

<!-- ARAMA OVERLAY -->
<div class="search-overlay" id="searchOverlay">
    <div class="search-overlay-inner">
        <span class="search-overlay-title">Ne arıyorsunuz?</span>
        <div class="search-input-row">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Kolye, yüzük, küpe...">
            <button class="search-close" id="searchClose"><i class="fas fa-times"></i></button>
        </div>
        <div class="search-results" id="searchResults"></div>
    </div>
</div>

<!-- SEPETİM PANEL -->
<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-panel" id="cartPanel">
    <div class="cart-panel-header">
        <span class="cart-panel-title">Sepetim</span>
        <button class="cart-close-btn" onclick="closeCart()"><i class="fas fa-times"></i></button>
    </div>
    <div class="cart-items-wrap" id="cartItemsWrap">
        <!-- JS ile doldurulur -->
    </div>
    <div class="cart-panel-footer" id="cartFooter" style="display:none;">
        <div class="cart-total-row">
            <span class="cart-total-label">Toplam</span>
            <span class="cart-total-price" id="cartTotalPrice">0,00 ₺</span>
        </div>
        <button class="btn-checkout">
            <i class="fas fa-lock" style="margin-right:8px;font-size:10px;"></i>
            Siparişi Tamamla
        </button>
    </div>
</div>

<!-- TOAST -->
<div class="add-toast" id="addToast">
    <i class="fas fa-check" style="margin-right:8px;color:#7abf9a;"></i>
    Ürün sepete eklendi
</div>

<script>
/* ══════════════════════════════════════════
   ARAMA
══════════════════════════════════════════ */
const searchData = [
    { label: 'Yüzük',         icon: 'fa-ring',        href: '#kategoriler' },
    { label: 'Küpe',          icon: 'fa-gem',          href: '#kategoriler' },
    { label: 'Kolye',         icon: 'fa-link',         href: '#kategoriler' },
    { label: 'Bileklik',      icon: 'fa-circle',       href: '#kategoriler' },
    { label: 'Koleksiyonlar', icon: 'fa-layer-group',  href: '#koleksiyonlar' },
    { label: 'Hakkımızda',    icon: 'fa-info-circle',  href: 'hakkimizda.php' },
    { label: 'İletişim',      icon: 'fa-envelope',     href: '#iletisim' },
];

const overlay    = document.getElementById('searchOverlay');
const input      = document.getElementById('searchInput');
const resultsBox = document.getElementById('searchResults');
const closeBtn   = document.getElementById('searchClose');

document.getElementById('searchIconBtn').addEventListener('click', () => {
    overlay.classList.add('active');
    input.value = '';
    renderResults('');
    setTimeout(() => input.focus(), 100);
});

function closeOverlay() { overlay.classList.remove('active'); }

closeBtn.addEventListener('click', closeOverlay);
overlay.addEventListener('click', e => { if (e.target === overlay) closeOverlay(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeOverlay(); closeCart(); } });
input.addEventListener('input', () => renderResults(input.value.trim().toLowerCase()));

function renderResults(query) {
    const filtered = query === '' ? searchData : searchData.filter(item =>
        item.label.toLowerCase().includes(query) ||
        item.label.toLocaleLowerCase('tr').includes(query)
    );

    if (filtered.length === 0) {
        resultsBox.innerHTML = '<p class="search-no-result">Sonuç bulunamadı...</p>';
        return;
    }

    resultsBox.innerHTML = filtered.map(item => `
        <a class="search-result-item" href="${item.href}" onclick="closeOverlay()">
            <i class="fas ${item.icon}"></i>
            <span>${item.label}</span>
        </a>
    `).join('');
}

/* ══════════════════════════════════════════
   KATEGORİ FİLTRE — kategori kartları
══════════════════════════════════════════ */
const katNames = <?= json_encode(array_column($kategoriler, 'kategori_adi')) ?>;

function filterByKat(idx, el) {
    // aktif stil
    document.querySelectorAll('.cat-card').forEach(c => c.classList.remove('active-cat'));
    el.classList.add('active-cat');

    // karşılık gelen kategori id'sini bul (sıra indexine göre)
    const katBtn = document.querySelectorAll('.prod-filter-btn')[idx + 1]; // +1 çünkü "Tümü" var
    if (katBtn) {
        const filterId = katBtn.dataset.filter;
        filterProds(filterId, katBtn);
    }
}

/* ══════════════════════════════════════════
   ÜRÜN FİLTRE
══════════════════════════════════════════ */
function filterProds(filterVal, btnEl) {
    // Buton aktif durumu
    document.querySelectorAll('.prod-filter-btn').forEach(b => b.classList.remove('active'));
    btnEl.classList.add('active');

    // Kart göster/gizle
    const cards = document.querySelectorAll('#prodGrid .prod-card');
    let anyVisible = false;

    cards.forEach(card => {
        if (filterVal === 'hepsi' || card.dataset.kat == filterVal) {
            card.style.display = '';
            anyVisible = true;
        } else {
            card.style.display = 'none';
        }
    });

    // Boş durum
    let emptyEl = document.querySelector('#prodGrid .prod-empty');
    if (!anyVisible) {
        if (!emptyEl) {
            emptyEl = document.createElement('div');
            emptyEl.className = 'prod-empty';
            emptyEl.innerHTML = '<i class="fas fa-gem"></i><p>Bu kategoride ürün bulunamadı.</p>';
            document.getElementById('prodGrid').appendChild(emptyEl);
        }
        emptyEl.style.display = '';
    } else if (emptyEl) {
        emptyEl.style.display = 'none';
    }

    // Kategori kartlarının aktif stilini güncelle (filtre tabından tıklandıysa)
    if (filterVal !== 'hepsi') {
        // ilgili kat kartını aktif yap
        const filterBtns = document.querySelectorAll('.prod-filter-btn');
        filterBtns.forEach((b, i) => {
            if (b.dataset.filter == filterVal) {
                const catCards = document.querySelectorAll('.cat-card');
                if (catCards[i - 1]) {
                    catCards.forEach(c => c.classList.remove('active-cat'));
                    catCards[i - 1].classList.add('active-cat');
                }
            }
        });
    } else {
        document.querySelectorAll('.cat-card').forEach(c => c.classList.remove('active-cat'));
    }
}

/* ══════════════════════════════════════════
   SEPETİM — localStorage tabanlı
══════════════════════════════════════════ */
let cart = JSON.parse(localStorage.getItem('splendora_cart') || '[]');

function saveCart() {
    localStorage.setItem('splendora_cart', JSON.stringify(cart));
    renderBadge();
    renderCartPanel();
}

function renderBadge() {
    const total = cart.reduce((s, i) => s + i.qty, 0);
    const badge = document.getElementById('cartBadge');
    badge.textContent = total;
    badge.style.display = total > 0 ? 'flex' : 'none';
}

function addToCart(urun) {
    const existing = cart.find(i => i.id === urun.id);
    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ ...urun, qty: 1 });
    }
    saveCart();
    showToast();
}

function removeFromCart(id) {
    cart = cart.filter(i => i.id !== id);
    saveCart();
}

function changeQty(id, delta) {
    const item = cart.find(i => i.id === id);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) {
        cart = cart.filter(i => i.id !== id);
    }
    saveCart();
}

function renderCartPanel() {
    const wrap   = document.getElementById('cartItemsWrap');
    const footer = document.getElementById('cartFooter');

    if (cart.length === 0) {
        wrap.innerHTML = `
            <div class="cart-empty-state">
                <i class="fas fa-shopping-bag"></i>
                <p>Sepetin henüz boş</p>
            </div>`;
        footer.style.display = 'none';
        return;
    }

    footer.style.display = '';

    wrap.innerHTML = cart.map(item => `
        <div class="cart-item">
            <div class="cart-item-img">
                ${item.gorsel
                    ? `<img src="uploads/${item.gorsel}" alt="${item.adi}">`
                    : `<i class="fas fa-gem"></i>`}
            </div>
            <div class="cart-item-info">
                <div class="cart-item-name">${item.adi}</div>
                <div class="cart-item-cat">${item.kat}</div>
            </div>
            <div class="cart-item-right">
                <div class="cart-item-price">${(item.fiyat * item.qty).toLocaleString('tr-TR', {minimumFractionDigits:2})} ₺</div>
                <div class="cart-qty-row">
                    <button class="cart-qty-btn" onclick="changeQty(${item.id}, -1)">−</button>
                    <span class="cart-qty-num">${item.qty}</span>
                    <button class="cart-qty-btn" onclick="changeQty(${item.id}, +1)">+</button>
                </div>
                <button class="cart-remove-btn" onclick="removeFromCart(${item.id})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `).join('');

    const total = cart.reduce((s, i) => s + i.fiyat * i.qty, 0);
    document.getElementById('cartTotalPrice').textContent =
        total.toLocaleString('tr-TR', { minimumFractionDigits: 2 }) + ' ₺';
}

function openCart() {
    renderCartPanel();
    document.getElementById('cartOverlay').classList.add('active');
    document.getElementById('cartPanel').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeCart() {
    document.getElementById('cartOverlay').classList.remove('active');
    document.getElementById('cartPanel').classList.remove('active');
    document.body.style.overflow = '';
}

document.getElementById('cartOpenBtn').addEventListener('click', openCart);

/* Toast */
let toastTimer;
function showToast() {
    const toast = document.getElementById('addToast');
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 2200);
}

// Sayfa yüklenince badge göster
renderBadge();
</script>

</body>
</html>