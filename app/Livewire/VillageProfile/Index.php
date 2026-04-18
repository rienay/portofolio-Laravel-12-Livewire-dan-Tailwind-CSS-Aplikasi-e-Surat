<?php

namespace App\Livewire\VillageProfile;

use Livewire\Component;
use App\Models\VillageProfile;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithPagination;

    public $villageProfileId;

    public function edit($id)
    {
        $this->dispatch('edit-village-profile', $id);
    }

    public function delete($id)
    {
        $this->villageProfileId = $id;
        Flux::modal('delete-village-profile')->show();
    }

    public function deleteVillageProfile()
    {
        $village = VillageProfile::findOrFail($this->villageProfileId);

        // Hapus logo jika ada
        if ($village->logo && Storage::disk('public')->exists($village->logo)) {
            Storage::disk('public')->delete($village->logo);
        }

        $village->delete();

        Flux::modal('delete-village-profile')->close();
        session()->flash('success', 'Profil Desa berhasil dihapus.');
    }

    #[Title('Profil Desa')]
    public function render()
    {
        $villageProfiles = VillageProfile::orderBy('created_at', 'desc')->paginate(5);

        return view('livewire.village-profile.index', [
            'villageProfiles' => $villageProfiles,
        ]);
    }
}
