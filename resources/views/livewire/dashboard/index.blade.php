<div class="flex flex-col gap-6 w-full">
    {{-- View untuk Admin --}}
    @role('admin')
        <div class="grid gap-4 md:grid-cols-3">
            @php
                $cards = [
                    [
                        'label' => 'Jumlah Pengguna',
                        'value' => $jumlahPengguna,
                        'color' => 'blue',
                        'icon' => 'user-group',
                    ],
                    [
                        'label' => 'Jumlah Dokumen',
                        'value' => $jumlahDokumen,
                        'color' => 'indigo',
                        'icon' => 'folder',
                    ],
                    [
                        'label' => 'Dokumen Disetujui',
                        'value' => $jumlahDisetujui,
                        'color' => 'green',
                        'icon' => 'check-circle',
                    ],
                ];
            @endphp

            @foreach ($cards as $card)
                <div
                    class="transition hover:scale-[1.02] duration-200 ease-in-out flex flex-col justify-between rounded-2xl p-6 bg-white dark:bg-neutral-900 shadow-md border border-neutral-200 dark:border-neutral-700">
                    <div class="flex items-center gap-3 text-sm text-gray-600 dark:text-gray-400 mb-2">
                        <x-icon name="{{ $card['icon'] }}" class="w-5 h-5 text-{{ $card['color'] }}-500" />
                        <span>{{ $card['label'] }}</span>
                    </div>
                    <div class="text-4xl font-bold text-gray-800 dark:text-white">{{ $card['value'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- Section: Statistik Harian --}}
        <div class="grid gap-4 md:grid-cols-3">

            {{-- Permintaan Hari Ini --}}
            <div
                class="flex items-center gap-4 p-5 bg-amber-50 border border-amber-200 dark:bg-amber-900 dark:border-amber-800 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300">
                <div class="p-3 rounded-full bg-amber-100 dark:bg-amber-800">
                    <x-icon name="calendar-days" class="w-6 h-6 text-amber-600 dark:text-amber-300" />
                </div>
                <div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">Permintaan Hari Ini</div>
                    <div class="text-xl font-semibold text-amber-700 dark:text-amber-200">{{ $jumlahHariIni }}</div>
                </div>
            </div>

            {{-- Disetujui Hari Ini --}}
            <div
                class="flex items-center gap-4 p-5 bg-emerald-50 border border-emerald-200 dark:bg-emerald-900 dark:border-emerald-800 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300">
                <div class="p-3 rounded-full bg-emerald-100 dark:bg-emerald-800">
                    <x-icon name="check" class="w-6 h-6 text-emerald-600 dark:text-emerald-300" />
                </div>
                <div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">Disetujui Hari Ini</div>
                    <div class="text-xl font-semibold text-emerald-700 dark:text-emerald-200">{{ $disetujuiHariIni }}</div>
                </div>
            </div>

            {{-- Total Bulan Ini --}}
            <div
                class="flex items-center gap-4 p-5 bg-sky-50 border border-sky-200 dark:bg-sky-900 dark:border-sky-800 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300">
                <div class="p-3 rounded-full bg-sky-100 dark:bg-sky-800">
                    <x-icon name="inbox" class="w-6 h-6 text-sky-600 dark:text-sky-300" />
                </div>
                <div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">Total Surat Bulan Ini</div>
                    <div class="text-xl font-semibold text-sky-700 dark:text-sky-200">{{ $totalBulanIni }}</div>
                </div>
            </div>

        </div>

        {{-- Section: Tabel Permintaan Surat Terbaru --}}
        <div
            class="bg-white dark:bg-neutral-900 shadow-md rounded-2xl border border-neutral-200 dark:border-neutral-700 overflow-hidden">
            <div
                class="p-4 border-b border-neutral-200 dark:border-neutral-700 font-semibold text-lg text-gray-700 dark:text-gray-100 flex items-center justify-between">
                <span>Permintaan Surat Terbaru</span>
                <a href="{{ route('statement-letters.index') }}"
                    class="text-sm text-blue-600 hover:underline dark:text-blue-400" wire:navigate>
                    Lihat Semua
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm divide-y divide-neutral-200 dark:divide-neutral-700">
                    <thead class="bg-neutral-50 dark:bg-neutral-800 text-gray-500 uppercase">
                        <tr>
                            <th class="px-6 py-3 text-left">Pemohon</th>
                            <th class="px-6 py-3 text-left">Jenis Surat</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3 text-left">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-neutral-900 divide-y divide-neutral-200 dark:divide-neutral-700">
                        @forelse ($recentRequests as $item)
                            <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                                <td class="px-6 py-3 text-gray-800 dark:text-white whitespace-nowrap">
                                    {{ $item->user->name }}
                                </td>
                                <td class="px-6 py-3 text-gray-700 dark:text-gray-300">
                                    {{ $item->jenis_surat }}
                                </td>
                                <td class="px-6 py-3">
                                    @switch($item->status)
                                        @case('approve')
                                            <span class="text-green-600 font-semibold">Disetujui</span>
                                        @break

                                        @case('cancel')
                                            <span class="text-red-600 font-semibold">Ditolak</span>
                                        @break

                                        @default
                                            <span class="text-yellow-500 font-semibold">Diproses</span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-3 text-gray-500 dark:text-gray-400">
                                    {{ $item->created_at->format('d M Y') }}
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                        Belum ada permintaan surat
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            {{-- View untuk Non-Admin --}}
            <div
                class="bg-white dark:bg-neutral-900 rounded-2xl shadow-md p-6 border border-neutral-200 dark:border-neutral-700">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">
                    Selamat Datang, {{ auth()->user()->name }}
                </h2>

                <p class="text-gray-600 dark:text-gray-300 mb-2">
                    Anda dapat mengajukan permohonan surat melalui menu yang tersedia.
                </p>
                <p class="text-gray-600 dark:text-gray-300">
                    Mohon lengkapi data diri dan pastikan semua dokumen pendukung sudah benar sebelum melakukan permintaan
                    surat.
                </p>
            </div>
        @endrole
    </div>
