<?php include 'baglan.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Splendora | Hakkımızda</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,600&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Poppins:wght@300;400;500&display=swap');

        html { scroll-behavior: smooth; }

        :root {
            --main-pink:   #fdf0f4;
            --button-bg:   #e8c4c7;
            --text-color:  #4a4a4a;
            --header-height: 75px;
            --logo-color:  #c9a2a8;
            --accent-pink: #f9f0f2;
            --border-color:#ecdede;
            --dark:        #2e2222;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            background-color: #fff;
            overflow-x: hidden;
        }

        /* ── HEADER ── */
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
        nav ul { list-style: none; display: flex; gap: 45px; margin: 0; padding: 0; }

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

        nav ul li a:hover,
        nav ul li a.active { color: var(--logo-color); }
        nav ul li a:hover::after,
        nav ul li a.active::after { width: 100%; }

        .header-right { display: flex; align-items: center; gap: 20px; }
        .header-right i { font-size: 18px; cursor: pointer; color: #555; transition: color 0.3s; }
        .header-right i:hover { color: var(--logo-color); }

        /* ── ARAMA OVERLAY ── */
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

        /* ── HERO ── */
        .hero {
            min-height: 88vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
            overflow: hidden;
        }

        .hero-left {
            background: linear-gradient(160deg, #fdf0f4 0%, #fce4ea 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px 6% 80px 7%;
            position: relative;
            z-index: 1;
        }

        .hero-left::before {
            content: '';
            position: absolute;
            width: 340px; height: 340px;
            border-radius: 50%;
            border: 1px solid rgba(201,162,168,0.25);
            top: -60px; right: -80px;
            pointer-events: none;
        }
        .hero-left::after {
            content: '';
            position: absolute;
            width: 180px; height: 180px;
            border-radius: 50%;
            border: 1px solid rgba(201,162,168,0.18);
            bottom: 60px; left: 40px;
            pointer-events: none;
        }

        .hero-eyebrow {
            font-family: 'Cormorant Garamond', serif;
            font-size: 12px;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--logo-color);
            margin-bottom: 24px;
        }

        .hero-headline {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 4vw, 58px);
            font-weight: 400;
            line-height: 1.18;
            color: var(--dark);
            margin-bottom: 28px;
        }

        .hero-headline em { font-style: italic; color: var(--logo-color); }

        .hero-line { width: 50px; height: 1px; background: var(--logo-color); margin-bottom: 28px; }

        .hero-lead {
            font-family: 'Cormorant Garamond', serif;
            font-size: 19px;
            font-weight: 400;
            line-height: 1.75;
            color: #7a6565;
            max-width: 420px;
        }

        .hero-right {
            background: #fff8f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 5%;
            position: relative;
        }

        .hero-right::before {
            content: '';
            position: absolute;
            inset: 30px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(201,162,168,0.09) 0%, transparent 70%);
            pointer-events: none;
        }

        .logo-display { display: flex; flex-direction: column; align-items: center; gap: 30px; }

        .logo-img {
            width: min(320px, 75%);
            height: auto;
            filter: drop-shadow(0 12px 30px rgba(201,162,168,0.3));
            animation: float 5s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-10px); }
        }

        .logo-caption {
            font-family: 'Cormorant Garamond', serif;
            font-size: 13px;
            letter-spacing: 6px;
            text-transform: uppercase;
            color: #c4a0a6;
        }

        /* ── HİKAYE ── */
        .story { padding: 110px 4%; max-width: 1160px; margin: 0 auto; }

        .story-header { display: flex; align-items: center; gap: 22px; margin-bottom: 70px; }
        .story-header-line { flex: 1; height: 1px; background: var(--border-color); }

        .story-header-label {
            font-family: 'Cormorant Garamond', serif;
            font-size: 12px;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--logo-color);
            white-space: nowrap;
        }

        .story-quote {
            font-family: 'Playfair Display', serif;
            font-size: clamp(22px, 2.8vw, 34px);
            font-weight: 400;
            font-style: italic;
            line-height: 1.5;
            color: var(--dark);
            text-align: center;
            max-width: 820px;
            margin: 0 auto 80px;
        }

        .story-quote::before {
            content: '\201C';
            font-size: 100px;
            line-height: 0;
            vertical-align: -40px;
            color: var(--button-bg);
            font-family: 'Playfair Display', serif;
            margin-right: 8px;
            opacity: 0.6;
        }

        .story-columns { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; margin-bottom: 90px; }

        .story-col p {
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px;
            line-height: 1.85;
            color: #7a6a6a;
            margin-bottom: 22px;
        }
        .story-col p:last-child { margin-bottom: 0; }

        /* Zaman çizelgesi */
        .timeline { display: flex; align-items: flex-start; position: relative; padding-top: 20px; }

        .timeline::before {
            content: '';
            position: absolute;
            top: 34px;
            left: 60px; right: 60px;
            height: 1px;
            background: var(--border-color);
        }

        .tl-item { flex: 1; display: flex; flex-direction: column; align-items: center; text-align: center; padding: 0 16px; }

        .tl-dot {
            width: 14px; height: 14px;
            border-radius: 50%;
            background: var(--logo-color);
            border: 3px solid #fff;
            box-shadow: 0 0 0 2px var(--logo-color);
            margin-bottom: 20px;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }

        .tl-year { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--logo-color); margin-bottom: 8px; font-weight: 500; }
        .tl-desc { font-family: 'Cormorant Garamond', serif; font-size: 15px; line-height: 1.6; color: #999; }

        /* ── BANT ── */
        .banner {
            background: linear-gradient(135deg, #fce4ea 0%, #fdf0f4 50%, #f9e8ee 100%);
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
            padding: 80px 4%;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .banner::before, .banner::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(201,162,168,0.07);
        }
        .banner::before { width: 400px; height: 400px; top: -150px; left: -100px; }
        .banner::after  { width: 300px; height: 300px; bottom: -100px; right: -60px; }

        .banner-logo { width: min(140px, 35%); height: auto; filter: drop-shadow(0 6px 16px rgba(201,162,168,0.25)); margin-bottom: 28px; }

        .banner-text {
            font-family: 'Playfair Display', serif;
            font-size: clamp(18px, 2.5vw, 28px);
            font-weight: 400;
            color: var(--dark);
            line-height: 1.6;
            max-width: 600px;
            margin: 0 auto;
        }

        .banner-text em { font-style: italic; color: var(--logo-color); }

        /* ── FOOTER ── */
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
        .socials i { color: var(--logo-color); cursor: pointer; transition: color 0.3s, transform 0.3s; }
        .socials i:hover { color: #a07070; transform: scale(1.15); }
        .location { display: flex; align-items: center; gap: 8px; font-size: 12px; letter-spacing: 1.5px; color: #888; }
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
            text-decoration: none;
            color: #555;
            transition: all 0.3s;
            letter-spacing: 2.5px;
            font-size: 12px;
            text-transform: uppercase;
        }
        .sepet-pill:hover { background: #ddb0b4; box-shadow: 0 4px 14px rgba(201,162,168,0.3); }

        /* ── RESPONSIVE ── */
        @media (max-width: 1000px) { nav ul { gap: 28px; } }

        @media (max-width: 800px) {
            nav { display: none; }
            .hero { grid-template-columns: 1fr; min-height: auto; }
            .hero-left { padding: 60px 6%; }
            .hero-right { padding: 50px 6%; min-height: 300px; }
            .story-columns { grid-template-columns: 1fr; gap: 0; }
            .timeline { flex-direction: column; }
            .timeline::before { display: none; }
            .tl-item { flex-direction: row; text-align: left; gap: 20px; padding: 0 0 28px 0; }
            .tl-dot { margin-bottom: 0; }
            footer { flex-direction: column; gap: 25px; text-align: center; }
            .footer-left { align-items: center; }
            .footer-nav { flex-wrap: wrap; gap: 18px; justify-content: center; }
        }

        @media (max-width: 500px) {
            .hero-headline { font-size: 32px; }
            .story-quote { font-size: 20px; }
            .banner-text { font-size: 17px; }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-left">
            <p class="hero-eyebrow">Splendora Jewelry · 2018</p>
            <h1 class="hero-headline">
                Işıltının<br>
                <em>Ardındaki</em><br>
                Hikaye
            </h1>
            <div class="hero-line"></div>
            <p class="hero-lead">
                Karasu'nun sessiz atölyesinden doğan her takı,
                bir kadının hikayesinin parçası olmak için tasarlanır.
                Biz sadece gümüş işlemiyoruz — duyguları kalıcı kılıyoruz.
            </p>
        </div>
        <div class="hero-right">
            <div class="logo-display">
                <img src="img/logo.png" alt="Splendora Logo" class="logo-img">
                <span class="logo-caption">Est. 2018 · Karasu</span>
            </div>
        </div>
    </section>

    <!-- HİKAYE -->
    <div class="story">
        <div class="story-header">
            <div class="story-header-line"></div>
            <span class="story-header-label">Nasıl Başladık</span>
            <div class="story-header-line"></div>
        </div>

        <p class="story-quote">
            Bir takı, takan kişinin sessiz dilidir. O dili en güzel biçimde konuşturmak için buradayız.
        </p>

        <div class="story-columns">
            <div class="story-col">
                <p>
                    Splendora, 2018 yılında Sakarya'nın Karasu ilçesinde
                    küçük bir tasarım atölyesinde filizlendi. Başlangıcımız
                    sadece bir merak ve sevgiydi; gümüşün dönüşümünü,
                    ham bir metalin bir kadının parmağına ya da boynuna
                    konduğunda nasıl anlam kazandığını keşfetme sevgisi.
                </p>
                <p>
                    İlk kolyeyi tasarladığımızda elimizde yalnızca iki şey
                    vardı: 925 ayar gümüş teli ve anlatmak istediğimiz bir
                    duygu. O duygunun yüzlerce kadına ulaştığını
                    gördüğümüzde Splendora'nın neden var olması gerektiğini
                    anladık.
                </p>
            </div>
            <div class="story-col">
                <p>
                    Bugün her koleksiyonumuz hâlâ aynı felsefeden doğuyor:
                    doğanın simetrisi, geçmişin işçiliği ve bugünün zarafeti.
                    Tasarımlarımız ne tamamen minimalist ne de aşırı
                    süslüdür — tam da bir kadının kendini en iyi hissettiği
                    o ince denge noktasındadır.
                </p>
                <p>
                    Türkiye'nin dört bir yanına ulaşan her kargo kutusunu,
                    içindeki takıyı ilk gün tasarladığımız tutkuyla
                    gönderiyoruz. Bu hiç değişmedi, değişmeyecek.
                </p>
            </div>
        </div>

        <div class="timeline">
            <div class="tl-item">
                <div class="tl-dot"></div>
                <div>
                    <div class="tl-year">2018</div>
                    <div class="tl-desc">Karasu'da küçük bir atölye. İlk koleksiyon, 12 parça.</div>
                </div>
            </div>
            <div class="tl-item">
                <div class="tl-dot"></div>
                <div>
                    <div class="tl-year">2020</div>
                    <div class="tl-desc">Online mağazamız açıldı. Türkiye'ye ilk kargo.</div>
                </div>
            </div>
            <div class="tl-item">
                <div class="tl-dot"></div>
                <div>
                    <div class="tl-year">2022</div>
                    <div class="tl-desc">925 ayar sertifikası. Koleksiyon sayısı 6'ya ulaştı.</div>
                </div>
            </div>
            <div class="tl-item">
                <div class="tl-dot"></div>
                <div>
                    <div class="tl-year">Bugün</div>
                    <div class="tl-desc">Binlerce kadının hikayesine dokunuyoruz.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="banner">
        <img src="img/logo.png" alt="Splendora" class="banner-logo">
        <p class="banner-text">
            Her parçamız, bir anı taşımak üzere tasarlandı.<br>
            <em>Senin anın da burada başlıyor.</em>
        </p>
    </div>

    <?php include 'footer.php'; ?>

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

    <script>
        const searchData = [
            { label: 'Yüzük',        icon: 'fa-ring',        href: 'anasayfa.php#kategoriler' },
            { label: 'Küpe',         icon: 'fa-gem',         href: 'anasayfa.php#kategoriler' },
            { label: 'Kolye',        icon: 'fa-link',        href: 'anasayfa.php#kategoriler' },
            { label: 'Bileklik',     icon: 'fa-circle',      href: 'anasayfa.php#kategoriler' },
            { label: 'Koleksiyonlar',icon: 'fa-layer-group', href: 'anasayfa.php#koleksiyonlar' },
            { label: 'Hakkımızda',   icon: 'fa-info-circle', href: 'hakkimizda.php' },
            { label: 'İletişim',     icon: 'fa-envelope',    href: '#iletisim' },
        ];

        const overlay    = document.getElementById('searchOverlay');
        const input      = document.getElementById('searchInput');
        const resultsBox = document.getElementById('searchResults');
        const closeBtn   = document.getElementById('searchClose');
        const searchIcon = document.querySelector('.header-right .fa-search');

        searchIcon.addEventListener('click', () => {
            overlay.classList.add('active');
            input.value = '';
            renderResults('');
            setTimeout(() => input.focus(), 100);
        });

        function closeOverlay() { overlay.classList.remove('active'); }

        closeBtn.addEventListener('click', closeOverlay);
        overlay.addEventListener('click', (e) => { if (e.target === overlay) closeOverlay(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeOverlay(); });
        input.addEventListener('input', () => renderResults(input.value.trim().toLowerCase()));

        function renderResults(query) {
            const filtered = query === ''
                ? searchData
                : searchData.filter(item =>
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
    </script>

</body>
</html>