# Baitul Qur'an Camba

Website resmi Pondok Pesantren Tahfizh Baitul Qur'an Camba — sebuah lembaga pendidikan Islam yang fokus pada pendidikan Al-Qur'an dan ilmu keislaman di Indonesia.

## Identitas Project

**Target Audiens:** Calon santri, wali santri, dan masyarakat umum yang ingin mengenal pesantren

**Konteks & Terminologi:**
- **Santri**: siswa/pelajar di pesantren
- **Ustadz/Ustadzah**: guru/pengajar
- **Tahfizh**: program menghafal Al-Qur'an
- **Tahsin**: program memperbaiki bacaan Al-Qur'an
- **Pondok**: asrama tempat tinggal santri

## Tech Stack

### Backend
- **PHP**: 8.3+
- **Framework**: Laravel 13.8
- **Database**: SQLite (development)
- **Dev Tools**: Laravel Pail, Pint (formatter), PHPUnit 12

### Frontend
- **CSS Framework**: Tailwind CSS v4 (Vite-native, bukan PostCSS)
- **JavaScript**: Alpine.js v3 (via CDN)
- **Animations**: AOS (Animate On Scroll)
- **Fonts**: 
  - Google Fonts: Outfit (body), Raleway (headings)
  - Load via `<link>` di layout

### Build Tools
- **Vite**: v8 dengan laravel-vite-plugin
- **Package Manager**: npm
- **Process Manager**: Concurrently (untuk `composer dev`)

## Development Commands

```bash
# Setup fresh installation
composer setup              # Install dependencies + key generate + migrate

# Development (recommended - runs all services)
composer dev               # Starts: Laravel server + queue + Pail + Vite

# Manual services
php artisan serve          # Laravel development server
php artisan queue:work     # Queue worker
php artisan pail           # Real-time log viewer
npm run dev                # Vite dev server

# Code Quality
./vendor/bin/pint          # Format PHP code (Laravel Pint)
php artisan test           # Run PHPUnit tests

# Build
npm run build              # Production build (Vite)
```

## Arsitektur Project

### Routing
**Status saat ini:** Semua route menggunakan **closure-based** di [`routes/web.php`](routes/web.php)

```php
// Contoh pattern yang digunakan
Route::get('/tentang', function () {
    return view('about');
});

Route::get('/admin', function () {
    return view('admin.dashboard');
});
```

**⚠️ Belum ada:** Controllers untuk business logic yang lebih kompleks.

### Views Architecture

#### Public Pages (Component-Based)
**Pattern:** Tidak menggunakan `@extends`, setiap halaman adalah standalone dengan komponen yang di-include.

```blade
{{-- Struktur tipikal halaman publik --}}
<!DOCTYPE html>
<html>
<head>
    {{-- Meta, fonts, Tailwind CSS --}}
</head>
<body>
    <x-navbar />
    
    <x-about.hero-section />
    <x-about.history-section />
    {{-- komponen lainnya --}}
    
    <x-footer />
</body>
</html>
```

**Organisasi Komponen:** Dikelompokkan berdasarkan halaman di [`resources/views/components/`](resources/views/components/)

```
components/
├── about/          # Komponen untuk halaman /tentang
│   ├── hero-section.blade.php
│   ├── history-section.blade.php
│   └── vision-mission.blade.php
├── academics/      # Komponen untuk halaman /program-akademik
│   ├── hero-section.blade.php
│   └── curriculum-overview.blade.php
├── home/           # Komponen untuk homepage
│   ├── hero-section.blade.php
│   ├── programs-section.blade.php
│   └── cta-section.blade.php
├── navbar.blade.php
└── footer.blade.php
```

#### Admin Panel (Layout-Based)
**Pattern:** Menggunakan `@extends` dengan layout parent di [`resources/views/admin/layouts/app.blade.php`](resources/views/admin/layouts/app.blade.php)

```blade
{{-- Admin page structure --}}
@extends('admin.layouts.app')

@section('content')
    <div class="mb-8">
        <h2>Dashboard</h2>
    </div>
    {{-- konten admin --}}
@endsection
```

### Models
**Laravel 13 Pattern:** Gunakan PHP 8 attributes, bukan array properties

```php
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

class Santri extends Model
{
    #[Fillable]
    public string $nama_lengkap;
    
    #[Fillable]
    public string $nis;
    
    #[Hidden]
    public string $password;
}
```

**⚠️ Status:** Hanya [`app/Models/User.php`](app/Models/User.php) yang ada. Domain models (Pendaftaran, Santri, Guru, Program) belum dibuat.

## Design System: Neobrutalist

### Core Pattern
Setiap card/button/component harus mengikuti pola ini:

```html
<div class="border-2 border-[#262626] shadow-[4px_4px_0px_#262626] bg-white">
    <!-- content -->
</div>
```

**Wajib:**
- `border-2 border-[#262626]` — border hitam tebal
- `shadow-[4px_4px_0px_#262626]` — drop shadow tajam (bukan soft shadow)
- Background terang (`bg-white`, `bg-[#f5f5dc]`, atau warna primary)

### Color Palette
Defined di [`resources/css/app.css`](resources/css/app.css):

```css
@theme {
  --color-primary: #1a5c2e;        /* Islamic green - warna utama */
  --color-primary-dark: #0f3d1f;   /* Hover state */
  --color-secondary: #f5f5dc;      /* Beige - background alternatif */
  --color-accent: #ffa726;         /* Orange - aksen CTA */
}
```

**Public Site:**
- Primary: Islamic green (#1a5c2e) untuk header, buttons, sections
- Secondary: Beige (#f5f5dc) untuk background cards
- Accent: Orange (#ffa726) untuk CTA buttons

**Admin Panel:**
- Sidebar: Indigo (#1e1b4b)
- Accent: Orange (#ff8d4d)
- Cards: White dengan neobrutalist border

### Typography
```css
/* Headings */
font-family: 'Raleway', sans-serif;
font-weight: 700-800;

/* Body */
font-family: 'Outfit', sans-serif;
font-weight: 400-600;
```

### Custom Utilities
Defined di [`resources/css/app.css`](resources/css/app.css):

```css
.btn-press {
  /* Button press animation - translate shadow on active */
}

.card-hover {
  /* Card hover effect - shadow grows */
}

.float-anim {
  /* Floating animation for images */
}

.badge-pulse {
  /* Pulsing badge animation */
}
```

### Animation Pattern
Gunakan AOS pada setiap section:

```html
<section data-aos="fade-up" data-aos-duration="800">
    <!-- content -->
</section>
```

## Status Project & Roadmap

### ✅ Sudah Ada
1. **Public Website** — 7 halaman dengan konten lengkap:
   - Homepage ([`/`](resources/views/welcome.blade.php))
   - Tentang Kami ([`/tentang`](resources/views/about.blade.php))
   - Program Akademik ([`/program-akademik`](resources/views/academics.blade.php))
   - Kehidupan Santri ([`/kehidupan-santri`](resources/views/student-life.blade.php))
   - Pendaftaran ([`/daftar`](resources/views/admission.blade.php))
   - Galeri ([`/galeri`](resources/views/gallery.blade.php))
   - Kontak ([`/kontak`](resources/views/contact.blade.php))

2. **Admin Panel UI** — Dashboard dengan mock data:
   - Dashboard ([`/admin`](resources/views/admin/dashboard.blade.php))
   - Data santri, guru, pendaftaran (hardcoded array)

3. **Design System** — Neobrutalist theme dengan Tailwind v4

4. **Build Setup** — Vite 8 + Laravel Vite Plugin

### ⚠️ Belum Ada (Priority Order)

#### 1. Authentication & Authorization
```php
// ⚠️ CRITICAL: Admin routes tidak dilindungi
Route::get('/admin', function () { ... });  // Anyone can access!

// Yang perlu dibuat:
Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Admin routes here
});
```

**Todo:**
- Setup Laravel Breeze atau Fortify
- Buat middleware auth untuk `/admin/*`
- Seed user admin default

#### 2. Database Schema & Models
```php
// Domain models yang perlu dibuat:

// Model: Program
Schema::create('programs', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->text('deskripsi');
    $table->integer('durasi_tahun');
    $table->decimal('biaya_bulanan', 10, 2);
    $table->timestamps();
});

// Model: Pendaftaran
Schema::create('pendaftarans', function (Blueprint $table) {
    $table->id();
    $table->string('nama_lengkap');
    $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
    $table->string('tempat_lahir');
    $table->date('tanggal_lahir');
    $table->text('alamat');
    $table->string('asal_sekolah');
    $table->foreignId('program_id')->constrained();
    $table->string('nama_wali');
    $table->string('kontak_wali');
    $table->enum('status', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
    $table->timestamps();
});

// Model: Santri
Schema::create('santris', function (Blueprint $table) {
    $table->id();
    $table->string('nama_lengkap');
    $table->string('nis')->unique();
    $table->string('foto')->nullable();
    $table->foreignId('program_id')->constrained();
    $table->year('tahun_masuk');
    $table->boolean('status_aktif')->default(true);
    $table->timestamps();
});

// Model: Guru
Schema::create('gurus', function (Blueprint $table) {
    $table->id();
    $table->string('nama_lengkap');
    $table->string('foto')->nullable();
    $table->enum('spesialisasi', ['tahfizh', 'tahsin', 'umum']);
    $table->boolean('status_aktif')->default(true);
    $table->timestamps();
});
```

#### 3. Controllers
Refactor closure-based routes ke controllers:

```
app/Http/Controllers/
├── Admin/
│   ├── DashboardController.php
│   ├── PendaftaranController.php
│   ├── SantriController.php
│   └── GuruController.php
└── PendaftaranController.php  # Public form handler
```

#### 4. Form `/daftar` Integration
**Saat ini:** Form HTML di [`resources/views/admission.blade.php`](resources/views/admission.blade.php) belum handle submission

**Yang perlu:**
```php
// Route untuk handle form
Route::post('/daftar', [PendaftaranController::class, 'store']);

// Controller method
public function store(Request $request)
{
    $validated = $request->validate([
        'nama_lengkap' => 'required|string|max:255',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        // ...
    ]);
    
    Pendaftaran::create($validated);
    
    return redirect('/daftar')->with('success', 'Pendaftaran berhasil dikirim!');
}
```

#### 5. File Upload
Admin panel butuh upload foto untuk:
- Foto santri
- Foto guru
- Galeri kegiatan

**Setup:**
```bash
php artisan storage:link
```

Gunakan `Storage::disk('public')->put()` untuk upload.

## Konvensi Kode

### PHP Naming Conventions

```php
// Models: Singular, PascalCase
class Pendaftaran extends Model { }
class Santri extends Model { }

// Controllers: PascalCase + Controller suffix
class PendaftaranController extends Controller { }

// Namespace admin controllers
namespace App\Http\Controllers\Admin;
class DashboardController extends Controller { }

// Tables: Plural, snake_case
Schema::create('pendaftarans', function (Blueprint $table) { });
Schema::create('santris', function (Blueprint $table) { });

// Columns: snake_case, Bahasa Indonesia untuk domain-specific
$table->string('nama_lengkap');
$table->date('tanggal_lahir');
$table->string('jenis_kelamin');

// Methods: camelCase, English
public function store(Request $request) { }
public function getPendingRegistrations() { }
```

### Blade Naming Conventions

```
// Components: kebab-case
hero-section.blade.php
programs-section.blade.php
cta-section.blade.php

// Organized by page
components/about/hero-section.blade.php
components/home/programs-section.blade.php

// Usage in Blade
<x-about.hero-section />
<x-home.programs-section />
```

### Bahasa / Language

**Code (classes, methods, variables):** English
```php
public function getPendingRegistrations() {
    $applications = Pendaftaran::where('status', 'menunggu')->get();
}
```

**User-facing content (labels, messages, buttons):** Bahasa Indonesia
```php
return redirect('/daftar')->with('success', 'Pendaftaran berhasil dikirim!');
```

```blade
<button>Daftar Sekarang</button>
<label>Nama Lengkap</label>
```

**Database columns:** Bahasa Indonesia (domain-specific)
```php
$table->string('nama_lengkap');  // ✅ Domain terminology
$table->date('tanggal_lahir');   // ✅ Clear for Indonesian devs
```

**Comments & Documentation:** English atau Bahasa Indonesia, konsisten per file

## File Kritis

### Styling
- [`resources/css/app.css`](resources/css/app.css) — Tailwind v4 @theme, color variables, custom utilities

### Routing
- [`routes/web.php`](routes/web.php) — Semua routing (public + admin)

### Layouts
- [`resources/views/admin/layouts/app.blade.php`](resources/views/admin/layouts/app.blade.php) — Admin panel layout dengan sidebar

### Config
- [`vite.config.js`](vite.config.js) — Vite build configuration
- [`tailwind.config.js`](tailwind.config.js) — Tailwind utilities extension (minimal, most config in app.css)
- [`composer.json`](composer.json) — PHP dependencies + custom scripts

### Public Assets
- [`public/images/`](public/images/) — Semua gambar (hero, gallery, icons)

## Security Notes

### ⚠️ CRITICAL ISSUES

1. **Admin Panel Tidak Dilindungi**
   ```php
   // PROBLEM: Anyone can access admin routes
   Route::get('/admin', function () { ... });
   
   // SOLUTION: Add auth middleware
   Route::middleware(['auth'])->group(function () {
       Route::get('/admin', [DashboardController::class, 'index']);
   });
   ```

2. **Mock Data di Admin**
   - Dashboard stats: hardcoded numbers
   - Tabel santri/guru: array di view
   - **Jangan deploy ke production tanpa database integration**

3. **Form `/daftar` Belum Validated**
   - Perlu Laravel validation rules
   - CSRF protection sudah ada (`@csrf`), pastikan tetap ada
   - Sanitize input sebelum simpan ke database

## Testing

### Current State
- PHPUnit 12 sudah ter-setup
- **Belum ada tests ditulis**

### Testing Strategy (untuk nanti)
```php
// Feature test example
public function test_pendaftaran_form_submission()
{
    $response = $this->post('/daftar', [
        'nama_lengkap' => 'Ahmad Zaki',
        'jenis_kelamin' => 'Laki-laki',
        // ...
    ]);
    
    $response->assertRedirect('/daftar');
    $this->assertDatabaseHas('pendaftarans', [
        'nama_lengkap' => 'Ahmad Zaki',
    ]);
}
```

## Next Steps: Dari Prototype ke Production

### Phase 1: Security & Foundation (CRITICAL)
1. ✅ Setup authentication (Laravel Breeze recommended)
2. ✅ Protect `/admin/*` routes dengan middleware `auth`
3. ✅ Create admin user seeder
4. ✅ Setup proper session config untuk production

### Phase 2: Database Integration
1. ✅ Create migrations untuk: `programs`, `pendaftarans`, `santris`, `gurus`
2. ✅ Create models dengan Laravel 13 attributes
3. ✅ Seed database dengan data program pesantren
4. ✅ Replace hardcoded arrays di admin views dengan Eloquent queries

### Phase 3: Admin Panel Functionality
1. ✅ Create controllers untuk CRUD operations
2. ✅ Implement form validation
3. ✅ Setup file upload untuk foto
4. ✅ Build admin UI untuk manage pendaftaran (approve/reject)

### Phase 4: Public Form Integration
1. ✅ Connect `/daftar` form ke database
2. ✅ Add success/error flash messages
3. ✅ Email notification untuk wali santri (opsional)

### Phase 5: Production Readiness
1. ✅ Write feature tests untuk critical paths
2. ✅ Setup proper error handling
3. ✅ Configure production database (MySQL/PostgreSQL)
4. ✅ Setup queue worker untuk background jobs
5. ✅ Add monitoring & logging

---

## Quick Reference

```bash
# Start everything
composer dev

# Format code before commit
./vendor/bin/pint

# Run tests
php artisan test

# Clear cache
php artisan optimize:clear
```

**Design Checklist untuk Setiap Component:**
- ✅ `border-2 border-[#262626]`
- ✅ `shadow-[4px_4px_0px_#262626]`
- ✅ `data-aos="fade-up"`
- ✅ Gunakan `--color-primary` dari app.css
- ✅ Font: Raleway untuk heading, Outfit untuk body
