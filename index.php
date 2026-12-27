<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pdo = db();

// Slider içerikleri
$sliders = $pdo->query(
    'SELECT * FROM posts WHERE is_published = 1 AND is_slider = 1 ORDER BY published_at DESC LIMIT 5'
)->fetchAll();

// Son haberler ve duyurular
$latestPosts = $pdo->query(
    'SELECT * FROM posts WHERE is_published = 1 ORDER BY published_at DESC LIMIT 6'
)->fetchAll();

// Toplam üye sayısı
$memberCount = (int)$pdo->query('SELECT COUNT(*) FROM members WHERE is_active = 1')->fetchColumn();

$categoryLabels = [
    'haberler' => 'Haberler',
    'duyurular' => 'Duyuru',
    'etkinlikler' => 'Etkinlik',
    'basin-bultenleri' => 'Basın Bülteni',
    'e-bulten' => 'E-Bülten',
];

include __DIR__ . '/includes/header.php';
?>

<!-- Anasayfa Manşet / Slider Alanı -->
<section class="hero-slider">
    <?php foreach ($sliders as $idx => $slide): ?>
        <div class="hero-slide <?= $idx === 0 ? 'active' : '' ?>">
            <div class="container hero-grid">
                <div>
                    <span class="hero-badge">
                        <i class="fa-solid fa-circle" style="font-size:7px;"></i>
                        <?= e($categoryLabels[$slide['category']] ?? 'Gündem') ?>
                    </span>
                    <h1 class="hero-title"><?= e($slide['title']) ?></h1>
                    <p class="hero-summary"><?= e($slide['summary']) ?></p>
                    <div class="hero-buttons">
                        <a href="<?= e(url('haber-detay.php?slug=' . $slide['slug'])) ?>" class="btn-kasiad">
                            Detayları İncele <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="<?= e(url('aidat.php')) ?>" class="btn-outline-light">
                            <i class="fa-solid fa-credit-card"></i> Online Aidat Ödeme
                        </a>
                    </div>
                </div>
                <div class="hero-visual-card">
                    <?php if (!empty($slide['image'])): ?>
                        <img src="<?= e(url($slide['image'])) ?>" alt="<?= e($slide['title']) ?>">
                    <?php else: ?>
                        <div class="hero-visual-placeholder">
                            <img src="<?= e(url('assets/images/logo-footer.png')) ?>" alt="KASİAD" style="height:52px; width:auto; margin-bottom:14px;">
                            <div style="font-size:14px; font-weight:600; color:#fff;">Kahramanmaraş Sanayici ve İşinsanları Derneği</div>
                            <div style="font-size:12px; color:rgba(255,255,255,0.72); margin-top:4px;"><?= e(format_date($slide['published_at'])) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (count($sliders) > 1): ?>
        <div class="container hero-controls">
            <div class="hero-dots">
                <?php foreach ($sliders as $idx => $_): ?>
                    <button type="button" class="hero-dot <?= $idx === 0 ? 'active' : '' ?>" aria-label="Slayt <?= $idx + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
            <a href="<?= e(url('haberler.php')) ?>" style="font-size:13px; color:rgba(255,255,255,0.8); font-weight:500;">
                Tüm Haber ve Duyurular <i class="fa-solid fa-angle-right"></i>
            </a>
        </div>
    <?php endif; ?>
</section>

<!-- Sayılarla KASİAD Şeridi -->
<section class="stats-strip">
    <div class="container stats-grid">
        <div class="stat-item">
            <div>
                <div class="stat-number">1998</div>
                <div class="stat-label">Kuruluş Yılı (Şubat 1998)</div>
            </div>
        </div>
        <div class="stat-item">
            <div>
                <div class="stat-number"><?= $memberCount ?>+</div>
                <div class="stat-label">Seçkin Üye Sanayi &amp; İş Kuruluşu</div>
            </div>
        </div>
        <div class="stat-item">
            <div>
                <div class="stat-number">50.000+</div>
                <div class="stat-label">Üye Firmalarımızın Toplam İstihdamı</div>
            </div>
        </div>
        <div class="stat-item">
            <div>
                <div class="stat-number">İSO 1000</div>
                <div class="stat-label">Türkiye'nin En Büyük Sanayi Devlerinde Temsil</div>
            </div>
        </div>
    </div>
</section>

<!-- Hakkımızda & Eski Sitedeki 7 KASİAD İnisiyatif Modülü + Üye Portalı -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <div class="section-eyebrow">KURUMSAL PROFİL</div>
                <h2 class="section-title">Hakkımızda</h2>
            </div>
            <a href="<?= e(url('sayfa.php?slug=tarihce')) ?>" class="btn-outline-dark">
                Kurumsal Tarihçe <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="about-box">
            <p><strong>Kahramanmaraş Sanayici ve İşinsanları Derneği (KASİAD)</strong>, 1998 yılı Şubat ayında Kahramanmaraş'ta üyeleri arasında iletişim ağını geliştirerek kentsel lobi oluşturmak, kent ekonomisine yön vermek, üyelerine organizasyonel projeler hazırlayarak ekonomik ve sosyal gelişimi daha yükseklere taşımak amacıyla kurulmuştur.</p>
            <p>Sivil toplum örgütlerinin giderek önem ve değer kazandığı, etki alanının hızla geliştiği ve iş dünyasında artan rekabet koşullarında bir nevi üst kimlik olduğu günümüzde, KASİAD bu gerçeği geleneksel dernekçi anlayış yerine proje ve üretim odaklı sivil toplum mantalitesi ile pekiştirmektedir.</p>
            <p>Bölgesel bir marka sivil toplum okulu ve üyelerinin proje üretim üssü olmayı amaçlayan KASİAD, her yıl düzenli olarak İstanbul Sanayi Odası tarafından açıklanan İlk 1000 kuruluş içinde yer alan üyeleriyle temsil edilmekte, üyelerinin 50.000'i aşkın çalışanı ile ülke ekonomisine önemli bir katkı sağlamaktadır.</p>
        </div>

        <!-- Eski Sitedeki İnisiyatif Kartları (Akademi, Bilişim, Start-UP, Sanat, Kariyer Kampı, Online Ödeme, Ekonomi Zirvesi, Üye Rehberi) -->
        <div class="initiatives-grid">
            <a href="<?= e(url('sayfa.php?slug=kasiad-akademi')) ?>" class="initiative-card">
                <div class="initiative-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <div>
                    <h3 class="initiative-title">KASİAD Akademi</h3>
                    <p class="initiative-desc">Kurumsal gelişim, dış ticaret ve yönetici eğitim programları</p>
                </div>
            </a>

            <a href="<?= e(url('sayfa.php?slug=kasiad-bilisim')) ?>" class="initiative-card">
                <div class="initiative-icon"><i class="fa-solid fa-microchip"></i></div>
                <div>
                    <h3 class="initiative-title">KASİAD Bilişim</h3>
                    <p class="initiative-desc">Sanayide dijital dönüşüm, yapay zeka ve Endüstri 4.0</p>
                </div>
            </a>

            <a href="<?= e(url('sayfa.php?slug=kasiad-startup')) ?>" class="initiative-card">
                <div class="initiative-icon"><i class="fa-solid fa-rocket"></i></div>
                <div>
                    <h3 class="initiative-title">KASİAD Start-UP</h3>
                    <p class="initiative-desc">Yenilikçi girişimler ile sanayi yatırımcılarını buluşturan ağ</p>
                </div>
            </a>

            <a href="<?= e(url('sayfa.php?slug=kasiad-sanat')) ?>" class="initiative-card">
                <div class="initiative-icon"><i class="fa-solid fa-palette"></i></div>
                <div>
                    <h3 class="initiative-title">KASİAD Sanat</h3>
                    <p class="initiative-desc">Şehrin kültür, edebiyat ve sanat birikimine değer katan projeler</p>
                </div>
            </a>

            <a href="<?= e(url('sayfa.php?slug=kasiad-kariyer-kampi')) ?>" class="initiative-card">
                <div class="initiative-icon"><i class="fa-solid fa-briefcase"></i></div>
                <div>
                    <h3 class="initiative-title">KASİAD Kariyer Kampı</h3>
                    <p class="initiative-desc">Üniversite gençliği ile Kahramanmaraş sanayisi arasında köprü</p>
                </div>
            </a>

            <a href="<?= e(url('sayfa.php?slug=kasiad-ekonomi-zirvesi')) ?>" class="initiative-card">
                <div class="initiative-icon"><i class="fa-solid fa-chart-line"></i></div>
                <div>
                    <h3 class="initiative-title">KASİAD Ekonomi Zirvesi</h3>
                    <p class="initiative-desc">Ulusal ve küresel ekonomi vizyon buluşmaları</p>
                </div>
            </a>

            <a href="<?= e(url('uyeler.php')) ?>" class="initiative-card">
                <div class="initiative-icon"><i class="fa-solid fa-building"></i></div>
                <div>
                    <h3 class="initiative-title">Üye Rehberi &amp; Başvuru</h3>
                    <p class="initiative-desc"><?= $memberCount ?> üye sanayi kuruluşu ve online üyelik başvurusu</p>
                </div>
            </a>

            <a href="<?= e(url('aidat.php')) ?>" class="initiative-card payment-highlight">
                <div class="initiative-icon"><i class="fa-solid fa-credit-card"></i></div>
                <div>
                    <h3 class="initiative-title">KASİAD Online Ödeme</h3>
                    <p class="initiative-desc">VakıfBank 3D Secure Ortak Ödeme ile güvenli aidat &amp; katkı tahsilatı</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Haberler, Duyurular ve Etkinlikler -->
<section class="section section-gray">
    <div class="container">
        <div class="section-header">
            <div>
                <div class="section-eyebrow">MEDYA VE GÜNDEM</div>
                <h2 class="section-title">Haberler, Duyurular ve Etkinlikler</h2>
            </div>
            <a href="<?= e(url('haberler.php')) ?>" class="btn-outline-dark">
                Tümünü Gör <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="posts-grid">
            <?php foreach ($latestPosts as $post): ?>
                <article class="post-card">
                    <a href="<?= e(url('haber-detay.php?slug=' . $post['slug'])) ?>" class="post-thumb">
                        <span class="post-category-badge"><?= e($categoryLabels[$post['category']] ?? 'Haber') ?></span>
                        <?php if (!empty($post['image'])): ?>
                            <img src="<?= e(url($post['image'])) ?>" alt="<?= e($post['title']) ?>">
                        <?php else: ?>
                            <div class="post-thumb-brand">
                                <img src="<?= e(url('assets/images/logo.png')) ?>" alt="KASİAD">
                            </div>
                        <?php endif; ?>
                    </a>
                    <div class="post-body">
                        <div class="post-meta">
                            <span><i class="fa-regular fa-calendar"></i> <?= e(format_date($post['published_at'])) ?></span>
                            <?php if (!empty($post['event_date'])): ?>
                                <span><i class="fa-regular fa-clock"></i> Etkinlik: <?= e(format_date($post['event_date'])) ?></span>
                            <?php endif; ?>
                        </div>
                        <h3 class="post-title">
                            <a href="<?= e(url('haber-detay.php?slug=' . $post['slug'])) ?>"><?= e($post['title']) ?></a>
                        </h3>
                        <p class="post-excerpt"><?= e($post['summary']) ?></p>
                        <a href="<?= e(url('haber-detay.php?slug=' . $post['slug'])) ?>" class="post-readmore">
                            Devamını Oku <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
