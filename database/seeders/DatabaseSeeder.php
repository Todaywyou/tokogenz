<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminConfig = config('tokogenz.admin');

        User::query()->updateOrCreate(
            ['email' => $adminConfig['email']],
            [
                'name' => $adminConfig['name'],
                'password' => Hash::make($adminConfig['password']),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        WebsiteSetting::query()->firstOrCreate([], WebsiteSetting::defaultAttributes());

        $serviceCategories = [
            [
                'name' => 'Jasa SEB',
                'slug' => 'jasa-seb',
                'type' => Category::TYPE_SERVICE,
                'description' => 'Instalasi, konfigurasi, troubleshooting, dan pendampingan Safe Exam Browser (SEB) untuk ujian online maupun asesmen kampus.',
                'icon' => 'shield-check',
                'sort_order' => 1,
            ],
            [
                'name' => 'Jasa Desain',
                'slug' => 'jasa-desain',
                'type' => Category::TYPE_SERVICE,
                'description' => 'Desain poster, feed Instagram, pitch deck, UI/UX mockup, logo branding, hingga konten visual aesthetic Gen Z.',
                'icon' => 'palette',
                'sort_order' => 2,
            ],
            [
                'name' => 'Jasa Laporan',
                'slug' => 'jasa-laporan',
                'type' => Category::TYPE_SERVICE,
                'description' => 'Perapihan layout, formatting Word/LaTeX, daftar isi otomatis, penyusunan laporan praktikum, magang, dan makalah profesional.',
                'icon' => 'file-text',
                'sort_order' => 3,
            ],
            [
                'name' => 'Jasa Custom',
                'slug' => 'jasa-custom',
                'type' => Category::TYPE_SERVICE,
                'description' => 'Kebutuhan digital khusus: landing page ringan, automasi spreadsheet, editing video pendek, dan konsultasi project custom.',
                'icon' => 'sparkles',
                'sort_order' => 4,
            ],
        ];

        $categoryMap = [];
        foreach ($serviceCategories as $cat) {
            $categoryMap[$cat['slug']] = Category::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                $cat + ['is_active' => true]
            );
        }

        $productCategories = [
            [
                'name' => 'Aksesoris Tech',
                'slug' => 'aksesoris-tech',
                'type' => Category::TYPE_PRODUCT,
                'description' => 'Deskmat aesthetic, stand laptop aluminium, cable organizer, dan perlengkapan meja kerja modern.',
                'icon' => 'cpu',
                'sort_order' => 1,
            ],
            [
                'name' => 'Peripherals & Audio',
                'slug' => 'peripherals-audio',
                'type' => Category::TYPE_PRODUCT,
                'description' => 'Keyboard mechanical wireless, mouse ergonomis, TWS low-latency, dan perlengkapan audio kreatif.',
                'icon' => 'headphones',
                'sort_order' => 2,
            ],
            [
                'name' => 'Produk Digital',
                'slug' => 'produk-digital',
                'type' => Category::TYPE_PRODUCT,
                'description' => 'Template Notion produktif, preset Lightroom, UI kit Figma, dan bundle aset kreatif siap pakai.',
                'icon' => 'layers',
                'sort_order' => 3,
            ],
            [
                'name' => 'Lifestyle & Merch',
                'slug' => 'lifestyle-merch',
                'type' => Category::TYPE_PRODUCT,
                'description' => 'Tumbler matte, totebag techwear, sticker pack hologram, dan merchandise eksklusif Gen Z.',
                'icon' => 'shopping-bag',
                'sort_order' => 4,
            ],
        ];

        foreach ($productCategories as $cat) {
            $categoryMap[$cat['slug']] = Category::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                $cat + ['is_active' => true]
            );
        }

        $services = [
            [
                'category' => 'jasa-seb',
                'name' => 'Setup & Troubleshoot Safe Exam Browser (SEB)',
                'slug' => 'setup-troubleshoot-seb',
                'thumbnail' => '/images/demo/service-seb.svg',
                'short_description' => 'Instalasi, konfigurasi file .seb, perbaikan error VM/webcam/audio, dan uji coba sebelum ujian dimulai.',
                'description' => "Layanan lengkap untuk memastikan Safe Exam Browser berjalan mulus di Windows maupun macOS sebelum hari ujian.\n\nCakupan layanan:\n- Instalasi versi SEB sesuai ketentuan penyelenggara\n- Konfigurasi file .seb & pengecekan kompatibilitas sistem\n- Solusi error Virtual Machine, background apps, kamera, dan mikrofon\n- Panduan remote cepat & ramah via WhatsApp / AnyDesk",
                'price' => 35000,
                'price_label' => 'Mulai dari',
                'additional_info' => "Estimasi pengerjaan: 15-45 menit\nSupport: Windows 10/11 & macOS\nGaransi cek ulang hingga siap ujian",
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category' => 'jasa-seb',
                'name' => 'Pendampingan Teknis Ujian & Optimasi Laptop SEB',
                'slug' => 'pendampingan-teknis-seb',
                'thumbnail' => '/images/demo/service-seb-pro.svg',
                'short_description' => 'Pengecekan performa laptop, pembersihan service konflik, dan standby teknis selama sesi tes online.',
                'description' => "Cocok untuk ujian seleksi, sertifikasi, atau UAS berbasis SEB agar terhindar dari kendala mendadak.\n\nYang kamu dapatkan:\n- Audit aplikasi pemicu blokir SEB\n- Optimasi jaringan & browser fallback\n- Sesi simulasi login sebelum hari-H",
                'price' => 65000,
                'price_label' => 'Mulai dari',
                'additional_info' => "Booking minimal H-1 sebelum jadwal ujian\nKonsultasi gratis sebelum order",
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'category' => 'jasa-desain',
                'name' => 'Desain Social Media & Poster Gen Z Aesthetic',
                'slug' => 'desain-social-media-poster',
                'thumbnail' => '/images/demo/service-design.svg',
                'short_description' => 'Feed Instagram, poster event kampus, thumbnail YouTube, dan visual promosi dengan gaya modern kekinian.',
                'description' => "Bikin brand, acara, atau akunmu tampil stand-out dengan visual tipografi tajam dan palet warna modern.\n\nTermasuk dalam paket:\n- Konsep visual sesuai brief & target audiens\n- File siap upload (PNG/JPG HD) + source file (Figma/PSD/Canva)\n- Maksimal 2x revisi minor agar hasil pas",
                'price' => 50000,
                'price_label' => 'Mulai dari',
                'additional_info' => "Durasi pengerjaan: 1-2 hari kerja\nTersedia layanan ekspres 24 jam",
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category' => 'jasa-desain',
                'name' => 'Desain Pitch Deck & Presentasi Interaktif',
                'slug' => 'desain-pitch-deck-presentasi',
                'thumbnail' => '/images/demo/service-deck.svg',
                'short_description' => 'Slide presentasi lomba, tugas akhir, atau pitching bisnis dengan layout clean, infografis, dan animasi rapi.',
                'description' => "Ubah materi mentah menjadi deck presentasi kelas profesional yang enak dibaca audiens dan juri.\n\nFasilitas:\n- Desain custom per slide (bukan template pasaran)\n- Ikonografi, chart visual, dan hierarki informasi yang kuat\n- Format PPTX / Google Slides / Figma Slides / PDF",
                'price' => 85000,
                'price_label' => 'Mulai dari',
                'additional_info' => "Paket mulai 10 slide\nGratis revisi layout & warna",
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'category' => 'jasa-laporan',
                'name' => 'Formatting & Layouting Laporan Profesional',
                'slug' => 'formatting-layouting-laporan',
                'thumbnail' => '/images/demo/service-report.svg',
                'short_description' => 'Rapikan margin, heading otomatis, daftar isi/gambar/tabel, penomoran halaman romawi-angka, dan sitasi Mendeley/Zotero.',
                'description' => "Hemat waktu berjam-jam melawan formatting Word yang berantakan. Kami rapikan laporan magang, PKL, praktikum, hingga skripsi sesuai pedoman institusi.\n\nDetail pengerjaan:\n- Pengaturan margin, spasi, dan gaya bab konsisten\n- Daftar isi, daftar tabel, dan daftar gambar otomatis\n- Penomoran halaman berbeda tiap section\n- Cek kerapihan tabel dan gambar",
                'price' => 45000,
                'price_label' => 'Mulai dari',
                'additional_info' => "Hasil dalam format .DOCX & .PDF\nPrivasi dokumen terjamin 100%",
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category' => 'jasa-laporan',
                'name' => 'Penyusunan & Visualisasi Data Laporan',
                'slug' => 'penyusunan-visualisasi-laporan',
                'thumbnail' => '/images/demo/service-data.svg',
                'short_description' => 'Olah data spreadsheet, grafik ringkas, dan rangkuman eksekutif menjadi laporan yang siap dipresentasikan.',
                'description' => "Membantu merangkum data mentah menjadi insight yang jelas dengan tabel ringkas, chart modern, dan struktur laporan sistematis.\n\nCocok untuk laporan kegiatan organisasi, evaluasi project, maupun laporan bulanan UMKM.",
                'price' => 110000,
                'price_label' => 'Mulai dari',
                'additional_info' => "Estimasi pengerjaan 2-3 hari\nBisa request template laporan khusus",
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'category' => 'jasa-custom',
                'name' => 'Pembuatan Website Portfolio & Landing Page',
                'slug' => 'website-portfolio-landing-page',
                'thumbnail' => '/images/demo/service-custom.svg',
                'short_description' => 'Website personal branding, link-in-bio eksklusif, atau landing page produk modern yang mobile-friendly dan cepat.',
                'description' => "Tampilkan profil atau produkmu secara profesional dengan website custom berdesain modern dan responsif.\n\nSpesifikasi:\n- Desain custom dark/light mode\n- Responsif di HP, tablet, dan desktop\n- Integrasi tombol WhatsApp & media sosial\n- Panduan deploy hingga online",
                'price' => 250000,
                'price_label' => 'Mulai dari',
                'additional_info' => "Estimasi 3-7 hari kerja\nBisa request fitur tambahan sesuai kebutuhan",
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category' => 'jasa-custom',
                'name' => 'Automasi Excel / Google Sheets & Script Custom',
                'slug' => 'automasi-spreadsheet-custom',
                'thumbnail' => '/images/demo/service-automation.svg',
                'short_description' => 'Dashboard keuangan otomatis, rekap absensi, generator invoice, hingga formula kompleks sesuai alur kerjamu.',
                'description' => 'Kerjaan berulang bikin capek? Kami buatkan template Google Sheets atau Excel otomatis lengkap dengan formula dinamis dan dashboard visual.',
                'price' => 125000,
                'price_label' => 'Mulai dari',
                'additional_info' => "Termasuk video singkat cara pemakaian\nStatus antrean terbuka",
                'is_featured' => false,
                'is_available' => true,
            ],
        ];

        foreach ($services as $item) {
            $category = $categoryMap[$item['category']];
            unset($item['category']);
            Service::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item + ['category_id' => $category->id]
            );
        }

        $products = [
            [
                'category' => 'peripherals-audio',
                'name' => 'GenZ Aura75 Mechanical Keyboard Wireless',
                'slug' => 'genz-aura75-mechanical-keyboard',
                'price' => 549000,
                'short_description' => 'Keyboard mechanical 75% tri-mode wireless dengan gasket mount, RGB per-key, dan switch creamy linear.',
                'description' => "Keyboard mechanical compact 75% yang dirancang untuk setup meja kerja modern. Mengusung gasket mount structure sehingga suara ketikan terasa creamy dan empuk.\n\nMendukung koneksi Bluetooth 5.1, 2.4GHz dongle, dan kabel USB-C detachable untuk berpindah perangkat secara instan.",
                'specifications' => "Layout: 75% (82 Tombol + Rotary Knob)\nKoneksi: Tri-Mode (Bluetooth 5.1 / 2.4GHz / USB-C)\nSwitch: Linear Creamy Factory Lubed (Hot-Swappable 5-Pin)\nBaterai: 4000mAh Rechargeable\nKompatibilitas: Windows, macOS, Android, iOS",
                'additional_info' => 'Dalam box: Keyboard, kabel USB-C braided, keycap & switch puller, 2 switch cadangan.',
                'shopee_url' => 'https://shopee.co.id/search?keyword=mechanical+keyboard+75+wireless',
                'is_featured' => true,
                'is_available' => true,
                'images' => ['/images/demo/product-keyboard.svg', '/images/demo/product-deskmat.svg'],
            ],
            [
                'category' => 'aksesoris-tech',
                'name' => 'Nebula Neon Deskmat XL Waterproof 90x40cm',
                'slug' => 'nebula-neon-deskmat-xl',
                'price' => 119000,
                'short_description' => 'Deskmat ukuran ekstra luas 90x40cm dengan motif gradasi electric purple & navy, permukaan micro-weave anti air.',
                'description' => "Upgrade tampilan desk setup kamu dalam hitungan detik dengan Nebula Neon Deskmat XL. Permukaan micro-weave halus memberikan tracking mouse yang presisi untuk kerja maupun gaming.\n\nBagian tepi dijahit rapi (anti-fray stitched edges) dengan alas karet anti-slip.",
                'specifications' => "Ukuran: 900 x 400 x 4 mm\nMaterial Atas: Micro-Weave Speed Cloth (Water-Resistant)\nAlas: Natural Anti-Slip Rubber\nJahitan Tepi: Precision Stitched Edge",
                'additional_info' => 'Mudah dibersihkan cukup dengan lap lembap.',
                'shopee_url' => 'https://shopee.co.id/search?keyword=deskmat+90x40+aesthetic',
                'is_featured' => true,
                'is_available' => true,
                'images' => ['/images/demo/product-deskmat.svg', '/images/demo/product-stand.svg'],
            ],
            [
                'category' => 'aksesoris-tech',
                'name' => 'AeroLift Aluminium Laptop Stand Foldable',
                'slug' => 'aerolift-aluminium-laptop-stand',
                'price' => 165000,
                'short_description' => 'Stand laptop berbahan full aluminium alloy kokoh, 6 tingkat sudut ergonomis, lengkap dengan pouch bawaan.',
                'description' => 'Jaga postur leher dan sirkulasi udara laptop tetap dingin saat bekerja di kafe atau kampus. Desain lipat ultra-tipis muat langsung ke dalam sleeve laptop.',
                'specifications' => "Material: Anodized Aluminium Alloy + Silicone Pad\nSudut Kemiringan: 6 Level Adjustable\nKompatibilitas: Laptop & Tablet 10 - 17 inci\nBerat: 260 gram",
                'additional_info' => 'Termasuk velvet pouch eksklusif untuk mobilitas.',
                'shopee_url' => 'https://shopee.co.id/search?keyword=stand+laptop+aluminium+lipat',
                'is_featured' => false,
                'is_available' => true,
                'images' => ['/images/demo/product-stand.svg'],
            ],
            [
                'category' => 'peripherals-audio',
                'name' => 'PulseBuds Pro ANC Low-Latency TWS',
                'slug' => 'pulsebuds-pro-anc-tws',
                'price' => 289000,
                'short_description' => 'Earbuds TWS dengan Active Noise Cancelling, mode game 45ms low-latency, dan total baterai hingga 32 jam.',
                'description' => 'Fokus nugas, meeting online, atau dengerin playlist favorit tanpa gangguan bising sekitar. Hadir dengan casing matte obsidian yang compact dan dukungan fast charging USB-C.',
                'specifications' => "Driver: 10mm Dynamic Deep Bass\nBluetooth: Versi 5.3\nFitur: Hybrid ANC & Transparency Mode\nKetahanan Air: IPX5 Sweatproof\nDaya Tahan: 7 Jam + 25 Jam Charging Case",
                'additional_info' => 'Garansi toko 3 bulan tukar unit baru.',
                'shopee_url' => 'https://shopee.co.id/search?keyword=tws+anc+low+latency',
                'is_featured' => true,
                'is_available' => true,
                'images' => ['/images/demo/product-tws.svg'],
            ],
            [
                'category' => 'produk-digital',
                'name' => 'Notion Second Brain Student & Creator OS',
                'slug' => 'notion-second-brain-creator-os',
                'price' => 49000,
                'short_description' => 'Template Notion all-in-one untuk jadwal kuliah, manajemen project freelance, finance tracker, dan konten sosmed.',
                'description' => "Atur seluruh aktivitas akademik, kerjaan freelance, hingga target tabungan dalam satu dashboard Notion yang clean dan siap pakai.\n\nCukup duplikat link setelah checkout di Shopee dan ikuti panduan setup 5 menit.",
                'specifications' => "Platform: Notion (Gratis & Pro)\nModul: Task Manager, Habit Tracker, Finance, Content Calendar, Notes\nBonus: 40+ Custom Minimalist Icons",
                'additional_info' => 'Akses seumur hidup + update gratis.',
                'shopee_url' => 'https://shopee.co.id/search?keyword=template+notion+productivity',
                'is_featured' => true,
                'is_available' => true,
                'images' => ['/images/demo/product-notion.svg'],
            ],
            [
                'category' => 'produk-digital',
                'name' => 'GenZ Cyber Glow LUTs & Lightroom Preset Pack',
                'slug' => 'genz-cyber-glow-preset-pack',
                'price' => 39000,
                'short_description' => '25 preset Lightroom DNG & XMP bernuansa moody navy, neon violet, dan clean editorial untuk foto & reels.',
                'description' => 'Ubah foto biasa jadi estetik dalam sekali klik. Cocok untuk foto street night, desk setup, kafe, dan konten kreatif Instagram/TikTok.',
                'specifications' => "Jumlah: 25 Preset (.DNG Mobile & .XMP Desktop)\nKompatibilitas: Lightroom Mobile (iOS/Android) & Classic",
                'additional_info' => 'Disertai PDF panduan import preset langkah demi langkah.',
                'shopee_url' => 'https://shopee.co.id/search?keyword=preset+lightroom+aesthetic',
                'is_featured' => false,
                'is_available' => true,
                'images' => ['/images/demo/product-preset.svg'],
            ],
            [
                'category' => 'lifestyle-merch',
                'name' => 'TokoGenZ Matte Insulated Tumbler 500ml',
                'slug' => 'tokogenz-matte-tumbler-500ml',
                'price' => 135000,
                'short_description' => 'Tumbler stainless SUS304 double-wall anti bocor, tahan dingin 18 jam dan panas 12 jam dengan finishing matte.',
                'description' => 'Teman setia begadang ngerjain deadline atau ngampus seharian. Finishing powder-coated matte anti gores dan nyaman digenggam.',
                'specifications' => "Kapasitas: 500 ml\nMaterial: Stainless Steel 304 Food Grade\nIsolasi: Double-Wall Vacuum\nTutup: Leak-Proof Silicone Seal",
                'additional_info' => 'Gratis stiker pack hologram TokoGenZ edisi terbatas.',
                'shopee_url' => 'https://shopee.co.id/search?keyword=tumbler+stainless+matte+500ml',
                'is_featured' => false,
                'is_available' => true,
                'images' => ['/images/demo/product-tumbler.svg'],
            ],
            [
                'category' => 'peripherals-audio',
                'name' => 'Vortex Mini RGB Streamer Microphone USB-C',
                'slug' => 'vortex-mini-rgb-microphone',
                'price' => 320000,
                'short_description' => 'Mikrofon kondensor USB-C plug-and-play dengan tombol tap-to-mute dan suara jernih untuk voiceover & meeting.',
                'description' => 'Sedang dalam proses restock batch terbaru di Shopee Official Store TokoGenZ.',
                'specifications' => "Polar Pattern: Cardioid\nKoneksi: USB-C to USB-A/C\nSampling Rate: 24-bit / 48kHz",
                'additional_info' => 'Batch baru segera hadir minggu depan.',
                'shopee_url' => null,
                'is_featured' => false,
                'is_available' => false,
                'images' => ['/images/demo/product-mic.svg'],
            ],
        ];

        foreach ($products as $item) {
            $category = $categoryMap[$item['category']];
            $images = $item['images'];
            unset($item['category'], $item['images']);

            $product = Product::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item + ['category_id' => $category->id]
            );

            if ($product->images()->count() === 0) {
                foreach ($images as $index => $imagePath) {
                    ProductImage::query()->create([
                        'product_id' => $product->id,
                        'image_path' => $imagePath,
                        'is_primary' => $index === 0,
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        }

        $testimonials = [
            [
                'customer_name' => 'Raka Pratama',
                'customer_role' => 'Mahasiswa Teknik Informatika',
                'rating' => 5,
                'service_or_product' => 'Jasa SEB',
                'content' => 'Awalnya panik SEB error kamera nggak kedetect H-2 jam ujian. Admin TokoGenZ gercep banget remote dan beres dalam 20 menit. Ujian lancar total!',
                'sort_order' => 1,
            ],
            [
                'customer_name' => 'Nadia Kusuma',
                'customer_role' => 'Founder Brand Skincare Lokal',
                'rating' => 5,
                'service_or_product' => 'Jasa Desain',
                'content' => 'Desain feed dan poster promonya beneran dapet vibe Gen Z yang clean tapi tetap elegan. Revisi cepet dan file Figma-nya rapi banget.',
                'sort_order' => 2,
            ],
            [
                'customer_name' => 'Dimas Wijaya',
                'customer_role' => 'Mahasiswa Manajemen',
                'rating' => 5,
                'service_or_product' => 'Jasa Laporan',
                'content' => 'Laporan magang 70 halaman yang tadinya berantakan langsung rapi dengan daftar isi otomatis dan sitasi Mendeley sesuai panduan kampus.',
                'sort_order' => 3,
            ],
            [
                'customer_name' => 'Alyssa Putri',
                'customer_role' => 'UI Designer & Content Creator',
                'rating' => 5,
                'service_or_product' => 'Nebula Neon Deskmat & Keyboard Aura75',
                'content' => 'Katalog barangnya terkurasi banget, tinggal klik Beli Sekarang langsung masuk ke Shopee produknya. Deskmat dan keyboard-nya bikin desk setup makin niat!',
                'sort_order' => 4,
            ],
        ];

        if (Testimonial::query()->count() === 0) {
            foreach ($testimonials as $testimonial) {
                Testimonial::query()->create($testimonial + ['is_active' => true]);
            }
        }
    }
}
