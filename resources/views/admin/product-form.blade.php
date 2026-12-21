@extends('admin.layout')

@section('title', $product->exists ? 'পণ্য এডিট' : 'নতুন পণ্য')

@section('content')
<div class="admin-header">
    <h1 class="admin-title">{{ $product->exists ? 'পণ্য এডিট করুন' : 'নতুন পণ্য যোগ করুন' }}</h1>
    <a href="{{ route('admin.products') }}" class="btn btn-light">← ফিরে যান</a>
</div>

<div class="card" style="max-width:680px;">
    @if($errors->any())
        <div style="background:#FCEBED;color:#A11D3B;padding:10px 14px;border-radius:8px;margin-bottom:14px;font-size:13px;">{{ $errors->first() }}</div>
    @endif

    <form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:14px;">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">পণ্যের নাম (বাংলা) *</label>
            <input type="text" name="title" value="{{ old('title', $product->title) }}" class="input" style="width:100%;" required>
        </div>

        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">সাবটাইটেল (ইংরেজি)</label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $product->subtitle) }}" class="input" style="width:100%;">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">বিক্রয় মূল্য (৳) *</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="input" style="width:100%;" required>
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">পূর্বের মূল্য (ঐচ্ছিক)</label>
                <input type="number" name="original_price" value="{{ old('original_price', $product->original_price) }}" class="input" style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">ওজন *</label>
                <input type="text" name="weight" value="{{ old('weight', $product->weight) }}" class="input" style="width:100%;" required>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">ক্যাটাগরি *</label>
                <select name="category" class="input" style="width:100%;">
                    <option value="jaggery" {{ old('category', $product->category) === 'jaggery' ? 'selected' : '' }}>গুড় (Jaggery)</option>
                    <option value="homemade" {{ old('category', $product->category) === 'homemade' ? 'selected' : '' }}>হোমমেড (Homemade)</option>
                    <option value="mango" {{ old('category', $product->category) === 'mango' ? 'selected' : '' }}>ফ্রেশ আম (Fresh Mango)</option>
                </select>
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">সর্ট অর্ডার</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="input" style="width:100%;">
            </div>
        </div>

        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">বিবরণ</label>
            <textarea name="description" rows="3" class="input" style="width:100%;">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:5px;">নতুন ছবি আপলোড (ঐচ্ছিক)</label>
            <input type="file" name="image_file" accept="image/*" class="input" style="width:100%;">
            @if($product->image)
                <img src="{{ $product->image }}" alt="" style="width:72px;height:72px;object-fit:contain;margin-top:8px;border:1px solid var(--border);border-radius:6px;padding:4px;">
            @endif
        </div>

        <label style="display:inline-flex;align-items:center;gap:8px;font-size:14px;">
            <input type="checkbox" name="in_stock" value="1" {{ old('in_stock', $product->in_stock) ? 'checked' : '' }}>
            স্টকে আছে (সাইটে দেখাবে)
        </label>

        <div>
            <button type="submit" class="btn btn-green" style="padding:10px 22px;font-size:14px;">{{ $product->exists ? 'আপডেট করুন' : 'সেভ করুন' }}</button>
        </div>
    </form>
</div>
@endsection
