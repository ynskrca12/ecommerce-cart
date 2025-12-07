<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Düşük Stok Uyarısı</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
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
            background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .alert-icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .product-info {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .stat {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .stat:last-child {
            border-bottom: none;
        }
        .stat-label {
            font-weight: 600;
            color: #6b7280;
        }
        .stat-value {
            font-weight: bold;
            color: #111827;
        }
        .warning-text {
            color: #dc2626;
            font-weight: bold;
            font-size: 18px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }
        .action-button {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="alert-icon">⚠️</div>
            <h1>Düşük Stok Uyarısı</h1>
        </div>

        <p>Sayın Yönetici,</p>

        <p>Aşağıdaki üründe stok seviyesi kritik seviyeye düşmüştür:</p>

        <div class="product-info">
            <div class="stat">
                <span class="stat-label">Ürün Adı:</span>
                <span class="stat-value">{{ $productName }}</span>
            </div>
            <div class="stat">
                <span class="stat-label">Mevcut Stok:</span>
                <span class="warning-text">{{ $stockQuantity }} adet</span>
            </div>
            <div class="stat">
                <span class="stat-label">Minimum Stok Eşiği:</span>
                <span class="stat-value">{{ $lowStockThreshold }} adet</span>
            </div>
            <div class="stat">
                <span class="stat-label">Ürün Fiyatı:</span>
                <span class="stat-value">₺{{ number_format($price, 2, ',', '.') }}</span>
            </div>
            <div class="stat">
                <span class="stat-label">Ürün ID:</span>
                <span class="stat-value">#{{ $productId }}</span>
            </div>
        </div>

        <p><strong>⚡ Acil Eylem Gerekli:</strong></p>
        <ul>
            <li>Tedarikçi ile iletişime geçin</li>
            <li>Yeni sipariş verin</li>
            <li>Stok durumunu müşterilere bildirin</li>
        </ul>

        <center>
            <a href="{{ config('app.url') }}" class="action-button">
                Yönetim Paneline Git
            </a>
        </center>

        <div class="footer">
            <p>Bu otomatik bir bildirimdir. E-Commerce Sistemi tarafından gönderilmiştir.</p>
            <p>Tarih: {{ now()->format('d.m.Y H:i') }}</p>
        </div>
    </div>
</body>
</html>
