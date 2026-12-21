# SotejKhaddo (সতেজ খাদ্য) — Laravel E-Commerce

Compact, clean, and easy-to-manage **Laravel 13** e-commerce website built for Bangladeshi customers and business owners.

## Features

### Customer Storefront
- **Editorial Home Page (`/`)**: 4-stage interactive hero accordion, categories, marquee, live best-seller filters (`সব`, `হোমমেড`, `গুড়`), search modal, and slide-over session cart drawer.
- **Product Details (`/product/{slug}`)**: Discount pill, COD stamp, quantity stepper, direct Order Now, Add to Bag, Phone/WhatsApp quick order, push-pin ruled notebook tabs (`বিবরণ` / `ডেলিভারি ও পেমেন্ট`), related & recently viewed items.
- **Paper-Clip Order Memo Checkout (`/order`)**: Dynamic delivery charge (**Dhaka ৳60**, **Outside Dhaka ৳100**, **Free on ৳2,600+**), Cash on Delivery stamp, and database persistence (`orders` + `order_items`).
- **Printable / PDF Memo (`/order/{order_number}`)**: Clean 1-click print / save as PDF receipt.
- **Order Tracking (`/track`)**: Look up any order by order number (`SK-...`) or phone number.

### Business Admin Panel (`/admin`)
- **Login**: `/admin/login` (Default seeded account: `admin@sotejkhaddo.com` / `password` — change immediately in production!)
- **Dashboard (`/admin`)**: Today's orders, pending orders, total confirmed revenue, and product count.
- **Orders (`/admin/orders`)**: Search/filter, 1-click status update, 1-click WhatsApp confirmation message, 1-click printable courier invoice, and **UTF-8 BOM Excel CSV export** (Bangla renders cleanly in Microsoft Excel).
- **Products CRUD (`/admin/products`)**: Add, edit, upload images, toggle stock, and delete products without touching code.

## Local Setup

1. Install dependencies:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
2. Run migrations & seed sample products/admin:
   ```bash
   php artisan migrate --seed
   ```
3. Start the server:
   - On Windows with Laragon PHP 8.3: double-click `start-server.bat`, or run:
     ```bash
     php -d extension=pdo_sqlite -d extension=sqlite3 -S 127.0.0.1:8000 -t public server.php
     ```
   - For MySQL / cPanel hosting: set `DB_CONNECTION=mysql` and database credentials in `.env`, then run `php artisan migrate --seed`.
