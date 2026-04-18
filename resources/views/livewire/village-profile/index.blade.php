<div class="relative mb-6 w-full">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <flux:heading size="xl" level="1">{{ __('Profil Desa') }}</flux:heading>
            <flux:subheading size="lg">{{ __('Kelola profil desa') }}</flux:subheading>
        </div>

        <div class="flex justify-start md:justify-end">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item href="{{ route('dashboard') }}" separator="slash">Home</flux:breadcrumbs.item>
                <flux:breadcrumbs.item href="#" separator="slash">Pengaturan</flux:breadcrumbs.item>
                <flux:breadcrumbs.item separator="slash">Profil Desa</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>
    </div>

    <flux:separator variant="subtle" />

    <flux:modal.trigger name="create-village-profile">
        <flux:button class="mt-3">Tambah Profil Desa</flux:button>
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

    <livewire:village-profile.create />
    <livewire:village-profile.edit />

    <!-- Tabel Profil Desa -->
    <div class="mt-8 overflow-x-auto">
        <div class="overflow-x-auto rounded-xl shadow-md border border-gray-200 dark:border-neutral-700">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 rounded-lg shadow-md overflow-hidden">
                <thead class="bg-gray-50 dark:bg-neutral-900 text-gray-700 dark:text-gray-100 text-sm uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Desa</th>
                        <th class="px-6 py-3 text-left">Kecamatan</th>
                        <th class="px-6 py-3 text-left">Kabupaten</th>
                        <th class="px-6 py-3 text-left">Alamat</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-neutral-950 divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($villageProfiles as $index => $village)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-200">
                            {{ $villageProfiles->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $village->nama_desa }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-200">{{ $village->kecamatan_desa }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-200">{{ $village->kabupaten_desa }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300">{{ $village->alamat_kantor_desa }}</td>
                        <td class="px-6 py-4 text-center space-x-2">
                            {{-- Tombol Edit --}}
                            <button wire:click="edit({{ $village->id }})" title="Edit" class="text-green-500 hover:text-green-700 transition">
                                <flux:icon.pencil-square variant="mini" class="size-5" />
                            </button>

                            {{-- Tombol Hapus --}}
                            <button wire:click="delete({{ $village->id }})" title="Hapus" class="text-red-500 hover:text-red-700 transition">
                                <flux:icon.trash variant="mini" class="size-5" />
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                            Belum ada data profil desa.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $villageProfiles->links() }}
        </div>

        <flux:modal name="delete-village-profile" class="min-w-[22rem]">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Hapus Profil Desa?</flux:heading>
                    <flux:text class="mt-2">
                        <p>Anda yakin ingin menghapus profil desa ini?</p>
                        <p>Tindakan ini tidak dapat dikembalikan.</p>
                    </flux:text>
                </div>

                <div class="flex gap-2">
                    <flux:spacer />
                    <flux:modal.close>
                        <flux:button variant="ghost">Batal</flux:button>
                    </flux:modal.close>

                    <flux:button type="submit" variant="danger" wire:click="deleteVillageProfile">
                        Hapus
                    </flux:button>
                </div>
            </div>
        </flux:modal>
    </div>
</div>
