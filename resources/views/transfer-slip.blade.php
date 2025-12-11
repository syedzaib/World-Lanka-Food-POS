<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transfer Slip - {{ $transfer->transfer_no }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        .slip-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 40px;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
            font-size: 12px;
        }
        .slip-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            font-size: 13px;
        }
        .slip-info-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
        .slip-info-item strong {
            font-weight: bold;
            width: 40%;
        }
        .slip-info-item span {
            text-align: right;
            width: 60%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table thead {
            background-color: #f0f0f0;
            border-bottom: 2px solid #333;
        }
        table th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            font-size: 13px;
        }
        table td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }
        table tr:hover {
            background-color: #fafafa;
        }
        .total-row {
            font-weight: bold;
            background-color: #f0f0f0;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #666;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 40px;
        }
        .signature {
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 40px;
            font-size: 12px;
        }
        @media print {
            body {
                background-color: white;
                padding: 0;
            }
            .slip-container {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body>
    <div class="slip-container">
        <div class="header">
            <h1>Warehouse → Shop Transfer Slip</h1>
            <p>Transfer No: {{ $transfer->transfer_no }}</p>
        </div>

        <div class="slip-info">
            <div>
                <div class="slip-info-item">
                    <strong>Transfer No:</strong>
                    <span>{{ $transfer->transfer_no }}</span>
                </div>
                <div class="slip-info-item">
                    <strong>Created By:</strong>
                    <span>{{ $transfer->user->name ?? 'N/A' }}</span>
                </div>
                <div class="slip-info-item">
                    <strong>Status:</strong>
                    <span>{{ ucfirst($transfer->status) }}</span>
                </div>
            </div>
            <div>
                <div class="slip-info-item">
                    <strong>Date:</strong>
                    <span>{{ $transfer->slip['generated_at'] ?? now()->format('Y-m-d H:i:s') }}</span>
                </div>
                <div class="slip-info-item">
                    <strong>Total Items:</strong>
                    <span>{{ count($slip['items'] ?? []) }}</span>
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th style="text-align: right;">Quantity</th>
                </tr>
            </thead>
            <tbody>
                @forelse($slip['items'] ?? [] as $item)
                    <tr>
                        <td>
                            {{ $item['product_name'] ?? \App\Models\Product::find($item['product_id'])->name ?? 'Unknown Product' }}
                        </td>
                        <td style="text-align: right;">{{ $item['qty'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="text-align: center; color: #999;">No items in transfer</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="signature-section">
            <div class="signature">
                <p style="margin-bottom: 10px; font-size: 12px;">Warehouse Staff</p>
                <div class="signature-line"></div>
            </div>
            <div class="signature">
                <p style="margin-bottom: 10px; font-size: 12px;">Shop Manager</p>
                <div class="signature-line"></div>
            </div>
        </div>

        <div class="footer">
            <p>This is a system-generated transfer slip. Please retain for records.</p>
            <p>Generated on {{ now()->format('Y-m-d H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
