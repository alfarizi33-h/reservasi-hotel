# AGENTS.md

## Stack
- Laravel 12 (PHP 8.2+)
- Tailwind CSS 3, Vite 5, Alpine.js, Font Awesome 6
- Maatwebsite Excel, DomPDF
- Default DB: SQLite (dev), MySQL (production)

## Dev Environment
- Runs on **Laragon** (Windows). Path: `D:\laragon\www\pjk2`
- No `.env` committed — copy `.env.example` and run `php artisan key:generate`
- Node.js 18 compatible (Vite 5 + Tailwind 3)

## Commands
| Task | Command |
|---|---|
| Full setup | `composer run setup` |
| Dev server + queue + logs + Vite | `composer run dev` |
| Run tests | `composer run test` or `php artisan test` |
| Single test file | `php artisan test tests/Feature/ExampleTest.php` |
| Single test method | `php artisan test --filter=testName` |
| Lint / format | `vendor/bin/pint` |
| Migrate | `php artisan migrate` |
| Build assets | `npm run build` |
| Make controller | `php artisan make:controller ControllerName` |
| Make model + migration | `php artisan make:model ModelName -m` |

## Architecture
- Laravel 12 uses `bootstrap/app.php` for routing/middleware/exception config (not `app/Http/Kernel.php`)
- Routes: `routes/web.php` (web), `routes/console.php` (artisan commands)
- Health check endpoint: `/up`
- Vite entry points: `resources/css/app.css`, `resources/js/app.js`

## Hotel Reservation System
- **Two user types**: `karyawan` (employee) and `tamu` (guest)
- **Auth guards**: `karyawan` and `tamu` (both use `users` table with `role` column)
- **Role middleware**: `role:karyawan` or `role:tamu` registered in `bootstrap/app.php`
- **Karyawan routes**: `/karyawan/*` (login at `/karyawan/login`)
- **Tamu routes**: `/tamu/*` (login at `/tamu/login`, register at `/tamu/register`)
- **Default credentials**: admin/admin123 (karyawan), tamu1/tamu123 (tamu), udin/123 (tamu)

### Database Tables
- `users` — username, email, password, role (karyawan/tamu), foto_profil, asal_kota, alamat_lengkap, nomor_hp, umur, is_active
- `rooms` — kode_kamar, tipe (Standard/Deluxe/Suite/Family), bed (Single/Double), harga, status (kosong/terisi), foto
- `reservations` — user_id, room_id, kode_kamar, check_in, check_out, lama_malam, total, metode_pembayaran, status_reservasi (pending/booking_berhasil/ditolak/selesai), status_bayar (belum_lunas/lunas)
- `messages` — reservation_id, from_user_id, message
- `activity_logs` — user_id, action, model_type, model_id, description, ip_address
- `notifications` — user_id, type, message, link, is_read
- `promotions` — title, description, discount_percent, start_date, end_date, code, image, is_active
- `wishlists` — user_id, room_id
- `loyalty_points` — user_id, points, total_earned, total_redeemed
- `reviews` — user_id, room_id, reservation_id, rating, comment
- `attractions` — name, description, category, distance, image
- `housekeeping` — room_id, status (bersih/kotor/sedang_dibersihkan/perlu_perbaikan), assigned_to, notes

### Room Booking Logic
- Room is bookable only if `status = 'kosong'` AND housekeeping status is `'bersih'` (or no housekeeping record)
- If housekeeping status is `'kotor'`, `'sedang_dibersihkan'`, or `'perlu_perbaikan'`, room cannot be booked
- Room model has `is_bookable` and `housekeeping_status_text` accessors

### Key Controllers
- `app/Http/Controllers/Auth/` — KaryawanLoginController, TamuLoginController, TamuRegisterController
- `app/Http/Controllers/Karyawan/` — DashboardController, RoomController, GuestController, EmployeeController, ReservationController, ReportController, ProfileController, ActivityLogController, NotificationController, PromotionController, HousekeepingController
- `app/Http/Controllers/Tamu/` — DashboardController, BookingController, ReservationController, ProfileController, WishlistController, LoyaltyController, ReviewController, CheckInController, AttractionController, PromoController

### Karyawan Features
- Dashboard (stats + recent reservations)
- Kelola Kamar (CRUD + filter + search)
- Kelola Tamu (CRUD + password + activate/deactivate)
- Kelola Karyawan (CRUD + password + activate/deactivate)
- Pemesanan (confirm/reject/message/complete/delete)
- Housekeeping (visual grid status + quick update)
- Kelola Promo (CRUD + activate/deactivate)
- Laporan (filter + export PDF/CSV)
- Activity Log (filter by user/action)
- Notifications (mark read/delete)
- Profil (edit + password)

### Tamu Features
- Beranda (hero + stats + recent reservations + popular rooms)
- Pesan Kamar (filter + wishlist + housekeeping status)
- Form Pemesanan (promo code + real-time calculation)
- Riwayat Pemesanan (detail + bill PDF + review)
- Wishlist (save favorite rooms)
- Loyalty Points (4 tiers + progress + promos)
- Online Check-in (1 day before check-in)
- Wisata Sekitar (attractions catalog)
- Profil (edit + password)

### File Uploads
- Photos stored in `storage/app/public` (rooms, profiles, promotions)
- Access via `asset('storage/' . $path)`
- Run `php artisan storage:link` after setup

### WhatsApp Integration
- Floating button on all pages (bottom-right)
- Links to `https://wa.me/6289660863388`

## Testing
- PHPUnit 11, tests in `tests/Feature` and `tests/Unit`
- Tests run against in-memory SQLite (`DB_DATABASE=:memory:`)
- Base test class: `tests/TestCase.php`

## Conventions
- Pint for formatting (Laravel preset)
- Namespace: `App\` → `app/`, `Database\` → `database/`, `Tests\` → `tests/`
- Brand colors: Green `#1B5E37`, Gold `#C9962C`
- Fonts: Playfair Display (headings), Inter (body)
