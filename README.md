# KASİAD - Kahramanmaraş Sanayici ve İşinsanları Derneği Web Sitesi

Eski `kasiad.org.tr` mimarisine sadık kalınarak modern, hızlı, güvenli ve **cPanel (PHP 8.x)** uyumlu olarak geliştirilmiş kurumsal dernek web sitesi, üye portalı ve **VakıfBank Güvenli Ortak Ödeme (`CommonPayment/SecurePayment?PTKN=...`)** tahsilat sistemi.

---

## 1. Öne Çıkan Özellikler

* **Sıfır Ayarla Anında Çalışma:** Varsayılan olarak `SQLite` (`storage/kasiad.sqlite`) ile ilk açılışta tüm tabloları, kurumsal sayfaları, **16. Dönem Yönetim Kurulu** üyelerini ve **106 gerçek KASİAD üye firmasını** otomatik kurar. İstenirse `config.php` içinden tek satırla **cPanel MySQL** moduna alınabilir (MySQL tablolarını da ilk çalışmada otomatik kurar).
* **VakıfBank Güvenli Ortak Ödeme (`PTKN`):**
  * Kart bilgilerini sitede toplamaz; sunucu tarafında VakıfBank `RegisterTransaction` veya `CreateToken` servisinden işleme özel tek kullanımlık `PTKN` (`PaymentToken`) üretir ve üyeyi doğrudan `https://guvenliodeme.vakifbank.com.tr/CommonPayment/SecurePayment?PTKN={PTKN}` adresine yönlendirir.
  * Bankadan dönüşte `odeme-sonuc.php` üzerinden işlemi doğrular ve yazdırılabilir **Online Tahsilat Belgesi / Makbuz** üretir.
  * Canlı POS şifreleri girilene kadar uçtan uca test edilebilmesi için **Demo / Simülasyon Modu** içerir.
* **Eski Site Linkleriyle Tam Uyumluluk:** Google'da indekslenmiş eski bağlantılar (`aidat.php`, `member-list.php`, `article.php?i=...`, `article-cat.php?i=...`, `gallery.php?i=...`, `contact.php`) kırılmaz, otomatik olarak yeni sayfalara yönlenir.
* **Tam Kapsamlı Yönetim Paneli (`/admin`):** Haber/duyuru/etkinlik yönetimi, kurumsal sayfa düzenleme, yönetim kurulu düzenleme, üye rehberi & üyelik başvurularını tek tıkla onaylama, gelen VakıfBank ödemelerini izleme ve POS şifrelerini kod açmadan tanımlama.

---

## 2. cPanel'e (Veridyen vb.) Yükleme

1. Bu klasördeki tüm dosya ve klasörleri cPanel'deki `public_html` dizinine yükleyin.
2. `storage/` ve `assets/uploads/` klasörlerinin yazma iznine (`755`) sahip olduğundan emin olun (`storage/` klasörü `.htaccess` ile dışarıdan erişime otomatik kapatılmıştır).
3. **(Opsiyonel - MySQL Kullanmak İsterseniz):** cPanel -> *MySQL Veritabanları* bölümünden bir veritabanı ve kullanıcı oluşturup `config.php` dosyasındaki `DB_DRIVER` değerini `'mysql'` yaparak `DB_NAME`, `DB_USER`, `DB_PASS` alanlarını doldurun. Siteye ilk girdiğinizde tablolar ve içerikler MySQL'e otomatik kurulacaktır.

---

## 3. Varsayılan Giriş Bilgileri

* **Yönetim Paneli (`/admin/login.php`):**
  * **Kullanıcı Adı:** `admin`
  * **Şifre:** `Kasiad2026!` *(Canlıya aldığınızda Yönetim Paneli -> Site Ayarları ekranından mutlaka değiştirin.)*
* **Örnek Üye Portalı Girişi (`/uye-giris.php`):**
  * **E-Posta:** `uye@kasiad.org.tr`
  * **Şifre:** `Uye2026!`

---

## 4. VakıfBank Sanal POS Canlıya Alma Adımları

1. Yönetim Paneline (`/admin`) giriş yapıp **VakıfBank POS Ayarları** menüsüne gidin.
2. VakıfBank'tan aldığınız:
   * **Üye İşyeri Numarası (`HostMerchantId`)**
   * **Terminal Numarası (`HostTerminalId`)**
   * **Sanal POS Şifresi (`MerchantPassword`)**
   bilgilerini girin.
3. Çalışma Modunu **Canlı Ortam (`guvenliodeme.vakifbank.com.tr`)** olarak seçip kaydedin.
4. Hosting sunucunuzun IP adresinin VakıfBank Sanal POS panelinde izinli IP (Whitelist) listesinde tanımlı olduğundan ve sitenizde `https://` (SSL) aktif olduğundan emin olun.
