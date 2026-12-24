<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ধন্যবাদ! অর্ডার #{{ $order->order_number }} — সতেজ খাদ্য</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Galada&family=Geist:wght@500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sotejkhaddo.css') }}?v={{ filemtime(public_path('css/sotejkhaddo.css')) }}">
    <style>
        .ty-page { min-height: 100vh; background: #FFFFFF; display: flex; flex-direction: column; }
        .ty-wrap { max-width: 520px; width: 100%; margin: 0 auto; padding: 12px 18px 40px; text-align: center; }
        .ty-hero-card {
            background: linear-gradient(180deg, #F7C032 0%, #F0AA1A 100%);
            border-radius: 20px;
            padding: 26px 20px 10px;
            margin-bottom: 24px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(240, 170, 26, 0.25);
        }
        .ty-eyebrow { font-size: 13px; font-weight: 700; color: #5C3700; margin-bottom: 2px; }
        .ty-script { font-family: var(--font-script); font-size: clamp(38px, 6vw, 50px); color: #C2395C; line-height: 1.08; margin-bottom: 6px; }
        .ty-bag-img { width: 100%; max-width: 300px; margin: 0 auto; border-radius: 12px; display: block; mix-blend-mode: normal; }
        .ty-headline { font-family: var(--font-serif); font-size: clamp(20px, 3vw, 24px); font-weight: 700; color: #24160C; margin-bottom: 6px; }
        .ty-sub { font-size: 13.5px; color: var(--ink-muted); margin-bottom: 22px; }
        .ty-ticket {
            position: relative;
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            background: #FFFDFB;
            border: 1.5px solid #E8DFD3;
            border-radius: 14px;
            margin-bottom: 16px;
            text-align: left;
            overflow: hidden;
        }
        .ty-ticket-left { padding: 14px 20px; }
        .ty-ticket-label { font-size: 11px; color: var(--ink-muted); margin-bottom: 2px; }
        .ty-ticket-code { font-family: var(--font-en); font-size: 24px; font-weight: 800; color: #2C180B; letter-spacing: 0.02em; }
        .ty-ticket-right {
            border-left: 1.5px dashed #DFD4C6;
            padding: 16px 22px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .ty-copy-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #C2395C;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            background: none;
            border: none;
        }
        .ty-info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 18px; }
        .ty-info-card {
            background: #F6F3EE;
            border-radius: 12px;
            padding: 14px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }
        .ty-info-card strong { font-size: 13px; color: #24160C; }
        .ty-info-card span { font-size: 11px; color: var(--ink-muted); }
        .ty-btn-primary {
            width: 100%;
            height: 46px;
            border-radius: 999px;
            background: linear-gradient(135deg, #FF8A00 0%, #F5B21A 100%);
            color: #24160C;
            font-size: 14.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            box-shadow: 0 6px 16px rgba(245, 178, 26, 0.25);
        }
        .ty-btn-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px; }
        .ty-btn-phone {
            height: 44px;
            border-radius: 999px;
            border: 1.5px solid #DDD4C8;
            background: #fff;
            color: #24160C;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }
        .ty-btn-wa {
            height: 44px;
            border-radius: 999px;
            background: #22C55E;
            color: #fff;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }
        .print-memo-only { display: none; }
        @media print {
            .no-print { display: none !important; }
            .print-memo-only { display: block !important; padding: 20px; text-align: left; }
        }
    </style>
</head>
<body class="ty-page">
    <header class="memo-top-bar no-print" style="width:100%;">
        <a href="{{ route('home') }}" class="memo-back-btn"><span>←</span><span>ফিরে যান</span></a>
        <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;">
            <img src="{{ asset('images/sotejkhaddo-logo.png') }}?v={{ filemtime(public_path('images/sotejkhaddo-logo.png')) }}" alt="Sotej Khaddo" style="height:40px;width:auto;object-fit:contain;">
        </a>
        <div class="memo-cod-pill"><span>✔</span><span>পণ্য হাতে পেয়ে পেমেন্ট</span></div>
    </header>

    <div class="ty-wrap no-print">
        <div class="ty-hero-card">
            <div class="ty-eyebrow">অর্ডার কনফার্ম</div>
            <div class="ty-script">ধন্যবাদ!</div>
            <img src="{{ asset('images/order-thankyou-bag.jpg') }}?v={{ filemtime(public_path('images/order-thankyou-bag.jpg')) }}" alt="Sotej Khaddo Order Confirmed" class="ty-bag-img">
        </div>

        <h1 class="ty-headline">{{ $order->customer_name }}, আপনার অর্ডার পাঠানোর প্রস্তুতি চলছে</h1>
        <p class="ty-sub">আমাদের টিম শীঘ্রই ফোন করে অর্ডারটি কনফার্ম করবে।</p>

        {{-- Ticket Order Number Box --}}
        <div class="ty-ticket">
            <div class="ty-ticket-left">
                <div class="ty-ticket-label">অর্ডার নম্বর</div>
                <div class="ty-ticket-code" id="orderCode">#{{ $order->order_number }}</div>
            </div>
            <div class="ty-ticket-right">
                <button type="button" class="ty-copy-btn" onclick="copyOrderCode()" id="copyCodeBtn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect width="14" height="14" x="8" y="8" rx="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                    <span>কপি</span>
                </button>
            </div>
        </div>

        {{-- 3 Quick Info Cards --}}
        <div class="ty-info-grid">
            <div class="ty-info-card">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2F9E12" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72"/></svg>
                <strong>ফোন পাবেন</strong>
                <span>কয়েক ঘণ্টার মধ্যে</span>
            </div>
            <div class="ty-info-card">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2F9E12" stroke-width="2"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>
                <strong>{{ $order->district === 'ঢাকা' ? '১–২ দিনে' : '২–৩ দিনে' }}</strong>
                <span>ডেলিভারি</span>
            </div>
            <div class="ty-info-card">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2F9E12" stroke-width="2"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                <strong>{{ \App\Support\Bn::taka($order->total) }}</strong>
                <span>{{ $order->payment_method === 'bkash' ? 'bKash পেমেন্ট' : 'হাতে পেয়ে ক্যাশে' }}</span>
            </div>
        </div>

        <a href="{{ route('home') }}" class="ty-btn-primary">আরও কিছু দেখুন</a>

        <div class="ty-btn-row">
            <a href="tel:+8801615649989" class="ty-btn-phone">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72"/></svg>
                <span>ফোন করুন</span>
            </a>
            <a href="https://wa.me/8801615649989?text={{ urlencode('আসসালামু আলাইকুম, আমার অর্ডার নম্বর #'.$order->order_number.' (মোট ৳'.$order->total.') সম্পর্কে জানতে চাই।') }}" target="_blank" class="ty-btn-wa">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                <span>হোয়াটসঅ্যাপ</span>
            </a>
        </div>

        <button type="button" onclick="window.print()" style="font-size:13px;color:var(--brand-green);font-weight:600;text-decoration:underline;margin-top:4px;">
            মেমো প্রিন্ট / PDF সেভ করুন
        </button>

        <div class="memo-help-footer" style="margin-top:34px;">
            <div style="font-size:12px;color:var(--ink-muted);margin-bottom:8px;">অর্ডার করতে সমস্যা হচ্ছে?</div>
            <div style="display:flex;justify-content:center;gap:18px;flex-wrap:wrap;font-size:13px;font-weight:600;">
                <a href="tel:+8801615649989">ফোনে অর্ডার - ০১৬১৫-৬৪৯৯৮৯</a>
                <a href="https://wa.me/8801615649989" target="_blank" style="color:#16A34A;">হোয়াটসঅ্যাপে অর্ডার</a>
            </div>
            <div style="margin-top:10px;font-size:11.5px;color:var(--ink-muted);">সতেজ খাদ্য · রাজশাহী, বাংলাদেশ</div>
        </div>
    </div>

    {{-- Clean Print-Only Invoice View --}}
    <div class="print-memo-only">
        <div class="memo-card" style="max-width:640px;margin:0 auto;">
            <div class="memo-card-header">
                <img src="{{ asset('images/sotejkhaddo-logo.png') }}" alt="Sotej Khaddo" style="height:36px;width:auto;object-fit:contain;">
                <div style="text-align:center;">
                    <h2 style="margin:0;">সতেজ খাদ্য — অর্ডার মেমো</h2>
                    <div style="font-size:12px;color:#555;">রাজশাহী · কল/WhatsApp/bKash: ০১৬১৫-৬৪৯৯৮৯</div>
                </div>
                <div style="text-align:right;font-size:12px;">
                    মেমো নং<br><strong>#{{ $order->order_number }}</strong>
                </div>
            </div>
            <hr class="memo-thick-divider">
            <div style="font-size:13.5px;line-height:1.7;margin-bottom:14px;">
                <strong>নাম:</strong> {{ $order->customer_name }}<br>
                <strong>মোবাইল:</strong> {{ $order->phone }}<br>
                <strong>ঠিকানা:</strong> {{ $order->address }}, {{ $order->thana }}, {{ $order->district }}<br>
                <strong>তারিখ:</strong> {{ $order->created_at->setTimezone('Asia/Dhaka')->format('d M Y, h:i A') }}
            </div>
            <div class="memo-items-box">
                @foreach($order->items as $item)
                    <div class="memo-item-row" style="border-bottom:1px dashed #ccc;padding:6px 0;">
                        <span>{{ $item->product_title }} ({{ $item->product_weight }}) × {{ \App\Support\Bn::num($item->quantity) }}</span>
                        <strong>{{ \App\Support\Bn::taka($item->line_total) }}</strong>
                    </div>
                @endforeach
            </div>
            <div style="text-align:right;font-size:14px;line-height:1.8;">
                পণ্যের দাম: {{ \App\Support\Bn::taka($order->subtotal) }}<br>
                ডেলিভারি চার্জ: {{ $order->delivery_charge === 0 ? 'ফ্রি' : \App\Support\Bn::taka($order->delivery_charge) }}<br>
                <strong style="font-size:18px;">সর্বমোট: {{ \App\Support\Bn::taka($order->total) }}</strong>
            </div>
        </div>
    </div>

    <script>
        function copyOrderCode() {
            navigator.clipboard?.writeText('{{ $order->order_number }}');
            const btn = document.getElementById('copyCodeBtn');
            btn.querySelector('span').textContent = 'কপি হয়েছে ✓';
            setTimeout(() => btn.querySelector('span').textContent = 'কপি', 1800);
        }
    </script>
</body>
</html>
