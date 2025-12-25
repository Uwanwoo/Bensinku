<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Info login --}}
            <div class="bg-slate-800/70 overflow-hidden shadow-sm rounded-lg p-6">
                <p class="text-slate-200">
                    You're logged in! 🎉
                </p>
                <p class="text-slate-400 text-sm mt-1">
                    Mulai catat pengisian bensinmu dan lihat riwayatnya di halaman Bensin Tracker.
                </p>
            </div>

            {{-- Kartu menuju Bensin Tracker --}}
            <div class="bg-slate-800/70 overflow-hidden shadow-sm rounded-lg p-6 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-100">
                        Bensin Tracker
                    </h3>
                    <p class="text-sm text-slate-400 mt-1">
                        Catat setiap pengisian bensin, simpan struk, dan lihat total pengeluaran serta konsumsi BBM.
                    </p>
                </div>

                <a href="{{ route('refuels.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-500
                          text-sm font-semibold rounded-md text-white ml-4">
                    Buka Bensin Tracker
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
