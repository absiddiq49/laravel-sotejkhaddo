<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'সতেজ খাদ্য | SotejKhaddo — খাঁটি ও প্রাকৃতিক গ্রামীণ খাবার')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anek+Bangla:wght@400;500;600;700&family=Galada&family=Geist:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@300;400;500;600;700;800&family=Noto+Serif+Bengali:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sotejkhaddo.css') }}">
</head>
<body>
    <div class="page-shell">
        {{-- Announcement Bar --}}
        <div class="announcement-bar">
            <span><strong>৳২,৬০০+</strong> অর্ডারে ফ্রি ডেলিভারি</span>
            <span class="announcement-sep">·</span>
            <span>সারা দেশে ক্যাশ অন ডেলিভারি</span>
            <span class="announcement-sep">·</span>
            <span>ঢাকায় ১–২ দিনে, বাইরে ২–৩ দিনে</span>
        </div>

        {{-- Sticky Header --}}
        <header class="site-header">
            <div class="header-inner">
                <div>
                    <button type="button" class="mobile-menu-trigger" onclick="document.getElementById('mobileDrawer').style.display='flex'" aria-label="Menu">
                        ☰
                    </button>
                    <nav class="nav-links" aria-label="Primary navigation">
                        <a href="{{ route('home', ['category' => 'all']) }}#best-sellers">সব পণ্য</a>
                        <a href="{{ route('home', ['category' => 'jaggery']) }}#best-sellers">খেজুরের গুড়</a>
                        <a href="{{ route('home', ['category' => 'homemade']) }}#best-sellers">হোমমেড</a>
                        <a href="{{ route('order.track') }}">অর্ডার ট্র্যাক</a>
                    </nav>
                </div>

                <div style="display:flex;justify-content:center;">
                    <a href="{{ route('home') }}" style="display:inline-flex;flex-direction:column;align-items:center;line-height:1;">
                        <span style="display:inline-flex;align-items:center;gap:2px;">
                            <span style="font-family:var(--font-en);font-weight:800;font-size:21px;letter-spacing:-0.03em;color:var(--brand-green);">Sotej</span>
                            <svg width="13" height="15" viewBox="0 0 18 22" fill="none" style="margin-top:-6px;"><path d="M16.5 1.5C9.5 1.8 2.5 6.8 1.5 15.5C1.2 18 2.2 20 2.2 20C2.2 20 9.5 19.2 13.8 13.5C17.2 9 17.3 4.2 16.5 1.5Z" fill="#F28C18"/></svg>
                            <span style="font-family:var(--font-en);font-weight:800;font-size:15px;letter-spacing:-0.02em;color:var(--brand-green);margin-top:3px;">khaddo</span>
                        </span>
                        <span style="font-family:var(--font-serif);font-weight:700;font-size:12px;color:var(--brand-green);margin-top:2px;">সতেজ খাদ্য</span>
                    </a>
                </div>

                <div class="header-actions">
                    <button type="button" class="icon-btn" onclick="document.getElementById('searchOverlay').style.display='flex'" aria-label="খুঁজুন">
                        <span>🔍</span>
                        <span class="icon-btn-label">খুঁজুন</span>
                    </button>
                    <button type="button" class="icon-btn" onclick="document.getElementById('cartDrawer').style.display='flex'" aria-label="ব্যাগ">
                        <span>🛍</span>
                        <span class="icon-btn-label">ব্যাগ</span>
                        @if(($cartCount ?? 0) > 0)
                            <span class="cart-badge">{{ \App\Support\Bn::num($cartCount) }}</span>
                        @endif
                    </button>
                </div>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer>
            <div class="footer-top">
                <div class="footer-tagline-col">
                    <h2 class="footer-tagline">প্রকৃতির স্বাদ, <strong>যত্নের সঙ্গে</strong> পৌঁছে দিই আপনার ঘরে।</h2>
                    <p class="footer-subcopy">সাধ্যের মধ্যে সেরা মানের পণ্য আপনার ও আপনার পরিবারের জন্য, যা আমরা পাঠাই একদম মাঠ পর্যায় থেকে।</p>
                </div>
                <div class="footer-contact-col">
                    <div class="footer-col-label">কথা বলুন</div>
                    <a href="https://wa.me/8801700000000" target="_blank" class="contact-row">
                        <span class="contact-row-label">হোয়াটসঅ্যাপ</span>
                        <span class="contact-row-val">০১৭০০-০০০০০০</span>
                        <span>→</span>
                    </a>
                    <a href="tel:+8801700000000" class="contact-row">
                        <span class="contact-row-label">কল করুন</span>
                        <span class="contact-row-val">০১৭০০-০০০০০০</span>
                        <span>→</span>
                    </a>
                    <a href="mailto:hello@sotejkhaddo.com" class="contact-row">
                        <span class="contact-row-label">ইমেইল</span>
                        <span class="contact-row-val">hello@sotejkhaddo.com</span>
                        <span>→</span>
                    </a>
                </div>
            </div>

            <div class="footer-links-tier">
                <div class="footer-link-col">
                    <div class="footer-col-label">কেনাকাটা</div>
                    <ul class="footer-link-list">
                        <li><a href="{{ route('home', ['category' => 'all']) }}#best-sellers">সব পণ্য</a></li>
                        <li><a href="{{ route('home', ['category' => 'jaggery']) }}#best-sellers">খেজুরের গুড়</a></li>
                        <li><a href="{{ route('home', ['category' => 'homemade']) }}#best-sellers">হোমমেড</a></li>
                    </ul>
                </div>
                <div class="footer-link-col">
                    <div class="footer-col-label">গ্রাহক সেবা</div>
                    <ul class="footer-link-list">
                        <li><a href="{{ route('order.track') }}">অর্ডার ট্র্যাক করুন</a></li>
                        <li><a href="{{ route('home') }}#our-story">আমাদের গল্প</a></li>
                        <li><a href="{{ route('admin.login') }}">অ্যাডমিন প্যানেল</a></li>
                    </ul>
                </div>
                <div class="footer-link-col">
                    <div class="footer-col-label">ডেলিভারি তথ্য</div>
                    <p style="font-size:13.5px;color:var(--ink-secondary);line-height:1.7;">
                        ঢাকার ভেতরে ১–২ দিনে ডেলিভারি (৳৬০), ঢাকার বাইরে ২–৩ দিনে ডেলিভারি (৳১০০)।<br>
                        <strong>৳২,৬০০+ অর্ডারে সারা দেশে ডেলিভারি সম্পূর্ণ ফ্রি!</strong>
                    </p>
                </div>
            </div>

            <div class="footer-wordmark-band">
                <div style="display:flex;align-items:center;justify-content:center;gap:clamp(8px,2vw,22px);width:100%;padding:8px 0;">
                    <span style="font-family:var(--font-serif);font-weight:800;font-size:clamp(44px,11.5vw,148px);line-height:1;color:var(--brand-green);">সতেজ</span>
                    <svg viewBox="0 0 38 48" fill="none" style="width:clamp(22px,4.5vw,54px);height:auto;transform:translateY(-14%);"><path d="M34 3C18 4 5 15 3 34C2.4 39.5 4.5 44 4.5 44C4.5 44 20 42 29 29C36 19 36 8 34 3Z" fill="#F28C18"/></svg>
                    <span style="font-family:var(--font-serif);font-weight:800;font-size:clamp(44px,11.5vw,148px);line-height:1;color:var(--brand-green);">খাদ্য</span>
                </div>
            </div>

            <div class="footer-bottom-bar">
                <span>© {{ \App\Support\Bn::num(date('Y')) }} সতেজ খাদ্য (SotejKhaddo) · রাজশাহী, বাংলাদেশ</span>
                <span>খাঁটি ও প্রাকৃতিক গ্রামীণ খাবারের বিশ্বস্ত ঠিকানা</span>
            </div>
        </footer>
    </div>

    {{-- Search Overlay --}}
    <div id="searchOverlay" class="overlay-backdrop" style="display:none;" onclick="this.style.display='none'">
        <div class="search-modal" onclick="event.stopPropagation()">
            <form action="{{ route('home') }}#best-sellers" method="GET" style="display:flex;align-items:center;gap:12px;border-bottom:1px solid var(--border-hairline);padding-bottom:12px;">
                <span>🔍</span>
                <input type="text" name="q" placeholder="পণ্য খুঁজুন (যেমন: ঝোলা গুড়, পাটালি, আচার...)" value="{{ request('q') }}" style="flex:1;border:none;outline:none;background:transparent;font-size:15px;" autofocus>
                <button type="submit" class="add-to-cart-pill">খুঁজুন</button>
                <button type="button" onclick="document.getElementById('searchOverlay').style.display='none'" style="font-size:18px;padding:4px;">×</button>
            </form>
            <div style="margin-top:16px;display:flex;flex-wrap:wrap;gap:8px;">
                @foreach(['ঝোলা গুড়', 'ফয়েল পাটালি', 'গোল পাটালি', 'কুমড়ো বড়ি', 'আমসত্ত্ব আচার'] as $term)
                    <a href="{{ route('home', ['q' => $term]) }}#best-sellers" style="padding:6px 14px;border-radius:999px;border:1px solid var(--border-hairline);font-size:13px;background:#fff;">{{ $term }}</a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Slide-Over Cart Drawer --}}
    @php
        $drawerItems = $cart ?? [];
        $drawerSubtotal = array_sum(array_column($drawerItems, 'line_total'));
        $drawerRemaining = max(0, 2600 - $drawerSubtotal);
    @endphp
    <div id="cartDrawer" class="drawer-backdrop" style="display:none;" onclick="this.style.display='none'">
        <aside class="cart-drawer" onclick="event.stopPropagation()">
            <div style="padding:20px 24px;border-bottom:1px solid var(--border-hairline);display:flex;justify-content:space-between;align-items:center;">
                <strong style="font-size:16px;">আপনার ব্যাগ ({{ \App\Support\Bn::num($cartCount ?? 0) }})</strong>
                <button type="button" onclick="document.getElementById('cartDrawer').style.display='none'" style="font-size:20px;">×</button>
            </div>

            @if(empty($drawerItems))
                <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px;text-align:center;gap:12px;">
                    <div style="font-size:36px;">🛍</div>
                    <strong style="font-size:17px;">আপনার ব্যাগ খালি</strong>
                    <p style="font-size:13.5px;color:var(--ink-secondary);">শীতের খাঁটি খেজুরের গুড় ও হোমমেড খাবার যোগ করুন।</p>
                    <button type="button" class="btn-primary" onclick="document.getElementById('cartDrawer').style.display='none'">কেনাকাটা চালিয়ে যান</button>
                </div>
            @else
                <div style="padding:10px 24px;background:#F4ECE3;font-size:12.5px;border-bottom:1px solid var(--border-hairline);">
                    @if($drawerRemaining > 0)
                        আরো <strong>{{ \App\Support\Bn::taka($drawerRemaining) }}</strong> যোগ করলে <strong>ফ্রি ডেলিভারি!</strong>
                    @else
                        <strong>অভিনন্দন! আপনার অর্ডারে ডেলিভারি চার্জ ফ্রি।</strong>
                    @endif
                </div>

                <div style="flex:1;overflow-y:auto;padding:12px 24px;">
                    @foreach($drawerItems as $item)
                        <div style="display:grid;grid-template-columns:60px 1fr;gap:12px;padding:12px 0;border-bottom:1px solid var(--border-hairline);">
                            <img src="{{ $item['product']->image }}" alt="{{ $item['product']->title }}" style="width:60px;height:60px;object-fit:contain;background:#fff;border-radius:6px;padding:3px;">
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
                                    <div style="display:inline-flex;align-items:center;border:1px solid var(--border-hairline);border-radius:999px;background:#fff;">
                                        <form action="{{ route('cart.update') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                            <input type="hidden" name="action" value="dec">
                                            <button type="submit" style="padding:3px 10px;">−</button>
                                        </form>
                                        <span style="font-size:13px;min-width:20px;text-align:center;">{{ \App\Support\Bn::num($item['qty']) }}</span>
                                        <form action="{{ route('cart.update') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                            <input type="hidden" name="action" value="inc">
                                            <button type="submit" style="padding:3px 10px;">+</button>
                                        </form>
                                    </div>
                                    <strong>{{ \App\Support\Bn::taka($item['line_total']) }}</strong>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="padding:18px 24px;border-top:1px solid var(--border-hairline);background:#fff;">
                    <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:700;margin-bottom:14px;">
                        <span>সাবটোটাল</span>
                        <span>{{ \App\Support\Bn::taka($drawerSubtotal) }}</span>
                    </div>
                    <a href="{{ route('order.page') }}" class="btn-golden-pill" style="width:100%;">
                        <span>অর্ডার মেমোতে যান →</span>
                    </a>
                </div>
            @endif
        </aside>
    </div>

    {{-- Mobile Menu Drawer --}}
    <div id="mobileDrawer" class="drawer-backdrop" style="display:none;justify-content:flex-start;" onclick="this.style.display='none'">
        <div class="cart-drawer" style="max-width:290px;border-left:none;border-right:1px solid var(--border-hairline);padding:24px;" onclick="event.stopPropagation()">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
                <strong style="font-size:18px;">সতেজ খাদ্য</strong>
                <button type="button" onclick="document.getElementById('mobileDrawer').style.display='none'" style="font-size:20px;">×</button>
            </div>
            <div style="display:flex;flex-direction:column;gap:16px;font-size:15.5px;">
                <a href="{{ route('home', ['category' => 'all']) }}#best-sellers">সব পণ্য</a>
                <a href="{{ route('home', ['category' => 'jaggery']) }}#best-sellers">খেজুরের গুড়</a>
                <a href="{{ route('home', ['category' => 'homemade']) }}#best-sellers">হোমমেড</a>
                <a href="{{ route('order.track') }}">অর্ডার ট্র্যাক করুন</a>
                <a href="{{ route('admin.login') }}">অ্যাডমিন প্যানেল</a>
            </div>
        </div>
    </div>

    {{-- Mobile Floating Bottom Dock --}}
    <nav class="mobile-bottom-dock" aria-label="Mobile navigation">
        <a href="{{ route('home') }}" class="dock-item"><span>🏠</span><span>হোম</span></a>
        <a href="{{ route('order.track') }}" class="dock-item"><span>📦</span><span>ট্র্যাক</span></a>
        <a href="tel:+8801700000000" class="dock-center-btn" aria-label="কল করুন">📞</a>
        <button type="button" class="dock-item" onclick="document.getElementById('searchOverlay').style.display='flex'"><span>🔍</span><span>খুঁজুন</span></button>
        <button type="button" class="dock-item" onclick="document.getElementById('cartDrawer').style.display='flex'"><span>🛍</span><span>ব্যাগ ({{ \App\Support\Bn::num($cartCount ?? 0) }})</span></button>
    </nav>

    @if(session('toast'))
        <div id="toastMsg" style="position:fixed;bottom:24px;right:24px;z-index:80;background:var(--ink-primary);color:#fff;padding:12px 20px;border-radius:8px;font-size:13.5px;box-shadow:0 12px 28px rgba(0,0,0,0.2);">
            {{ session('toast') }}
        </div>
        <script>setTimeout(() => { const t = document.getElementById('toastMsg'); if (t) t.remove(); }, 2800);</script>
    @endif

    <script>
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                ['searchOverlay', 'cartDrawer', 'mobileDrawer'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.style.display = 'none';
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
