<div>
    <flux:modal name="edit-village-profile" class="md:w-900">
        <form wire:submit.prevent="update">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Edit Profil Desa</flux:heading>
                    <flux:text class="mt-2">Silakan ubah detail informasi profil desa.</flux:text>
                </div>

                <flux:input label="Kabupaten" wire:model.defer="kabupaten_desa" placeholder="Masukkan Nama Kabupaten" />
                <flux:input label="Kecamatan" wire:model.defer="kecamatan_desa" placeholder="Masukkan Nama Kecamatan" />
                <flux:input label="Nama Desa" wire:model.defer="nama_desa" placeholder="Masukkan Nama Desa" />
                <flux:textarea label="Alamat Kantor" wire:model.defer="alamat_kantor_desa" placeholder="Masukkan Alamat Kantor" />
                <flux:input label="Telepon" wire:model.defer="telepon_desa" placeholder="Masukkan Nomor Telepon" />
                <flux:input label="Nama Kepala Desa" wire:model.defer="nama_kepala_desa" placeholder="Masukkan Nama Kepala Desa" />
                <flux:input type="file" wire:model="logo_desa" label="Logo Baru" />

                @if ($logo_desa)
                    <div class="mt-2">
                        <span class="text-sm text-gray-300">Preview Logo Baru:</span>
                        <img src="{{ $logo_desa->temporaryUrl() }}" class="w-24 h-24 rounded mt-1">
                    </div>
                @elseif ($existingLogo)
                    <div class="mt-2">
                        <span class="text-sm text-gray-300">Logo Saat Ini:</span>
                        <img src="{{ asset('storage/' . $existingLogo) }}" class="w-24 h-24 rounded mt-1">
                    </div>
                @endif

                <div class="flex">
                    <flux:spacer />
                    <flux:button type="submit" variant="primary">Simpan Perubahan</flux:button>
                </div>
            </div>
        </form>
    </flux:modal>
</div>
