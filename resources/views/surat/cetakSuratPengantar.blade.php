<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Pengantar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
        }

        .text-center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .underline {
            text-decoration: underline;
        }

        .line {
            border-top: 3px solid black;
            margin: 5px 0;
        }

        .table-data td {
            padding: 4px 8px;
            vertical-align: top;
        }

        .logo {
            width: 80px;
            height: 100px;
            background-image: url('{{ $logoBase64 }}');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }
    </style>
</head>

<body>

    <table width="100%">
        <tr>
            <td width="80px">
                <div class="logo"></div>
            </td>
            <td style="text-align: center;">
                <div class="bold">PEMERINTAH KABUPATEN {{ strtoupper($surat->villageProfile->kabupaten_desa ?? '-') }}</div>
                <div class="bold">KECAMATAN {{ strtoupper($surat->villageProfile->kecamatan_desa ?? '-') }}</div>
                <div class="bold">DESA {{ strtoupper($surat->villageProfile->nama_desa ?? '-') }}</div>
                <div>Alamat: {{ $surat->villageProfile->alamat_kantor_desa ?? '-' }}, Telp. {{ $surat->villageProfile->telepon_desa ?? '-' }}</div>
            </td>
        </tr>
    </table>

    <br>
    <div class="line"></div>
    <br>
    <div class="text-center">
        <div class="bold underline">SURAT PENGANTAR</div>
        <div>Nomor: {{ $surat->nomor }}</div>
    </div>

    <br>

    <p>Yang bertanda tangan di bawah ini Kepala Desa {{ $surat->villageProfile->nama_desa ?? '-' }}, Kecamatan {{ $surat->villageProfile->kecamatan_desa ?? '-' }}, Kabupaten {{ $surat->villageProfile->kabupaten_desa ?? '-' }}, dengan ini menerangkan bahwa:</p>

    <table class="table-data">
        <tr>
            <td>Nama</td>
            <td>: {{ $surat->nama }}</td>
        </tr>
        <tr>
            <td>Tempat, Tgl Lahir</td>
            <td>: {{ $surat->tempat_lahir }}, {{ $surat->formatted_tanggal_lahir }}</td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>: {{ $surat->jenis_kelamin }}</td>
        </tr>
        <tr>
            <td>Status Perkawinan</td>
            <td>: {{ $surat->status_perkawinan }}</td>
        </tr>
        <tr>
            <td>Agama</td>
            <td>: {{ $surat->agama }}</td>
        </tr>
        <tr>
            <td>Pekerjaan</td>
            <td>: {{ $surat->pekerjaan }}</td>
        </tr>
        <tr>
            <td>NIK</td>
            <td>: {{ $surat->nik }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>: {{ $surat->alamat }}</td>
        </tr>
    </table>

    <br>
    @switch($surat->jenis_surat)
    @case('Surat Pengantar SKCK')
    @case('Surat Pengantar Pembuatan KTP')
    @case('Surat Pengantar KK')
    <p>Adalah benar yang bersangkutan berdomisili di wilayah Desa {{ $surat->villageProfile->nama_desa ?? '-' }}.</p>
    <p>Surat pengantar ini diberikan untuk : <strong>{{ $surat->keperluan }}</strong></p>
    @break

    @case('Surat Pengantar Nikah')
    <p>Adalah benar yang bersangkutan merupakan warga Desa {{ $surat->villageProfile->nama_desa ?? '-' }} dan belum pernah menikah.</p>
    <p>Surat pengantar ini diberikan untuk : <strong>{{ $surat->keperluan }}</strong></p>
    @break
    @endswitch

    <p>Demikian surat pengantar ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>

    <br><br>

    <table width="100%" style="margin-top: 30px;">
        <tr>
            <td width="50%" class="text-left align-top">
                <p>Scan QR Code di bawah ini untuk verifikasi keaslian surat:</p>
                <img src="data:image/png;base64,{{ $qrCode }}" width="120" alt="QR Code">
            </td>

            <td width="50%" class="text-center align-top">
                {{ $surat->villageProfile->nama_desa ?? '-' }}, {{ $surat->formatted_tanggal_surat }}<br>
                Kepala Desa {{ $surat->villageProfile->nama_desa ?? '-' }},
                <br><br><br><br>
                <u>{{ $surat->villageProfile->nama_kepala_desa ?? '-' }}</u>
            </td>
        </tr>
    </table>

</body>

</html>
