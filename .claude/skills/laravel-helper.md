---
name: laravel-helper
description: Laravel conventions and structure guide for this project. Use when creating new controllers, models, routes, or services to ensure consistency with Laravel best practices.
---

## Routing (`routes/web.php`)
- Use named routes: `Route::get('/about', [PageController::class, 'about'])->name('about')`
- Group related routes with `Route::prefix()` and `Route::name()`
- Keep routes thin — no logic in route closures

## Controllers
- Store in `app/Http/Controllers/`
- One controller per resource or page group (e.g. `PageController` for static pages)
- Methods: `index`, `show`, `create`, `store`, `edit`, `update`, `destroy`
- Return views with data: `return view('about', compact('data'))`
- No business logic in controllers — delegate to Models or Services

## Models (`app/Models/`)
- Filename: PascalCase singular (`User.php`, `Student.php`)
- Define `$fillable` for mass assignment protection
- Use Eloquent relationships (`hasMany`, `belongsTo`, etc.)
- Scopes for reusable queries: `scopeActive($query)`

## Blade Views (`resources/views/`)
- Page views in root: `about.blade.php`, `contact.blade.php`
- Components in `resources/views/components/`
- Sub-components grouped by page: `components/about/hero-section.blade.php`
- Use `@include` for simple partials, anonymous components for reusable UI

## Naming Conventions
| Type | Convention | Example |
|---|---|---|
| Controller | PascalCase + Controller | `PageController` |
| Model | PascalCase singular | `Student` |
| Migration | snake_case with timestamp | `create_students_table` |
| View | kebab-case | `student-life.blade.php` |
| Route name | dot.notation | `admissions.index` |
| CSS class | kebab-case | `hero-section` |

## Common Commands
```bash
php artisan make:controller PageController
php artisan make:model Student -m
php artisan make:migration create_students_table
php artisan migrate
php artisan route:list
```
