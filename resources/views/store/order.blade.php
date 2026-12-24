<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অর্ডার মেমো — সতেজ খাদ্য (Sotej Khaddo)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Galada&family=Geist:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sotejkhaddo.css') }}?v={{ filemtime(public_path('css/sotejkhaddo.css')) }}">
</head>
<body class="memo-page-bg">
    <header class="memo-top-bar">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="memo-back-btn">
            <span>←</span><span>ফিরে যান</span>
        </a>
        <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;">
            <img src="{{ asset('images/sotejkhaddo-logo.png') }}?v={{ filemtime(public_path('images/sotejkhaddo-logo.png')) }}" alt="Sotej Khaddo" style="height:42px;width:auto;object-fit:contain;">
        </a>
        <div class="memo-cod-pill"><span>✔</span><span>১০০% নিরাপদ অর্ডার</span></div>
    </header>

    <div class="memo-hero-intro">
        <div class="memo-script-title" style="color:var(--brand-green);">সতেজ স্বাদ, সরাসরি আপনার ঘরে</div>
        <p class="memo-hero-sub">মাত্র ১ মিনিটে অর্ডার নিশ্চিত করুন — অগ্রিম কোনো টাকা লাগবে না।</p>
    </div>

    <div class="memo-card-container">
        <svg class="memo-paperclip" width="36" height="62" viewBox="0 0 36 62" fill="none">
            <path d="M11 24V12C11 7.02944 15.0294 3 20 3C24.9706 3 29 7.02944 29 12V45C29 52.1797 23.1797 58 16 58C8.8203 58 3 52.1797 3 45V16C3 11.5817 6.58172 8 11 8C15.4183 8 19 11.5817 19 16V42" stroke="#9EA89A" stroke-width="2.6" stroke-linecap="round"/>
        </svg>

        <div class="memo-card">
            <div class="memo-card-header">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M19 3C11 3.5 5 8.5 4 17C3.7 19.2 4.5 21 4.5 21C4.5 21 11.5 20.2 16 14.5C19.5 10 19.8 5.5 19 3Z" fill="#2F9E12"/><path d="M21 7C16.5 7.5 13 10.5 12.5 15.5C12.3 17 12.8 18 12.8 18C12.8 18 17 17.4 19.5 14C21.5 11.2 21.5 8.5 21 7Z" fill="#FF7A00"/></svg>
                <div style="text-align:center;">
                    <h1 class="memo-card-title" style="color:var(--ink-primary);">অর্ডার মেমো</h1>
                    <div style="font-size:12px;color:var(--ink-muted);">সতেজ খাদ্য · রাজশাহী</div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:11px;color:var(--ink-muted);">খাতা নং</div>
                    <div style="font-family:var(--font-serif);font-size:20px;font-weight:700;color:var(--brand-orange);">০১</div>
                </div>
            </div>

            <hr class="memo-thick-divider" style="border-top-color:var(--brand-green);">

            @if($errors->any())
                <div style="margin-bottom:16px;padding:12px 14px;border-radius:8px;background:#FEE2E2;color:#991B1B;font-size:13px;">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Free Delivery Progress Bar --}}
            <div id="freeShipBanner" style="margin-bottom:16px;padding:10px 14px;border-radius:10px;background:var(--brand-orange-soft);border:1px solid #FFD8B3;font-size:12.5px;color:#9A4900;">
                <div id="freeShipText" style="font-weight:600;margin-bottom:6px;"></div>
                <div style="height:6px;background:rgba(0,0,0,0.08);border-radius:999px;overflow:hidden;">
                    <div id="freeShipBar" style="height:100%;background:linear-gradient(90deg, #2F9E12, #FF7A00);width:0%;transition:width 0.3s ease;border-radius:999px;"></div>
                </div>
            </div>

            <form action="{{ route('order.store') }}" method="POST">
                @csrf
                <input type="hidden" name="mode" value="{{ $mode }}">
                @if($directSlug)
                    <input type="hidden" name="direct_slug" value="{{ $directSlug }}">
                    <input type="hidden" name="direct_qty" id="directQtyHidden" value="{{ $directQty }}">
                @endif

                <div class="memo-items-box">
                    <div class="memo-items-box-top">
                        <span style="font-weight:600;color:var(--brand-green);">আপনার পছন্দের খাবার</span>
                        <span id="totalPacksLabel">{{ \App\Support\Bn::num(array_sum(array_column($items, 'qty'))) }} প্যাক</span>
                    </div>
                    @foreach($items as $idx => $item)
                        <div class="memo-item-row" style="{{ $idx > 0 ? 'border-top:1px dashed #CFE3C3;padding-top:10px;margin-top:6px;' : '' }}">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <img src="{{ $item['product']->image }}" alt="{{ $item['product']->title }}" style="width:52px;height:52px;object-fit:contain;border-radius:8px;background:#fff;padding:3px;border:1px solid #E2EBDD;">
                                <div>
                                    <div style="font-weight:700;font-size:14.5px;color:var(--ink-primary);">{{ $item['product']->title }}</div>
                                    <div style="font-size:12px;color:var(--ink-muted);margin-bottom:4px;">{{ $item['product']->weight }} · {{ \App\Support\Bn::taka($item['product']->price) }}</div>
                                    @if($mode === 'direct' && count($items) === 1)
                                        <div style="display:inline-flex;align-items:center;gap:8px;">
                                            <button type="button" class="memo-qty-btn" onclick="changeDirectQty(-1)">−</button>
                                            <span id="directQtyDisplay" style="font-weight:700;font-size:13.5px;min-width:18px;text-align:center;">{{ \App\Support\Bn::num($item['qty']) }}</span>
                                            <button type="button" class="memo-qty-btn" onclick="changeDirectQty(1)">+</button>
                                        </div>
                                    @else
                                        <span style="font-size:12px;color:var(--ink-secondary);">{{ \App\Support\Bn::num($item['qty']) }} প্যাক</span>
                                    @endif
                                </div>
                            </div>
                            <div id="{{ $mode === 'direct' && count($items) === 1 ? 'directLineTotal' : '' }}" style="font-weight:800;font-size:16px;color:var(--brand-green);">{{ \App\Support\Bn::taka($item['line_total']) }}</div>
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

                <label class="memo-field" style="margin-top:14px;">
                    <span class="memo-label">সম্পূর্ণ ঠিকানা <small>Delivery address</small></span>
                    <textarea required name="address" rows="2" placeholder="বাড়ি / হোল্ডিং, রাস্তা, এলাকা" class="memo-input">{{ old('address') }}</textarea>
                </label>

                <div class="memo-form-grid-2" style="margin-top:14px;">
                    <label class="memo-field">
                        <span class="memo-label">জেলা <small>District</small></span>
                        <select required name="district" id="districtSelect" class="memo-input" onchange="onDistrictChange()" style="height:44px;cursor:pointer;">
                            <option value="">জেলা নির্বাচন করুন</option>
                        </select>
                    </label>
                    <label class="memo-field">
                        <span class="memo-label">থানা / উপজেলা <small>Thana</small></span>
                        <select required name="thana" id="thanaSelect" class="memo-input" style="height:44px;cursor:pointer;" disabled>
                            <option value="">আগে জেলা নির্বাচন করুন</option>
                        </select>
                    </label>
                </div>

                {{-- Selectable Payment Method Cards (COD vs bKash) --}}
                <div style="margin-top:18px;">
                    <div class="memo-label" style="margin-bottom:6px;">পেমেন্ট পদ্ধতি <small>Payment method</small></div>
                    <div class="memo-pay-grid">
                        <label class="memo-pay-card selected" id="payCardCod" onclick="selectPayment('cod')">
                            <input type="radio" name="payment_method" value="cod" checked style="accent-color:var(--brand-green);">
                            <div>
                                <div style="font-weight:700;font-size:13.5px;">ক্যাশ অন ডেলিভারি</div>
                                <div style="font-size:11.5px;color:var(--ink-muted);">হাতে পেয়ে টাকা দিন</div>
                            </div>
                        </label>
                        <label class="memo-pay-card" id="payCardBkash" onclick="selectPayment('bkash')">
                            <input type="radio" name="payment_method" value="bkash" style="accent-color:#E2136E;">
                            <div>
                                <div style="font-weight:700;font-size:13.5px;color:#C2115E;">bKash পেমেন্ট</div>
                                <div style="font-size:11.5px;color:var(--ink-muted);">Send Money / অগ্রিম</div>
                            </div>
                        </label>
                    </div>

                    <div id="bkashInfoBox" style="display:none;margin-top:10px;padding:12px 14px;border-radius:10px;background:#FFF0F6;border:1px solid #F7C2D9;font-size:13px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:8px;">
                            <span>bKash Personal: <strong style="color:#C2115E;font-size:15px;">01615649989</strong></span>
                            <button type="button" onclick="copyBkash()" id="copyBkashBtn" style="padding:4px 10px;border-radius:6px;background:#E2136E;color:#fff;font-size:12px;font-weight:600;">কপি করুন</button>
                        </div>
                        <input type="text" name="bkash_trx" placeholder="Transaction ID (ঐচ্ছিক)" class="memo-input" style="padding:8px 12px;font-size:13px;background:#fff;">
                    </div>
                </div>

                <div class="memo-cod-stamp-row">
                    <div>
                        <div style="font-weight:700;font-size:14px;color:var(--brand-green);">দ্রুত ও নিরাপদ হোম ডেলিভারি</div>
                        <div id="etaText" style="font-size:12.5px;color:var(--ink-secondary);margin-top:2px;">🚚 ঢাকায় ১–২ দিন (৳৬০) · ঢাকার বাইরে ২–৩ দিন (৳১০০)</div>
                    </div>
                    <div class="memo-pink-stamp">
                        <span>১০০% খাঁটি</span>
                        <strong>নিরাপদ খাদ্য</strong>
                        <small>সতেজ খাদ্য</small>
                    </div>
                </div>

                <hr class="memo-thin-divider">

                <div class="memo-totals">
                    <div class="memo-total-line">
                        <span>পণ্যের দাম</span>
                        <span id="subtotalText">{{ \App\Support\Bn::taka($subtotal) }}</span>
                    </div>
                    <div class="memo-total-line">
                        <span>ডেলিভারি চার্জ</span>
                        <span id="deliveryText">{{ $subtotal >= 2600 ? 'ফ্রি' : '৳১০০' }}</span>
                    </div>
                    <hr class="memo-thin-divider">
                    <div class="memo-grand-total-row">
                        <div>
                            <div style="font-size:17px;font-weight:700;">সর্বমোট</div>
                            <div id="payHintText" style="font-size:11.5px;color:var(--ink-muted);">হাতে পেয়ে পরিশোধ করবেন</div>
                        </div>
                        <div id="grandTotalText" style="font-size:28px;font-weight:800;color:var(--brand-green);">
                            {{ \App\Support\Bn::taka($subtotal >= 2600 ? $subtotal : $subtotal + 100) }}
                        </div>
                    </div>
                </div>

                <button type="submit" class="memo-submit-btn">
                    <span>অর্ডার নিশ্চিত করুন</span>
                    <span id="btnTotalText">{{ \App\Support\Bn::taka($subtotal >= 2600 ? $subtotal : $subtotal + 100) }} ↗</span>
                </button>

                <p class="memo-terms-note">
                    অর্ডার কনফার্ম করতে আমরা শীঘ্রই কল করব · <strong>01615649989</strong>
                </p>

                <div style="text-align:center;margin-top:10px;">
                    <button type="button" onclick="const p=document.getElementById('policyBox');p.style.display=p.style.display==='none'?'block':'none';" style="font-size:12.5px;color:var(--ink-secondary);text-decoration:underline;">
                        ডেলিভারি ও ফেরত নীতি ⌄
                    </button>
                    <p id="policyBox" style="display:none;margin-top:8px;font-size:12px;color:var(--ink-muted);max-width:460px;margin-inline:auto;line-height:1.6;">
                        পণ্য হাতে পাওয়ার পর কোনো সমস্যা বা ত্রুটি থাকলে ২৪ ঘণ্টার মধ্যে ০১৬১৫-৬৪৯৯৮৯ নম্বরে জানালে বিনামূল্যে পরিবর্তন বা সম্পূর্ণ রিফান্ড দেওয়া হবে।
                    </p>
                </div>
            </form>

            <div class="memo-card-footer">
                <div>
                    <span style="font-size:11px;color:var(--ink-muted);margin-right:8px;">বিশ্বাসের সাথে</span>
                    <strong style="font-family:var(--font-serif);font-size:17px;color:var(--brand-green);">সতেজ খাদ্য</strong>
                </div>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M19 3C11 3.5 5 8.5 4 17C3.7 19.2 4.5 21 4.5 21C4.5 21 11.5 20.2 16 14.5C19.5 10 19.8 5.5 19 3Z" fill="#2F9E12"/><path d="M21 7C16.5 7.5 13 10.5 12.5 15.5C12.3 17 12.8 18 12.8 18C12.8 18 17 17.4 19.5 14C21.5 11.2 21.5 8.5 21 7Z" fill="#FF7A00"/></svg>
            </div>
        </div>
    </div>

    <div class="memo-help-footer">
        <div style="font-size:12.5px;color:var(--ink-muted);margin-bottom:8px;">অর্ডার করতে সমস্যা হচ্ছে?</div>
        <div style="display:flex;justify-content:center;gap:20px;flex-wrap:wrap;font-size:13.5px;font-weight:600;">
            <a href="tel:+8801615649989" style="color:var(--brand-green);">কল: ০১৬১৫-৬৪৯৯৮৯</a>
            <a href="https://wa.me/8801615649989" target="_blank" style="color:#16A34A;">WhatsApp: ০১৬১৫-৬৪৯৯৮৯</a>
        </div>
        <div style="margin-top:10px;font-size:11.5px;color:var(--ink-muted);">সতেজ খাদ্য · রাজশাহী, বাংলাদেশ</div>
    </div>

    <script src="{{ asset('js/bd-locations.js') }}"></script>
    <script>
        const bnDigits = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
        const toBn = n => String(n).replace(/\d/g, d => bnDigits[d]);
        const fmtTaka = n => '৳' + toBn(Number(n).toLocaleString('en-US'));

        const districtSelect = document.getElementById('districtSelect');
        const thanaSelect = document.getElementById('thanaSelect');
        const oldDistrict = @json(old('district', ''));
        const oldThana = @json(old('thana', ''));

        // Populate all 64 districts
        Object.keys(window.BD_LOCATIONS || {}).forEach(dist => {
            const opt = document.createElement('option');
            opt.value = dist;
            opt.textContent = dist === 'ঢাকা' ? 'ঢাকা (ডেলিভারি ৳৬০)' : dist;
            if (oldDistrict === dist) opt.selected = true;
            districtSelect.appendChild(opt);
        });

        function onDistrictChange(preserveThana = false) {
            const dist = districtSelect.value;
            const thanas = (window.BD_LOCATIONS && window.BD_LOCATIONS[dist]) ? window.BD_LOCATIONS[dist] : [];
            thanaSelect.innerHTML = '';

            if (!dist) {
                thanaSelect.disabled = true;
                thanaSelect.innerHTML = '<option value="">আগে জেলা নির্বাচন করুন</option>';
            } else {
                thanaSelect.disabled = false;
                const first = document.createElement('option');
                first.value = '';
                first.textContent = 'থানা / উপজেলা নির্বাচন করুন';
                thanaSelect.appendChild(first);
                thanas.forEach(t => {
                    const o = document.createElement('option');
                    o.value = t;
                    o.textContent = t;
                    if (preserveThana && oldThana === t) o.selected = true;
                    thanaSelect.appendChild(o);
                });
            }
            updateTotals();
        }

        const isDirectSingle = {{ ($mode === 'direct' && count($items) === 1) ? 'true' : 'false' }};
        const unitPrice = {{ ($mode === 'direct' && count($items) === 1) ? (int) $items[0]['product']->price : 0 }};
        let directQty = {{ (int) $directQty }};
        let subtotal = {{ (int) $subtotal }};

        function changeDirectQty(delta) {
            if (!isDirectSingle) return;
            directQty = Math.max(1, Math.min(50, directQty + delta));
            subtotal = unitPrice * directQty;
            document.getElementById('directQtyHidden').value = directQty;
            document.getElementById('directQtyDisplay').textContent = toBn(directQty);
            document.getElementById('directLineTotal').textContent = fmtTaka(subtotal);
            document.getElementById('totalPacksLabel').textContent = toBn(directQty) + ' প্যাক';
            updateTotals();
        }

        function updateTotals() {
            const dist = (districtSelect.value || '').trim();
            const isFree = subtotal >= 2600;
            const charge = isFree ? 0 : (dist === 'ঢাকা' ? 60 : 100);
            const total = subtotal + charge;

            document.getElementById('subtotalText').textContent = fmtTaka(subtotal);
            document.getElementById('deliveryText').textContent = charge === 0 ? 'ফ্রি' : fmtTaka(charge);
            document.getElementById('grandTotalText').textContent = fmtTaka(total);
            document.getElementById('btnTotalText').textContent = fmtTaka(total) + ' ↗';

            // Dynamic estimated delivery date in Bangla
            const bnMonths = ['জানুয়ারি','ফেব্রুয়ারি','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর'];
            const now = new Date();
            const d1 = new Date(now); d1.setDate(now.getDate() + (dist === 'ঢাকা' ? 1 : 2));
            const d2 = new Date(now); d2.setDate(now.getDate() + (dist === 'ঢাকা' ? 2 : 3));
            const eta = d1.getMonth() === d2.getMonth()
                ? `${toBn(d1.getDate())}–${toBn(d2.getDate())} ${bnMonths[d1.getMonth()]}`
                : `${toBn(d1.getDate())} ${bnMonths[d1.getMonth()]}–${toBn(d2.getDate())} ${bnMonths[d2.getMonth()]}`;
            const etaEl = document.getElementById('etaText');
            if (etaEl) {
                etaEl.textContent = '🚚 সম্ভাব্য ডেলিভারি ' + eta + (charge === 0 ? ' (ফ্রি)' : ` (${fmtTaka(charge)})`);
            }

            // Free delivery progress bar
            const pct = Math.min(100, Math.round((subtotal / 2600) * 100));
            const bar = document.getElementById('freeShipBar');
            const banner = document.getElementById('freeShipBanner');
            const text = document.getElementById('freeShipText');
            bar.style.width = pct + '%';
            if (isFree) {
                banner.style.background = '#EBF8E4';
                banner.style.borderColor = '#BFE5AA';
                banner.style.color = '#22780B';
                text.textContent = 'অভিনন্দন! আপনার অর্ডারে সারা দেশে ডেলিভারি সম্পূর্ণ ফ্রি!';
            } else {
                banner.style.background = '#FFF3E5';
                banner.style.borderColor = '#FFD8B3';
                banner.style.color = '#9A4900';
                text.textContent = 'আরো ' + fmtTaka(2600 - subtotal) + ' যোগ করলে সারা দেশে ডেলিভারি সম্পূর্ণ ফ্রি!';
            }
        }

        function selectPayment(method) {
            const codCard = document.getElementById('payCardCod');
            const bkashCard = document.getElementById('payCardBkash');
            const box = document.getElementById('bkashInfoBox');
            const hint = document.getElementById('payHintText');
            if (method === 'bkash') {
                codCard.classList.remove('selected');
                bkashCard.classList.add('selected-bkash');
                box.style.display = 'block';
                hint.textContent = 'bKash (০১৬১৫-৬৪৯৯৮৯) এ Send Money করুন';
            } else {
                bkashCard.classList.remove('selected-bkash');
                codCard.classList.add('selected');
                box.style.display = 'none';
                hint.textContent = 'হাতে পেয়ে পরিশোধ করবেন';
            }
        }

        function copyBkash() {
            navigator.clipboard?.writeText('01615649989');
            const btn = document.getElementById('copyBkashBtn');
            btn.textContent = 'কপি হয়েছে ✓';
            setTimeout(() => btn.textContent = 'কপি করুন', 1800);
        }

        onDistrictChange(true);
    </script>
</body>
</html>
