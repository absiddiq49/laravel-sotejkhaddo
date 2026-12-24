@extends('layouts.store')

@section('title', $product->title . ' — সতেজ খাদ্য')

@section('content')
<div class="pdp-wrapper">
    {{-- Breadcrumb --}}
    <div class="pdp-breadcrumb">
        <a href="{{ route('home') }}" class="pdp-crumb-link">হোম</a>
        <span>›</span>
        <a href="{{ route('home', ['category' => $product->category]) }}#products" class="pdp-crumb-link">{{ $product->category_label }}</a>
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
                <a href="tel:+8801615649989" class="pdp-cta-card pdp-cta-phone">
                    <span class="pdp-cta-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </span>
                    <span class="pdp-cta-text">
                        <strong>ফোনে অর্ডার করুন</strong>
                        <small>০১৬১৫-৬৪৯৯৮৯</small>
                    </span>
                </a>
                <a href="https://wa.me/8801615649989?text={{ urlencode('হ্যালো সতেজ খাদ্য, আমি '.$product->title.' ('.$product->weight.') অর্ডার করতে চাই।') }}" target="_blank" class="pdp-cta-card pdp-cta-wa">
                    <span class="pdp-cta-icon">
                        <svg width="21" height="21" viewBox="0 0 32 32" fill="currentColor"><path d="M16.004 3C8.834 3 3 8.834 3 16.004c0 2.293.599 4.53 1.737 6.503L3 29l6.652-1.745a12.95 12.95 0 0 0 6.352 1.653h.005C23.175 28.908 29 23.074 29 15.904 29 8.834 23.175 3 16.004 3zm7.588 18.426c-.318.894-1.855 1.709-2.559 1.812-.654.097-1.483.138-2.391-.151-.551-.175-1.258-.408-2.164-.799-3.808-1.644-6.294-5.479-6.485-5.733-.19-.254-1.547-2.058-1.547-3.927 0-1.868.978-2.787 1.325-3.168.348-.381.758-.476 1.01-.476.253 0 .506.002.728.013.234.011.547-.089.856.652.318.762 1.077 2.63 1.172 2.821.095.19.158.413.032.667-.127.254-.19.413-.381.635-.19.222-.4.496-.572.667-.19.19-.389.397-.167.778.222.381.988 1.63 2.121 2.64 1.457 1.298 2.685 1.701 3.066 1.891.381.19.603.159.825-.095.222-.254.952-1.111 1.206-1.492.254-.381.508-.317.857-.19.349.127 2.216 1.045 2.597 1.236.381.19.635.286.729.444.095.159.095.921-.223 1.815z"/></svg>
                    </span>
                    <span class="pdp-cta-text">
                        <strong>হোয়াটসঅ্যাপে অর্ডার</strong>
                        <small>দ্রুত মেসেজ দিন</small>
                    </span>
                </a>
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
            <div class="section-header-aside"><a href="{{ route('home') }}#products" class="text-link-arrow">সব দেখুন →</a></div>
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
