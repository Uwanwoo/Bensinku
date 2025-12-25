<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Form Pengisian') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900/80 overflow-hidden shadow-sm sm:rounded-lg border border-slate-700">
                <div class="p-6 text-slate-100 space-y-6">

                    @if ($errors->any())
                        <div class="bg-red-900/40 border border-red-500 text-red-100 px-4 py-3 rounded">
                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('refuels.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        {{-- Tanggal --}}
                        <div>
                            <x-input-label for="filled_at" value="Tanggal Pengisian" />
                            <x-text-input id="filled_at" name="filled_at" type="date"
                                class="mt-1 block w-full" required />
                        </div>

                        {{-- Kendaraan --}}
                        <div>
                            <x-input-label for="vehicle_id" value="Kendaraan" />
                            <select id="vehicle_id" name="vehicle_id"
                                class="mt-1 block w-full rounded-md border-slate-700 bg-slate-950 text-slate-100">
                                <option value="">Pilih kendaraan</option>
                                @foreach ($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}">{{ $vehicle->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Jenis BBM --}}
                        <div>
                            <x-input-label for="fuel_type_id" value="Jenis BBM" />
                            <select id="fuel_type_id" name="fuel_type_id"
                                class="mt-1 block w-full rounded-md border-slate-700 bg-slate-950 text-slate-100">
                                <option value="">Pilih jenis BBM</option>
                                @foreach ($fuelTypes as $fuel)
                                    <option value="{{ $fuel->id }}">{{ $fuel->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            {{-- Harga per liter --}}
                            <div>
                                <x-input-label for="price_per_liter" value="Harga per Liter (Rp)" />
                                <x-text-input id="price_per_liter" name="price_per_liter" type="number" min="0"
                                    class="mt-1 block w-full" required />
                            </div>

                            {{-- Liter --}}
                            <div>
                                <x-input-label for="liters" value="Liter" />
                                <x-text-input id="liters" name="liters" type="number" step="0.01" min="0"
                                    class="mt-1 block w-full" required />
                            </div>

                            {{-- Total harga (otomatis) --}}
                            <div>
                                <x-input-label for="total_price" value="Total Harga" />
                                <x-text-input id="total_price" name="total_price" type="number" min="0"
                                    class="mt-1 block w-full" />
                            </div>
                        </div>

                        {{-- Upload struk --}}
                        <div>
                            <x-input-label for="receipt" value="Upload Struk (optional)" />
                            <input id="receipt" name="receipt" type="file" accept="image/*"
                                class="mt-1 block w-full text-sm text-slate-200
                                       file:mr-4 file:py-2 file:px-4
                                       file:rounded-md file:border-0
                                       file:text-sm file:font-semibold
                                       file:bg-emerald-500 file:text-slate-900
                                       hover:file:bg-emerald-400">
                            <p id="ocr-status" class="mt-1 text-xs text-slate-400">
                                Format gambar JPG/PNG, maksimal 4 MB.
                            </p>
                            {{-- hidden buat kirim teks OCR kalau mau disimpan --}}
                            <input type="hidden" id="ocr_text" name="ocr_text">
                        </div>

                        <div class="flex justify-between items-center">
                            <a href="{{ route('refuels.index') }}"
                               class="text-sm text-slate-400 hover:text-slate-200 underline">
                                ← Kembali ke riwayat
                            </a>

                            <x-primary-button>
                                Simpan Pengisian
                            </x-primary-button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ==== JS: AUTO FILL DARI STRUK ==== --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fileInput   = document.querySelector('#receipt');
            const statusEl    = document.querySelector('#ocr-status');
            const filledAtEl  = document.querySelector('#filled_at');
            const litersEl    = document.querySelector('#liters');
            const totalEl     = document.querySelector('#total_price');
            const priceEl     = document.querySelector('#price_per_liter');
            const fuelSelect  = document.querySelector('#fuel_type_id');
            const ocrTextEl   = document.querySelector('#ocr_text');

            if (!fileInput) return;

            fileInput.addEventListener('change', async (e) => {
                const file = e.target.files[0];
                if (!file) return;

                const formData = new FormData();
                formData.append('receipt', file);
                formData.append('_token', '{{ csrf_token() }}');

                if (statusEl) statusEl.textContent = 'Membaca struk...';

                try {
                    const res = await fetch('{{ route('refuels.ocr') }}', {
                        method: 'POST',
                        body: formData,
                    });

                    if (!res.ok) throw new Error('Gagal OCR');

                    const data = await res.json();

                    if (ocrTextEl && data.raw_text) {
                        ocrTextEl.value = data.raw_text;
                    }

                    // Tanggal dd/mm/yyyy -> yyyy-mm-dd
                    if (data.filled_at && filledAtEl) {
                        const parts = data.filled_at.split('/');
                        if (parts.length === 3) {
                            const val = `${parts[2]}-${parts[1]}-${parts[0]}`;
                            filledAtEl.value = val;
                        }
                    }

                    if (data.liters && litersEl) {
                        litersEl.value = data.liters;
                    }

                    if (data.total_price && totalEl) {
                        totalEl.value = data.total_price;
                    }

                    if (data.price_per_liter && priceEl) {
                        priceEl.value = data.price_per_liter;
                    }

                    if (data.fuel_type_name && fuelSelect) {
                        const target = data.fuel_type_name.toLowerCase().trim();

                        [...fuelSelect.options].forEach(opt => {
                            if (opt.text.toLowerCase().trim() === target) {
                                fuelSelect.value = opt.value;
                            }
                        });
                    }

                    if (statusEl) {
                        statusEl.textContent = 'Struk berhasil dibaca. Silakan cek lagi sebelum disimpan 😊';
                    }
                } catch (err) {
                    console.error(err);
                    if (statusEl) {
                        statusEl.textContent = 'Gagal membaca struk, silakan isi manual.';
                    }
                }
            });

            // Hitung total otomatis kalau harga/liter diubah manual
            function updateTotal() {
                const l = parseFloat(litersEl.value || '0');
                const p = parseFloat(priceEl.value || '0');
                if (!isNaN(l) && !isNaN(p) && totalEl) {
                    totalEl.value = Math.round(l * p);
                }
            }

            litersEl?.addEventListener('input', updateTotal);
            priceEl?.addEventListener('input', updateTotal);
        });
    </script>
</x-app-layout>
