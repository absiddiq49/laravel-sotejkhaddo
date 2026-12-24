<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Order;
use App\Models\Product;
use App\Support\Bn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StorefrontController extends Controller
{
    public function home(Request $request)
    {
        $category = $request->query('category', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Product::query()->where('in_stock', true)->orderBy('sort_order');

        if (in_array($category, ['jaggery', 'homemade', 'mango'], true)) {
            $query->where('category', $category);
        } else {
            $category = 'all';
        }

        if ($search !== '') {
            $terms = $this->expandSearchTerms($search);
            $query->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $q->orWhere('title', 'like', "%{$term}%")
                        ->orWhere('subtitle', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%")
                        ->orWhere('category', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                }
            });
        }

        $products = $query->get();
        $homemadeProducts = Product::where('in_stock', true)
            ->where('category', 'homemade')
            ->orderBy('sort_order')
            ->take(2)
            ->get();
        $spotlightProduct = Product::where('slug', 'amsotto-achar')->first();

        $counts = [
            'jaggery' => Product::where('in_stock', true)->where('category', 'jaggery')->count(),
            'homemade' => Product::where('in_stock', true)->where('category', 'homemade')->count(),
        ];

        $heroStages = [
            [
                'id' => 'dawn',
                'time' => 'ভোর ৪টা',
                'title' => 'রস নামানো',
                'desc' => 'শীতের কুয়াশায়, রাতভর জমা টাটকা রস নামানো হয় সূর্য ওঠার আগেই।',
                'is_photo' => true,
                'image' => '/images/hero-dawn.jpg',
                'price' => null,
                'link_label' => null,
                'slug' => null,
            ],
            [
                'id' => 'jhola',
                'time' => 'সকাল ৮টা',
                'title' => 'ঝোলা গুড়',
                'desc' => 'মাটির চুলায় ধীরে ধীরে জ্বাল দেওয়া প্রথম কড়াইয়ের সুগন্ধি তরল খেজুরের গুড়।',
                'is_photo' => false,
                'image' => '/images/jaggery-liquid.jpg',
                'price' => 400,
                'link_label' => 'ঝোলা গুড় দেখুন →',
                'slug' => 'jhola-gur',
            ],
            [
                'id' => 'beej',
                'time' => 'সকাল ১০টা',
                'title' => 'বীজ গুড়',
                'desc' => 'দানা দানা, চকলেটের মতো ঘন। এক চামচ মুখে দিলেই গলে যায়।',
                'is_photo' => false,
                'image' => '/images/jaggery-seed.jpg',
                'price' => 500,
                'link_label' => 'চকলেট বীজ গুড় দেখুন →',
                'slug' => 'chocolate-beej-gur',
            ],
            [
                'id' => 'patali',
                'time' => 'দুপুর ১২টা',
                'title' => 'পাটালি',
                'desc' => 'জমে শক্ত, ভাঙলে মুচমুচে। পিঠা-পায়েসের আসল ঐতিহ্যবাহী স্বাদ।',
                'is_photo' => false,
                'image' => '/images/jaggery-patali.jpg',
                'price' => 400,
                'link_label' => 'লম্বা পাটালি গুড় দেখুন →',
                'slug' => 'lomba-patali-gur',
            ],
        ];

        $banners = Banner::where('is_active', true)->orderBy('sort_order')->orderByDesc('id')->get();

        return view('store.home', [
            'banners' => $banners,
            'products' => $products,
            'homemadeProducts' => $homemadeProducts,
            'spotlightProduct' => $spotlightProduct,
            'activeCategory' => $category,
            'search' => $search,
            'counts' => $counts,
            'heroStages' => $heroStages,
            'cart' => $this->getCartItems(),
            'cartCount' => $this->getCartCount(),
        ]);
    }

    public function product(Product $product)
    {
        $recentIds = session('recently_viewed', []);
        $recentIds = array_values(array_unique(array_merge([$product->id], $recentIds)));
        $recentIds = array_slice($recentIds, 0, 6);
        session(['recently_viewed' => $recentIds]);

        $related = Product::where('in_stock', true)
            ->where('id', '!=', $product->id)
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        $recentlyViewed = Product::whereIn('id', array_filter($recentIds, fn ($id) => $id !== $product->id))
            ->take(4)
            ->get();

        return view('store.product', [
            'product' => $product,
            'related' => $related,
            'recentlyViewed' => $recentlyViewed,
            'cart' => $this->getCartItems(),
            'cartCount' => $this->getCartCount(),
        ]);
    }

    public function addToCart(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'nullable|integer|min:1|max:50',
        ]);

        $qty = (int) ($data['qty'] ?? 1);
        $cart = session('cart', []);
        $id = (string) $data['product_id'];
        $cart[$id] = min(50, ($cart[$id] ?? 0) + $qty);
        session(['cart' => $cart]);

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'count' => array_sum($cart),
            ]);
        }

        return back()->with('toast', 'পণ্যটি ব্যাগে যোগ করা হয়েছে!');
    }

    public function updateCart(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
            'action' => 'required|in:inc,dec,remove',
        ]);

        $cart = session('cart', []);
        $id = (string) $data['product_id'];

        if (isset($cart[$id])) {
            if ($data['action'] === 'inc') {
                $cart[$id] = min(50, $cart[$id] + 1);
            } elseif ($data['action'] === 'dec') {
                $cart[$id] = $cart[$id] - 1;
                if ($cart[$id] <= 0) {
                    unset($cart[$id]);
                }
            } else {
                unset($cart[$id]);
            }
        }

        session(['cart' => $cart]);

        return back();
    }

    public function orderPage(Request $request)
    {
        $directSlug = $request->query('product');
        $directQty = max(1, min(50, (int) $request->query('qty', 1)));

        $items = [];
        $mode = 'cart';

        if ($directSlug) {
            $product = Product::where('slug', $directSlug)->where('in_stock', true)->first();
            if ($product) {
                $items[] = [
                    'product' => $product,
                    'qty' => $directQty,
                    'line_total' => $product->price * $directQty,
                ];
                $mode = 'direct';
            }
        }

        if (empty($items)) {
            $items = $this->getCartItems();
        }

        if (empty($items)) {
            return redirect()->route('home')->with('toast', 'অর্ডার করতে আগে অন্তত একটি পণ্য বেছে নিন।');
        }

        $subtotal = array_sum(array_column($items, 'line_total'));

        return view('store.order', [
            'items' => $items,
            'mode' => $mode,
            'directSlug' => $mode === 'direct' ? $directSlug : null,
            'directQty' => $directQty,
            'subtotal' => $subtotal,
            'districts' => Bn::districts(),
        ]);
    }

    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:120',
            'phone' => ['required', 'string', 'min:10', 'max:20'],
            'address' => 'required|string|max:500',
            'district' => 'required|string|max:80',
            'thana' => 'required|string|max:80',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'nullable|in:cod,bkash',
            'bkash_trx' => 'nullable|string|max:80',
            'mode' => 'nullable|in:direct,cart',
            'direct_slug' => 'nullable|string',
            'direct_qty' => 'nullable|integer|min:1|max:50',
        ]);

        $items = [];
        if (($validated['mode'] ?? 'cart') === 'direct' && ! empty($validated['direct_slug'])) {
            $p = Product::where('slug', $validated['direct_slug'])->first();
            if ($p) {
                $qty = (int) ($validated['direct_qty'] ?? 1);
                $items[] = [
                    'product' => $p,
                    'qty' => $qty,
                    'line_total' => $p->price * $qty,
                ];
            }
        } else {
            $items = $this->getCartItems();
        }

        if (empty($items)) {
            return redirect()->route('home')->with('toast', 'আপনার ব্যাগ খালি।');
        }

        $subtotal = array_sum(array_column($items, 'line_total'));
        $delivery = Bn::deliveryCharge($subtotal, $validated['district']);
        $total = $subtotal + $delivery;

        $paymentMethod = $validated['payment_method'] ?? 'cod';
        $notes = trim((string) ($validated['notes'] ?? ''));
        if ($paymentMethod === 'bkash' && ! empty($validated['bkash_trx'])) {
            $notes = trim($notes . ' | bKash TrxID: ' . $validated['bkash_trx']);
        }

        $order = DB::transaction(function () use ($validated, $items, $subtotal, $delivery, $total, $paymentMethod, $notes) {
            $order = Order::create([
                'order_number' => 'SK-'.strtoupper(Str::random(6)),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'district' => $validated['district'],
                'thana' => $validated['thana'],
                'subtotal' => $subtotal,
                'delivery_charge' => $delivery,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'status' => 'pending',
                'notes' => $notes ?: null,
            ]);

            foreach ($items as $item) {
                $p = $item['product'];
                $order->items()->create([
                    'product_id' => $p->id,
                    'product_title' => $p->title,
                    'product_weight' => $p->weight,
                    'product_image' => $p->image,
                    'unit_price' => $p->price,
                    'quantity' => $item['qty'],
                    'line_total' => $item['line_total'],
                ]);
            }

            return $order;
        });

        if (($validated['mode'] ?? 'cart') !== 'direct') {
            session()->forget('cart');
        }

        return redirect()->route('order.success', $order->order_number);
    }

    public function orderSuccess(Order $order)
    {
        $order->load('items');

        return view('store.order-success', [
            'order' => $order,
        ]);
    }

    public function track(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $orders = collect();

        if ($query !== '') {
            $orders = Order::with('items')
                ->where('order_number', strtoupper($query))
                ->orWhere('phone', 'like', "%{$query}%")
                ->latest()
                ->take(10)
                ->get();
        }

        return view('store.track', [
            'query' => $query,
            'orders' => $orders,
            'cart' => $this->getCartItems(),
            'cartCount' => $this->getCartCount(),
        ]);
    }

    private function getCartItems(): array
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return [];
        }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = [];

        foreach ($cart as $id => $qty) {
            if (isset($products[$id])) {
                $p = $products[$id];
                $items[] = [
                    'product' => $p,
                    'qty' => (int) $qty,
                    'line_total' => $p->price * (int) $qty,
                ];
            }
        }

        return $items;
    }

    private function getCartCount(): int
    {
        return (int) array_sum(session('cart', []));
    }

    /**
     * Expand Bangla, English, and Banglish keywords so customers
     * find products regardless of how they type (e.g. "gur", "bori", "amsotto").
     */
    private function expandSearchTerms(string $search): array
    {
        $raw = mb_strtolower(trim($search));
        $terms = [$raw];

        $aliases = [
            'gur' => ['গুড়', 'jaggery', 'patali', 'jhola'],
            'goor' => ['গুড়', 'jaggery'],
            'gud' => ['গুড়', 'jaggery'],
            'khejur' => ['খেজুর', 'date', 'jaggery', 'গুড়'],
            'khejurer' => ['খেজুর', 'date', 'jaggery', 'গুড়'],
            'date' => ['খেজুর', 'jaggery', 'গুড়'],
            'jaggery' => ['গুড়', 'jaggery', 'পাটালি', 'ঝোলা'],
            'jhola' => ['ঝোলা', 'liquid'],
            'liquid' => ['ঝোলা', 'liquid'],
            'patali' => ['পাটালি', 'patali'],
            'gol' => ['গোল', 'round'],
            'round' => ['গোল', 'round'],
            'foil' => ['ফয়েল', 'foil'],
            'lomba' => ['লম্বা', 'long'],
            'long' => ['লম্বা', 'long'],
            'beej' => ['বীজ', 'seed'],
            'bij' => ['বীজ', 'seed'],
            'seed' => ['বীজ', 'seed'],
            'chocolate' => ['চকলেট', 'chocolate'],
            'danadar' => ['দানাদার', 'granulated'],
            'combo' => ['কম্বো', 'combo'],
            'kombo' => ['কম্বো', 'combo'],
            'bori' => ['বড়ি', 'bori', 'pumpkin'],
            'kumro' => ['কুমড়ো', 'pumpkin', 'bori'],
            'kumra' => ['কুমড়ো', 'pumpkin', 'bori'],
            'pumpkin' => ['কুমড়ো', 'bori'],
            'amsotto' => ['আমসত্ত্ব', 'mango leather', 'pickle'],
            'amsottwo' => ['আমসত্ত্ব', 'mango leather', 'pickle'],
            'aamsotto' => ['আমসত্ত্ব', 'mango leather', 'pickle'],
            'achar' => ['আচার', 'pickle'],
            'aachar' => ['আচার', 'pickle'],
            'pickle' => ['আচার', 'pickle'],
            'aam' => ['আম', 'mango', 'আমসত্ত্ব'],
            'mango' => ['আম', 'mango', 'আমসত্ত্ব'],
            'homemade' => ['হোমমেড', 'homemade'],
            'গুড়' => ['গুড়', 'jaggery', 'পাটালি'],
            'বড়ি' => ['বড়ি', 'pumpkin'],
            'আমসত্ত্ব' => ['আমসত্ত্ব', 'pickle', 'আচার'],
            'আচার' => ['আচার', 'pickle'],
        ];

        $words = preg_split('/\s+/u', $raw, -1, PREG_SPLIT_NO_EMPTY);
        foreach ($words as $w) {
            $terms[] = $w;
            if (isset($aliases[$w])) {
                foreach ($aliases[$w] as $a) {
                    $terms[] = $a;
                }
            }
            // Partial match on alias keys (e.g., "amsot" -> "amsotto")
            foreach ($aliases as $key => $mapped) {
                if (mb_strlen($w) >= 3 && str_contains($key, $w)) {
                    foreach ($mapped as $m) {
                        $terms[] = $m;
                    }
                }
            }
        }

        return array_values(array_unique(array_filter($terms)));
    }
}
