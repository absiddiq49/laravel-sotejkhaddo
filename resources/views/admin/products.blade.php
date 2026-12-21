@extends('admin.layout')

@section('title', 'পণ্যসমূহ')

@section('content')
<div class="page-head">
    <div>
        <h1 class="admin-title">পণ্যসমূহ</h1>
        <p class="admin-subtitle">মোট {{ \App\Support\Bn::num($products->count()) }}টি পণ্য — দাম, ছবি ও স্টক সহজেই আপডেট করুন।</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('admin.products.create') }}" class="btn btn-green">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
            <span>নতুন পণ্য যোগ করুন</span>
        </a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:68px;">ছবি</th>
                    <th>পণ্যের নাম</th>
                    <th>ক্যাটাগরি</th>
                    <th>মূল্য</th>
                    <th>ওজন</th>
                    <th>স্টক স্ট্যাটাস</th>
                    <th style="text-align:right;">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>
                            <img src="{{ $product->image }}" alt="{{ $product->title }}" style="width:48px;height:48px;object-fit:contain;border-radius:8px;background:#FAF8F5;border:1px solid var(--border);padding:3px;">
                        </td>
                        <td>
                            <div style="font-weight:600;color:var(--ink);">{{ $product->title }}</div>
                            <div style="font-family:'Geist',sans-serif;font-size:11px;color:var(--muted);letter-spacing:0.04em;">{{ $product->subtitle }}</div>
                        </td>
                        <td style="white-space:nowrap;">{{ $product->category_label }}</td>
                        <td style="white-space:nowrap;">
                            <div style="display:flex;align-items:center;gap:6px;">
                                <strong>{{ \App\Support\Bn::taka($product->price) }}</strong>
                                @if($product->original_price)
                                    <span style="font-size:12.5px;color:var(--ink-soft);opacity:0.65;text-decoration:line-through;">{{ \App\Support\Bn::taka($product->original_price) }}</span>
                                @endif
                            </div>
                        </td>
                        <td style="white-space:nowrap;">{{ $product->weight }}</td>
                        <td style="white-space:nowrap;">
                            @if($product->in_stock)
                                <span class="badge badge-delivered"><span class="badge-dot"></span>ইন স্টক</span>
                            @else
                                <span class="badge badge-cancelled"><span class="badge-dot"></span>স্টক আউট</span>
                            @endif
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            <div style="display:inline-flex;gap:6px;align-items:center;">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-light btn-sm">এডিট</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('পণ্যটি মুছে ফেলবেন?')" style="display:inline-flex;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">ডিলিট</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
