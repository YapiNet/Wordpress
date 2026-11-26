<div align="center">
  <a href="https://yapi.net/tr/landing"><img src="assets/icon-256.png" width="96" height="96" alt="Yapi.net logosu"></a>
  <h1>Yapi.net WordPress Extension</h1>
  <p><strong>Emlak ofisleri için otomatik gayrimenkul portföyü, ilan yayını ve senkronizasyon eklentisi</strong></p>
  <p>WordPress 6.3+ · PHP 8.1+ · 15 dil · Sürüm 1.0.0</p>
  <p><a href="https://yapi.net/tr/landing">Yapi.net’i keşfedin</a> · <a href="https://yapi.net/tr/emlak-ofisleri">Emlak ofisleri</a> · <a href="https://yapi.net/tr/ilanlar">Gayrimenkul ilanları</a> · <a href="https://yapi.net/scalar">API dokümantasyonu</a></p>
</div>

## Yapi.net WordPress eklentisi nedir?

**Yapi.net WordPress Extension**, emlak ofislerinin Yapi.net’te yayımladığı satılık ve kiralık gayrimenkul ilanlarını, satın alma ve kiralama arayış taleplerini kendi WordPress web sitelerine otomatik aktarır. İlanlar standart WordPress yazıları olarak oluşturulur; başlık, açıklama, fiyat, konum, fotoğraf galerisi, gayrimenkul özellikleri ve kaynak bağlantısı korunur.

[Yapi.net](https://yapi.net/tr/landing), konut, arsa, tarla, villa, iş yeri ve diğer gayrimenkul türlerinde ilan verenleri, alıcıları, kiracıları ve emlak profesyonellerini buluşturan dijital bir gayrimenkul platformudur. Bu eklenti, emlak ofisi olarak Yapi.net’te yönettiğiniz herkese açık portföyü kendi kurumsal sitenize taşımak için geliştirilmiştir. Böylece yeni ilan girmek, mevcut ilanı güncellemek veya yayından kaldırmak için iki ayrı yerde aynı işlemi tekrarlamak gerekmez.

| Kimler için? | Ne sağlar? |
| --- | --- |
| Emlak ofisleri ve gayrimenkul danışmanları | Kurumsal WordPress sitesinde güncel portföy; tekil ilan sayfaları ve otomatik içerik eşitleme |
| WordPress sitesi geliştiren ajanslar | Yönetim panelinden ofis seçimi, standart yazı ve kategori yapısı, kısa kodla portföy entegrasyonu |
| Alıcılar ve kiracılar | Gayrimenkul türü, fiyat, alan, konum, özellikler ve orijinal ilan bağlantısıyla anlaşılır ilan deneyimi |
| Yatırımcılar ve arayış sahipleri | Satılık konut, arazi ve arayış taleplerini ilgili portföyler üzerinden inceleme |

## İçindekiler

- [Ürün özellikleri](#ürün-özellikleri)
- [Ekran görüntüleri ve kullanım](#ekran-görüntüleri-ve-kullanım)
- [Kurulum ve yapılandırma](#kurulum-ve-yapılandırma)
- [Kısa kod ve WordPress sayfaları](#kısa-kod-ve-wordpress-sayfaları)
- [Gayrimenkul kategorileri ve SEO içerik yapısı](#gayrimenkul-kategorileri-ve-seo-içerik-yapısı)
- [İl, ilçe, mahalle, cadde ve sokak bağlantıları](#il-ilçe-mahalle-cadde-ve-sokak-bağlantıları)
  - [Türkiye’nin 81 ilinde emlak ilanları](#türkiyenin-81-ilinde-emlak-ilanları)
- [Teknik mimari ve veri akışı](#teknik-mimari-ve-veri-akışı)
- [Dil desteği](#dil-desteği)
- [Geliştirme, test ve paketleme](#geliştirme-test-ve-paketleme)
- [Sık sorulan sorular](#sık-sorulan-sorular)

## Ürün özellikleri

- **Ofise özel portföy:** Emlak ofisinizin herkese açık Yapi.net profil adresini ya da kısa adını girerek o ofise ait yayımlanmış ilanları aktarın.
- **Otomatik senkronizasyon:** Saatlik WordPress cron görevi ve elle eşitleme; büyük portföyler sayfalanmış kısa görevlerle işlenir.
- **Yazı ve kategori entegrasyonu:** İlanlar standart WordPress yazıları ve Yapi.net kategorileriyle yönetilir. Özel bir WordPress teması veya ek bir portföy eklentisi gerekmez.
- **Zengin ilan içeriği:** Satış fiyatı, aylık kira ya da arayış bütçesi; brüt/net alan, arsa alanı, konum, ofis adı, emlak türü, açıklama ve katalogda tanımlı özellikler.
- **Görsel deneyim:** Herkese açık fotoğraf galerisi, mobil uyumlu ilan düzeni ve isteğe bağlı öne çıkan görseller.
- **Güncelleme ve güvenli arşiv:** Aynı ilan numarası aynı WordPress yazısını günceller. Kaynakta kaldırıldığı doğrulanan ilanlar silinmek yerine taslağa alınır; geçici bağlantı hataları portföyü boşaltmaz.
- **Kaynak atfı ve SEO:** Her ilanda görünür, orijinal Yapi.net ilan bağlantısı; isteğe bağlı kaynak canonical URL'si ve `RealEstateListing` JSON-LD yapılandırılmış verisi.
- **Çok dilli portföy:** 15 dilde yönetim/ilan etiketleri, katalog özelliklerinin yerelleştirilmiş adları ve sağdan sola yazılan diller için RTL desteği.

## Ekran görüntüleri ve kullanım

Aşağıdaki görseller eklentinin gerçek ayar etiketleri, ilan alanları ve portföy düzenine dayanan **temsili arayüz önizlemeleridir**; canlı bir WordPress kurulumundan alınmış ekran görüntüleri değildir. Fiyatlar, ofis ve ilan verileri örnektir. WordPress teması ve gerçek portföy içeriği görsel düzeni değiştirebilir.

### 1. WordPress yönetim panelinden ofisinizi bağlayın

![Yapi.net WordPress eklentisi ayar paneli: ofis, dil, saatlik senkronizasyon, yayınlama, görsel ve canonical seçenekleri](docs/screenshots/01-ayarlar-onizleme.png)

Ofis profil adresini girin, aktarım dilini ve yayınlama ayarlarını seçin. Senkronizasyon durumundan son işlemi ve işlenen ilan sayısını izleyin; **Şimdi eşitle** düğmesiyle manuel işlem başlatın.

### 2. Satılık, kiralık veya arayış ilanının detaylarını gösterin

![WordPress satılık daire ilan detayı: Sümer Mahallesi örnek konum, fiyat, galeri, alan, oda sayısı ve Yapi.net kaynak bağlantısı](docs/screenshots/02-ilan-detayi-onizleme.png)

İlanın kendi sayfasında fiyat veya bütçe, fotoğraflar, açıklama, gayrimenkul bilgileri ve mevcut katalog özellikleri yer alır. Ziyaretçi **Yapi.net · İlanı gör** bağlantısından orijinal ilana ulaşabilir.

### 3. Kurumsal web sitenizde portföyünüzü sergileyin

![WordPress gayrimenkul portföyü kısa kodla oluşturulan örnek satılık, kiralık ve arayış ilan kartları](docs/screenshots/03-portfoy-onizleme.png)

Kısa kod, seçilen ofisin yayımlanmış ilanlarını görsel ve başlık içeren kartlar şeklinde gösterir. Her kart ilgili WordPress ilan yazısını açar.

## Kurulum ve yapılandırma

### Sistem gereksinimleri

| Gereksinim | Sürüm / koşul |
| --- | --- |
| WordPress | 6.3 veya üzeri |
| PHP | 8.1 veya üzeri |
| Yetki | WordPress yönetim ayarlarını düzenleme yetkisi (`manage_options`) |
| Bağlantı | WordPress sunucusundan `https://yapi.net` adresine HTTPS erişimi |
| Portföy | Yapi.net üzerinde herkese açık kurumsal emlak ofisi profili ve yayımlanmış ilanlar |

### Adım adım kurulum

1. Bu deponun kaynak kodunu indirin ve [paketleme adımıyla](#geliştirme-test-ve-paketleme) `artifacts/yapinet-wordpress.zip` dosyasını oluşturun.
2. WordPress yönetiminde **Eklentiler → Yeni ekle → Eklenti yükle** bölümünden ZIP dosyasını yükleyin ve etkinleştirin. Alternatif olarak paket içindeki `yapinet` klasörünü `wp-content/plugins/` altına yerleştirin.
3. **Ayarlar → Yapi.net** ekranını açın.
4. [Yapi.net emlak ofisleri](https://yapi.net/tr/emlak-ofisleri) üzerinden kendi profilinizin adresini bulun ve `https://yapi.net/tr/emlak-ofisleri/ofis-adiniz` biçiminde girin. `ofis-adiniz` örnek bir kısa addır; gerçek profilinizi kullanın.
5. Dil, otomatik eşitleme, yayınlama, öne çıkan görsel ve canonical seçeneklerini belirleyin. **Kaydet** düğmesine basın.
6. **Şimdi eşitle** seçeneğiyle ilk aktarımı başlatın. Büyük portföylerde işlem arka planda devam edebilir.
7. WordPress’te **Yazılar** bölümünü kontrol edin ve portföy sayfanıza kısa kod ekleyin.

| Ayar | İşlev |
| --- | --- |
| Ofis | Aktarımı belirtilen ofisin yayımlanmış portföyüyle sınırlar. |
| Dil | İlan etiketlerini ve API katalog adlarını seçilen dilde gösterir; ofisin özgün açıklamalarını otomatik tercüme etmez. |
| Otomatik saatlik eşitleme | WP-Cron ile düzenli senkronizasyonu etkinleştirir. Varsayılan olarak kapalıdır. |
| Yeni yazıları hemen yayınla | Açıkken ilan yazılarını yayınlar; kapalıyken yeni ilanları taslak olarak oluşturur. |
| Öne çıkan fotoğrafı indir | Uygun Yapi.net kapak görselini WordPress medya kitaplığına alır. |
| Asıl Yapi.net adresini canonical olarak kullan | Açıldığında WordPress ve desteklenen SEO eklentilerine orijinal Yapi.net ilan adresini canonical olarak bildirir; varsayılan kapalıdır. |

## Kısa kod ve WordPress sayfaları

Yapılandırılan ofisin portföyünü herhangi bir WordPress sayfasında göstermek için kısa kod bloğuna ekleyin:

```text
[yapinet_listings]
```

Görüntülenen ilan sayısını belirlemek için:

```text
[yapinet_listings limit="24"]
```

Varsayılan değer 12, geçerli aralık 1–60'tır. Yalnızca seçili ofisin eklenti tarafından yönetilen yayımlanmış yazıları listelenir. Satılık ve kiralık ilanlar ile arayış talepleri aynı portföyde bulunabilir. Eklenti her ilanı doğrudan standart bir WordPress yazısı olarak saklar; WordPress temanızın yazı, kategori ve kalıcı bağlantı özelliklerinden yararlanabilirsiniz. Yazılar `yapinet-listings` ana kategorisine, ilana göre `yapinet-sale`, `yapinet-rent` veya `yapinet-wanted` alt kategorisine eklenir.

## Gayrimenkul kategorileri ve SEO içerik yapısı

Yapi.net’in gayrimenkul kataloğu, bir işlem türü (satılık/kiralık/talep), ana kategori (konut/arsa/iş yeri vb.) ve alt türler üzerinden gezinmeye olanak tanır. Aşağıdaki içerik başlıkları, alıcı ve kiracıların farklı arama niyetlerini anlamaya yardımcı olan **pillar / topic cluster** örnekleridir. Bağlantılar Yapi.net’in kategori rotalarına gider; bütün anahtar kelimeler için ayrı otomatik WordPress sayfası veya hazır Yapi.net filtresi oluşturulduğu anlamına gelmez. Eklenti kaynakta yayımlanan gerçek ilan içeriğini aktarır.

### Satılık daire

[Satılık daire ilanlarını inceleyin](https://yapi.net/tr/satilik/konut/daire). Konut satın almak isteyen kullanıcılar, oda düzeni, fiyat aralığı, bina özellikleri, lokasyon ve finansman ihtiyaçlarına göre farklı aramalar yapar. Daire portföylerinde yalnızca gerçek ilan özelliklerini ve güncel fiyatları sunmak önemlidir.

| Alt konu | Arama niyeti ve içerik örnekleri |
| --- | --- |
| Oda sayısına göre | Satılık 1+1 daire, 2+1 daire, 3+1 daire, 4+1 daire ve 5+1 daire; farklı yaşam alanı gereksinimlerini karşılaştırma. |
| Satın alma niyeti | Sahibinden satılık daire, uygun fiyatlı satılık daire, acil satılık daire, yatırımlık satılık daire ve krediye uygun satılık daire. |
| Daire özellikleri | Lüks satılık daire, deniz manzaralı satılık daire, otoparklı satılık daire, asansörlü satılık daire, site içerisinde satılık daire ve sıfır satılık daire. |

### Kiralık daire

[Kiralık daire ilanlarını inceleyin](https://yapi.net/tr/kiralik/konut/daire). Kiracıların aradığı önemli bilgiler aylık kira, oda sayısı, eşya durumu, konum, ulaşım, bina olanakları ve kiralama koşullarıdır. Ofis portföyünde bu bilgiler mevcutsa ilan sayfalarında görünür.

- **Oda sayısına göre:** kiralık 1+1 daire, kiralık 2+1 daire, kiralık 3+1 daire, kiralık 4+1 daire.
- **Kiralama niyetine göre:** sahibinden kiralık daire, uygun fiyatlı kiralık daire, eşyalı kiralık daire, eşyasız kiralık daire, aileye uygun kiralık daire ve öğrenciye uygun kiralık daire. Bu aramalar, kullanıcıların farklı konut ve donanım ihtiyaçlarını anlamaya yardımcı olur.

### Satılık arsa

[Satılık arsa ilanlarını inceleyin](https://yapi.net/tr/satilik/arsa). Arsa alımında yüzölçümü, konum, imar ve tapu durumu, kullanım amacı gibi farklı değerlendirme ölçütleri bulunur. İlanın kaynakta yer alan güncel bilgileri portföye aktarılır; resmi kayıtların doğrulanması kullanıcıya aittir.

- **İmar durumuna göre:** imarlı satılık arsa, imarsız satılık arsa, [konut imarlı arsa](https://yapi.net/tr/satilik/arsa/imarli-konut), [ticari imarlı arsa](https://yapi.net/tr/satilik/arsa/imarli-ticari), [villa imarlı arsa](https://yapi.net/tr/satilik/arsa/imarli-villa).
- **Yatırım türüne göre:** yatırımlık arsa, sahibinden satılık arsa, müstakil tapulu arsa, hisseli arsa, denize yakın satılık arsa. Bu kavramlar kullanıcıların beklentilerini tanımlar; yatırım getirisi veya tapu güvencesi anlamına gelmez.

### Satılık tarla

[Satılık tarla ilanlarını inceleyin](https://yapi.net/tr/satilik/arsa/tarla). Tarımsal arazi ve kırsal gayrimenkul araştırmalarında arazi alanı, ulaşım, mevcut kullanım ve tapu bilgileri değerlidir. **Yatırımlık tarla**, **müstakil tapulu tarla**, **hisseli tarla**, **satılık bağ bahçe** ve **köy içinde satılık tarla** başlıkları farklı arama amaçlarını ifade eder. [Bağ ve bahçe dahil arsa kataloğu](https://yapi.net/tr/satilik/arsa) üzerinden mevcut ilan türlerine ulaşılabilir.

### Satılık villa

[Satılık villa ilanlarını inceleyin](https://yapi.net/tr/satilik/konut/villa). Villa portföyleri geniş yaşam alanı, müstakil kullanım, bahçe, havuz, manzara ve konum gibi özelliklere göre keşfedilebilir. Lüks satılık villa, havuzlu satılık villa, deniz manzaralı villa, müstakil satılık villa, bahçeli satılık villa aramaları bu kategori için örnek içerik konularıdır.

### Kiralık villa

[Kiralık villa ilanlarını inceleyin](https://yapi.net/tr/kiralik/konut/villa). Uzun dönem veya dönemsel kiralama arayışında olanlar için konum, kiralama süresi, alan ve kullanım koşulları önemlidir. Kiralık lüks villa, havuzlu kiralık villa, deniz manzaralı kiralık villa, günlük kiralık villa ve müstakil kiralık villa farklı kullanım beklentilerini ifade eder. İlanın gerçek kiralama koşulları esas alınır; eklenti rezervasyon veya günlük kiralama hizmeti sunmaz.

### Gayrimenkul arayış talepleri

[Yapi.net gayrimenkul talepleri](https://yapi.net/tr/talepler), mevcut gayrimenkul arzının yanında alıcı veya kiracıların ihtiyaçlarını ifade eden ilanları keşfetmeye yarar. WordPress entegrasyonu, seçilen ofisin yayımlanmış satılık/kiralık arayış ilanlarını da bütçe, aranan alan ve diğer mevcut özelliklerle birlikte gösterir.

| Talep türü | Arama niyeti örnekleri |
| --- | --- |
| [Satın alma arayışları](https://yapi.net/tr/talepler/satilik) | Ev satın almak istiyorum, daire satın almak istiyorum, arsa satın almak istiyorum, yatırımlık ev arıyorum, satılık ev arıyorum. |
| [Kiralama arayışları](https://yapi.net/tr/talepler/kiralik) | Kiralık ev arıyorum, kiralık daire arıyorum, kiralık villa arıyorum, kiralık iş yeri arıyorum. |
| Satış niyeti | Evimi satmak istiyorum, dairemi satmak istiyorum, arsamı satmak istiyorum, gayrimenkulümü satmak istiyorum. Bu aramalar satış yapmak isteyen kullanıcıları ifade eder; eklenti ayrı bir satış talep formu oluşturmaz. |

### Gayrimenkul rehberi

Gayrimenkul işlemlerini daha iyi anlamaya yönelik editoryal içerikler için [Yapi.net blog](https://yapi.net/tr/blog) ve ilgili kategori sayfaları incelenebilir. Aşağıdakiler rehber içeriği geliştirme konularıdır; eklentinin otomatik oluşturduğu makaleler değildir.

| Bilgi kategorisi | Önerilen rehber başlıkları |
| --- | --- |
| Tapu ve hukuk | Kat mülkiyeti nedir, kat irtifakı nedir, hisseli tapu nedir, tapu devri nasıl yapılır, tapu masrafları ne kadar? |
| İmar ve arsa | İmar durumu nedir, emsal nedir, KAKS nedir, TAKS nedir, gabari nedir, imar durumu nasıl öğrenilir? |
| Konut satın alma | Ev alırken nelere dikkat edilmeli, ev satın alma masrafları, konut kredisi nasıl alınır, ekspertiz raporu nedir? |
| Kiralama | Ev kiralarken nelere dikkat edilmeli, kira sözleşmesi nasıl yapılır, depozito nedir, kiracı hakları nelerdir? |

### Diğer gayrimenkul kategorileri

Yapi.net’in [tüm ilanları](https://yapi.net/tr/ilanlar), [satılık ilanları](https://yapi.net/tr/satilik) ve [kiralık ilanları](https://yapi.net/tr/kiralik) üzerinden farklı konut, arsa, iş yeri, devremülk ve turistik işletme türleri keşfedilebilir. Eklentinin kategori ve özellik etiketleri Yapi.net kataloğundan alınır; her ofisin içerdiği kategoriler kendi yayımlanmış ilanlarına göre değişir.

## İl, ilçe, mahalle, cadde ve sokak bağlantıları

Yapi.net’in bölgesel gayrimenkul sayfaları il, ilçe, mahalle/köy ve kayıtlı cadde/sokak hiyerarşisini kullanarak belirli bir konumda bulunan ilanları keşfetmeye yardımcı olur. Konum sayfalarında bütün ilanlar, satılık, kiralık ve talep bölümleri bulunur. Bu sistem, emlak aramasını şehir düzeyinden belirli bir cadde veya sokağa kadar daraltmaya olanak tanır.

### Örnek: İstanbul → Zeytinburnu → Sümer Mahallesi → Merv Cadde

| Konum düzeyi | Yapi.net bağlantısı | Arama amacı |
| --- | --- | --- |
| İl | [İstanbul emlak ilanları](https://yapi.net/tr/konum/istanbul) | Şehrin tüm gayrimenkul ilanları |
| İlçe | [Zeytinburnu emlak ilanları](https://yapi.net/tr/konum/istanbul/zeytinburnu) | İlçe içindeki konut, arsa ve diğer gayrimenkuller |
| Mahalle | [Sümer Mahallesi emlak ilanları](https://yapi.net/tr/konum/istanbul/zeytinburnu/sumer-mah) | Mahalle bazında ev, daire ve diğer ilanlar |
| Cadde | [Sümer Mahallesi Merv Cadde](https://yapi.net/tr/konum/istanbul/zeytinburnu/sumer-mah/merv-cadde) | Belirli bir caddedeki kayıtlı ilanlar |
| Sokak | [Silivri Nuripaşa Mahallesi 2090 Sokak — rota örneği](https://yapi.net/tr/konum/istanbul/silivri/nuripasa-mah/2090-sokak) | Sokak düzeyinde hassas konum araması; bu adres kaynak kodundaki test örneğinden gelir, canlı kayıt doğrulanmamıştır. |

### Satılık, kiralık ve arayış taleplerini bölgeye göre keşfedin

| Bölge | Satılık | Kiralık | Arayış talepleri |
| --- | --- | --- | --- |
| İstanbul | [İstanbul satılık](https://yapi.net/tr/konum/istanbul/satilik) | [İstanbul kiralık](https://yapi.net/tr/konum/istanbul/kiralik) | [İstanbul talepleri](https://yapi.net/tr/konum/istanbul/talepler) |
| Zeytinburnu | [Zeytinburnu satılık](https://yapi.net/tr/konum/istanbul/zeytinburnu/satilik) | [Zeytinburnu kiralık](https://yapi.net/tr/konum/istanbul/zeytinburnu/kiralik) | [Zeytinburnu talepleri](https://yapi.net/tr/konum/istanbul/zeytinburnu/talepler) |
| Sümer Mahallesi | [Sümer Mahallesi satılık](https://yapi.net/tr/konum/istanbul/zeytinburnu/sumer-mah/satilik) | [Sümer Mahallesi kiralık](https://yapi.net/tr/konum/istanbul/zeytinburnu/sumer-mah/kiralik) | [Sümer Mahallesi talepleri](https://yapi.net/tr/konum/istanbul/zeytinburnu/sumer-mah/talepler) |
| Merv Cadde | [Merv Cadde satılık](https://yapi.net/tr/konum/istanbul/zeytinburnu/sumer-mah/merv-cadde/satilik) | [Merv Cadde kiralık](https://yapi.net/tr/konum/istanbul/zeytinburnu/sumer-mah/merv-cadde/kiralik) | [Merv Cadde talepleri](https://yapi.net/tr/konum/istanbul/zeytinburnu/sumer-mah/merv-cadde/talepler) |

### Türkiye’nin 81 ilinde emlak ilanları

Yapi.net’in il bazlı gayrimenkul sayfalarından Türkiye’nin 81 ilinin tamamına ulaşabilirsiniz. Her il için genel ilan portföyü, satılık ilanlar, kiralık ilanlar ve satın alma/kiralama arayış talepleri ayrı bağlantılarla sunulur. Bu sayfalar, bölgedeki yayımlanmış gayrimenkulleri keşfetmek ve ilçe, mahalle, cadde veya sokak düzeyinde aramayı daraltmak için başlangıç noktasıdır.

| İl | Satılık gayrimenkul | Kiralık gayrimenkul | Arayış talepleri |
| --- | --- | --- | --- |
| [Adana emlak ilanları](https://yapi.net/tr/konum/adana) | [Adana satılık](https://yapi.net/tr/konum/adana/satilik) | [Adana kiralık](https://yapi.net/tr/konum/adana/kiralik) | [Adana talepleri](https://yapi.net/tr/konum/adana/talepler) |
| [Adıyaman emlak ilanları](https://yapi.net/tr/konum/adiyaman) | [Adıyaman satılık](https://yapi.net/tr/konum/adiyaman/satilik) | [Adıyaman kiralık](https://yapi.net/tr/konum/adiyaman/kiralik) | [Adıyaman talepleri](https://yapi.net/tr/konum/adiyaman/talepler) |
| [Afyonkarahisar emlak ilanları](https://yapi.net/tr/konum/afyonkarahisar) | [Afyonkarahisar satılık](https://yapi.net/tr/konum/afyonkarahisar/satilik) | [Afyonkarahisar kiralık](https://yapi.net/tr/konum/afyonkarahisar/kiralik) | [Afyonkarahisar talepleri](https://yapi.net/tr/konum/afyonkarahisar/talepler) |
| [Ağrı emlak ilanları](https://yapi.net/tr/konum/agri) | [Ağrı satılık](https://yapi.net/tr/konum/agri/satilik) | [Ağrı kiralık](https://yapi.net/tr/konum/agri/kiralik) | [Ağrı talepleri](https://yapi.net/tr/konum/agri/talepler) |
| [Aksaray emlak ilanları](https://yapi.net/tr/konum/aksaray) | [Aksaray satılık](https://yapi.net/tr/konum/aksaray/satilik) | [Aksaray kiralık](https://yapi.net/tr/konum/aksaray/kiralik) | [Aksaray talepleri](https://yapi.net/tr/konum/aksaray/talepler) |
| [Amasya emlak ilanları](https://yapi.net/tr/konum/amasya) | [Amasya satılık](https://yapi.net/tr/konum/amasya/satilik) | [Amasya kiralık](https://yapi.net/tr/konum/amasya/kiralik) | [Amasya talepleri](https://yapi.net/tr/konum/amasya/talepler) |
| [Ankara emlak ilanları](https://yapi.net/tr/konum/ankara) | [Ankara satılık](https://yapi.net/tr/konum/ankara/satilik) | [Ankara kiralık](https://yapi.net/tr/konum/ankara/kiralik) | [Ankara talepleri](https://yapi.net/tr/konum/ankara/talepler) |
| [Antalya emlak ilanları](https://yapi.net/tr/konum/antalya) | [Antalya satılık](https://yapi.net/tr/konum/antalya/satilik) | [Antalya kiralık](https://yapi.net/tr/konum/antalya/kiralik) | [Antalya talepleri](https://yapi.net/tr/konum/antalya/talepler) |
| [Ardahan emlak ilanları](https://yapi.net/tr/konum/ardahan) | [Ardahan satılık](https://yapi.net/tr/konum/ardahan/satilik) | [Ardahan kiralık](https://yapi.net/tr/konum/ardahan/kiralik) | [Ardahan talepleri](https://yapi.net/tr/konum/ardahan/talepler) |
| [Artvin emlak ilanları](https://yapi.net/tr/konum/artvin) | [Artvin satılık](https://yapi.net/tr/konum/artvin/satilik) | [Artvin kiralık](https://yapi.net/tr/konum/artvin/kiralik) | [Artvin talepleri](https://yapi.net/tr/konum/artvin/talepler) |
| [Aydın emlak ilanları](https://yapi.net/tr/konum/aydin) | [Aydın satılık](https://yapi.net/tr/konum/aydin/satilik) | [Aydın kiralık](https://yapi.net/tr/konum/aydin/kiralik) | [Aydın talepleri](https://yapi.net/tr/konum/aydin/talepler) |
| [Balıkesir emlak ilanları](https://yapi.net/tr/konum/balikesir) | [Balıkesir satılık](https://yapi.net/tr/konum/balikesir/satilik) | [Balıkesir kiralık](https://yapi.net/tr/konum/balikesir/kiralik) | [Balıkesir talepleri](https://yapi.net/tr/konum/balikesir/talepler) |
| [Bartın emlak ilanları](https://yapi.net/tr/konum/bartin) | [Bartın satılık](https://yapi.net/tr/konum/bartin/satilik) | [Bartın kiralık](https://yapi.net/tr/konum/bartin/kiralik) | [Bartın talepleri](https://yapi.net/tr/konum/bartin/talepler) |
| [Batman emlak ilanları](https://yapi.net/tr/konum/batman) | [Batman satılık](https://yapi.net/tr/konum/batman/satilik) | [Batman kiralık](https://yapi.net/tr/konum/batman/kiralik) | [Batman talepleri](https://yapi.net/tr/konum/batman/talepler) |
| [Bayburt emlak ilanları](https://yapi.net/tr/konum/bayburt) | [Bayburt satılık](https://yapi.net/tr/konum/bayburt/satilik) | [Bayburt kiralık](https://yapi.net/tr/konum/bayburt/kiralik) | [Bayburt talepleri](https://yapi.net/tr/konum/bayburt/talepler) |
| [Bilecik emlak ilanları](https://yapi.net/tr/konum/bilecik) | [Bilecik satılık](https://yapi.net/tr/konum/bilecik/satilik) | [Bilecik kiralık](https://yapi.net/tr/konum/bilecik/kiralik) | [Bilecik talepleri](https://yapi.net/tr/konum/bilecik/talepler) |
| [Bingöl emlak ilanları](https://yapi.net/tr/konum/bingol) | [Bingöl satılık](https://yapi.net/tr/konum/bingol/satilik) | [Bingöl kiralık](https://yapi.net/tr/konum/bingol/kiralik) | [Bingöl talepleri](https://yapi.net/tr/konum/bingol/talepler) |
| [Bitlis emlak ilanları](https://yapi.net/tr/konum/bitlis) | [Bitlis satılık](https://yapi.net/tr/konum/bitlis/satilik) | [Bitlis kiralık](https://yapi.net/tr/konum/bitlis/kiralik) | [Bitlis talepleri](https://yapi.net/tr/konum/bitlis/talepler) |
| [Bolu emlak ilanları](https://yapi.net/tr/konum/bolu) | [Bolu satılık](https://yapi.net/tr/konum/bolu/satilik) | [Bolu kiralık](https://yapi.net/tr/konum/bolu/kiralik) | [Bolu talepleri](https://yapi.net/tr/konum/bolu/talepler) |
| [Burdur emlak ilanları](https://yapi.net/tr/konum/burdur) | [Burdur satılık](https://yapi.net/tr/konum/burdur/satilik) | [Burdur kiralık](https://yapi.net/tr/konum/burdur/kiralik) | [Burdur talepleri](https://yapi.net/tr/konum/burdur/talepler) |
| [Bursa emlak ilanları](https://yapi.net/tr/konum/bursa) | [Bursa satılık](https://yapi.net/tr/konum/bursa/satilik) | [Bursa kiralık](https://yapi.net/tr/konum/bursa/kiralik) | [Bursa talepleri](https://yapi.net/tr/konum/bursa/talepler) |
| [Çanakkale emlak ilanları](https://yapi.net/tr/konum/canakkale) | [Çanakkale satılık](https://yapi.net/tr/konum/canakkale/satilik) | [Çanakkale kiralık](https://yapi.net/tr/konum/canakkale/kiralik) | [Çanakkale talepleri](https://yapi.net/tr/konum/canakkale/talepler) |
| [Çankırı emlak ilanları](https://yapi.net/tr/konum/cankiri) | [Çankırı satılık](https://yapi.net/tr/konum/cankiri/satilik) | [Çankırı kiralık](https://yapi.net/tr/konum/cankiri/kiralik) | [Çankırı talepleri](https://yapi.net/tr/konum/cankiri/talepler) |
| [Çorum emlak ilanları](https://yapi.net/tr/konum/corum) | [Çorum satılık](https://yapi.net/tr/konum/corum/satilik) | [Çorum kiralık](https://yapi.net/tr/konum/corum/kiralik) | [Çorum talepleri](https://yapi.net/tr/konum/corum/talepler) |
| [Denizli emlak ilanları](https://yapi.net/tr/konum/denizli) | [Denizli satılık](https://yapi.net/tr/konum/denizli/satilik) | [Denizli kiralık](https://yapi.net/tr/konum/denizli/kiralik) | [Denizli talepleri](https://yapi.net/tr/konum/denizli/talepler) |
| [Diyarbakır emlak ilanları](https://yapi.net/tr/konum/diyarbakir) | [Diyarbakır satılık](https://yapi.net/tr/konum/diyarbakir/satilik) | [Diyarbakır kiralık](https://yapi.net/tr/konum/diyarbakir/kiralik) | [Diyarbakır talepleri](https://yapi.net/tr/konum/diyarbakir/talepler) |
| [Düzce emlak ilanları](https://yapi.net/tr/konum/duzce) | [Düzce satılık](https://yapi.net/tr/konum/duzce/satilik) | [Düzce kiralık](https://yapi.net/tr/konum/duzce/kiralik) | [Düzce talepleri](https://yapi.net/tr/konum/duzce/talepler) |
| [Edirne emlak ilanları](https://yapi.net/tr/konum/edirne) | [Edirne satılık](https://yapi.net/tr/konum/edirne/satilik) | [Edirne kiralık](https://yapi.net/tr/konum/edirne/kiralik) | [Edirne talepleri](https://yapi.net/tr/konum/edirne/talepler) |
| [Elazığ emlak ilanları](https://yapi.net/tr/konum/elazig) | [Elazığ satılık](https://yapi.net/tr/konum/elazig/satilik) | [Elazığ kiralık](https://yapi.net/tr/konum/elazig/kiralik) | [Elazığ talepleri](https://yapi.net/tr/konum/elazig/talepler) |
| [Erzincan emlak ilanları](https://yapi.net/tr/konum/erzincan) | [Erzincan satılık](https://yapi.net/tr/konum/erzincan/satilik) | [Erzincan kiralık](https://yapi.net/tr/konum/erzincan/kiralik) | [Erzincan talepleri](https://yapi.net/tr/konum/erzincan/talepler) |
| [Erzurum emlak ilanları](https://yapi.net/tr/konum/erzurum) | [Erzurum satılık](https://yapi.net/tr/konum/erzurum/satilik) | [Erzurum kiralık](https://yapi.net/tr/konum/erzurum/kiralik) | [Erzurum talepleri](https://yapi.net/tr/konum/erzurum/talepler) |
| [Eskişehir emlak ilanları](https://yapi.net/tr/konum/eskisehir) | [Eskişehir satılık](https://yapi.net/tr/konum/eskisehir/satilik) | [Eskişehir kiralık](https://yapi.net/tr/konum/eskisehir/kiralik) | [Eskişehir talepleri](https://yapi.net/tr/konum/eskisehir/talepler) |
| [Gaziantep emlak ilanları](https://yapi.net/tr/konum/gaziantep) | [Gaziantep satılık](https://yapi.net/tr/konum/gaziantep/satilik) | [Gaziantep kiralık](https://yapi.net/tr/konum/gaziantep/kiralik) | [Gaziantep talepleri](https://yapi.net/tr/konum/gaziantep/talepler) |
| [Giresun emlak ilanları](https://yapi.net/tr/konum/giresun) | [Giresun satılık](https://yapi.net/tr/konum/giresun/satilik) | [Giresun kiralık](https://yapi.net/tr/konum/giresun/kiralik) | [Giresun talepleri](https://yapi.net/tr/konum/giresun/talepler) |
| [Gümüşhane emlak ilanları](https://yapi.net/tr/konum/gumushane) | [Gümüşhane satılık](https://yapi.net/tr/konum/gumushane/satilik) | [Gümüşhane kiralık](https://yapi.net/tr/konum/gumushane/kiralik) | [Gümüşhane talepleri](https://yapi.net/tr/konum/gumushane/talepler) |
| [Hakkari emlak ilanları](https://yapi.net/tr/konum/hakkari) | [Hakkari satılık](https://yapi.net/tr/konum/hakkari/satilik) | [Hakkari kiralık](https://yapi.net/tr/konum/hakkari/kiralik) | [Hakkari talepleri](https://yapi.net/tr/konum/hakkari/talepler) |
| [Hatay emlak ilanları](https://yapi.net/tr/konum/hatay) | [Hatay satılık](https://yapi.net/tr/konum/hatay/satilik) | [Hatay kiralık](https://yapi.net/tr/konum/hatay/kiralik) | [Hatay talepleri](https://yapi.net/tr/konum/hatay/talepler) |
| [Iğdır emlak ilanları](https://yapi.net/tr/konum/igdir) | [Iğdır satılık](https://yapi.net/tr/konum/igdir/satilik) | [Iğdır kiralık](https://yapi.net/tr/konum/igdir/kiralik) | [Iğdır talepleri](https://yapi.net/tr/konum/igdir/talepler) |
| [Isparta emlak ilanları](https://yapi.net/tr/konum/isparta) | [Isparta satılık](https://yapi.net/tr/konum/isparta/satilik) | [Isparta kiralık](https://yapi.net/tr/konum/isparta/kiralik) | [Isparta talepleri](https://yapi.net/tr/konum/isparta/talepler) |
| [İstanbul emlak ilanları](https://yapi.net/tr/konum/istanbul) | [İstanbul satılık](https://yapi.net/tr/konum/istanbul/satilik) | [İstanbul kiralık](https://yapi.net/tr/konum/istanbul/kiralik) | [İstanbul talepleri](https://yapi.net/tr/konum/istanbul/talepler) |
| [İzmir emlak ilanları](https://yapi.net/tr/konum/izmir) | [İzmir satılık](https://yapi.net/tr/konum/izmir/satilik) | [İzmir kiralık](https://yapi.net/tr/konum/izmir/kiralik) | [İzmir talepleri](https://yapi.net/tr/konum/izmir/talepler) |
| [Kahramanmaraş emlak ilanları](https://yapi.net/tr/konum/kahramanmaras) | [Kahramanmaraş satılık](https://yapi.net/tr/konum/kahramanmaras/satilik) | [Kahramanmaraş kiralık](https://yapi.net/tr/konum/kahramanmaras/kiralik) | [Kahramanmaraş talepleri](https://yapi.net/tr/konum/kahramanmaras/talepler) |
| [Karabük emlak ilanları](https://yapi.net/tr/konum/karabuk) | [Karabük satılık](https://yapi.net/tr/konum/karabuk/satilik) | [Karabük kiralık](https://yapi.net/tr/konum/karabuk/kiralik) | [Karabük talepleri](https://yapi.net/tr/konum/karabuk/talepler) |
| [Karaman emlak ilanları](https://yapi.net/tr/konum/karaman) | [Karaman satılık](https://yapi.net/tr/konum/karaman/satilik) | [Karaman kiralık](https://yapi.net/tr/konum/karaman/kiralik) | [Karaman talepleri](https://yapi.net/tr/konum/karaman/talepler) |
| [Kars emlak ilanları](https://yapi.net/tr/konum/kars) | [Kars satılık](https://yapi.net/tr/konum/kars/satilik) | [Kars kiralık](https://yapi.net/tr/konum/kars/kiralik) | [Kars talepleri](https://yapi.net/tr/konum/kars/talepler) |
| [Kastamonu emlak ilanları](https://yapi.net/tr/konum/kastamonu) | [Kastamonu satılık](https://yapi.net/tr/konum/kastamonu/satilik) | [Kastamonu kiralık](https://yapi.net/tr/konum/kastamonu/kiralik) | [Kastamonu talepleri](https://yapi.net/tr/konum/kastamonu/talepler) |
| [Kayseri emlak ilanları](https://yapi.net/tr/konum/kayseri) | [Kayseri satılık](https://yapi.net/tr/konum/kayseri/satilik) | [Kayseri kiralık](https://yapi.net/tr/konum/kayseri/kiralik) | [Kayseri talepleri](https://yapi.net/tr/konum/kayseri/talepler) |
| [Kırıkkale emlak ilanları](https://yapi.net/tr/konum/kirikkale) | [Kırıkkale satılık](https://yapi.net/tr/konum/kirikkale/satilik) | [Kırıkkale kiralık](https://yapi.net/tr/konum/kirikkale/kiralik) | [Kırıkkale talepleri](https://yapi.net/tr/konum/kirikkale/talepler) |
| [Kırklareli emlak ilanları](https://yapi.net/tr/konum/kirklareli) | [Kırklareli satılık](https://yapi.net/tr/konum/kirklareli/satilik) | [Kırklareli kiralık](https://yapi.net/tr/konum/kirklareli/kiralik) | [Kırklareli talepleri](https://yapi.net/tr/konum/kirklareli/talepler) |
| [Kırşehir emlak ilanları](https://yapi.net/tr/konum/kirsehir) | [Kırşehir satılık](https://yapi.net/tr/konum/kirsehir/satilik) | [Kırşehir kiralık](https://yapi.net/tr/konum/kirsehir/kiralik) | [Kırşehir talepleri](https://yapi.net/tr/konum/kirsehir/talepler) |
| [Kilis emlak ilanları](https://yapi.net/tr/konum/kilis) | [Kilis satılık](https://yapi.net/tr/konum/kilis/satilik) | [Kilis kiralık](https://yapi.net/tr/konum/kilis/kiralik) | [Kilis talepleri](https://yapi.net/tr/konum/kilis/talepler) |
| [Kocaeli emlak ilanları](https://yapi.net/tr/konum/kocaeli) | [Kocaeli satılık](https://yapi.net/tr/konum/kocaeli/satilik) | [Kocaeli kiralık](https://yapi.net/tr/konum/kocaeli/kiralik) | [Kocaeli talepleri](https://yapi.net/tr/konum/kocaeli/talepler) |
| [Konya emlak ilanları](https://yapi.net/tr/konum/konya) | [Konya satılık](https://yapi.net/tr/konum/konya/satilik) | [Konya kiralık](https://yapi.net/tr/konum/konya/kiralik) | [Konya talepleri](https://yapi.net/tr/konum/konya/talepler) |
| [Kütahya emlak ilanları](https://yapi.net/tr/konum/kutahya) | [Kütahya satılık](https://yapi.net/tr/konum/kutahya/satilik) | [Kütahya kiralık](https://yapi.net/tr/konum/kutahya/kiralik) | [Kütahya talepleri](https://yapi.net/tr/konum/kutahya/talepler) |
| [Malatya emlak ilanları](https://yapi.net/tr/konum/malatya) | [Malatya satılık](https://yapi.net/tr/konum/malatya/satilik) | [Malatya kiralık](https://yapi.net/tr/konum/malatya/kiralik) | [Malatya talepleri](https://yapi.net/tr/konum/malatya/talepler) |
| [Manisa emlak ilanları](https://yapi.net/tr/konum/manisa) | [Manisa satılık](https://yapi.net/tr/konum/manisa/satilik) | [Manisa kiralık](https://yapi.net/tr/konum/manisa/kiralik) | [Manisa talepleri](https://yapi.net/tr/konum/manisa/talepler) |
| [Mardin emlak ilanları](https://yapi.net/tr/konum/mardin) | [Mardin satılık](https://yapi.net/tr/konum/mardin/satilik) | [Mardin kiralık](https://yapi.net/tr/konum/mardin/kiralik) | [Mardin talepleri](https://yapi.net/tr/konum/mardin/talepler) |
| [Mersin emlak ilanları](https://yapi.net/tr/konum/mersin) | [Mersin satılık](https://yapi.net/tr/konum/mersin/satilik) | [Mersin kiralık](https://yapi.net/tr/konum/mersin/kiralik) | [Mersin talepleri](https://yapi.net/tr/konum/mersin/talepler) |
| [Muğla emlak ilanları](https://yapi.net/tr/konum/mugla) | [Muğla satılık](https://yapi.net/tr/konum/mugla/satilik) | [Muğla kiralık](https://yapi.net/tr/konum/mugla/kiralik) | [Muğla talepleri](https://yapi.net/tr/konum/mugla/talepler) |
| [Muş emlak ilanları](https://yapi.net/tr/konum/mus) | [Muş satılık](https://yapi.net/tr/konum/mus/satilik) | [Muş kiralık](https://yapi.net/tr/konum/mus/kiralik) | [Muş talepleri](https://yapi.net/tr/konum/mus/talepler) |
| [Nevşehir emlak ilanları](https://yapi.net/tr/konum/nevsehir) | [Nevşehir satılık](https://yapi.net/tr/konum/nevsehir/satilik) | [Nevşehir kiralık](https://yapi.net/tr/konum/nevsehir/kiralik) | [Nevşehir talepleri](https://yapi.net/tr/konum/nevsehir/talepler) |
| [Niğde emlak ilanları](https://yapi.net/tr/konum/nigde) | [Niğde satılık](https://yapi.net/tr/konum/nigde/satilik) | [Niğde kiralık](https://yapi.net/tr/konum/nigde/kiralik) | [Niğde talepleri](https://yapi.net/tr/konum/nigde/talepler) |
| [Ordu emlak ilanları](https://yapi.net/tr/konum/ordu) | [Ordu satılık](https://yapi.net/tr/konum/ordu/satilik) | [Ordu kiralık](https://yapi.net/tr/konum/ordu/kiralik) | [Ordu talepleri](https://yapi.net/tr/konum/ordu/talepler) |
| [Osmaniye emlak ilanları](https://yapi.net/tr/konum/osmaniye) | [Osmaniye satılık](https://yapi.net/tr/konum/osmaniye/satilik) | [Osmaniye kiralık](https://yapi.net/tr/konum/osmaniye/kiralik) | [Osmaniye talepleri](https://yapi.net/tr/konum/osmaniye/talepler) |
| [Rize emlak ilanları](https://yapi.net/tr/konum/rize) | [Rize satılık](https://yapi.net/tr/konum/rize/satilik) | [Rize kiralık](https://yapi.net/tr/konum/rize/kiralik) | [Rize talepleri](https://yapi.net/tr/konum/rize/talepler) |
| [Sakarya emlak ilanları](https://yapi.net/tr/konum/sakarya) | [Sakarya satılık](https://yapi.net/tr/konum/sakarya/satilik) | [Sakarya kiralık](https://yapi.net/tr/konum/sakarya/kiralik) | [Sakarya talepleri](https://yapi.net/tr/konum/sakarya/talepler) |
| [Samsun emlak ilanları](https://yapi.net/tr/konum/samsun) | [Samsun satılık](https://yapi.net/tr/konum/samsun/satilik) | [Samsun kiralık](https://yapi.net/tr/konum/samsun/kiralik) | [Samsun talepleri](https://yapi.net/tr/konum/samsun/talepler) |
| [Siirt emlak ilanları](https://yapi.net/tr/konum/siirt) | [Siirt satılık](https://yapi.net/tr/konum/siirt/satilik) | [Siirt kiralık](https://yapi.net/tr/konum/siirt/kiralik) | [Siirt talepleri](https://yapi.net/tr/konum/siirt/talepler) |
| [Sinop emlak ilanları](https://yapi.net/tr/konum/sinop) | [Sinop satılık](https://yapi.net/tr/konum/sinop/satilik) | [Sinop kiralık](https://yapi.net/tr/konum/sinop/kiralik) | [Sinop talepleri](https://yapi.net/tr/konum/sinop/talepler) |
| [Sivas emlak ilanları](https://yapi.net/tr/konum/sivas) | [Sivas satılık](https://yapi.net/tr/konum/sivas/satilik) | [Sivas kiralık](https://yapi.net/tr/konum/sivas/kiralik) | [Sivas talepleri](https://yapi.net/tr/konum/sivas/talepler) |
| [Şanlıurfa emlak ilanları](https://yapi.net/tr/konum/sanliurfa) | [Şanlıurfa satılık](https://yapi.net/tr/konum/sanliurfa/satilik) | [Şanlıurfa kiralık](https://yapi.net/tr/konum/sanliurfa/kiralik) | [Şanlıurfa talepleri](https://yapi.net/tr/konum/sanliurfa/talepler) |
| [Şırnak emlak ilanları](https://yapi.net/tr/konum/sirnak) | [Şırnak satılık](https://yapi.net/tr/konum/sirnak/satilik) | [Şırnak kiralık](https://yapi.net/tr/konum/sirnak/kiralik) | [Şırnak talepleri](https://yapi.net/tr/konum/sirnak/talepler) |
| [Tekirdağ emlak ilanları](https://yapi.net/tr/konum/tekirdag) | [Tekirdağ satılık](https://yapi.net/tr/konum/tekirdag/satilik) | [Tekirdağ kiralık](https://yapi.net/tr/konum/tekirdag/kiralik) | [Tekirdağ talepleri](https://yapi.net/tr/konum/tekirdag/talepler) |
| [Tokat emlak ilanları](https://yapi.net/tr/konum/tokat) | [Tokat satılık](https://yapi.net/tr/konum/tokat/satilik) | [Tokat kiralık](https://yapi.net/tr/konum/tokat/kiralik) | [Tokat talepleri](https://yapi.net/tr/konum/tokat/talepler) |
| [Trabzon emlak ilanları](https://yapi.net/tr/konum/trabzon) | [Trabzon satılık](https://yapi.net/tr/konum/trabzon/satilik) | [Trabzon kiralık](https://yapi.net/tr/konum/trabzon/kiralik) | [Trabzon talepleri](https://yapi.net/tr/konum/trabzon/talepler) |
| [Tunceli emlak ilanları](https://yapi.net/tr/konum/tunceli) | [Tunceli satılık](https://yapi.net/tr/konum/tunceli/satilik) | [Tunceli kiralık](https://yapi.net/tr/konum/tunceli/kiralik) | [Tunceli talepleri](https://yapi.net/tr/konum/tunceli/talepler) |
| [Uşak emlak ilanları](https://yapi.net/tr/konum/usak) | [Uşak satılık](https://yapi.net/tr/konum/usak/satilik) | [Uşak kiralık](https://yapi.net/tr/konum/usak/kiralik) | [Uşak talepleri](https://yapi.net/tr/konum/usak/talepler) |
| [Van emlak ilanları](https://yapi.net/tr/konum/van) | [Van satılık](https://yapi.net/tr/konum/van/satilik) | [Van kiralık](https://yapi.net/tr/konum/van/kiralik) | [Van talepleri](https://yapi.net/tr/konum/van/talepler) |
| [Yalova emlak ilanları](https://yapi.net/tr/konum/yalova) | [Yalova satılık](https://yapi.net/tr/konum/yalova/satilik) | [Yalova kiralık](https://yapi.net/tr/konum/yalova/kiralik) | [Yalova talepleri](https://yapi.net/tr/konum/yalova/talepler) |
| [Yozgat emlak ilanları](https://yapi.net/tr/konum/yozgat) | [Yozgat satılık](https://yapi.net/tr/konum/yozgat/satilik) | [Yozgat kiralık](https://yapi.net/tr/konum/yozgat/kiralik) | [Yozgat talepleri](https://yapi.net/tr/konum/yozgat/talepler) |
| [Zonguldak emlak ilanları](https://yapi.net/tr/konum/zonguldak) | [Zonguldak satılık](https://yapi.net/tr/konum/zonguldak/satilik) | [Zonguldak kiralık](https://yapi.net/tr/konum/zonguldak/kiralik) | [Zonguldak talepleri](https://yapi.net/tr/konum/zonguldak/talepler) |

### İlçe bazlı bağlantı örnekleri

- [Ankara Çankaya emlak ilanları](https://yapi.net/tr/konum/ankara/cankaya) · [İzmir Karşıyaka emlak ilanları](https://yapi.net/tr/konum/izmir/karsiyaka)

- [Antalya Muratpaşa emlak ilanları](https://yapi.net/tr/konum/antalya/muratpasa) · [Bursa Nilüfer emlak ilanları](https://yapi.net/tr/konum/bursa/nilufer)

- [İstanbul Silivri emlak ilanları](https://yapi.net/tr/konum/istanbul/silivri) · [İstanbul Kadıköy emlak ilanları](https://yapi.net/tr/konum/istanbul/kadikoy)

Konum bazlı içerik planlamasında doğal arama örnekleri: `{il} satılık daire`, `{il} kiralık daire`, `{ilçe} satılık daire`, `{ilçe} kiralık daire`, `{mahalle} satılık daire`, `{mahalle} kiralık daire`, `{ilçe} satılık arsa`, `{ilçe} satılık villa`, `{ilçe} emlak fiyatları`, `{mahalle} satılık ev`, `{cadde} satılık daire` ve `{sokak} kiralık ev`.

Adres şeması:

```text
https://yapi.net/tr/konum/{il}
https://yapi.net/tr/konum/{il}/{ilce}
https://yapi.net/tr/konum/{il}/{ilce}/{mahalle-veya-koy}
https://yapi.net/tr/konum/{il}/{ilce}/{mahalle-veya-koy}/{cadde-veya-sokak}
```

Bu adreslere `/satilik`, `/kiralik` ya da `/talepler` son eki eklenebilir. Gerçek canonical slug, Yapi.net adres kataloğuna göre belirlenir; aynı isimli bölgeler için farklılaştırılabilir. Örnekler uygulamanın rota yapısına dayanır; güncel canlı sayfa erişimi ve ilan bulunurluğu değişebilir. Kaynak sistem boş bölgeleri indekslemeyebilir. WordPress eklentisi konum bilgisini il, ilçe, mahalle düzeyinde gösterir; otomatik cadde/sokak SEO sayfaları üretmez. Yukarıdaki bölgesel sayfalar doğrudan Yapi.net üzerindedir.

## Teknik mimari ve veri akışı

```mermaid
flowchart TD
    A[Yapi.net herkese açık ofis portföyü] --> B[WordPress: Ayarlar / Yapi.net]
    B --> C[Manuel eşitleme veya saatlik WP-Cron]
    C --> D[Yapinet_Api: ofise özel liste, ilan detayı ve katalog]
    D --> E[Yapinet_Sync: kapsam, ilan kimliği ve durum doğrulaması]
    E --> F[Yapinet_Renderer: yerelleştirilmiş içerik ve galeri]
    F --> G[WordPress yazıları, kategoriler ve meta verileri]
    G --> H[İlan detayları ve kısa kod portföyü]
    G --> I[Kaynak durumu doğrulaması]
    I -->|Yayından kalktığı doğrulandı| J[Taslak / arşiv]
    I -->|Geçici hata| K[Mevcut yazıları koru]
    H --> L[Orijinal Yapi.net ilanına görünür bağlantı]
```

### Kullanılan API uç noktaları

| Uç nokta | Amaç |
| --- | --- |
| `GET /api/public/listings?officeSlug=ofis-adiniz&page=1&pageSize=10` | Belirli ofisin herkese açık yayımlanmış ilanlarını sayfalı alma |
| `GET /api/public/listings/{listingNumber}` | İlanın detaylarını ve özgün durumunu doğrulama |
| `GET /api/categories` | Gayrimenkul ana kategorileri ve alt türleri |
| `GET /api/property-fields` | Aktif gayrimenkul alanları, birimler ve özellik seçenekleri |

API tabanı `https://yapi.net` adresidir. [Yapi.net API dokümantasyonunu](https://yapi.net/scalar) inceleyebilirsiniz. Katalog 12 saat önbelleklenir. Bir API anahtarı veya özel hesap parolası gerekli değildir; eklenti yalnızca halka açık yayımlanmış verileri okur. Ofis kısa adının seçilmesi, ofisin sahipliğinin doğrulandığı anlamına gelmez.

### Dosya yapısı

```text
Yapi.Wordpress/
├── yapinet.php               # WordPress eklenti giriş noktası
├── includes/
│   ├── api.php               # Sabit API kaynağı, kapsam ve yanıt doğrulama
│   ├── sync.php              # Sayfalanan eşitleme ve arşiv mutabakatı
│   ├── renderer.php          # İlan içeriği, galeri, kaynak ve JSON-LD
│   ├── localization.php      # Dil seçimi ve çeviri yardımcıları
│   └── plugin.php            # Yönetim paneli, WP-Cron, kısa kod, canonical
├── assets/                   # Eklenti CSS ve simgesi
├── languages/                # 15 dilin JSON çevirileri
├── docs/screenshots/         # README arayüz önizlemeleri
├── tests/sync-test.php        # Bağımsız senkronizasyon testleri
├── package-plugin.py         # Kurulabilir ZIP paketi üretimi
├── readme.txt                # WordPress biçimindeki eklenti açıklaması
└── README.md                 # Ürün, kullanım ve geliştirici dokümantasyonu
```

### SEO ve kaynak bağlantısı

- Her aktarılan ilanda Yapi.net’teki kalıcı orijinal ilan adresine görünür bağlantı bulunur (`https://yapi.net/tr/ilan/{ilan-numarası}`).
- İlan sayfası `RealEstateListing` yapılandırılmış verisi üretir; mevcut fiyat, açıklama, görsel ve yayımlayan ofis gibi alanları kullanır.
- Canonical seçeneği WordPress’in yerleşik canonical işlevi, Yoast SEO ve Rank Math canonical filtreleriyle bütünleşir. Kaynak canonical açıldığında WordPress kopyasının indekslenmesi yerine Yapi.net kaynağının tercih edilmesi amaçlanır.
- SEO içerik başlıkları gerçek portföye uygun olarak kullanılmalı; bir ilana bulunmayan nitelik, fiyat veya konum eklenmemelidir. Arama motoru sıralaması veya özel bir zengin sonuç gösterimi garanti edilmez.

### Senkronizasyon ve veri güvenliği

İlan numaraları, uzun sayısal kimliklerin hassasiyet kaybını önlemek için metin olarak korunur. Eklenti ilan detayının kimliğini ve ofis kapsamını doğrular. Kaynakta bulunamadığı doğrudan doğrulanan ya da başka ofise taşınan ilan taslağa alınır; WordPress yazıları ve görseller silinmez. Başka bir ofise geçildiğinde eski ofisin yazıları otomatik olarak kaldırılmaz. Oluşturulmuş içerik alanları sonraki eşitlemede kaynak verilerle güncellenebilir. Eklenti tarafından yönetilmeyen bağımsız WordPress yazıları değiştirilmez.

Galeri görüntüleri kaynak HTTPS adreslerinden yüklenebilir. Öne çıkan görsel seçeneği açıkken uygun resmi Yapi.net görselleri WordPress medya kitaplığına aktarılır. WordPress kullanıcı giriş bilgileri veya özel müşteri kayıtları Yapi.net’e gönderilmez.

## Dil desteği

Eklenti yönetim etiketleri ve ilan alanları için desteklenen 15 dil: Türkçe (`tr`), İngilizce (`en`), Almanca (`de`), Arapça (`ar`), Azerbaycan Türkçesi (`az`), İbranice (`he`), Japonca (`ja`), Kazakça (`kk`), Korece (`ko`), Rusça (`ru`), Tayca (`th`), Uygurca (`ug`), Özbekçe (`uz`), Vietnamca (`vi`) ve Çince (`zh`). Sağdan sola yazılan diller için RTL desteği bulunur.

## Geliştirme, test ve paketleme

Depoyu klonlayın:

```bash
git clone https://github.com/YapiNet/Wordpress.git
cd Wordpress
```

PHP testlerini çalıştırın ve kurulabilir ZIP dosyasını üretin:

```bash
php tests/sync-test.php
python3 package-plugin.py
```

Paket `artifacts/yapinet-wordpress.zip` yolunda oluşturulur. PHP sözdizimi, JSON dil dosyaları, sayfalanmış ofis kapsamı, ilan kimliği, 15 dil, kaynak bağlantıları, idempotent güncellemeler, güvenli arşivleme ve geçici hata davranışları kontrol edilir. Testler bağımsız örnek verilerle çalışır; gerçek bir WordPress sitesine bağlanmaz.

## Sık sorulan sorular

**Eklenti tüm Yapi.net ilanlarını mı alır?** Hayır. Belirttiğiniz emlak ofisinin herkese açık yayımlanmış portföyünü alır.

**Aynı ilan her eşitlemede tekrar mı oluşturulur?** Hayır. Özgün ilan numarasıyla mevcut WordPress yazısı tespit edilip güncellenir.

**Emlak ilanım Yapi.net’te yayından kalkarsa ne olur?** Kaynak durumu ayrı bir detay sorgusuyla doğrulanır; WordPress yazısı taslağa alınır, silinmez.

**WordPress sitem hiç ziyaret edilmiyorsa saatlik eşitleme çalışır mı?** WP-Cron normalde site ziyaretleriyle tetiklenir. Düşük trafikli sitelerde hosting sağlayıcısının düzenli WordPress cron tetikleyicisini yapılandırmanız önerilir. Manuel eşitleme de kullanılabilir.

**İlanlara kendi düzenlemelerimi ekleyebilir miyim?** WordPress yazılarını düzenleyebilirsiniz; ancak kaynakla senkronize edilen başlık ve içerik alanları sonraki eşitlemede yeniden oluşturulabilir. Bağımsız kurumsal ve editoryal sayfalarınızı ayrı tutabilirsiniz.

**Tüm bölgesel sayfalar WordPress’te otomatik oluşturulur mu?** Hayır. Eklenti ofis ilanlarını WordPress yazılarına dönüştürür; il, ilçe, mahalle, cadde ve sokak keşif sayfaları Yapi.net platformunun kendi konum mimarisidir.

## Bağlantılar ve destek

- [Yapi.net ana sayfa](https://yapi.net)
- [Yapi.net ürün tanıtımı](https://yapi.net/tr/landing)
- [Emlak ofisleri](https://yapi.net/tr/emlak-ofisleri)
- [Geliştiriciler](https://yapi.net/tr/developers)
- [API dokümantasyonu](https://yapi.net/scalar)
- [Yapi.net WordPress GitHub deposu ve sorun bildirimleri](https://github.com/YapiNet/Wordpress/issues)

**Yapi.net — Gayrimenkul portföyünüzü yönetin, WordPress sitenizde sergileyin ve doğru konumda keşfedilmesine yardımcı olun.**
