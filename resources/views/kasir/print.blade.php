<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $transaksi->kode_transaksi }}</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 10px;
            width: 78mm;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .border-line {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        .table-items {
            width: 100%;
            border-collapse: collapse;
        }
        .table-items td {
            padding: 2px 0;
            vertical-align: top;
        }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 15px; text-align: center;">
        <button onclick="window.print()" style="padding: 8px 16px; font-weight: bold; cursor: pointer;">🖨️ Cetak Struk</button>
        <button onclick="window.close()" style="padding: 8px 16px; margin-left: 5px; cursor: pointer;">Tutup</button>
    </div>

    <div class="text-center">
        <h2 style="margin: 0; font-size: 16px;" class="fw-bold">HIRARA'S COFFEE</h2>
        <p style="margin: 2px 0; font-size: 11px;">Specialty Roastery & Cafe</p>
        <p style="margin: 2px 0; font-size: 10px;">Jl. Perkuliahan No. 12, Kota POS</p>
    </div>

    <div class="border-line"></div>

    <table style="width: 100%; font-size: 11px;">
        <tr>
            <td>No Trx:</td>
            <td class="text-right fw-bold">{{ $transaksi->kode_transaksi }}</td>
        </tr>
        <tr>
            <td>Tgl:</td>
            <td class="text-right">{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir:</td>
            <td class="text-right">{{ $transaksi->kasir->name ?? 'Kasir' }}</td>
        </tr>
    </table>

    <div class="border-line"></div>

    <table class="table-items" style="font-size: 11px;">
        @foreach($transaksi->detailTransaksi as $item)
        <tr>
            <td colspan="2" class="fw-bold">{{ $item->produk->nama_produk ?? 'Produk' }}</td>
        </tr>
        <tr>
            <td>{{ $item->qty }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="border-line"></div>

    <table style="width: 100%; font-size: 11px;">
        <tr>
            <td class="fw-bold">TOTAL:</td>
            <td class="text-right fw-bold" style="font-size: 13px;">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Metode:</td>
            <td class="text-right" style="text-transform: uppercase;">{{ $transaksi->metode_pembayaran }}</td>
        </tr>
        @if($transaksi->metode_pembayaran === 'cash')
        <tr>
            <td>Dibayar:</td>
            <td class="text-right">Rp {{ number_format($transaksi->jumlah_dibayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Kembali:</td>
            <td class="text-right">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
        </tr>
        @endif
    </table>

    <div class="border-line"></div>

    <div class="text-center" style="font-size: 10px; margin-top: 10px;">
        <p style="margin: 2px 0;">Terima Kasih Atas Kunjungan Anda!</p>
        <p style="margin: 2px 0;">~ Hirara's Coffee ~</p>
    </div>

</body>
</html>
