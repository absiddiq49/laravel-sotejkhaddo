@extends('admin.layout')

@section('title', 'ড্যাশবোর্ড')

@section('content')
<div class="page-head">
    <div>
        <h1 class="admin-title">ড্যাশবোর্ড ওভারভিউ</h1>
        <p class="admin-subtitle">আপনার স্টোরের আজকের অর্ডার, বিক্রি ও স্টকের সংক্ষিপ্ত চিত্র।</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('admin.orders.export') }}" class="btn btn-light">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
            <span>CSV এক্সপোর্ট</span>
        </a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-green">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
            <span>নতুন পণ্য যোগ</span>
        </a>
    </div>
</div>

{{-- Equal 4-Column KPI Grid --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">আজকের অর্ডার</span>
            <span class="stat-icon" style="background:#EFF6FF;color:#1D4ED8;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            </span>
        </div>
        <div class="stat-value">{{ \App\Support\Bn::num($stats['today_orders']) }}</div>
        <div class="stat-foot">মোট {{ \App\Support\Bn::num($stats['total_orders']) }}টি অর্ডারের মধ্যে</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">পেন্ডিং অর্ডার</span>
            <span class="stat-icon" style="background:#FEF3C7;color:#B45309;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </span>
        </div>
        <div class="stat-value" style="color:#B45309;">{{ \App\Support\Bn::num($stats['pending_orders']) }}</div>
        <div class="stat-foot">কনফার্মেশনের অপেক্ষায়</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">মোট বিক্রি</span>
            <span class="stat-icon" style="background:#DCFCE7;color:#15803D;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="2" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </span>
        </div>
        <div class="stat-value" style="color:var(--green);">{{ \App\Support\Bn::taka($stats['total_revenue']) }}</div>
        <div class="stat-foot">কনফার্মড ও ডেলিভারড অর্ডার</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">সক্রিয় পণ্য</span>
            <span class="stat-icon" style="background:#F3E8FF;color:#6D28D9;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
            </span>
        </div>
        <div class="stat-value">{{ \App\Support\Bn::num($stats['in_stock_products']) }}<span style="font-size:15px;font-weight:500;color:var(--muted);"> / {{ \App\Support\Bn::num($stats['total_products']) }}</span></div>
        <div class="stat-foot">স্টকে চালু আছে</div>
    </div>
</div>

{{-- Status Breakdown + Quick Actions --}}
<div style="display:grid;grid-template-columns:1.4fr 1fr;gap:16px;margin-bottom:20px;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">অর্ডার স্ট্যাটাস সারাংশ</h2>
            <a href="{{ route('admin.orders') }}" style="font-size:12.5px;color:var(--green);font-weight:600;">বিস্তারিত →</a>
        </div>
        @php
            $totalOrd = max(1, $stats['total_orders']);
            $barColors = [
                'pending' => '#D97706',
                'confirmed' => '#0284C7',
                'shipped' => '#7C3AED',
                'delivered' => '#16A34A',
                'cancelled' => '#DC2626',
            ];
        @endphp
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach(\App\Models\Order::STATUSES as $key => $label)
                @php
                    $cnt = $statusCounts[$key] ?? 0;
                    $pct = (int) round(($cnt / $totalOrd) * 100);
                @endphp
                <div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:5px;">
                        <span style="font-weight:500;">{{ $label }}</span>
                        <span style="color:var(--muted);">{{ \App\Support\Bn::num($cnt) }}টি ({{ \App\Support\Bn::num($pct) }}%)</span>
                    </div>
                    <div style="height:7px;background:#F1ECE5;border-radius:999px;overflow:hidden;">
                        <div style="height:100%;width:{{ $pct }}%;background:{{ $barColors[$key] }};border-radius:999px;"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">দ্রুত অ্যাকশন</h2>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="btn btn-light" style="justify-content:space-between;height:44px;">
                <span>পেন্ডিং অর্ডার কনফার্ম করুন</span>
                <span class="badge badge-pending">{{ \App\Support\Bn::num($stats['pending_orders']) }}</span>
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-light" style="justify-content:space-between;height:44px;">
                <span>নতুন পণ্য যুক্ত করুন</span>
                <span>→</span>
            </a>
            <a href="{{ route('admin.orders.export') }}" class="btn btn-light" style="justify-content:space-between;height:44px;">
                <span>সব অর্ডার Excel CSV ডাউনলোড</span>
                <span>↓</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-light" style="justify-content:space-between;height:44px;">
                <span>লাইভ স্টোরফ্রন্ট দেখুন</span>
                <span>↗</span>
            </a>
        </div>
    </div>
</div>

{{-- Latest Orders Table --}}
<div class="card">
    <div class="card-header">
        <h2 class="card-title">সর্বশেষ অর্ডারসমূহ</h2>
        <a href="{{ route('admin.orders') }}" class="btn btn-light btn-sm">সব অর্ডার দেখুন →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>মেমো নং</th>
                    <th>গ্রাহক</th>
                    <th>পণ্যের তালিকা</th>
                    <th>মোট বিল</th>
                    <th>স্ট্যাটাস</th>
                    <th style="text-align:right;">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td style="white-space:nowrap;">
                            <strong style="font-family:'Geist',sans-serif;">{{ $order->order_number }}</strong>
                            <div style="font-size:11.5px;color:var(--muted);">{{ $order->created_at->setTimezone('Asia/Dhaka')->format('d M, h:i A') }}</div>
                        </td>
                        <td>
                            <div style="font-weight:600;">{{ $order->customer_name }}</div>
                            <div style="font-size:12px;color:var(--muted);white-space:nowrap;">{{ $order->phone }} · {{ $order->district }}</div>
                        </td>
                        <td>
                            <div style="display:flex;flex-direction:column;gap:2px;font-size:13px;">
                                @foreach($order->items as $item)
                                    <div>{{ $item->product_title }} <span style="color:var(--muted);">({{ $item->product_weight }}) × {{ \App\Support\Bn::num($item->quantity) }}</span></div>
                                @endforeach
                            </div>
                        </td>
                        <td style="white-space:nowrap;"><strong>{{ \App\Support\Bn::taka($order->total) }}</strong></td>
                        <td>
                            <span class="badge badge-{{ $order->status }}">
                                <span class="badge-dot"></span>
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            <div style="display:inline-flex;gap:6px;align-items:center;">
                                <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn btn-light btn-sm">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                                    <span>মেমো</span>
                                </a>
                                <a href="{{ $order->whatsapp_url }}" target="_blank" class="btn btn-whatsapp btn-icon" title="WhatsApp-এ মেসেজ">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:32px;">এখনো কোনো অর্ডার নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
