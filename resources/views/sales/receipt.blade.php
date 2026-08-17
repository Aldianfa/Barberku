<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - {{ $sale->invoice_no }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            background: #fff;
            padding: 10px;
            width: 80mm;
            max-width: 100%;
            margin: 0 auto;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .uppercase {
            text-transform: uppercase;
        }
        .font-bold {
            font-weight: bold;
        }
        .pb-2 { padding-bottom: 8px; }
        .pb-4 { padding-bottom: 16px; }
        .py-2 { padding-top: 8px; padding-bottom: 8px; }
        .py-1 { padding-top: 4px; padding-bottom: 4px; }
        .mt-2 { margin-top: 8px; }
        
        .border-dashed-bottom {
            border-bottom: 1px dashed #000;
        }
        .border-dotted-top {
            border-top: 1px dotted #000;
        }
        .flex {
            display: flex;
        }
        .justify-between {
            justify-content: space-between;
        }
        .space-y-1 > * + * {
            margin-top: 4px;
        }
        .space-y-2 > * + * {
            margin-top: 8px;
        }
        
        .logo-header {
            font-size: 16px;
            font-weight: 950;
            letter-spacing: -0.5px;
        }
        
        .metadata-text {
            font-size: 10px;
        }
        .item-row {
            font-size: 11px;
        }
        .item-detail {
            font-size: 9px;
            color: #333;
        }
        .totals-section {
            font-size: 11px;
            font-weight: bold;
        }
        .total-due {
            font-size: 13px;
            font-weight: 900;
            padding-top: 6px;
        }
        .payments-section {
            font-size: 10px;
        }
        .change-return {
            font-size: 11px;
            font-weight: 900;
            margin-top: 4px;
        }
        .footer-section {
            font-size: 9px;
            color: #444;
            line-height: 1.5;
        }

        /* Screen specific controls */
        .print-controls {
            background: #f5f5f5;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
        }
        .print-btn {
            background: #e11d48;
            color: white;
            border: none;
            padding: 6px 16px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
        }
        .print-btn:hover {
            background: #be123c;
        }

        @media print {
            .print-controls {
                display: none !important;
            }
            body {
                padding: 0;
                margin: 0;
                width: 80mm;
            }
            @page {
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Direct Print Actions Row (Only visible on web screens) -->
    <div class="print-controls">
        <button type="button" class="print-btn" onclick="window.print()">Print Receipt</button>
    </div>

    <!-- Thermal Receipt content -->
    <div class="space-y-2">
        <!-- Header -->
        <div class="text-center space-y-1 pb-4 border-dashed-bottom">
            <h2 class="logo-header uppercase">BARBERKU SHOP</h2>
            <div class="metadata-text">Branch: {{ $sale->branch->name ?? 'Main Branch' }}</div>
            <div class="metadata-text" style="color: #444;">Address: Sleman Regency, DI Yogyakarta</div>
            <div class="metadata-text" style="color: #444;">Tel: (0274) 8899-2211</div>
        </div>

        <!-- Metadata info -->
        <div class="metadata-text py-1 border-dashed-bottom">
            <div class="flex justify-between">
                <span>Invoice:</span>
                <span class="font-bold">{{ $sale->invoice_no }}</span>
            </div>
            <div class="flex justify-between">
                <span>Date:</span>
                <span>{{ $sale->paid_at->format('d M Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Served by:</span>
                <span class="font-bold">{{ $sale->cashier->name }}</span>
            </div>
            <div class="flex justify-between">
                <span>Customer:</span>
                <span>{{ $sale->customer->name ?? 'Walk-in Client' }}</span>
            </div>
        </div>

        <!-- Line items list -->
        <div class="space-y-2 py-2 border-dashed-bottom">
            @foreach($sale->items as $item)
                <div class="item-row">
                    <div class="flex justify-between">
                        <span class="font-bold">{{ $item->service->name ?? $item->product->name }}</span>
                        <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="item-detail">
                        {{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Totals breakdown -->
        <div class="totals-section py-2 border-dashed-bottom space-y-1">
            <div class="flex justify-between">
                <span>Subtotal</span>
                <span>Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
            </div>
            
            @if($sale->discount > 0)
                <div class="flex justify-between" style="font-weight: normal; color: #444;">
                    <span>Discount</span>
                    <span>- Rp {{ number_format($sale->discount, 0, ',', '.') }}</span>
                </div>
            @endif

            @if($sale->membership_discount > 0)
                <div class="flex justify-between" style="font-weight: normal; color: #15803d;">
                    <span>Membership Disc</span>
                    <span>- Rp {{ number_format($sale->membership_discount, 0, ',', '.') }}</span>
                </div>
            @endif

            <div class="flex justify-between">
                <span>Tax (11%)</span>
                <span>Rp {{ number_format($sale->tax, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between total-due border-dotted-top">
                <span>TOTAL DUE</span>
                <span>Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Payments breakdown -->
        <div class="payments-section py-2 border-dashed-bottom space-y-1">
            @foreach($sale->payments as $pay)
                <div class="flex justify-between">
                    <span>Paid via {{ strtoupper($pay->payment_method->value) }}</span>
                    <span>Rp {{ number_format($pay->amount, 0, ',', '.') }}</span>
                </div>
                @if($pay->reference_no)
                    <div class="flex justify-between" style="font-size: 8px; color: #666;">
                        <span>Ref No:</span>
                        <span>{{ $pay->reference_no }}</span>
                    </div>
                @endif
            @endforeach
            
            <div class="flex justify-between change-return">
                <span>Change Return</span>
                <span>Rp {{ number_format(max(0, $sale->payments->sum('amount') - $sale->grand_total), 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Footer greeting -->
        <div class="text-center footer-section mt-2 pt-2">
            <p class="font-bold uppercase">Thank You for Your Visit!</p>
            <p>Get a fresh haircut, be confident.</p>
            <p>&copy; BarberKu Management</p>
        </div>
    </div>

    <!-- Auto trigger browser printer settings -->
    <script>
        window.onload = function() {
            window.print();
            // Automatically close the window after print dialog is closed
            window.onafterprint = function() {
                window.close();
            };
        };
    </script>
</body>
</html>
