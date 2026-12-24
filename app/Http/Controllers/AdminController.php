<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $stats = [
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue' => Order::whereIn('status', ['confirmed', 'shipped', 'delivered'])->sum('total'),
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'in_stock_products' => Product::where('in_stock', true)->count(),
        ];

        $statusCounts = [];
        foreach (array_keys(Order::STATUSES) as $key) {
            $statusCounts[$key] = Order::where('status', $key)->count();
        }

        $recentOrders = Order::with('items')->latest()->take(8)->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'statusCounts' => $statusCounts,
            'recentOrders' => $recentOrders,
        ]);
    }

    public function orders(Request $request)
    {
        $status = $request->query('status', 'all');
        $q = trim((string) $request->query('q', ''));

        $query = Order::with('items')->latest();

        if (array_key_exists($status, Order::STATUSES)) {
            $query->where('status', $status);
        } else {
            $status = 'all';
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('order_number', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhere('district', 'like', "%{$q}%");
            });
        }

        $orders = $query->paginate(20)->withQueryString();

        $statusCounts = ['all' => Order::count()];
        foreach (array_keys(Order::STATUSES) as $key) {
            $statusCounts[$key] = Order::where('status', $key)->count();
        }

        return view('admin.orders', [
            'orders' => $orders,
            'status' => $status,
            'statusCounts' => $statusCounts,
            'q' => $q,
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('success', "অর্ডার #{$order->order_number} এর স্ট্যাটাস আপডেট হয়েছে।");
    }

    public function invoice(Order $order)
    {
        $order->load('items');

        return view('admin.invoice', [
            'order' => $order,
        ]);
    }

    public function exportOrders(Request $request)
    {
        $status = $request->query('status', 'all');
        $query = Order::with('items')->latest();

        if (array_key_exists($status, Order::STATUSES)) {
            $query->where('status', $status);
        }

        $orders = $query->get();

        $filename = 'sotejkhaddo-orders-'.now()->format('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($orders) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM so Bangla renders cleanly in Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Order No',
                'Date',
                'Customer Name',
                'Phone',
                'Address',
                'Thana',
                'District',
                'Products',
                'Total Packs',
                'Subtotal (BDT)',
                'Delivery (BDT)',
                'Total (BDT)',
                'Status',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->created_at?->setTimezone('Asia/Dhaka')->format('Y-m-d h:i A'),
                    $order->customer_name,
                    '="'.$order->phone.'"', // preserve leading zero in Excel
                    $order->address,
                    $order->thana,
                    $order->district,
                    $order->products_summary,
                    $order->total_packs,
                    $order->subtotal,
                    $order->delivery_charge,
                    $order->total,
                    $order->status_label,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function products()
    {
        $products = Product::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.products', [
            'products' => $products,
        ]);
    }

    public function createProduct()
    {
        return view('admin.product-form', [
            'product' => new Product(['in_stock' => true, 'weight' => '১ কেজি', 'category' => 'jaggery']),
        ]);
    }

    public function storeProduct(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['slug'] = Str::slug($data['subtitle'] ?: $data['title']).'-'.strtolower(Str::random(4));
        $data['in_stock'] = $request->boolean('in_stock');

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->saveImage($request->file('image_file'));
        } else {
            $data['image'] = $data['image'] ?: '/images/jaggery-liquid.jpg';
        }

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'নতুন পণ্য সফলভাবে যোগ করা হয়েছে!');
    }

    public function editProduct(Product $product)
    {
        return view('admin.product-form', [
            'product' => $product,
        ]);
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);
        $data['in_stock'] = $request->boolean('in_stock');

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->saveImage($request->file('image_file'));
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'পণ্য সফলভাবে আপডেট করা হয়েছে!');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'পণ্য মুছে ফেলা হয়েছে।');
    }

    // ============================================================
    // Hero Banner / Seasonal Slides CRUD
    // ============================================================
    public function banners()
    {
        $banners = Banner::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.banners', ['banners' => $banners]);
    }

    public function storeBanner(Request $request)
    {
        $data = $request->validate([
            'badge' => 'nullable|string|max:80',
            'title' => 'required|string|max:160',
            'subtitle' => 'nullable|string|max:240',
            'cta_text' => 'nullable|string|max:60',
            'cta_url' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'image_file' => 'required|image|max:4096',
        ]);

        $data['image'] = $this->saveImage($request->file('image_file'));
        $data['cta_text'] = $data['cta_text'] ?: 'এখনই অর্ডার করুন';
        $data['cta_url'] = $data['cta_url'] ?: '#products';
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active', true);

        Banner::create($data);

        return redirect()->route('admin.banners')->with('success', 'নতুন স্লাইড ব্যানার সফলভাবে যোগ করা হয়েছে!');
    }

    public function toggleBanner(Banner $banner)
    {
        $banner->update(['is_active' => ! $banner->is_active]);

        return back()->with('success', 'ব্যানার স্ট্যাটাস আপডেট করা হয়েছে।');
    }

    public function destroyBanner(Banner $banner)
    {
        $banner->delete();

        return back()->with('success', 'ব্যানার মুছে ফেলা হয়েছে।');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:140',
            'subtitle' => 'nullable|string|max:140',
            'price' => 'required|integer|min:0',
            'original_price' => 'nullable|integer|min:0',
            'weight' => 'required|string|max:60',
            'category' => 'required|in:jaggery,homemade,mango',
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|max:3072',
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }

    private function saveImage($file): string
    {
        $dir = public_path('images/uploads');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = 'prod-'.time().'-'.Str::random(5).'.'.$file->getClientOriginalExtension();
        $file->move($dir, $name);

        return '/images/uploads/'.$name;
    }
}
