---
name: seo-checklist
description: SEO checklist for this Laravel school website. Covers meta tags, Open Graph for WhatsApp sharing, schema.org for educational organizations, and accessibility basics.
---

## Required Meta Tags (per page)
```blade
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} - Baitul Qur'an</title>
    <meta name="description" content="{{ $metaDescription }}">
    {{-- max 160 chars --}}
</head>
```

## Open Graph (for WhatsApp & Facebook sharing)
Essential for school websites — parents share via WhatsApp:
```blade
<meta property="og:title" content="{{ $pageTitle }} - Baitul Qur'an">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
{{-- recommended: 1200x630px --}}
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="id_ID">
```

## Schema.org for Educational Organization
Add to the main layout `<head>`:
```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "EducationalOrganization",
  "name": "Baitul Qur'an",
  "url": "{{ config('app.url') }}",
  "description": "Deskripsi sekolah...",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Kota",
    "addressRegion": "Provinsi",
    "addressCountry": "ID"
  },
  "telephone": "+62...",
  "email": "info@baitulquran.id"
}
</script>
```

## Heading Hierarchy (per page)
- Exactly **one `<h1>`** per page (usually in the hero section)
- Section titles use `<h2>`
- Sub-items within sections use `<h3>`
- Never skip levels (h1 → h3 without h2)

## Images
```blade
{{-- Always include alt --}}
<img src="{{ asset('images/school.jpg') }}" 
     alt="Gedung utama Pesantren Baitul Qur'an">

{{-- Decorative images: empty alt --}}
<img src="{{ asset('images/decoration.svg') }}" alt="">

{{-- Lazy load images below the fold --}}
<img src="..." alt="..." loading="lazy">
```

## Internal Links
```blade
{{-- Good: descriptive anchor text --}}
<a href="{{ route('admissions') }}">Daftar Sekarang</a>

{{-- Bad: avoid these --}}
<a href="{{ route('admissions') }}">Klik di sini</a>
<a href="{{ route('admissions') }}">Baca selengkapnya</a>
```

## Language & Accessibility
```blade
{{-- Set language on html tag --}}
<html lang="id">

{{-- Form labels must be associated --}}
<label for="nama">Nama Lengkap</label>
<input type="text" id="nama" name="nama">

{{-- Buttons need descriptive text --}}
<button type="submit">Kirim Pesan</button>
{{-- not just an icon without text --}}
```

## Sitemap & Robots
- Add `public/robots.txt` — allow all crawlers
- Generate sitemap with `spatie/laravel-sitemap` package
- Submit sitemap to Google Search Console

## Performance (affects SEO ranking)
- Compress images before upload (use WebP format)
- Use `loading="lazy"` for below-fold images
- Minify CSS/JS with `npm run build`
