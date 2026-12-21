@extends('admin.layout')

@section('title', 'ড্যাশবোর্ড')

@section('content')
<div class="admin-header">
    <h1 class="admin-title">ড্যাশবোর্ড</h1>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('admin.orders.export') }}" class="btn btn-gold">⬇ Excel CSV ডাউনলোড</a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-green">+ নতুন পণ্য যোগ</a>
    </div>
</div>

<div class="stats-grid">
    <div class="card">
        <div class="stat-label">আজকের অর্ডার</div>
        <div class="stat-value">{{ \App\Support\Bn::num($stats['today_orders']) }}</div>
    </div>
    <div class="card">
        <div class="stat-label">পেন্ডিং অর্ডার</div>
        <div class="stat-value" style="color:#B45309;">{{ \App\Support\Bn::num($stats['pending_orders']) }}</div>
    </div>
    <div class="card">
        <div class="stat-label">মোট বিক্রি (Confirmed+)</div>
        <div class="stat-value" style="color:var(--green);">{{ \App\Support\Bn::taka($stats['total_revenue']) }}</div>
    </div>
    <div class="card">
        <div class="stat-label">মোট পণ্য</div>
        <div class="stat-value">{{ \App\Support\Bn::num($stats['total_products']) }}</div>
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <h2 style="font-size:17px;">সর্বশেষ অর্ডারসমূহ</h2>
        <a href="{{ route('admin.orders') }}" class="btn btn-light">সব অর্ডার দেখুন →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>মেমো নং</th>
                    <th>গ্রাহক</th>
                    <th>পণ্য</th>
                    <th>মোট</th>
                    <th>স্ট্যাটাস</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>
                            <div>{{ $order->customer_name }}</div>
                            <div style="font-size:12px;color:var(--muted);">{{ $order->phone }} · {{ $order->district }}</div>
                        </td>
                        <td style="max-width:260px;">{{ $order->products_summary }}</td>
                        <td><strong>{{ \App\Support\Bn::taka($order->total) }}</strong></td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span></td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn btn-light">🖨 মেমো</a>
                                <a href="{{ $order->whatsapp_url }}" target="_blank" class="btn btn-green">💬</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:24px;">কোনো অর্ডার নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
