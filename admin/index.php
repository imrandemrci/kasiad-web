<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();
$totalMembers = (int)$pdo->query('SELECT COUNT(*) FROM members WHERE is_active = 1')->fetchColumn();
$totalSlides = (int)$pdo->query('SELECT COUNT(*) FROM hero_slides WHERE is_active = 1')->fetchColumn();
$paidTotal = (float)$pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'paid'")->fetchColumn();
$pendingAppsCount = (int)$pdo->query("SELECT COUNT(*) FROM membership_applications WHERE status = 'pending'")->fetchColumn();

$recentPayments = $pdo->query('SELECT * FROM payments ORDER BY created_at DESC LIMIT 5')->fetchAll();
$posMode = get_setting('vakifbank_mode', 'demo');

admin_header('Başlangıç — Hızlı İşlemler', 'dashboard');
?>

<p style="margin:0 0 20px; font-size:15px; color:var(--muted);">
    Yapacağınız işi seçin. Sistem sizi doğrudan ilgili yönetim ekranına götürsün.
</p>

<!-- Görev Odaklı 01..06 Hızlı İşlem Kartları -->
<div class="task-cards-grid">
    <a href="<?= e(url('admin/sayfalar.php')) ?>" class="task-card featured">
        <div class="task-head">
            <span class="task-num">01</span>
            <div>
                <div class="task-eyebrow">YAZI VE BAŞLIKLAR</div>
                <h2 class="task-title">Bir sayfadaki yazıyı değiştir</h2>
                <p class="task-desc">Tarihçe, Başkanın Mesajı, Vizyon, Tüzük ve proje sayfalarındaki metinleri düzenleyip yayınlayın.</p>
            </div>
        </div>
        <span class="task-action">Sayfa seç →</span>
    </a>

    <a href="<?= e(url('admin/anasayfa-slider.php')) ?>" class="task-card">
        <div class="task-head">
            <span class="task-num">02</span>
            <div>
                <div class="task-eyebrow">ANA SAYFA (<?= $totalSlides ?> AKTİF SLAYT)</div>
                <h2 class="task-title">Ana sayfa görselini değiştir</h2>
                <p class="task-desc">Tam ekran slider fotoğraflarını, üst etiketleri, başlıkları ve her slayta özel iki butonu düzenleyin.</p>
            </div>
        </div>
        <span class="task-action">Ana sayfayı düzenle →</span>
    </a>

    <a href="<?= e(url('admin/uyeler.php')) ?>" class="task-card">
        <div class="task-head">
            <span class="task-num">03</span>
            <div>
                <div class="task-eyebrow">ÜYE REHBERİ (<?= $totalMembers ?> FİRMA)</div>
                <h2 class="task-title">Üye veya yönetici ekle</h2>
                <p class="task-desc">Üye firma rehberini, kurumsal üyelik başvurularını<?= $pendingAppsCount > 0 ? " ({$pendingAppsCount} yeni)" : '' ?> ve yönetim kurulunu yönetin.</p>
            </div>
        </div>
        <span class="task-action">Üyeleri aç →</span>
    </a>

    <a href="<?= e(url('admin/pos-ayarlari.php')) ?>" class="task-card">
        <div class="task-head">
            <span class="task-num">04</span>
            <div>
                <div class="task-eyebrow">AİDAT VE ÖDEME</div>
                <h2 class="task-title">Yıllık aidat ve VakıfBank POS</h2>
                <p class="task-desc">Varsayılan aidat tutarını değiştirin, VakıfBank POS şifrelerini girin ve gelen online tahsilatları izleyin.</p>
            </div>
        </div>
        <span class="task-action">Ödeme ayarlarını aç →</span>
    </a>

    <a href="<?= e(url('admin/manset.php')) ?>" class="task-card">
        <div class="task-head">
            <span class="task-num">05</span>
            <div>
                <div class="task-eyebrow">HABER VE MANŞET (BASINDA KASİAD)</div>
                <h2 class="task-title">Yeni manşet haberi ekle</h2>
                <p class="task-desc">Basında çıkan KASİAD haberlerinin başlık, fotoğraf ve dış kaynak bağlantısını tek formda yayınlayın.</p>
            </div>
        </div>
        <span class="task-action">Yeni manşet ekle →</span>
    </a>

    <a href="<?= e(url('admin/haberler.php')) ?>" class="task-card">
        <div class="task-head">
            <span class="task-num">06</span>
            <div>
                <div class="task-eyebrow">HABERLER VE DUYURULAR</div>
                <h2 class="task-title">Yeni haber veya duyuru yaz</h2>
                <p class="task-desc">Başlık, kapak fotoğrafı ve metni girip Haberler, Duyurular veya Etkinlikler sayfasında yayınlayın.</p>
            </div>
        </div>
        <span class="task-action">Yeni haber ekle →</span>
    </a>
</div>

<!-- Daha Az Kullanılan Diğer Yönetim Araçları -->
<div class="secondary-tools-bar">
    <div>
        <div style="font-size:10.5px; font-weight:700; letter-spacing:0.8px; text-transform:uppercase; color:var(--muted);">DAHA AZ KULLANILAN</div>
        <div style="font-size:16px; font-weight:700; color:var(--navy); margin-top:2px;">Diğer yönetim araçları</div>
    </div>
    <div class="pill-links">
        <a href="<?= e(url('admin/odemeler.php')) ?>" class="pill-link">Gelen tahsilatlar (<?= e(format_money($paidTotal)) ?>)</a>
        <a href="<?= e(url('admin/yonetim-kurulu.php')) ?>" class="pill-link">Yönetim kurulu &amp; komiteler</a>
        <a href="<?= e(url('admin/menu-ayarlari.php')) ?>" class="pill-link">Menü ayarları</a>
        <a href="<?= e(url('admin/mesajlar.php')) ?>" class="pill-link">İletişim mesajları</a>
        <a href="<?= e(url('admin/ayarlar.php')) ?>" class="pill-link">Site &amp; şifre ayarları</a>
    </div>
</div>

<!-- Son Online Tahsilatlar Özeti -->
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
        <div>
            <h3 style="margin:0;">Son Online Ödeme İşlemleri</h3>
            <small style="color:var(--muted);">
                VakıfBank POS Durumu:
                <strong><?= $posMode === 'live' ? 'Canlı Ortam' : ($posMode === 'test' ? 'Test Ortamı' : 'Demo Simülasyon Modu') ?></strong>
            </small>
        </div>
        <a href="<?= e(url('admin/odemeler.php')) ?>" class="btn btn-secondary btn-sm">Tüm Tahsilatları Gör</a>
    </div>

    <?php if (empty($recentPayments)): ?>
        <p style="color:var(--muted); margin:0;">Henüz kayıtlı bir ödeme işlemi bulunmuyor.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Sipariş No</th>
                    <th>Üye Firma</th>
                    <th>Tür</th>
                    <th>Tutar</th>
                    <th>Durum</th>
                    <th>Tarih</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentPayments as $p): ?>
                    <tr>
                        <td><code><?= e($p['order_id']) ?></code></td>
                        <td><strong><?= e($p['company_name']) ?></strong></td>
                        <td><?= e($p['payment_type']) ?></td>
                        <td><strong><?= e(format_money($p['amount'])) ?></strong></td>
                        <td>
                            <?php if ($p['status'] === 'paid'): ?>
                                <span class="status-paid">Ödendi</span>
                            <?php elseif ($p['status'] === 'failed'): ?>
                                <span class="status-failed">Başarısız</span>
                            <?php else: ?>
                                <span class="status-pending">Bekliyor</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($p['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
