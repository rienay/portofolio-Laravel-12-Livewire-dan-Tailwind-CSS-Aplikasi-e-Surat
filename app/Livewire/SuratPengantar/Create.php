<?php

namespace App\Livewire\SuratPengantar;

use App\Models\Letter;
use App\Models\VillageProfile;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Flux\Flux;
use Carbon\Carbon;

class Create extends Component
{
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

    public function mount()
    {
        $this->desa_profile_id = VillageProfile::first()?->id;
        $this->tanggal_surat = Carbon::now()->format('Y-m-d');
        $this->tahun = Carbon::now()->year;
    }

    protected $rules = [
        'jenis_surat' => 'required|string|max:100',
        'nama' => 'required|string|max:100',
        'tempat_lahir' => 'required|string|max:100',
        'tanggal_lahir' => 'required|date',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'status_perkawinan' => 'required|string|max:50',
        'agama' => 'required|string|max:50',
        'pekerjaan' => 'required|string|max:100',
        'nik' => 'required|string|max:20',
        'alamat' => 'required|string|max:255',
        'keperluan' => 'required|string|max:255',
        'tanggal_surat' => 'required|date',
    ];

    protected function generateNomorSurat()
    {
        $desa = VillageProfile::find($this->desa_profile_id);
        $namaDesa = strtoupper(str_replace(' ', '', $desa?->desa ?? 'DESA'));

        $jenisSuratKode = match ($this->jenis_surat) {
            'Surat Pengantar SKCK' => 'SP-SKCK',
            'Surat Pengantar Pembuatan KTP' => 'SP-KTP',
            'Surat Pengantar KK' => 'SP-KK',
            'Surat Pengantar Nikah' => 'SP-NK',
            default => 'SP',
        };


        $bulan = now()->format('m');
        $tahun = now()->format('Y');

        $count = Letter::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count() + 1;

        $nomorUrut = str_pad($count, 3, '0', STR_PAD_LEFT);

        return "{$nomorUrut}/{$jenisSuratKode}/DS-{$namaDesa}/{$bulan}/{$tahun}";
    }

    public function save()
    {
        $this->validate();

        $nomorSurat = $this->generateNomorSurat();

        Letter::create([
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
            'nomor' => $nomorSurat,
            'tahun' => $this->tahun,
            'keperluan' => $this->keperluan,
            'tanggal_surat' => $this->tanggal_surat,
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        $this->reset();
        $this->dispatch('suratPengantarCreated');
        Flux::modal('create-surat-pengantar')->close();

        session()->flash('success', 'Surat pengantar berhasil ditambahkan.');
        $this->redirectRoute('introduction-letters.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.surat-pengantar.create');
    }
}
