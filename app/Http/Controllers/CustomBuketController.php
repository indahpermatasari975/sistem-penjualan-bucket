<?php

namespace App\Http\Controllers;

use App\Models\CustomOption;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomBuketController extends Controller
{
    // Menampilkan halaman fitur rakit buket custom
    public function index(?int $product = null)
    {
        $product = $product
            ? Product::findOrFail($product)
            : Product::query()->first();

        $customOptions = $this->getCustomOptions();

        return view('custom.index', compact('product', 'customOptions'));
    }

    // Memproses form rakit custom buket
    public function process(Request $request)
    {
        $customOptions = $this->getCustomOptions();
        $allowedValues = fn (string $key) => array_column($customOptions[$key], 'value');

        // 1. Validasi input form
        $validated = $request->validate([
            'product_id'      => 'nullable|integer|exists:products,id',
            'bunga_isi'       => ['nullable', 'string', 'max:100', Rule::in($allowedValues('Bunga'))],
            'jumlah_tangkai'  => 'nullable|integer|min:0|max:50',
            'uang_nominal'    => ['nullable', 'string', 'max:20', Rule::in($allowedValues('Uang'))],
            'jumlah_lembar'   => ['nullable', 'integer', 'min:0', 'max:50', Rule::in($allowedValues('Banyak Lembar Uang'))],
            'tambahan_boneka' => ['nullable', 'string', 'max:150', Rule::in($allowedValues('Boneka'))],
            'tambahan_snack'  => ['nullable', 'string', 'max:150', Rule::in($allowedValues('Snack'))],
            'warna_buket'     => ['required', 'string', 'max:100', Rule::in($allowedValues('Warna Buket'))],
            'warna_kertas'    => ['nullable', 'string', 'max:100', Rule::in($allowedValues('Warna Buket'))],
            'warna_pita'      => ['nullable', 'string', 'max:100', Rule::in($allowedValues('Pita'))],
            'pesan_ucapan'    => 'nullable|string|max:255',
            'request_khusus'  => 'nullable|string|max:1000',
            'action'          => 'required|in:keranjang,checkout',
        ]);

        // 2. Ambil produk hanya untuk referensi gambar
        // Harga produk dasar tidak digunakan
        $product = null;

        if (!empty($validated['product_id'])) {
            $product = Product::find($validated['product_id']);
        }

        if (!$product) {
            $product = Product::first();
        }

        // 3. Hitung harga bunga
        $bunga = $validated['bunga_isi'] ?? 'Tanpa Bunga';

        $hargaBungaPerTangkai = ($bunga !== 'Tanpa Bunga')
            ? $this->getOptionPrice($customOptions['Bunga'], $bunga)
            : 0;

        $jumlahTangkai = ($bunga !== 'Tanpa Bunga')
            ? max(1, (int) ($validated['jumlah_tangkai'] ?? 1))
            : 0;

        $hargaBunga = $hargaBungaPerTangkai * $jumlahTangkai;

        // 4. Hitung harga uang
        $uangNominalInput = $validated['uang_nominal'] ?? '';

        $nominalUang = ($uangNominalInput !== '' && $uangNominalInput !== 'Tanpa Uang')
            ? (int) preg_replace('/\D+/', '', $uangNominalInput)
            : 0;

        $lembarInput = (int) ($validated['jumlah_lembar'] ?? 0);

        $jumlahLembar = ($nominalUang > 0 && $lembarInput > 0)
            ? $lembarInput
            : 0;

        $hargaUang = $nominalUang * $jumlahLembar;

        // 5. Hitung harga boneka
        $boneka = $validated['tambahan_boneka'] ?? 'Tanpa Boneka';

        $hargaBoneka = ($boneka !== 'Tanpa Boneka')
            ? $this->getOptionPrice($customOptions['Boneka'], $boneka)
            : 0;

        // 6. Hitung harga snack
        $snack = $validated['tambahan_snack'] ?? 'Tanpa Snack';

        $hargaSnack = ($snack !== 'Tanpa Snack')
            ? $this->getOptionPrice($customOptions['Snack'], $snack)
            : 0;

        // 7. Ambil dan hitung harga warna kertas
        $warnaKertas = $validated['warna_kertas']
            ?? $validated['warna_buket']
            ?? '';

        if ($warnaKertas === '') {
            $warnaKertas = 'Belum dipilih';
        }

        $hargaWarnaBuket = $this->getOptionPrice(
            $customOptions['Warna Buket'],
            $warnaKertas
        );

        // 8. Ambil dan hitung harga pita
        $warnaPita = $validated['warna_pita']
            ?? 'Senada dengan Buket';

        $hargaPita = $this->getOptionPrice(
            $customOptions['Pita'],
            $warnaPita
        );

        // 9. Tingkat jasa dihitung dari jenis bahan tambahan yang dipilih
        $jumlahJenisTambahan = count(array_filter([
            $bunga !== 'Tanpa Bunga',
            $nominalUang > 0 && $jumlahLembar > 0,
            $boneka !== 'Tanpa Boneka',
            $snack !== 'Tanpa Snack',
            $warnaPita !== 'Senada dengan Buket',
        ]));

        if ($jumlahJenisTambahan >= 4) {
            $tingkatPerakitan = 'rumit';
            $hargaJasaPerakitan = 25000;
        } elseif ($jumlahJenisTambahan >= 2) {
            $tingkatPerakitan = 'sedang';
            $hargaJasaPerakitan = 15000;
        } else {
            $tingkatPerakitan = 'mudah';
            $hargaJasaPerakitan = 10000;
        }

        // 10. Hitung total harga
        // Harga produk dasar tidak ikut ditambahkan
        $totalBahan = $hargaBunga
            + $hargaUang
            + $hargaBoneka
            + $hargaSnack
            + $hargaWarnaBuket
            + $hargaPita;
        $totalHarga = $totalBahan + $hargaJasaPerakitan;

        // 11. Ambil pilihan tambahan lainnya
        $ucapan = $validated['pesan_ucapan'] ?? '-';
        $catatan = $validated['request_khusus'] ?? '-';

        // 12. Susun rincian pilihan bunga
        $bungaText = ($bunga !== 'Tanpa Bunga')
            ? "{$bunga} ({$jumlahTangkai} tangkai)"
            : 'Tanpa Bunga';

        // Rincian uang
        $tambahanUang = ($nominalUang > 0 && $jumlahLembar > 0)
            ? 'Rp ' . number_format($nominalUang, 0, ',', '.') .
                ' (' . $jumlahLembar . ' lembar)'
            : 'Tanpa Uang';

        // 13. Susun rincian custom
        $rincianUser = "Bunga: {$bungaText}, "
            . "Harga Bunga: Rp " . number_format($hargaBunga, 0, ',', '.') . ", "
            . "Uang: {$tambahanUang}, "
            . "Harga Uang: Rp " . number_format($hargaUang, 0, ',', '.') . ", "
            . "Boneka: {$boneka}, "
            . "Harga Boneka: Rp " . number_format($hargaBoneka, 0, ',', '.') . ", "
            . "Snack: {$snack}, "
            . "Harga Snack: Rp " . number_format($hargaSnack, 0, ',', '.') . ", "
            . "Kertas: {$warnaKertas}, "
            . "Harga Warna: Rp " . number_format($hargaWarnaBuket, 0, ',', '.') . ", "
            . "Pita: {$warnaPita}, "
            . "Harga Pita: Rp " . number_format($hargaPita, 0, ',', '.') . ", "
            . "Tingkat Jasa Perakitan: " . ucfirst($tingkatPerakitan) . ", "
            . "Jasa Perakitan: Rp " . number_format($hargaJasaPerakitan, 0, ',', '.') . ", "
            . "Total Bahan: Rp " . number_format($totalBahan, 0, ',', '.') . ", "
            . "Ucapan: {$ucapan}, "
            . "Catatan: {$catatan}";

        // Penanda harga agar harga custom dapat dikenali
        $customTextWithPrice = "[HARGA:{$totalHarga}] " . $rincianUser;

        // 14. Susun data buket custom
        $customData = [
            'type'            => 'custom',
            'product_id'      => $product ? $product->id : null,

            'name'            => 'Buket Custom (' .
                ($bunga !== 'Tanpa Bunga' ? $bunga : 'Kustom') . ')',

            'image'           => $product ? $product->image : null,

            'bunga_isi'       => $bungaText,
            'jumlah_tangkai'  => $jumlahTangkai,
            'harga_bunga'     => $hargaBunga,

            'tambahan_uang'   => $tambahanUang,
            'nominal_uang'    => $nominalUang,
            'jumlah_lembar'   => $jumlahLembar,
            'harga_uang'      => $hargaUang,

            'tambahan_boneka' => $boneka,
            'harga_boneka'    => $hargaBoneka,

            'tambahan_snack'  => $snack,
            'harga_snack'     => $hargaSnack,

            'warna_kertas'    => $warnaKertas,
            'harga_warna'     => $hargaWarnaBuket,

            'warna_pita'      => $warnaPita,
            'harga_pita'      => $hargaPita,

            'assembly_level'  => $tingkatPerakitan,
            'assembly_fee'    => $hargaJasaPerakitan,
            'total_bahan'     => $totalBahan,

            'pesan_ucapan'    => $ucapan,
            'request_khusus'  => $catatan,

            'custom_text'     => $customTextWithPrice,
            'price'           => $totalHarga,
            'quantity'        => 1,
        ];

        // 15. Masukkan ke keranjang
        if ($validated['action'] === 'keranjang') {

            if (!Auth::check()) {
                return redirect()->route('login');
            }

            if (!$product) {
                return back()
                    ->withInput()
                    ->with('error', 'Produk referensi belum tersedia.');
            }

            Cart::create([
                'user_id'     => Auth::id(),
                'product_id'  => $product->id,
                'quantity'    => 1,
                'price'       => $totalHarga,
                'custom_text' => $customTextWithPrice,
            ]);

            return redirect()->route('cart.index')
                ->with(
                    'success',
                    'Buket custom berhasil dimasukkan ke keranjang!'
                );
        }

        // 16. Checkout langsung
        session([
            'checkout_item' => $customData,
            'custom_buket'  => $customData,
        ]);

        return redirect()->route('checkout.index')
            ->with(
                'success',
                'Buket custom berhasil dirakit! Silakan lengkapi data checkout.'
            );
    }

    // Mengambil daftar pilihan custom
    private function getCustomOptions(): array
    {
        $options = [
            'Bunga' => [], 'Uang' => [], 'Banyak Lembar Uang' => [],
            'Boneka' => [], 'Snack' => [], 'Warna Buket' => [], 'Pita' => [],
        ];

        $databaseOptions = CustomOption::orderBy('name')->get();

        foreach ($databaseOptions as $item) {
            $kategori = mb_strtolower(trim($item->category));
            $key = match ($kategori) {
                'bunga' => 'Bunga',
                'uang' => 'Uang',
                'banyak lembar uang', 'lembar uang' => 'Banyak Lembar Uang',
                'boneka' => 'Boneka',
                'snack' => 'Snack',
                'warna buket', 'warna kertas', 'kertas' => 'Warna Buket',
                'pita' => 'Pita',
                default => null,
            };

            if (!$key) {
                continue;
            }

            $value = $item->name;
            if (in_array($key, ['Uang', 'Banyak Lembar Uang'], true)) {
                $angka = preg_replace('/\D+/', '', $item->name);
                $value = $angka !== '' ? $angka : $item->name;
            }

            $options[$key][] = [
                'value' => $value,
                'name' => $item->name,
                'price' => $key === 'Uang' ? 0 : (int) $item->price,
            ];
        }

        // Pilihan tanpa tambahan adalah kondisi form, bukan data produk.
        foreach (['Bunga' => 'Tanpa Bunga', 'Uang' => 'Tanpa Uang', 'Boneka' => 'Tanpa Boneka', 'Snack' => 'Tanpa Snack'] as $key => $label) {
            array_unshift($options[$key], ['value' => $label, 'name' => $label, 'price' => 0]);
        }
        array_unshift($options['Banyak Lembar Uang'], ['value' => '0', 'name' => 'Tanpa Lembar Uang', 'price' => 0]);
        if (!in_array('Senada dengan Buket', array_column($options['Pita'], 'value'), true)) {
            array_unshift($options['Pita'], ['value' => 'Senada dengan Buket', 'name' => 'Pita Senada dengan Buket', 'price' => 0]);
        }

        return $options;
    }

    // Mengambil harga berdasarkan pilihan
    private function getOptionPrice(array $options, string $value): int
    {
        foreach ($options as $option) {
            if ($option['value'] === $value) {
                return (int) $option['price'];
            }
        }

        return 0;
    }
}

