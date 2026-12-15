<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Talent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('campaign_talent')->delete();
        Talent::query()->delete();
        Campaign::query()->delete();

        $talents = [
            [
                'id_talent' => 'TLN-001',
                'nama_talent' => 'Aira',
                'kategori' => 'Model Tailored & Editorial',
                'foto' => 'assets/images/zara.jpg',
                'kontak' => 'aira@miamia.id',
                'deskripsi' => 'Model perempuan dengan gaya modern minimalis yang kuat untuk setelan blazer dan busana tailored.',
            ],
            [
                'id_talent' => 'TLN-002',
                'nama_talent' => 'Naya',
                'kategori' => 'Model Denim & Street Editorial',
                'foto' => 'assets/images/denim.jpg',
                'kontak' => 'naya@miamia.id',
                'deskripsi' => 'Model editorial dengan pose dinamis dan ekspresif untuk kampanye denim modern dan konseptual.',
            ],
            [
                'id_talent' => 'TLN-003',
                'nama_talent' => 'Lestari',
                'kategori' => 'Model Coquette & Muse Editorial',
                'foto' => 'assets/images/blueberry.jpg',
                'kontak' => 'lestari@miamia.id',
                'deskripsi' => 'Model berkarakter lembut, feminin, dan dreamy untuk koleksi gaun ruffle dan tema winter muse.',
            ],
            [
                'id_talent' => 'TLN-004',
                'nama_talent' => 'Kirana',
                'kategori' => 'Model Contemporary & Slipwear',
                'foto' => 'assets/images/aritzia.jpg',
                'kontak' => 'kirana@miamia.id',
                'deskripsi' => 'Model perempuan dengan pembawaan effortless chic untuk koleksi slip dress dan sepatu kasual-formal.',
            ],
            [
                'id_talent' => 'TLN-005',
                'nama_talent' => 'Mira',
                'kategori' => 'Model Haute Couture & Beauty',
                'foto' => 'assets/images/dior.jpg',
                'kontak' => 'mira@miamia.id',
                'deskripsi' => 'Model close-up editorial berkarakter anggun dan artistik untuk busana lipit mewah serta aksesori bros.',
            ],
            [
                'id_talent' => 'TLN-006',
                'nama_talent' => 'Salma',
                'kategori' => 'Model Parisian Classic & Outerwear',
                'foto' => 'assets/images/maison.jpg',
                'kontak' => 'salma@miamia.id',
                'deskripsi' => 'Model berpenampilan sophisticated untuk padu padan coat, knitwear, dan tas kulit klasik.',
            ],
            [
                'id_talent' => 'TLN-007',
                'nama_talent' => 'Raisa',
                'kategori' => 'Model Avant-Garde & Aksesori',
                'foto' => 'assets/images/ganni.jpg',
                'kontak' => 'raisa@miamia.id',
                'deskripsi' => 'Model editorial dengan pose artistik dan unik untuk menonjolkan produk tas dan sepatu kulit.',
            ],
            [
                'id_talent' => 'TLN-008',
                'nama_talent' => 'Anindya',
                'kategori' => 'Model Commercial & Lifestyle',
                'foto' => 'assets/images/burger.jpg',
                'kontak' => 'anindya@miamia.id',
                'deskripsi' => 'Model komersial berkarakter percaya diri untuk kampanye promo musim belanja, parfum, dan sneakers.',
            ],
            [
                'id_talent' => 'TLN-009',
                'nama_talent' => 'Bella',
                'kategori' => 'Model Resort & High Fashion',
                'foto' => 'assets/images/prada.jpg',
                'kontak' => 'bella@miamia.id',
                'deskripsi' => 'Model editorial luar ruang dengan gaya klasik Eropa untuk koleksi resort dan tas kulit.',
            ],
            [
                'id_talent' => 'TLN-010',
                'nama_talent' => 'Candra',
                'kategori' => 'Stylist & Creative Direction',
                'foto' => 'assets/images/dwear.jpg',
                'kontak' => 'candra@miamia.id',
                'deskripsi' => 'Creative stylist untuk konsep lookbook gantung streetwear minimalis, distressed knit, dan denim.',
            ],
        ];

        $talentModels = [];
        foreach ($talents as $talent) {
            $talentModels[] = Talent::create($talent);
        }

        $campaigns = [
            [
                'id_campaign' => 'CMP-001',
                'brand' => 'ZARA',
                'nama_campaign' => 'New Uniform AW26',
                'nama_produk' => 'Ivory Tailored Blazer & Trousers Set',
                'platform' => 'Instagram & Website Banner',
                'durasi' => '30 hari',
                'biaya' => 30000000,
                'gambar' => 'assets/images/zara.jpg',
                'konsep' => 'Editorial tipografi besar dengan setelan blazer putih gading berpotongan tegas dan minimalis.',
                'brief' => 'Tonjolkan koleksi Autumn Winter 2026 sebagai seragam modern yang elegan dan berkarakter.',
                'target_audiens' => 'Perempuan urban modern berusia 22-38 tahun',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'status' => 'Aktif',
                'talent' => 'Aira — Model tailored dengan gaya modern minimalis.',
            ],
            [
                'id_campaign' => 'CMP-002',
                'brand' => 'DWEARS',
                'nama_campaign' => 'Always The Right Choice',
                'nama_produk' => 'Sculpted Denim Corset, Baggy Jeans & Bag',
                'platform' => 'Instagram & TikTok',
                'durasi' => '21 hari',
                'biaya' => 19000000,
                'gambar' => 'assets/images/denim.jpg',
                'konsep' => 'Visual surreal dengan sepatu denim raksasa dan komposisi tipografi DENIM yang berani.',
                'brief' => 'Tampilkan fleksibilitas dan keunikan koleksi denim dari atasan, celana, hingga tas.',
                'target_audiens' => 'Gen Z dan milenial pecinta streetwear & denim',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-21',
                'status' => 'Aktif',
                'talent' => 'Naya — Model denim dengan pose dinamis dan ekspresif.',
            ],
            [
                'id_campaign' => 'CMP-003',
                'brand' => 'A BLUEBERRY',
                'nama_campaign' => 'Winter Muses',
                'nama_produk' => 'Tiered Ruffle White Mini Dress',
                'platform' => 'Instagram & Xiaohongshu',
                'durasi' => '25 hari',
                'biaya' => 21000000,
                'gambar' => 'assets/images/blueberry.jpg',
                'konsep' => 'Nuansa coquette romantic dengan gaun putih berlayer pita hitam, sarung tangan beludru, dan cahaya lilin.',
                'brief' => 'Hadirkan aura muse musim dingin yang manis, anggun, dan eksklusif.',
                'target_audiens' => 'Perempuan muda usia 18-28 tahun penyuka gaya feminin coquette',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-25',
                'status' => 'Aktif',
                'talent' => 'Lestari — Model coquette dengan karakter lembut dan dreamy.',
            ],
            [
                'id_campaign' => 'CMP-004',
                'brand' => 'ARITZIA',
                'nama_campaign' => 'The Pre-Spring Collection',
                'nama_produk' => 'Lace-Trim Black Silk Slip Dress',
                'platform' => 'Instagram & Pinterest',
                'durasi' => '30 hari',
                'biaya' => 24000000,
                'gambar' => 'assets/images/aritzia.jpg',
                'konsep' => 'Studio wardrobe editorial yang natural dengan slip dress satin hitam berenda dan berbagai pilihan heels.',
                'brief' => 'Perlihatkan kemudahan memadupadankan koleksi Pre-Spring untuk berbagai suasana.',
                'target_audiens' => 'Perempuan profesional dan pecinta gaya effortless chic usia 22-35 tahun',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'status' => 'Aktif',
                'talent' => 'Kirana — Model contemporary dengan pembawaan effortless.',
            ],
            [
                'id_campaign' => 'CMP-005',
                'brand' => 'DIOR',
                'nama_campaign' => 'Elegance Pleated Into Eternity',
                'nama_produk' => 'Architectural Pleated Collar & Gold Brooch',
                'platform' => 'Instagram & YouTube',
                'durasi' => '30 hari',
                'biaya' => 35000000,
                'gambar' => 'assets/images/dior.jpg',
                'konsep' => 'Potret haute couture bernuansa putih gading dengan detail lipit kipas artistik dan bros emas.',
                'brief' => 'Soroti keahlian craftsmanship lipit yang abadi dan kemewahan detail couture.',
                'target_audiens' => 'Audiens luxury fashion kelas atas usia 25-45 tahun',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'status' => 'Aktif',
                'talent' => 'Mira — Model haute couture berkarakter anggun dan artistik.',
            ],
            [
                'id_campaign' => 'CMP-006',
                'brand' => 'MAISON SOL PARIS',
                'nama_campaign' => 'Steal The Look',
                'nama_produk' => 'Boucle Coat, Merino Knit & Cognac Satchel',
                'platform' => 'Instagram & Google Ads',
                'durasi' => '21 hari',
                'biaya' => 23000000,
                'gambar' => 'assets/images/maison.jpg',
                'konsep' => 'Editorial interaktif dengan pita tipografi melengkung yang menjelaskan detail setiap item busana.',
                'brief' => 'Edukasi audiens mengenai kualitas bahan coat, rajutan merino, dan tas kulit cognac.',
                'target_audiens' => 'Pecinta gaya Parisian chic dan busana kerja klasik',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-21',
                'status' => 'Aktif',
                'talent' => 'Salma — Model Parisian classic yang sophisticated.',
            ],
            [
                'id_campaign' => 'CMP-007',
                'brand' => 'GANNI',
                'nama_campaign' => 'Ganni S/S Editorial',
                'nama_produk' => 'Contrast-Stitch Leather Set & Burgundy Bag',
                'platform' => 'Instagram & TikTok',
                'durasi' => '21 hari',
                'biaya' => 26000000,
                'gambar' => 'assets/images/ganni.jpg',
                'konsep' => 'Pose editorial playful dan avant-garde dengan tas burgundy bertumpu di atas sepatu buckle.',
                'brief' => 'Ciptakan visual kampanye yang ikonik, berani, dan mudah diingat di media sosial.',
                'target_audiens' => 'Penggemar fashion kontemporer dan trendsetter usia 20-35 tahun',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-21',
                'status' => 'Aktif',
                'talent' => 'Raisa — Model avant-garde dengan pose artistik.',
            ],
            [
                'id_campaign' => 'CMP-008',
                'brand' => 'LUMIERE & CO.',
                'nama_campaign' => 'Black Friday Sale Up To 30% Off',
                'nama_produk' => 'All-White Suit, Footwear & Lumiere Perfume',
                'platform' => 'Instagram, Facebook & Banner Ads',
                'durasi' => '14 hari',
                'biaya' => 18000000,
                'gambar' => 'assets/images/burger.jpg',
                'konsep' => 'Poster promo komersial bernuansa merah marun dan krem yang menonjolkan diskon besar multi-produk.',
                'brief' => 'Dorong konversi penjualan selama periode Black Friday untuk koleksi fashion dan lifestyle.',
                'target_audiens' => 'Pembeli aktif promo musiman usia 20-40 tahun',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-14',
                'status' => 'Aktif',
                'talent' => 'Anindya — Model commercial lifestyle yang percaya diri.',
            ],
            [
                'id_campaign' => 'CMP-009',
                'brand' => 'PRADA',
                'nama_campaign' => 'Prada Resort City Bloom',
                'nama_produk' => 'Pastel Pink Safari Suit & Terracotta Bag',
                'platform' => 'Instagram & YouTube',
                'durasi' => '30 hari',
                'biaya' => 32000000,
                'gambar' => 'assets/images/prada.jpg',
                'konsep' => 'Fotografi jalanan bergaya film klasik dengan setelan pink pastel, tas kulit terakota, dan buket bunga.',
                'brief' => 'Gabungkan estetika arsitektur klasik dengan nuansa segar koleksi Resort.',
                'target_audiens' => 'Pecinta luxury brand dan estetika editorial klasik',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'status' => 'Aktif',
                'talent' => 'Bella — Model resort dan high fashion.',
            ],
            [
                'id_campaign' => 'CMP-010',
                'brand' => 'CTRL STUDIO',
                'nama_campaign' => 'The New Era — Never Basic',
                'nama_produk' => 'Distressed Knit, Washed Hoodie, Denim & Blazer',
                'platform' => 'Instagram & TikTok',
                'durasi' => '30 hari',
                'biaya' => 17500000,
                'gambar' => 'assets/images/dwear.jpg',
                'konsep' => 'Tampilan katalog gantung minimalis berlatar abu-abu studio untuk rilis terbatas streetwear.',
                'brief' => 'Fokus pada detail potongan statement dan tekstur pakaian tanpa distraksi.',
                'target_audiens' => 'Anak muda urban dan kolektor streetwear edisi terbatas',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'status' => 'Aktif',
                'talent' => 'Candra — Creative stylist untuk konsep lookbook gantung.',
            ],
        ];

        foreach ($campaigns as $index => $campaign) {
            $talentIndex = $index;
            $campaignModel = Campaign::create($campaign);
            $campaignModel->talents()->sync([
                $talentModels[$talentIndex]->id_talent => [
                    'peran' => $talentIndex === 9
                        ? 'Creative stylist & art director'
                        : 'Model utama campaign',
                ],
            ]);
        }
    }
}
