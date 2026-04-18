<?php

namespace App\Livewire\VillageProfile;

use App\Models\VillageProfile;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public $kabupaten_desa;
    public $kecamatan_desa;
    public $nama_desa;
    public $alamat_kantor_desa;
    public $telepon_desa;
    public $nama_kepala_desa;
    public $logo_desa;

    protected $rules = [
        'kabupaten_desa'       => 'required|string|max:100',
        'kecamatan_desa'       => 'required|string|max:100',
        'nama_desa'            => 'required|string|max:100',
        'alamat_kantor_desa'   => 'required|string|max:255',
        'telepon_desa'         => 'nullable|string|max:30',
        'nama_kepala_desa'     => 'required|string|max:100',
        'logo_desa'            => 'nullable|image|max:2048',
    ];

    public function save()
    {
        $this->validate();

        $logoPath = null;
        if ($this->logo_desa) {
            $logoPath = $this->logo_desa->store('village_logos', 'public');
        }

        VillageProfile::create([
            'kabupaten_desa'      => $this->kabupaten_desa,
            'kecamatan_desa'      => $this->kecamatan_desa,
            'nama_desa'           => $this->nama_desa,
            'alamat_kantor_desa'  => $this->alamat_kantor_desa,
            'telepon_desa'        => $this->telepon_desa,
            'nama_kepala_desa'    => $this->nama_kepala_desa,
            'logo_desa'           => $logoPath,
        ]);

        $this->reset();

        $this->dispatch('villageProfileCreated');
        Flux::modal('create-village-profile')->close();
        session()->flash('success', 'Profil desa berhasil ditambahkan.');

        $this->redirectRoute('village-profile.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.village-profile.create');
    }
}
