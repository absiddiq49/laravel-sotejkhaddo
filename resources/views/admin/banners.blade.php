@extends('admin.layout')

@section('title', 'ব্যানার স্লাইড')

@section('content')
<div class="page-head">
    <div>
        <h1 class="admin-title">হিরো ব্যানার / স্লাইড</h1>
        <p class="admin-subtitle">মৌসুম অনুযায়ী নতুন ছবি ও বিজ্ঞাপন যোগ করুন — হোম পেজে auto slide হবে।</p>
    </div>
</div>

@if($errors->any())
    <div style="background:#FEE2E2;border:1px solid #FECACA;color:#991B1B;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13.5px;">
        {{ $errors->first() }}
    </div>
@endif

<div style="display:grid;grid-template-columns:1fr 1.6fr;gap:20px;align-items:start;">
    {{-- Add New Seasonal Slide Form --}}
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">+ নতুন স্লাইড যোগ করুন</h2>
        </div>
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:12px;">
            @csrf
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">ব্যানার ছবি *</label>
                <input type="file" name="image_file" accept="image/*" required class="input" style="width:100%;padding:8px;">
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">ছোট ব্যাজ (যেমন: আমের মৌসুম)</label>
                <input type="text" name="badge" placeholder="শীতের স্পেশাল · রাজশাহী" class="input" style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">শিরোনাম *</label>
                <input type="text" name="title" required placeholder="যেমন: তাজা হিমসাগর আম চলে এসেছে!" class="input" style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">সংক্ষিপ্ত বিবরণ</label>
                <textarea name="subtitle" rows="2" placeholder="১-২ লাইনের অফার বিবরণ..." class="textarea" style="width:100%;"></textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">বাটন লেখা</label>
                    <input type="text" name="cta_text" value="এখনই অর্ডার করুন" class="input" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">ক্রম (Sort)</label>
                    <input type="number" name="sort_order" value="0" class="input" style="width:100%;">
                </div>
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">বাটন লিংক</label>
                <input type="text" name="cta_url" value="#products" class="input" style="width:100%;">
            </div>
            <button type="submit" class="btn btn-green" style="height:42px;width:100%;font-size:14px;">স্লাইড সেভ করুন</button>
        </form>
    </div>

    {{-- Active Slides List --}}
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">বর্তমান স্লাইডসমূহ ({{ \App\Support\Bn::num($banners->count()) }})</h2>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;">
            @forelse($banners as $b)
                <div style="display:grid;grid-template-columns:96px 1fr auto;gap:14px;align-items:center;padding:12px;border:1px solid var(--border);border-radius:10px;background:#FAFBF8;">
                    <img src="{{ $b->image }}" alt="{{ $b->title }}" style="width:96px;height:72px;object-fit:contain;background:#fff;border-radius:8px;border:1px solid var(--border);padding:4px;">
                    <div style="min-width:0;">
                        <div style="font-size:11px;color:var(--green);font-weight:700;">{{ $b->badge ?: 'স্লাইড' }}</div>
                        <div style="font-weight:700;font-size:14.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $b->title }}</div>
                        <div style="font-size:12px;color:var(--muted);">{{ $b->cta_text }} → {{ $b->cta_url }}</div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;align-items:flex-end;">
                        <form action="{{ route('admin.banners.toggle', $b) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="badge {{ $b->is_active ? 'badge-delivered' : 'badge-cancelled' }}" style="border:none;cursor:pointer;">
                                <span class="badge-dot"></span>{{ $b->is_active ? 'চালু' : 'বন্ধ' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.banners.destroy', $b) }}" method="POST" onsubmit="return confirm('এই ব্যানারটি মুছে ফেলবেন?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">ডিলিট</button>
                        </form>
                    </div>
                </div>
            @empty
                <p style="color:var(--muted);text-align:center;padding:24px;">এখনো কোনো ব্যানার নেই।</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
