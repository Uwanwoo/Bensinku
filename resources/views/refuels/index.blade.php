{{-- resources/views/refuels/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Riwayat Pengisian Bensin') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Alert status --}}
            @if (session('status'))
                <div class="bg-emerald-500/10 border border-emerald-500 text-emerald-300 px-4 py-3 rounded-md text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{-- SUMMARY CARD --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-slate-900/80 border border-slate-700 rounded-xl p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Total Pengeluaran</p>
                    <p class="mt-2 text-2xl font-semibold text-emerald-400">
                        Rp {{ number_format($totalPrice, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Akumulasi dari semua pengisian (sesuai filter aktif)</p>
                </div>

                <div class="bg-slate-900/80 border border-slate-700 rounded-xl p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Total Liter</p>
                    <p class="mt-2 text-2xl font-semibold text-sky-400">
                        {{ number_format($totalLiters, 2, ',', '.') }} L
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Total volume BBM yang sudah tercatat</p>
                </div>

                <div class="bg-slate-900/80 border border-slate-700 rounded-xl p-4 flex flex-col justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Aksi Cepat</p>
                        <p class="mt-2 text-sm text-slate-200">
                            Tambahkan pengisian baru dan upload struk agar datamu tetap rapi.
                        </p>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('refuels.create') }}"
                           class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-sm font-semibold transition">
                            + Catat Pengisian
                        </a>
                    </div>
                </div>
            </div>

            {{-- FILTER --}}
            <div class="bg-slate-900/80 border border-slate-700 rounded-xl p-4">
                <form method="GET" action="{{ route('refuels.index') }}" class="space-y-4">
                    <div class="flex flex-wrap gap-4">
                        {{-- Kendaraan --}}
                        <div class="w-full md:w-1/4">
                            <label class="block text-xs font-medium text-slate-400 mb-1">Kendaraan</label>
                            <select name="vehicle_id"
                                    class="w-full rounded-md bg-slate-950 border-slate-700 text-sm text-slate-100">
                                <option value="">Semua</option>
                                @foreach ($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}"
                                        {{ ($filters['vehicle_id'] ?? '') == $vehicle->id ? 'selected' : '' }}>
                                        {{ $vehicle->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- SPBU / Brand --}}
                        <div class="w-full md:w-1/4">
                            <label class="block text-xs font-medium text-slate-400 mb-1">SPBU</label>
                            <select name="spbu"
                                    class="w-full rounded-md bg-slate-950 border-slate-700 text-sm text-slate-100">
                                <option value="">Semua</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand }}"
                                        {{ ($filters['spbu'] ?? '') == $brand ? 'selected' : '' }}>
                                        {{ $brand }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Jenis BBM --}}
                        <div class="w-full md:w-1/4">
                            <label class="block text-xs font-medium text-slate-400 mb-1">Jenis BBM</label>
                            <select name="fuel_type_id"
                                    class="w-full rounded-md bg-slate-950 border-slate-700 text-sm text-slate-100">
                                <option value="">Semua</option>
                                @foreach ($fuelTypes as $fuel)
                                    <option value="{{ $fuel->id }}"
                                        {{ ($filters['fuel_type_id'] ?? '') == $fuel->id ? 'selected' : '' }}>
                                        {{ $fuel->spbu }} – {{ $fuel->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Rentang Tanggal --}}
                        <div class="w-full md:w-1/4">
                            <label class="block text-xs font-medium text-slate-400 mb-1">Periode</label>
                            <div class="flex gap-2">
                                <input type="date" name="date_from"
                                       value="{{ $filters['date_from'] ?? '' }}"
                                       class="w-1/2 rounded-md bg-slate-950 border-slate-700 text-xs text-slate-100">
                                <input type="date" name="date_to"
                                       value="{{ $filters['date_to'] ?? '' }}"
                                       class="w-1/2 rounded-md bg-slate-950 border-slate-700 text-xs text-slate-100">
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-800 mt-2">
                        <div class="flex items-center gap-2 text-xs text-slate-400">
                            <span>Sort:</span>
                            <select name="sort_by"
                                    class="rounded-md bg-slate-950 border-slate-700 text-xs text-slate-100">
                                <option value="filled_at" {{ ($filters['sort_by'] ?? '') === 'filled_at' ? 'selected' : '' }}>Tanggal</option>
                                <option value="total_price" {{ ($filters['sort_by'] ?? '') === 'total_price' ? 'selected' : '' }}>Total Harga</option>
                                <option value="liters" {{ ($filters['sort_by'] ?? '') === 'liters' ? 'selected' : '' }}>Liter</option>
                            </select>

                            <select name="direction"
                                    class="rounded-md bg-slate-950 border-slate-700 text-xs text-slate-100">
                                <option value="desc" {{ ($filters['direction'] ?? '') === 'desc' ? 'selected' : '' }}>Desc</option>
                                <option value="asc" {{ ($filters['direction'] ?? '') === 'asc' ? 'selected' : '' }}>Asc</option>
                            </select>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('refuels.index') }}"
                               class="px-3 py-1.5 rounded-md border border-slate-600 text-xs text-slate-300 hover:bg-slate-800">
                                Reset
                            </a>
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-md bg-emerald-500 text-xs font-semibold text-slate-950 hover:bg-emerald-400">
                                Terapkan Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- TABLE --}}
            <div class="bg-slate-900/80 border border-slate-700 rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-slate-800 text-xs uppercase text-slate-400">
                            <tr>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Kendaraan</th>
                                <th class="px-4 py-3">SPBU / BBM</th>
                                <th class="px-4 py-3 text-right">Harga/L</th>
                                <th class="px-4 py-3 text-right">Liter</th>
                                <th class="px-4 py-3 text-right">Total</th>
                                <th class="px-4 py-3 text-center">Struk / OCR</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse ($refuels as $refuel)
                                <tr class="hover:bg-slate-800/60">
                                    <td class="px-4 py-3 text-slate-200">
                                        {{ \Carbon\Carbon::parse($refuel->filled_at)->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3 text-slate-200">
                                        {{ $refuel->vehicle->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-slate-200">
                                        <div class="text-sm">
                                            {{ $refuel->fuelType->spbu ?? '-' }}
                                        </div>
                                        <div class="text-xs text-slate-400">
                                            {{ $refuel->fuelType->name ?? '' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-200">
                                        Rp {{ number_format($refuel->price_per_liter, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-sky-300">
                                        {{ number_format($refuel->liters, 2, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-emerald-300 font-semibold">
                                        Rp {{ number_format($refuel->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center text-xs text-slate-300">
                                        @if ($refuel->receipt_path)
                                            <a href="{{ asset('storage/'.$refuel->receipt_path) }}"
                                               target="_blank"
                                               class="underline decoration-dotted">
                                                Lihat Struk
                                            </a>
                                            @if ($refuel->ocr_text)
                                                <div class="mt-1 text-[10px] text-slate-500 line-clamp-2">
                                                    {{ Str::limit($refuel->ocr_text, 80) }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-slate-500">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-slate-500 text-sm">
                                        Belum ada data pengisian. Yuk mulai catat dengan klik
                                        <span class="font-semibold text-emerald-400">"Catat Pengisian"</span>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($refuels->hasPages())
                    <div class="px-4 py-3 border-t border-slate-800 bg-slate-900/90">
                        {{ $refuels->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
