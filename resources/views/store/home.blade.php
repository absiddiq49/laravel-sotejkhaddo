@extends('layouts.store')

@section('content')
<div class="container">
    {{-- 1. Modern Admin-Managed Hero Slide Carousel --}}
    <section class="hero-wrap">
        <div class="hero-slider" id="heroSlider">
            @foreach($banners as $idx => $banner)
                <div class="hero-slide {{ $idx === 0 ? 'active' : '' }}" data-slide="{{ $idx }}">
                    <div>
                        @if($banner->badge)
                            <div class="hero-pill">{{ $banner->badge }}</div>
                        @endif
                        <h1 class="hero-title">{{ $banner->title }}</h1>
                        @if($banner->subtitle)
                            <p class="hero-subtitle">{{ $banner->subtitle }}</p>
                        @endif

                        <div class="hero-cta-row">
                            <a href="{{ $banner->cta_url }}" class="btn-hero-gold">
                                <span>{{ $banner->cta_text }}</span>
                                <span>→</span>
                            </a>
                            <a href="https://wa.me/8801615649989" target="_blank" class="btn-hero-ghost">
                                <span>হোয়াটসঅ্যাপে অর্ডার</span>
                            </a>
                        </div>

                        <div class="hero-stats">
                            <div><strong>৫,০০০+</strong>সন্তুষ্ট পরিবার</div>
                            <div><strong>১–৩ দিন</strong>সারা দেশে ডেলিভারি</div>
                            <div><strong>COD</strong>হাতে পেয়ে পেমেন্ট</div>
                        </div>
                    </div>

                    <div class="hero-slide-img-box">
                        <img src="{{ $banner->image }}" alt="{{ $banner->title }}">
                    </div>
                </div>
            @endforeach

            @if($banners->count() > 1)
                <button type="button" class="slider-arrow prev" onclick="moveSlide(-1)" aria-label="Previous slide">‹</button>
                <button type="button" class="slider-arrow next" onclick="moveSlide(1)" aria-label="Next slide">›</button>
                <div class="slider-dots">
                    @foreach($banners as $idx => $banner)
                        <button type="button" class="slider-dot {{ $idx === 0 ? 'active' : '' }}" onclick="goSlide({{ $idx }})" aria-label="Slide {{ $idx + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 2. Trust Strip (GhorerBazar + Khaas Food Style) --}}
    <section class="trust-grid" aria-label="আমাদের বৈশিষ্ট্য">
        <div class="trust-card">
            <span class="trust-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg></span>
            <div>
                <div class="trust-title">১০০% খাঁটি ও নিরাপদ</div>
                <div class="trust-sub">কোনো চিনি বা কৃত্রিম রং নেই</div>
            </div>
        </div>
        <div class="trust-card">
            <span class="trust-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/></svg></span>
            <div>
                <div class="trust-title">ক্যাশ অন ডেলিভারি</div>
                <div class="trust-sub">পণ্য হাতে পেয়ে টাকা দিন</div>
            </div>
        </div>
        <div class="trust-card">
            <span class="trust-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg></span>
            <div>
                <div class="trust-title">ফ্রি ডেলিভারি অফার</div>
                <div class="trust-sub">৳২,৬০০+ অর্ডারে সারা দেশে</div>
            </div>
        </div>
        <div class="trust-card">
            <span class="trust-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg></span>
            <div>
                <div class="trust-title">সহজ রিটার্ন পলিসি</div>
                <div class="trust-sub">ত্রুটি থাকলে ২৪ ঘণ্টায় বদল</div>
            </div>
        </div>
    </section>

    {{-- 3. Shop By Category --}}
    <section class="section-block">
        <div class="section-head">
            <div>
                <h2 class="section-heading">ক্যাটাগরি অনুযায়ী দেখুন</h2>
                <p class="section-sub">আপনার পছন্দের খাঁটি গ্রামীণ খাবার বেছে নিন</p>
            </div>
        </div>
        <div class="cat-grid">
            <a href="{{ route('home', ['category' => 'jaggery']) }}#products" class="cat-card">
                <div>
                    <div class="cat-card-title">খেজুরের গুড়</div>
                    <div class="cat-card-count">{{ \App\Support\Bn::num($counts['jaggery']) }}টি পণ্য · ঝোলা, পাটালি, বীজ</div>
                </div>
                <img src="/images/jaggery-patali.jpg" alt="খেজুরের গুড়">
            </a>
            <a href="{{ route('home', ['category' => 'homemade']) }}#products" class="cat-card">
                <div>
                    <div class="cat-card-title">হোমমেড খাবার</div>
                    <div class="cat-card-count">{{ \App\Support\Bn::num($counts['homemade']) }}টি পণ্য · আচার ও কুমড়ো বড়ি</div>
                </div>
                <img src="/images/pumpkin-bori.jpg" alt="হোমমেড">
            </a>
            <a href="{{ route('home', ['q' => 'কম্বো']) }}#products" class="cat-card">
                <div>
                    <div class="cat-card-title">ফ্যামিলি কম্বো</div>
                    <div class="cat-card-count">সাশ্রয়ী প্যাক · পরিবারের জন্য সেরা</div>
                </div>
                <img src="/images/jaggery-combo.jpg" alt="কম্বো অফার">
            </a>
        </div>
    </section>

    {{-- 4. Main Products Grid (GhorerBazar dual-CTA cards) --}}
    <section class="section-block" id="products">
        <div class="section-head">
            <div>
                <h2 class="section-heading">
                    @if($search !== '')
                        খোঁজের ফলাফল: “{{ $search }}”
                    @else
                        আমাদের জনপ্রিয় পণ্যসমূহ
                    @endif
                </h2>
                <p class="section-sub">মোট {{ \App\Support\Bn::num($products->count()) }}টি পণ্য পাওয়া গেছে</p>
            </div>
            <div class="filter-bar">
                <a href="{{ route('home') }}#products" class="filter-pill {{ $activeCategory === 'all' && $search === '' ? 'active' : '' }}">সব</a>
                <a href="{{ route('home', ['category' => 'jaggery']) }}#products" class="filter-pill {{ $activeCategory === 'jaggery' ? 'active' : '' }}">খেজুরের গুড়</a>
                <a href="{{ route('home', ['category' => 'homemade']) }}#products" class="filter-pill {{ $activeCategory === 'homemade' ? 'active' : '' }}">হোমমেড</a>
            </div>
        </div>

        <div class="products-grid">
            @forelse($products as $product)
                <article class="p-card">
                    @if($product->discount_percent)
                        <span class="p-discount-badge">-{{ \App\Support\Bn::num($product->discount_percent) }}%</span>
                    @endif

                    <a href="{{ route('product.show', $product->slug) }}" class="p-img-wrap">
                        <img src="{{ $product->image }}" alt="{{ $product->title }}" loading="lazy">
                    </a>

                    <span class="p-weight-chip">{{ $product->weight }}</span>

                    <h3 class="p-title">
                        <a href="{{ route('product.show', $product->slug) }}">{{ $product->title }}</a>
                    </h3>

                    <div class="p-price-row">
                        <span class="p-price">{{ \App\Support\Bn::taka($product->price) }}</span>
                        @if($product->original_price)
                            <span class="p-old-price">{{ \App\Support\Bn::taka($product->original_price) }}</span>
                        @endif
                    </div>

                    <div class="p-actions">
                        <a href="{{ route('order.page', ['product' => $product->slug, 'qty' => 1]) }}" class="btn-card-order">অর্ডার করুন</a>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn-card-bag" title="ব্যাগে যোগ করুন" aria-label="ব্যাগে যোগ করুন">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M12 10v6"/><path d="M9 13h6"/></svg>
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div style="grid-column:1 / -1;background:#fff;border:1px solid var(--border);border-radius:12px;padding:48px 20px;text-align:center;">
                    <p style="color:var(--ink-secondary);margin-bottom:12px;">“{{ $search }}” দিয়ে কোনো পণ্য পাওয়া যায়নি।</p>
                    <a href="{{ route('home') }}#products" class="btn-primary">সব পণ্য দেখুন</a>
                </div>
            @endforelse
        </div>
    </section>

    {{-- 5. Featured Spotlight Banner --}}
    @if($spotlightProduct)
        <section class="section-block">
            <div class="promo-split">
                <div class="promo-left">
                    <div class="promo-eyebrow">টক-ঝাল-মিষ্টি স্পেশাল</div>
                    <h2 class="promo-title">ঘরে তৈরি {{ $spotlightProduct->title }}</h2>
                    <p class="promo-desc">{{ $spotlightProduct->description }}</p>
                    <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                        <a href="{{ route('order.page', ['product' => $spotlightProduct->slug, 'qty' => 1]) }}" class="btn-hero-gold">এখনই অর্ডার করুন →</a>
                        <span style="font-size:15px;"><strong>{{ \App\Support\Bn::taka($spotlightProduct->price) }}</strong> · {{ $spotlightProduct->weight }}</span>
                    </div>
                </div>
                <div class="promo-right">
                    <img src="{{ $spotlightProduct->image }}" alt="{{ $spotlightProduct->title }}">
                </div>
            </div>
        </section>
    @endif

    {{-- 6. Customer Reviews (BD Social Proof) --}}
    <section class="section-block" id="reviews">
        <div class="section-head">
            <div>
                <h2 class="section-heading">গ্রাহকদের মতামত</h2>
                <p class="section-sub">সারা দেশ থেকে আমাদের নিয়মিত গ্রাহকদের অভিজ্ঞতা</p>
            </div>
        </div>
        <div class="reviews-grid">
            <div class="review-card">
                <div class="review-stars">★★★★★</div>
                <p class="review-text">“গোল পাটালি আর ঝোলা গুড় দুটোই দারুণ! একদম ছোটবেলার গ্রামের খাঁটি ঘ্রাণ পেয়েছি। প্যাকেজিংও খুব সুন্দর ছিল।”</p>
                <div class="review-author">তানভীর আহমেদ</div>
                <div class="review-city">ধানমন্ডি, ঢাকা</div>
            </div>
            <div class="review-card">
                <div class="review-stars">★★★★★</div>
                <p class="review-text">“আমসত্ত্ব আচারটা অসাধারণ! টক-ঝাল-মিষ্টির ব্যালেন্স একদম পারফেক্ট। ২ দিনের মধ্যে হাতে পেয়েছি।”</p>
                <div class="review-author">নুসরাত জাহান</div>
                <div class="review-city">খুলশী, চট্টগ্রাম</div>
            </div>
            <div class="review-card">
                <div class="review-stars">★★★★★</div>
                <p class="review-text">“অর্ডার মেমো দেখে খুব সহজেই অর্ডার করতে পেরেছি। কোনো অগ্রিম টাকা লাগেনি, পণ্য দেখে তারপর পেমেন্ট করেছি।”</p>
                <div class="review-author">মাহমুদুল হাসান</div>
                <div class="review-city">জিন্দাবাজার, সিলেট</div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const slides = Array.from(document.querySelectorAll('.hero-slide'));
        const dots = Array.from(document.querySelectorAll('.slider-dot'));
        if (slides.length <= 1) return;
        let current = 0;
        window.goSlide = function (i) {
            current = (i + slides.length) % slides.length;
            slides.forEach((s, si) => s.classList.toggle('active', si === current));
            dots.forEach((d, di) => d.classList.toggle('active', di === current));
        };
        window.moveSlide = function (delta) {
            window.goSlide(current + delta);
        };
        setInterval(() => window.goSlide(current + 1), 5000);
    })();
</script>
@endpush
