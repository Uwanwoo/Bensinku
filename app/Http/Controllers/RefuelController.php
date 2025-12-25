<?php

namespace App\Http\Controllers;

use App\Models\Refuel;
use App\Models\FuelType;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use thiagoalessio\TesseractOCR\TesseractOCR;

class RefuelController extends Controller
{
    /**
     * Halaman daftar riwayat pengisian + filter + summary.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // ===== BASE QUERY (per user) =====
        $baseQuery = Refuel::with(['vehicle', 'fuelType'])
            ->where('user_id', $user->id);

        // ===== FILTER KE DATA REFUEL =====
        if ($request->filled('vehicle_id')) {
            $baseQuery->where('vehicle_id', $request->vehicle_id);
        }

        if ($request->filled('fuel_type_id')) {
            $baseQuery->where('fuel_type_id', $request->fuel_type_id);
        }

        if ($request->filled('spbu')) {
            $baseQuery->where('spbu', $request->spbu);
        }

        if ($request->filled('date_from')) {
            $baseQuery->whereDate('filled_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $baseQuery->whereDate('filled_at', '<=', $request->date_to);
        }

        // ===== SORTING =====
        $sortBy    = $request->get('sort_by', 'filled_at');
        $direction = $request->get('direction', 'desc');

        if (! in_array($sortBy, ['filled_at', 'total_price', 'liters'])) {
            $sortBy = 'filled_at';
        }

        if (! in_array($direction, ['asc', 'desc'])) {
            $direction = 'desc';
        }

        // Query untuk list (pakai pagination)
        $queryForList = clone $baseQuery;

        $refuels = $queryForList
            ->orderBy($sortBy, $direction)
            ->paginate(10)
            ->withQueryString();

        // ===== SUMMARY: TOTAL HARGA & LITER =====
        $queryForSum  = clone $baseQuery;
        $totalPrice   = $queryForSum->sum('total_price');

        $queryForSum2 = clone $baseQuery;
        $totalLiters  = $queryForSum2->sum('liters');

        // ===== DATA UNTUK FILTER FORM =====

        // Semua SPBU untuk dropdown SPBU (BP, Pertamina, Shell, Vivo, dst)
        $brands = FuelType::select('spbu')
            ->distinct()
            ->orderBy('spbu')
            ->pluck('spbu');

        // Jenis BBM yang tampil mengikuti SPBU yang dipilih di filter
        $fuelTypesQuery = FuelType::query();

        if ($request->filled('spbu')) {
            $fuelTypesQuery->where('spbu', $request->spbu);
        }

        $fuelTypes = $fuelTypesQuery
            ->orderBy('spbu')
            ->orderBy('name')
            ->get();

        // Kendaraan milik user
        $vehicles = Vehicle::where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        return view('refuels.index', [
            'refuels'     => $refuels,
            'brands'      => $brands,
            'fuelTypes'   => $fuelTypes,
            'vehicles'    => $vehicles,
            'totalPrice'  => $totalPrice,
            'totalLiters' => $totalLiters,
            'filters'     => $request->only([
                'vehicle_id',
                'fuel_type_id',
                'spbu',
                'date_from',
                'date_to',
                'sort_by',
                'direction',
            ]),
        ]);
    }

    /**
     * Halaman form pengisian baru.
     */
    public function create(Request $request)
    {
        $user = $request->user();

        $vehicles = Vehicle::where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        // Untuk sementara, semua jenis BBM dulu
        $fuelTypes = FuelType::orderBy('spbu')
            ->orderBy('name')
            ->get();

        return view('refuels.create', [
            'vehicles'  => $vehicles,
            'fuelTypes' => $fuelTypes,
        ]);
    }

    /**
     * Simpan data pengisian. Di sini OCR struk dijalankan.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        // Validasi input
        $data = $request->validate([
            'filled_at'       => ['required', 'date'],
            'vehicle_id'      => ['required', 'exists:vehicles,id'],
            'fuel_type_id'    => ['required', 'exists:fuel_types,id'],
            'price_per_liter' => ['required', 'numeric', 'min:0'],
            'liters'          => ['required', 'numeric', 'min:0'],
            'receipt'         => ['nullable', 'image', 'max:4096'], // maks 4 MB
        ]);

        $data['user_id']     = $user->id;
        $data['total_price'] = $data['price_per_liter'] * $data['liters'];

        // Ambil info SPBU dari tabel fuel_types
        $fuelType = FuelType::find($data['fuel_type_id']);
        $data['spbu'] = $fuelType?->spbu;

        $data['receipt_path'] = null;
        $data['ocr_text']     = null;

        // ===== JIKA ADA STRUK YANG DIUPLOAD =====
        if ($request->hasFile('receipt')) {
            // Simpan file ke storage/app/public/receipts
            $path = $request->file('receipt')->store('receipts', 'public');
            $data['receipt_path'] = $path;

            try {
                // Path absolut untuk dikirim ke Tesseract
                $fullPath = Storage::disk('public')->path($path);

                $ocr = new TesseractOCR($fullPath);

                // ⚠️ PENTING: arahkan ke lokasi tesseract.exe di Program Files
                // Gunakan double backslash (\\) atau forward slash (/)
                $ocr->executable('C:\\Program Files\\Tesseract-OCR\\tesseract.exe');

                // Bahasa OCR: Inggris + Indonesia, mode baca teks baris
                $text = $ocr->lang('eng', 'ind')
                    ->psm(6)
                    ->run();

                $data['ocr_text'] = $text;

                // (Opsional) Kalau mau auto-isi ketika user tidak mengisi:
                // kita coba deteksi liter/total dari teks
                if (empty($request->liters) || empty($request->price_per_liter)) {
                    [$guessLiters, $guessPricePerLiter] = $this->guessFromReceiptText($text);

                    if (empty($request->liters) && $guessLiters !== null) {
                        $data['liters'] = $guessLiters;
                    }

                    if (empty($request->price_per_liter) && $guessPricePerLiter !== null) {
                        $data['price_per_liter'] = $guessPricePerLiter;
                        $data['total_price']     = $data['price_per_liter'] * $data['liters'];
                    }
                }
            } catch (\Throwable $e) {
                // Kalau OCR error, jangan bikin gagal simpan.
                report($e);
                session()->flash('ocr_error', 'Gagal membaca struk, silakan isi manual.');
            }
        }

        Refuel::create($data);

        return redirect()
            ->route('refuels.index')
            ->with('success', 'Pengisian bensin berhasil disimpan.');
    }

    /**
     * Contoh fungsi sederhana untuk menebak liter & harga dari teks OCR.
     * Ini hanya contoh kasar; nanti bisa disesuaikan dengan format struk asli.
     */
    protected function guessFromReceiptText(string $text): array
    {
        $guessLiters = null;
        $guessPricePerLiter = null;

        // Contoh: cari angka dengan "L" di belakang → liter
        if (preg_match('/(\d+[\.,]?\d*)\s*[Ll]/', $text, $m)) {
            $guessLiters = (float) str_replace(',', '.', $m[1]);
        }

        // Contoh: cari baris yang ada "Rp" lalu angka → harga per liter (sangat kasar)
        if (preg_match('/Rp\s*([\d\.]+)/', $text, $m)) {
            $guessPricePerLiter = (float) str_replace('.', '', $m[1]);
        }

        return [$guessLiters, $guessPricePerLiter];
    }
}
