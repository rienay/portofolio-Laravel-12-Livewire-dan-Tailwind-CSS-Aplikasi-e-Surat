<?php

namespace App\Livewire\SuratKeterangan;

use App\Models\Letter;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;

class Index extends Component
{
    use WithPagination;

    public $suratKeteranganId;

    public function edit($id)
    {
        $this->dispatch('edit-surat-keterangan', $id);
    }

    public function delete($id)
    {
        $this->suratKeteranganId = $id;
        Flux::modal('delete-surat-keterangan')->show();
    }

    public function deleteSuratKeterangan()
    {
        Letter::findOrFail($this->suratKeteranganId)->delete();
        Flux::modal('delete-surat-keterangan')->close();
        session()->flash('success', 'Surat keterangan berhasil dihapus.');
    }
    public function updateStatus($id, $status)
    {
        $surat = Letter::findOrFail($id);
        $surat->status = $status;

        if ($status === 'approve') {
            $surat->approved_by = Auth::id();
        } else {
            $surat->approved_by = null;
        }

        $surat->save();

        session()->flash('success', 'Status berhasil diperbarui.');
    }

    #[Title('Surat Keterangan')]
    public function render()
    {
        $jenisKeterangan = [
            'Surat Keterangan Domisili',
            'Surat Keterangan Tidak Mampu',
            'Surat Keterangan Usaha (SKU)',
            'Surat Keterangan Belum Menikah',
            'Surat Keterangan Penghasilan',
            'Surat Keterangan Kematian',
            'Surat Keterangan Kepemilikan Tanah',
            'Surat Keterangan Kehilangan',
            'Surat Keterangan Ahli Waris',
            'Surat Keterangan Pindah',
        ];

        if (Auth::user()->hasRole('admin')) {
            $suratKeterangans = Letter::whereIn('jenis_surat', $jenisKeterangan)
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } else {
            $suratKeterangans = Letter::where('user_id', Auth::id())
                ->whereIn('jenis_surat', $jenisKeterangan)
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        }

        return view('livewire.surat-keterangan.index', [
            'suratKeterangans' => $suratKeterangans,
        ]);
    }
}
