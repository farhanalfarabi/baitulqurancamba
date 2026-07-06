---
name: blade-snippets
description: Reusable Blade component patterns from this project. Use when creating new sections or components to match the existing structure and style.
---

## Page Layout Structure
Each page file (`about.blade.php`, `contact.blade.php`, etc.) follows this pattern:
```blade
<x-layout>
    <x-components.page.hero-section />
    <x-components.page.content-section />
</x-layout>
```

## Hero Section Pattern
Based on existing hero sections in `resources/views/components/*/hero-section.blade.php`:
```blade
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1>{{ $title }}</h1>
            <p>{{ $subtitle }}</p>
        </div>
    </div>
</section>
```

## Component with Props
```blade
@props(['title', 'subtitle' => null, 'items' => []])

<section class="section-name">
    <div class="container">
        <h2>{{ $title }}</h2>
        @if($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
        @foreach($items as $item)
            {{-- item content --}}
        @endforeach
    </div>
</section>
```

## Navbar Pattern
Based on `resources/views/components/navbar.blade.php`:
- Active state: `{{ request()->routeIs('about') ? 'active' : '' }}`
- Links use named routes: `{{ route('about') }}`

## Contact Form Pattern
Based on `resources/views/components/contact/contact-form.blade.php`:
```blade
<form method="POST" action="{{ route('contact.store') }}">
    @csrf
    <div class="form-group">
        <label for="name">Nama</label>
        <input type="text" id="name" name="name" 
               value="{{ old('name') }}" required>
        @error('name')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>
</form>
```

## Footer Pattern
Based on `resources/views/components/footer.blade.php`:
- Uses `{{ route('name') }}` for all internal links
- Social media links open in `target="_blank" rel="noopener noreferrer"`

## Best Practices for This Project
- Always use `{{ }}` (escaped) — never `{!! !!}` unless rendering trusted HTML
- Use `{{ route('name') }}` not hardcoded URLs
- Use `{{ asset('path') }}` for images and static files
- Group components by page in subdirectories under `components/`
