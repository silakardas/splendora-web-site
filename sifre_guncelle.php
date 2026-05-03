<?php
/**
 * Splendora — Şifre Güncelleme Aracı
 * 1. Bu dosyayı proje klasörüne at
 * 2. Tarayıcıda aç: http://localhost/splendora/sifre_guncelle.php
 * 3. İşlem bittikten sonra HEMEN SİL
 */

include 'baglan.php';

$guncellendi = [];

$hesaplar = [
    'asel@gmail.com' => '1234asel',
    'okan@gmail.com' => '1234okan',
];

foreach ($hesaplar as $email => $duz_sifre) {
    $hash = password_hash($duz_sifre, PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE yoneticiler SET sifre = ? WHERE email = ?");
    $stmt->execute([$hash, $email]);
    if ($stmt->rowCount() > 0) {
        $guncellendi[] = $email;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Şifre Güncelleme</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 60px auto; padding: 20px; }
        .ok   { background: #e8f5ee; border: 1px solid #b2dfcc; border-radius: 10px; padding: 16px; color: #2e7d52; }
        .warn { background: #fff8e1; border: 1px solid #ffe082; border-radius: 10px; padding: 16px; color: #7a5e00; margin-top: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        td, th { padding: 10px 14px; border: 1px solid #ddd; font-size: 14px; }
        th { background: #f5f5f5; }
    </style>
</head>
<body>

<h2>Şifre Güncelleme</h2>

<?php if (!empty($guncellendi)): ?>
    <div class="ok">
        ✅ Aşağıdaki hesapların şifreleri başarıyla güncellendi:
        <table>
            <tr><th>E-posta</th><th>Şifre</th></tr>
            <?php foreach ($hesaplar as $email => $sifre): ?>
                <?php if (in_array($email, $guncellendi)): ?>
                <tr>
                    <td><?= htmlspecialchars($email) ?></td>
                    <td><?= htmlspecialchars($sifre) ?></td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </table>
    </div>
    <div class="warn">
        ⚠️ <strong>Bu dosyayı hemen silin!</strong><br>
        Şifreler güncellendi, bu sayfanın artık sunucuda durmaması gerekiyor.
    </div>
    <p style="margin-top:20px"><a href="login.php">→ Giriş sayfasına git</a></p>
<?php else: ?>
    <div class="warn">
        ⚠️ Hiçbir hesap güncellenemedi. E-posta adresleri veritabanında bulunamadı.<br>
        <code>baglan.php</code> bağlantısını ve veritabanını kontrol edin.
    </div>
<?php endif; ?>

</body>
</html>