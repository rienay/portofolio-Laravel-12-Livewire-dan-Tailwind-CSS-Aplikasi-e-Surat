<?php

namespace App\Livewire\SuratKeterangan;

use App\Models\Letter;
use App\Models\VillageProfile;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;
use Flux\Flux;

class Edit extends Component
{
    public $suratKeteranganId;

    public $desa_profile_id;
    public $nama;
    public $tempat_lahir;
    public $tanggal_lahir;
    public $jenis_kelamin;
    public $status_perkawinan;
    public $agama;
    public $pekerjaan;
    public $nik;
    public $alamat;
    public $nomor;
    public $tahun;
    public $keperluan;
    public $tanggal_surat;

    public $jenis_surat;

    public $desaProfiles = [];

    #[On('edit-surat-keterangan')]
    public function edit($id)
    {
        $surat = Letter::findOrFail($id);

        $this->suratKeteranganId = $surat->id;
        $this->desa_profile_id = $surat->desa_profile_id;
        $this->jenis_surat = $surat->jenis_surat;
        $this->nama = $surat->nama;
        $this->tempat_lahir = $surat->tempat_lahir;
        $this->tanggal_lahir = $surat->tanggal_lahir;
        $this->jenis_kelamin = $surat->jenis_kelamin;
        $this->status_perkawinan = $surat->status_perkawinan;
        $this->agama = $surat->agama;
        $this->pekerjaan = $surat->pekerjaan;
        $this->nik = $surat->nik;
        $this->alamat = $surat->alamat;
        $this->nomor = $surat->nomor;
        $this->tahun = $surat->tahun;
        $this->keperluan = $surat->keperluan;
        $this->tanggal_surat = $surat->tanggal_surat;

        $this->desaProfiles = VillageProfile::all();

        Flux::modal('edit-surat-keterangan')->show();
    }

    public function update()
    {
        $this->validate([
            'desa_profile_id' => 'required|exists:village_profiles,id',
            'jenis_surat' => 'required|string|max:100',
            'nama' => 'required|string|max:100',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string',
            'status_perkawinan' => 'required|string',
            'agama' => 'required|string|max:50',
            'pekerjaan' => 'required|string|max:100',
            'nik' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'nomor' => 'required|string|max:30',
            'tahun' => 'required|numeric',
            'keperluan' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
        ]);

        Letter::where('id', $this->suratKeteranganId)->update([
            'desa_profile_id' => $this->desa_profile_id,
            'jenis_surat' => $this->jenis_surat,
            'nama' => $this->nama,
            'tempat_lahir' => $this->tempat_lahir,
            'tanggal_lahir' => $this->tanggal_lahir,
            'jenis_kelamin' => $this->jenis_kelamin,
            'status_perkawinan' => $this->status_perkawinan,
            'agama' => $this->agama,
            'pekerjaan' => $this->pekerjaan,
            'nik' => $this->nik,
            'alamat' => $this->alamat,
            'nomor' => $this->nomor,
            'tahun' => $this->tahun,
            'keperluan' => $this->keperluan,
            'tanggal_surat' => $this->tanggal_surat,
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        session()->flash('success', 'Surat keterangan berhasil diperbarui.');

        Flux::modal('edit-surat-keterangan')->close();

        $this->reset();

        $this->redirectRoute('statement-letters.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.surat-keterangan.edit', [
            'desaProfiles' => VillageProfile::all(),
        ]);
    }
}
