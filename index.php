<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pdo = db();

// Tam ekran yönetilebilir Hero Slider kayıtları (Admin -> Ana Sayfa Görselleri)
$heroSlides = $pdo->query(
    'SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
)->fetchAll();

// Son haberler ve duyurular
$latestPosts = $pdo->query(
    "SELECT * FROM posts
     WHERE is_published = 1
       AND slug NOT IN ('haber-deneyim', 'haber-kasiad360-kurumlar-konusuyor')
     ORDER BY published_at DESC
     LIMIT 4"
)->fetchAll();

$categoryLabels = [
    'haberler' => 'Haberler',
    'duyurular' => 'Duyuru',
    'etkinlikler' => 'Etkinlik',
    'basin-bultenleri' => 'Basın Bülteni',
    'e-bulten' => 'E-Bülten',
];

function resolve_slide_href(?string $target): string
{
    $t = trim((string)$target);
    if ($t === '') {
        return url('index.php');
    }
    if (str_starts_with($t, 'http://') || str_starts_with($t, 'https://')) {
        return $t;
    }
    return url($t);
}

include __DIR__ . '/includes/header.php';
?>

<!-- Anasayfa Tam Ekran Arka Plan Fotoğraflı Manşet / Slider Alanı -->
<?php if (!empty($heroSlides)): ?>
<section class="hero-slider" aria-label="KASİAD Öne Çıkanlar">
    <?php foreach ($heroSlides as $idx => $slide): ?>
        <article class="hero-slide <?= $idx === 0 ? 'active' : '' ?>">
            <?php if (!empty($slide['image'])): ?>
                <img
                    class="hero-bg-media"
                    src="<?= e(url($slide['image'])) ?>"
                    alt="<?= e($slide['title']) ?>"
                    loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>">
            <?php endif; ?>
            <div class="hero-shade"></div>

            <div class="container hero-content-wrap">
                <div class="hero-copy">
                    <?php if (!empty($slide['eyebrow'])): ?>
                        <div class="hero-badge"><?= e($slide['eyebrow']) ?></div>
                    <?php endif; ?>
                    <h1 class="hero-title"><?= e($slide['title']) ?></h1>
                    <?php if (!empty($slide['summary'])): ?>
                        <p class="hero-summary"><?= e($slide['summary']) ?></p>
                    <?php endif; ?>

                    <div class="hero-buttons">
                        <?php if (!empty($slide['btn1_label'])): ?>
                            <a href="<?= e(resolve_slide_href($slide['btn1_url'])) ?>" class="btn-kasiad">
                                <?= e($slide['btn1_label']) ?>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($slide['btn2_label'])): ?>
                            <a href="<?= e(resolve_slide_href($slide['btn2_url'])) ?>" class="btn-outline-light">
                                <?= e($slide['btn2_label']) ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </article>
    <?php endforeach; ?>

    <?php if (count($heroSlides) > 1): ?>
        <div class="hero-controls-wrap">
            <div class="container hero-controls">
                <div class="hero-progress">
                    <span id="heroSlideCurrent">01</span>
                    <div class="hero-dots" role="tablist" aria-label="Slayt Seçimi">
                        <?php foreach ($heroSlides as $idx => $_): ?>
                            <button type="button" class="hero-dot <?= $idx === 0 ? 'active' : '' ?>" aria-label="Slayt <?= $idx + 1 ?>"></button>
                        <?php endforeach; ?>
                    </div>
                    <span><?= str_pad((string)count($heroSlides), 2, '0', STR_PAD_LEFT) ?></span>
                </div>
                <div class="hero-arrows">
                    <button type="button" class="hero-arrow-btn" id="heroPrevBtn">Önceki</button>
                    <button type="button" class="hero-arrow-btn" id="heroNextBtn">Sonraki</button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<!-- Sayılarla KASİAD -->
<section class="stats-strip">
    <div class="container">
        <div class="stats-heading">
            <div class="stats-eyebrow">GÖSTERGELER</div>
            <h2>Rakamlarla KASİAD</h2>
        </div>
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa-regular fa-user stat-icon" aria-hidden="true"></i>
                <div class="stat-number">150</div>
                <div class="stat-label">Üye Sayısı</div>
            </div>
            <div class="stat-item">
                <i class="fa-solid fa-gears stat-icon" aria-hidden="true"></i>
                <div class="stat-number">89.529</div>
                <div class="stat-label">İstihdam</div>
            </div>
            <div class="stat-item">
                <i class="fa-solid fa-earth-europe stat-icon" aria-hidden="true"></i>
                <div class="stat-number">953 M$</div>
                <div class="stat-label">İhracat Hacmi</div>
            </div>
            <div class="stat-item">
                <i class="fa-solid fa-list-check stat-icon" aria-hidden="true"></i>
                <div class="stat-number">28</div>
                <div class="stat-label">Tamamlanan Projeler</div>
            </div>
        </div>
    </div>
</section>

<!-- KASİAD hakkında kısa tanıtım -->
<section class="home-about-section">
    <div class="container home-about">
        <img
            src="<?= e(url('assets/images/news/kasiad-odulleri-anasayfa.jpeg')) ?>"
            alt="KASİAD Ödülleri gecesinden toplu fotoğraf"
            loading="lazy">
        <div class="home-about-copy">
            <div class="home-about-eyebrow">KURUMSAL</div>
            <h2>Biz Kimiz?</h2>
            <p>Kahramanmaraş Sanayici ve İş Adamları Derneği, kentimizin üretim kültürü ve girişimcilik birikimini ortak bir çatı altında buluşturur.</p>
            <a href="<?= e(url('sayfa.php?slug=tarihce')) ?>" class="home-about-link">
                Devamını Oku <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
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
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="<?= e(url('manset.php')) ?>" class="btn-outline-dark">
                    Basında KASİAD
                </a>
                <a href="<?= e(url('haberler.php')) ?>" class="btn-outline-dark">
                    Tümünü Gör <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="posts-grid">
            <?php foreach ($latestPosts as $post): ?>
                <article class="post-card">
                    <a href="<?= e(url('haber-detay.php?slug=' . $post['slug'])) ?>" class="post-thumb">
                        <span class="post-category-badge"><?= e($categoryLabels[$post['category']] ?? 'Haber') ?></span>
                        <?php if (!empty($post['image'])): ?>
                            <img src="<?= e(url($post['image'])) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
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

<!-- Kuruluştan Bugüne (Tarihçe) & Sık Sorulan Sorular (Ziyaretçi Rehberi) -->
<section class="section">
    <div class="container split-grid equal">
        <div>
            <div class="section-eyebrow">TARİHÇE</div>
            <h2 class="section-title" style="margin-bottom:22px;">Kuruluştan Bugüne</h2>
            <ol class="timeline-list">
                <li class="timeline-item">
                    <span class="timeline-date">Şubat 1998</span>
                    <h3>Derneğin Kuruluşu</h3>
                    <p>Kahramanmaraşlı sanayici ve iş insanları, kent ekonomisini ilgilendiren stratejik konularda ortak akılla çalışmak üzere KASİAD çatısı altında bir araya geldi.</p>
                </li>
                <li class="timeline-item">
                    <span class="timeline-date">13 Mayıs 2026 · 2026–2029 Dönemi</span>
                    <h3>16. Olağan Genel Kurul</h3>
                    <p>16. Olağan Genel Kurulda İsmail Dinçer başkanlığındaki yeni dönem Yönetim Kurulu seçilerek dijital dönüşüm, ihracat ve sürdürülebilirlik vizyonuyla göreve başladı.</p>
                </li>
            </ol>
        </div>

        <div>
            <div class="section-eyebrow">ZİYARETÇİ REHBERİ</div>
            <h2 class="section-title" style="margin-bottom:22px;">Sık Sorulan Sorular</h2>
            <div class="faq-list">
                <details class="faq-item" open>
                    <summary>KASİAD üyelik başvurusunu nasıl yapabilirim?</summary>
                    <div class="faq-answer">
                        Kurumsal üyelik koşullarını inceleyip <a href="<?= e(url('uyelik-basvuru.php')) ?>" style="color:var(--kasiad-red); font-weight:600;">Online Üyelik Ön Başvuru Formu</a> üzerinden firmanızın bilgilerini doğrudan Genel Sekreterliğimize iletebilirsiniz.
                    </div>
                </details>
                <details class="faq-item">
                    <summary>Yıllık üyelik aidatımı online olarak nasıl ödeyebilirim?</summary>
                    <div class="faq-answer">
                        <a href="<?= e(url('aidat.php')) ?>" style="color:var(--kasiad-red); font-weight:600;">Online Aidat Ödeme</a> sayfasından üye girişi yapmadan veya Üye Portalı üzerinden VakıfBank 3D Secure Güvenli Ortak Ödeme altyapısıyla ödemenizi tamamlayıp makbuzunuzu alabilirsiniz.
                    </div>
                </details>
                <details class="faq-item">
                    <summary>Etkinlikler, komiteler ve duyuruları nereden takip edebilirim?</summary>
                    <div class="faq-answer">
                        Tüm sektörel buluşmalar, eğitim çağrıları ve raporlar <a href="<?= e(url('haberler.php?kategori=duyurular')) ?>" style="color:var(--kasiad-red); font-weight:600;">Duyurular</a> ve <a href="<?= e(url('projeler.php')) ?>" style="color:var(--kasiad-red); font-weight:600;">Faaliyetler</a> bölümlerinde düzenli olarak yayımlanmaktadır.
                    </div>
                </details>
                <details class="faq-item">
                    <summary>Dernek merkezine nasıl ulaşabilirim?</summary>
                    <div class="faq-answer">
                        Bahçelievler Mah. 100. Yıl Cad. No:19 Dulkadiroğlu / Kahramanmaraş adresindeki hizmet binamızın konum ve yol tarifi bilgilerine <a href="<?= e(url('iletisim.php')) ?>" style="color:var(--kasiad-red); font-weight:600;">İletişim</a> sayfasından erişebilirsiniz.
                    </div>
                </details>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
