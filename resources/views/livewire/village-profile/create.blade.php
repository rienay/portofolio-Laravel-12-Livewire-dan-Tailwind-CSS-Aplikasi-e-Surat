<div>
    <flux:modal name="create-village-profile" class="md:w-900">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Tambah Profil Desa</flux:heading>
                <flux:text class="mt-2">Silakan isi detail informasi profil desa baru.</flux:text>
            </div>

            <flux:input
                label="Kabupaten"
                wire:model="kabupaten_desa"
                placeholder="Masukkan Nama Kabupaten"
            />
            <flux:input
                label="Kecamatan"
                wire:model="kecamatan_desa"
                placeholder="Masukkan Nama Kecamatan"
            />
            <flux:input
                label="Nama Desa"
                wire:model="nama_desa"
                placeholder="Masukkan Nama Desa"
            />
            <flux:input
                label="Alamat Kantor"
                wire:model="alamat_kantor_desa"
                placeholder="Masukkan Alamat Kantor Desa"
            />
            <flux:input
                label="Telepon"
                wire:model="telepon_desa"
                placeholder="Masukkan Nomor Telepon"
            />
            <flux:input
                label="Nama Kepala Desa"
                wire:model="nama_kepala_desa"
                placeholder="Masukkan Nama Kepala Desa"
            />
            <flux:input
                type="file"
                wire:model="logo_desa"
                label="Logo Desa"
            />
            @if ($logo_desa)
                <img src="{{ $logo_desa->temporaryUrl() }}" class="w-24 h-24 rounded mt-2" />
            @endif

            <div class="flex">
                <flux:spacer />
                <flux:button
                    type="submit"
                    variant="primary"
                    wire:click="save"
                >
                    Simpan Profil
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>
