<div class="relative mb-6 w-full">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <flux:heading size="xl" level="1">{{ __('Pengguna') }}</flux:heading>
            <flux:subheading size="lg">{{ __('Kelola data pengguna non-admin') }}</flux:subheading>
        </div>

        <div class="flex justify-start md:justify-end">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item href="{{ route('dashboard') }}" separator="slash">Home</flux:breadcrumbs.item>
                <flux:breadcrumbs.item separator="slash">Manajemen User</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>
    </div>

    <flux:separator variant="subtle" />

    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show"
            x-init="setTimeout(() => { show = false }, 3000)"
            class="fixed top-5 right-5 bg-green-600 text-white text-sm p-4 rounded-lg shadow-lg z-50"
            role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="mt-8 overflow-x-auto">
        <div class="overflow-x-auto rounded-xl shadow-md border border-gray-200 dark:border-neutral-700">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700 bg-white dark:bg-neutral-900">
                <thead class="bg-gray-50 dark:bg-neutral-800 text-gray-700 dark:text-gray-200 text-sm uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Nama</th>
                        <th class="px-6 py-3 text-left">Email</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-neutral-800 text-sm">
                    @forelse ($users as $index => $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800">
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $users->firstItem() + $index }}</td>
                            <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-center space-x-2">
                                {{-- Reset Password --}}
                                <button wire:click="confirmReset({{ $user->id }})" title="Reset Password"
                                    class="text-blue-500 hover:text-blue-700 transition">
                                    <flux:icon.key variant="mini" class="size-5" />
                                </button>

                                {{-- Hapus User --}}
                                <button wire:click="confirmDelete({{ $user->id }})" title="Hapus"
                                    class="text-red-500 hover:text-red-700 transition">
                                    <flux:icon.trash variant="mini" class="size-5" />
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>

        {{-- Modal Hapus --}}
        <flux:modal name="delete-user" class="min-w-[22rem]">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Hapus User?</flux:heading>
                    <flux:text class="mt-2">
                        <p>Anda yakin ingin menghapus pengguna ini? Tindakan ini tidak bisa dibatalkan.</p>
                    </flux:text>
                </div>
                <div class="flex gap-2">
                    <flux:spacer />
                    <flux:modal.close>
                        <flux:button variant="ghost">Batal</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="danger" wire:click="deleteUser">Hapus</flux:button>
                </div>
            </div>
        </flux:modal>

        {{-- Modal Reset Password --}}
        <flux:modal name="reset-password" class="min-w-[22rem]">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Reset Password</flux:heading>
                    <flux:text class="mt-2">
                        <p>Password akan di-reset ke <strong>password123</strong>.</p>
                        <p>Lanjutkan reset?</p>
                    </flux:text>
                </div>
                <div class="flex gap-2">
                    <flux:spacer />
                    <flux:modal.close>
                        <flux:button variant="ghost">Batal</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" wire:click="resetPassword">Reset</flux:button>
                </div>
            </div>
        </flux:modal>
    </div>
</div>
