<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk {{ $checkout->order_code }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333333;
            font-size: 13px;
            margin: 0;
            padding: 20px;
        }

        .receipt-card {
            max-width: 440px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 24px;
        }

        .header {
            text-align: center;
            margin-bottom: 16px;
        }

        .header h2 {
            margin: 0 0 4px 0;
            font-size: 18px;
            color: #111827;
        }

        .header p {
            margin: 0;
            color: #6b7280;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 5px 0;
            vertical-align: top;
        }

        .text-right {
            text-align: right;
        }

        .text-muted {
            color: #6b7280;
            font-size: 11px;
        }

        .divider {
            border-top: 1px solid #e5e7eb;
            margin: 14px 0;
        }

        .total-row td {
            padding-top: 8px;
            font-weight: bold;
            font-size: 15px;
            color: #111827;
        }

        .badge-wrapper {
            text-align: center;
            margin-top: 20px;
        }

        .badge-status {
            display: inline-block;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.5px;
            padding: 6px 16px;
            border-radius: 4px;
        }

        .badge-paid {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-unpaid {
            background-color: #fef3c7;
            color: #92400e;
        }
    </style>
</head>

<body>
    <div class="receipt-card">
        <div class="header">
            <h2>Mini Gramedia E-Books</h2>
            <p>Struk Pembelian Buku Digital</p>
        </div>

        <table>
            <tr>
                <td>No. Pesanan</td>
                <td class="text-right"><strong>{{ $checkout->order_code }}</strong></td>
            </tr>
            <tr>
                <td>Pembeli</td>
                <td class="text-right">{{ $checkout->user?->name ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td class="text-right">
                    {{ \Carbon\Carbon::parse($checkout->paid_date ?? $checkout->created_at)->format('d/m/Y H:i:s') }}
                </td>
            </tr>
            <tr>
                <td>Metode Bayar</td>
                <td class="text-right">{{ $checkout->payment_method ?? '-' }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <table>
            @foreach ($checkout->checkoutBooks as $item)
                <tr>
                    <td>
                        {{ $item->book?->title ?? '-' }}
                        @if ($item->subscriptionPackage)
                            <div class="text-muted">Paket: {{ $item->subscriptionPackage->name }}</div>
                        @endif
                    </td>
                    <td class="text-right" style="white-space: nowrap;">
                        Rp {{ number_format($item->price ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </table>

        <div class="divider"></div>

        <table>
            <tr class="total-row">
                <td>Total Pembayaran</td>
                <td class="text-right">Rp {{ number_format($checkout->total_price ?? 0, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="badge-wrapper">
            <span class="badge-status {{ $checkout->status === 'paid' ? 'badge-paid' : 'badge-unpaid' }}">
                {{ $checkout->status === 'paid' ? 'LUNAS' : strtoupper($checkout->status === 'pending' ? 'BELUM LUNAS' : $checkout->status) }}
            </span>
        </div>
    </div>
</body>

</html>
