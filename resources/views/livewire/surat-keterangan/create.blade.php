<div>
    <flux:modal name="create-surat-keterangan" class="w-full max-w-4xl">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Tambah Surat Keterangan</flux:heading>
                <flux:text class="mt-2">Silakan isi informasi surat keterangan.</flux:text>
            </div>

            <input type="hidden" wire:model="desa_profile_id">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <flux:input label="Nama Lengkap" wire:model="nama" placeholder="Masukkan Nama Lengkap" />
                <flux:input label="Tempat Lahir" wire:model="tempat_lahir" placeholder="Masukkan Tempat Lahir" />

                <flux:input type="date" label="Tanggal Lahir" wire:model="tanggal_lahir" />
                <flux:select wire:model="jenis_kelamin" label="Jenis Kelamin" placeholder="Pilih Jenis Kelamin">
                    <flux:select.option value="">-- Pilih --</flux:select.option>
                    <flux:select.option value="Laki-laki">Laki-laki</flux:select.option>
                    <flux:select.option value="Perempuan">Perempuan</flux:select.option>
                </flux:select>

                <flux:select wire:model="status_perkawinan" label="Status Perkawinan" placeholder="Pilih Status">
                    <flux:select.option value="">-- Pilih --</flux:select.option>
                    <flux:select.option value="Belum Kawin">Belum Kawin</flux:select.option>
                    <flux:select.option value="Kawin">Kawin</flux:select.option>
                    <flux:select.option value="Duda">Duda</flux:select.option>
                    <flux:select.option value="Janda">Janda</flux:select.option>
                </flux:select>
                <flux:input label="Agama" wire:model="agama" placeholder="Masukkan Agama" />

                <flux:input label="Pekerjaan" wire:model="pekerjaan" placeholder="Masukkan Pekerjaan" />
                <flux:input label="NIK" wire:model="nik" placeholder="Masukkan Nomor Induk Kependudukan" />

                <flux:input label="Alamat" wire:model="alamat" placeholder="Masukkan Alamat Lengkap" />
                <flux:select wire:model="jenis_surat" label="Jenis Surat" placeholder="Pilih Jenis Surat">
                    <flux:select.option value="">-- Pilih --</flux:select.option>
                    <flux:select.option value="Surat Keterangan Domisili">Surat Keterangan Domisili</flux:select.option>
                    <flux:select.option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu (SKTM)</flux:select.option>
                    <flux:select.option value="Surat Keterangan Usaha">Surat Keterangan Usaha (SKU)</flux:select.option>
                    <flux:select.option value="Surat Keterangan Belum Menikah">Surat Keterangan Belum Menikah</flux:select.option>
                    <flux:select.option value="Surat Keterangan Penghasilan">Surat Keterangan Penghasilan</flux:select.option>
                    <flux:select.option value="Surat Keterangan Kematian">Surat Keterangan Kematian</flux:select.option>
                    <flux:select.option value="Surat Keterangan Kepemilikan Tanah">Surat Keterangan Kepemilikan Tanah</flux:select.option>
                    <flux:select.option value="Surat Keterangan Kehilangan">Surat Keterangan Kehilangan</flux:select.option>
                    <flux:select.option value="Surat Keterangan Ahli Waris">Surat Keterangan Ahli Waris</flux:select.option>
                    <flux:select.option value="Surat Keterangan Pindah">Surat Keterangan Pindah</flux:select.option>
                </flux:select>
                <flux:textarea label="Keperluan" wire:model="keperluan" placeholder="Masukkan Keperluan Surat" />

            </div>

            <div class="flex justify-end pt-4">
                <flux:button type="submit" variant="primary" wire:click="save">
                    Simpan Surat
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>
