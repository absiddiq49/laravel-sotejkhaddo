@extends('layouts.store')

@section('title', $product->title . ' — সতেজ খাদ্য')

@section('content')
<div class="pdp-wrapper">
    {{-- Breadcrumb --}}
    <div class="pdp-breadcrumb">
        <a href="{{ route('home') }}" class="pdp-crumb-link">হোম</a>
        <span>›</span>
        <a href="{{ route('home', ['category' => $product->category]) }}#best-sellers" class="pdp-crumb-link">{{ $product->category_label }}</a>
        <span>›</span>
        <span style="color:var(--ink-primary);font-weight:500;">{{ $product->title }}</span>
    </div>

    {{-- 2-Column Product Hero --}}
    <section class="pdp-hero">
        <div class="pdp-image-card">
            @if($product->discount_percent)
                <span class="pdp-discount-pill">-{{ \App\Support\Bn::num($product->discount_percent) }}%</span>
            @endif
            <div class="pdp-cod-stamp">
                <span>আগে পণ্য</span>
                <strong>পরে পেমেন্ট</strong>
                <small>ক্যাশ অন ডেলিভারি</small>
            </div>
            <img src="{{ $product->image }}" alt="{{ $product->title }}" class="pdp-main-img">
        </div>

        <div class="pdp-info-col">
            <h1 class="pdp-title">{{ $product->title }}</h1>

            <div class="pdp-price-row">
                <span class="pdp-price">{{ \App\Support\Bn::taka($product->price) }}</span>
                @if($product->original_price)
                    <span class="pdp-original-price">{{ \App\Support\Bn::taka($product->original_price) }}</span>
                @endif
            </div>

            <div class="pdp-variant-label">পরিমাণ</div>
            <div class="pdp-variant-box">
                <div style="display:flex;align-items:center;gap:12px;">
                    <img src="{{ $product->image }}" alt="{{ $product->title }}" style="width:34px;height:34px;object-fit:contain;border-radius:6px;background:#fff;">
                    <span style="font-weight:600;font-size:15px;">{{ $product->weight }}</span>
                </div>
                <span style="font-weight:700;font-size:15px;">{{ \App\Support\Bn::taka($product->price) }}</span>
            </div>

            {{-- Direct Order Form --}}
            <form action="{{ route('order.page') }}" method="GET">
                <input type="hidden" name="product" value="{{ $product->slug }}">
                <input type="hidden" name="qty" id="directQtyInput" value="1">
                <div class="pdp-order-row">
                    <div class="pdp-qty-stepper">
                        <button type="button" onclick="changeQty(-1)">−</button>
                        <span id="qtyDisplay">১</span>
                        <button type="button" onclick="changeQty(1)">+</button>
                    </div>
                    <button type="submit" class="btn-golden-pill">
                        <span>অর্ডার করুন</span><span>→</span>
                    </button>
                </div>
            </form>

            {{-- Add to Bag --}}
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="qty" id="cartQtyInput" value="1">
                <button type="submit" class="btn-outline-pill">ব্যাগে রাখুন</button>
            </form>

            <div class="pdp-or-divider"><span>অথবা</span></div>

            <div class="pdp-quick-order-grid">
                <a href="tel:+8801700000000" class="btn-espresso-pill">📞 ফোনে অর্ডার</a>
                <a href="https://wa.me/8801700000000?text={{ urlencode('হ্যালো সতেজ খাদ্য, আমি '.$product->title.' ('.$product->weight.') অর্ডার করতে চাই।') }}" target="_blank" class="btn-whatsapp-pill">💬 হোয়াটসঅ্যাপে অর্ডার</a>
            </div>
        </div>
    </section>

    {{-- Push-Pin Ruled Notebook Section --}}
    <section class="pdp-details-section">
        <div class="pdp-details-header">
            <h2 class="pdp-details-heading">বিস্তারিত <span class="script-inline">জেনে নিন</span></h2>
            <div class="pdp-tabs">
                <button type="button" id="tabDetailsBtn" class="filter-pill active" style="border:1px solid var(--border-hairline);" onclick="switchNoteTab('details')">বিবরণ</button>
                <button type="button" id="tabDeliveryBtn" class="filter-pill" style="border:1px solid var(--border-hairline);" onclick="switchNoteTab('delivery')">ডেলিভারি ও পেমেন্ট</button>
            </div>
        </div>

        <div class="notebook-card">
            <div class="notebook-pin"></div>
            <div class="notebook-header">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M19 3C11 3.5 5 8.5 4 17C3.7 19.2 4.5 21 4.5 21C4.5 21 11.5 20.2 16 14.5C19.5 10 19.8 5.5 19 3Z" fill="#0E4D2B"/><path d="M21 7C16.5 7.5 13 10.5 12.5 15.5C12.3 17 12.8 18 12.8 18C12.8 18 17 17.4 19.5 14C21.5 11.2 21.5 8.5 21 7Z" fill="#F28C18"/></svg>
                <div style="text-align:center;">
                    <div id="noteHeading" style="font-family:var(--font-serif);font-size:20px;font-weight:700;">বিবরণ</div>
                    <div style="font-size:12px;color:var(--ink-muted);">{{ $product->title }}</div>
                </div>
                <div style="text-align:right;font-size:11px;color:var(--ink-muted);">
                    <div>নং: ০১</div>
                    <div>পৃষ্ঠা: ০১</div>
                </div>
            </div>

            <div class="notebook-ruled-body" id="noteBodyDetails">
                <p>{{ $product->description }}</p>
                <p style="margin-top:10px;"><strong>উপাদান ও মান:</strong> শতভাগ প্রাকৃতিক ও খাঁটি উপাদানে তৈরি। কোনো কৃত্রিম রং, চিনি বা কেমিক্যাল প্রিজারভেটিভ নেই।</p>
            </div>
            <div class="notebook-ruled-body" id="noteBodyDelivery" style="display:none;">
                <p><strong>ডেলিভারি সময়:</strong> ঢাকার ভেতরে ১–২ কর্মদিবস (৳৬০) এবং ঢাকার বাইরে সারা দেশে ২–৩ কর্মদিবস (৳১০০)।</p>
                <p style="margin-top:10px;"><strong>পেমেন্ট পদ্ধতি:</strong> সম্পূর্ণ ক্যাশ অন ডেলিভারি—পণ্য হাতে পেয়ে দেখে তারপর মূল্য পরিশোধ করবেন। ৳২,৬০০+ অর্ডারে ডেলিভারি সম্পূর্ণ ফ্রি!</p>
            </div>
        </div>
    </section>

    {{-- Golden Marquee --}}
    <div class="golden-marquee-band">
        <div class="marquee-track">
            @for($i = 0; $i < 6; $i++)
                <div class="golden-marquee-item">
                    <span>• ক্যাশ অন ডেলিভারি</span>
                    <span>• সারাদেশে ডেলিভারি</span>
                    <span>• ৳২৬০০+ অর্ডারে ফ্রি ডেলিভারি</span>
                    <span>• রাজশাহী থেকে সরাসরি</span>
                    <span>• সতেজ খাদ্য</span>
                </div>
            @endfor
        </div>
    </div>

    {{-- More Products --}}
    <section>
        <div class="section-header-band">
            <div class="section-header-main"><h2 class="section-title">আরও <strong>দেখুন</strong></h2></div>
            <div class="section-header-aside"><a href="{{ route('home') }}#best-sellers" class="text-link-arrow">সব দেখুন →</a></div>
        </div>
        <div class="products-grid">
            @foreach($related as $item)
                <article class="product-card">
                    <div class="product-card-top">
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item->id }}">
                            <button type="submit" class="add-to-cart-pill">🛍 ব্যাগে রাখুন</button>
                        </form>
                    </div>
                    <a href="{{ route('product.show', $item->slug) }}" class="product-img-box"><img src="{{ $item->image }}" alt="{{ $item->title }}" loading="lazy"></a>
                    <div class="product-info">
                        <h3 class="product-title"><a href="{{ route('product.show', $item->slug) }}">{{ $item->title }}</a></h3>
                        <div class="product-subtitle">{{ $item->subtitle }}</div>
                        <div class="product-price-row">
                            <span class="price-current">{{ \App\Support\Bn::taka($item->price) }}</span>
                            @if($item->original_price)<span class="price-original">{{ \App\Support\Bn::taka($item->original_price) }}</span>@endif
                            <span class="product-weight">{{ $item->weight }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Recently Viewed --}}
    @if($recentlyViewed->isNotEmpty())
        <section>
            <div class="section-header-band">
                <div class="section-header-main"><h2 class="section-title">সম্প্রতি <strong>দেখা</strong></h2></div>
                <div class="section-header-aside">আপনার দেখা পণ্য</div>
            </div>
            <div class="products-grid">
                @foreach($recentlyViewed as $item)
                    <article class="product-card">
                        <a href="{{ route('product.show', $item->slug) }}" class="product-img-box"><img src="{{ $item->image }}" alt="{{ $item->title }}" loading="lazy"></a>
                        <div class="product-info">
                            <h3 class="product-title"><a href="{{ route('product.show', $item->slug) }}">{{ $item->title }}</a></h3>
                            <div class="product-price-row">
                                <span class="price-current">{{ \App\Support\Bn::taka($item->price) }}</span>
                                <span class="product-weight">{{ $item->weight }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    const bnDigits = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
    const toBn = n => String(n).replace(/\d/g, d => bnDigits[d]);
    let qty = 1;
    function changeQty(delta) {
        qty = Math.max(1, qty + delta);
        document.getElementById('qtyDisplay').textContent = toBn(qty);
        document.getElementById('directQtyInput').value = qty;
        document.getElementById('cartQtyInput').value = qty;
    }
    function switchNoteTab(tab) {
        const isDetails = tab === 'details';
        document.getElementById('tabDetailsBtn').classList.toggle('active', isDetails);
        document.getElementById('tabDeliveryBtn').classList.toggle('active', !isDetails);
        document.getElementById('noteHeading').textContent = isDetails ? 'বিবরণ' : 'ডেলিভারি ও পেমেন্ট';
        document.getElementById('noteBodyDetails').style.display = isDetails ? 'block' : 'none';
        document.getElementById('noteBodyDelivery').style.display = isDetails ? 'none' : 'block';
    }
</script>
@endpush
