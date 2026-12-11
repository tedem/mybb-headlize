<?php

declare(strict_types=1);

// Eklenti
$l['headlize_title'] = 'Headlize';
$l['headlize_description'] = 'Konu ve mesaj başlıklarını kaydedilmeden önce <a href="https://apastyle.apa.org/style-grammar-guidelines/capitalization/title-case" target="_blank" rel="noopener">APA tarzı başlık düzenine</a> çevirir.';

// Mesajlar
$l['headlize_php_version_invalid'] = 'Headlize, PHP {2} veya daha yeni bir sürüm gerektirir; bu sunucuda PHP {1} çalışıyor. PHP güncellenene kadar başlıklar yazıldığı gibi kaydedilir.';
$l['headlize_mbstring_missing'] = 'Headlize, bu sunucuda etkin olmayan PHP <code>mbstring</code> eklentisini gerektirir.';
$l['headlize_directory_not_found'] = '{1} eklenti dosyaları klasörü (<code>{2}</code>) bulunamadı. "upload" klasöründeki tüm dosyaları yükleyin.';

// Bağış
$l['headlize_donation'] = '<b>Bağış:</b> Yeni eklenti ve temaları {1} veya {2} üzerinden destekleyin';
$l['headlize_donation_close'] = 'Bağış mesajını kapat';
$l['headlize_donation_closed'] = 'Bağış mesajı kapatıldı.';

// Ayarlar
$l['headlize_group_title'] = 'Headlize';
$l['headlize_group_description'] = 'Konu ve mesaj başlıklarının başlık düzenine nasıl çevrileceği.';

$l['headlize_setting_status_title'] = 'Etkin';
$l['headlize_setting_status_description'] = 'Bir konu veya mesaj kaydedilirken başlığını başlık düzenine çevir.';

$l['headlize_setting_replies_title'] = 'Cevap başlıkları';
$l['headlize_setting_replies_description'] = 'Cevapların başlıklarını da çevir. Konu başlıkları her zaman çevrilir.';

$l['headlize_setting_small_words_title'] = 'Küçük kelimeler';
$l['headlize_setting_small_words_description'] = 'Boşluk veya yeni satırla ayırın. Bu kelimeler, başlığın ilk veya son kelimesi değilse ya da iki noktadan sonra gelmiyorsa küçük harfle kalır.';

$l['headlize_setting_exceptions_title'] = 'İstisnalar';
$l['headlize_setting_exceptions_description'] = 'Boşluk veya yeni satırla ayırın. Bu kelimeler burada yazıldıkları biçimde kalır, örneğin <code>MyBB</code>, <code>jQuery</code> veya <code>PHP</code>.';

$l['headlize_setting_turkish_title'] = 'Türkçe büyük/küçük harf';
$l['headlize_setting_turkish_description'] = '<code>i</code> harfini <code>İ</code>, <code>I</code> harfini <code>ı</code> olarak çevir. "Otomatik", forumun varsayılan dili Türkçe olduğunda kullanır.';
$l['headlize_setting_turkish_auto'] = 'Otomatik';
$l['headlize_setting_turkish_on'] = 'Açık';
$l['headlize_setting_turkish_off'] = 'Kapalı';
