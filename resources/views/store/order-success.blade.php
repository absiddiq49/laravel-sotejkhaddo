<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অর্ডার মেমো #{{ $order->order_number }} — সতেজ খাদ্য</title>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@500;700&family=Noto+Sans+Bengali:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sotejkhaddo.css') }}">
</head>
<body class="memo-page-bg">
    <div class="memo-card-container" style="padding-top:44px;">
        <div class="memo-card">
            <div class="memo-card-header">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M19 3C11 3.5 5 8.5 4 17C3.7 19.2 4.5 21 4.5 21C4.5 21 11.5 20.2 16 14.5C19.5 10 19.8 5.5 19 3Z" fill="#0E4D2B"/><path d="M21 7C16.5 7.5 13 10.5 12.5 15.5C12.3 17 12.8 18 12.8 18C12.8 18 17 17.4 19.5 14C21.5 11.2 21.5 8.5 21 7Z" fill="#F28C18"/></svg>
                <div style="text-align:center;">
                    <h1 class="memo-card-title" style="font-size:26px;">সতেজ খাদ্য — অর্ডার মেমো</h1>
                    <div style="font-size:12px;color:var(--ink-muted);">রাজশাহী, বাংলাদেশ · ০১৭০০-০০০০০০</div>
                </div>
                <div style="text-align:right;font-size:11.5px;">
                    <div style="color:var(--ink-muted);">মেমো নং</div>
                    <strong style="font-family:var(--font-en);color:var(--accent-rose);">{{ $order->order_number }}</strong>
                </div>
            </div>

            <hr class="memo-thick-divider">

            <div class="no-print" style="text-align:center;margin-bottom:18px;padding:12px;border-radius:10px;background:#EEF7F1;color:#0E4D2B;font-size:14px;">
                ✅ আপনার অর্ডারটি সফলভাবে গৃহীত হয়েছে! শীঘ্রই আপনাকে কল করে কনফার্ম করা হবে।
            </div>

            <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;font-size:13.5px;margin-bottom:18px;line-height:1.7;">
                <div>
                    <div><strong>গ্রাহকের নাম:</strong> {{ $order->customer_name }}</div>
                    <div><strong>মোবাইল:</strong> {{ $order->phone }}</div>
                    <div><strong>ঠিকানা:</strong> {{ $order->address }}, {{ $order->thana }}, {{ $order->district }}</div>
                </div>
                <div style="text-align:right;">
                    <div><strong>তারিখ:</strong> {{ $order->created_at->setTimezone('Asia/Dhaka')->format('d M Y, h:i A') }}</div>
                    <div><strong>পেমেন্ট:</strong> ক্যাশ অন ডেলিভারি</div>
                    <div><strong>স্ট্যাটাস:</strong> {{ $order->status_label }}</div>
                </div>
            </div>

            <div class="memo-items-box">
                <div class="memo-items-box-top"><span>পণ্য</span><span>মূল্য</span></div>
                @foreach($order->items as $item)
                    <div class="memo-item-row" style="border-bottom:1px dashed var(--border-hairline);padding:8px 0;">
                        <div>
                            <strong>{{ $item->product_title }}</strong>
                            <div style="font-size:12px;color:var(--ink-muted);">{{ $item->product_weight }} × {{ \App\Support\Bn::num($item->quantity) }}</div>
                        </div>
                        <strong>{{ \App\Support\Bn::taka($item->line_total) }}</strong>
                    </div>
                @endforeach
            </div>

            <div class="memo-totals">
                <div class="memo-total-line"><span>পণ্যের দাম</span><span>{{ \App\Support\Bn::taka($order->subtotal) }}</span></div>
                <div class="memo-total-line"><span>ডেলিভারি চার্জ</span><span>{{ $order->delivery_charge === 0 ? 'ফ্রি' : \App\Support\Bn::taka($order->delivery_charge) }}</span></div>
                <hr class="memo-thin-divider">
                <div class="memo-grand-total-row">
                    <div><strong style="font-size:17px;">সর্বমোট (COD)</strong></div>
                    <strong style="font-size:26px;">{{ \App\Support\Bn::taka($order->total) }}</strong>
                </div>
            </div>

            <div class="no-print" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:20px;">
                <button type="button" onclick="window.print()" class="btn-golden-pill" style="padding:0 24px;">🖨 মেমো প্রিন্ট / PDF সেভ</button>
                <a href="{{ route('order.track', ['q' => $order->order_number]) }}" class="btn-outline-pill" style="width:auto;padding:0 20px;display:inline-flex;align-items:center;">অর্ডার ট্র্যাক করুন</a>
                <a href="{{ route('home') }}" class="btn-primary">হোমে ফিরে যান</a>
            </div>
        </div>
    </div>
</body>
</html>
