<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class CetakController extends Controller
{
    public function cetakKeterangan($uuid)
    {
        $user = auth()->user();

        $query = Letter::with(['villageProfile', 'user'])->where('uuid', $uuid);

        if (! $user->hasRole('admin')) {
            $query->where('user_id', $user->id);
        }

        $surat = $query->firstOrFail();

        if ($surat->status !== 'approve') {
            abort(403, 'Surat belum disetujui dan tidak bisa dicetak.');
        }

        $surat->formatted_tanggal_lahir = Carbon::parse($surat->tanggal_lahir)->translatedFormat('d F Y');
        $surat->formatted_tanggal_surat = Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y');

        $logoBase64 = null;
        $logoPath = null;

        if ($surat->villageProfile?->logo_desa && Storage::disk('public')->exists($surat->villageProfile->logo_desa)) {
            $logoPath = Storage::disk('public')->path($surat->villageProfile->logo_desa);
        } else {
            $fallbackPath = public_path('images/logo.png');
            if (file_exists($fallbackPath)) {
                $logoPath = $fallbackPath;
            }
        }

        if ($logoPath && file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = file_get_contents($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $urlVerifikasi = route('verifikasi.surat', ['uuid' => $surat->uuid]);
        $qrCode = base64_encode(
            QrCode::format('png')->size(150)->generate($urlVerifikasi)
        );

        $pdf = Pdf::loadView('surat.cetakSuratKeterangan', [
            'surat' => $surat,
            'logoBase64' => $logoBase64,
            'qrCode' => $qrCode,
        ])
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
            ]);

        return $pdf->stream('surat-keterangan.pdf');
    }

    public function verifikasi($uuid)
    {
        $surat = Letter::with('villageProfile')
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('surat.verifikasi', [
            'surat' => $surat,
        ]);
    }

    public function cetakPengantar($uuid)
    {
        $user = auth()->user();

        $query = Letter::with(['villageProfile', 'user'])
            ->where('uuid', $uuid)
            ->whereIn('jenis_surat', [
                'Surat Pengantar SKCK',
                'Surat Pengantar Pembuatan KTP',
                'Surat Pengantar KK',
                'Surat Pengantar Nikah',
            ]);

        if (! $user->hasRole('admin')) {
            $query->where('user_id', $user->id);
        }

        $surat = $query->firstOrFail();

        if ($surat->status !== 'approve') {
            abort(403, 'Surat belum disetujui dan tidak bisa dicetak.');
        }

        $surat->formatted_tanggal_lahir = Carbon::parse($surat->tanggal_lahir)->translatedFormat('d F Y');
        $surat->formatted_tanggal_surat = Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y');

        $logoBase64 = null;
        $logoPath = null;

        if ($surat->villageProfile?->logo_desa && Storage::disk('public')->exists($surat->villageProfile->logo_desa)) {
            $logoPath = Storage::disk('public')->path($surat->villageProfile->logo_desa);
        } else {
            $fallbackPath = public_path('images/logo.png');
            if (file_exists($fallbackPath)) {
                $logoPath = $fallbackPath;
            }
        }

        if ($logoPath && file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = file_get_contents($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $urlVerifikasi = route('verifikasi.surat', ['uuid' => $surat->uuid]);
        $qrCode = base64_encode(
            QrCode::format('png')->size(150)->generate($urlVerifikasi)
        );

        $pdf = Pdf::loadView('surat.cetakSuratPengantar', [
            'surat' => $surat,
            'logoBase64' => $logoBase64,
            'qrCode' => $qrCode,
        ])
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
            ]);

        return $pdf->stream('surat-pengantar.pdf');
    }
}
