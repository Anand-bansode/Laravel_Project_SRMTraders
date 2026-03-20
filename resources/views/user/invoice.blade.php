<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        * { margin: 0; padding: 0; }
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            line-height: 1.2;
            color: black;
            background: #f5f5f5;
            padding: 20px;
        }
        .container { 
            max-width: 700px; 
            margin: 0 auto; 
            padding: 20px; 
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            padding-bottom: 15px;
            border-bottom: 2px solid black;
        }
        .header h1 { 
            font-size: 24px; 
            font-weight: bold; 
            margin-bottom: 5px;
            text-decoration: underline;
        }
        .details-row { 
            display: table; 
            width: 100%; 
            margin-bottom: 15px; 
        }
        .details-col { 
            display: table-cell; 
            padding: 5px 0; 
        }
        .customer-box { 
            border: 1px solid black; 
            padding: 15px; 
            margin-bottom: 20px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 15px 0; 
        }
        th, td { 
            border: 1px solid black; 
            padding: 8px 5px; 
            text-align: left; 
            font-size: 11px;
        }
        th { 
            background: #f5f5f5 !important; 
            font-weight: bold; 
            font-size: 11px;
        }
        .totals td { 
            border-top: 2px solid black; 
            padding: 8px 5px;
        }
        .total-final { 
            font-size: 14px !important; 
            font-weight: bold !important;
            border-top: 3px double black !important;
        }
        .amount { text-align: right; }
        .footer { 
            margin-top: 30px; 
            text-align: center; 
            font-size: 10px;
            border-top: 1px dashed black;
            padding-top: 10px;
        }
        .actions {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            margin: 0 10px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        @media print {
            .actions { display: none !important; }
            body { background: white !important; padding: 0 !important; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>SHREE RAM TRADERS</h1>
            <div>NH_166 Andhalgaon, Tal Mangalvedha, Solapur</div>
            <div>Ph: +91-7276045536 | Email: srmtraderinfo@gmail.com</div>
        </div>

        <!-- Invoice Details -->
        <div class="details-row">
            <div class="details-col" style="width: 50%;">
                <strong>Invoice No:</strong> {{ $order->id }}<br>
                <strong>Date:</strong> {{ $order->created_at->format('d-m-Y') }}
            </div>
            <div class="details-col" style="width: 50%; text-align: right;">
                <strong>Status:</strong> {{ strtoupper($order->status ?? 'PENDING') }}
            </div>
        </div>

        <!-- Customer Details -->
        <div class="customer-box">
            <strong>Bill To:</strong><br><br>
            <strong>{{ $order->name ?? Auth::user()->ownerName ?? 'Customer' }}</strong><br>
            {{ $order->phone ?? Auth::user()->phone ?? 'N/A' }}<br>
            {{ $order->email ?? Auth::user()->email ?? '' }}<br>
            {{ $order->address ?? Auth::user()->address ?? 'N/A' }}
        </div>

        <!-- Products Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 50%;">Description</th>
                    <th style="width: 12%;">Qty</th>
                    <th style="width: 18%;">Rate</th>
                    <th style="width: 20%;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                <tr>
                    <td>{{ $p['name'] ?? 'N/A' }}</td>
                    <td style="text-align: center;">{{ $p['quantity'] ?? 0 }}</td>
                    <td class="amount">₹{{ number_format($p['price'] ?? 0, 2) }}</td>
                    <td class="amount">₹{{ number_format($p['rowTotal'] ?? 0, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center;">No products</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Totals Table -->
        <table class="totals">
            <tr>
                <td style="width: 70%;">Sub Total</td>
                <td class="amount">₹{{ number_format($subTotal, 2) }}</td>
            </tr>
            <tr>
                <td>GST @ {{ $gst }}%</td>
                <td class="amount">₹{{ number_format(($subTotal * $gst / 100), 2) }}</td>
            </tr>
            <tr>
                <td>Delivery Charges</td>
                <td class="amount">₹{{ number_format($deliveryCharges, 2) }}</td>
            </tr>
            <tr>
                <td>Discount</td>
                <td class="amount">-₹{{ number_format($discount, 2) }}</td>
            </tr>
            <tr class="total-final">
                <td><strong>Total Amount</strong></td>
                <td class="amount"><strong>₹{{ number_format($totalAmount, 2) }}</strong></td>
            </tr>
        </table>

        <!-- Footer -->
        <div class="footer">
            <div>Amount in Words: {{ number_format($totalAmount, 2) }} Rupees Only</div>
            <div>This is a computer generated invoice</div>
            <div>Customer Signature: _________________</div>
        </div>

        <!-- Actions -->
        <div class="actions">
            <a href="#" onclick="window.print()" class="btn">🖨️ Print Invoice</a>
            <a href="{{ route('user.orders') }}" class="btn">← Back to Orders</a>
        </div>
    </div>
</body>
</html>
