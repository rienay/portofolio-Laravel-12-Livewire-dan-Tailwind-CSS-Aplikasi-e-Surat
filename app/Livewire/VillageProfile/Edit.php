<?php

namespace App\Livewire\VillageProfile;

use App\Models\VillageProfile;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public $villageProfileId;
    public $kabupaten_desa;
    public $kecamatan_desa;
    public $nama_desa;
    public $alamat_kantor_desa;
    public $telepon_desa;
    public $nama_kepala_desa;
    public $logo_desa;
    public $existingLogo;

    #[On('edit-village-profile')]
    public function edit($id)
    {
        $village = VillageProfile::findOrFail($id);

        $this->villageProfileId = $village->id;
        $this->kabupaten_desa = $village->kabupaten_desa;
        $this->kecamatan_desa = $village->kecamatan_desa;
        $this->nama_desa = $village->nama_desa;
        $this->alamat_kantor_desa = $village->alamat_kantor_desa;
        $this->telepon_desa = $village->telepon_desa;
        $this->nama_kepala_desa = $village->nama_kepala_desa;
        $this->existingLogo = $village->logo_desa;

        Flux::modal('edit-village-profile')->show();
    }

    public function update()
    {
        $this->validate([
            'kabupaten_desa' => 'required|string|max:100',
            'kecamatan_desa' => 'required|string|max:100',
            'nama_desa' => 'required|string|max:100',
            'alamat_kantor_desa' => 'required|string|max:255',
            'telepon_desa' => 'nullable|string|max:30',
            'nama_kepala_desa' => 'required|string|max:100',
            'logo_desa' => 'nullable|image|max:2048',
        ]);

        $logoPath = $this->existingLogo;

        if ($this->logo_desa) {
            if ($this->existingLogo && Storage::disk('public')->exists($this->existingLogo)) {
                Storage::disk('public')->delete($this->existingLogo);
            }
            $logoPath = $this->logo_desa->store('village_logos', 'public');
        }

        VillageProfile::where('id', $this->villageProfileId)->update([
            'kabupaten_desa' => $this->kabupaten_desa,
            'kecamatan_desa' => $this->kecamatan_desa,
            'nama_desa' => $this->nama_desa,
            'alamat_kantor_desa' => $this->alamat_kantor_desa,
            'telepon_desa' => $this->telepon_desa,
            'nama_kepala_desa' => $this->nama_kepala_desa,
            'logo_desa' => $logoPath,
        ]);

        session()->flash('success', 'Profil desa berhasil diperbarui.');

        Flux::modal('edit-village-profile')->close();

        $this->reset();

        $this->redirectRoute('village-profile.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.village-profile.edit');
    }
}
