<?php

namespace App\Livewire\SuratPengantar;

use App\Models\Letter;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $suratPengantarId;

    public function edit($id)
    {
        $this->dispatch('edit-surat-pengantar', $id);
    }

    public function delete($id)
    {
        $this->suratPengantarId = $id;
        Flux::modal('delete-surat-pengantar')->show();
    }

    public function deleteSuratPengantar()
    {
        Letter::findOrFail($this->suratPengantarId)->delete();
        Flux::modal('delete-surat-pengantar')->close();
        session()->flash('success', 'Surat pengantar berhasil dihapus.');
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

    #[Title('Surat Pengantar')]
    public function render()
    {
        $jenisPengantar = [
            'Surat Pengantar SKCK',
            'Surat Pengantar Pembuatan KTP',
            'Surat Pengantar KK',
            'Surat Pengantar Nikah',
        ];
        if (Auth::user()->hasRole('admin')) {
            $suratPengantars = Letter::whereIn('jenis_surat', $jenisPengantar)
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } else {
            $suratPengantars = Letter::where('user_id', Auth::id())
                ->whereIn('jenis_surat', $jenisPengantar)
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        }

        return view('livewire.surat-pengantar.index', [
            'suratPengantars' => $suratPengantars,
        ]);
    }
}
