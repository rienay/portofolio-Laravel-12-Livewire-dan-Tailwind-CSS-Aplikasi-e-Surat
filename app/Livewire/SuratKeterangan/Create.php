<?php

namespace App\Livewire\SuratKeterangan;

use App\Models\VillageProfile;
use App\Models\Letter;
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
            'Surat Keterangan Domisili' => 'SKD',
            'Surat Keterangan Tidak Mampu' => 'SKTM',
            'Surat Keterangan Usaha' => 'SKU',
            'Surat Keterangan Belum Menikah' => 'SKBM',
            'Surat Keterangan Penghasilan' => 'SKP',
            'Surat Keterangan Kematian' => 'SKK',
            'Surat Keterangan Kepemilikan Tanah' => 'SKKT',
            'Surat Keterangan Kehilangan' => 'SKH',
            'Surat Keterangan Ahli Waris' => 'SKAW',
            'Surat Keterangan Pindah' => 'SKP',
            default => 'SK',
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
        $this->dispatch('suratKeteranganCreated');
        Flux::modal('create-surat-keterangan')->close();

        session()->flash('success', 'Surat keterangan berhasil ditambahkan.');
        $this->redirectRoute('statement-letters.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.surat-keterangan.create');
    }
}
