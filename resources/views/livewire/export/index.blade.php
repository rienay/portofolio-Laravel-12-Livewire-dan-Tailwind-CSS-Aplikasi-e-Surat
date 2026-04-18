<div class="p-4 space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <flux:heading size="xl" level="1">{{ __('Export Surat') }}</flux:heading>
            <flux:subheading size="lg">{{ __('Ekspor data berdasarkan rentang tanggal atau bulan') }}
            </flux:subheading>
        </div>

        <div class="flex justify-start md:justify-end">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item href="{{ route('dashboard') }}" separator="slash">Home</flux:breadcrumbs.item>
                <flux:breadcrumbs.item separator="slash">Export Data</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>
    </div>
    @if ($alertMessage)
        <div class="rounded bg-red-100 border border-red-400 text-red-700 px-4 py-3">
            {{ $alertMessage }}
        </div>
    @endif
    <flux:separator variant="subtle" />
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium">Dari Tanggal</label>
            <input type="date" wire:model="from_date" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium">Sampai Tanggal</label>
            <input type="date" wire:model="to_date" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium">Atau Bulan</label>
            <input type="month" wire:model="month" class="w-full border rounded px-3 py-2">
        </div>
    </div>

    <div>
        <flux:button wire:click="export" class="mt-3">Export Data</flux:button>
    </div>
</div>
