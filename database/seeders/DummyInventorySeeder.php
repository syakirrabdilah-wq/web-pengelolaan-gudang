<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class DummyInventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Umum' => 'Barang umum yang belum masuk kelompok khusus.',
            'ATK & Administrasi' => 'Perlengkapan tulis, arsip, dan kebutuhan administrasi kantor.',
            'Pengemasan & Label' => 'Kardus, bahan pelindung, perekat, serta label pengiriman.',
            'Kebersihan & Sanitasi' => 'Perlengkapan kebersihan area gudang dan sanitasi.',
            'Perkakas & Perawatan' => 'Perkakas tangan dan kebutuhan pemeliharaan fasilitas.',
            'Elektronik & IT' => 'Perangkat dan aksesori pendukung operasional teknologi.',
            'Konsumsi' => 'Persediaan konsumsi untuk operasional dan rapat.',
            'Bahan Baku Produksi' => 'Bahan pendukung proses produksi dan pengolahan.',
        ];

        $categoryIds = [];

        foreach ($categories as $name => $description) {
            $categoryIds[$name] = Category::updateOrCreate(
                ['name' => $name],
                ['description' => $description],
            )->id;
        }

        $items = [
            ['BRG-001', 'Kardus kemasan ukuran sedang', 'Pengemasan & Label', 'lembar', 240, 4500],
            ['BRG-002', 'Kardus kemasan ukuran besar', 'Pengemasan & Label', 'lembar', 125, 7200],
            ['BRG-003', 'Lakban bening 48 mm', 'Pengemasan & Label', 'roll', 86, 12500],
            ['BRG-004', 'Bubble wrap lebar 50 cm', 'Pengemasan & Label', 'roll', 32, 68000],
            ['BRG-005', 'Label pengiriman thermal 100x150 mm', 'Pengemasan & Label', 'roll', 45, 28500],
            ['BRG-006', 'Kertas A4 80 gsm', 'ATK & Administrasi', 'rim', 75, 58000],
            ['BRG-007', 'Pulpen gel tinta hitam', 'ATK & Administrasi', 'pcs', 180, 6500],
            ['BRG-008', 'Map arsip plastik', 'ATK & Administrasi', 'pcs', 96, 4200],
            ['BRG-009', 'Buku stok barang 100 halaman', 'ATK & Administrasi', 'buku', 28, 18500],
            ['BRG-010', 'Tinta printer hitam 664', 'ATK & Administrasi', 'botol', 14, 89000],
            ['BRG-011', 'Cairan pembersih lantai 5 liter', 'Kebersihan & Sanitasi', 'jeriken', 18, 62000],
            ['BRG-012', 'Sapu lantai gagang panjang', 'Kebersihan & Sanitasi', 'pcs', 12, 32000],
            ['BRG-013', 'Sarung tangan karet ukuran L', 'Kebersihan & Sanitasi', 'pasang', 40, 14500],
            ['BRG-014', 'Masker medis tiga lapis', 'Kebersihan & Sanitasi', 'box', 22, 28000],
            ['BRG-015', 'Obeng set 6 mata', 'Perkakas & Perawatan', 'set', 9, 47500],
            ['BRG-016', 'Kunci pas kombinasi 10 mm', 'Perkakas & Perawatan', 'pcs', 7, 26000],
            ['BRG-017', 'Cable ties 20 cm', 'Perkakas & Perawatan', 'pack', 35, 12000],
            ['BRG-018', 'Baterai AA alkaline', 'Elektronik & IT', 'pack', 24, 22000],
            ['BRG-019', 'Mouse USB kabel', 'Elektronik & IT', 'pcs', 8, 68000],
            ['BRG-020', 'Kabel jaringan UTP Cat6 10 meter', 'Elektronik & IT', 'pcs', 6, 54000],
            ['BRG-021', 'Air mineral 600 ml', 'Konsumsi', 'dus', 30, 52000],
            ['BRG-022', 'Kopi bubuk 200 gram', 'Konsumsi', 'bungkus', 16, 28500],
            ['BRG-023', 'Sarung tangan nitril sekali pakai', 'Bahan Baku Produksi', 'box', 20, 78000],
            ['BRG-024', 'Plastik kemasan bening 20x30 cm', 'Bahan Baku Produksi', 'pack', 42, 31500],
        ];

        foreach ($items as [$code, $name, $category, $unit, $stock, $price]) {
            Item::updateOrCreate(
                ['code' => $code],
                [
                    'category_id' => $categoryIds[$category],
                    'name' => $name,
                    'unit' => $unit,
                    'stock' => $stock,
                    'price' => $price,
                ],
            );
        }
    }
}
