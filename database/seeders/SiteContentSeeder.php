<?php

namespace Database\Seeders;

use App\Models\CoverageLocation;
use App\Models\Page;
use App\Models\PriceItem;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Services\SiteContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class SiteContentSeeder extends Seeder
{
    /**
     * Track image filenames already copied during this run to avoid redundant disk writes.
     *
     * @var array<string, bool>
     */
    private array $copiedImages = [];

    /**
     * Seed the complete public site content, collections, and settings.
     */
    public function run(): void
    {
        $this->seedSettings();
        $this->seedPages();
        $this->seedProjects();
        $this->seedServices();
        $this->seedCoverageLocations();

        app(SiteContent::class)->flush();
    }

    /**
     * Seed the global settings groups.
     */
    private function seedSettings(): void
    {
        $settings = [
            'site' => [
                'name' => 'Pratama Jaya',
                'legal_name' => 'Pratama Jaya Tenda',
                'tagline' => 'Sewa tenda dan perlengkapan acara — spesialis konser & festival, siap juga untuk pameran, event korporat, pernikahan outdoor, hingga acara kampus. Berpusat di Tangerang & Purwokerto.',
                'meta_description' => 'Sewa tenda event di Tangerang & Purwokerto: tenda roder, sound system, lighting, panggung & LED screen untuk konser, pameran, wisuda, dan pernikahan outdoor.',
                'default_title_suffix' => 'Sewa Tenda Event Tangerang & Purwokerto',
            ],
            'contact' => [
                'phone' => '+62 812-3456-7890',
                'whatsapp' => '6281234567890',
                'email' => 'halo@pratamajayatenda.id',
                'address' => 'Pusat Tangerang & Cabang Purwokerto (Banyumas)',
                'hours' => 'Sen—Sab · 08.00—20.00',
                'opening_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens_at' => '08:00',
                'closes_at' => '20:00',
                'whatsapp_message_consult' => 'Halo Pratama Jaya, saya ingin konsultasi sewa tenda & perlengkapan untuk acara saya.',
                'whatsapp_message_quote' => 'Halo Pratama Jaya, saya ingin minta penawaran untuk acara saya.',
            ],
            'social' => [
                'links' => [
                    ['label' => 'Instagram', 'url' => '#'],
                    ['label' => 'TikTok', 'url' => '#'],
                    ['label' => 'YouTube', 'url' => '#'],
                ],
            ],
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }
    }

    /**
     * Seed the five fixed pages and their section content.
     */
    private function seedPages(): void
    {
        $pages = [
            [
                'slug' => 'home',
                'title' => 'Beranda',
                'meta_title' => 'Sewa Tenda Event Tangerang & Purwokerto',
                'meta_description' => 'Sewa tenda event di Tangerang & Purwokerto: tenda roder, sound system, lighting, panggung & LED screen untuk konser, pameran, wisuda, dan pernikahan outdoor.',
                'content' => [
                    'hero' => [
                        'badge' => 'Sewa tenda & produksi event — spesialis konser sejak 2012',
                        'title' => "Dari tenda acara\nhingga panggung\n[[konser besar.]]",
                        'subtitle' => 'Sewa tenda roder, sarnafil, dan dekorasi untuk berbagai skala acara — lengkap dengan FOH sound, stage, lighting, hingga LED screen berstandar konser. Dipasang kru sendiri, tepat waktu, harga transparan.',
                        'background_image' => $this->copyImage('stage-burst.jpg'),
                        'background_image_alt' => 'Panggung konser malam dengan tata cahaya sorot spektakuler',
                        'stat_number' => 650,
                        'stat_suffix' => '+',
                        'stat_label' => 'Konser, pameran & event sukses digelar',
                        'stat_cta_label' => 'Minta Penawaran',
                        'primary_cta_label' => 'Konsultasi Gratis',
                        'secondary_cta_label' => 'Lihat Layanan',
                        'showreel_image' => $this->copyImage('studio.jpg'),
                        'showreel_image_alt' => 'Cuplikan showreel produksi panggung dan sound system',
                        'showreel_label' => 'Showreel 2025',
                        'showreel_aria_label' => 'Putar showreel 2025',
                        'experience_number' => 12,
                        'experience_suffix' => '+',
                        'experience_label' => 'Tahun di belakang panggung',
                    ],
                    'intro' => [
                        'eyebrow' => 'Tentang kami',
                        'heading' => '**Kami bukan sekadar rental tenda dan alat.** Kami kru yang memastikan setiap tenda berdiri kokoh, area tamu nyaman, hingga panggung konser siap [[tepat sebelum acara dimulai.]]',
                        'stats' => [
                            ['value' => '4.000 m²', 'label' => 'Gudang tenda & peralatan sendiri'],
                            ['value' => '80+ kru', 'label' => 'Teknisi & rigger bersertifikat'],
                        ],
                        'cta_label' => 'Kenali kami',
                    ],
                    'projects' => [
                        'eyebrow' => 'Dokumentasi proyek',
                        'heading' => "650+ tenda & panggung,\nsatu per satu.",
                        'description' => 'Dokumentasi asli dari berbagai acara yang kami tangani — mulai dari konser musik & festival besar, pameran korporat, wisuda kampus, hingga resepsi outdoor. Terus scroll untuk menjelajah.',
                        'scroll_hint' => 'Scroll',
                        'counter_suffix' => 'proyek',
                        'all_link_label' => 'Lihat semua dokumentasi',
                        'all_link_url' => 'https://instagram.com',
                    ],
                    'services' => [
                        'eyebrow' => 'Layanan kami',
                        'heading' => "Semua yang acara &\npanggung Anda butuhkan.",
                        'description' => 'Sewa tenda saja untuk acara Anda, atau paket lengkap beserta panggung, sound, dan lighting berstandar konser. Semua unit milik sendiri dan dikawal kru kami di lapangan.',
                        'pricelist_cta_label' => 'Lihat price list lengkap',
                        'starting_prefix' => 'Mulai',
                        'detail_link_label' => 'Lihat detail & harga',
                    ],
                    'coverage' => [
                        'eyebrow' => 'Jangkauan layanan',
                        'heading' => "Pusat di Tangerang\n& Purwokerto.",
                        'stats' => [
                            ['value' => '2 Pusat', 'label' => 'Tangerang & Purwokerto'],
                            ['value' => '10+ Area', 'label' => 'Tangerang Raya & Barlingmascakeb'],
                            ['value' => 'Gratis', 'label' => 'Transport & survei area pusat'],
                        ],
                        'legend_primary' => 'Pusat Tangerang & Purwokerto · gratis transport',
                        'legend_secondary' => 'Banyumas, Purbalingga, Cilacap, Kebumen & Tangerang Raya',
                        'legend_other' => 'Wilayah Jawa lainnya · by request',
                        'mobile_list_prefix' => 'Titik layanan:',
                        'hub_label_prefix' => 'Pusat',
                    ],
                ],
            ],
            [
                'slug' => 'services',
                'title' => 'Layanan & Harga',
                'meta_title' => 'Harga Sewa Tenda, Sound & Panggung',
                'meta_description' => 'Daftar harga sewa tenda roder, sound system, lighting, panggung, LED screen & genset di Tangerang dan Purwokerto. Harga jelas, termasuk pasang & bongkar.',
                'content' => [
                    'hero' => [
                        'image' => $this->copyImage('crowd-orange.jpg'),
                        'image_alt' => 'Penonton konser dengan sorotan lampu panggung oranye',
                        'badge' => 'Katalog sewa 2026 · Tenda & 7 kategori perlengkapan event',
                        'title' => 'Layanan [[&]] Harga',
                        'subtitle' => 'Mulai dari sewa tenda roder & sarnafil untuk berbagai acara, hingga paket FOH, lighting, stage, LED screen, dan genset berstandar konser — milik sendiri dengan harga yang jelas sejak awal.',
                        'primary_cta_label' => 'Lihat Katalog',
                        'secondary_cta_label' => 'Unduh Price List (PDF)',
                        'secondary_cta_url' => '#',
                        'left_note' => 'Termasuk pasang & bongkar',
                        'right_note' => 'Tangerang & Purwokerto · gratis transport',
                        'scroll_label' => 'Scroll ke katalog',
                    ],
                    'catalog' => [
                        'eyebrow' => 'Katalog sewa',
                        'heading' => 'Pilih tenda & alat untuk acara Anda.',
                        'all_filter_label' => 'Semua',
                        'starting_prefix' => 'Mulai',
                        'whatsapp_cta_label' => 'Tanya via WhatsApp',
                        'detail_cta_label' => 'Lihat spesifikasi',
                        'price_list_heading' => 'Daftar harga semua layanan',
                    ],
                    'flow' => [
                        'eyebrow' => 'Alur pemesanan',
                        'heading' => "Dari chat sampai\ntenda & panggung berdiri.",
                        'description' => 'Lima langkah sederhana. Rata-rata klien kami hanya butuh 3—5 hari dari chat pertama sampai tanggal terkunci.',
                        'steps' => [
                            ['icon' => 'chat', 'when' => 'Hari ini', 'title' => 'Konsultasi via WhatsApp', 'text' => 'Kirim tanggal, jenis acara (konser, pameran, korporat, atau resepsi), lokasi venue, serta kebutuhan tenda dan alat.'],
                            ['icon' => 'pin', 'when' => '1 — 2 hari', 'title' => 'Survei & penawaran', 'text' => 'Tim kami survei venue gratis, lalu kirim penawaran lengkap beserta layout tenda dan panggung.'],
                            ['icon' => 'file', 'when' => 'Setelah deal', 'title' => 'DP & kunci tanggal', 'text' => 'Bayar DP 50% — tanggal dan unit langsung terkunci untuk acara Anda.'],
                            ['icon' => 'truck', 'when' => 'H-2 / H-1', 'title' => 'Kirim & pasang', 'text' => 'Kru dan truk tiba di venue, tenda serta perlengkapan dipasang dan diuji.'],
                            ['icon' => 'tent', 'when' => 'Hari H', 'title' => 'Acara & bongkar', 'text' => 'Teknisi standby selama acara, lalu semua dibongkar dan venue bersih kembali.'],
                        ],
                        'banner_text' => 'Siap mulai? Langkah pertama cukup satu chat — kami balas di jam kerja dalam 15 menit.',
                        'banner_cta_label' => 'Mulai langkah 01',
                    ],
                    'benefits' => [
                        'eyebrow' => 'Keuntungan sewa di kami',
                        'heading' => "Yang Anda dapat\ndi setiap sewa.",
                        'description' => 'Semua sudah termasuk dalam harga sewa — tanpa biaya tersembunyi, tanpa sub-vendor.',
                        'items' => [
                            ['icon' => 'box', 'title' => 'Alat milik sendiri', 'text' => 'Tanpa sub-vendor — jadwal, stok, dan kualitas alat kami kendalikan sendiri.'],
                            ['icon' => 'hammer', 'title' => 'Pasang & bongkar oleh kru', 'text' => 'Sudah termasuk harga. Kru terlatih memasang dan membongkar tepat waktu.'],
                            ['icon' => 'pin', 'title' => 'Survei venue gratis', 'text' => 'Kami ukur lahan, cek akses truk, dan titik listrik sebelum penawaran.'],
                            ['icon' => 'shield', 'title' => 'Cek keamanan struktur', 'text' => 'Beban angin dan titik rigging diperiksa sebelum acara dimulai.'],
                            ['icon' => 'clock', 'title' => 'Teknisi standby', 'text' => 'Satu teknisi siaga di venue selama acara berlangsung.'],
                            ['icon' => 'card', 'title' => 'Asuransi peralatan', 'text' => 'Peralatan diasuransikan selama masa sewa — Anda tenang.'],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'about',
                'title' => 'Tentang Kami',
                'meta_title' => 'Tentang Kami: Vendor Tenda Sejak 2012',
                'meta_description' => 'Pratama Jaya Tenda — vendor sewa tenda & panggung konser sejak 2012 dengan 650+ acara. Unit milik sendiri, berpusat di Tangerang dan Purwokerto.',
                'content' => [
                    'hero' => [
                        'image' => $this->copyImage('heart-hands.jpg'),
                        'image_alt' => 'Penonton membentuk hati dengan tangan di depan panggung acara',
                        'badge' => 'Tentang Pratama Jaya · berdiri sejak 2012',
                        'title' => 'Tentang Kami[[.]]',
                        'subtitle' => 'Sejak 2012 kami menyediakan tenda dan produksi panggung untuk 650+ acara — mulai dari konser & festival musik, pameran, event korporat, hingga resepsi besar, dikerjakan kru kami sendiri dari survei sampai bongkar.',
                        'primary_cta_label' => 'Kenali Kami',
                        'secondary_cta_label' => 'Profil Perusahaan (PDF)',
                        'secondary_cta_url' => '#',
                        'left_note' => 'Berdiri sejak 2012',
                        'right_note' => '650+ konser & acara di Jawa',
                        'scroll_label' => 'Scroll untuk kenal kami',
                    ],
                    'profile' => [
                        'eyebrow' => 'Company profile',
                        'heading' => 'Dari 5 tenda sarnafil, jadi mitra tenda & produksi event skala besar.',
                        'lead_paragraph' => 'Pratama Jaya Tenda berdiri tahun 2012, berawal dari penyewaan tenda untuk hajatan, bazar, dan acara warga hingga kini memiliki dua pusat operasional di Tangerang dan Purwokerto.',
                        'body_paragraph' => 'Hari ini kami menjadi vendor utama untuk produksi konser & festival musik, sekaligus melayani sewa tenda untuk pameran, gathering korporat, wisuda kampus, dan resepsi outdoor di wilayah Tangerang Raya, Banyumas, Purbalingga, Cilacap, hingga Kebumen — dengan unit milik sendiri.',
                        'image' => $this->copyImage('stage-blue.jpg'),
                        'image_alt' => 'Panggung festival dengan rigging truss dan ribuan penonton',
                        'image_caption' => 'Workshop & gudang · Tangerang & Purwokerto',
                        'stats' => [
                            ['label' => 'Tahun berdiri', 'value' => '2012', 'count' => null],
                            ['label' => 'Konser & event sukses', 'value' => '650+', 'count' => 650],
                            ['label' => 'Kru & teknisi tetap', 'value' => '80+', 'count' => 80],
                            ['label' => 'Gudang peralatan', 'value' => '4.000 m²', 'count' => null],
                        ],
                        'milestones' => [
                            ['year' => '2012', 'text' => 'Mulai dari 5 tenda sarnafil untuk hajatan, bazar, & acara warga.'],
                            ['year' => '2016', 'text' => 'Ekspansi ke tenda roder bentang lebar, gudang 4.000 m², dan armada truk sendiri.'],
                            ['year' => '2019', 'text' => 'Hadirkan divisi FOH sound system, lighting, dan stage untuk konser & event korporat.'],
                            ['year' => '2023', 'text' => 'Dipercaya menangani tenda & full produksi festival 20.000 penonton.'],
                            ['year' => '2026', 'text' => 'Melayani sewa tenda segala acara & produksi konser di seluruh Pulau Jawa.'],
                        ],
                    ],
                    'vision_mission' => [
                        'eyebrow' => 'Visi & Misi',
                        'vision_label' => 'Visi kami',
                        'vision_heading' => 'Menjadi mitra sewa tenda dan produksi panggung yang paling bisa diandalkan di Indonesia — [[tepat waktu, aman, dan transparan]] dari acara intim hingga konser & festival besar.',
                        'mission_heading' => 'Misi kami',
                        'mission_subtitle' => 'Empat janji yang kami pegang di setiap proyek',
                        'missions' => [
                            ['title' => 'Tepat waktu', 'text' => 'Tenda dan perlengkapan berdiri siap pakai sebelum jadwal acara atau loading panggung — tanpa alasan.'],
                            ['title' => 'Aman & terukur', 'text' => 'Struktur dihitung, kru bersertifikat K3, dan peralatan diasuransikan.'],
                            ['title' => 'Harga transparan', 'text' => 'Price list terbuka untuk semua orang, tanpa biaya tersembunyi di akhir.'],
                            ['title' => 'Tumbuh bersama', 'text' => 'Investasi unit tenda baru, teknologi panggung, dan pelatihan kru setiap tahun untuk segala skala event.'],
                        ],
                    ],
                    'terms' => [
                        'eyebrow' => 'Syarat & ketentuan',
                        'heading' => 'Aturan main yang jelas sejak awal.',
                        'description' => 'Kami ingin setiap klien tahu persis apa yang disepakati — supaya tidak ada kejutan di hari acara.',
                        'download_label' => 'Unduh S&K lengkap (PDF)',
                        'download_url' => '#',
                        'updated_label' => 'Terakhir diperbarui: Januari 2026',
                        'items' => [
                            [
                                'title' => 'Pemesanan & uang muka',
                                'text' => 'Pemesanan dianggap sah setelah DP 50% dari total penawaran kami terima. Setelah itu, tanggal dan unit dikunci khusus untuk acara Anda.',
                                'points' => [
                                    'DP dibayar maksimal 3 hari setelah penawaran disetujui',
                                    'Pelunasan paling lambat H-1 sebelum acara',
                                    'Pembayaran via transfer ke rekening resmi perusahaan',
                                ],
                            ],
                            [
                                'title' => 'Pembatalan & perubahan jadwal',
                                'text' => 'Perubahan jadwal bisa dilakukan tanpa biaya selama unit masih tersedia di tanggal baru. Pembatalan mengikuti ketentuan pengembalian DP.',
                                'points' => [
                                    'Pembatalan H-14 atau lebih: DP kembali 50%',
                                    'Pembatalan kurang dari H-14: DP hangus',
                                    'Reschedule maksimal 1 kali tanpa biaya',
                                ],
                            ],
                            [
                                'title' => 'Akses venue & listrik',
                                'text' => 'Penyewa memastikan akses kendaraan ke lokasi pemasangan dan izin penggunaan lahan dari pengelola venue.',
                                'points' => [
                                    'Akses truk minimal 3 meter ke titik bongkar',
                                    'Sumber listrik atau genset disepakati saat survei',
                                    'Izin keramaian menjadi tanggung jawab penyewa',
                                ],
                            ],
                            [
                                'title' => 'Kerusakan & kehilangan',
                                'text' => 'Peralatan diasuransikan selama masa sewa. Kerusakan akibat kelalaian di luar pengoperasian kru kami ditanggung penyewa sesuai nilai perbaikan.',
                                'points' => [
                                    'Pengecekan kondisi alat bersama saat serah terima',
                                    'Kehilangan unit diganti sesuai harga pasar',
                                    'Kerusakan karena cuaca ekstrem ditanggung asuransi',
                                ],
                            ],
                            [
                                'title' => 'Cuaca & keadaan kahar',
                                'text' => 'Untuk keselamatan, kru berhak menurunkan atap atau menghentikan operasional alat saat angin melebihi batas aman struktur.',
                                'points' => [
                                    'Batas angin mengikuti spesifikasi tiap unit',
                                    'Keadaan kahar dibahas ulang tanpa denda',
                                    'Jadwal pengganti diprioritaskan',
                                ],
                            ],
                            [
                                'title' => 'Durasi sewa & overtime',
                                'text' => 'Harga sewa dihitung per hari acara, tidak termasuk hari pemasangan dan pembongkaran.',
                                'points' => [
                                    '1 hari sewa = maksimal 14 jam operasional',
                                    'Overtime operator dihitung per jam',
                                    'Perpanjangan hari mengikuti harga harian',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'service-detail',
                'title' => 'Detail Layanan',
                'meta_title' => null,
                'meta_description' => null,
                'content' => [
                    'breadcrumb_root' => 'Layanan & Harga',
                    'gallery_video_label' => 'Video proses pasang · 00:48',
                    'gallery_photo_suffix' => 'foto',
                    'estimator' => [
                        'title' => 'Estimasi cepat',
                        'area_note' => 'Area Tangerang & Purwokerto',
                        'duration_label' => 'Durasi',
                        'total_label' => 'Estimasi total',
                        'total_note' => 'Termasuk pasang & bongkar',
                        'order_cta_label' => 'Pesan via WhatsApp',
                        'pdf_cta_label' => 'PDF',
                        'pdf_cta_url' => '#',
                    ],
                    'pricelist' => [
                        'eyebrow' => 'Price list',
                        'heading_prefix' => 'Harga sewa',
                        'description' => 'Semua harga sudah termasuk pemasangan dan pembongkaran oleh kru kami. Ukuran lain bisa disesuaikan dengan venue.',
                        'daily_column' => 'Harga / hari',
                        'package_column' => 'Paket 3 hari',
                        'popular_badge' => 'Paling dipilih',
                        'contact_price_label' => 'Hubungi kami',
                        'order_label' => 'Pesan',
                        'consult_label' => 'Konsultasi',
                        'notes' => [
                            'Termasuk pasang & bongkar',
                            'Gratis transport Tangerang & Purwokerto',
                            'Survei venue gratis',
                        ],
                        'download_label' => 'Unduh price list lengkap (PDF)',
                        'download_url' => '#',
                    ],
                    'addons' => [
                        'heading' => 'Tambahan opsional',
                        'subtitle' => 'Harga per hari, bisa ditambahkan ke ukuran mana pun',
                    ],
                ],
            ],
            [
                'slug' => 'global',
                'title' => 'Global (Navigasi, Footer & CTA)',
                'meta_title' => null,
                'meta_description' => null,
                'content' => [
                    'nav' => [
                        'home_label' => 'Beranda',
                        'services_label' => 'Layanan & Harga',
                        'about_label' => 'Tentang Kami',
                        'contact_label' => 'Kontak',
                        'mobile_contact_label' => 'Kontak via WhatsApp',
                        'skip_to_content' => 'Lewati ke konten',
                    ],
                    'footer' => [
                        'pages_heading' => 'Halaman',
                        'services_heading' => 'Layanan',
                        'contact_heading' => 'Kontak',
                        'copyright_suffix' => 'Semua hak dilindungi.',
                        'back_to_top_label' => 'Kembali ke atas',
                    ],
                    'cta' => [
                        'heading' => 'Siap wujudkan panggung & acara terbaik Anda?',
                        'description' => 'Mulai dari konser musik, festival, pameran, hingga acara korporat dan resepsi outdoor — kirim tanggal, lokasi venue, serta kebutuhan tenda atau panggung Anda. Penawaran lengkap kami kirim dalam 1×24 jam.',
                        'whatsapp_label' => 'Chat via WhatsApp',
                        'phone_prefix' => 'atau telepon',
                        'badge_number' => '1×24',
                        'badge_label' => 'Jam respon',
                        'primary_image' => $this->copyImage('heart-hands.jpg'),
                        'primary_image_alt' => 'Penonton membentuk hati dengan tangan di depan panggung',
                        'secondary_image' => $this->copyImage('crowd-orange.jpg'),
                        'secondary_image_alt' => 'Penonton konser dengan lampu panggung oranye',
                    ],
                ],
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'content' => $page['content'],
                    'meta_title' => $page['meta_title'],
                    'meta_description' => $page['meta_description'],
                ],
            );
        }
    }

    /**
     * Seed the twelve portfolio projects shown in the home horizontal scroller.
     */
    private function seedProjects(): void
    {
        $projects = [
            ['title' => 'Festival Musik & Konser Malam', 'meta' => 'Purwokerto · Tenda Roder + Stage + Lighting', 'year' => 2025, 'image' => 'crowd-faces.jpg'],
            ['title' => 'Konser & Festival Kuliner', 'meta' => 'Tangerang · Tenda Roder + FOH Sound + Barikade', 'year' => 2025, 'image' => 'crowd-orange.jpg'],
            ['title' => 'Expo & Pameran Otomotif', 'meta' => 'BSD Tangerang Selatan · Tenda Roder 20 × 40 + LED', 'year' => 2025, 'image' => 'led-screen.jpg'],
            ['title' => 'Pentas Seni & Konser Akbar', 'meta' => 'Banyumas · Tenda + Full Produksi Panggung', 'year' => 2024, 'image' => 'stage-blue.jpg'],
            ['title' => 'Gathering & Awarding Korporat', 'meta' => 'Karawaci Tangerang · Tenda Dekorasi + FOH + Lighting', 'year' => 2024, 'image' => 'lights-purple.jpg'],
            ['title' => 'Pameran & Bazar UMKM Kabupaten', 'meta' => 'Purbalingga · Tenda Sarnafil & Roder + Genset', 'year' => 2024, 'image' => 'heart-hands.jpg'],
            ['title' => 'Garden Wedding & Resepsi Outdoor', 'meta' => 'Baturraden Purwokerto · Tenda Transparan + Ambient Light', 'year' => 2024, 'image' => 'confetti.jpg'],
            ['title' => 'Konser Pantai & Panggung Laut', 'meta' => 'Cilacap · Stage + Rigging + Line Array', 'year' => 2024, 'image' => 'studio.jpg'],
            ['title' => 'Wisuda & Dies Natalis Universitas', 'meta' => 'Purwokerto · Tenda Roder 30 × 50 + AC + Sound', 'year' => 2023, 'image' => 'spotlight.jpg'],
            ['title' => 'Tabligh & Konser Religi Akbar', 'meta' => 'Kebumen · Tenda Roder 30 × 50 + Sound + Barikade', 'year' => 2023, 'image' => 'crowd-purple.jpg'],
            ['title' => 'Festival Band & Pensi Pelajar', 'meta' => 'Cikupa Tangerang · Stage + Rigging + Sound', 'year' => 2023, 'image' => 'stage-yellow.jpg'],
            ['title' => 'Pesta Rakyat & Panggung HUT RI', 'meta' => 'Cilacap & Banyumas · Tenda + Stage + Genset', 'year' => 2022, 'image' => 'stage-burst.jpg'],
        ];

        foreach ($projects as $index => $project) {
            Project::query()->updateOrCreate(
                ['title' => $project['title']],
                [
                    'meta' => $project['meta'],
                    'year' => $project['year'],
                    'image' => $this->copyImage($project['image']),
                    'image_alt' => $project['title'].' — '.$project['meta'],
                    'is_active' => true,
                    'sort_order' => $index,
                ],
            );
        }
    }

    /**
     * Seed service categories, services, and price items.
     */
    private function seedServices(): void
    {
        $categories = [
            'tenda' => ['name' => 'Tenda', 'short_description' => 'Tenda roder bentang lebar, sarnafil kerucut, dan tenda konvensional / dekorasi.'],
            'pendingin' => ['name' => 'Pendingin', 'short_description' => 'AC standing 5 PK dan kipas blower / misty fan untuk kenyamanan tamu.'],
            'kursi-meja' => ['name' => 'Kursi & Meja', 'short_description' => 'Kursi futura polos, cover kursi, meja bulet, dan meja 60×120 cm.'],
            'panggung-dekor' => ['name' => 'Panggung & Dekor', 'short_description' => 'Panggung modular, flooring, tiang layar, dan mini garden.'],
            'genset' => ['name' => 'Genset', 'short_description' => 'Genset silent berbagai kapasitas untuk suplai listrik acara.'],
        ];

        /** @var array<string, ServiceCategory> $categoryModels */
        $categoryModels = [];
        $categoryOrder = 0;

        foreach ($categories as $slug => $data) {
            $categoryModels[$slug] = ServiceCategory::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'short_description' => $data['short_description'],
                    'is_active' => true,
                    'sort_order' => $categoryOrder++,
                ],
            );
        }

        $services = [
            [
                'slug' => 'tenda-roder',
                'meta_title' => 'Sewa Tenda Roder Bentang Lebar',
                'meta_description' => 'Sewa tenda roder mulai Rp 75.000/m² — rangka aluminium bentang lebar tanpa tiang tengah untuk konser, pameran, wisuda, hingga resepsi outdoor.',
                'name' => 'Tenda Roder',
                'short_name' => 'Tenda Roder',
                'category' => 'tenda',
                'kicker' => 'Tenda — Roder Bentang Lebar',
                'badge' => 'Paling dicari',
                'image' => 'stage-blue.jpg',
                'gallery' => ['stage-blue.jpg', 'crowd-orange.jpg', 'stage-yellow.jpg', 'confetti.jpg'],
                'starting_price' => 75000,
                'unit' => 'm²',
                'summary' => 'bentang lebar tanpa tiang tengah · min. order 50 m²',
                'show_price' => 'Rp 75rb / m²',
                'description' => 'Tenda roder rangka aluminium bentang lebar tanpa tiang tengah — cocok untuk konser, pameran/expo, event korporat, wisuda, hingga resepsi pernikahan outdoor. Tersedia opsi standar maupun full dekorasi.',
                'teaser' => 'Tenda roder bentang lebar tanpa tiang tengah untuk konser, pameran, korporat, dan resepsi outdoor.',
                'tags' => ['Roder Standar', 'Roder Full Dekor', 'Atap PVC / Transparan', 'Tanpa Tiang Tengah'],
                'stats' => ['350+ event digelar', 'Mulai Rp 75rb/m²', 'Tangerang, Purwokerto & Sekitar'],
                'specifications' => [
                    ['label' => 'Harga standar', 'value' => 'Rp 75.000 / m²'],
                    ['label' => 'Full dekor', 'value' => 'Rp 100.000 / m²'],
                    ['label' => 'Min. order', 'value' => '50 m²'],
                    ['label' => 'Rangka', 'value' => 'Aluminium bentang lebar'],
                    ['label' => 'Atap', 'value' => 'PVC putih / transparan'],
                    ['label' => 'Waktu pasang', 'value' => '1 — 2 hari'],
                ],
                'price_columns' => ['Tipe & Ukuran', 'Luas', 'Keterangan & Kegunaan'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua ukuran'],
                    ['key' => 'per-meter', 'label' => 'Harga per m²'],
                    ['key' => 'paket-ukuran', 'label' => 'Estimasi Ukuran'],
                ],
                'prices' => [
                    ['label' => 'Tenda Roder Standar (per m²)', 'area' => '1 m²', 'capacity' => 'Atap PVC putih · min. order 50 m²', 'group' => 'per-meter', 'daily' => 75000, 'package' => null, 'unit' => '/m²', 'popular' => true],
                    ['label' => 'Tenda Roder Full Dekor (per m²)', 'area' => '1 m²', 'capacity' => 'Termasuk plafon serut & dekorasi · min. order 50 m²', 'group' => 'per-meter', 'daily' => 100000, 'package' => null, 'unit' => '/m²'],
                    ['label' => 'Roder 10 × 20 m', 'area' => '200 m²', 'capacity' => '± 400 orang · Resepsi, gathering & acara kampus', 'group' => 'paket-ukuran', 'daily' => 15000000, 'package' => null, 'unit' => '/hari'],
                    ['label' => 'Roder 15 × 25 m', 'area' => '375 m²', 'capacity' => '± 750 orang · Pameran & event korporat', 'group' => 'paket-ukuran', 'daily' => 28125000, 'package' => null, 'unit' => '/hari'],
                    ['label' => 'Roder 20 × 30 m', 'area' => '600 m²', 'capacity' => '± 1.200 orang · Konser, expo & wisuda', 'group' => 'paket-ukuran', 'daily' => 45000000, 'package' => null, 'unit' => '/hari'],
                    ['label' => 'Roder Custom / Skala Besar', 'area' => 'Sesuai kebutuhan', 'capacity' => 'Konsultasi bentang & survei lokasi acara', 'group' => 'paket-ukuran', 'daily' => null, 'package' => null, 'unit' => '/hari'],
                ],
                'addons' => [
                    ['name' => 'Flooring', 'note' => 'Alas lantai rata & rapi dalam tenda', 'price' => 50000, 'unit' => 'm²'],
                    ['name' => 'AC Standing 5 PK', 'note' => 'Pendingin ruangan tenda tertutup', 'price' => 700000, 'unit' => 'unit'],
                    ['name' => 'Kipas Blower', 'note' => 'Kipas kabut / misty fan', 'price' => 300000, 'unit' => 'unit'],
                    ['name' => 'Mini Garden', 'note' => 'Dekorasi taman mini depan panggung', 'price' => 250000, 'unit' => 'm'],
                ],
            ],
            [
                'slug' => 'tenda-sarnafil',
                'meta_title' => 'Sewa Tenda Sarnafil / Kerucut 3x3 & 5x5',
                'meta_description' => 'Sewa tenda sarnafil kerucut ukuran 3x3 Rp 350.000 dan 5x5 Rp 700.000 untuk bazar, pameran, booth promosi, dan pos panitia.',
                'name' => 'Tenda Sarnafil / Kerucut',
                'short_name' => 'Tenda Sarnafil',
                'category' => 'tenda',
                'kicker' => 'Tenda — Sarnafil & Booth Bazar',
                'badge' => 'Favorit Bazar',
                'image' => 'crowd-orange.jpg',
                'gallery' => ['crowd-orange.jpg', 'stage-blue.jpg', 'confetti.jpg'],
                'starting_price' => 350000,
                'unit' => 'unit',
                'summary' => 'ukuran 3×3 m & 5×5 m · cocok untuk bazar & pameran',
                'show_price' => 'Rp 350rb / unit',
                'description' => 'Tenda sarnafil (tenda kerucut) dengan rangka aluminium kokoh dan atap kerucut rapi — pilihan utama untuk booth bazar, stand pameran, pos panitia, area registrasi, maupun acara promosi outdoor.',
                'teaser' => 'Tenda kerucut ukuran 3×3 dan 5×5 m untuk booth bazar, pameran, dan stand promosi.',
                'tags' => ['Sarnafil 3×3', 'Sarnafil 5×5', 'Opsi Full Dekor', 'Booth Bazar'],
                'stats' => ['Stok puluhan unit', 'Mulai Rp 350rb/unit', 'Siap pasang cepat'],
                'specifications' => [
                    ['label' => 'Ukuran 3 × 3 m', 'value' => 'Rp 350.000 / unit'],
                    ['label' => 'Ukuran 5 × 5 m', 'value' => 'Rp 700.000 / unit'],
                    ['label' => 'Rangka', 'value' => 'Aluminium'],
                    ['label' => 'Atap', 'value' => 'PVC kerucut putih'],
                    ['label' => 'Kegunaan', 'value' => 'Bazar, expo, pos FOH'],
                    ['label' => 'Waktu pasang', 'value' => '1 — 3 jam'],
                ],
                'price_columns' => ['Ukuran', 'Luas', 'Keterangan & Kegunaan'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua ukuran'],
                    ['key' => 'standar', 'label' => 'Standar'],
                    ['key' => 'dekor', 'label' => 'Full Dekor'],
                ],
                'prices' => [
                    ['label' => 'Tenda Sarnafil 3 × 3 m', 'area' => '9 m²', 'capacity' => 'Booth bazar, registrasi & stand promosi', 'group' => 'standar', 'daily' => 350000, 'package' => null, 'unit' => '/unit', 'popular' => true],
                    ['label' => 'Tenda Sarnafil 5 × 5 m', 'area' => '25 m²', 'capacity' => 'Booth utama, FOH & pos panitia', 'group' => 'standar', 'daily' => 700000, 'package' => null, 'unit' => '/unit'],
                    ['label' => 'Sarnafil 3 × 3 m (Full Dekor)', 'area' => '9 m²', 'capacity' => 'Dilengkapi plafon & tirai dekorasi', 'group' => 'dekor', 'daily' => 750000, 'package' => null, 'unit' => '/unit'],
                    ['label' => 'Sarnafil 5 × 5 m (Full Dekor)', 'area' => '25 m²', 'capacity' => 'Dilengkapi plafon & tirai dekorasi', 'group' => 'dekor', 'daily' => 1000000, 'package' => null, 'unit' => '/unit'],
                ],
                'addons' => [
                    ['name' => 'Kursi Futura Polos', 'note' => 'Kursi tamu standar', 'price' => 8000, 'unit' => 'unit'],
                    ['name' => 'Kipas Blower', 'note' => 'Kipas kabut / misty fan', 'price' => 300000, 'unit' => 'unit'],
                ],
            ],
            [
                'slug' => 'tenda-konvensional',
                'meta_title' => 'Sewa Tenda Konvensional & Dekorasi',
                'meta_description' => 'Sewa tenda konvensional Rp 50.000/m², tenda dekorasi VIP, semi dekorasi, rombe romawi, canopy, plafon, dan tenda transparan.',
                'name' => 'Tenda Konvensional & Dekorasi',
                'short_name' => 'Tenda Konvensional',
                'category' => 'tenda',
                'kicker' => 'Tenda — Konvensional, Dekorasi & VIP',
                'badge' => null,
                'image' => 'heart-hands.jpg',
                'gallery' => ['heart-hands.jpg', 'confetti.jpg', 'stage-blue.jpg'],
                'starting_price' => 50000,
                'unit' => 'm²',
                'summary' => 'konvensional, dekorasi VIP, plafon hingga atap transparan',
                'show_price' => 'Rp 50rb / m²',
                'description' => 'Beragam pilihan tenda konvensional dan tenda dekorasi — mulai dari tenda plafon, rombe romawi, semi dekorasi, dekorasi VIP tertutup, hingga atap transparan untuk acara pernikahan, syukuran, peresmian, dan acara keluarga.',
                'teaser' => 'Tenda konvensional, dekorasi VIP, semi dekorasi, plafon, hingga transparan untuk pernikahan dan acara resmi.',
                'tags' => ['Tenda Konvensional', 'Dekorasi VIP', 'Semi Dekorasi', 'Tenda Transparan'],
                'stats' => ['Pilihan model lengkap', 'Bisa custom warna kain', 'Tangerang, Purwokerto & Sekitar'],
                'specifications' => [
                    ['label' => 'Tenda Konvensional', 'value' => 'Rp 50.000 / m²'],
                    ['label' => 'Dekorasi VIP', 'value' => 'Rp 50.000 / m²'],
                    ['label' => 'Tenda Plafon', 'value' => 'Rp 25.000 / m²'],
                    ['label' => 'Tenda Transparan', 'value' => 'Rp 75.000 / m²'],
                    ['label' => 'Min. order', 'value' => '50 — 100 m²'],
                    ['label' => 'Waktu pasang', 'value' => 'Setengah — 1 hari'],
                ],
                'price_columns' => ['Jenis Tenda', 'Satuan', 'Keterangan'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua jenis'],
                    ['key' => 'standar', 'label' => 'Konvensional & Plafon'],
                    ['key' => 'dekor', 'label' => 'Dekorasi & Transparan'],
                ],
                'prices' => [
                    ['label' => 'Tenda Konvensional', 'area' => 'per m²', 'capacity' => 'Standar acara hajatan, syukuran & event', 'group' => 'standar', 'daily' => 50000, 'package' => null, 'unit' => '/m²', 'popular' => true],
                    ['label' => 'Tenda Plafon', 'area' => 'per m²', 'capacity' => 'Tenda plafon standar · min. order 100 m²', 'group' => 'standar', 'daily' => 25000, 'package' => null, 'unit' => '/m²'],
                    ['label' => 'Tenda Rombe Romawi', 'area' => 'per m²', 'capacity' => 'Rumbai model romawi · min. order 80 m²', 'group' => 'standar', 'daily' => 30000, 'package' => null, 'unit' => '/m²'],
                    ['label' => 'Tenda Semi Dekorasi', 'area' => 'per m²', 'capacity' => 'Kombinasi plafon & rumbai · min. order 60 m²', 'group' => 'dekor', 'daily' => 35000, 'package' => null, 'unit' => '/m²'],
                    ['label' => 'Tenda Canopy Dekorasi', 'area' => 'per m²', 'capacity' => 'Untuk teras & area resepsi · min. order 50 m²', 'group' => 'dekor', 'daily' => 35000, 'package' => null, 'unit' => '/m²'],
                    ['label' => 'Tenda Dekorasi', 'area' => 'per m²', 'capacity' => 'Dekorasi kain plafon & tiang · min. order 50 m²', 'group' => 'dekor', 'daily' => 40000, 'package' => null, 'unit' => '/m²'],
                    ['label' => 'Tenda Dekorasi VIP (Tertutup)', 'area' => 'per m²', 'capacity' => 'Plafon serut penuh & dinding tirai · min. order 50 m²', 'group' => 'dekor', 'daily' => 50000, 'package' => null, 'unit' => '/m²'],
                    ['label' => 'Tenda Transparan', 'area' => 'per m²', 'capacity' => 'Atap bening untuk acara malam · min. order 50 m²', 'group' => 'dekor', 'daily' => 75000, 'package' => null, 'unit' => '/m²'],
                ],
                'addons' => [
                    ['name' => 'Flooring', 'note' => 'Alas lantai rata & rapi', 'price' => 50000, 'unit' => 'm²'],
                    ['name' => 'Kursi Futura + Cover', 'note' => 'Kursi tamu dengan sarung kursi', 'price' => 15000, 'unit' => 'unit'],
                    ['name' => 'Mini Garden', 'note' => 'Dekorasi taman mini', 'price' => 250000, 'unit' => 'm'],
                ],
            ],
            [
                'slug' => 'ac-standing-kipas-blower',
                'meta_title' => 'Sewa AC Standing 5 PK & Kipas Blower',
                'meta_description' => 'Sewa kipas blower Rp 300.000/unit dan AC standing 5 PK Rp 700.000/unit untuk tenda acara, pernikahan, seminar, dan bazar.',
                'name' => 'AC Standing 5 PK & Kipas Blower',
                'short_name' => 'AC & Kipas Blower',
                'category' => 'pendingin',
                'kicker' => 'Pendingin — AC & Misty Fan',
                'badge' => null,
                'image' => 'lights-purple.jpg',
                'gallery' => ['lights-purple.jpg', 'stage-blue.jpg'],
                'starting_price' => 300000,
                'unit' => 'unit',
                'summary' => 'kipas blower Rp 300rb · AC standing 5 PK Rp 700rb',
                'show_price' => 'Rp 300rb / unit',
                'description' => 'Solusi pendingin ruangan untuk acara di dalam maupun luar ruangan: Kipas Blower (Misty Fan) untuk area terbuka/semi-outdoor dan AC Floor Standing 5 PK untuk tenda tertutup dan ruang VIP.',
                'teaser' => 'Kipas blower (misty fan) dan AC floor standing 5 PK menjaga kenyamanan tamu sepanjang acara.',
                'tags' => ['AC Standing 5 PK', 'Kipas Blower', 'Misty Fan', 'Indoor & Outdoor'],
                'stats' => ['Unit terawat & dingin', 'Mulai Rp 300rb/unit', 'Siap antar & pasang'],
                'specifications' => [
                    ['label' => 'Kipas Blower', 'value' => 'Rp 300.000 / unit'],
                    ['label' => 'AC Standing 5 PK', 'value' => 'Rp 700.000 / unit'],
                    ['label' => 'Kapasitas AC', 'value' => '5 PK Floor Standing'],
                    ['label' => 'Kegunaan blower', 'value' => 'Outdoor & semi-outdoor'],
                    ['label' => 'Kegunaan AC', 'value' => 'Tenda tertutup & ruang VIP'],
                    ['label' => 'Waktu pasang', 'value' => '1 — 2 jam'],
                ],
                'price_columns' => ['Unit', 'Tipe', 'Kegunaan'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua unit'],
                ],
                'prices' => [
                    ['label' => 'Kipas Blower / Misty Fan', 'area' => '1 unit', 'capacity' => 'Kipas kabut air untuk area outdoor & semi-outdoor', 'group' => 'all', 'daily' => 300000, 'package' => null, 'unit' => '/unit'],
                    ['label' => 'AC Floor Standing 5 PK', 'area' => '5 PK', 'capacity' => 'Pendingin untuk tenda tertutup, VIP & hall', 'group' => 'all', 'daily' => 700000, 'package' => null, 'unit' => '/unit', 'popular' => true],
                ],
                'addons' => [],
            ],
            [
                'slug' => 'kursi-dan-meja',
                'meta_title' => 'Sewa Kursi Futura, Cover, Meja Bulet & Meja 60x120',
                'meta_description' => 'Sewa kursi futura polos Rp 8.000, cover kursi Rp 15.000, meja bulet Rp 50.000, dan meja ukuran 60x120 cm untuk acara & resepsi.',
                'name' => 'Kursi & Meja Event',
                'short_name' => 'Kursi & Meja',
                'category' => 'kursi-meja',
                'kicker' => 'Perlengkapan — Kursi & Meja',
                'badge' => null,
                'image' => 'crowd-faces.jpg',
                'gallery' => ['crowd-faces.jpg', 'heart-hands.jpg'],
                'starting_price' => 8000,
                'unit' => 'unit',
                'summary' => 'kursi futura, cover, meja bulet & meja 60×120 cm',
                'show_price' => 'Rp 8rb / unit',
                'description' => 'Perlengkapan duduk dan meja acara lengkap: Kursi Futura polos maupun dengan cover rapi, Meja Bulet untuk jamuan dan VIP, serta Meja ukuran 60×120 cm untuk registrasi, prasmanan, maupun booth pameran.',
                'teaser' => 'Kursi futura polos, cover kursi, meja bulet, dan meja ukuran 60×120 cm dalam kondisi bersih dan rapi.',
                'tags' => ['Kursi Futura Polos', 'Cover Kursi', 'Meja Bulet', 'Meja 60×120'],
                'stats' => ['Stok ratusan unit', 'Mulai Rp 8rb/unit', 'Bersih & siap pakai'],
                'specifications' => [
                    ['label' => 'Kursi Futura Polos', 'value' => 'Rp 8.000 / unit'],
                    ['label' => 'Cover Kursi', 'value' => 'Rp 15.000 / unit'],
                    ['label' => 'Meja Bulet', 'value' => 'Rp 50.000 / unit'],
                    ['label' => 'Meja 60 × 120', 'value' => 'Hubungi kami'],
                    ['label' => 'Kondisi', 'value' => 'Bersih & terawat'],
                    ['label' => 'Pengiriman', 'value' => 'Jadwal fleksibel'],
                ],
                'price_columns' => ['Item', 'Ukuran / Tipe', 'Keterangan'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua item'],
                    ['key' => 'kursi', 'label' => 'Kursi'],
                    ['key' => 'meja', 'label' => 'Meja'],
                ],
                'prices' => [
                    ['label' => 'Kursi Futura Polos', 'area' => '1 unit', 'capacity' => 'Kursi tamu standar tanpa sarung', 'group' => 'kursi', 'daily' => 8000, 'package' => null, 'unit' => '/unit', 'popular' => true],
                    ['label' => 'Cover Kursi', 'area' => '1 unit', 'capacity' => 'Sarung cover kursi futura rapi & bersih', 'group' => 'kursi', 'daily' => 15000, 'package' => null, 'unit' => '/unit'],
                    ['label' => 'Meja Bulet', 'area' => '1 unit', 'capacity' => 'Meja bundar untuk jamuan, VIP & resepsi', 'group' => 'meja', 'daily' => 50000, 'package' => null, 'unit' => '/unit'],
                    ['label' => 'Meja Ukuran 60 × 120 cm', 'area' => '60 × 120 cm', 'capacity' => 'Meja registrasi, prasmanan & booth bazar', 'group' => 'meja', 'daily' => null, 'package' => null, 'unit' => '/unit'],
                ],
                'addons' => [],
            ],
            [
                'slug' => 'panggung-flooring-dekor',
                'meta_title' => 'Sewa Panggung, Flooring, Tiang Layar & Mini Garden',
                'meta_description' => 'Sewa panggung Rp 50.000/m², flooring Rp 50.000/m², tiang layar Rp 175.000, dan mini garden Rp 250.000/m untuk event & resepsi.',
                'name' => 'Panggung, Flooring, Tiang Layar & Mini Garden',
                'short_name' => 'Panggung & Dekor',
                'category' => 'panggung-dekor',
                'kicker' => 'Stage & Dekor — Panggung, Flooring & Taman',
                'badge' => null,
                'image' => 'stage-yellow.jpg',
                'gallery' => ['stage-yellow.jpg', 'stage-burst.jpg', 'stage-blue.jpg'],
                'starting_price' => 50000,
                'unit' => 'm²',
                'summary' => 'panggung, flooring, tiang layar & mini garden',
                'show_price' => 'Rp 50rb / m²',
                'description' => 'Pelengkap area utama acara: Panggung kokoh sesuai ukuran, Flooring agar lantai tenda rata dan nyaman dipijak, Tiang Layar untuk kebutuhan visual/backdrop, serta Mini Garden untuk mempercantik depan panggung atau pelaminan.',
                'teaser' => 'Panggung, flooring, tiang layar, dan mini garden untuk melengkapi tampilan area utama acara.',
                'tags' => ['Panggung', 'Flooring', 'Tiang Layar', 'Mini Garden'],
                'stats' => ['Custom ukuran', 'Mulai Rp 50rb/m²', 'Dipasang kru sendiri'],
                'specifications' => [
                    ['label' => 'Panggung', 'value' => 'Rp 50.000 / m²'],
                    ['label' => 'Flooring', 'value' => 'Rp 50.000 / m²'],
                    ['label' => 'Tiang Layar', 'value' => 'Rp 175.000 / unit'],
                    ['label' => 'Mini Garden', 'value' => 'Rp 250.000 / m'],
                    ['label' => 'Finishing', 'value' => 'Rapi & kokoh'],
                    ['label' => 'Waktu pasang', 'value' => 'Setengah — 1 hari'],
                ],
                'price_columns' => ['Item', 'Satuan', 'Keterangan'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua item'],
                    ['key' => 'struktur', 'label' => 'Panggung & Flooring'],
                    ['key' => 'dekor', 'label' => 'Tiang Layar & Mini Garden'],
                ],
                'prices' => [
                    ['label' => 'Panggung', 'area' => 'per m²', 'capacity' => 'Rangka panggung kokoh & rapi sesuai ukuran acara', 'group' => 'struktur', 'daily' => 50000, 'package' => null, 'unit' => '/m²', 'popular' => true],
                    ['label' => 'Flooring', 'area' => 'per m²', 'capacity' => 'Alas lantai rata untuk area dalam tenda', 'group' => 'struktur', 'daily' => 50000, 'package' => null, 'unit' => '/m²'],
                    ['label' => 'Tiang Layar', 'area' => '1 unit', 'capacity' => 'Rangka tiang penyangga layar / backdrop', 'group' => 'dekor', 'daily' => 175000, 'package' => null, 'unit' => '/unit'],
                    ['label' => 'Mini Garden', 'area' => 'per meter', 'capacity' => 'Dekorasi taman mini depan panggung / pelaminan', 'group' => 'dekor', 'daily' => 250000, 'package' => null, 'unit' => '/m'],
                ],
                'addons' => [],
            ],
            [
                'slug' => 'genset-power',
                'meta_title' => 'Sewa Genset Silent untuk Event',
                'meta_description' => 'Sewa genset silent untuk kebutuhan listrik tenda, AC standing, kipas blower, lighting, dan panggung acara.',
                'name' => 'Genset',
                'short_name' => 'Genset',
                'category' => 'genset',
                'kicker' => 'Power — Genset Silent',
                'badge' => null,
                'image' => 'stage-burst.jpg',
                'gallery' => ['stage-burst.jpg', 'crowd-orange.jpg'],
                'starting_price' => null,
                'unit' => 'unit',
                'summary' => 'suplai listrik tenda, AC & panggung · harga menyesuaikan kapasitas',
                'show_price' => 'Hubungi kami',
                'description' => 'Penyewaan genset silent untuk memastikan suplai listrik tenda, AC standing 5 PK, kipas blower, pencahayaan, dan perlengkapan panggung berjalan lancar tanpa kendala daya.',
                'teaser' => 'Genset silent berbagai kapasitas untuk suplai listrik tenda, AC, dan perlengkapan acara.',
                'tags' => ['Genset Silent', 'Panel & Kabel', 'Operator Standby', 'Berbagai Kapasitas'],
                'stats' => ['Kapasitas fleksibel', 'Harga by request', 'Operator standby'],
                'specifications' => [
                    ['label' => 'Tipe', 'value' => 'Silent / canopy'],
                    ['label' => 'Kegunaan', 'value' => 'Tenda, AC, sound & stage'],
                    ['label' => 'Kelengkapan', 'value' => 'Kabel & panel'],
                    ['label' => 'Operator', 'value' => 'Standby selama acara'],
                    ['label' => 'Harga', 'value' => 'Sesuai kapasitas (kVA)'],
                    ['label' => 'Waktu pasang', 'value' => '2 — 3 jam'],
                ],
                'price_columns' => ['Kapasitas', 'Estimasi Daya', 'Keterangan'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua kapasitas'],
                ],
                'prices' => [
                    ['label' => 'Genset Kapasitas Menengah', 'area' => '40 — 100 kVA', 'capacity' => 'Suplai listrik tenda, beberapa unit AC & lighting', 'group' => 'all', 'daily' => null, 'package' => null, 'unit' => '/hari', 'popular' => true],
                    ['label' => 'Genset Kapasitas Besar', 'area' => '150 — 500 kVA', 'capacity' => 'Event skala besar, pameran & produksi panggung penuh', 'group' => 'all', 'daily' => null, 'package' => null, 'unit' => '/hari'],
                ],
                'addons' => [],
            ],
        ];

        $keptServiceIds = [];

        foreach ($services as $index => $serviceData) {
            $gallery = array_map(
                fn (string $filename): string => $this->copyImage($filename),
                $serviceData['gallery'],
            );

            $service = Service::query()->updateOrCreate(
                ['slug' => $serviceData['slug']],
                [
                    'service_category_id' => $categoryModels[$serviceData['category']]->id,
                    'name' => $serviceData['name'],
                    'short_name' => $serviceData['short_name'],
                    'kicker' => $serviceData['kicker'],
                    'badge' => $serviceData['badge'],
                    'image' => $this->copyImage($serviceData['image']),
                    'image_alt' => 'Sewa '.$serviceData['name'].' — Pratama Jaya Tenda',
                    'gallery' => $gallery,
                    'starting_price' => $serviceData['starting_price'],
                    'unit' => $serviceData['unit'],
                    'show_price' => $serviceData['show_price'],
                    'summary' => $serviceData['summary'],
                    'teaser' => $serviceData['teaser'],
                    'description' => $serviceData['description'],
                    'tags' => $serviceData['tags'],
                    'stats' => $serviceData['stats'],
                    'specifications' => $serviceData['specifications'],
                    'price_columns' => $serviceData['price_columns'],
                    'price_filters' => $serviceData['price_filters'],
                    'addons' => $serviceData['addons'],
                    'is_featured' => $serviceData['badge'] !== null,
                    'is_active' => true,
                    'sort_order' => $index,
                    'meta_title' => $serviceData['meta_title'],
                    'meta_description' => $serviceData['meta_description'],
                ],
            );

            $keptServiceIds[] = $service->id;
            $keptPriceLabels = [];

            foreach ($serviceData['prices'] as $priceIndex => $priceData) {
                $keptPriceLabels[] = $priceData['label'];

                PriceItem::query()->updateOrCreate(
                    [
                        'service_id' => $service->id,
                        'label' => $priceData['label'],
                    ],
                    [
                        'area' => $priceData['area'],
                        'capacity' => $priceData['capacity'],
                        'group' => $priceData['group'],
                        'price' => $priceData['daily'],
                        'package_price' => $priceData['package'],
                        'unit' => $priceData['unit'] ?? '/hari',
                        'price_note' => null,
                        'is_popular' => (bool) ($priceData['popular'] ?? false),
                        'is_negotiable' => $priceData['daily'] === null,
                        'sort_order' => $priceIndex,
                    ],
                );
            }

            PriceItem::query()
                ->where('service_id', $service->id)
                ->whereNotIn('label', $keptPriceLabels)
                ->delete();
        }

        Service::query()->whereNotIn('id', $keptServiceIds)->delete();
        ServiceCategory::query()->whereNotIn('id', collect($categoryModels)->pluck('id'))->delete();
    }

    /**
     * Seed the ten coverage map locations across the Tangerang and Purwokerto hubs.
     */
    private function seedCoverageLocations(): void
    {
        $locations = [
            ['name' => 'Tangerang', 'zone' => 'tangerang', 'is_hub' => true, 'pin_x' => 239.5, 'pin_y' => 213.5, 'label_position' => 'above'],
            ['name' => 'Tangerang Selatan', 'zone' => 'tangerang', 'is_hub' => false, 'pin_x' => 252.5, 'pin_y' => 252.5, 'label_position' => 'below'],
            ['name' => 'Kab. Tangerang', 'zone' => 'tangerang', 'is_hub' => false, 'pin_x' => 200.5, 'pin_y' => 239.5, 'label_position' => 'left'],
            ['name' => 'Serang & Cilegon', 'zone' => 'tangerang', 'is_hub' => false, 'pin_x' => 174.5, 'pin_y' => 200.5, 'label_position' => 'above'],
            ['name' => 'Jakarta & Sekitar', 'zone' => 'tangerang', 'is_hub' => false, 'pin_x' => 291.5, 'pin_y' => 200.5, 'label_position' => 'right'],
            ['name' => 'Purwokerto', 'zone' => 'purwokerto', 'is_hub' => true, 'pin_x' => 577.5, 'pin_y' => 330.5, 'label_position' => 'above'],
            ['name' => 'Banyumas', 'zone' => 'purwokerto', 'is_hub' => false, 'pin_x' => 577.5, 'pin_y' => 369.5, 'label_position' => 'below'],
            ['name' => 'Purbalingga', 'zone' => 'purwokerto', 'is_hub' => false, 'pin_x' => 603.5, 'pin_y' => 317.5, 'label_position' => 'right'],
            ['name' => 'Cilacap', 'zone' => 'purwokerto', 'is_hub' => false, 'pin_x' => 538.5, 'pin_y' => 369.5, 'label_position' => 'left'],
            ['name' => 'Kebumen', 'zone' => 'purwokerto', 'is_hub' => false, 'pin_x' => 629.5, 'pin_y' => 369.5, 'label_position' => 'right'],
        ];

        foreach ($locations as $index => $location) {
            CoverageLocation::query()->updateOrCreate(
                [
                    'name' => $location['name'],
                    'zone' => $location['zone'],
                ],
                [
                    'is_hub' => $location['is_hub'],
                    'pin_x' => $location['pin_x'],
                    'pin_y' => $location['pin_y'],
                    'label_position' => $location['label_position'],
                    'is_active' => true,
                    'sort_order' => $index,
                ],
            );
        }
    }

    /**
     * Copy an image from public/images to the public storage disk under uploads/.
     */
    private function copyImage(string $filename): string
    {
        $targetPath = 'uploads/'.$filename;

        if (! isset($this->copiedImages[$filename])) {
            $sourcePath = public_path('images/'.$filename);

            if (is_file($sourcePath)) {
                $contents = file_get_contents($sourcePath);

                if ($contents !== false) {
                    Storage::disk('public')->put($targetPath, $contents);
                }
            }

            $this->copiedImages[$filename] = true;
        }

        return $targetPath;
    }
}
