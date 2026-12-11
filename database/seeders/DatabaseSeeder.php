<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@toko.com'],
            [
                'name' => 'Admin Toko',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jl. Sudirman No. 10, Jakarta Pusat',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@toko.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '085678901234',
                'address' => 'Jl. Merdeka No. 45, Bandung, Jawa Barat',
            ]
        );

        $categoriesData = [
            'Elektronik' => 'elektronik',
            'Fashion & Aksesoris' => 'fashion-aksesoris',
            'Peralatan Rumah' => 'peralatan-rumah',
            'Olahraga & Hobi' => 'olahraga-hobi',
        ];

        $categories = [];
        foreach ($categoriesData as $name => $slug) {
            $categories[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }

        $productsData = [
            // Elektronik (3)
            [
                'category' => 'elektronik',
                'name' => 'Headphone Wireless ANC Pro',
                'price' => 899000,
                'stock' => 24,
                'palette' => ['#0f172a', '#3b82f6'],
                'tag' => 'AUDIO',
                'description' => 'Headphone Bluetooth 5.3 dengan Active Noise Cancellation hingga 40dB, daya tahan baterai 45 jam, dan bantalan memory foam yang nyaman dipakai seharian.',
            ],
            [
                'category' => 'elektronik',
                'name' => 'Keyboard Mekanikal RGB 75%',
                'price' => 649000,
                'stock' => 18,
                'palette' => ['#1e1b4b', '#8b5cf6'],
                'tag' => 'GEAR',
                'description' => 'Keyboard mekanikal compact layout 75% hot-swappable switch linear, keycaps PBT double-shot, serta koneksi tri-mode (USB-C, 2.4GHz, Bluetooth).',
            ],
            [
                'category' => 'elektronik',
                'name' => 'Smartwatch AMOLED Fitness',
                'price' => 1250000,
                'stock' => 15,
                'palette' => ['#064e3b', '#10b981'],
                'tag' => 'WEARABLE',
                'description' => 'Jam tangan pintar dengan layar AMOLED 1.43 inci, pemantau detak jantung & SpO2 real-time, GPS bawaan, dan tahan air 5ATM.',
            ],

            // Fashion & Aksesoris (3)
            [
                'category' => 'fashion-aksesoris',
                'name' => 'Jaket Parka Canvas Premium',
                'price' => 385000,
                'stock' => 30,
                'palette' => ['#451a03', '#d97706'],
                'tag' => 'OUTER',
                'description' => 'Jaket parka berbahan katun kanvas tebal anti angin dengan lapisan furing lembut, saku multifungsi, dan potongan modern.',
            ],
            [
                'category' => 'fashion-aksesoris',
                'name' => 'Sneakers Running Urban Knit',
                'price' => 540000,
                'stock' => 22,
                'palette' => ['#18181b', '#f43f5e'],
                'tag' => 'FOOTWEAR',
                'description' => 'Sepatu lari ringan dengan upper rajutan breathable dan sol Phylon empuk untuk kenyamanan aktivitas harian maupun jogging.',
            ],
            [
                'category' => 'fashion-aksesoris',
                'name' => 'Tas Ransel Laptop Anti Air',
                'price' => 295000,
                'stock' => 35,
                'palette' => ['#0c4a6e', '#06b6d4'],
                'tag' => 'BAG',
                'description' => 'Backpack minimalis muat laptop hingga 15.6 inci, bahan Oxford water-repellent, dilengkapi port USB charging dan kompartemen tersembunyi.',
            ],

            // Peralatan Rumah (3)
            [
                'category' => 'peralatan-rumah',
                'name' => 'Kopi Grinder Elektrik Stainless',
                'price' => 420000,
                'stock' => 19,
                'palette' => ['#27272a', '#a16207'],
                'tag' => 'KITCHEN',
                'description' => 'Penggiling biji kopi elektrik dengan mata pisau baja tahan karat, tingkat kehalusan presisi untuk espresso hingga pour-over.',
            ],
            [
                'category' => 'peralatan-rumah',
                'name' => 'Lampu Meja Belajar LED Touch',
                'price' => 175000,
                'stock' => 42,
                'palette' => ['#1e293b', '#eab308'],
                'tag' => 'LIGHTING',
                'description' => 'Lampu meja minimalis dengan 3 mode warna cahaya, peredup sentuh stepless, leher fleksibel, dan baterai isi ulang.',
            ],
            [
                'category' => 'peralatan-rumah',
                'name' => 'Tumbler Vakum Termos 750ml',
                'price' => 150000,
                'stock' => 50,
                'palette' => ['#134e4a', '#14b8a6'],
                'tag' => 'LIVING',
                'description' => 'Botol minum stainless steel 304 double-wall vacuum insulated yang menjaga minuman tetap dingin hingga 24 jam dan panas 12 jam.',
            ],

            // Olahraga & Hobi (3)
            [
                'category' => 'olahraga-hobi',
                'name' => 'Matras Yoga TPE Anti Slip 8mm',
                'price' => 215000,
                'stock' => 28,
                'palette' => ['#4c1d95', '#ec4899'],
                'tag' => 'FITNESS',
                'description' => 'Matras yoga dan pilates ramah lingkungan berbahan TPE dua lapis dengan tekstur anti selip dan tali pengikat praktis.',
            ],
            [
                'category' => 'olahraga-hobi',
                'name' => 'Set Dumbbell Adjustable 15kg',
                'price' => 490000,
                'stock' => 12,
                'palette' => ['#1f2937', '#ef4444'],
                'tag' => 'STRENGTH',
                'description' => 'Set beban latihan rumah yang dapat disesuaikan bobotnya, dilapisi karet pelindung lantai dan pegangan ergonomis anti slip.',
            ],
            [
                'category' => 'olahraga-hobi',
                'name' => 'Tenda Camping Ultralight 2 Orang',
                'price' => 760000,
                'stock' => 10,
                'palette' => ['#14532d', '#84cc16'],
                'tag' => 'OUTDOOR',
                'description' => 'Tenda dome ultralight dengan frame aluminium alloy kokoh, lapisan luar waterproof PU3000mm, dan ventilasi jaring anti nyamuk.',
            ],
        ];

        $publicImagesDir = public_path('images/products');
        File::ensureDirectoryExists($publicImagesDir);

        foreach ($productsData as $item) {
            $slug = Str::slug($item['name']);
            $imagePath = "images/products/{$slug}.svg";

            $svg = $this->generateProductSvg(
                $item['name'],
                $item['tag'],
                $item['palette'][0],
                $item['palette'][1]
            );
            File::put(public_path($imagePath), $svg);

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image' => $imagePath,
                ]
            );
        }
    }

    private function generateProductSvg(string $title, string $tag, string $bgStart, string $bgEnd): string
    {
        $escapedTag = htmlspecialchars($tag, ENT_XML1, 'UTF-8');
        $lines = explode("\n", wordwrap($title, 18, "\n", true));
        $line1 = htmlspecialchars($lines[0] ?? $title, ENT_XML1, 'UTF-8');
        $line2 = htmlspecialchars($lines[1] ?? '', ENT_XML1, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="800" viewBox="0 0 800 800">
  <defs>
    <linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$bgStart}"/>
      <stop offset="100%" stop-color="{$bgEnd}"/>
    </linearGradient>
  </defs>
  <rect width="800" height="800" fill="url(#g)"/>
  <circle cx="650" cy="150" r="180" fill="rgba(255,255,255,0.08)"/>
  <circle cx="140" cy="680" r="220" fill="rgba(255,255,255,0.06)"/>
  <rect x="110" y="130" width="580" height="540" rx="36" fill="rgba(255,255,255,0.10)" stroke="rgba(255,255,255,0.22)" stroke-width="2"/>
  <rect x="160" y="185" width="140" height="40" rx="20" fill="rgba(255,255,255,0.22)"/>
  <text x="230" y="211" font-family="Segoe UI, Arial, sans-serif" font-size="18" font-weight="700" fill="#ffffff" text-anchor="middle" letter-spacing="2">{$escapedTag}</text>
  <g transform="translate(320, 270)">
    <rect x="20" y="20" width="120" height="120" rx="28" fill="rgba(255,255,255,0.18)"/>
    <path d="M55 68 L80 48 L105 68 L105 104 L55 104 Z" fill="none" stroke="#ffffff" stroke-width="5" stroke-linejoin="round"/>
    <circle cx="80" cy="83" r="10" fill="#ffffff"/>
  </g>
  <text x="400" y="495" font-family="Segoe UI, Arial, sans-serif" font-size="40" font-weight="700" fill="#ffffff" text-anchor="middle">{$line1}</text>
  <text x="400" y="548" font-family="Segoe UI, Arial, sans-serif" font-size="36" font-weight="600" fill="rgba(255,255,255,0.9)" text-anchor="middle">{$line2}</text>
  <text x="400" y="620" font-family="Segoe UI, Arial, sans-serif" font-size="18" fill="rgba(255,255,255,0.65)" text-anchor="middle">LOKAMART OFFICIAL COLLECTION</text>
</svg>
SVG;
    }
}
