<?php

namespace Database\Seeders;

use App\Models\OrgUnit;
use Illuminate\Database\Seeder;

/**
 * Teşkilat şemasındaki komisyon ve birimleri oluşturur. Tekrar çalıştırmak güvenlidir:
 * aynı üst düğüm altında aynı adlı kayıt varsa yenisi eklenmez, mevcut düzenlemeler bozulmaz.
 */
class OrgStructureSeeder extends Seeder
{
    /** @var array<string, array<string, list<string>>> Başkanlık => [Komisyon => [Birimler]] */
    private const STRUCTURE = [
        'İlçe Başkanı' => [
            'Teşkilat Komisyonu' => ['Teşkilatlanma Birimi', 'Mahalle ve Mahalle Sorumluları Birimi'],
            'Sekreterya' => ['Bilgi İşlem / Arşiv ve Dokümantasyon Birimi', 'İdare Amiri', 'Müesseseler Birimi'],
            'Organizasyon Planlama Komisyonu' => ['Sekreterya Birimi', 'Eğitim Birimi', 'Destek Hizmet Birimi'],
            'Mali İşler ve Yayınlar Komisyonu' => ['Sekreterya ve Muhasebe', 'Aidat, Burslar, Sosyal Fonlar ve Yardım Birimi', 'Yayınlar (Dergi Takip) Birimi'],
            'Eğitim Komisyonu' => ['Teşkilat Eğitimleri Birimi', 'Şuur Dersleri Birimi'],
            'Üniversite Komisyonu' => ['Fakülte / MYO / YO Başkanı', 'Teşkilat Birimi', 'Eğitim Birimi', 'Mali İşler Birimi', 'SKSF Birimi', 'Bölüm Başkanı'],
            'İzcilik ve Spor Komisyonu' => ['Teşkilat ve Sekreterya Birimi', 'İzcilik ve Kampçılık Birimi', 'Savunma Sporları Birimi', 'Tanıtım Medya Birimi', 'Spor Branşları Birimi'],
            'İnsan Kaynakları ve Halkla İlişkiler Komisyonu' => ['Sekreterya Birimi', 'Ziyaretler Birimi', 'İstihdam Birimi', 'Sosyal Projeler Birimi'],
            'Ortaokullar Komisyonu' => ['Teşkilat Birimi', 'Kâşif Grupları Birimi', 'Eğitim Birimi', 'Mali İşler Birimi', 'Sosyal Kültürel ve Sportif Faaliyetler Birimi'],
            'Liseler Komisyonu' => ['Teşkilat Birimi', 'Sekreterya Birimi', 'Sınavlara Hazırlık Birimi', 'Sosyal Kültürel ve Sportif Faaliyetler Birimi', 'Tanıtım ve Medya Birimi', 'Mali İşler Birimi', 'Eğitim Birimi'],
            'Dijital İletişim ve Medya Komisyonu' => ['Sekreterya Birimi', 'Medya Birimi (Ulusal & Uluslararası & Yerel)', 'Sosyal Ağlar Birimi', 'Kültür Sanat Birimi'],
            'Hanım Üyeler Komisyonu' => ['Sekreterya Birimi', 'Destek Hizmetleri Birimi', 'İzleme ve Ar-Ge Birimi'],
        ],
        'Kadın Kolları Başkanı' => [
            'Teşkilat Komisyonu' => [],
            'Sekreterya Komisyonu' => [],
            'Eğitim Komisyonu' => [],
            'Liseler Komisyonu' => [],
            'Ortaokul Komisyonu' => [],
            'Tanıtım ve Medya Komisyonu' => [],
            'Mali İşler Komisyonu' => [],
            'Müesseseler Komisyonu' => [],
            'Halkla İlişkiler ve İnsan Kaynakları Komisyonu' => [],
        ],
    ];

    private const MENU_KEYS = [
        'Liseler Komisyonu' => 'lise',
        'Ortaokullar Komisyonu' => 'ortaokul',
        'Üniversite Komisyonu' => 'universite',
    ];

    public function run(): void
    {
        $rootSort = 0;

        foreach (self::STRUCTURE as $rootName => $commissions) {
            $root = OrgUnit::firstOrCreate(['parent_id' => null, 'name' => $rootName], ['sort' => ++$rootSort]);

            $commissionSort = 0;
            foreach ($commissions as $commissionName => $units) {
                $commission = OrgUnit::firstOrCreate(['parent_id' => $root->id, 'name' => $commissionName], ['sort' => ++$commissionSort]);

                // Menüdeki Lise/Ortaokul/Üniversite komisyonu sayfaları bu anahtarla ilgili komisyonu bulur.
                if ($rootName === 'İlçe Başkanı' && ($key = self::MENU_KEYS[$commissionName] ?? null) && ! $commission->key) {
                    $commission->update(['key' => $key]);
                }

                $unitSort = 0;
                foreach ($units as $unitName) {
                    OrgUnit::firstOrCreate(['parent_id' => $commission->id, 'name' => $unitName], ['sort' => ++$unitSort]);
                }
            }
        }
    }
}
