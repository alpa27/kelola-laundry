<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi Laundry</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 11px;
            line-height: 1.3;
            color: #2d3748;
            margin: 0;
            padding: 15px;
            background: #ffffff;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 15px;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 20px;
            border-radius: 8px;
        }
        
        .header h1 {
            color: #1e40af;
            font-size: 22px;
            margin: 0 0 8px 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .header h2 {
            color: #475569;
            font-size: 14px;
            margin: 0 0 10px 0;
            font-weight: 500;
        }
        
        .header .summary {
            font-size: 12px;
            color: #64748b;
            background: #f1f5f9;
            padding: 8px 12px;
            border-radius: 4px;
            display: inline-block;
        }
        
        .info-section {
            margin-bottom: 20px;
            background: #f8fafc;
            padding: 12px;
            border-radius: 6px;
            border-left: 4px solid #2563eb;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            padding: 2px 0;
        }
        
        .info-label {
            font-weight: 600;
            color: #1e40af;
            min-width: 100px;
            font-size: 10px;
        }
        
        .info-value {
            color: #374151;
            font-size: 10px;
        }
        
        .stats-section {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .stat-item {
            text-align: center;
            flex: 1;
        }
        
        .stat-number {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 3px;
            color: #ffffff;
        }
        
        .stat-label {
            font-size: 10px;
            opacity: 0.9;
            font-weight: 500;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            background: white;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        th {
            background: #1e40af;
            color: white;
            padding: 10px 6px;
            text-align: left;
            font-weight: 600;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        td {
            padding: 8px 6px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 9px;
            vertical-align: middle;
        }
        
        tr:nth-child(even) {
            background: #f8fafc;
        }
        
        tr:hover {
            background: #f1f5f9;
        }
        
        .status-badge {
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
            min-width: 50px;
            text-align: center;
        }
        
        .status-selesai {
            background: #10b981;
            color: white;
        }
        
        .status-proses {
            background: #f59e0b;
            color: white;
        }
        
        .status-diambil {
            background: #3b82f6;
            color: white;
        }
        
        .status-baru {
            background: #6b7280;
            color: white;
        }
        
        .payment-badge {
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
            min-width: 60px;
            text-align: center;
        }
        
        .payment-dibayar {
            background: #10b981;
            color: white;
        }
        
        .payment-belum {
            background: #ef4444;
            color: white;
        }
        
        .footer {
            margin-top: 25px;
            text-align: center;
            color: #64748b;
            font-size: 9px;
            border-top: 1px solid #e5e7eb;
            padding-top: 12px;
            background: #f8fafc;
            padding: 10px;
            border-radius: 4px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .font-bold {
            font-weight: 600;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #1e40af;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .no-data {
            text-align: center;
            color: #9ca3af;
            font-style: italic;
            padding: 20px;
            background: #f9fafb;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN TRANSAKSI LAUNDRY</h1>
        <h2>Sistem Manajemen Laundry</h2>
        <div class="summary">
            Total Transaksi: {{ $transactions->count() }} | 
            Periode: {{ $start_date }} - {{ $end_date }} | 
            Outlet: {{ $outlet_name }}
        </div>
    </div>

    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Periode:</span>
            <span class="info-value">{{ $start_date }} - {{ $end_date }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Outlet:</span>
            <span class="info-value">{{ $outlet_name }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Dibuat:</span>
            <span class="info-value">{{ $generated_at }}</span>
        </div>
    </div>

    <div class="stats-section">
        <div class="stat-item">
            <div class="stat-number">{{ $stats['total_transaksi'] }}</div>
            <div class="stat-label">Total Transaksi</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</div>
            <div class="stat-label">Total Pendapatan</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['transaksi_belum_dibayar'] }}</div>
            <div class="stat-label">Belum Dibayar</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['transaksi_selesai'] }}</div>
            <div class="stat-label">Transaksi Selesai</div>
        </div>
    </div>

    <div class="section-title">📊 DATA TRANSAKSI</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Invoice</th>
                <th style="width: 20%;">Member</th>
                <th style="width: 15%;">Outlet</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 10%;">Dibayar</th>
                <th style="width: 13%;" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @if($transactions->count() > 0)
                @foreach($transactions as $index => $transaction)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-bold">{{ $transaction->kode_invoice }}</td>
                    <td>{{ $transaction->member->nama ?? 'N/A' }}</td>
                    <td>{{ $transaction->outlet->nama ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y H:i') }}</td>
                    <td>
                        <span class="status-badge status-{{ $transaction->status }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </td>
                    <td>
                        <span class="payment-badge payment-{{ str_replace('_', '', $transaction->dibayar) }}">
                            {{ ucfirst(str_replace('_', ' ', $transaction->dibayar)) }}
                        </span>
                    </td>
                    <td class="text-right font-bold">Rp {{ number_format($transaction->total ?? 0, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            @else
            <tr>
                <td colspan="8" class="no-data">Tidak ada data transaksi</td>
            </tr>
            @endif
        </tbody>
    </table>


    <div class="footer">
        <p><strong>📋 Laporan ini dibuat secara otomatis oleh Sistem Manajemen Laundry</strong></p>
        <p>🕒 Dicetak pada: {{ $generated_at }}</p>
        <p>📊 Total Transaksi: {{ $transactions->count() }}</p>
    </div>
</body>
</html>
