<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>ইনভয়েস #{{ $order->order_number }} — সতেজ খাদ্য</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Noto Sans Bengali', sans-serif; color: #222; background: #f4f4f4; margin: 0; padding: 24px; }
        .inv { max-width: 680px; margin: 0 auto; background: #fff; padding: 32px; border: 1px solid #ddd; }
        table { width: 100%; border-collapse: collapse; margin: 18px 0; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 9px 10px; text-align: left; }
        th { background: #f9f6f0; }
        .top { display: flex; justify-content: space-between; border-bottom: 2px solid #0E4D2B; padding-bottom: 14px; margin-bottom: 18px; }
        .btn { padding: 10px 18px; background: #0E4D2B; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-family: inherit; font-weight: 600; }
        @media print { body { background: #fff; padding: 0; } .inv { border: none; } .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="inv">
        <div class="top">
            <div>
                <img src="{{ asset('images/sotejkhaddo-logo.png') }}" alt="Sotej Khaddo" style="height:40px;width:auto;object-fit:contain;margin-bottom:4px;">
                <div style="font-size:12.5px;color:#555;">রাজশাহী · কল / WhatsApp / bKash: ০১৬১৫-৬৪৯৯৮৯</div>
            </div>
            <div style="text-align:right;font-size:13px;">
                <strong>অর্ডার মেমো: #{{ $order->order_number }}</strong><br>
                তারিখ: {{ $order->created_at->setTimezone('Asia/Dhaka')->format('d M Y, h:i A') }}<br>
                স্ট্যাটাস: {{ $order->status_label }}
            </div>
        </div>

        <div style="font-size:14px;line-height:1.7;">
            <strong>গ্রাহকের তথ্য:</strong><br>
            নাম: {{ $order->customer_name }}<br>
            মোবাইল: <strong>{{ $order->phone }}</strong><br>
            ঠিকানা: {{ $order->address }}, {{ $order->thana }}, {{ $order->district }}
        </div>

        <table>
            <thead>
                <tr>
                    <th>পণ্য</th>
                    <th>ওজন</th>
                    <th>পরিমাণ</th>
                    <th>দর</th>
                    <th>মোট</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_title }}</td>
                        <td>{{ $item->product_weight }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>৳{{ $item->unit_price }}</td>
                        <td>৳{{ $item->line_total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="text-align:right;font-size:14.5px;line-height:1.8;">
            পণ্যের দাম: ৳{{ $order->subtotal }}<br>
            ডেলিভারি চার্জ: {{ $order->delivery_charge === 0 ? 'ফ্রি' : '৳'.$order->delivery_charge }}<br>
            <strong style="font-size:19px;">সর্বমোট (COD): ৳{{ $order->total }}</strong>
        </div>

        <div class="no-print" style="margin-top:24px;text-align:center;">
            <button onclick="window.print()" class="btn">🖨 প্রিন্ট / PDF সেভ করুন</button>
        </div>
    </div>
</body>
</html>
