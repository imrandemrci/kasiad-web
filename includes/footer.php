<?php
declare(strict_types=1);
?>
<!-- Footer (Eski Sitenin 4 Sütunlu Antrasit Kurumsal Yapısı) -->
<footer class="site-footer">
    <div class="footer-top">
        <div class="container footer-grid">
            <div>
                <h4 class="footer-title">Kurumsal</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('sayfa.php?slug=tarihce')) ?>">Tarihçe</a></li>
                    <li><a href="<?= e(url('yonetim.php')) ?>">Yönetim Kurulu</a></li>
                    <li><a href="<?= e(url('sayfa.php?slug=tuzuk')) ?>">Tüzük</a></li>
                    <li><a href="<?= e(url('sayfa.php?slug=faaliyet-raporu')) ?>">Faaliyet Raporu</a></li>
                    <li><a href="<?= e(url('sayfa.php?slug=vizyon')) ?>">Vizyon ve Misyon</a></li>
                    <li><a href="<?= e(url('sayfa.php?slug=manifesto')) ?>">Manifesto</a></li>
                </ul>
                <h4 class="footer-title">Kahramanmaraş</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('sayfa.php?slug=yerel-perspektif')) ?>">Yerel Perspektif</a></li>
                    <li><a href="<?= e(url('sayfa.php?slug=ozel-sektor-yatirimlari')) ?>">Özel Sektör Yatırımları</a></li>
                    <li><a href="<?= e(url('sayfa.php?slug=ekonomik-yapi')) ?>">Ekonomik Yapı</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-title">Üyeler</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('uyeler.php')) ?>">Üye Rehberi</a></li>
                    <li><a href="<?= e(url('uyelik-basvuru.php')) ?>">Nasıl Üye Olurum?</a></li>
                    <li><a href="<?= e(url('uyelik-basvuru.php#basvuru-formu')) ?>">Ön Başvuru Formu (Kurumsal)</a></li>
                    <li><a href="<?= e(url('aidat.php')) ?>">Online Aidat Ödeme (VakıfBank)</a></li>
                    <li><a href="<?= e(url('uye-giris.php')) ?>">Üye Portalı Girişi</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-title">Medya</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('haberler.php?kategori=haberler')) ?>">Haberler</a></li>
                    <li><a href="<?= e(url('haberler.php?kategori=duyurular')) ?>">Duyurular</a></li>
                    <li><a href="<?= e(url('haberler.php?kategori=etkinlikler')) ?>">Etkinlikler</a></li>
                    <li><a href="<?= e(url('haberler.php?kategori=basin-bultenleri')) ?>">Basın Bültenleri</a></li>
                    <li><a href="<?= e(url('haberler.php?kategori=e-bulten')) ?>">E-Bülten</a></li>
                    <li><a href="<?= e(url('sayfa.php?slug=kurumsal-logo')) ?>">Kurumsal Logo</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-title">İletişim</h4>
                <ul class="footer-contact-list">
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        <span><?= nl2br(e(get_setting('contact_address'))) ?></span>
                    </li>
                    <li>
                        <i class="fa-solid fa-phone"></i>
                        <a href="tel:<?= e(preg_replace('/\s+/', '', get_setting('contact_phone'))) ?>"><?= e(get_setting('contact_phone')) ?></a>
                    </li>
                    <?php if (get_setting('contact_fax')): ?>
                        <li>
                            <i class="fa-solid fa-fax"></i>
                            <span><?= e(get_setting('contact_fax')) ?></span>
                        </li>
                    <?php endif; ?>
                    <li>
                        <i class="fa-regular fa-envelope"></i>
                        <a href="mailto:<?= e(get_setting('contact_email')) ?>"><?= e(get_setting('contact_email')) ?></a>
                    </li>
                </ul>

                <div style="margin-top:18px;">
                    <div style="font-size:12px; font-weight:600; color:rgba(255,255,255,0.65); text-transform:uppercase; letter-spacing:0.6px; margin-bottom:10px;">
                        Sosyal Medya
                    </div>
                    <div class="social-links-row">
                        <?php if (get_setting('social_linkedin')): ?>
                            <a href="<?= e(get_setting('social_linkedin')) ?>" target="_blank" rel="noopener" class="social-link-btn" aria-label="LinkedIn" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <?php endif; ?>
                        <?php if (get_setting('social_twitter')): ?>
                            <a href="<?= e(get_setting('social_twitter')) ?>" target="_blank" rel="noopener" class="social-link-btn" aria-label="X / Twitter" title="X / Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                        <?php endif; ?>
                        <?php if (get_setting('social_instagram')): ?>
                            <a href="<?= e(get_setting('social_instagram')) ?>" target="_blank" rel="noopener" class="social-link-btn" aria-label="Instagram" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if (get_setting('social_youtube')): ?>
                            <a href="<?= e(get_setting('social_youtube')) ?>" target="_blank" rel="noopener" class="social-link-btn" aria-label="YouTube" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <img src="<?= e(url('assets/images/logo-footer.png')) ?>" alt="KASİAD">
            <p>© <?= date('Y') ?> KASİAD - Kahramanmaraş Sanayici ve İş İnsanları Derneği | Bütün Hakları Saklıdır.</p>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Mobil menü aç/kapat (ARIA uyumlu)
    var mobileBtn = document.getElementById('mobileMenuToggle');
    var navMenu = document.getElementById('mainNavMenu');
    if (mobileBtn && navMenu) {
        var setMenuState = function (isOpen) {
            navMenu.classList.toggle('open', isOpen);
            mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            mobileBtn.setAttribute('aria-label', isOpen ? 'Menüyü Kapat' : 'Menüyü Aç');
            var icon = mobileBtn.querySelector('i');
            if (icon) {
                icon.className = isOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
            }
        };

        mobileBtn.addEventListener('click', function () {
            setMenuState(!navMenu.classList.contains('open'));
        });

        // Mobilde alt menüleri akordeon olarak aç/kapat
        navMenu.querySelectorAll('.nav-item > .nav-link').forEach(function (link) {
            var parent = link.parentElement;
            if (!parent || !parent.querySelector(':scope > .dropdown-menu')) return;
            link.addEventListener('click', function (e) {
                if (window.innerWidth <= 1100) {
                    e.preventDefault();
                    var wasOpen = parent.classList.contains('submenu-open');
                    navMenu.querySelectorAll('.nav-item.submenu-open').forEach(function (el) {
                        if (el !== parent) el.classList.remove('submenu-open');
                    });
                    parent.classList.toggle('submenu-open', !wasOpen);
                }
            });
        });

        navMenu.querySelectorAll('.dropdown-item.has-sub > a').forEach(function (subLink) {
            var parent = subLink.parentElement;
            if (!parent || !parent.querySelector(':scope > .sub-dropdown')) return;
            subLink.addEventListener('click', function (e) {
                if (window.innerWidth <= 1100) {
                    e.preventDefault();
                    parent.classList.toggle('submenu-open');
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1100 && navMenu.classList.contains('open')) {
                setMenuState(false);
            }
        });
    }

    // Sağ hızlı arama kutusu
    var searchBtn = document.getElementById('floatingSearchToggle');
    var searchBox = document.getElementById('floatingSearchBox');
    if (searchBtn && searchBox) {
        searchBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = searchBox.classList.toggle('open');
            searchBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) {
            if (!searchBox.contains(e.target) && e.target !== searchBtn) {
                searchBox.classList.remove('open');
                searchBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Anasayfa Hero Slider (Sayaç + Önceki/Sonraki + Noktalar)
    var slides = document.querySelectorAll('.hero-slide');
    var dots = document.querySelectorAll('.hero-dot');
    var counterCurrent = document.getElementById('heroSlideCurrent');
    var prevBtn = document.getElementById('heroPrevBtn');
    var nextBtn = document.getElementById('heroNextBtn');
    if (slides.length > 1) {
        var current = 0;
        var timer = null;
        var pad2 = function (n) { return n < 10 ? '0' + n : '' + n; };
        var goSlide = function (idx) {
            slides[current].classList.remove('active');
            if (dots[current]) dots[current].classList.remove('active');
            current = (idx + slides.length) % slides.length;
            slides[current].classList.add('active');
            if (dots[current]) dots[current].classList.add('active');
            if (counterCurrent) counterCurrent.textContent = pad2(current + 1);
        };
        var resetTimer = function () {
            if (timer) clearInterval(timer);
            timer = setInterval(function () { goSlide(current + 1); }, 7000);
        };
        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () {
                goSlide(i);
                resetTimer();
            });
        });
        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goSlide(current - 1);
                resetTimer();
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goSlide(current + 1);
                resetTimer();
            });
        }
        resetTimer();
    }
});
</script>
</body>
</html>
