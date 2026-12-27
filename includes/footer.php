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
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <img src="<?= e(url('assets/images/logo-footer.png')) ?>" alt="KASİAD">
            <p>© <?= date('Y') ?> KASİAD - Kahramanmaraş Sanayici ve İşinsanları Derneği | Bütün Hakları Saklıdır.</p>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Mobil menü aç/kapat
    var mobileBtn = document.getElementById('mobileMenuToggle');
    var navMenu = document.getElementById('mainNavMenu');
    if (mobileBtn && navMenu) {
        mobileBtn.addEventListener('click', function () {
            navMenu.classList.toggle('open');
        });
    }

    // Sağ hızlı arama kutusu
    var searchBtn = document.getElementById('floatingSearchToggle');
    var searchBox = document.getElementById('floatingSearchBox');
    if (searchBtn && searchBox) {
        searchBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            searchBox.classList.toggle('open');
        });
        document.addEventListener('click', function (e) {
            if (!searchBox.contains(e.target) && e.target !== searchBtn) {
                searchBox.classList.remove('open');
            }
        });
    }

    // Anasayfa Hero Slider
    var slides = document.querySelectorAll('.hero-slide');
    var dots = document.querySelectorAll('.hero-dot');
    if (slides.length > 1) {
        var current = 0;
        var goSlide = function (idx) {
            slides[current].classList.remove('active');
            if (dots[current]) dots[current].classList.remove('active');
            current = (idx + slides.length) % slides.length;
            slides[current].classList.add('active');
            if (dots[current]) dots[current].classList.add('active');
        };
        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () {
                goSlide(i);
            });
        });
        setInterval(function () {
            goSlide(current + 1);
        }, 6500);
    }
});
</script>
</body>
</html>
