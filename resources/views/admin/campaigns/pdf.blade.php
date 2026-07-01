<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Campaign Iklan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111;
        }

        .kop {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        .kop h2, .kop h3, .kop p {
            margin: 0;
        }

        .kop h2 {
            font-size: 18px;
            letter-spacing: .4px;
        }

        .kop h3 {
            font-size: 14px;
            margin-top: 3px;
        }

        .judul {
            text-align: center;
            margin: 16px 0 12px;
        }

        .summary-table {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }

        .summary-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        .summary-label {
            font-size: 10px;
            color: #333;
        }

        .summary-value {
            font-size: 13px;
            font-weight: bold;
            margin-top: 2px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table.data, table.data th, table.data td {
            border: 1px solid #000;
        }

        table.data th {
            background-color: #e9ecef;
            text-align: center;
        }

        table.data th, table.data td {
            padding: 6px;
            vertical-align: middle;
        }

        img {
            width: 90px;
            height: 60px;
            object-fit: cover;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .footer-note {
            margin-top: 10px;
            font-size: 10px;
            color: #333;
        }
    </style>
</head>
<body>

<div class="kop">
    <h2>UNIVERSITAS PAMULANG</h2>
    <h3>FAKULTAS ILMU KOMPUTER - PROGRAM STUDI SISTEM INFORMASI S-1</h3>
    <p>Ujian Akhir Semester Rekayasa Web Tahun Akademik 2025/2026</p>
</div>

<div class="judul">
    <h3>LAPORAN DATA CAMPAIGN IKLAN</h3>
</div>

<table class="summary-table">
    <tr>
        <td>
            <div class="summary-label">Total Campaign</div>
            <div class="summary-value">{{ $summary['totalCampaign'] }}</div>
        </td>
        <td>
            <div class="summary-label">Total Platform</div>
            <div class="summary-value">{{ $summary['totalPlatform'] }}</div>
        </td>
        <td>
            <div class="summary-label">Total Biaya</div>
            <div class="summary-value">Rp {{ number_format($summary['totalBiaya'], 0, ',', '.') }}</div>
        </td>
        <td>
            <div class="summary-label">Rata-rata Biaya</div>
            <div class="summary-value">Rp {{ number_format($summary['rataBiaya'], 0, ',', '.') }}</div>
        </td>
    </tr>
</table>

<table class="data">
    <thead>
        <tr>
            <th width="4%">No</th>
            <th width="12%">ID Campaign</th>
            <th width="14%">Gambar</th>
            <th>Nama Produk</th>
            <th width="14%">Platform</th>
            <th width="12%">Durasi</th>
            <th width="16%">Biaya</th>
        </tr>
    </thead>

    <tbody>
        @forelse($campaigns as $campaign)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $campaign->id_campaign }}</td>
                <td class="text-center">
                    @php
                        $imagePath = $campaign->gambar ? public_path('storage/' . $campaign->gambar) : null;
                    @endphp

                    @if($imagePath && file_exists($imagePath))
                        <img src="{{ $imagePath }}" alt="{{ $campaign->nama_produk }}">
                    @else
                        Tidak ada
                    @endif
                </td>
                <td>{{ $campaign->nama_produk }}</td>
                <td>{{ $campaign->platform }}</td>
                <td>{{ $campaign->durasi }}</td>
                <td class="text-right">Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada data campaign.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<p class="footer-note">Laporan ini dicetak otomatis dari aplikasi CRUD Data Campaign Iklan.</p>

<br><br>
<table style="width: 35%; float: right; border: 0;">
    <tr style="border: 0;">
        <td style="border: 0; text-align: center;">Tangerang Selatan, {{ date('d-m-Y') }}</td>
    </tr>
    <tr style="border: 0;">
        <td style="border: 0; height: 60px;"></td>
    </tr>
    <tr style="border: 0;">
        <td style="border: 0; text-align: center; font-weight: bold;">Admin</td>
    </tr>
</table>

</body>
</html>
