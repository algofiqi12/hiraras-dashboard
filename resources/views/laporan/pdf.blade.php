<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan — Hirara's Coffee</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 0;
            padding: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px double #333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 20px;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #666;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 3px 0;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .data-table th {
            background-color: #f2f2f2;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        .data-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .fw-bold {
            font-weight: bold;
        }
        .summary-box {
            background-color: #fafafa;
            border: 1px solid #ddd;
            padding: 12px;
            margin-bottom: 25px;
        }
        .summary-title {
            font-size: 13px;
            font-weight: bold;
            margin-top: 0;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .footer-note {
            text-align: center;
            font-size: 10px;
            color: #777;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>HIRARA'S COFFEE</h2>
        <p>Specialty Roastery & Cafe</p>
        <p style="margin-top: 5px; font-weight: bold; color: #333;">LAPORAN PENJUALAN TRANSAKSI</p>
    </div>

    <table class="info-table">
        <tr>
            <td style="width: 15%;">Periode Laporan:</td>
            <td style="font-weight: bold;">
                {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            </td>
            <td style="width: 20%; text-align: right;">Tanggal Cetak:</td>
            <td style="width: 20%; text-align: right; font-weight: bold;">
                {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} WIB
            </td>
        </tr>
    </table>

    <div class="summary-box">
        <div class="summary-title">Ringkasan Penjualan Periode</div>
        <table style="width: 100%;">
            <tr>
                <td style="width: 33%;">Total Pendapatan: <strong style="font-size: 12px; color: #D97736;">Rp {{ number_format($totalOmset, 0, ',', '.') }}</strong></td>
                <td style="width: 33%; text-align: center;">Total Transaksi: <strong>{{ $totalTransaksi }} Selesai</strong></td>
                <td style="width: 33%; text-align: right;">Rata-rata / Trx: <strong>Rp {{ number_format($totalTransaksi > 0 ? $totalOmset / $totalTransaksi : 0, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 18%;">Kode Trx</th>
                <th style="width: 17%;">Tanggal & Jam</th>
                <th style="width: 20%;">Kasir</th>
                <th style="width: 15%;">Metode</th>
                <th class="text-right" style="width: 20%;">Total Belanja</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $t)
            <tr>
                <td class="fw-bold">{{ $t->kode_transaksi }}</td>
                <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $t->kasir->name ?? '-' }}</td>
                <td class="text-center" style="text-transform: uppercase;">{{ $t->metode_pembayaran }}</td>
                <td class="text-right fw-bold">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center" style="padding: 20px; color: #777;">
                    Tidak ada data transaksi selesai dalam periode ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-note">
        <p>Laporan ini dibuat otomatis oleh Sistem POS Hirara's Coffee.</p>
    </div>

</body>
</html>
