<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Campaign;
use App\Models\Talent;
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
                'nama_talent' => 'Aira',
                'kategori' => 'Model Fashion Minimalis',
                'foto' => 'assets/images/knitcardigan.jpg',
                'kontak' => 'aira@nuveagency.com',
                'deskripsi' => 'Model perempuan dengan gaya clean look dan visual minimalis.',
            ],
            [
                'nama_talent' => 'Naya',
                'kategori' => 'Model Editorial',
                'foto' => 'assets/images/satindress.jpg',
                'kontak' => 'naya@nuveagency.com',
                'deskripsi' => 'Model editorial dengan karakter ekspresif untuk fashion motif dan warna.',
            ],
            [
                'nama_talent' => 'Lestari',
                'kategori' => 'Model Fashion Elegan',
                'foto' => 'assets/images/pleatedminiskirt.jpg',
                'kontak' => 'lestari@nuveagency.com',
                'deskripsi' => 'Model perempuan elegan untuk kampanye heritage modern.',
            ],
            [
                'nama_talent' => 'Kirana',
                'kategori' => 'Fashion Content Creator',
                'foto' => 'assets/images/logotshirt.jpg',
                'kontak' => 'kirana@nuveagency.com',
                'deskripsi' => 'Fashion content creator yang kuat untuk konten TikTok dan Instagram.',
            ],
            [
                'nama_talent' => 'Mira',
                'kategori' => 'Hijab Fashion Influencer',
                'foto' => 'assets/images/jwsatindress.jpg',
                'kontak' => 'mira@nuveagency.com',
                'deskripsi' => 'Influencer hijab dengan visual luxury dan feminin.',
            ],
            [
                'nama_talent' => 'Salma',
                'kategori' => 'Model Modest Fashion',
                'foto' => 'assets/images/wanderbag.jpg',
                'kontak' => 'salma@nuveagency.com',
                'deskripsi' => 'Model profesional untuk koleksi modest wear dengan siluet elegan.',
            ],
            [
                'nama_talent' => 'Raisa',
                'kategori' => 'Hijab Influencer',
                'foto' => 'assets/images/jwarcadiebag.jpg',
                'kontak' => 'raisa@nuveagency.com',
                'deskripsi' => 'Fashion influencer perempuan dengan gaya lembut dan elegan.',
            ],
            [
                'nama_talent' => 'Anindya',
                'kategori' => 'Model Perempuan Profesional',
                'foto' => 'assets/images/tailoredblazer.jpg',
                'kontak' => 'anindya@nuveagency.com',
                'deskripsi' => 'Model profesional untuk kampanye fashion urban dan tailored wear.',
            ],
            [
                'nama_talent' => 'Bella',
                'kategori' => 'Fashion Model Aksesori',
                'foto' => 'assets/images/pennyloafers.jpg',
                'kontak' => 'bella@nuveagency.com',
                'deskripsi' => 'Fashion model yang berfokus pada detail tas dan sepatu perempuan.',
            ],
            [
                'nama_talent' => 'Candra',
                'kategori' => 'Model Editorial Heritage',
                'foto' => 'assets/images/yj2tailoredblazer.jpg',
                'kontak' => 'candra@nuveagency.com',
                'deskripsi' => 'Model editorial dengan karakter heritage modern dan kerajinan lokal.',
            ],
        ];

        $talentModels = [];
        foreach ($talents as $talent) {
            $talentModels[] = Talent::create($talent);
        }

        $campaigns = [
            [
                'brand' => 'COTTONINK',
                'nama_campaign' => 'Everyday, Elevated',
                'nama_produk' => 'Linen Set',
                'platform' => 'Instagram & TikTok',
                'durasi' => '30 hari',
                'biaya' => 18000000,
                'gambar' => 'assets/images/knitcardigan.jpg',
                'konsep' => 'Minimalist everyday fashion dengan nuansa beige dan natural.',
                'brief' => 'Tampilkan Linen Set sebagai pilihan kasual premium untuk aktivitas sehari-hari.',
                'target_audiens' => 'Perempuan urban berusia 20-35 tahun',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'status' => 'Aktif',
                'talent' => 'Model fashion perempuan, gaya clean look.',
            ],
            [
                'brand' => 'CALLA THE LABEL',
                'nama_campaign' => 'Bloom Beyond Limits',
                'nama_produk' => 'Floral Printed Dress',
                'platform' => 'Instagram',
                'durasi' => '21 hari',
                'biaya' => 20000000,
                'gambar' => 'assets/images/satindress.jpg',
                'konsep' => 'Editorial floral dengan warna cerah dan gaya playful.',
                'brief' => 'Bangkitkan karakter ekspresif Calla melalui motif floral dan pose editorial.',
                'target_audiens' => 'Perempuan muda pecinta fashion ekspresif',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-21',
                'status' => 'Aktif',
                'talent' => 'Fashion model perempuan.',
            ],
            [
                'brand' => 'SEJAUH MATA MEMANDANG',
                'nama_campaign' => 'Stories in Every Thread',
                'nama_produk' => 'Contemporary Batik Outer',
                'platform' => 'Instagram & YouTube',
                'durasi' => '30 hari',
                'biaya' => 28000000,
                'gambar' => 'assets/images/pleatedminiskirt.jpg',
                'konsep' => 'Perpaduan kain tradisional Indonesia dan gaya modern.',
                'brief' => 'Menceritakan warisan tekstil Indonesia dengan visual lifestyle modern.',
                'target_audiens' => 'Pecinta fashion lokal dan budaya',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'status' => 'Aktif',
                'talent' => 'Model fashion perempuan.',
            ],
            [
                'brand' => 'NADJANI',
                'nama_campaign' => 'Color Your Identity',
                'nama_produk' => 'Printed Statement Dress',
                'platform' => 'Instagram & TikTok',
                'durasi' => '21 hari',
                'biaya' => 17000000,
                'gambar' => 'assets/images/logotshirt.jpg',
                'konsep' => 'Fashion ekspresif dengan permainan warna dan motif.',
                'brief' => 'Ciptakan konten berwarna yang menonjolkan identitas individu.',
                'target_audiens' => 'Pengguna media sosial berusia 18-30 tahun',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-21',
                'status' => 'Aktif',
                'talent' => 'Fashion content creator perempuan.',
            ],
            [
                'brand' => 'BUTTONSCARVES',
                'nama_campaign' => 'Elegance in Motion',
                'nama_produk' => 'Signature Bag & Scarf',
                'platform' => 'Instagram',
                'durasi' => '30 hari',
                'biaya' => 30000000,
                'gambar' => 'assets/images/jwarcadiebag.jpg',
                'konsep' => 'Elegan, feminin, dan berkelas dengan visual luxury editorial.',
                'brief' => 'Hadirkankan koleksi tas dan scarf sebagai simbol gaya premium.',
                'target_audiens' => 'Perempuan hijab urban kelas menengah ke atas',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'status' => 'Aktif',
                'talent' => 'Fashion influencer hijab.',
            ],
            [
                'brand' => 'KAMI.',
                'nama_campaign' => 'Beyond Modesty',
                'nama_produk' => 'Modest Wear Collection',
                'platform' => 'Instagram & TikTok',
                'durasi' => '30 hari',
                'biaya' => 22000000,
                'gambar' => 'assets/images/wanderbag.jpg',
                'konsep' => 'Modest fashion modern dengan siluet elegan dan warna netral.',
                'brief' => 'Posisikan koleksi sebagai modest wear yang modern dan mudah dipakai.',
                'target_audiens' => 'Perempuan hijab berusia 18-35 tahun',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'status' => 'Aktif',
                'talent' => 'Model hijab profesional.',
            ],
            [
                'brand' => 'RIA MIRANDA',
                'nama_campaign' => 'A Touch of Grace',
                'nama_produk' => 'Elegant Printed Dress',
                'platform' => 'Instagram',
                'durasi' => '21 hari',
                'biaya' => 24000000,
                'gambar' => 'assets/images/jwsatindress.jpg',
                'konsep' => 'Feminin, lembut, dan elegan dengan warna pastel.',
                'brief' => 'Tampilkan dress elegan untuk suasana istimewa dan feminin.',
                'target_audiens' => 'Perempuan muda yang menyukai busana feminin',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-21',
                'status' => 'Aktif',
                'talent' => 'Fashion influencer perempuan.',
            ],
            [
                'brand' => 'MINIMAL',
                'nama_campaign' => 'The Power of Simplicity',
                'nama_produk' => 'Tailored Blazer',
                'platform' => 'Instagram & YouTube',
                'durasi' => '30 hari',
                'biaya' => 19000000,
                'gambar' => 'assets/images/tailoredblazer.jpg',
                'konsep' => 'Gaya perempuan urban dengan tampilan modern dan sophisticated.',
                'brief' => 'Tampilkan blazer sebagai produk yang memperkuat gaya profesional dan urban.',
                'target_audiens' => 'Perempuan profesional berusia 25-40 tahun',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'status' => 'Aktif',
                'talent' => 'Model perempuan profesional.',
            ],
            [
                'brand' => 'PATRIS',
                'nama_campaign' => 'Confidence in Every Step',
                'nama_produk' => 'Leather Handbag & Shoes',
                'platform' => 'Instagram',
                'durasi' => '21 hari',
                'biaya' => 21000000,
                'gambar' => 'assets/images/pennyloafers.jpg',
                'konsep' => 'Luxury accessories dengan visual sophisticated dan timeless.',
                'brief' => 'Tampilkan kepercayaan diri melalui detail tas dan sepatu kulit.',
                'target_audiens' => 'Perempuan profesional dan pecinta aksesori premium',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-21',
                'status' => 'Aktif',
                'talent' => 'Fashion model perempuan.',
            ],
            [
                'brand' => 'SHAMARA',
                'nama_campaign' => 'Crafted to Be Remembered',
                'nama_produk' => 'Contemporary Woven Bag',
                'platform' => 'Instagram & TikTok',
                'durasi' => '30 hari',
                'biaya' => 16000000,
                'gambar' => 'assets/images/yj2tailoredblazer.jpg',
                'konsep' => 'Keindahan material dan kerajinan lokal dalam gaya modern.',
                'brief' => 'Angkat keunggulan material tenun dan kerajinan lokal melalui kampanye editorial.',
                'target_audiens' => 'Pecinta fashion heritage modern',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'status' => 'Aktif',
                'talent' => 'Model editorial dengan konsep heritage modern.',
            ],
        ];

        foreach ($campaigns as $index => $campaign) {
            $talentIndex = $index;
            $campaignModel = Campaign::create($campaign);
            $campaignModel->talents()->sync([
                $talentModels[$talentIndex]->id_talent => [
                    'peran' => $talentIndex === 3
                        ? 'Fashion content creator'
                        : ($talentIndex === 4
                            ? 'Hijab fashion influencer'
                            : 'Model utama campaign'),
                ],
            ]);
        }
    }
}
