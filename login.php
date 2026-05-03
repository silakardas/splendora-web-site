<?php
session_start();
include("baglan.php");

// Zaten giriş yaptıysa yönlendir
if (isset($_SESSION['admin_giris'])) {
    header("Location: index.php");
    exit;
}

$hata = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $sifre = $_POST['sifre'] ?? '';

    if ($email && $sifre) {
        $sorgu = $db->prepare("SELECT * FROM yoneticiler WHERE email = ?");
        $sorgu->execute([$email]);
        $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

        // password_verify ile güvenli şifre kontrolü
        if ($kullanici && password_verify($sifre, $kullanici['sifre'])) {
            $_SESSION['admin_giris'] = true;
            $_SESSION['admin_email'] = $kullanici['email'];
            header("Location: index.php");
            exit;
        } else {
            $hata = "E-posta veya şifre hatalı!";
        }
    } else {
        $hata = "Tüm alanları doldurun.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Splendora | Giriş</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=Poppins:wght@300;400;500;600&display=swap');

        :root {
            --pink:      #fdf1f3;
            --rose:      #e8c4c7;
            --rose-dark: #c9a2a8;
            --border:    #ecdede;
            --text:      #2e2222;
            --muted:     #999;
            --bg:        #faf8f8;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 30px rgba(201,162,168,0.12);
        }

        .login-logo {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            letter-spacing: 8px;
            color: var(--rose-dark);
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 6px;
        }

        .login-sub {
            text-align: center;
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 36px;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #f5c5c5;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 12px;
            color: #e07070;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 7px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 11px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            background: var(--bg);
            color: var(--text);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus {
            border-color: var(--rose-dark);
            box-shadow: 0 0 0 3px rgba(201,162,168,0.12);
        }

        .btn-login {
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
            margin-top: 6px;
        }

        .btn-login:hover {
            background: #ddb0b4;
            box-shadow: 0 6px 18px rgba(201,162,168,0.35);
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            color: var(--muted);
            text-decoration: none;
            letter-spacing: 1px;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--rose-dark); }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-logo">Splendora</div>
    <div class="login-sub">Admin Paneli</div>

    <?php if ($hata): ?>
        <div class="error-box"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($hata) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label>E-posta</label>
            <input type="email" name="email" placeholder="admin@splendora.com"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Şifre</label>
            <input type="password" name="sifre" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt" style="margin-right:8px"></i>Giriş Yap
        </button>
    </form>
    <a href="anasayfa.php" class="back-link">← Siteye Dön</a>
</div>
</body>
</html>