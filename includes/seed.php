<?php
/**
 * KASİAD İlk Kurulum Verileri (Gerçek Kurumsal İçerikler, Yönetim Kurulu ve 106 Üye Firma)
 */

declare(strict_types=1);

function seed_initial_data(PDO $pdo): void
{
    // 1. Temel Site ve VakıfBank Sanal POS Ayarları
    $defaultSettings = [
        'site_installed' => '1',
        'site_title' => 'KASİAD - Kahramanmaraş Sanayici ve İş İnsanları Derneği',
        'site_short_title' => 'KASİAD',
        'site_description' => 'Kahramanmaraş Sanayici ve İş İnsanları Derneği (KASİAD) resmi web sitesi. 1998\'den bu yana üretim ve proje odaklı sivil toplum kuruluşu.',
        'contact_address' => 'Bahçelievler Mah. 100. Yıl Cad. No:19 Dulkadiroğlu / Kahramanmaraş',
        'contact_phone' => '+90 344 232 16 02',
        'contact_fax' => '+90 344 232 16 03',
        'contact_email' => 'info@kasiad.org.tr',
        'social_linkedin' => 'https://tr.linkedin.com/company/kasiad-kahramanmara%C5%9F',
        'social_twitter' => 'https://twitter.com/46kasiad',
        'social_instagram' => 'https://instagram.com/46kasiad',
        'social_youtube' => 'https://www.youtube.com/channel/UC4kWey_CEGELAs74iiLYfVA',
        'default_annual_dues' => '',
        'bank_iban_info' => 'VakıfBank Kahramanmaraş Ticari Şube - Kahramanmaraş Sanayici ve İşinsanları Derneği',

        // VakıfBank Güvenli Ortak Ödeme (CommonPayment/SecurePayment?PTKN=...) Ayarları
        'vakifbank_mode' => 'demo', // 'demo', 'test', 'live'
        'vakifbank_api_type' => 'common_payment', // 'common_payment' (RegisterTransaction -> PTKN) veya 'apigateway' (CreateToken -> PTKN)
        'vakifbank_merchant_id' => '',
        'vakifbank_terminal_id' => '',
        'vakifbank_password' => '',
        'vakifbank_live_register_url' => 'https://cpweb.vakifbank.com.tr/CommonPayment/api/RegisterTransaction',
        'vakifbank_live_query_url' => 'https://cpweb.vakifbank.com.tr/CommonPayment/api/VposTransaction',
        'vakifbank_live_secure_url' => 'https://guvenliodeme.vakifbank.com.tr/CommonPayment/SecurePayment?PTKN=',
        'vakifbank_test_register_url' => 'https://cptest.vakifbank.com.tr/CommonPayment/api/RegisterTransaction',
        'vakifbank_test_query_url' => 'https://cptest.vakifbank.com.tr/CommonPayment/api/VposTransaction',
        'vakifbank_test_secure_url' => 'https://cptest.vakifbank.com.tr/CommonPayment/SecurePayment?PTKN=',
        'vakifbank_gateway_live_url' => 'https://inbound.apigateway.vakifbank.com.tr/commonPayment/CreateToken',
        'vakifbank_gateway_test_url' => 'https://inbound.apigatewaytest.vakifbank.com.tr:8443/commonPayment/CreateToken',
    ];

    $stmtSetting = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)');
    foreach ($defaultSettings as $k => $v) {
        $stmtSetting->execute([$k, $v]);
    }

    // 2. Varsayılan Yönetici Hesabı
    $stmtAdmin = $pdo->prepare('INSERT INTO admins (username, full_name, email, password_hash) VALUES (?, ?, ?, ?)');
    $stmtAdmin->execute([
        'admin',
        'KASİAD Sistem Yöneticisi',
        'info@kasiad.org.tr',
        password_hash('Kasiad2026!', PASSWORD_DEFAULT),
    ]);

    // 3. Kurumsal Sayfalar, İnisiyatifler ve Kahramanmaraş Sayfaları (Eski article.php?i=... ID eşleşmeli)
    $pages = [
        [
            'legacy_id' => 4,
            'slug' => 'tarihce',
            'section' => 'kurumsal',
            'title' => 'Tarihçe',
            'subtitle' => '1998\'den Günümüze Kahramanmaraş İş Dünyasının Ortak Çatısı',
            'sort_order' => 1,
            'content' => '<p>Kahramanmaraş Sanayici ve İşinsanları Derneği (KASİAD), <strong>1998 yılı Şubat ayında</strong> Kahramanmaraş\'ta üyeleri arasında iletişim ağını geliştirerek kentsel lobi oluşturmak, kent ekonomisine yön vermek, üyelerine organizasyonel projeler hazırlayarak ekonomik ve sosyal gelişimi daha yükseklere taşımak amacıyla kurulmuştur.</p>
<p>Sivil toplum örgütlerinin giderek önem ve değer kazandığı, etki alanının hızla geliştiği ve iş dünyasında artan rekabet koşullarında bir nevi üst kimlik olduğu günümüzde, KASİAD bu gerçeği geleneksel dernekçi anlayış yerine <strong>proje ve üretim odaklı sivil toplum mantalitesi</strong> ile pekiştirmektedir.</p>
<p>Bölgesel bir marka sivil toplum okulu ve üyelerinin proje üretim üssü olmayı amaçlayan KASİAD, bu hedefine insan aklına ve emeğine yatırım yaparak her geçen gün yaklaşmakta ve Kahramanmaraş\'ta "trendsetter" anlayışının ilk örneği olmanın gururunu yaşamaktadır.</p>
<p>KASİAD, her yıl düzenli olarak İstanbul Sanayi Odası (İSO) tarafından açıklanan <strong>Türkiye\'nin İlk 500 ve İkinci 500 Büyük Sanayi Kuruluşu</strong> içinde yer alan üyeleriyle temsil edilmekte, üyelerinin <strong>50.000\'i aşkın çalışanı</strong> ile ülke ekonomisine son derece önemli bir katkı sağlamakta ve iş dünyasının saygın bir kurumu olarak sivil toplumda etkin rol almaktadır.</p>',
        ],
        [
            'legacy_id' => 5,
            'slug' => 'vizyon',
            'section' => 'kurumsal',
            'title' => 'Vizyon ve Misyon',
            'subtitle' => 'Üretim Kültürünü Ortak Akıl ve Yenilikçilikle Geleceğe Taşıyoruz',
            'sort_order' => 2,
            'content' => '<h4>Vizyonumuz</h4>
<p>Kahramanmaraş\'ın köklü sanayi ve girişimcilik birikimini küresel rekabet gücü yüksek, katma değerli üretim, dijital dönüşüm ve sürdürülebilir kalkınma ilkeleriyle geleceğe taşıyan; Türkiye\'nin en etkin ve öncü bölgesel iş dünyası kuruluşlarından biri olmaktır.</p>
<h4>Misyonumuz</h4>
<ul>
<li>Sanayici ve iş insanlarımız arasındaki dayanışmayı, ortak aklı ve iş birliği kültürünü güçlendirmek,</li>
<li>Şehir ve bölge ekonomisini ilgilendiren stratejik konularda bilimsel veriye dayalı politika ve projeler geliştirmek,</li>
<li>Üyelerimizin kurumsallaşma, ihracat, yeşil dönüşüm ve Ar-Ge kapasitelerini artıracak eğitim ve iş ağları sunmak,</li>
<li>Genç ve kadın girişimciliğini destekleyerek Kahramanmaraş\'ın sosyal ve ekonomik refahına kalıcı değer üretmektir.</li>
</ul>',
        ],
        [
            'legacy_id' => 2,
            'slug' => 'danisma-kurulu-mesaji',
            'section' => 'kurumsal',
            'title' => 'Başkanın ve Danışma Kurulunun Mesajı',
            'subtitle' => 'Ortak Akıl, Güçlü Sanayi, Yeni Kahramanmaraş',
            'sort_order' => 3,
            'content' => '<p>Değerli Üyelerimiz ve İş Dünyamızın Kıymetli Temsilcileri,</p>
<p>Kahramanmaraş, yüzyıllardır süregelen üretim azmi, müteşebbis ruhu ve sanayi disipliniyle Türkiye ekonomisinin lokomotif şehirlerinden biridir. 1998 yılında kurulan KASİAD, bu büyük üretim gücünün ortak sesi ve stratejik düşünce merkezi olarak çeyrek asrı aşkın süredir şehrimize hizmet etmektedir.</p>
<p>Yeni dönemde hedefimiz; Kahramanmaraş\'ı yalnızca geleneksel sanayi kollarında değil, yüksek teknolojili üretimde, sürdürülebilir enerjide, dijital dönüşümde ve uluslararası ticarette daha üst liglere taşımaktır. Dayanışma kültürümüzden aldığımız güçle şehrimizin yeniden yapılanma ve ekonomik atılım sürecine öncülük etmeye kararlılıkla devam ediyoruz.</p>
<p><strong>KASİAD Yönetim ve Danışma Kurulu</strong></p>',
        ],
        [
            'legacy_id' => 1,
            'slug' => 'tuzuk',
            'section' => 'kurumsal',
            'title' => 'Dernek Tüzüğü',
            'subtitle' => 'Kahramanmaraş Sanayici ve İşinsanları Derneği Kuruluş ve İşleyiş Esasları',
            'sort_order' => 4,
            'content' => '<h4>Madde 1 - Derneğin Adı ve Merkezi</h4>
<p>Derneğin adı <strong>"Kahramanmaraş Sanayici ve İşinsanları Derneği"</strong>dir. Kısa adı <strong>KASİAD</strong>\'dır. Derneğin merkezi Kahramanmaraş\'tır.</p>
<h4>Madde 2 - Derneğin Amacı</h4>
<p>Anayasamızın öngördüğü ekonomi esaslarına ve Atatürk ilkelerine uygun olarak; Türkiye\'nin ve Kahramanmaraş\'ın ekonomik, sanayi, teknolojik ve sosyal kalkınmasına katkıda bulunmak, sanayici ve iş insanlarının ortak sorunlarına çözüm önerileri geliştirmek, mesleki ve kurumsal iş birliğini artırmaktır.</p>
<h4>Madde 3 - Üyelik Koşulları</h4>
<p>Fiil ehliyetine sahip bulunan, derneğin amaç ve ilkelerini benimseyerek bu doğrultuda çalışmayı kabul eden ve mevzuatın öngördüğü koşulları taşıyan sanayici, ticaret erbabı, yönetici ve girişimciler Yönetim Kurulu kararı ile derneğe üye olabilirler.</p>
<h4>Madde 4 - Derneğin Organları</h4>
<ul>
<li>Genel Kurul</li>
<li>Yönetim Kurulu</li>
<li>Denetleme Kurulu</li>
<li>Disiplin Kurulu</li>
<li>Yüksek Danışma Kurulu ve Çalışma Grupları</li>
</ul>',
        ],
        [
            'legacy_id' => 3,
            'slug' => 'faaliyet-raporu',
            'section' => 'kurumsal',
            'title' => 'Faaliyet Raporu',
            'subtitle' => 'KASİAD Dönemsel Çalışmalar, Projeler ve Ekonomik Etki Raporları',
            'sort_order' => 5,
            'content' => '<p>KASİAD, her çalışma döneminde şeffaflık ve hesap verebilirlik ilkeleri çerçevesinde tüm proje, zirve, sektörel rapor ve çalışma grubu çıktılarını üyeleri ve kamuoyu ile paylaşmaktadır.</p>
<h4>Öne Çıkan Faaliyet Başlıklarımız</h4>
<ul>
<li><strong>Ekonomi ve Kalkınma Zirveleri:</strong> Ulusal ve uluslararası ekonomistlerin, bakanlık temsilcilerinin ve sanayicilerin katılımıyla düzenlenen vizyon toplantıları.</li>
<li><strong>KASİAD Akademi &amp; Kariyer Kampı:</strong> Üniversite-sanayi iş birliği kapsamında genç yeteneklerin Kahramanmaraş iş dünyasına kazandırılması.</li>
<li><strong>Dış Ticaret ve İhracat Heyetleri:</strong> Üye firmalarımızın yeni ihracat pazarlarına açılmasını destekleyen uluslararası iş forumları ve B2B ikili görüşmeler.</li>
<li><strong>Sürdürülebilirlik ve Dijital Dönüşüm:</strong> Avrupa Yeşil Mutabakatı, karbon ayak izi yönetimi ve sanayide dijitalleşme rehberlik programları.</li>
</ul>',
        ],
        [
            'legacy_id' => 6,
            'slug' => 'manifesto',
            'section' => 'manifesto',
            'title' => 'KASİAD Manifestosu',
            'subtitle' => 'Üreten, Geliştiren ve Paylaşan Bir Kahramanmaraş İçin İlkelerimiz',
            'sort_order' => 6,
            'content' => '<p>Bizler, Kahramanmaraş Sanayici ve İşinsanları Derneği (KASİAD) üyeleri olarak; üretimin yalnızca ekonomik bir faaliyet değil, toplumsal refahın, istihdamın ve şehir kültürünün temel taşı olduğuna inanıyoruz.</p>
<blockquote>"Geleneksel dernekçilik yerine; proje üreten, bilime ve insan kaynağına yatırım yapan, ortak akılla geleceği inşa eden bir iş dünyası kültürü."</blockquote>
<ul>
<li><strong>Etik ve Şeffaf İş Kültürü:</strong> Ticari hayatta güveni, dürüstlüğü ve kurumsal yönetişimi esas alırız.</li>
<li><strong>İnsana ve Bilime Yatırım:</strong> Kalıcı rekabet üstünlüğünün nitelikli insan kaynağı, Ar-Ge ve inovasyonla mümkün olduğunu biliriz.</li>
<li><strong>Sürdürülebilir Gelecek:</strong> Doğaya, çevreye ve gelecek nesillere karşı sorumluluk bilinciyle yeşil ve temiz üretimi destekleriz.</li>
<li><strong>Kentsel Dayanışma:</strong> Kahramanmaraş\'ın ekonomik, kültürel ve sosyal gelişimini bir bütün olarak görür, şehrimizin marka değerini yükseltmek için birlikte çalışırız.</li>
</ul>',
        ],
        [
            'legacy_id' => 8,
            'slug' => 'nasil-uye-olurum',
            'section' => 'uyeler',
            'title' => 'Nasıl Üye Olurum?',
            'subtitle' => 'KASİAD Ailesine Katılım Süreci ve Başvuru Koşulları',
            'sort_order' => 7,
            'content' => '<p>Kahramanmaraş\'ta sanayi, ticaret veya hizmet sektörlerinde faaliyet gösteren, dernek tüzüğümüzdeki ilkeleri benimseyen iş insanları ve kurum temsilcileri KASİAD üyeliğine başvurabilirler.</p>
<h4>Üyelik Başvuru Adımları</h4>
<ol>
<li><strong>Online Ön Başvuru:</strong> Sitemizdeki <a href="uyelik-basvuru.php">Üyelik Ön Başvuru Formu</a>\'nu doldurarak kurumsal bilgilerinizi ve referanslarınızı iletebilirsiniz.</li>
<li><strong>Üye İlişkileri Değerlendirmesi:</strong> Başvurunuz Üye İlişkileri Çalışma Grubumuz tarafından incelenir ve gerekli resmi evrak listesi tarafınıza iletilir.</li>
<li><strong>Yönetim Kurulu Kararı:</strong> Dernek Tüzüğü uyarınca Yönetim Kurulu değerlendirmesi sonrasında üyelik kaydınız tamamlanır ve üye portal erişiminiz aktif edilir.</li>
</ol>',
        ],
        [
            'legacy_id' => 10,
            'slug' => 'kurumsal-logo',
            'section' => 'medya',
            'title' => 'Kurumsal Kimlik ve Logo',
            'subtitle' => 'KASİAD Resmi Logo Kullanım Standartları',
            'sort_order' => 8,
            'content' => '<p>KASİAD kurumsal logosu; Kahramanmaraş sanayisinin çarkını, 1998 kuruluş yılını ve ileriye dönük dinamik vizyonu simgeleyen kırmızı ivme okunu bir araya getirir.</p>
<p>Basın bültenleri, ortak etkinlikler ve kurumsal materyallerde resmi logomuzu oranlarını bozmadan aşağıdaki bağlantıdan indirerek kullanabilirsiniz:</p>
<p><a href="assets/images/logo.png" download class="btn-kasiad">KASİAD Resmi Logoyu İndir (PNG)</a></p>',
        ],
        [
            'legacy_id' => 11,
            'slug' => 'yerel-perspektif',
            'section' => 'kahramanmaras',
            'title' => 'Yerel Perspektif',
            'subtitle' => 'Anadolu\'nun Üretim ve Kültür Kavşağı: Kahramanmaraş',
            'sort_order' => 9,
            'content' => '<p>Kahramanmaraş; Akdeniz, Doğu Anadolu ve Güneydoğu Anadolu bölgelerinin kesişim noktasındaki stratejik konumu, zengin su kaynakları, verimli tarım arazileri ve köklü zanaat geleneğinden doğan güçlü sanayisiyle Türkiye\'nin önde gelen üretim merkezlerinden biridir.</p>
<p>Tarihi boyunca tekstilden metal işlemeciliğine, kuyumculuktan gıda sanayisine kadar geniş bir üretim yelpazesi geliştiren şehir, güçlü girişimcilik ruhuyla bölgesel kalkınmaya öncülük etmektedir.</p>',
        ],
        [
            'legacy_id' => 12,
            'slug' => 'ozel-sektor-yatirimlari',
            'section' => 'kahramanmaras',
            'title' => 'Özel Sektör Yatırımları',
            'subtitle' => 'İSO İlk 1000 Sanayi Kuruluşunda Güçlü Kahramanmaraş Temsili',
            'sort_order' => 10,
            'content' => '<p>Kahramanmaraş özel sektörü; tekstil ve konfeksiyon başta olmak üzere çelik mutfak eşyaları, kağıt ve ambalaj, enerji, çimento, gıda ve altın/kuyumculuk sektörlerinde yaptığı büyük ölçekli yatırımlarla Türkiye sanayisinde üst sıralarda yer almaktadır.</p>
<p>KASİAD üyesi sanayi kuruluşları, modern üretim tesisleri, yenilenebilir enerji yatırımları ve yüksek istihdam kapasiteleriyle hem yerel tedarik zincirini büyütmekte hem de 130\'dan fazla ülkeye ihracat gerçekleştirmektedir.</p>',
        ],
        [
            'legacy_id' => 13,
            'slug' => 'ekonomik-yapi',
            'section' => 'kahramanmaras',
            'title' => 'Ekonomik Yapı',
            'subtitle' => 'Üretim, İstihdam ve İhracat Odaklı Kent Ekonomisi',
            'sort_order' => 11,
            'content' => '<p>Kahramanmaraş ekonomisi, sanayi üretimi ve dış ticaret odaklı dinamik bir yapıya sahiptir. Türkiye iplik ve kumaş üretiminin önemli bir bölümünü karşılayan kent, aynı zamanda metal mutfak gereçleri ve kuyumculukta Türkiye\'nin en büyük üretim kümelenmelerinden birine ev sahipliği yapmaktadır.</p>
<p>Organize Sanayi Bölgeleri, uzmanlaşmış sanayi siteleri ve genç nüfus potansiyeli ile Kahramanmaraş, katma değerli üretim ve teknolojik dönüşüm yatırımları için güçlü fırsatlar sunmaktadır.</p>',
        ],
        // Anasayfa KASİAD İnisiyatifleri (Eski sitedeki 7 kutu ile birebir uyumlu)
        [
            'legacy_id' => 335,
            'slug' => 'kasiad-akademi',
            'section' => 'inisiyatif',
            'title' => 'KASİAD Akademi',
            'subtitle' => 'İş Dünyası İçin Sürekli Eğitim ve Kurumsal Gelişim Platformu',
            'sort_order' => 20,
            'content' => '<p><strong>KASİAD Akademi</strong>, üye firmalarımızın yöneticileri, çalışanları ve genç profesyoneller için dış ticaret, finansal yönetim, aile şirketlerinde kurumsallaşma, liderlik ve sürdürülebilirlik alanlarında uzman eğitimleri düzenleyen kurumsal gelişim platformumuzdur.</p>',
        ],
        [
            'legacy_id' => 334,
            'slug' => 'kasiad-bilisim',
            'section' => 'inisiyatif',
            'title' => 'KASİAD Bilişim',
            'subtitle' => 'Sanayide Dijital Dönüşüm, Endüstri 4.0 ve Teknoloji Vizyonu',
            'sort_order' => 21,
            'content' => '<p><strong>KASİAD Bilişim</strong>, Kahramanmaraş sanayisinin dijital dönüşüm, yapay zeka, siber güvenlik, ERP/MES entegrasyonları ve akıllı üretim teknolojilerine adaptasyonunu hızlandırmak amacıyla yürütülen teknoloji çalışmalarını kapsar.</p>',
        ],
        [
            'legacy_id' => 336,
            'slug' => 'kasiad-startup',
            'section' => 'inisiyatif',
            'title' => 'KASİAD Start-UP',
            'subtitle' => 'Yenilikçi Girişimler ile Sanayi Sermayesini Buluşturan Köprü',
            'sort_order' => 22,
            'content' => '<p><strong>KASİAD Start-UP</strong>, yenilikçi iş fikirlerine sahip genç girişimcileri Kahramanmaraş\'ın deneyimli sanayicileri ve melek yatırımcılarıyla bir araya getirerek bölgede teknoloji tabanlı girişimcilik ekosistemini büyütmeyi hedefler.</p>',
        ],
        [
            'legacy_id' => 375,
            'slug' => 'kasiad-sanat',
            'section' => 'inisiyatif',
            'title' => 'KASİAD Sanat',
            'subtitle' => 'Kültür, Sanat ve Şehir Estetiğine Katkı Projeleri',
            'sort_order' => 23,
            'content' => '<p><strong>KASİAD Sanat</strong>, ekonomik kalkınmanın kültürel ve sanatsal gelişimle bütünleştiğinde kalıcı olacağı bilinciyle; Kahramanmaraş\'ın edebiyat, sanat ve kültür mirasını destekleyen sergi, yayın ve etkinlikler düzenler.</p>',
        ],
        [
            'legacy_id' => 512,
            'slug' => 'kasiad-kariyer-kampi',
            'section' => 'inisiyatif',
            'title' => 'KASİAD Kariyer Kampı',
            'subtitle' => 'Genç Yetenekler ile Kahramanmaraş Sanayisini Buluşturan Program',
            'sort_order' => 24,
            'content' => '<p><strong>KASİAD Kariyer Kampı</strong>, üniversite öğrencileri ve yeni mezun gençlerin sanayi tesislerini yerinde tanımasını, iş dünyası liderlerinden mentorluk almasını ve üye firmalarımızda staj/istihdam olanaklarına erişmesini sağlayan vizyoner insan kaynakları programımızdır.</p>',
        ],
        [
            'legacy_id' => 549,
            'slug' => 'kasiad-ekonomi-zirvesi',
            'section' => 'inisiyatif',
            'title' => 'KASİAD Ekonomi Zirvesi',
            'subtitle' => 'Küresel ve Ulusal Ekonomik Gelişmelerin Değerlendirildiği Üst Düzey Buluşma',
            'sort_order' => 25,
            'content' => '<p><strong>KASİAD Ekonomi Zirvesi</strong>, Türkiye\'nin önde gelen ekonomistlerini, finans dünyası temsilcilerini, akademisyenleri ve bölge sanayicilerini Kahramanmaraş\'ta buluşturarak gelecek dönemin ekonomik yol haritasına ışık tutar.</p>',
        ],
    ];

    $stmtPage = $pdo->prepare(
        'INSERT INTO pages (legacy_id, slug, section, title, subtitle, content, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ($pages as $p) {
        $stmtPage->execute([
            $p['legacy_id'],
            $p['slug'],
            $p['section'],
            $p['title'],
            $p['subtitle'],
            $p['content'],
            $p['sort_order'],
        ]);
    }

    // 4. Yönetim Kurulu (16. Dönem Gerçek Liste) ve Kurullar / Çalışma Grupları
    $board = [
        ['yonetim-kurulu', 'Yönetim Kurulu', 'İsmail Dinçer', 'Yönetim Kurulu Başkanı', 'KASİAD 16. Dönem Yönetim Kurulu', 1],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'İsmail Kurtul', 'Yönetim Kurulu Başkan Yardımcısı', 'KASİAD Yönetim Kurulu', 2],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Saadet Kübra Tanrıverdi', 'Yönetim Kurulu Başkan Yardımcısı', 'KASİAD Yönetim Kurulu', 3],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'İsmail Nohutlu', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 4],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Çağatay Emirmahmutoğlu', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 5],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Abdullah Demir', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 6],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Merve Çelebi', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 7],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Emre Sezal', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 8],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Ertuğrul Kazancı', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 9],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Melih Hüsnü Öksüz', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 10],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Hacı Mustafa Sağ', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 11],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Sevde Tanrıverdi Doğan', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 12],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Ebrar Akkaya', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 13],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Veysel Onur Kaynar', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 14],
        ['yonetim-kurulu', 'Yönetim Kurulu', 'Alperen Balsuyu', 'Yönetim Kurulu Üyesi', 'KASİAD Yönetim Kurulu', 15],

        ['danisma-kurulu', 'Danışma Kurulu', 'Ashabil Tanrıverdi', 'Danışma Kurulu Üyesi', '', 1],
        ['danisma-kurulu', 'Danışma Kurulu', 'Alişan Arıkan', 'Danışma Kurulu Üyesi', '', 2],
        ['danisma-kurulu', 'Danışma Kurulu', 'Mahmut Arıkan', 'Danışma Kurulu Üyesi', '', 3],
        ['danisma-kurulu', 'Danışma Kurulu', 'Atila Kanbur', 'Danışma Kurulu Üyesi', '', 4],
        ['danisma-kurulu', 'Danışma Kurulu', 'Kemal Karaküçük', 'Danışma Kurulu Üyesi', '', 5],
        ['genc-kasiad', 'Genç KASİAD', 'Genç KASİAD Kurulu', 'Genç Girişimciler ve Yeni Nesil Sanayiciler', 'KASİAD Gençlik Yapılanması', 1],
        ['denetleme-kurulu', 'Denetleme Kurulu', 'Ahmet Balsuyu', 'Denetleme Kurulu Üyesi', '', 1],
        ['denetleme-kurulu', 'Denetleme Kurulu', 'Ali Rıza Zabun', 'Denetleme Kurulu Üyesi', '', 2],
        ['denetleme-kurulu', 'Denetleme Kurulu', 'Yavuz Karaçay', 'Denetleme Kurulu Üyesi', '', 3],
        ['disiplin-kurulu', 'Disiplin Kurulu', 'Hüseyin Nohutlu', 'Disiplin Kurulu Üyesi', '', 1],
        ['disiplin-kurulu', 'Disiplin Kurulu', 'Hüseyin Özdal', 'Disiplin Kurulu Üyesi', '', 2],
        ['disiplin-kurulu', 'Disiplin Kurulu', 'Ali Onur Parlakyiğit', 'Disiplin Kurulu Üyesi', '', 3],

        ['calisma-gruplari', 'Çalışma Grupları', 'Dijital Dönüşüm Çalışma Grubu', 'Teknoloji, Endüstri 4.0 ve Dijitalleşme', 'KASİAD Çalışma Grubu', 1],
        ['calisma-gruplari', 'Çalışma Grupları', 'Ekonomi ve Finans Çalışma Grubu', 'Makroekonomi, Teşvikler ve Finansmana Erişim', 'KASİAD Çalışma Grubu', 2],
        ['calisma-gruplari', 'Çalışma Grupları', 'Girişimcilik Çalışma Grubu', 'Start-Up Ekosistemi ve İnovasyon', 'KASİAD Çalışma Grubu', 3],
        ['calisma-gruplari', 'Çalışma Grupları', 'Sosyal ve Bölgesel Kalkınma Grubu', 'Kentsel Gelişim ve Sosyal Sorumluluk', 'KASİAD Çalışma Grubu', 4],
        ['calisma-gruplari', 'Çalışma Grupları', 'Sürdürülebilirlik Çalışma Grubu', 'Yeşil Mutabakat, Enerji Verimliliği ve Çevre', 'KASİAD Çalışma Grubu', 5],
        ['calisma-gruplari', 'Çalışma Grupları', 'Üye İlişkileri Çalışma Grubu', 'Üye İletişimi, Sektörel İş Birliği ve Ağ Geliştirme', 'KASİAD Çalışma Grubu', 6],
    ];

    $stmtBoard = $pdo->prepare(
        'INSERT INTO board_members (group_slug, group_title, full_name, role_title, company_name, sort_order) VALUES (?, ?, ?, ?, ?, ?)'
    );
    foreach ($board as $b) {
        $stmtBoard->execute($b);
    }

    // 5. Haberler, Duyurular, Etkinlikler ve Anasayfa Slider İçerikleri
    $posts = [
        [
            'legacy_id' => 661,
            'category' => 'haberler',
            'title' => 'KASİAD Genel Kurul Toplantısı Gerçekleştirildi ve Yeni Yönetim Göreve Başladı',
            'slug' => 'kasiad-genel-kurul-toplantisi-gerceklestirildi',
            'summary' => 'Kahramanmaraş Sanayici ve İşinsanları Derneği (KASİAD) Genel Kurul toplantısı dernek hizmet binasında yoğun katılımla gerçekleştirildi.',
            'content' => '<p>Kahramanmaraş Sanayici ve İşinsanları Derneği (KASİAD) Genel Kurul toplantısı dernek hizmet binasında üyelerimizin yoğun katılımıyla gerçekleştirildi. Yapılan seçim sonucunda <strong>İsmail Dinçer</strong> başkanlığındaki yeni Yönetim Kurulu görevi devraldı.</p><p>Toplantıda şehrin ekonomik kalkınması, sanayide yeşil ve dijital dönüşüm projeleri ile yeni dönem çalışma gruplarının yol haritası paylaşıldı.</p>',
            'is_slider' => 1,
            'event_date' => null,
            'published_at' => '2026-11-15 10:00:00',
        ],
        [
            'legacy_id' => 660,
            'category' => 'haberler',
            'title' => 'İSO İlk 500 ve İkinci 500 Sanayi Kuruluşu Listesinde KASİAD Üyelerinden Büyük Başarı',
            'slug' => 'iso-500-listesinde-kasiad-uyelerinden-buyuk-basari',
            'summary' => 'İstanbul Sanayi Odası tarafından açıklanan Türkiye\'nin En Büyük Sanayi Kuruluşları listelerinde KASİAD üyesi firmalarımız Kahramanmaraş\'ı gururla temsil etti.',
            'content' => '<p>Her yıl geleneksel olarak İstanbul Sanayi Odası (İSO) tarafından üretimden net satışlar baz alınarak açıklanan Türkiye\'nin İlk 500 ve İkinci 500 Büyük Sanayi Kuruluşu araştırmasında çok sayıda KASİAD üyesi firmamız yer alarak şehrimizin üretim gücünü bir kez daha ortaya koydu.</p><p>Ülkemizin üretimine, istihdamına ve ihracatına değer katan tüm üye sanayi kuruluşlarımızı yürekten kutluyor, başarılarının devamını diliyoruz.</p>',
            'is_slider' => 1,
            'event_date' => null,
            'published_at' => '2026-10-28 14:30:00',
        ],
        [
            'legacy_id' => 663,
            'category' => 'haberler',
            'title' => 'Yeni Kahramanmaraş Vizyonu ve Sanayide Dönüşüm İstişare Toplantısı',
            'slug' => 'yeni-kahramanmaras-vizyonu-ve-sanayide-donusum',
            'summary' => 'KASİAD Yönetim Kurulu ve iş dünyası temsilcileri, Kahramanmaraş\'ın yeni dönem sanayi altyapısı, yatırım alanları ve ihracat hedeflerini değerlendirdi.',
            'content' => '<p>KASİAD ev sahipliğinde düzenlenen istişare toplantısında, Kahramanmaraş sanayisinin rekabetçiliğini artıracak lojistik projeler, nitelikli iş gücü politikaları ve katma değerli üretim yatırımları ele alındı.</p><p>Çalışma gruplarımızın hazırladığı sektörel değerlendirme raporları ilgili kamu kurumları ve paydaşlarla paylaşıldı.</p>',
            'is_slider' => 1,
            'event_date' => null,
            'published_at' => '2026-12-05 11:15:00',
        ],
        [
            'legacy_id' => null,
            'category' => 'duyurular',
            'title' => 'Online Aidat Ödeme ve Üye Bilgi Güncelleme Sistemi Devreye Alındı',
            'slug' => 'online-aidat-odeme-ve-uye-bilgi-guncelleme-duyurusu',
            'summary' => 'Üyelerimiz yıllık aidat ödemelerini VakıfBank 3D Secure Güvenli Ortak Ödeme altyapısı üzerinden online olarak gerçekleştirebilirler.',
            'content' => '<p>Değerli Üyelerimiz,</p><p>Yenilenen web sitemiz üzerinden üye rehberi bilgilerinizi güncelleyebilir ve yıllık üyelik aidatı ödemelerinizi <strong>VakıfBank Güvenli Ortak Ödeme (3D Secure)</strong> altyapısı ile hızlı ve güvenli şekilde tamamlayabilirsiniz.</p><p>Üye portalı giriş bilgileriniz için dernek genel sekreterliğimizle (<code>info@kasiad.org.tr</code> / <code>0344 232 16 02</code>) iletişime geçebilirsiniz.</p>',
            'is_slider' => 1,
            'event_date' => null,
            'published_at' => '2026-12-20 09:00:00',
        ],
        [
            'legacy_id' => null,
            'category' => 'etkinlikler',
            'title' => 'KASİAD Sanayide Sürdürülebilirlik ve Yeşil Dönüşüm Semineri',
            'slug' => 'sanayide-surdurulebilirlik-ve-yesil-donusum-semineri',
            'summary' => 'Avrupa Yeşil Mutabakatı ve Sınırda Karbon Düzenleme Mekanizması süreçlerine yönelik üye bilgilendirme etkinliği.',
            'content' => '<p>Sürdürülebilirlik Çalışma Grubumuz koordinasyonunda, ihracatçı üye firmalarımızın Avrupa Yeşil Mutabakatı ve karbon raporlama yükümlülüklerine hazırlık süreçlerini ele alacağımız seminer dernek konferans salonumuzda gerçekleştirilecektir.</p>',
            'is_slider' => 0,
            'event_date' => '2027-01-22',
            'published_at' => '2026-12-22 15:00:00',
        ],
        [
            'legacy_id' => null,
            'category' => 'basin-bultenleri',
            'title' => 'Kahramanmaraş İhracat ve İstihdam Değerlendirmesi Basın Bülteni',
            'slug' => 'kahramanmaras-ihracat-ve-istihdam-degerlendirmesi',
            'summary' => 'Ekonomi ve Finans Çalışma Grubumuz tarafından hazırlanan dönemsel sanayi ve dış ticaret bülteni yayımlandı.',
            'content' => '<p>KASİAD Ekonomi ve Finans Çalışma Grubu, Kahramanmaraş\'ın sektörel ihracat verileri, enerji maliyetleri ve finansmana erişim konularındaki iş dünyası beklentilerini içeren basın bültenini kamuoyuyla paylaştı.</p>',
            'is_slider' => 0,
            'event_date' => null,
            'published_at' => '2026-12-10 13:00:00',
        ],
    ];

    $stmtPost = $pdo->prepare(
        'INSERT INTO posts (legacy_id, category, title, slug, summary, content, is_slider, event_date, published_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ($posts as $post) {
        $stmtPost->execute([
            $post['legacy_id'],
            $post['category'],
            $post['title'],
            $post['slug'],
            $post['summary'],
            $post['content'],
            $post['is_slider'],
            $post['event_date'],
            $post['published_at'],
        ]);
    }

    // 6. Gerçek 106 KASİAD Üye Firmasını Yükle (storage/seed_members.json)
    $seedFile = ROOT_PATH . '/storage/seed_members.json';
    $stmtMember = $pdo->prepare(
        'INSERT INTO members (legacy_id, company_name, representative_name, sector, email, phone, logo, password_hash, annual_dues, is_active)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)'
    );

    // İlk olarak örnek giriş yapılabilir Üye Portal hesabı ekle (veya ilk üyeye bağla)
    $demoPass = password_hash('Uye2026!', PASSWORD_DEFAULT);

    if (is_file($seedFile)) {
        $list = json_decode((string)file_get_contents($seedFile), true);
        if (is_array($list)) {
            foreach ($list as $idx => $m) {
                $email = ($idx === 0) ? 'uye@kasiad.org.tr' : null;
                $hash = ($idx === 0) ? $demoPass : null;
                $rep = ($idx === 0) ? 'Firma Temsilcisi' : null;
                $stmtMember->execute([
                    $m['legacy_id'] ?? null,
                    $m['company_name'],
                    $rep,
                    $m['sector'] ?? 'Sanayi & Ticaret',
                    $email,
                    null,
                    !empty($m['logo']) ? $m['logo'] : null,
                    $hash,
                    0.00,
                ]);
            }
        }
    } else {
        $stmtMember->execute([
            1,
            'Örnek Sanayi ve Ticaret A.Ş.',
            'Firma Temsilcisi',
            'Tekstil',
            'uye@kasiad.org.tr',
            '+90 344 232 16 02',
            null,
            $demoPass,
            0.00,
        ]);
    }
}

function seed_v2_upgrade(PDO $pdo): void
{
    // 1. İsimlendirme standardını güncelle ("Kahramanmaraş Sanayici ve İş İnsanları Derneği")
    $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'site_title'")
        ->execute(['KASİAD - Kahramanmaraş Sanayici ve İş İnsanları Derneği']);
    $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'site_description'")
        ->execute(['Kahramanmaraş Sanayici ve İş İnsanları Derneği (KASİAD) resmi web sitesi. 1998\'den bu yana üretim ve proje odaklı sivil toplum kuruluşu.']);

    // 2. Tam Ekran Ana Sayfa Slider Kayıtları (Her slayta özel anlamlı butonlar)
    $slideCount = (int)$pdo->query('SELECT COUNT(*) FROM hero_slides')->fetchColumn();
    if ($slideCount === 0) {
        $slides = [
            [
                'KAHRAMANMARAŞ · TÜRKİYE',
                'KASİAD Şirketler Ligi’nde Şampiyon Sezal Spor',
                'Kahramanmaraş’ta sporun birleştirici gücü sahaya yansıdı; centilmenlik ve dayanışma içinde tamamlanan turnuvada şampiyonluk kupasını Sezal Spor kaldırdı.',
                'assets/images/news/slider-sezal.jpg',
                'Haberi İncele',
                'haber-detay.php?slug=kasiad-sirketler-liginde-sampiyon-sezal-spor',
                'Projelerimiz',
                'projeler.php',
                1,
            ],
            [
                'KAHRAMANMARAŞ · TÜRKİYE',
                '5. KASİAD Ödül Gecesi’nde Başarı Hikâyeleri Taçlandı',
                'İş, kamu, akademi ve sanat dünyasını bir araya getiren 5. KASİAD Ödül Gecesi’nde Kahramanmaraş’ın değer üreten kurum ve temsilcileri ödüllendirildi.',
                'assets/images/news/slider-odul.jpg',
                'Üyelerimizi Tanıyın',
                'uyeler.php',
                'Başkanın Mesajı',
                'sayfa.php?slug=baskanin-mesaji',
                2,
            ],
            [
                'GELECEK · İNOVASYON',
                'Kahramanmaraş’ın Geleceğine Yatırım',
                'Genç girişimcileri, kadınların iş dünyasındaki etkinliğini, sürdürülebilir üretimi ve eğitim odaklı projeleri ortak akılla destekliyoruz.',
                'assets/images/news/slider-gelecek.jpg',
                'Faaliyetlerimiz',
                'projeler.php',
                'İletişime Geçin',
                'iletisim.php',
                3,
            ],
        ];
        $stSlide = $pdo->prepare(
            'INSERT INTO hero_slides (eyebrow, title, summary, image, btn1_label, btn1_url, btn2_label, btn2_url, sort_order, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)'
        );
        foreach ($slides as $s) {
            $stSlide->execute($s);
        }
    }

    // 3. Basında KASİAD (Manşet) Kayıtları
    $pressCount = (int)$pdo->query('SELECT COUNT(*) FROM press_items')->fetchColumn();
    if ($pressCount === 0) {
        $pressFile = ROOT_PATH . '/storage/live_press.json';
        if (is_file($pressFile)) {
            $pressList = json_decode((string)file_get_contents($pressFile), true);
            if (is_array($pressList)) {
                $stPress = $pdo->prepare(
                    'INSERT INTO press_items (source_name, published_date, title, summary, external_url, image, sort_order, is_active)
                     VALUES (?, ?, ?, ?, ?, ?, ?, 1)'
                );
                foreach ($pressList as $idx => $item) {
                    $stPress->execute([
                        $item['source'] ?? 'Basın',
                        $item['date'] ?? '',
                        $item['title'] ?? '',
                        $item['summary'] ?? '',
                        $item['url'] ?? '#',
                        $item['image'] ?? null,
                        $idx + 1,
                    ]);
                }
            }
        }
    }

    // 4. Üst Menü Öğeleri (Admin -> Menü Ayarlarından yönetilebilir)
    $menuCount = (int)$pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn();
    if ($menuCount === 0) {
        $menus = [
            ['kurumsal', 'KURUMSAL', 'sayfa.php?slug=tarihce', 1, 1],
            ['uyeler', 'ÜYELER', 'uyeler.php', 2, 1],
            ['faaliyetler', 'FAALİYETLER', 'projeler.php', 3, 1],
            ['medya', 'MEDYA', 'haberler.php', 4, 1],
            ['kahramanmaras', 'KAHRAMANMARAŞ', 'sayfa.php?slug=yerel-perspektif', 5, 0],
            ['manifesto', 'MANİFESTO', 'sayfa.php?slug=manifesto', 6, 0],
            ['iletisim', 'İLETİŞİM', 'iletisim.php', 7, 1],
        ];
        $stMenu = $pdo->prepare('INSERT INTO menu_items (menu_key, label, url, sort_order, is_visible) VALUES (?, ?, ?, ?, ?)');
        foreach ($menus as $m) {
            $stMenu->execute($m);
        }
    }

    // 5. Yönetim Kurulu Fotoğrafları ve 16. Genel Kurul (13 Mayıs 2026 · 2026-2029) Bilgileri
    $boardPhotos = [
        1 => ['İsmail Dinçer', 'Yönetim Kurulu Başkanı', 'assets/images/board/ismail-dincer-web.jpg', '16. Olağan Genel Kurul · 2026–2029 Dönemi'],
        2 => ['İsmail Kurtul', 'Başkan Yardımcısı', 'assets/images/board/ismail-kurtul-v2.jpg', 'KASİAD Yönetim Kurulu'],
        3 => ['Saadet Kübra Tanrıverdi', 'Başkan Yardımcısı', 'assets/images/board/kubra-sirikci-tanriverdi.jpg', 'KASİAD Yönetim Kurulu'],
        4 => ['İsmail Nohutlu', 'Yönetim Kurulu Üyesi', 'assets/images/board/ismail-nohutlu.jpg', 'KASİAD Yönetim Kurulu'],
        5 => ['Çağatay Emirmahmutoğlu', 'Yönetim Kurulu Üyesi', 'assets/images/board/cagatay-emirmahmutoglu.jpg', 'KASİAD Yönetim Kurulu'],
        6 => ['Abdullah Demir', 'Yönetim Kurulu Üyesi', 'assets/images/board/abdullah-demir.jpg', 'KASİAD Yönetim Kurulu'],
        7 => ['Merve Bayazıt Çelebi', 'Yönetim Kurulu Üyesi', 'assets/images/board/merve-bayazit-celebi.jpg', 'KASİAD Yönetim Kurulu'],
        8 => ['Emre Sezal', 'Yönetim Kurulu Üyesi', null, 'KASİAD Yönetim Kurulu'],
        9 => ['Ertuğrul Kazancı', 'Yönetim Kurulu Üyesi', 'assets/images/board/ertugrul-kazanci.jpg', 'KASİAD Yönetim Kurulu'],
        10 => ['Melih Hüsnü Öksüz', 'Yönetim Kurulu Üyesi', 'assets/images/board/melih-oksuz.jpg', 'KASİAD Yönetim Kurulu'],
        11 => ['Hacı Mustafa Sağ', 'Yönetim Kurulu Üyesi', 'assets/images/board/haci-mustafa-sag.jpg', 'KASİAD Yönetim Kurulu'],
        12 => ['Sevde Tanrıverdi Doğan', 'Yönetim Kurulu Üyesi', 'assets/images/board/sevde-tanriverdi-dogan.jpg', 'KASİAD Yönetim Kurulu'],
        13 => ['Ebrar Akkaya', 'Yönetim Kurulu Üyesi', 'assets/images/board/ebrar-akkaya.jpg', 'KASİAD Yönetim Kurulu'],
        14 => ['Veysel Onur Kaynar', 'Yönetim Kurulu Üyesi', 'assets/images/board/veysel-onur-kaynar.jpg', 'KASİAD Yönetim Kurulu'],
        15 => ['Alperen Balsuyu', 'Yönetim Kurulu Üyesi', 'assets/images/board/alperen-balsuyu.jpg', 'KASİAD Yönetim Kurulu'],
    ];
    $stUpdBoard = $pdo->prepare(
        "UPDATE board_members SET full_name = ?, role_title = ?, photo = COALESCE(photo, ?), company_name = ?
         WHERE group_slug = 'yonetim-kurulu' AND sort_order = ?"
    );
    foreach ($boardPhotos as $order => $bp) {
        $stUpdBoard->execute([$bp[0], $bp[1], $bp[2], $bp[3], $order]);
    }

    // 6. Başkanın Mesajı Sayfası (Taze kurulumlarda da otomatik bulunsun)
    $chkBm = $pdo->prepare("SELECT COUNT(*) FROM pages WHERE slug = 'baskanin-mesaji'");
    $chkBm->execute();
    if ((int)$chkBm->fetchColumn() === 0) {
        $bmHtml = '<div style="display:flex; gap:24px; align-items:center; flex-wrap:wrap; margin-bottom:24px; padding-bottom:20px; border-bottom:1px solid var(--kasiad-border);">'
            . '<img src="assets/images/board/ismail-dincer-web.jpg" alt="İsmail Dinçer - KASİAD Yönetim Kurulu Başkanı" style="width:170px; height:170px; object-fit:cover; border-radius:6px; border:1px solid var(--kasiad-border);">'
            . '<div><h3 style="margin:0 0 6px;">İsmail Dinçer</h3><div style="color:var(--kasiad-red); font-weight:600;">KASİAD Yönetim Kurulu Başkanı</div><div style="font-size:13px; color:var(--kasiad-muted); margin-top:4px;">16. Olağan Genel Kurul · 2026–2029 Dönemi</div></div>'
            . '</div>'
            . '<p>Değerli İş İnsanlarımız, Kıymetli Üyelerimiz ve Saygıdeğer Ziyaretçilerimiz,</p>'
            . '<p>Kahramanmaraş, köklü sanayi geçmişi, güçlü girişimcilik ruhu ve üretken insan kaynağıyla ülkemizin ekonomik kalkınmasında önemli bir yere sahiptir. Bizler de Kahramanmaraş Sanayici ve İş İnsanları Derneği (KASİAD) olarak bu güçlü mirası geleceğe taşımak, şehrimizin ekonomik ve sosyal gelişimine katkı sunmak amacıyla çalışmalarımızı kararlılıkla sürdürüyoruz.</p>'
            . '<p>KASİAD olarak temel hedefimiz; iş dünyamız arasında dayanışmayı güçlendirmek, ortak aklı ve iş birliği kültürünü geliştirmek, üyelerimizin ulusal ve uluslararası alanda rekabet gücünü artıracak çalışmalara öncülük etmektir.</p>'
            . '<p>Özellikle genç girişimcilerimizin desteklenmesini, kadınların iş dünyasındaki etkinliğinin artırılmasını, eğitim ve inovasyon odaklı projelerin yaygınlaştırılmasını geleceğimiz adına büyük bir sorumluluk olarak görüyoruz.</p>';
        $pdo->prepare(
            "INSERT INTO pages (slug, section, title, subtitle, content, sort_order)
             VALUES ('baskanin-mesaji', 'kurumsal', 'Başkanın Mesajı', 'Birlikte üreten, birlikte güçlenen bir Kahramanmaraş için', ?, 2)"
        )->execute([$bmHtml]);
    }

    // 7. Güncel 2026 Haberleri ve Görselleri (Taze kurulumlarda da hazır olsun)
    $extraPosts = [
        [
            'haberler',
            'KASİAD Şirketler Ligi’nde Şampiyon Sezal Spor',
            'kasiad-sirketler-liginde-sampiyon-sezal-spor',
            'Kahramanmaraş’ta sporun birleştirici gücü sahaya yansıdı; KASİAD Şirketler Ligi finalinde şampiyonluk kupasını Sezal Spor kaldırdı.',
            '<p>Kahramanmaraş iş dünyasının dayanışma ve dostluk ruhunu yeşil sahalara taşıyan <strong>KASİAD Şirketler Ligi</strong>, büyük bir heyecan ve centilmenlik içinde tamamlandı.</p><p>Final karşılaşmasının ardından şampiyonluk kupasını kazanan <strong>Sezal Spor</strong>’u ve turnuvaya katılan tüm üye firma takımlarımızı kutluyoruz.</p>',
            'assets/images/news/slider-sezal.jpg',
            1,
            '2026-12-25 11:00:00',
        ],
        [
            'haberler',
            'Kahramanmaraş’ın Değerleri 5. KASİAD Ödül Gecesi’nde Taçlandı',
            '5-kasiad-odul-gecesi',
            'İş, kamu, akademi ve sanat dünyasını bir araya getiren 5. KASİAD Ödül Gecesi’nde şehrin başarı hikâyeleri ödüllendirildi.',
            '<p>Kahramanmaraş’ın üretim, ihracat, istihdam, kültür ve sosyal sorumluluk alanlarında değer üreten kişi ve kurumları <strong>5. KASİAD Ödül Gecesi</strong>’nde bir araya geldi.</p><p>Yönetim Kurulu Başkanımız İsmail Dinçer, ödül gecesinde yaptığı konuşmada ortak akıl ve dayanışma vurgusu yaparak şehrimize katkı sağlayan tüm paydaşlara teşekkür etti.</p>',
            'assets/images/news/slider-odul.jpg',
            1,
            '2026-10-21 20:00:00',
        ],
    ];
    $chkPost = $pdo->prepare('SELECT COUNT(*) FROM posts WHERE slug = ?');
    $insPost = $pdo->prepare(
        'INSERT INTO posts (category, title, slug, summary, content, image, is_slider, is_published, published_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?)'
    );
    foreach ($extraPosts as $ep) {
        $chkPost->execute([$ep[2]]);
        if ((int)$chkPost->fetchColumn() === 0) {
            $insPost->execute($ep);
        }
    }
    $pdo->exec("UPDATE posts SET image = 'assets/images/news/hakkimizda-ofis.jpg', title = '16. Olağan Genel Kurul Toplantısı Gerçekleştirildi (2026–2029 Dönemi)' WHERE slug = 'kasiad-genel-kurul-toplantisi-gerceklestirildi'");
    $pdo->exec("UPDATE posts SET image = 'assets/images/news/haber-odul.jpg' WHERE slug = 'iso-500-listesinde-kasiad-uyelerinden-buyuk-basari' AND (image IS NULL OR image = '')");
    $pdo->exec("UPDATE posts SET image = 'assets/images/news/dis-ticaret.jpg' WHERE slug = 'yeni-kahramanmaras-vizyonu-ve-sanayide-donusum' AND (image IS NULL OR image = '')");

    // 8. Canlı kasiad.org.tr senkronizasyon verisi varsa (live_sync_data.json) birebir yükle
    $liveSyncFile = ROOT_PATH . '/storage/live_sync_data.json';
    if (is_file($liveSyncFile)) {
        $liveData = json_decode((string)file_get_contents($liveSyncFile), true);
        if (is_array($liveData)) {
            if (!empty($liveData['slides']) && is_array($liveData['slides'])) {
                $pdo->exec('DELETE FROM hero_slides');
                $stS = $pdo->prepare(
                    'INSERT INTO hero_slides (eyebrow, title, summary, image, btn1_label, btn1_url, btn2_label, btn2_url, sort_order, is_active)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)'
                );
                foreach ($liveData['slides'] as $sl) {
                    $stS->execute([
                        $sl['eyebrow'] ?? '',
                        $sl['title'] ?? '',
                        $sl['summary'] ?? '',
                        $sl['image'] ?? null,
                        $sl['btn1_label'] ?? '',
                        $sl['btn1_url'] ?? '',
                        $sl['btn2_label'] ?? '',
                        $sl['btn2_url'] ?? '',
                        (int)($sl['sort_order'] ?? 1),
                    ]);
                }
            }
            if (!empty($liveData['posts']) && is_array($liveData['posts'])) {
                $pdo->exec('DELETE FROM posts');
                $stP = $pdo->prepare(
                    'INSERT INTO posts (category, title, slug, summary, content, image, is_slider, is_published, published_at)
                     VALUES (?, ?, ?, ?, ?, ?, 0, 1, ?)'
                );
                foreach ($liveData['posts'] as $po) {
                    $stP->execute([
                        $po['category'] ?? 'haberler',
                        $po['title'] ?? '',
                        $po['slug'] ?? slugify((string)($po['title'] ?? '')),
                        $po['summary'] ?? '',
                        $po['content'] ?? '',
                        $po['image'] ?? null,
                        $po['published_at'] ?? date('Y-m-d H:i:s'),
                    ]);
                }
            }
            if (!empty($liveData['board']) && is_array($liveData['board'])) {
                $stB = $pdo->prepare(
                    "UPDATE board_members SET full_name = ?, role_title = ?, photo = ?
                     WHERE group_slug = 'yonetim-kurulu' AND sort_order = ?"
                );
                foreach ($liveData['board'] as $bo) {
                    $stB->execute([
                        $bo['full_name'] ?? '',
                        $bo['role_title'] ?? '',
                        $bo['photo'] ?? null,
                        (int)($bo['sort_order'] ?? 1),
                    ]);
                }
            }
        }
    }

    // Şema versiyonunu 2 olarak işaretle
    $chkVer = $pdo->prepare("SELECT COUNT(*) FROM settings WHERE setting_key = 'schema_version'");
    $chkVer->execute();
    if ((int)$chkVer->fetchColumn() > 0) {
        $pdo->exec("UPDATE settings SET setting_value = '2' WHERE setting_key = 'schema_version'");
    } else {
        $pdo->exec("INSERT INTO settings (setting_key, setting_value) VALUES ('schema_version', '2')");
    }
}
