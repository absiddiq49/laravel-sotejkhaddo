<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অর্ডার মেমো — সতেজ খাদ্য (SotejKhaddo)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Galada&family=Geist:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sotejkhaddo.css') }}">
</head>
<body class="memo-page-bg">
    <header class="memo-top-bar">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="memo-back-btn">
            <span>←</span><span>ফিরে যান</span>
        </a>
        <a href="{{ route('home') }}" style="display:inline-flex;flex-direction:column;align-items:center;line-height:1;">
            <span style="display:inline-flex;align-items:center;gap:2px;">
                <span style="font-family:var(--font-en);font-weight:800;font-size:21px;color:var(--brand-green);">Sotej</span>
                <svg width="13" height="15" viewBox="0 0 18 22" fill="none" style="margin-top:-6px;"><path d="M16.5 1.5C9.5 1.8 2.5 6.8 1.5 15.5C1.2 18 2.2 20 2.2 20C2.2 20 9.5 19.2 13.8 13.5C17.2 9 17.3 4.2 16.5 1.5Z" fill="#F28C18"/></svg>
                <span style="font-family:var(--font-en);font-weight:800;font-size:15px;color:var(--brand-green);margin-top:3px;">khaddo</span>
            </span>
            <span style="font-family:var(--font-serif);font-weight:700;font-size:12px;color:var(--brand-green);margin-top:2px;">সতেজ খাদ্য</span>
        </a>
        <div class="memo-cod-pill"><span>💵</span><span>পণ্য হাতে পেয়ে পেমেন্ট</span></div>
    </header>

    <div class="memo-hero-intro">
        <div class="memo-script-title">ঘরের স্বাদ, ঘরে পৌঁছে দিই</div>
        <p class="memo-hero-sub">আপনার পছন্দের খাবার এবার আপনার ঠিকানায়।</p>
    </div>

    <div class="memo-card-container">
        <svg class="memo-paperclip" width="36" height="62" viewBox="0 0 36 62" fill="none">
            <path d="M11 24V12C11 7.02944 15.0294 3 20 3C24.9706 3 29 7.02944 29 12V45C29 52.1797 23.1797 58 16 58C8.8203 58 3 52.1797 3 45V16C3 11.5817 6.58172 8 11 8C15.4183 8 19 11.5817 19 16V42" stroke="#A5A29E" stroke-width="2.6" stroke-linecap="round"/>
        </svg>

        <div class="memo-card">
            <div class="memo-card-header">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M19 3C11 3.5 5 8.5 4 17C3.7 19.2 4.5 21 4.5 21C4.5 21 11.5 20.2 16 14.5C19.5 10 19.8 5.5 19 3Z" fill="#0E4D2B"/><path d="M21 7C16.5 7.5 13 10.5 12.5 15.5C12.3 17 12.8 18 12.8 18C12.8 18 17 17.4 19.5 14C21.5 11.2 21.5 8.5 21 7Z" fill="#F28C18"/></svg>
                <div style="text-align:center;">
                    <h1 class="memo-card-title">অর্ডার মেমো</h1>
                    <div style="font-size:12px;color:var(--ink-muted);">সতেজ খাদ্য · রাজশাহী</div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:11px;color:var(--ink-muted);">খাতা নং</div>
                    <div style="font-family:var(--font-serif);font-size:20px;font-weight:700;color:var(--accent-rose);">০১</div>
                </div>
            </div>

            <hr class="memo-thick-divider">

            @if($errors->any())
                <div style="margin-bottom:16px;padding:12px 14px;border-radius:8px;background:#FCEBED;color:#A11D3B;font-size:13px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('order.store') }}" method="POST">
                @csrf
                <input type="hidden" name="mode" value="{{ $mode }}">
                @if($directSlug)
                    <input type="hidden" name="direct_slug" value="{{ $directSlug }}">
                    <input type="hidden" name="direct_qty" value="{{ $directQty }}">
                @endif

                <div class="memo-items-box">
                    <div class="memo-items-box-top">
                        <span>আপনার পছন্দের খাবার</span>
                        <span>{{ \App\Support\Bn::num(array_sum(array_column($items, 'qty'))) }} প্যাক</span>
                    </div>
                    @foreach($items as $item)
                        <div class="memo-item-row">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <img src="{{ $item['product']->image }}" alt="{{ $item['product']->title }}" style="width:48px;height:48px;object-fit:contain;border-radius:8px;background:#fff;padding:3px;">
                                <div>
                                    <div style="font-weight:600;font-size:14.5px;">{{ $item['product']->title }} | {{ $item['product']->subtitle }}</div>
                                    <div style="font-size:12px;color:var(--ink-muted);">{{ $item['product']->weight }} · {{ \App\Support\Bn::num($item['qty']) }} প্যাক</div>
                                </div>
                            </div>
                            <div style="font-weight:700;font-size:15px;">{{ \App\Support\Bn::taka($item['line_total']) }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="memo-form-grid-2">
                    <label class="memo-field">
                        <span class="memo-label">আপনার নাম <small>Full name</small></span>
                        <input required type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="আপনার সম্পূর্ণ নাম লিখুন" class="memo-input">
                    </label>
                    <label class="memo-field">
                        <span class="memo-label">মোবাইল নম্বর <small>Phone number</small></span>
                        <input required type="tel" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" class="memo-input">
                        <span class="memo-helper">এই নম্বরেই অর্ডার কনফার্ম করব।</span>
                    </label>
                </div>

                <label class="memo-field" style="margin-top:16px;">
                    <span class="memo-label">সম্পূর্ণ ঠিকানা <small>Delivery address</small></span>
                    <textarea required name="address" rows="3" placeholder="বাড়ি / হোল্ডিং, রাস্তা, এলাকা" class="memo-input">{{ old('address') }}</textarea>
                </label>

                <div class="memo-form-grid-2" style="margin-top:16px;">
                    <label class="memo-field">
                        <span class="memo-label">জেলা <small>District</small></span>
                        <div class="memo-input-icon-wrap">
                            <input required list="bd-districts" name="district" id="districtInput" value="{{ old('district') }}" placeholder="জেলা খুঁজুন" class="memo-input" oninput="updateDelivery()">
                            <span class="memo-input-icon">🔍</span>
                            <datalist id="bd-districts">
                                @foreach($districts as $d)
                                    <option value="{{ $d }}"></option>
                                @endforeach
                            </datalist>
                        </div>
                    </label>
                    <label class="memo-field">
                        <span class="memo-label">থানা / উপজেলা <small>Thana</small></span>
                        <div class="memo-input-icon-wrap">
                            <input required type="text" name="thana" value="{{ old('thana') }}" placeholder="থানা খুঁজুন" class="memo-input">
                            <span class="memo-input-icon">🔍</span>
                        </div>
                    </label>
                </div>

                <div class="memo-cod-stamp-row">
                    <div>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:20px;">💵</span>
                            <div>
                                <div style="font-weight:700;font-size:15px;">ক্যাশ অন ডেলিভারি</div>
                                <div style="font-size:12.5px;color:var(--ink-muted);">পণ্য হাতে পেয়ে টাকা দেবেন। এখন কোনো পেমেন্ট নয়।</div>
                            </div>
                        </div>
                        <div style="margin-top:12px;font-size:12.5px;color:var(--ink-secondary);">🚚 ঢাকায় ১–২ দিন (৳৬০) · ঢাকার বাইরে ২–৩ দিন (৳১০০)</div>
                    </div>
                    <div class="memo-pink-stamp">
                        <span>আগে অর্ডার</span>
                        <strong>পরে পেমেন্ট</strong>
                        <small>ক্যাশ অন ডেলিভারি</small>
                    </div>
                </div>

                <hr class="memo-thin-divider">

                <div class="memo-totals">
                    <div class="memo-total-line">
                        <span>পণ্যের দাম</span>
                        <span>{{ \App\Support\Bn::taka($subtotal) }}</span>
                    </div>
                    <div class="memo-total-line">
                        <span>ডেলিভারি চার্জ</span>
                        <span id="deliveryText">{{ $subtotal >= 2600 ? 'ফ্রি' : '৳১০০' }}</span>
                    </div>
                    <hr class="memo-thin-divider">
                    <div class="memo-grand-total-row">
                        <div>
                            <div style="font-size:17px;font-weight:700;">সর্বমোট</div>
                            <div style="font-size:11.5px;color:var(--ink-muted);">হাতে পেয়ে পরিশোধ করবেন</div>
                        </div>
                        <div id="grandTotalText" style="font-size:28px;font-weight:800;">
                            {{ \App\Support\Bn::taka($subtotal >= 2600 ? $subtotal : $subtotal + 100) }}
                        </div>
                    </div>
                </div>

                <button type="submit" class="memo-submit-btn">
                    <span>অর্ডার নিশ্চিত করুন</span>
                    <span id="btnTotalText">{{ \App\Support\Bn::taka($subtotal >= 2600 ? $subtotal : $subtotal + 100) }} ↗</span>
                </button>

                <p class="memo-terms-note">
                    কনফার্ম করতে আমরা আপনাকে ফোন করব।<br>
                    অর্ডার করে আপনি আমাদের শর্তাবলি ও রিটার্ন নীতিমালা মেনে নিচ্ছেন।
                </p>
            </form>

            <div class="memo-card-footer">
                <div>
                    <span style="font-size:11px;color:var(--ink-muted);margin-right:8px;">বিশ্বাসের সাথে</span>
                    <strong style="font-family:var(--font-serif);font-size:17px;">সতেজ খাদ্য</strong>
                </div>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M19 3C11 3.5 5 8.5 4 17C3.7 19.2 4.5 21 4.5 21C4.5 21 11.5 20.2 16 14.5C19.5 10 19.8 5.5 19 3Z" fill="#0E4D2B"/><path d="M21 7C16.5 7.5 13 10.5 12.5 15.5C12.3 17 12.8 18 12.8 18C12.8 18 17 17.4 19.5 14C21.5 11.2 21.5 8.5 21 7Z" fill="#F28C18"/></svg>
            </div>
        </div>
    </div>

    <div class="memo-help-footer">
        <div style="font-size:12.5px;color:var(--ink-muted);margin-bottom:8px;">অর্ডার করতে সমস্যা হচ্ছে?</div>
        <div style="display:flex;justify-content:center;gap:20px;flex-wrap:wrap;font-size:13.5px;font-weight:500;">
            <a href="tel:+8801700000000">📞 ফোনে অর্ডার - ০১৭০০-০০০০০০</a>
            <a href="https://wa.me/8801700000000" target="_blank" style="color:#169C46;">💬 হোয়াটসঅ্যাপে অর্ডার</a>
        </div>
        <div style="margin-top:10px;font-size:11.5px;color:var(--ink-muted);">সতেজ খাদ্য · রাজশাহী, বাংলাদেশ</div>
    </div>

    <script>
        const subtotal = {{ (int) $subtotal }};
        const bnDigits = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
        const toBn = n => '৳' + Number(n).toLocaleString('en-US').replace(/\d/g, d => bnDigits[d]);
        function updateDelivery() {
            const dist = (document.getElementById('districtInput').value || '').trim();
            const charge = subtotal >= 2600 ? 0 : (dist === 'ঢাকা' ? 60 : 100);
            const total = subtotal + charge;
            document.getElementById('deliveryText').textContent = charge === 0 ? 'ফ্রি' : toBn(charge);
            document.getElementById('grandTotalText').textContent = toBn(total);
            document.getElementById('btnTotalText').textContent = toBn(total) + ' ↗';
        }
    </script>
</body>
</html>
