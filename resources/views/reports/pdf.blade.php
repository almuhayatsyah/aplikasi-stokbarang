<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan - {{ $periodLabel }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 5px;
        }
        h2 {
            text-align: center;
            font-size: 14px;
            color: #666;
            margin-top: 0;
        }
        .summary {
            margin: 20px 0;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 5px;
        }
        .summary-item {
            display: inline-block;
            width: 32%;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tfoot tr {
            background-color: #f9f9f9;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
        }
    </style>
</head>
<body>
    <h1>LAPORAN KEUANGAN</h1>
    <h2>Periode: {{ $periodLabel }}</h2>
    
    <div class="summary">
        <div class="summary-item">
            <strong>Omset Kotor</strong><br>
            <span style="font-size: 16px; color: #2196F3;">
                Rp {{ number_format($grossRevenue, 0, ',', '.') }}
            </span>
        </div>
        <div class="summary-item">
            <strong>Modal HPP</strong><br>
            <span style="font-size: 16px; color: #FF9800;">
                Rp {{ number_format($totalCost, 0, ',', '.') }}
            </span>
        </div>
        <div class="summary-item">
            <strong>Laba Bersih</strong><br>
            <span style="font-size: 16px; color: #4CAF50;">
                Rp {{ number_format($netProfit, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th class="text-right">Penjualan</th>
                <th class="text-right">Modal</th>
                <th class="text-right">Laba</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td>#{{ $transaction->id }}</td>
                <td>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                <td class="text-right">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($transaction->total_cost, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($transaction->profit, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-right">TOTAL:</td>
                <td class="text-right">Rp {{ number_format($grossRevenue, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalCost, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($netProfit, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} | Aplikasi Stok Barang
    </div>
</body>
</html>
