<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Günlük Satış Raporu</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 700px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f7fafc;
        }
        .container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin: 30px 0;
        }
        .stat-card {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border: 2px solid #bae6fd;
        }
        .stat-card.revenue {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-color: #fcd34d;
        }
        .stat-label {
            font-size: 14px;
            color: #6b7280;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #111827;
        }
        .section {
            margin: 30px 0;
        }
        .section-title {
            font-size: 20px;
            font-weight: bold;
            color: #111827;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .table th {
            background: #f3f4f6;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
        }
        .table td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        .table tr:last-child td {
            border-bottom: none;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .badge-processing {
            background: #dbeafe;
            color: #1e40af;
        }
        .badge-completed {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }
        .emoji {
            font-size: 48px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="emoji">📊</div>
            <h1>Günlük Satış Raporu</h1>
            <p>{{ $stats['date'] }}</p>
        </div>

        <p>Sayın Yönetici,</p>
        <p>İşte {{ $stats['date'] }} tarihli günlük satış performans raporunuz:</p>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Toplam Sipariş</div>
                <div class="stat-value">{{ $stats['total_orders'] }}</div>
            </div>
            <div class="stat-card revenue">
                <div class="stat-label">Toplam Gelir</div>
                <div class="stat-value">₺{{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Satılan Ürün</div>
                <div class="stat-value">{{ $stats['total_items_sold'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Ortalama Sipariş</div>
                <div class="stat-value">₺{{ number_format($stats['average_order_value'], 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Top Products -->
        @if(!empty($stats['top_products']))
        <div class="section">
            <div class="section-title">🏆 En Çok Satan Ürünler</div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Ürün Adı</th>
                        <th style="text-align: center;">Adet</th>
                        <th style="text-align: right;">Gelir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stats['top_products'] as $product)
                    <tr>
                        <td>{{ $product['name'] }}</td>
                        <td style="text-align: center;">{{ $product['quantity'] }}</td>
                        <td style="text-align: right;">₺{{ number_format($product['revenue'], 2, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Status Breakdown -->
        <div class="section">
            <div class="section-title">📈 Sipariş Durum Dağılımı</div>
            <table class="table">
                <tr>
                    <td><span class="badge badge-pending">Beklemede</span></td>
                    <td style="text-align: right; font-weight: bold;">{{ $stats['status_breakdown']['pending'] }} sipariş</td>
                </tr>
                <tr>
                    <td><span class="badge badge-processing">İşleniyor</span></td>
                    <td style="text-align: right; font-weight: bold;">{{ $stats['status_breakdown']['processing'] }} sipariş</td>
                </tr>
                <tr>
                    <td><span class="badge badge-completed">Tamamlandı</span></td>
                    <td style="text-align: right; font-weight: bold;">{{ $stats['status_breakdown']['completed'] }} sipariş</td>
                </tr>
                <tr>
                    <td><span class="badge badge-cancelled">İptal Edildi</span></td>
                    <td style="text-align: right; font-weight: bold;">{{ $stats['status_breakdown']['cancelled'] }} sipariş</td>
                </tr>
            </table>
        </div>

        <!-- Recent Orders -->
        <div class="section">
            <div class="section-title">📦 Son Siparişler ({{ $stats['orders']->count() }} adet)</div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Sipariş No</th>
                        <th>Müşteri</th>
                        <th style="text-align: center;">Durum</th>
                        <th style="text-align: right;">Tutar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stats['orders']->take(10) as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td style="text-align: center;">
                            <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td style="text-align: right;">₺{{ number_format($order->total_amount, 2, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @if($stats['orders']->count() > 10)
            <p style="text-align: center; color: #6b7280; font-size: 14px; margin-top: 10px;">
                ve {{ $stats['orders']->count() - 10 }} sipariş daha...
            </p>
            @endif
        </div>

        <div class="footer">
            <p><strong>Bu otomatik bir rapordur.</strong></p>
            <p>E-Commerce Sistemi tarafından {{ now()->format('d.m.Y H:i') }} tarihinde oluşturulmuştur.</p>
            <p style="margin-top: 20px;">
                <a href="{{ config('app.url') }}" style="color: #6366f1; text-decoration: none; font-weight: 600;">
                    Yönetim Paneline Git →
                </a>
            </p>
        </div>
    </div>
</body>
</html>
