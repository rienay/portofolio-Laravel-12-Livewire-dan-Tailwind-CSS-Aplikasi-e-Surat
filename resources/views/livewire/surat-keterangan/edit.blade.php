<div>
    <flux:modal name="edit-surat-keterangan" class="w-full max-w-4xl">
        <form wire:submit.prevent="update">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Edit Surat Keterangan</flux:heading>
                    <flux:text class="mt-2">Silakan ubah informasi surat keterangan.</flux:text>
                </div>

                <input type="hidden" wire:model.defer="desa_profile_id" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <flux:input label="Nama" wire:model.defer="nama" placeholder="Masukkan Nama" />
                    <flux:input label="Tempat Lahir" wire:model.defer="tempat_lahir" placeholder="Masukkan Tempat Lahir" />

                    <flux:input type="date" label="Tanggal Lahir" wire:model.defer="tanggal_lahir" />
                    <flux:select label="Jenis Kelamin" wire:model.defer="jenis_kelamin">
                        <flux:select.option value="">-- Pilih --</flux:select.option>
                        <flux:select.option value="Laki-laki">Laki-laki</flux:select.option>
                        <flux:select.option value="Perempuan">Perempuan</flux:select.option>
                    </flux:select>

                    <flux:select label="Status Perkawinan" wire:model.defer="status_perkawinan">
                        <flux:select.option value="">-- Pilih --</flux:select.option>
                        <flux:select.option value="Belum Kawin">Belum Kawin</flux:select.option>
                        <flux:select.option value="Kawin">Kawin</flux:select.option>
                        <flux:select.option value="Duda">Duda</flux:select.option>
                        <flux:select.option value="Janda">Janda</flux:select.option>
                    </flux:select>
                    <flux:input label="Agama" wire:model.defer="agama" placeholder="Masukkan Agama" />

                    <flux:input label="Pekerjaan" wire:model.defer="pekerjaan" placeholder="Masukkan Pekerjaan" />
                    <flux:input label="NIK" wire:model.defer="nik" placeholder="Masukkan NIK" />

                    <flux:select wire:model.defer="jenis_surat" label="Jenis Surat" placeholder="Pilih Jenis Surat">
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
                </div>

                <flux:textarea label="Alamat" wire:model.defer="alamat" placeholder="Masukkan Alamat" />
                <flux:textarea label="Keperluan" wire:model.defer="keperluan" placeholder="Masukkan Keperluan" />

                <div class="flex">
                    <flux:spacer />
                    <flux:button type="submit" variant="primary">Simpan Perubahan</flux:button>
                </div>
            </div>
        </form>
    </flux:modal>
</div>
