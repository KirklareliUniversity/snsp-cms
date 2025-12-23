# School Newspaper Content Management System
## Proje Konusu
Bu proje, bir eğitim kurumu için geliştirilmiş, web tabanlı bir içerik yönetim sistemidir (CMS). Ziyaretçilerin güncel haberleri okuyabileceği, arama yapabileceği bir ön yüzü; yöneticilerin ise haber ekleyip düzenleyebileceği, kullanıcıları yönetebileceği güvenli bir yönetim panelini barındırır. PHP ve SQLite kullanılarak geliştirilen bu sistem, kurulum gerektirmeyen veritabanı yapısıyla hızlı ve pratik bir çözüm sunar.

## Kurulum Kılavuzu

### Gereksinimler
- JDK yerine: **PHP 7.4 veya üzeri**
- IDE olarak: **VS Code, PhpStorm veya herhangi bir metin editörü**
- Sunucu olarak: **XAMPP, WAMP veya MAMP** (Apache servisi için)
- Veritabanı: **SQLite** (Harici kurulum gerektirmez, PHP içinde gömülüdür)
- Kütüphaneler: **Bootstrap 5**, **jQuery**, **DataTables** (CDN üzerinden dahil edilmiştir)

### XAMPP ve Proje Kurulumu
1. [XAMPP'in resmi web sitesinden](https://www.apachefriends.org/download.html) işletim sisteminize uygun versiyonu indirin ve kurun.
2. XAMPP Kontrol Paneli'ni açın ve **Apache** servisini başlatın (MySQL başlatmanıza gerek yoktur, çünkü SQLite kullanıyoruz).
3. Proje dosyalarını (`SNsPCMS` klasörünü) XAMPP'in kurulu olduğu dizindeki `htdocs` klasörünün içine kopyalayın.
   - Örnek yol: `C:\xampp\htdocs\SNsPCMS`
4. `php.ini` dosyasında SQLite eklentilerinin aktif olduğundan emin olun (Genellikle varsayılan olarak aktiftir):
   - `extension=pdo_sqlite`
   - `extension=sqlite3`

### Projeyi Çalıştırma
1. Tarayıcınızı açın.
2. Adres çubuğuna `http://localhost/SNsPCMS/index.php` yazarak ana sayfaya ulaşabilirsiniz.
3. Yönetim paneli için `http://localhost/SNsPCMS/login.php` adresine gidin.
   - **Varsayılan Kullanıcı Adı:** `admin`
   - **Varsayılan Şifre:** `1234`

### Olası Sorunlar ve Çözümleri
- **Veritabanı Yazma Hatası:** Eğer `school_news.db` dosyasına veri ekleyemiyorsanız, dosyanın ve bulunduğu klasörün "Yazma İzinlerini" (Write Permissions) kontrol edin.
- **Resimler Görünmüyor:** Resim eklerken geçerli bir URL (link) girdiğinizden emin olun.
- **Sayfa Bulunamadı:** Klasör adının `htdocs` içindeki adla birebir aynı olduğundan emin olun.

## Projenin Yapısı
Proje dosyaları işlevlerine göre organize edilmiştir:

SNsPCMS/ ├── school_news.db # SQLite Veritabanı dosyası (Tüm veriler burada tutulur) ├── Medoo.php # Hafif veritabanı yönetim kütüphanesi ├── db.php # Veritabanı bağlantı ayarları ve tablo oluşturucu ├── style.css # Özel stil dosyaları ├── index.php # Haberlerin listelendiği ana sayfa (Ziyaretçi Arayüzü) ├── detail.php # Haber detay sayfası ├── login.php # Yönetici giriş sayfası ├── admin.php # Yönetim paneli ana sayfası (Haber listesi) ├── editor.php # Haber ekleme ve güncelleme sayfası (WYSIWYG editör) └── users.php # Kullanıcı yönetimi (Sadece admin yetkisiyle)


## Teknik Detaylar

### Kullanılan Veritabanı Türü
- **SQLite:** Sunucu kurulumu gerektirmeyen, dosya tabanlı ilişkisel veritabanı sistemi.
- `school_news.db` dosyası taşınabilir bir veritabanı yapısı sunar.

### Kullanılan Geliştirme Ortamı ve Teknolojiler
- **PHP:** Sunucu taraflı programlama dili.
- **Medoo:** Veritabanı işlemleri (CRUD) için kullanılan hafif PHP framework'ü. SQL Injection koruması sağlar.
- **Bootstrap 5:** Responsive (mobil uyumlu) tasarım için CSS framework'ü.
- **DataTables:** Yönetim panelindeki verileri listelemek ve filtrelemek için kullanılan JS kütüphanesi.

### Mimari

#### Katmanlı Mantık:
- **Veri Katmanı (Data Layer):** `db.php` ve `Medoo.php`. Veritabanı bağlantısını ve sorgularını yönetir. Tablolar otomatik oluşturulur.
- **İş Mantığı (Business Logic):** `login.php` (oturum kontrolü), `users.php` (yetkilendirme kontrolü), `editor.php` (veri işleme).
- **Sunum Katmanı (Presentation Layer):** `index.php`, `detail.php` ve `style.css`. Kullanıcının gördüğü arayüz.

#### Güvenlik ve Temiz Kod:
- **Oturum Yönetimi:** `session_start()` ile kullanıcı oturumları takip edilir. Yetkisiz girişler `header("Location: login.php")` ile engellenir.
- **SQL Güvenliği:** Medoo kütüphanesi sayesinde parametreli sorgular kullanılarak SQL Injection saldırıları önlenir.

## Değişkenler - Koşullar - Döngüler
- **Diziler (Arrays):** Veritabanından çekilen haberler `$haberler` dizisinde, kullanıcılar `$kullanicilar` dizisinde tutulur.
- **Döngüler (Loops):** `foreach` döngüsü kullanılarak haberler ana sayfada kartlar (Cards) halinde, yönetim panelinde ise tablo satırları halinde listelenir.
- **Koşullar (Conditions):**
  - Kullanıcı yönetici mi yoksa editör mü? (`if($_SESSION['role'] == 'admin')`)
  - Arama yapıldı mı? (`if ($arama)`)
  - Veritabanında kullanıcı var mı? (`if (!$database->has("users"...))`)

## Projenin Özellikleri
- **Dinamik İçerik Yönetimi:** Haber ekleme, düzenleme ve silme işlemleri.
- **Zengin Metin Editörü:** Haber içeriklerine kalın, italik, altı çizili metin, link ve resim ekleyebilme (WYSIWYG).
- **Kullanıcı Rolleri:**
  - **Admin:** Kullanıcı ekleyip silebilir, tüm içerikleri yönetebilir.
  - **Editör:** Sadece haber girişi ve düzenlemesi yapabilir, kullanıcıları yönetemez.
- **Arama Motoru:** Başlık ve içerikte anahtar kelimeye göre dinamik arama yapabilme.
- **Responsive Tasarım:** Mobil, tablet ve masaüstü cihazlarla tam uyumlu görünüm.

## Geliştirmek İçin Neler Yapılabilir?
1. **Yerel Dosya Yükleme:** Şu an resimler URL (link) olarak ekleniyor. Sunucuya dosya upload özelliği eklenebilir.
2. **Kategori Sistemi:** Haberler; Spor, Akademik, Duyuru gibi kategorilere ayrılabilir.
3. **Yorum Modülü:** Ziyaretçilerin haberlere yorum yapabilmesi sağlanabilir.
4. **Sayfalama (Pagination):** Ana sayfada çok fazla haber olduğunda sayfalama özelliği eklenebilir.

## Olumlu Yönler
- **Kurulumsuz:** Veritabanı ayarı gerektirmez, dosyaları kopyalamak yeterlidir.
- **Hızlı:** SQLite yapısı sayesinde küçük ve orta ölçekli projelerde çok hızlı çalışır.
- **Modern Arayüz:** Bootstrap 5 ile güncel ve şık bir görünüm sunar.
- **Güvenli:** Medoo ORM kullanımı sayesinde temel güvenlik açıkları kapalıdır.

## Olumsuz Yönler
- **Resim Yönetimi:** Resimlerin link olarak verilmesi, dış kaynak silindiğinde resmin kaybolmasına neden olabilir.
- **Ölçeklenebilirlik:** Çok büyük veri trafiğinde SQLite, MySQL kadar performanslı olmayabilir.

## Bu Projeyle Neler Yapılabilir?
- Okul web siteleri için duyuru panosu.
- Dernek veya topluluklar için haber portalı.
- Kişisel blog sitesi.
- PHP ve veritabanı yönetimini öğrenmek isteyenler için eğitim materyali.

Hazırlayan [Yunus AKAY](https://www.linkedin.com/in/yunusakay44)

Bu proje eğitim amaçlı geliştirilmiştir.