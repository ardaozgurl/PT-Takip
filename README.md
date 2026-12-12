# PT Üye Takip

Kişisel antrenörlerin (PT) üyelerini takip ettiği basit bir PHP web uygulaması.
Antrenör giriş yapar; üyelerini ekler, listeler, düzenler ve siler.
Her üyenin hedefi, kilosu ve ders paketindeki kalan seans sayısı tutulur.

## Çalışan özellikler

- **CRUD:** Üye ekleme, listeleme, düzenleme ve silme
- **Seans düşme:** "Seans yapıldı -1" butonu kalan seansı bir azaltır; 2 veya daha az seans kalınca uyarı gösterilir
- **Filtre:** Hedefe göre listeleme (Kilo verme / Kas kazanımı / Kondisyon)
- **Kalıcı veri:** Bütün kayıtlar `data/uyeler.json` dosyasında tutulur
- **Giriş:** `password_hash` ile hashlenmiş parola, `password_verify` ile doğrulama, PHP session ve çıkış
- **localStorage:** Tema tercihi (açık / koyu) saklanır ve uygulama yeniden açıldığında uygulanır
- **Doğrulama:** Bütün alanlar PHP tarafında kontrol edilir; hatalar formun üstünde liste olarak gösterilir

## Kurulum (XAMPP)

1. Proje klasörünü `C:\xampp\htdocs\PT-Takip` konumuna kopyalayın.
2. XAMPP Control Panel'den **Apache**'yi başlatın.
3. Tarayıcıda açın: **http://localhost/PT-Takip/**

MAMP kullanıyorsanız klasörü `/Applications/MAMP/htdocs/PT-Takip` konumuna koyun ve
**http://localhost:8888/PT-Takip/** adresini açın (MAMP'ın varsayılan portu 8888).

Veritabanı kurulumu gerekmez. PHP 8.0 veya üstü gerekir.

## Deneme hesabı

| Kullanıcı adı | Parola |
|---|---|
| `demo` | `pt2026` |

Bu hesap yalnızca bu projeye aittir. Parola, `data/kullanicilar.json` dosyasında düz metin olarak değil, hash olarak saklanır.

## Veri dosyaları

| Dosya | İçerik |
|---|---|
| `data/uyeler.json` | Üye kayıtları (sentetik örnek veriler) |
| `data/kullanicilar.json` | Antrenör hesabı ve parola hashi |
| `data/.htaccess` | `data` klasörüne tarayıcıdan doğrudan erişimi engeller |

Her üyenin `uniqid()` ile oluşturulan, değişmeyen bir `id` değeri vardır. Düzenleme ve silme işlemleri bu kimliğe göre yapılır.

JSON dosyası okunamazsa veya bozuksa uygulama hata verir ve dosyaya hiçbir şey yazmaz; böylece mevcut veri silinmez.

## Üye alanları ve kurallar

| Alan | Kural |
|---|---|
| Ad soyad | Boş olamaz, 2–50 karakter |
| Hedef | Kilo verme, Kas kazanımı veya Kondisyon |
| Kilo | Sayı, 30–250 kg |
| Toplam seans | Tam sayı, 1–100 |
| Kalan seans | Tam sayı, 0 veya üstü, toplam seanstan fazla olamaz |

## localStorage

`tema` anahtarında `koyu` veya `acik` değeri saklanır. Sayfa her açıldığında bu değer okunur ve tema uygulanır.
Parola, hash veya giriş bilgisi localStorage'da tutulmaz.

## Dosya yapısı

```
PT-Takip/
├── index.php          Üye listesi ve filtre
├── ekle.php           Yeni üye ekleme
├── duzenle.php        Üye düzenleme
├── sil.php            Üye silme (yalnızca POST)
├── seans_dus.php      Kalan seansı 1 azaltma (yalnızca POST)
├── giris.php          Giriş
├── cikis.php          Çıkış
├── fonksiyonlar.php   JSON okuma/yazma, doğrulama, oturum kontrolü
├── ust.php / alt.php  Sayfaların ortak üst ve alt kısmı
├── app.js             Tema tercihi (localStorage)
├── style.css
└── data/
```

## Bilinen eksikler

- Üyelik (kayıt olma) ekranı yoktur; önceden hazırlanmış deneme hesabı kullanılır.
- Tek antrenör hesabı vardır; bütün üyeleri aynı antrenör görür.