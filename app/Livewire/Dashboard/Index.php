<?php

namespace App\Livewire\Dashboard;

use App\Models\User;
use App\Models\Letter;
use Livewire\Component;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Title;

class Index extends Component
{
    public $jumlahPengguna;
    public $jumlahDokumen;
    public $jumlahDisetujui;
    public $jumlahDitolak;
    public $jumlahHariIni;
    public $disetujuiHariIni;
    public $totalBulanIni;
    public $recentRequests = [];

    public function mount()
    {
        $this->jumlahPengguna = User::count();
        $this->jumlahDokumen = Letter::count();
        $this->jumlahDisetujui = Letter::where('status', 'approve')->count();
        $this->jumlahDitolak = Letter::where('status', 'cancel')->count();

        $this->jumlahHariIni = Letter::whereDate('created_at', Carbon::today())->count();
        $this->disetujuiHariIni = Letter::where('status', 'approve')->whereDate('created_at', Carbon::today())->count();

        $this->recentRequests = Letter::with('user')
            ->latest()
            ->take(5)
            ->get();
        $this->totalBulanIni = Letter::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
    }
    #[Title('Dashboard')]
    public function render()
    {
        return view('livewire.dashboard.index', [
            'jumlahPengguna' => $this->jumlahPengguna,
            'jumlahDokumen' => $this->jumlahDokumen,
            'jumlahDisetujui' => $this->jumlahDisetujui,
            'jumlahDitolak' => $this->jumlahDitolak,
            'jumlahHariIni' => $this->jumlahHariIni,
            'disetujuiHariIni' => $this->disetujuiHariIni,
            'totalBulanIni' => $this->totalBulanIni,
            'recentRequests' => $this->recentRequests,
        ]);
    }
}
