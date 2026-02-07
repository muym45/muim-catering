<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $pemesanan->no_resi }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-info h1 {
            font-size: 28px;
            color: #1f2937;
            margin-bottom: 5px;
        }
        .company-info p {
            color: #6b7280;
            font-size: 14px;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-title h2 {
            font-size: 32px;
            color: #3b82f6;
            margin-bottom: 10px;
        }
        .invoice-meta {
            text-align: right;
            color: #6b7280;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .info-item {
            margin-bottom: 10px;
        }
        .info-label {
            font-weight: bold;
            color: #6b7280;
            margin-bottom: 5px;
        }
        .info-value {
            color: #1f2937;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background-color: #3b82f6;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        tr:last-child td {
            border-bottom: none;
        }
        .total-row {
            background-color: #f9fafb;
            font-weight: bold;
        }
        .total-label {
            text-align: right;
            padding-right: 20px;
        }
        .total-amount {
            color: #10b981;
            font-size: 20px;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-menunggu {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-proses {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .status-kirim {
            background-color: #ffedd5;
            color: #c2410c;
        }
        .status-selesai {
            background-color: #dcfce7;
            color: #15803d;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }
        .notes {
            background-color: #f9fafb;
            padding: 15px;
            border-left: 4px solid #3b82f6;
            margin-top: 20px;
        }
        .notes p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <div class="company-info">
                <h1>CATERING MUIIM</h1>
                <p>Jl. Catering Raya No. 123</p>
                <p>Kota, Provinsi 12345</p>
                <p>Telp: (021) 1234-5678</p>
                <p>Email: info@cateringmuim.com</p>
            </div>
            <div class="invoice-title">
                <h2>INVOICE</h2>
                <div class="invoice-meta">
                    <p>{{ $pemesanan->no_resi }}</p>
                    <p>{{ \Carbon\Carbon::now()->format('d F Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="section">
            <div class="section-title">INFORMASI PELANGGAN</div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Nama Pelanggan</div>
                    <div class="info-value">{{ $pemesanan->pelanggan->nama_pelanggan }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $pemesanan->pelanggan->email }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Telepon</div>
                    <div class="info-value">{{ $pemesanan->pelanggan->telepon }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Alamat</div>
                    <div class="info-value">{{ $pemesanan->pelanggan->alamat1 }}</div>
                </div>
            </div>
        </div>

        <!-- Order Details -->
        <div class="section">
            <div class="section-title">DETAIL PESANAN</div>
            <table>
                <thead>
                    <tr>
                        <th width="50%">Paket Catering</th>
                        <th width="15%">Jumlah</th>
                        <th width="20%">Harga Satuan</th>
                        <th width="15%">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pemesanan->detailPemesanans as $detail)
                    <tr>
                        <td>
                            <strong>{{ $detail->paket->nama_paket }}</strong><br>
                            <small>{{ $detail->paket->jenis }} - {{ $detail->paket->kategori }}</small>
                        </td>
                        <td>{{ $detail->jumlah_paket }} paket</td>
                        <td>Rp {{ number_format($detail->paket->harga_paket, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($detail->jumlah_paket * $detail->paket->harga_paket, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="3" class="total-label">TOTAL PEMBAYARAN</td>
                        <td class="total-amount">Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Payment & Status Info -->
        <div class="section">
            <div class="section-title">INFORMASI PEMBAYARAN</div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Metode Pembayaran</div>
                    <div class="info-value">{{ $pemesanan->jenisPembayaran->metode_pembayaran }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status Pesanan</div>
                    <div class="info-value">
                        <span class="status-badge 
                            @if($pemesanan->status_pesanan == 'Menunggu Konfirmasi') status-menunggu
                            @elseif($pemesanan->status_pesanan == 'Sedang Diproses') status-proses
                            @elseif($pemesanan->status_pesanan == 'Menunggu Kurir') status-menunggu
                            @elseif($pemesanan->status_pesanan == 'Sedang Dikirim') status-kirim
                            @elseif($pemesanan->status_pesanan == 'Tiba Ditujuan') status-selesai
                            @endif">
                            {{ $pemesanan->status_pesanan }}
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tanggal Pesan</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($pemesanan->tgl_pesanan)->format('d F Y') }}</div>
                </div>
                @if($pemesanan->pengiriman)
                <div class="info-item">
                    <div class="info-label">Tanggal Kirim</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($pemesanan->pengiriman->tgl_kirim)->format('d F Y H:i') }}</div>
                </div>
                @endif
            </div>
        </div>

        <!-- Payment Instructions -->
        <div class="section">
            <div class="section-title">DETAIL PEMBAYARAN</div>
            @foreach($pemesanan->jenisPembayaran->detailJenisPembayarans as $detail)
            <div class="info-item" style="margin-bottom: 15px;">
                <div class="info-label">{{ $detail->tempat_bayar }}</div>
                <div class="info-value">No. Rekening: {{ $detail->no_rek }}</div>
                <div class="info-value">Atas Nama: Catering Muim</div>
            </div>
            @endforeach
        </div>

        <!-- Notes -->
        <div class="notes">
            <p><strong>Catatan:</strong></p>
            <p>1. Mohon melakukan pembayaran sesuai dengan total yang tertera</p>
            <p>2. Konfirmasi pembayaran akan diproses dalam 1x24 jam</p>
            <p>3. Pesanan akan diproses setelah pembayaran dikonfirmasi</p>
            <p>4. Untuk informasi lebih lanjut, hubungi kami di (021) 1234-5678</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Terima kasih telah menggunakan layanan Catering Muim</p>
            <p>Invoice ini dicetak secara otomatis dan sah tanpa tanda tangan</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>