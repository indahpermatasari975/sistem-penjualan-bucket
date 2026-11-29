<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Opsi dasar agar fitur rakit dapat langsung dipakai.
     * Admin tetap dapat menambah, mengubah, atau menghapus opsi ini.
     */
    private array $options = [
        ['Bunga', 'Mawar Merah', 12000],
        ['Bunga', 'Mawar Pink', 12000],
        ['Bunga', 'Mawar Putih', 12000],
        ['Bunga', 'Lili (Lily)', 20000],
        ['Bunga', 'Tulip', 12000],
        ['Bunga', 'Bunga Matahari (Sunflower)', 15000],
        ['Bunga', "Baby's Breath", 10000],
        ['Bunga', 'Daisy (Aster)', 8000],

        ['Uang', 'Rp 5.000', 0],
        ['Uang', 'Rp 10.000', 0],
        ['Uang', 'Rp 20.000', 0],
        ['Uang', 'Rp 50.000', 0],
        ['Uang', 'Rp 100.000', 0],

        ['Banyak Lembar Uang', '5 lembar', 0],
        ['Banyak Lembar Uang', '10 lembar', 0],
        ['Banyak Lembar Uang', '15 lembar', 0],
        ['Banyak Lembar Uang', '20 lembar', 0],
        ['Banyak Lembar Uang', '25 lembar', 0],
        ['Banyak Lembar Uang', '30 lembar', 0],
        ['Banyak Lembar Uang', '35 lembar', 0],
        ['Banyak Lembar Uang', '40 lembar', 0],
        ['Banyak Lembar Uang', '45 lembar', 0],
        ['Banyak Lembar Uang', '50 lembar', 0],

        ['Boneka', 'Boneka Beruang (Teddy Bear)', 25000],
        ['Boneka', 'Boneka Karakter Sanrio', 35000],
        ['Boneka', 'Boneka Kelinci (Bunny)', 30000],
        ['Boneka', 'Boneka Kucing (Cat)', 30000],
        ['Boneka', 'Boneka Karakter Animasi / Disney', 35000],

        ['Snack', 'Paket Hemat (Chiki ball + Oreo + Permen Kis)', 35000],
        ['Snack', 'Paket Coklat Lovers (Silverqueen + KitKat + Beng-Beng + Tango)', 65000],
        ['Snack', 'Paket Jumbo (Chitato + Roma + Cadbury + Taro + Kopiko)', 80000],
        ['Snack', 'Paket Snack Mix (Chiki + Silverqueen + KitKat + Beng-Beng + Tango + Chitato + Roma + Cadbury + Taro + Kopiko)', 125000],
        ['Snack', 'Beng-Beng (Coklat + Wafer + Karamel)', 20000],
        ['Snack', 'Chitato (Keripik Kentang Rasa Original)', 25000],
        ['Snack', 'Silverqueen (Coklat Batangan)', 30000],
        ['Snack', 'KitKat (Coklat Wafer)', 20000],
        ['Snack', 'Tango (Wafer Coklat)', 15000],
        ['Snack', 'Chocolatos', 15000],

        ['Warna Buket', 'Dusty Pink & Soft Pink', 15000],
        ['Warna Buket', 'Milky White / Putih Matte', 15000],
        ['Warna Buket', 'Lilac / Ungu Muda', 15000],
        ['Warna Buket', 'Sage Green & Mint', 15000],
        ['Warna Buket', 'Peach & Coral', 15000],
        ['Warna Buket', 'Soft Yellow & Cream', 15000],
        ['Warna Buket', 'Sky Blue & Baby Blue', 15000],
        ['Warna Buket', 'Lavender & Soft Purple', 15000],
        ['Warna Buket', 'Champagne / Beige', 15000],
        ['Warna Buket', 'Coral Pink & Salmon', 15000],
        ['Warna Buket', 'Khaki & Cokelat Susu', 15000],
        ['Warna Buket', 'Kraft/Cokelat Semen', 15000],
        ['Warna Buket', 'Black Matte (Hitam)', 15000],
        ['Warna Buket', 'Maroon (Merah Tua)', 15000],
        ['Warna Buket', 'Navy Blue (Biru Dongker)', 15000],

        ['Pita', 'Pita Satin Putih', 3000],
        ['Pita', 'Pita Satin Emas', 3000],
        ['Pita', 'Pita Satin Pink', 3000],
        ['Pita', 'Pita Satin Hitam', 3000],
        ['Pita', 'Pita Satin Maroon', 3000],
    ];

    public function up(): void
    {
        if (!Schema::hasTable('custom_options')) {
            return;
        }

        foreach ($this->options as [$category, $name, $price]) {
            $exists = DB::table('custom_options')
                ->where('category', $category)
                ->where('name', $name)
                ->exists();

            if (!$exists) {
                DB::table('custom_options')->insert([
                    'category' => $category,
                    'name' => $name,
                    'price' => $price,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('custom_options')) {
            return;
        }

        foreach ($this->options as [$category, $name]) {
            DB::table('custom_options')
                ->where('category', $category)
                ->where('name', $name)
                ->delete();
        }
    }
};
