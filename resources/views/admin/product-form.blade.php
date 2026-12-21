@extends('admin.layout')

@section('title', $product->exists ? 'পণ্য এডিট' : 'নতুন পণ্য')

@section('content')
<div class="page-head">
    <div>
        <h1 class="admin-title">{{ $product->exists ? 'পণ্য এডিট করুন' : 'নতুন পণ্য যোগ করুন' }}</h1>
        <p class="admin-subtitle">সঠিক তথ্য ও পরিষ্কার ছবি দিলে গ্রাহকের অর্ডার করতে সুবিধা হবে।</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('admin.products') }}" class="btn btn-light">← পণ্য তালিকায় ফিরে যান</a>
    </div>
</div>

@if($errors->any())
    <div style="background:#FEE2E2;border:1px solid #FECACA;color:#991B1B;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13.5px;">
        {{ $errors->first() }}
    </div>
@endif

<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div style="display:grid;grid-template-columns:1.6fr 1fr;gap:20px;align-items:start;">
        {{-- Left Main Card --}}
        <div class="card" style="display:flex;flex-direction:column;gap:16px;">
            <div class="card-header" style="margin-bottom:4px;">
                <h2 class="card-title">মূল তথ্য</h2>
            </div>

            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">পণ্যের নাম (বাংলা) *</label>
                <input type="text" name="title" value="{{ old('title', $product->title) }}" placeholder="যেমন: গোল পাটালি" class="input" style="width:100%;" required>
            </div>

            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">সাবটাইটেল (ইংরেজি)</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $product->subtitle) }}" placeholder="যেমন: ROUND PATALI JAGGERY" class="input" style="width:100%;">
            </div>

            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">বিস্তারিত বিবরণ</label>
                <textarea name="description" rows="5" placeholder="পণ্যটি কীভাবে তৈরি, স্বাদ ও মান সম্পর্কে সংক্ষেপে লিখুন..." class="textarea" style="width:100%;">{{ old('description', $product->description) }}</textarea>
            </div>

            <div style="display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
                <div>
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">বিক্রয় মূল্য (৳) *</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" class="input" style="width:100%;" required>
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">পূর্বের মূল্য (৳)</label>
                    <input type="number" name="original_price" value="{{ old('original_price', $product->original_price) }}" placeholder="ঐচ্ছিক" class="input" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">ওজন *</label>
                    <input type="text" name="weight" value="{{ old('weight', $product->weight) }}" placeholder="১ কেজি" class="input" style="width:100%;" required>
                </div>
            </div>
        </div>

        {{-- Right Sidebar Card --}}
        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="card" style="display:flex;flex-direction:column;gap:14px;">
                <div class="card-header" style="margin-bottom:2px;">
                    <h2 class="card-title">ছবি ও ক্যাটাগরি</h2>
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">
                        {{ $product->exists ? 'নতুন ছবি পরিবর্তন করুন (ঐচ্ছিক)' : 'পণ্যের ছবি আপলোড' }}
                    </label>
                    <label for="imageFileInput" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;padding:18px;border:1.5px dashed var(--border-strong);border-radius:10px;background:#FAF8F5;cursor:pointer;text-align:center;">
                        <img id="imagePreview" src="{{ $product->image ?: '' }}" alt="" style="max-height:110px;object-fit:contain;border-radius:6px;display:{{ $product->image ? 'block' : 'none' }};">
                        <span style="font-size:12.5px;font-weight:600;color:var(--green);">ছবি বাছাই করতে ক্লিক করুন</span>
                        <span style="font-size:11px;color:var(--muted);">JPG / PNG / WebP · সর্বোচ্চ ৩MB</span>
                    </label>
                    <input id="imageFileInput" type="file" name="image_file" accept="image/*" style="display:none;" onchange="previewSelectedImage(this)">
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">ক্যাটাগরি *</label>
                        <select name="category" class="select" style="width:100%;">
                            <option value="jaggery" {{ old('category', $product->category) === 'jaggery' ? 'selected' : '' }}>গুড়</option>
                            <option value="homemade" {{ old('category', $product->category) === 'homemade' ? 'selected' : '' }}>হোমমেড</option>
                            <option value="mango" {{ old('category', $product->category) === 'mango' ? 'selected' : '' }}>ফ্রেশ আম</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">সর্ট অর্ডার</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="input" style="width:100%;">
                    </div>
                </div>

                <label class="switch-row">
                    <div>
                        <div style="font-size:13.5px;font-weight:600;">স্টকে আছে</div>
                        <div style="font-size:11.5px;color:var(--muted);">বন্ধ করলে সাইটে দেখাবে না</div>
                    </div>
                    <span class="switch">
                        <input type="checkbox" name="in_stock" value="1" {{ old('in_stock', $product->in_stock) ? 'checked' : '' }}>
                        <span class="switch-slider"></span>
                    </span>
                </label>

                <button type="submit" class="btn btn-green" style="width:100%;height:42px;font-size:14px;">
                    {{ $product->exists ? 'পরিবর্তন সেভ করুন' : 'পণ্য যুক্ত করুন' }}
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function previewSelectedImage(input) {
        const preview = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
