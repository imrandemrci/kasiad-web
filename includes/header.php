<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$siteTitle = get_setting('site_title', 'KASİAD - Kahramanmaraş Sanayici ve İşinsanları Derneği');
$pageTitle = isset($pageTitle) && $pageTitle !== '' ? $pageTitle . ' | KASİAD' : $siteTitle;
$metaDesc = $metaDesc ?? get_setting('site_description');
$activeNav = $activeNav ?? '';
$loggedMember = current_member();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($metaDesc) ?>">
    <meta name="msapplication-TileColor" content="#D83434">
    <link rel="icon" href="<?= e(url('assets/images/favicon.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>

<!-- Üst Bilgi Barı -->
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-contacts">
            <a href="tel:<?= e(preg_replace('/\s+/', '', get_setting('contact_phone'))) ?>">
                <i class="fa-solid fa-phone"></i> <?= e(get_setting('contact_phone')) ?>
            </a>
            <a href="mailto:<?= e(get_setting('contact_email')) ?>">
                <i class="fa-regular fa-envelope"></i> <?= e(get_setting('contact_email')) ?>
            </a>
        </div>
        <div class="topbar-actions">
            <div class="topbar-socials">
                <?php if (get_setting('social_linkedin')): ?>
                    <a href="<?= e(get_setting('social_linkedin')) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <?php endif; ?>
                <?php if (get_setting('social_twitter')): ?>
                    <a href="<?= e(get_setting('social_twitter')) ?>" target="_blank" rel="noopener" aria-label="X / Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                <?php endif; ?>
                <?php if (get_setting('social_instagram')): ?>
                    <a href="<?= e(get_setting('social_instagram')) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <?php endif; ?>
                <?php if (get_setting('social_youtube')): ?>
                    <a href="<?= e(get_setting('social_youtube')) ?>" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                <?php endif; ?>
            </div>
            <?php if ($loggedMember): ?>
                <a href="<?= e(url('uye-panel.php')) ?>" class="topbar-link"><i class="fa-regular fa-user"></i> Üye Panelim</a>
            <?php else: ?>
                <a href="<?= e(url('uye-giris.php')) ?>" class="topbar-link"><i class="fa-solid fa-right-to-bracket"></i> Üye Girişi</a>
            <?php endif; ?>
            <a href="<?= e(url('admin/')) ?>" class="topbar-link" title="Yönetim Paneli"><i class="fa-solid fa-gear"></i></a>
        </div>
    </div>
</div>

<!-- Ana Navigasyon (Eski Sitenin Birebir Menü Hiyerarşisi) -->
<header class="site-header">
    <div class="container navbar-inner">
        <a href="<?= e(url('index.php')) ?>" class="brand-logo">
            <img src="<?= e(url('assets/images/logo.png')) ?>" alt="KASİAD - Kahramanmaraş Sanayici ve İşinsanları Derneği">
        </a>

        <button type="button" class="mobile-toggle" id="mobileMenuToggle" aria-label="Menüyü Aç">
            <i class="fa-solid fa-bars"></i>
        </button>

        <ul class="nav-menu" id="mainNavMenu">
            <li class="nav-item">
                <a href="<?= e(url('sayfa.php?slug=tarihce')) ?>" class="nav-link <?= $activeNav === 'kurumsal' ? 'active' : '' ?>">
                    KURUMSAL <i class="fa-solid fa-chevron-down" style="font-size:10px;"></i>
                </a>
                <ul class="dropdown-menu">
                    <li class="dropdown-item"><a href="<?= e(url('sayfa.php?slug=tarihce')) ?>">Tarihçe</a></li>
                    <li class="dropdown-item has-sub">
                        <a href="<?= e(url('yonetim.php')) ?>">Yönetim <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></a>
                        <ul class="sub-dropdown">
                            <li class="dropdown-item"><a href="<?= e(url('yonetim.php?grup=yonetim-kurulu')) ?>">Yönetim Kurulu</a></li>
                            <li class="dropdown-item"><a href="<?= e(url('yonetim.php?grup=genc-kasiad')) ?>">Genç KASİAD</a></li>
                            <li class="dropdown-item"><a href="<?= e(url('yonetim.php?grup=danisma-kurulu')) ?>">Danışma Kurulu</a></li>
                            <li class="dropdown-item"><a href="<?= e(url('yonetim.php?grup=disiplin-kurulu')) ?>">Disiplin Kurulu</a></li>
                            <li class="dropdown-item"><a href="<?= e(url('yonetim.php?grup=denetleme-kurulu')) ?>">Denetleme Kurulu</a></li>
                        </ul>
                    </li>
                    <li class="dropdown-item"><a href="<?= e(url('sayfa.php?slug=danisma-kurulu-mesaji')) ?>">Danışma Kurulu Mesajı</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('sayfa.php?slug=tuzuk')) ?>">Tüzük</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('sayfa.php?slug=faaliyet-raporu')) ?>">Faaliyet Raporu</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('sayfa.php?slug=vizyon')) ?>">Vizyon</a></li>
                    <li class="dropdown-item">
                        <a href="<?= e(url('yonetim.php?grup=calisma-gruplari')) ?>">Çalışma Grupları</a>
                    </li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="<?= e(url('sayfa.php?slug=manifesto')) ?>" class="nav-link <?= $activeNav === 'manifesto' ? 'active' : '' ?>">MANİFESTO</a>
            </li>

            <li class="nav-item">
                <a href="<?= e(url('uyeler.php')) ?>" class="nav-link <?= $activeNav === 'uyeler' ? 'active' : '' ?>">
                    ÜYELER <i class="fa-solid fa-chevron-down" style="font-size:10px;"></i>
                </a>
                <ul class="dropdown-menu">
                    <li class="dropdown-item"><a href="<?= e(url('uyeler.php')) ?>">Üye Rehberi</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('uyelik-basvuru.php')) ?>">Nasıl Üye Olurum / Ön Başvuru</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('aidat.php')) ?>">Aidat / Online Ödeme</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('uye-giris.php')) ?>">Üye Portalı Girişi</a></li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="<?= e(url('haberler.php')) ?>" class="nav-link <?= $activeNav === 'medya' ? 'active' : '' ?>">
                    MEDYA <i class="fa-solid fa-chevron-down" style="font-size:10px;"></i>
                </a>
                <ul class="dropdown-menu">
                    <li class="dropdown-item"><a href="<?= e(url('haberler.php?kategori=haberler')) ?>">Haberler</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('haberler.php?kategori=duyurular')) ?>">Duyurular</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('haberler.php?kategori=etkinlikler')) ?>">Etkinlikler</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('haberler.php?kategori=basin-bultenleri')) ?>">Basın Bültenleri</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('haberler.php?kategori=e-bulten')) ?>">E-Bülten</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('sayfa.php?slug=kurumsal-logo')) ?>">Kurumsal Logo</a></li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="<?= e(url('sayfa.php?slug=yerel-perspektif')) ?>" class="nav-link <?= $activeNav === 'kahramanmaras' ? 'active' : '' ?>">
                    KAHRAMANMARAŞ <i class="fa-solid fa-chevron-down" style="font-size:10px;"></i>
                </a>
                <ul class="dropdown-menu">
                    <li class="dropdown-item"><a href="<?= e(url('sayfa.php?slug=yerel-perspektif')) ?>">Yerel Perspektif</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('sayfa.php?slug=ozel-sektor-yatirimlari')) ?>">Özel Sektör Yatırımları</a></li>
                    <li class="dropdown-item"><a href="<?= e(url('sayfa.php?slug=ekonomik-yapi')) ?>">Ekonomik Yapı</a></li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="<?= e(url('iletisim.php')) ?>" class="nav-link <?= $activeNav === 'iletisim' ? 'active' : '' ?>">İLETİŞİM</a>
            </li>

            <li class="nav-item">
                <a href="<?= e(url('aidat.php')) ?>" class="nav-cta">
                    <i class="fa-regular fa-credit-card"></i> AİDAT ÖDEME
                </a>
            </li>
        </ul>
    </div>
</header>

<!-- Sağ Hızlı Erişim (Arama & E-Bülten & Online Ödeme) -->
<div class="floating-quickbar">
    <button type="button" class="quickbar-btn secondary" id="floatingSearchToggle" title="Site İçi Arama">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>
    <a href="<?= e(url('haberler.php?kategori=e-bulten')) ?>" class="quickbar-btn secondary">
        E-BÜLTEN
    </a>
    <a href="<?= e(url('aidat.php')) ?>" class="quickbar-btn">
        <i class="fa-solid fa-shield-halved"></i> ONLİNE ÖDEME
    </a>
</div>

<div class="floating-search-box" id="floatingSearchBox">
    <form action="<?= e(url('haberler.php')) ?>" method="get" style="display:flex; gap:8px;">
        <input type="text" name="q" class="form-control" placeholder="Haber veya duyuru ara..." required>
        <button type="submit" class="btn-kasiad" style="padding:8px 14px;"><i class="fa-solid fa-arrow-right"></i></button>
    </form>
</div>
