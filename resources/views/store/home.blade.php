@extends('layouts.store')

@section('content')
    {{-- 1. Hero Section with 4-Stage Interactive Accordion --}}
    <section class="hero-section" id="top">
        <div class="hero-top">
            <div>
                <h1 class="hero-title">
                    খেজুরের
                    <strong>খাঁটি গুড়</strong>
                </h1>
                <p class="hero-subtitle">শীতের ভোরের রস, মাটির চুলায় জ্বাল।</p>
            </div>
            <a href="{{ route('home', ['category' => 'jaggery']) }}#best-sellers" class="btn-primary">
                <span>অর্ডার করুন</span>
                <span>→</span>
            </a>
        </div>

        <div class="hero-stages" id="heroStages">
            @foreach($heroStages as $idx => $stage)
                <div class="hero-stage-card {{ $idx === 0 ? 'active' : '' }} {{ $stage['is_photo'] ? 'is-photo' : '' }}" data-stage="{{ $idx }}">
                    @if($stage['is_photo'])
                        <img src="{{ $stage['image'] }}" alt="{{ $stage['title'] }}" class="stage-bg">
                    @else
                        <div class="stage-product-img-wrap">
                            <img src="{{ $stage['image'] }}" alt="{{ $stage['title'] }}" class="stage-product-img">
                        </div>
                    @endif

                    <div class="stage-content">
                        <div class="stage-time">{{ $stage['time'] }}</div>
                        <div class="stage-title">{{ $stage['title'] }}</div>
                        <div class="stage-extra" style="{{ $idx === 0 ? '' : 'display:none;' }}">
                            <p class="stage-desc">{{ $stage['desc'] }}</p>
                            @if($stage['link_label'] && $stage['slug'])
                                <div class="stage-footer-link">
                                    <span class="stage-price">{{ \App\Support\Bn::taka($stage['price']) }}</span>
                                    <a href="{{ route('product.show', $stage['slug']) }}" class="stage-link-underline">{{ $stage['link_label'] }}</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 2. Categories --}}
    <section aria-label="আমাদের ক্যাটাগরিসমূহ">
        <div class="section-header-band">
            <div class="section-header-main">
                <h2 class="section-title">আমাদের <strong>ক্যাটাগরিসমূহ</strong></h2>
            </div>
            <div class="section-header-aside">যা খুঁজছেন</div>
        </div>

        <div class="categories-grid">
            <a href="{{ route('home', ['category' => 'all']) }}#best-sellers" class="category-cell">
                <div class="category-img-wrap"><img src="/images/fresh-mango.jpg" alt="ফ্রেশ আম" class="category-img"></div>
                <div class="category-inner-card" style="background:var(--pastel-mango);">
                    <div>
                        <div class="cat-num">০১</div>
                        <h3 class="cat-title">ফ্রেশ আম</h3>
                        <div class="cat-en">FRESH MANGO · শীঘ্রই</div>
                    </div>
                    <span class="cat-arrow-btn">→</span>
                </div>
            </a>
            <a href="{{ route('home', ['category' => 'homemade']) }}#best-sellers" class="category-cell">
                <div class="category-img-wrap"><img src="/images/pumpkin-bori.jpg" alt="হোমমেড" class="category-img"></div>
                <div class="category-inner-card" style="background:var(--pastel-homemade);">
                    <div>
                        <div class="cat-num">০২</div>
                        <h3 class="cat-title">হোমমেড</h3>
                        <div class="cat-en">HOMEMADE · {{ \App\Support\Bn::num($counts['homemade']) }}টি পণ্য</div>
                    </div>
                    <span class="cat-arrow-btn">→</span>
                </div>
            </a>
            <a href="{{ route('home', ['category' => 'jaggery']) }}#best-sellers" class="category-cell">
                <div class="category-img-wrap"><img src="/images/jaggery-patali.jpg" alt="গুড়" class="category-img"></div>
                <div class="category-inner-card" style="background:var(--pastel-jaggery);">
                    <div>
                        <div class="cat-num">০৩</div>
                        <h3 class="cat-title">গুড়</h3>
                        <div class="cat-en">JAGGERY · {{ \App\Support\Bn::num($counts['jaggery']) }}টি পণ্য</div>
                    </div>
                    <span class="cat-arrow-btn">→</span>
                </div>
            </a>
        </div>
    </section>

    {{-- 3. Promise Marquee --}}
    <div class="marquee-band">
        <div class="marquee-track">
            @for($i = 0; $i < 3; $i++)
                @foreach(['১–৩ দিনে ডেলিভারি, সারা দেশে', '৳০ ডেলিভারি চার্জ, ৳২,৬০০+ অর্ডারে', '১০০% খাঁটি খেজুরের রস', '০ গ্রাম চিনি বা রং'] as $p)
                    <div class="marquee-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M19 3C11 3.5 5 8.5 4 17C3.7 19.2 4.5 21 4.5 21C4.5 21 11.5 20.2 16 14.5C19.5 10 19.8 5.5 19 3Z" fill="#0E4D2B"/><path d="M21 7C16.5 7.5 13 10.5 12.5 15.5C12.3 17 12.8 18 12.8 18C12.8 18 17 17.4 19.5 14C21.5 11.2 21.5 8.5 21 7Z" fill="#F28C18"/></svg>
                        <span>{{ $p }}</span>
                    </div>
                @endforeach
            @endfor
        </div>
    </div>

    {{-- 4. Best Sellers Grid --}}
    <section id="best-sellers" aria-label="সেরা বিক্রি">
        <div class="section-header-band">
            <div class="section-header-main">
                <h2 class="section-title">
                    @if($search !== '')
                        খোঁজের ফলাফল: <strong>“{{ $search }}”</strong>
                    @else
                        সেরা <strong>বিক্রি</strong>
                    @endif
                </h2>
                <div class="filter-pills">
                    <a href="{{ route('home', ['category' => 'all']) }}#best-sellers" class="filter-pill {{ $activeCategory === 'all' && $search === '' ? 'active' : '' }}">সব</a>
                    <a href="{{ route('home', ['category' => 'homemade']) }}#best-sellers" class="filter-pill {{ $activeCategory === 'homemade' ? 'active' : '' }}">হোমমেড</a>
                    <a href="{{ route('home', ['category' => 'jaggery']) }}#best-sellers" class="filter-pill {{ $activeCategory === 'jaggery' ? 'active' : '' }}">গুড়</a>
                </div>
            </div>
            <div class="section-header-aside">
                <a href="{{ route('home', ['category' => 'all']) }}#best-sellers" class="text-link-arrow">সব পণ্য →</a>
            </div>
        </div>

        <div class="products-grid">
            @forelse($products as $product)
                <article class="product-card">
                    <div class="product-card-top">
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="add-to-cart-pill">🛍 ব্যাগে রাখুন</button>
                        </form>
                    </div>
                    <a href="{{ route('product.show', $product->slug) }}" class="product-img-box">
                        <img src="{{ $product->image }}" alt="{{ $product->title }}" loading="lazy">
                    </a>
                    <div class="product-info">
                        <h3 class="product-title"><a href="{{ route('product.show', $product->slug) }}">{{ $product->title }}</a></h3>
                        <div class="product-subtitle">{{ $product->subtitle }}</div>
                        <div class="product-price-row">
                            <span class="price-current">{{ \App\Support\Bn::taka($product->price) }}</span>
                            @if($product->original_price)
                                <span class="price-original">{{ \App\Support\Bn::taka($product->original_price) }}</span>
                            @endif
                            <span class="product-weight">{{ $product->weight }}</span>
                        </div>
                    </div>
                </article>
            @empty
                <div style="grid-column:1 / -1;padding:48px 24px;text-align:center;color:var(--ink-secondary);">
                    কোনো পণ্য পাওয়া যায়নি। <a href="{{ route('home') }}" style="text-decoration:underline;color:var(--ink-primary);">সব পণ্য দেখুন</a>
                </div>
            @endforelse
        </div>
    </section>

    {{-- 5. Brand Story --}}
    <section class="story-section" id="our-story">
        <div class="story-left">
            <div class="eyebrow">আমাদের গল্প</div>
            <h2 class="story-heading">রস থেকে <strong>পাটালী</strong></h2>
            <p class="story-copy">শীতের ভোরে রাজশাহীর গাছিরা খেজুরের রস নামান। সেদিনই সেই রস জ্বাল দিয়ে আমরা গুড় আর পাটালী বানাই, যেভাবে আমাদের দাদি-নানিরা বানাতেন।</p>
            <div class="story-steps">
                <div class="story-step"><span class="story-step-num">১</span><span><strong>ভোরে রস সংগ্রহ</strong> — রাতভর জমা হওয়া টাটকা রস, সূর্য ওঠার আগেই।</span></div>
                <div class="story-step"><span class="story-step-num">২</span><span><strong>ধীরে জ্বাল</strong> — বড় কড়াইয়ে ঘণ্টার পর ঘণ্টা, কোনো চিনি বা রং ছাড়া।</span></div>
                <div class="story-step"><span class="story-step-num">৩</span><span><strong>আপনার দরজায়</strong> — ঢাকায় ১–২ দিন, সারা দেশে ২–৩ দিনে।</span></div>
            </div>
        </div>
        <div class="story-right">
            <div class="story-reel-card">
                <img src="/images/story-orchard.jpg" alt="রাজশাহীর খেজুর বাগান">
                <div class="story-reel-overlay">
                    <div class="reel-badge"><span>সতেজ খাদ্য · প্রতিষ্ঠাতার কথা</span></div>
                    <div class="reel-caption-box">
                        <div style="font-weight:600;color:#F7C948;margin-bottom:4px;">আসলে গুড় তৈরির এই প্রসেসটা...</div>
                        <div style="font-size:11.5px;opacity:0.9;">রাজশাহীর খেজুর বাগান থেকে, খাঁটি গুড় তৈরির গল্প</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Spotlight (Amsotto Achar) --}}
    @if($spotlightProduct)
        <section class="spotlight-section">
            <div class="spotlight-left">
                <div class="script-eyebrow">টক-ঝাল-মিষ্টি</div>
                <div class="spotlight-sub-title">আমসত্ত্ব</div>
                <h2 class="spotlight-big-title">আচার</h2>
                <p class="spotlight-desc">খাঁটি আমসত্ত্বে তৈরি, মিষ্টি-টক-ঝালের দারুণ সমন্বয়।</p>
                <div class="spotlight-cta-row">
                    <a href="{{ route('order.page', ['product' => $spotlightProduct->slug, 'qty' => 1]) }}" class="btn-primary">
                        <span>এখনই অর্ডার করুন</span><span>→</span>
                    </a>
                    <span style="font-size:14px;color:var(--ink-secondary);">{{ $spotlightProduct->weight }} <strong>{{ \App\Support\Bn::taka($spotlightProduct->price) }}</strong></span>
                </div>
            </div>
            <div class="spotlight-right">
                <div class="price-circle-badge">
                    <strong>{{ \App\Support\Bn::taka($spotlightProduct->price) }}</strong>
                    <span>থেকে শুরু</span>
                </div>
                <a href="{{ route('product.show', $spotlightProduct->slug) }}">
                    <img src="{{ $spotlightProduct->image }}" alt="{{ $spotlightProduct->title }}" class="spotlight-img">
                </a>
            </div>
        </section>
    @endif

    {{-- 7. Homemade Showcase --}}
    @if($homemadeProducts->isNotEmpty())
        <section>
            <div class="section-header-band">
                <div class="section-header-main">
                    <h2 class="section-title">ঘরে <strong>তৈরি</strong></h2>
                </div>
                <div class="section-header-aside">
                    <a href="{{ route('home', ['category' => 'homemade']) }}#best-sellers" class="text-link-arrow">হোমমেড সব →</a>
                </div>
            </div>
            <div class="homemade-grid">
                @foreach($homemadeProducts as $item)
                    <div class="homemade-card">
                        <a href="{{ route('product.show', $item->slug) }}">
                            <img src="{{ $item->image }}" alt="{{ $item->title }}" class="homemade-card-img">
                        </a>
                        <div>
                            <h3 class="homemade-card-title">{{ $item->title }}</h3>
                            <p class="homemade-card-desc">{{ $item->description }}</p>
                            <a href="{{ route('product.show', $item->slug) }}" class="text-link-arrow">{{ \App\Support\Bn::taka($item->price) }} থেকে →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
    (function () {
        const cards = Array.from(document.querySelectorAll('.hero-stage-card'));
        if (!cards.length) return;
        let idx = 0;
        function activate(i) {
            idx = i;
            cards.forEach((c, ci) => {
                c.classList.toggle('active', ci === i);
                const extra = c.querySelector('.stage-extra');
                if (extra) extra.style.display = ci === i ? 'block' : 'none';
            });
        }
        cards.forEach((c, ci) => c.addEventListener('click', () => activate(ci)));
        setInterval(() => activate((idx + 1) % cards.length), 5200);
    })();
</script>
@endpush
