@extends('layouts.store')

@section('title', 'অর্ডার ট্র্যাক করুন — সতেজ খাদ্য')

@section('content')
<section style="padding:56px 24px;max-width:780px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:32px;">
        <div class="eyebrow">গ্রাহক সেবা</div>
        <h1 class="section-title">অর্ডার <strong>ট্র্যাক করুন</strong></h1>
        <p style="font-size:14.5px;color:var(--ink-secondary);margin-top:8px;">আপনার অর্ডার নম্বর (যেমন: <code>SK-100101</code>) অথবা মোবাইল নম্বর লিখে সার্চ করুন।</p>
    </div>

    <form action="{{ route('order.track') }}" method="GET" style="display:flex;gap:10px;margin-bottom:32px;">
        <input type="text" name="q" value="{{ $query }}" placeholder="SK-100101 বা 017XXXXXXXX" class="memo-input" required>
        <button type="submit" class="btn-primary">খুঁজুন</button>
    </form>

    @if($query !== '')
        @forelse($orders as $order)
            <div style="background:#fff;border:1px solid var(--border-hairline);border-radius:12px;padding:22px;margin-bottom:16px;">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                    <div>
                        <strong style="font-family:var(--font-en);font-size:16px;">#{{ $order->order_number }}</strong>
                        <span style="font-size:12.5px;color:var(--ink-muted);margin-left:8px;">{{ $order->created_at->setTimezone('Asia/Dhaka')->format('d M Y, h:i A') }}</span>
                    </div>
                    <span style="padding:5px 14px;border-radius:999px;font-size:12.5px;font-weight:700;background:#FAF3E5;color:var(--ink-primary);">
                        {{ $order->status_label }}
                    </span>
                </div>
                <div style="font-size:13.5px;color:var(--ink-secondary);margin-bottom:10px;">
                    <strong>পণ্য:</strong> {{ $order->products_summary }}
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;font-size:14px;">
                    <span>মোট: <strong>{{ \App\Support\Bn::taka($order->total) }}</strong> (COD)</span>
                    <a href="{{ route('order.success', $order->order_number) }}" class="text-link-arrow">মেমো দেখুন →</a>
                </div>
            </div>
        @empty
            <div style="text-align:center;padding:32px;background:#fff;border:1px solid var(--border-hairline);border-radius:12px;color:var(--ink-muted);">
                “{{ $query }}” দিয়ে কোনো অর্ডার পাওয়া যায়নি।
            </div>
        @endforelse
    @endif
</section>
@endsection
