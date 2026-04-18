<div class="relative mb-6 w-full">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <flux:heading size="xl" level="1">{{ __('Surat Keterangan') }}</flux:heading>
            <flux:subheading size="lg">{{ __('Kelola data surat keterangan') }}</flux:subheading>
        </div>

        <div class="flex justify-start md:justify-end">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item href="{{ route('dashboard') }}" separator="slash">Home</flux:breadcrumbs.item>
                <flux:breadcrumbs.item href="#" separator="slash">Layanan Surat</flux:breadcrumbs.item>
                <flux:breadcrumbs.item separator="slash">Surat Keterangan</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>
    </div>

    <flux:separator variant="subtle" />

    <flux:modal.trigger name="create-surat-keterangan">
        <flux:button class="mt-3">Tambah Surat</flux:button>
    </flux:modal.trigger>

    @if (session()->has('success'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => { show = false }, 3000)"
        class="fixed top-5 right-5 bg-green-600 text-white text-sm p-4 rounded-lg shadow-lg z-50"
        role="alert">
        <p>{{ session('success') }}</p>
    </div>
    @endif

    <livewire:surat-keterangan.create />
    <livewire:surat-keterangan.edit />

    <div class="mt-8 overflow-x-auto">
        <div class="overflow-x-auto rounded-xl shadow-md border border-gray-200 dark:border-neutral-700">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700 bg-white dark:bg-neutral-900">
                <thead class="bg-gray-50 dark:bg-neutral-800 text-gray-700 dark:text-gray-200 text-sm uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Pemohon</th>
                        <th class="px-6 py-3 text-left">NIK</th>
                        <th class="px-6 py-3 text-left">Tempat, Tgl Lahir</th>
                        <th class="px-6 py-3 text-left">Keperluan</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-neutral-800 text-sm">
                    @forelse ($suratKeterangans as $index => $surat)
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800">
                        <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $suratKeterangans->firstItem() + $index }}</td>
                        <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $surat->nama }}</td>
                        <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $surat->nik }}</td>
                        <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $surat->tempat_lahir }}, {{ $surat->tanggal_lahir }}</td>
                        <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $surat->keperluan }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                            @if($surat->status === 'approve')
                                bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-100
                            @elseif($surat->status === 'pending')
                                bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-100
                            @else
                                bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-100
                            @endif">
                                {{ ucfirst($surat->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center space-x-2">
                            {{-- Tombol Edit --}}
                            <button wire:click="edit({{ $surat->id }})" title="Edit" class="text-orange-500 hover:text-orange-700 transition">
                                <flux:icon.pencil-square variant="mini" class="size-5" />
                            </button>

                            {{-- Tombol Hapus --}}
                            <button wire:click="delete({{ $surat->id }})" title="Hapus" class="text-red-500 hover:text-red-700 transition">
                                <flux:icon.trash variant="mini" class="size-5" />
                            </button>

                            {{-- Tombol Cetak (jika status approve) --}}
                            @if($surat->status === 'approve')
                            <a href="{{ route('surat-keterangan.cetak', $surat->uuid) }}" target="_blank" title="Cetak"
                                class="text-zinc-500 hover:text-zinc-700 transition inline-block">
                                <flux:icon.printer variant="mini" class="size-5" />
                            </a>
                            @endif

                            {{-- Dropdown Status untuk Role Admin --}}
                            @role('admin')
                            <div class="inline-block mt-2">
                                <flux:select wire:model.defer="statusUpdate.{{ $surat->id }}"
                                    wire:change="updateStatus({{ $surat->id }}, $event.target.value)"
                                    placeholder="Pilih Status"
                                    class="text-sm w-36">
                                    <flux:select.option value="pending">Pending</flux:select.option>
                                    <flux:select.option value="approve">Approve</flux:select.option>
                                    <flux:select.option value="cancel">Cancel</flux:select.option>
                                </flux:select>
                            </div>
                            @endrole
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Belum ada data surat keterangan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $suratKeterangans->links() }}
        </div>

        <flux:modal name="delete-surat-keterangan" class="min-w-[22rem]">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Hapus Surat?</flux:heading>
                    <flux:text class="mt-2">
                        <p>Anda yakin ingin menghapus surat ini?</p>
                        <p>Tindakan ini tidak dapat dikembalikan.</p>
                    </flux:text>
                </div>
                <div class="flex gap-2">
                    <flux:spacer />
                    <flux:modal.close>
                        <flux:button variant="ghost">Batal</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="danger" wire:click="deleteSuratKeterangan">Hapus</flux:button>
                </div>
            </div>
        </flux:modal>
    </div>
</div>
