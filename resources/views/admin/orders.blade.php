@extends('admin.layout')

@section('title', 'অর্ডারসমূহ')

@section('content')
<div class="admin-header">
    <h1 class="admin-title">অর্ডারসমূহ</h1>
    <a href="{{ route('admin.orders.export', ['status' => $status]) }}" class="btn btn-gold">⬇ গোছানো CSV / Excel ডাউনলোড</a>
</div>

<div class="card" style="margin-bottom:16px;">
    <form method="GET" action="{{ route('admin.orders') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <input type="text" name="q" value="{{ $q }}" placeholder="নাম, ফোন, জেলা বা মেমো নং..." class="input" style="min-width:240px;flex:1;">
        <select name="status" class="input" onchange="this.form.submit()">
            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>সব স্ট্যাটাস</option>
            @foreach(\App\Models\Order::STATUSES as $key => $label)
                <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-green">ফিল্টার করুন</button>
    </form>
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
                    <th>স্ট্যাটাস আপডেট</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->order_number }}</strong>
                            <div style="font-size:11.5px;color:var(--muted);">{{ $order->created_at->setTimezone('Asia/Dhaka')->format('d M, h:i A') }}</div>
                        </td>
                        <td>
                            <strong>{{ $order->customer_name }}</strong>
                            <div style="font-size:12.5px;">{{ $order->phone }}</div>
                            <div style="font-size:11.5px;color:var(--muted);">{{ $order->address }}, {{ $order->thana }}, {{ $order->district }}</div>
                        </td>
                        <td style="max-width:260px;">
                            <div>{{ $order->products_summary }}</div>
                            <div style="font-size:11.5px;color:var(--muted);">মোট {{ \App\Support\Bn::num($order->total_packs) }} প্যাক</div>
                        </td>
                        <td>
                            <strong>{{ \App\Support\Bn::taka($order->total) }}</strong>
                            <div style="font-size:11px;color:var(--muted);">ডেলিভারি: {{ $order->delivery_charge === 0 ? 'ফ্রি' : \App\Support\Bn::taka($order->delivery_charge) }}</div>
                        </td>
                        <td>
                            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="input" onchange="this.form.submit()" style="font-size:12.5px;padding:6px 8px;">
                                    @foreach(\App\Models\Order::STATUSES as $key => $label)
                                        <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn btn-light" title="প্রিন্ট মেমো">🖨 মেমো</a>
                                <a href="{{ $order->whatsapp_url }}" target="_blank" class="btn btn-green" title="WhatsApp-এ কনফার্ম করুন">💬</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:32px;">কোনো অর্ডার পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px;">{{ $orders->links() }}</div>
</div>
@endsection
