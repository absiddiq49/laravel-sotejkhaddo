@extends('admin.layout')

@section('title', 'অর্ডারসমূহ')

@section('content')
<div class="page-head">
    <div>
        <h1 class="admin-title">অর্ডারসমূহ</h1>
        <p class="admin-subtitle">অর্ডার সার্চ, স্ট্যাটাস আপডেট, মেমো প্রিন্ট ও Excel CSV এক্সপোর্ট।</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('admin.orders.export', ['status' => $status]) }}" class="btn btn-gold">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
            <span>CSV এক্সপোর্ট</span>
        </a>
    </div>
</div>

{{-- Filter Bar + Status Pills --}}
<div class="card" style="margin-bottom:16px;padding:16px 20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <div class="status-pills">
            <a href="{{ route('admin.orders', ['q' => $q]) }}" class="status-pill {{ $status === 'all' ? 'active' : '' }}">
                <span>সব</span>
                <span class="pill-count">{{ \App\Support\Bn::num($statusCounts['all'] ?? 0) }}</span>
            </a>
            @foreach(\App\Models\Order::STATUSES as $key => $label)
                <a href="{{ route('admin.orders', ['status' => $key, 'q' => $q]) }}" class="status-pill {{ $status === $key ? 'active' : '' }}">
                    <span>{{ $label }}</span>
                    <span class="pill-count">{{ \App\Support\Bn::num($statusCounts[$key] ?? 0) }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.orders') }}" style="display:flex;gap:8px;align-items:center;">
            @if($status !== 'all')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="text" name="q" value="{{ $q }}" placeholder="নাম, ফোন বা মেমো নং..." class="input" style="width:230px;height:36px;">
            <button type="submit" class="btn btn-green">খুঁজুন</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>মেমো ও তারিখ</th>
                    <th>গ্রাহক ও ঠিকানা</th>
                    <th>পণ্যের তালিকা</th>
                    <th>মোট বিল</th>
                    <th>স্ট্যাটাস</th>
                    <th style="text-align:right;">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td style="white-space:nowrap;">
                            <strong style="font-family:'Geist',sans-serif;">{{ $order->order_number }}</strong>
                            <div style="font-size:11.5px;color:var(--muted);">{{ $order->created_at->setTimezone('Asia/Dhaka')->format('d M, h:i A') }}</div>
                        </td>
                        <td style="min-width:190px;">
                            <div style="font-weight:600;">{{ $order->customer_name }}</div>
                            <div style="font-size:12.5px;color:var(--ink-soft);">{{ $order->phone }}</div>
                            <div style="font-size:11.5px;color:var(--muted);">{{ $order->address }}, {{ $order->thana }}, {{ $order->district }}</div>
                        </td>
                        <td style="min-width:210px;">
                            <div style="display:flex;flex-direction:column;gap:2px;font-size:13px;">
                                @foreach($order->items as $item)
                                    <div>{{ $item->product_title }} <span style="color:var(--muted);">({{ $item->product_weight }}) × {{ \App\Support\Bn::num($item->quantity) }}</span></div>
                                @endforeach
                            </div>
                        </td>
                        <td style="white-space:nowrap;">
                            <strong>{{ \App\Support\Bn::taka($order->total) }}</strong>
                            <div style="font-size:11.5px;color:var(--muted);">ডেলিভারি {{ $order->delivery_charge === 0 ? 'ফ্রি' : \App\Support\Bn::taka($order->delivery_charge) }}</div>
                        </td>
                        <td style="white-space:nowrap;">
                            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="select select-sm" onchange="this.form.submit()">
                                    @foreach(\App\Models\Order::STATUSES as $key => $label)
                                        <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            <div style="display:inline-flex;gap:6px;align-items:center;">
                                <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn btn-light btn-sm">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                                    <span>মেমো</span>
                                </a>
                                <a href="{{ $order->whatsapp_url }}" target="_blank" class="btn btn-whatsapp btn-icon" title="WhatsApp-এ কনফার্ম করুন">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:36px;">কোনো অর্ডার পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
        <div style="margin-top:16px;">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
