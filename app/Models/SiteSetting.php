<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'label',
        'group',
        'type',
        'value',
    ];

    public static function defaults(): array
    {
        return [
            'site_name' => [
                'label' => 'Nama Website',
                'group' => 'Identitas',
                'type' => 'text',
                'value' => 'Peduli Donasi',
            ],
            'meta_description' => [
                'label' => 'Deskripsi SEO',
                'group' => 'Identitas',
                'type' => 'textarea',
                'value' => 'Peduli Donasi adalah platform donasi barang yang mempertemukan donatur dengan yayasan tepercaya.',
            ],
            'footer_text' => [
                'label' => 'Teks Footer',
                'group' => 'Identitas',
                'type' => 'textarea',
                'value' => 'Platform donasi barang untuk menghubungkan donatur dan yayasan.',
            ],
            'logo_image' => [
                'label' => 'Logo Website',
                'group' => 'Media',
                'type' => 'image',
                'value' => 'LogoGreen.png',
            ],
            'hero_image' => [
                'label' => 'Gambar Hero Beranda',
                'group' => 'Media',
                'type' => 'image',
                'value' => 'DonationWallpaper.jpg',
            ],
            'hero_eyebrow' => [
                'label' => 'Label Hero',
                'group' => 'Beranda',
                'type' => 'text',
                'value' => 'Donasi barang, dampak nyata',
            ],
            'hero_title' => [
                'label' => 'Judul Hero',
                'group' => 'Beranda',
                'type' => 'textarea',
                'value' => 'Salurkan barang layak pakai ke yayasan tepercaya.',
            ],
            'hero_description' => [
                'label' => 'Deskripsi Hero',
                'group' => 'Beranda',
                'type' => 'textarea',
                'value' => 'Peduli Donasi membantu donatur menemukan yayasan yang membutuhkan pakaian, buku, perlengkapan sekolah, dan barang bermanfaat lain secara aman dan mudah.',
            ],
            'hero_primary_cta' => [
                'label' => 'Tombol Utama Hero',
                'group' => 'Beranda',
                'type' => 'text',
                'value' => 'Mulai Donasi',
            ],
            'hero_secondary_cta' => [
                'label' => 'Tombol Kedua Hero',
                'group' => 'Beranda',
                'type' => 'text',
                'value' => 'Lihat Cara Kerja',
            ],
            'impact_foundation_label' => [
                'label' => 'Label Statistik Yayasan',
                'group' => 'Statistik',
                'type' => 'text',
                'value' => 'Yayasan tampil',
            ],
            'impact_category_value' => [
                'label' => 'Angka Statistik Kategori',
                'group' => 'Statistik',
                'type' => 'text',
                'value' => '4',
            ],
            'impact_category_label' => [
                'label' => 'Label Statistik Kategori',
                'group' => 'Statistik',
                'type' => 'text',
                'value' => 'Kategori utama',
            ],
            'impact_access_value' => [
                'label' => 'Angka Statistik Akses',
                'group' => 'Statistik',
                'type' => 'text',
                'value' => '24/7',
            ],
            'impact_access_label' => [
                'label' => 'Label Statistik Akses',
                'group' => 'Statistik',
                'type' => 'text',
                'value' => 'Akses donatur',
            ],
            'impact_trust_value' => [
                'label' => 'Angka Statistik Kepercayaan',
                'group' => 'Statistik',
                'type' => 'text',
                'value' => 'Aman',
            ],
            'impact_trust_label' => [
                'label' => 'Label Statistik Kepercayaan',
                'group' => 'Statistik',
                'type' => 'text',
                'value' => 'Alur terverifikasi',
            ],
            'story_title' => [
                'label' => 'Judul Cerita Dampak',
                'group' => 'Konten Beranda',
                'type' => 'textarea',
                'value' => 'Satu barang yang tersimpan di rumah bisa menjadi awal yang berarti bagi orang lain.',
            ],
            'story_description' => [
                'label' => 'Deskripsi Cerita Dampak',
                'group' => 'Konten Beranda',
                'type' => 'textarea',
                'value' => 'Setiap donasi barang membantu yayasan memenuhi kebutuhan harian penerima manfaat, mulai dari pendidikan, pakaian, hingga dukungan kegiatan sosial.',
            ],
            'final_cta_title' => [
                'label' => 'Judul CTA Penutup',
                'group' => 'Konten Beranda',
                'type' => 'textarea',
                'value' => 'Siap menyalurkan barang bermanfaat hari ini?',
            ],
            'final_cta_description' => [
                'label' => 'Deskripsi CTA Penutup',
                'group' => 'Konten Beranda',
                'type' => 'textarea',
                'value' => 'Pilih yayasan, lengkapi detail barang, dan mulai dampak baik dari rumah.',
            ],
            'final_cta_button' => [
                'label' => 'Tombol CTA Penutup',
                'group' => 'Konten Beranda',
                'type' => 'text',
                'value' => 'Mulai Donasi',
            ],
        ];
    }

    public static function defaultValues(): array
    {
        return collect(static::defaults())
            ->mapWithKeys(function ($setting, $key) {
                return [$key => $setting['value']];
            })
            ->all();
    }

    public static function groupedDefaults(): array
    {
        return collect(static::defaults())
            ->groupBy('group')
            ->all();
    }

    public static function ensureDefaults(): void
    {
        foreach (static::defaults() as $key => $setting) {
            $model = static::firstOrNew(['key' => $key]);
            $model->label = $setting['label'];
            $model->group = $setting['group'];
            $model->type = $setting['type'];

            if (!$model->exists) {
                $model->value = $setting['value'];
            }

            $model->save();
        }
    }

    public static function values(): array
    {
        $defaults = static::defaultValues();

        try {
            $settings = static::pluck('value', 'key')->all();
        } catch (\Throwable $e) {
            return $defaults;
        }

        return array_merge($defaults, array_filter($settings, function ($value) {
            return $value !== null && $value !== '';
        }));
    }
}
