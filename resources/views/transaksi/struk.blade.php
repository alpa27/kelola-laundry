<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi - {{ $transaksi->kode_invoice }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: white;
        }

        .struk-container {
            max-width: 300px;
            margin: 0 auto;
            padding: 10px;
            background: white;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .company-address {
            font-size: 10px;
            color: #666;
            margin-bottom: 3px;
        }

        .company-phone {
            font-size: 10px;
            color: #666;
        }

        .invoice-info {
            margin-bottom: 15px;
        }

        .invoice-title {
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 11px;
        }

        .info-label {
            font-weight: bold;
            color: #555;
        }

        .info-value {
            color: #333;
        }

        .divider {
            border-top: 1px dashed #999;
            margin: 10px 0;
        }

        .items-header {
            font-weight: bold;
            font-size: 11px;
            text-align: center;
            margin-bottom: 8px;
            color: #2c3e50;
        }

        .item-row {
            margin-bottom: 5px;
            font-size: 10px;
        }

        .item-name {
            font-weight: bold;
            margin-bottom: 2px;
        }

        .item-details {
            display: flex;
            justify-content: space-between;
            color: #666;
        }

        .total-section {
            margin-top: 15px;
            border-top: 1px solid #333;
            padding-top: 10px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 11px;
        }

        .total-label {
            font-weight: bold;
        }

        .total-value {
            font-weight: bold;
        }

        .grand-total {
            border-top: 2px solid #333;
            padding-top: 5px;
            margin-top: 5px;
            font-size: 14px;
            font-weight: bold;
            color: #2c3e50;
        }

        .status-section {
            margin-top: 15px;
            text-align: center;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-baru { background-color: #e3f2fd; color: #1976d2; }
        .status-proses { background-color: #fff3e0; color: #f57c00; }
        .status-selesai { background-color: #e8f5e8; color: #388e3c; }
        .status-diambil { background-color: #f3e5f5; color: #7b1fa2; }

        .payment-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            margin-left: 5px;
        }

        .payment-dibayar { background-color: #e8f5e8; color: #388e3c; }
        .payment-belum_dibayar { background-color: #ffebee; color: #d32f2f; }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px dashed #999;
            padding-top: 10px;
        }

        .thank-you {
            font-size: 11px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .generated-info {
            font-size: 8px;
            color: #999;
        }

        .outlet-info {
            background-color: #f8f9fa;
            padding: 8px;
            border-radius: 5px;
            margin-bottom: 10px;
            font-size: 10px;
        }

        .outlet-name {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 3px;
        }

        .outlet-details {
            color: #666;
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <!-- Header -->
        <div class="header">
            <div class="company-name">LAUNDRY EXPRESS</div>
            <div class="company-address">{{ $outlet->alamat ?? 'Jl. Contoh No. 123' }}</div>
            <div class="company-phone">Telp: {{ $outlet->tlp ?? '0812-3456-7890' }}</div>
        </div>

        <!-- Invoice Info -->
        <div class="invoice-info">
            <div class="invoice-title">STRUK TRANSAKSI</div>
            
            <div class="info-row">
                <span class="info-label">Invoice:</span>
                <span class="info-value">{{ $transaksi->kode_invoice }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Tanggal:</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($transaksi->created_at)->format('d/m/Y H:i') }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Kasir:</span>
                <span class="info-value">{{ $transaksi->user->name ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- Outlet Info -->
        <div class="outlet-info">
            <div class="outlet-name">{{ $outlet->nama ?? 'Outlet' }}</div>
            <div class="outlet-details">{{ $outlet->alamat ?? 'Alamat Outlet' }}</div>
        </div>

        <!-- Customer Info -->
        <div class="info-row">
            <span class="info-label">Customer:</span>
            <span class="info-value">{{ $member->nama ?? 'N/A' }}</span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Telp:</span>
            <span class="info-value">{{ $member->tlp ?? 'N/A' }}</span>
        </div>

        <div class="divider"></div>

        <!-- Items -->
        <div class="items-header">DETAIL PAKET LAUNDRY</div>
        
        @foreach($detail_transaksi as $detail)
        <div class="item-row">
            <div class="item-name">{{ $detail->paket->nama_paket ?? 'N/A' }}</div>
            <div class="item-details">
                <span>{{ $detail->qty }} x Rp {{ number_format($detail->paket->harga ?? 0, 0, ',', '.') }}</span>
                <span>Rp {{ number_format(($detail->qty * ($detail->paket->harga ?? 0)), 0, ',', '.') }}</span>
            </div>
            @if($detail->keterangan)
            <div style="font-size: 9px; color: #666; margin-top: 2px;">
                Note: {{ $detail->keterangan }}
            </div>
            @endif
        </div>
        @endforeach

        <div class="divider"></div>

        <!-- Totals -->
        <div class="total-section">
            @if($transaksi->biaya_tambahan > 0)
            <div class="total-row">
                <span class="total-label">Biaya Tambahan:</span>
                <span class="total-value">Rp {{ number_format($transaksi->biaya_tambahan, 0, ',', '.') }}</span>
            </div>
            @endif
            
            @if($transaksi->diskon > 0)
            <div class="total-row">
                <span class="total-label">Diskon:</span>
                <span class="total-value">- Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
            </div>
            @endif
            
            @if($transaksi->pajak > 0)
            <div class="total-row">
                <span class="total-label">Pajak:</span>
                <span class="total-value">Rp {{ number_format($transaksi->pajak, 0, ',', '.') }}</span>
            </div>
            @endif
            
            <div class="total-row grand-total">
                <span class="total-label">TOTAL:</span>
                <span class="total-value">Rp {{ number_format($transaksi->total ?? 0, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Status -->
        <div class="status-section">
            <span class="status-badge status-{{ $transaksi->status }}">
                {{ ucfirst($transaksi->status) }}
            </span>
            <span class="payment-badge payment-{{ $transaksi->dibayar }}">
                {{ ucfirst(str_replace('_', ' ', $transaksi->dibayar)) }}
            </span>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="thank-you">TERIMA KASIH ATAS KEPERCAYAANNYA</div>
            <div>Struk ini adalah bukti transaksi yang sah</div>
            <div class="generated-info">
                Dicetak pada: {{ $generated_at }}
            </div>
        </div>
    </div>
</body>
</html>
