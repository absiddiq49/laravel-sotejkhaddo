@extends('admin.layout')

@section('title', 'পণ্যসমূহ')

@section('content')
<div class="admin-header">
    <h1 class="admin-title">পণ্যসমূহ</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-green">+ নতুন পণ্য যোগ করুন</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ছবি</th>
                    <th>নাম</th>
                    <th>ক্যাটাগরি</th>
                    <th>দাম</th>
                    <th>ওজন</th>
                    <th>স্টক</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td><img src="{{ $product->image }}" alt="{{ $product->title }}" style="width:46px;height:46px;object-fit:contain;border-radius:6px;background:#faf7f2;padding:2px;"></td>
                        <td>
                            <strong>{{ $product->title }}</strong>
                            <div style="font-size:11px;color:var(--muted);">{{ $product->subtitle }}</div>
                        </td>
                        <td>{{ $product->category_label }}</td>
                        <td>
                            <strong>{{ \App\Support\Bn::taka($product->price) }}</strong>
                            @if($product->original_price)
                                <span style="font-size:11.5px;color:var(--muted);text-decoration:line-through;">{{ \App\Support\Bn::taka($product->original_price) }}</span>
                            @endif
                        </td>
                        <td>{{ $product->weight }}</td>
                        <td>
                            @if($product->in_stock)
                                <span class="badge badge-delivered">ইন স্টক</span>
                            @else
                                <span class="badge badge-cancelled">স্টক আউট</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-light">এডিট</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('পণ্যটি মুছে ফেলবেন?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">ডিলিট</button>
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
