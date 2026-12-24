<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'সতেজ খাদ্য | SotejKhaddo — খাঁটি ও নিরাপদ গ্রামীণ খাবার')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Galada&family=Geist:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sotejkhaddo.css') }}?v={{ filemtime(public_path('css/sotejkhaddo.css')) }}">
</head>
<body>
    {{-- Top Utility Bar (BD E-Commerce Standard) --}}
    <div class="utility-bar">
        <div class="utility-inner">
            <div class="utility-group">
                <a href="tel:+8801615649989" class="utility-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>০১৬১৫-৬৪৯৯৮৯</span>
                </a>
                <span class="utility-link" style="font-weight:600;">• ৳২,৬০০+ অর্ডারে ফ্রি ডেলিভারি</span>
            </div>
            <div class="utility-group utility-hide-mobile">
                <a href="{{ route('order.track') }}" class="utility-link">অর্ডার ট্র্যাক</a>
                <a href="{{ route('admin.login') }}" class="utility-link" style="opacity:0.85;">অ্যাডমিন</a>
            </div>
        </div>
    </div>

    {{-- Sticky Main Header with Prominent Search --}}
    <header class="site-header">
        <div class="header-main">
            <div style="display:flex;align-items:center;gap:10px;">
                <button type="button" class="mobile-menu-trigger" onclick="document.getElementById('mobileDrawer').style.display='flex'" aria-label="Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" x2="21" y1="6" y2="6"/><line x1="3" x2="21" y1="12" y2="12"/><line x1="3" x2="21" y1="18" y2="18"/></svg>
                </button>
                <a href="{{ route('home') }}" class="header-logo" aria-label="Sotej Khaddo">
                    <img src="{{ asset('images/sotejkhaddo-logo.png') }}?v={{ filemtime(public_path('images/sotejkhaddo-logo.png')) }}" alt="Sotej Khaddo — সতেজ খাদ্য" style="height:44px;width:auto;object-fit:contain;">
                </a>
            </div>

            <form action="{{ route('home') }}#products" method="GET" class="header-search">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="পণ্য খুঁজুন (গুড়, পাটালি, আচার...)">
                <button type="submit">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <span>খুঁজুন</span>
                </button>
            </form>

            <div class="header-actions">
                <a href="{{ route('order.track') }}" class="header-action-btn" title="অর্ডার ট্র্যাক">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>
                    <span class="header-action-label">ট্র্যাক</span>
                </a>
                <button type="button" class="header-action-btn" onclick="document.getElementById('cartDrawer').style.display='flex'" aria-label="ব্যাগ">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span class="header-action-label">ব্যাগ</span>
                    <span class="cart-badge">{{ \App\Support\Bn::num($cartCount ?? 0) }}</span>
                </button>
            </div>
        </div>

        {{-- Category Pill Nav Bar --}}
        <nav class="cat-nav-bar" aria-label="Categories">
            <div class="cat-nav-inner">
                <a href="{{ route('home') }}#products" class="cat-nav-pill {{ ($activeCategory ?? 'all') === 'all' && !request('q') ? 'active' : '' }}">সব পণ্য</a>
                <a href="{{ route('home', ['category' => 'jaggery']) }}#products" class="cat-nav-pill {{ ($activeCategory ?? '') === 'jaggery' ? 'active' : '' }}">খেজুরের গুড়</a>
                <a href="{{ route('home', ['category' => 'homemade']) }}#products" class="cat-nav-pill {{ ($activeCategory ?? '') === 'homemade' ? 'active' : '' }}">হোমমেড</a>
                <a href="{{ route('home', ['q' => 'কম্বো']) }}#products" class="cat-nav-pill">কম্বো অফার</a>
                <a href="{{ route('home') }}#reviews" class="cat-nav-pill">গ্রাহক মতামত</a>
                <a href="{{ route('order.track') }}" class="cat-nav-pill">অর্ডার ট্র্যাক</a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Clean Compact Footer --}}
    <footer class="site-footer">
        <div class="footer-grid">
            <div>
                <div style="margin-bottom:14px;">
                    <img src="{{ asset('images/sotejkhaddo-logo.png') }}?v={{ filemtime(public_path('images/sotejkhaddo-logo.png')) }}" alt="Sotej Khaddo" style="height:46px;width:auto;object-fit:contain;filter:brightness(1.12);">
                </div>
                <p style="font-size:13.5px;color:rgba(255,255,255,0.72);line-height:1.7;max-width:320px;">
                    রাজশাহীর নিজস্ব বাগান থেকে সংগৃহীত শতভাগ খাঁটি খেজুরের গুড় ও ঘরে তৈরি ঐতিহ্যবাহী খাবার।
                </p>
                <div class="pay-badges">
                    <span class="cod-badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                        Cash on Delivery
                    </span>
                    <span class="bkash-badge">
                        <svg width="16" height="16" viewBox="0 0 32 32" fill="#E2136E"><path d="M16.2 4 11 16.5l7.5 1.8L23 6.2 16.2 4zm-5.8 13.6L6 28l9.8-6.4-5.4-4zm10.6 1.4-4.2 3.2L26 24.5l-5-5.5z"/></svg>
                        <span>bKash · ০১৬১৫-৬৪৯৯৮৯</span>
                    </span>
                </div>
            </div>
            <div>
                <div class="footer-heading">ক্যাটাগরি</div>
                <ul class="footer-list">
                    <li><a href="{{ route('home', ['category' => 'all']) }}#products">সব পণ্য</a></li>
                    <li><a href="{{ route('home', ['category' => 'jaggery']) }}#products">খেজুরের গুড়</a></li>
                    <li><a href="{{ route('home', ['category' => 'homemade']) }}#products">হোমমেড খাবার</a></li>
                    <li><a href="{{ route('home', ['q' => 'কম্বো']) }}#products">কম্বো অফার</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-heading">গ্রাহক সেবা</div>
                <ul class="footer-list">
                    <li><a href="{{ route('order.track') }}">অর্ডার ট্র্যাক করুন</a></li>
                    <li><a href="{{ route('home') }}#reviews">গ্রাহকদের মতামত</a></li>
                    <li><a href="{{ route('admin.login') }}">অ্যাডমিন প্যানেল</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-heading">যোগাযোগ</div>
                <ul class="footer-list" style="gap:10px;">
                    <li class="footer-contact-item">
                        <span class="footer-contact-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72"/></svg></span>
                        <a href="tel:+8801615649989">০১৬১৫-৬৪৯৯৮৯</a>
                    </li>
                    <li class="footer-contact-item">
                        <span class="footer-contact-icon" style="color:#4ADE80;"><svg width="14" height="14" viewBox="0 0 32 32" fill="currentColor"><path d="M16 3C8.8 3 3 8.8 3 16c0 2.3.6 4.5 1.7 6.5L3 29l6.7-1.7c1.9 1.1 4.1 1.6 6.3 1.6 7.2 0 13-5.8 13-13S23.2 3 16 3z"/></svg></span>
                        <a href="https://wa.me/8801615649989" target="_blank">WhatsApp অর্ডার</a>
                    </li>
                    <li class="footer-contact-item">
                        <span class="footer-contact-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></span>
                        <span>hello@sotejkhaddo.com</span>
                    </li>
                    <li class="footer-contact-item">
                        <span class="footer-contact-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg></span>
                        <span style="color:rgba(255,255,255,0.72);">ঢাকা ৳৬০ · বাইরে ৳১০০ (১–৩ দিন)</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ \App\Support\Bn::num(date('Y')) }} সতেজ খাদ্য (SotejKhaddo) · রাজশাহী, বাংলাদেশ</span>
            <span>খাঁটি ও নিরাপদ গ্রামীণ খাবারের বিশ্বস্ত প্রতিষ্ঠান</span>
        </div>
    </footer>

    {{-- Slide-Over Cart Drawer --}}
    @php
        $drawerItems = $cart ?? [];
        $drawerSubtotal = array_sum(array_column($drawerItems, 'line_total'));
        $drawerRemaining = max(0, 2600 - $drawerSubtotal);
    @endphp
    <div id="cartDrawer" class="drawer-backdrop" style="display:none;" onclick="this.style.display='none'">
        <aside class="cart-drawer" onclick="event.stopPropagation()">
            <div style="padding:18px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
                <strong style="font-size:16px;">আপনার ব্যাগ ({{ \App\Support\Bn::num($cartCount ?? 0) }})</strong>
                <button type="button" onclick="document.getElementById('cartDrawer').style.display='none'" style="font-size:22px;line-height:1;">×</button>
            </div>

            @if(empty($drawerItems))
                <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px;text-align:center;gap:10px;">
                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="var(--ink-muted)" stroke-width="1.5"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <strong style="font-size:16px;">আপনার ব্যাগ খালি</strong>
                    <p style="font-size:13px;color:var(--ink-secondary);">পছন্দের পণ্য ব্যাগে যোগ করুন অথবা সরাসরি অর্ডার করুন।</p>
                    <button type="button" class="btn-primary" onclick="document.getElementById('cartDrawer').style.display='none'">কেনাকাটা করুন</button>
                </div>
            @else
                <div style="padding:10px 20px;background:var(--brand-green-soft);color:var(--brand-green);font-size:12.5px;font-weight:600;border-bottom:1px solid var(--border);">
                    @if($drawerRemaining > 0)
                        আরো {{ \App\Support\Bn::taka($drawerRemaining) }} যোগ করলে ডেলিভারি সম্পূর্ণ ফ্রি!
                    @else
                        অভিনন্দন! আপনার অর্ডারে ডেলিভারি চার্জ ফ্রি।
                    @endif
                </div>
                <div style="flex:1;overflow-y:auto;padding:12px 20px;">
                    @foreach($drawerItems as $item)
                        <div style="display:grid;grid-template-columns:60px 1fr;gap:12px;padding:12px 0;border-bottom:1px solid var(--border);">
                            <img src="{{ $item['product']->image }}" alt="{{ $item['product']->title }}" style="width:60px;height:60px;object-fit:contain;background:#FCFBF9;border:1px solid var(--border);border-radius:8px;padding:3px;">
                            <div>
                                <div style="display:flex;justify-content:space-between;gap:6px;">
                                    <strong style="font-size:14px;">{{ $item['product']->title }}</strong>
                                    <form action="{{ route('cart.update') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                        <input type="hidden" name="action" value="remove">
                                        <button type="submit" style="color:var(--ink-muted);font-size:13px;">✕</button>
                                    </form>
                                </div>
                                <div style="font-size:12px;color:var(--ink-muted);">{{ $item['product']->weight }} · {{ \App\Support\Bn::taka($item['product']->price) }}</div>
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
                                    <div style="display:inline-flex;align-items:center;border:1px solid var(--border);border-radius:999px;">
                                        <form action="{{ route('cart.update') }}" method="POST">@csrf<input type="hidden" name="product_id" value="{{ $item['product']->id }}"><input type="hidden" name="action" value="dec"><button type="submit" style="padding:2px 10px;">−</button></form>
                                        <span style="font-size:13px;min-width:20px;text-align:center;">{{ \App\Support\Bn::num($item['qty']) }}</span>
                                        <form action="{{ route('cart.update') }}" method="POST">@csrf<input type="hidden" name="product_id" value="{{ $item['product']->id }}"><input type="hidden" name="action" value="inc"><button type="submit" style="padding:2px 10px;">+</button></form>
                                    </div>
                                    <strong style="color:var(--brand-green);">{{ \App\Support\Bn::taka($item['line_total']) }}</strong>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div style="padding:18px 20px;border-top:1px solid var(--border);background:#FAF8F5;">
                    <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:700;margin-bottom:12px;">
                        <span>সাবটোটাল</span>
                        <span style="color:var(--brand-green);">{{ \App\Support\Bn::taka($drawerSubtotal) }}</span>
                    </div>
                    <a href="{{ route('order.page') }}" class="btn-golden-pill" style="width:100%;">অর্ডার মেমোতে যান →</a>
                </div>
            @endif
        </aside>
    </div>

    {{-- Mobile Menu Drawer --}}
    <div id="mobileDrawer" class="drawer-backdrop" style="display:none;justify-content:flex-start;" onclick="this.style.display='none'">
        <div class="cart-drawer" style="max-width:290px;padding:22px;" onclick="event.stopPropagation()">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:22px;">
                <strong style="font-size:18px;color:var(--brand-green);">সতেজ খাদ্য</strong>
                <button type="button" onclick="document.getElementById('mobileDrawer').style.display='none'" style="font-size:22px;">×</button>
            </div>
            <div style="display:flex;flex-direction:column;gap:14px;font-size:15px;font-weight:500;">
                <a href="{{ route('home') }}#products">সব পণ্য</a>
                <a href="{{ route('home', ['category' => 'jaggery']) }}#products">খেজুরের গুড়</a>
                <a href="{{ route('home', ['category' => 'homemade']) }}#products">হোমমেড</a>
                <a href="{{ route('order.track') }}">অর্ডার ট্র্যাক করুন</a>
                <a href="{{ route('admin.login') }}">অ্যাডমিন প্যানেল</a>
            </div>
        </div>
    </div>

    {{-- Mobile Floating Bottom Dock --}}
    <nav class="mobile-bottom-dock" aria-label="Mobile navigation">
        <a href="{{ route('home') }}" class="dock-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            <span>হোম</span>
        </a>
        <a href="{{ route('order.track') }}" class="dock-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>
            <span>ট্র্যাক</span>
        </a>
        <a href="tel:+8801615649989" class="dock-center-btn" aria-label="কল করুন">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72"/></svg>
        </a>
        <a href="{{ route('home') }}#products" class="dock-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
            <span>পণ্য</span>
        </a>
        <button type="button" class="dock-item" onclick="document.getElementById('cartDrawer').style.display='flex'">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/></svg>
            <span>ব্যাগ ({{ \App\Support\Bn::num($cartCount ?? 0) }})</span>
        </button>
    </nav>

    @if(session('toast'))
        <div id="toastMsg" style="position:fixed;bottom:24px;right:24px;z-index:80;background:var(--brand-green);color:#fff;padding:12px 20px;border-radius:10px;font-size:13.5px;font-weight:600;box-shadow:0 12px 28px rgba(0,0,0,0.2);">
            {{ session('toast') }}
        </div>
        <script>setTimeout(() => { const t = document.getElementById('toastMsg'); if (t) t.remove(); }, 2800);</script>
    @endif

    <script>
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                ['cartDrawer', 'mobileDrawer'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.style.display = 'none';
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
