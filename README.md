# Faizan Diecasts

**Faizan Diecasts** ek WhatsApp-order diecast car shop hai — new aur second-hand model cars (Hot Wheels, Mini GT, Matchbox, Tomica waghera) ki online dukaan, jahan customer bina account banaye, bina online payment ke, seedha WhatsApp par order karta hai.

- **Framework:** Laravel 13 (Blade + Tailwind CSS)
- **Database:** MySQL
- **Currency:** PKR (Rs)
- **Order system:** WhatsApp click-to-chat — koi customer account, checkout ya online payment nahi
- **Design:** Mobile-first, black / white / red premium automotive theme

## Features

### Customer side
- Home page: hero, featured products, latest arrivals, popular collections, special offers
- Shop page: naam/code se search, brand / category / scale / condition / price filters, sort (latest, price, name), Available / Sold Out status
- Product page: multiple photos gallery, condition badge (New / Used / Loose / Carded), brand, scale, product code, PKR price, availability
- **Order on WhatsApp** — message mein product ka naam, code, condition, scale, price, product link aur photo ka link khud-ba-khud jata hai
- **Photo ke sath order karen** — mobile par asal product photo file bhi WhatsApp par share hoti hai (jahan phone support kare; warna photo link wala message khulta hai)
- Floating WhatsApp button har page par, related products, customer reviews (admin approval ke baad publish), blog, offers
- SEO-friendly URLs aur Open Graph tags (WhatsApp/Facebook par share karne se photo aur price nazar aata hai)

### Admin side
- Secure admin login (public registration band hai — sirf admin account banta hai)
- Brands, categories aur products ka mukammal management (add / edit / delete)
- Product ki multiple photos upload — photos khud resize aur optimize hoti hain (tez loading ke liye thumbnail bhi banta hai)
- Condition (New / Used / Loose / Carded), sale price, stock, featured aur Sold marking
- Site settings: store name, WhatsApp number, Facebook / Instagram links, hero text, contact info
- Sales, purchases, invoices aur profit reports; reviews ki approval; offers aur blog posts

## Local Setup (Laragon)

### Requirements
- PHP 8.2+ (GD extension ke sath — image optimization ke liye)
- Composer
- MySQL (Laragon ke sath aata hai)
- Node.js + npm (assets build ke liye)

### Steps

```bash
# 1. Project clone karen
git clone https://github.com/code-with-ilyas/diecast-collectors.git
cd diecast-collectors

# 2. PHP dependencies
composer install

# 3. Environment file
copy .env.example .env        # Windows par; Linux/Mac par: cp .env.example .env
php artisan key:generate
```

`.env` mein ye values set karen:

```env
APP_NAME="Faizan Diecasts"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://diecast-collectors.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=diecast_collectors
DB_USERNAME=root
DB_PASSWORD=

ADMIN_NAME="Faizan Niaz"
ADMIN_EMAIL=apka-email@example.com
ADMIN_PASSWORD=apna-strong-password-yahan-likhen
```

> Laragon mein pehle `diecast_collectors` naam ki database bana lein (Laragon → MySQL → HeidiSQL/phpMyAdmin se), phir aage ke steps chalayen. `APP_URL` Laragon ke virtual host ke mutabiq rakhen (project folder ka naam `.test` ke sath).

```bash
# 4. Database tables + admin account
php artisan migrate
php artisan db:seed --class=AdminSeeder

# 5. Photos ke liye storage link
php artisan storage:link

# 6. Frontend assets build
npm install
npm run build

# 7. Cache saaf
php artisan view:clear
```

Ab browser mein `http://diecast-collectors.test` kholen. Admin login ke liye `/login` par jayen aur `.env` wala `ADMIN_EMAIL` / `ADMIN_PASSWORD` istemal karen.

## Admin Istemal Guide

1. **Brand add karen:** Admin → Brands → Add Brand (masalan Hot Wheels, Mini GT).
2. **Category add karen:** Admin → Categories (masalan JDM Legends, Muscle Cars).
3. **Product add karen:** Admin → Products → Add Product:
   - Naam, product code (SKU), brand, category, scale (1:64, 1:43…)
   - **Condition** sahi choose karen: New (sealed), Carded, Loose, Used — second-hand cars par asal condition aur asal photos hi bharosa banati hain
   - Price (PKR) aur agar offer hai to sale price
   - Photos upload karen (multiple) — pehli photo main photo banti hai; photos khud optimize ho jati hain
   - Stock quantity, aur homepage par dikhana ho to **Featured** mark karen
4. **Sold mark karna:** Product edit karke status Sold kar dein — shop par "SOLD OUT" badge aa jayega aur order buttons band ho jayenge.
5. **Settings:** Admin → Site Settings:
   - Store name (website ka naam — default "Faizan Diecasts")
   - WhatsApp number (orders isi number par ayenge; `03xx` ya `923xx` dono format chalenge)
   - Facebook / Instagram page links (daalte hi footer mein icons aa jayenge)
   - Hero text, contact email/phone

## Customer Order Flow

1. Customer shop se car choose karta hai aur product page kholta hai.
2. **Order on WhatsApp** dabane se WhatsApp khulta hai — message tayyar milta hai: product naam, code, condition, scale, price, product link aur photo ka link. Customer sirf Send dabata hai.
3. **Photo ke sath order karen** dabane se mobile par asal photo file share hoti hai — shop ko foran pata chal jata hai konsi car chahiye. Jahan phone photo-share support na kare, wahan photo link wala message khul jata hai.
4. Baqi baat-cheet, delivery aur payment WhatsApp par tay hoti hai (Cash on Delivery waghera).

## Live Deployment

### Server requirements
- PHP 8.2+ (extensions: GD, PDO MySQL, mbstring, openssl, tokenizer, xml, ctype, json, bcmath)
- MySQL 8+ / MariaDB
- Composer, Node.js (build ke liye — ya local build karke `public/build` upload karen)
- **HTTPS (SSL) lazmi hai** — "Photo ke sath order" (Web Share) sirf secure (HTTPS) website par kaam karta hai

### Steps

```bash
git clone https://github.com/code-with-ilyas/diecast-collectors.git
cd diecast-collectors
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Production `.env`:

```env
APP_NAME="Faizan Diecasts"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://apki-website.com

DB_CONNECTION=mysql
DB_DATABASE=live_database_name
DB_USERNAME=live_db_user
DB_PASSWORD=live_db_password

ADMIN_NAME="Faizan Niaz"
ADMIN_EMAIL=apka-email@example.com
ADMIN_PASSWORD=live-ke-liye-naya-strong-password
```

```bash
php artisan migrate --force
php artisan db:seed --class=AdminSeeder
php artisan storage:link
npm install && npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

- Web server ka document root `public/` folder par set karen.
- `storage/` aur `bootstrap/cache/` folders web server ke liye writable hon.
- Live server par hamesha **nayi APP_KEY** aur **naya admin password** rakhen — local wala kabhi live par istemal na karen.
- `.env` file kabhi kisi ke sath share na karen aur Git mein commit na karen.

## Aam Maslay (Troubleshooting)

| Masla | Hal |
|---|---|
| Product photos nazar nahi aati | `php artisan storage:link` chalayen; `APP_URL` sahi ho |
| Purani (Phase 1 se pehle wali) photos toot gayi hain | `php artisan images:migrate-legacy` chalayen, phir `php artisan images:generate-thumbnails` |
| Thumbnails nahi bane | `php artisan images:generate-thumbnails` chalayen (GD extension on ho) |
| Admin login nahi hota | `.env` mein `ADMIN_EMAIL`/`ADMIN_PASSWORD` check karke `php artisan db:seed --class=AdminSeeder` dobara chalayen |
| WhatsApp order ghalat number par jata hai | Admin → Site Settings mein WhatsApp number theek karen |
| Design purana nazar aata hai | `npm run build` aur `php artisan view:clear` chalayen; browser hard-refresh (Ctrl+F5) karen |
| "Photo ke sath order" photo share nahi karta | Website HTTPS par ho aur phone ka browser Web Share support karta ho; warna photo link wala message khulta hai — ye normal fallback hai |
| Migrate par error aata hai | Database bana hua ho aur `.env` ki DB values sahi hon; error ka message parh kar wahi table/column check karen |

## Tests

```bash
php artisan test
```

## Project Structure (mukhtasir)

- `app/Models/` — Product, Brand, Category, ProductImage, Setting, Offer, Sale, Purchase…
- `app/Support/WhatsApp.php` — WhatsApp order links aur messages (ek hi jagah se)
- `app/Services/ImageOptimizer.php` — photo resize/WebP/thumbnail
- `resources/views/layouts/public.blade.php` — tamam public pages ka shared layout (header/footer/WhatsApp button)
- `resources/views/admin/` — admin panel pages
- `database/migrations/` — brands, condition, thumbnails aur store-name rename migrations

---

**Faizan Diecasts** — Pakistan bhar mein diecast collectors ke liye, order sirf WhatsApp par.
