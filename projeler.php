<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pdo = db();
$initiatives = $pdo->query("SELECT * FROM pages WHERE section = 'inisiyatif' ORDER BY sort_order ASC")->fetchAll();

$pageTitle = 'Projeler ve Faaliyet Alanları';
$activeNav = 'faaliyetler';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1>Projeler ve Faaliyet Alanları</h1>
        <p class="subtitle">Üretim, İhracat, Dijital Dönüşüm ve Nitelikli İnsan Kaynağı Odaklı KASİAD Projeleri</p>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li>Faaliyetler</li>
            <li>Projeler</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="posts-grid" style="margin-bottom:44px;">
            <article class="content-card" id="uretim">
                <div class="section-eyebrow">01 · ÜRETİM VE VERİMLİLİK</div>
                <h3 style="margin:4px 0 10px; color:var(--kasiad-navy);">Üretimde Enerji ve Verimlilik Etütleri</h3>
                <p style="font-size:14px; color:var(--kasiad-muted); margin:0;">
                    Sanayi tesislerimizde enerji tüketimini üretim çıktılarıyla birlikte analiz ederek kayıp noktalarını azaltmaya ve yeşil dönüşüm uyumuna rehberlik ediyoruz.
                </p>
            </article>

            <article class="content-card" id="ticaret">
                <div class="section-eyebrow">02 · DIŞ TİCARET</div>
                <h3 style="margin:4px 0 10px; color:var(--kasiad-navy);">Hedef Pazar ve İhracat Geliştirme</h3>
                <p style="font-size:14px; color:var(--kasiad-muted); margin:0;">
                    Üye firmalarımızın küresel pazarlardaki rekabet gücünü artırmak amacıyla lojistik maliyet, teslim süresi ve uluslararası ticaret heyeti çalışmaları yürütüyoruz.
                </p>
            </article>

            <article class="content-card" id="gelisim">
                <div class="section-eyebrow">03 · MESLEKİ GELİŞİM</div>
                <h3 style="margin:4px 0 10px; color:var(--kasiad-navy);">Akademi, Mentorluk ve Yetenek Köprüsü</h3>
                <p style="font-size:14px; color:var(--kasiad-muted); margin:0;">
                    Sanayideki usta deneyimini genç mühendis ve uzmanlarla buluşturan atölyeler, finansal raporlama eğitimleri ve kariyer kampları düzenliyoruz.
                </p>
            </article>
        </div>

        <div class="section-header">
            <div>
                <div class="section-eyebrow">KURUMSAL İNİSİYATİFLER</div>
                <h2 class="section-title">KASİAD Marka Projeleri</h2>
            </div>
            <a href="<?= e(url('komiteler.php')) ?>" class="btn-outline-dark">
                Komiteler &amp; Çalışma Grupları <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="posts-grid">
            <?php foreach ($initiatives as $item): ?>
                <article class="content-card" style="display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <h3 style="margin:0 0 8px; color:var(--kasiad-navy);"><?= e($item['title']) ?></h3>
                        <p style="font-size:14px; color:var(--kasiad-muted); margin:0 0 16px;"><?= e((string)$item['subtitle']) ?></p>
                    </div>
                    <a href="<?= e(url('sayfa.php?slug=' . $item['slug'])) ?>" class="post-readmore">
                        Program Detayı <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
