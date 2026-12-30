<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, kategori, harga, qty, deskripsi]
        $products = [
            ['Tas Tote Kulit', 'Tas', 1250000, 15, 'Tote kulit luas untuk kerja dan bepergian.'],
            ['Tas Selempang Mini', 'Tas', 675000, 20, 'Ringkas dengan tali yang bisa diatur.'],
            ['Clutch Pesta Emas', 'Tas', 550000, 10, 'Clutch berkilau untuk acara malam.'],
            ['Ransel Kulit Klasik', 'Tas', 1480000, 8, 'Ransel elegan dengan ruang laptop.'],
            ['Sepatu Heels Elegan', 'Sepatu', 980000, 12, 'Heels nyaman untuk acara formal.'],
            ['Loafers Kulit', 'Sepatu', 850000, 18, 'Loafers lembut untuk gaya santai rapi.'],
            ['Sneakers Putih Premium', 'Sepatu', 790000, 25, 'Sneakers bersih yang mudah dipadukan.'],
            ['Boots Chelsea', 'Sepatu', 1350000, 7, 'Boots ramping dengan sisi elastis.'],
            ['Jam Klasik Emas', 'Jam Tangan', 2400000, 6, 'Jam bernuansa emas dengan dial bersih.'],
            ['Jam Minimalis Hitam', 'Jam Tangan', 1150000, 14, 'Desain tipis untuk pemakaian harian.'],
            ['Jam Chronograph', 'Jam Tangan', 2950000, 5, 'Jam sporty dengan fungsi stopwatch.'],
            ['Jam Rantai Perak', 'Jam Tangan', 1600000, 9, 'Tali rantai perak yang anggun.'],
            ['Blazer Zamrud', 'Pakaian', 890000, 11, 'Blazer hijau tua dengan potongan rapi.'],
            ['Kemeja Sutra Gading', 'Pakaian', 720000, 16, 'Kemeja lembut berwarna gading.'],
            ['Gaun Malam Satin', 'Pakaian', 1750000, 6, 'Gaun satin jatuh untuk acara istimewa.'],
            ['Sweater Rajut Halus', 'Pakaian', 480000, 22, 'Rajutan hangat dan nyaman.'],
            ['Kacamata Hitam Retro', 'Aksesori', 425000, 30, 'Bingkai retro dengan lensa gelap.'],
            ['Syal Motif Sutra', 'Aksesori', 320000, 24, 'Syal halus sebagai pemanis tampilan.'],
            ['Ikat Pinggang Kulit', 'Aksesori', 375000, 28, 'Ikat pinggang dengan gesper keemasan.'],
            ['Kalung Mutiara', 'Aksesori', 650000, 13, 'Kalung mutiara bergaya klasik.'],
        ];

       $icons = ['Tas' => '👜', 'Sepatu' => '👠', 'Jam Tangan' => '⌚', 'Pakaian' => '👗', 'Aksesori' => '🕶️'];

foreach ($products as [$name, $category, $price, $qty, $description]) {
    $product = Product::firstOrCreate(
        ['name' => $name],
        compact('category', 'price', 'qty', 'description')
    );

    // Lewati produk yang sudah punya gambar
    if ($product->image) {
        continue;
    }

    $path = 'products/seed-'.$product->id.'.svg';
    $label = e($name);

    Storage::disk('public')->put($path, <<<SVG
    <svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600">
        <rect width="600" height="600" fill="#0d3b30"/>
        <circle cx="300" cy="260" r="160" fill="#f6f4ee" stroke="#c9a45c" stroke-width="8"/>
        <text x="300" y="310" font-size="140" text-anchor="middle">{$icons[$category]}</text>
        <text x="300" y="510" font-size="34" font-family="serif" fill="#c9a45c" text-anchor="middle">{$label}</text>
    </svg>
    SVG);

    $product->update(['image' => $path]);
}
    }
}