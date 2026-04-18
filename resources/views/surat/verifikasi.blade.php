@extends('components.layouts.verif')

@section('content')
    <div class="min-h-screen bg-gray-100 py-10">
        <div class="max-w-xl mx-auto bg-white shadow-md rounded-xl p-6">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-gray-800">Verifikasi Surat</h1>
                <p class="text-sm text-gray-500">Hasil verifikasi data surat dari sistem e-Surat, Desa
                    {{ $surat->villageProfile->nama_desa ?? '-' }}, Kecamatan
                    {{ $surat->villageProfile->kecamatan_desa ?? '-' }}, Kabupaten
                    {{ $surat->villageProfile->kabupaten_desa ?? '-' }}.</p>
            </div>

            <div class="space-y-4">
                <div class="flex justify-between">
                    <span class="font-medium text-gray-700">Nomor Surat</span>
                    <span class="text-gray-900">{{ $surat->nomor }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium text-gray-700">Nama</span>
                    <span class="text-gray-900">{{ $surat->nama }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium text-gray-700">Keperluan</span>
                    <span class="text-gray-900">{{ $surat->keperluan }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-700">Status</span>
                    @if ($surat->status === 'approve')
                        <span class="px-3 py-1 text-sm font-semibold text-green-700 bg-green-100 rounded-full">Valid</span>
                    @else
                        <span class="px-3 py-1 text-sm font-semibold text-red-700 bg-red-100 rounded-full">Belum
                            Disetujui</span>
                    @endif
                </div>
                <div class="flex justify-between">
                    <span class="font-medium text-gray-700">Di setujui oleh</span>
                    <span class="text-gray-900">
                        {{ $surat->approvedByUser->name ?? '-' }}
                    </span>
                </div>
            </div>

            <div class="mt-8 text-center">
                <a href="{{ url('/') }}"
                    class="inline-block px-4 py-2 text-white bg-orange-600 rounded hover:bg-orange-700 transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
@endsection
