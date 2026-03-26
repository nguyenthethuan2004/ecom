---
name: laravel-crud-module
description: >-
  Generate a complete Laravel CRUD module with Model, Migration, Controller,
  Form Request, Service, Blade views, and Routes following the ecommerce project
  conventions. Use when the user asks to create a new module, add a new entity,
  build CRUD for a resource, or scaffold a new feature in the Laravel ecommerce
  project.
---

# Laravel CRUD Module Generator

## Quick Start

When asked to create a new module (e.g. "tạo module Product", "thêm entity Supplier"):

1. Determine the resource name (singular PascalCase, e.g. `Product`)
2. Determine if it needs Admin CRUD, Shop (public) views, or both
3. Generate all files following the structure below

## File Generation Order

Generate files in this exact order:

1. **Migration** - `database/migrations/{timestamp}_create_{table}_table.php`
2. **Model** - `app/Models/{Name}.php`
3. **Form Request** - `app/Http/Requests/Admin/{Name}Request.php`
4. **Service** (if business logic needed) - `app/Services/{Name}Service.php`
5. **Admin Controller** - `app/Http/Controllers/Admin/{Name}Controller.php`
6. **Shop Controller** (if public-facing) - `app/Http/Controllers/{Name}Controller.php`
7. **Admin Blade Views** - `resources/views/admin/{names}/index.blade.php`, `create.blade.php`, `edit.blade.php`
8. **Shop Blade Views** (if public) - `resources/views/shop/{names}/index.blade.php`, `show.blade.php`
9. **Routes** - Add to `routes/web.php` or `routes/admin.php`

## Migration Template

```php
Schema::create('{table_name}', function (Blueprint $table) {
    $table->id();
    // columns here
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
```

Key rules:
- Use `snake_case` for column names
- Always include `is_active` for entities that can be toggled
- Use `foreignId('related_id')->constrained()->cascadeOnDelete()` for FK
- Use `string` for short text, `text` for long text, `decimal(12,2)` for money
- Add indexes on frequently queried columns

## Model Template

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class {Name} extends Model
{
    use HasFactory;

    protected $fillable = [
        // mass-assignable fields
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    // Relationships
    public function relatedModel()
    {
        return $this->belongsTo(RelatedModel::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
```

Key rules:
- Always use `$fillable` (never `$guarded = []`)
- Cast booleans, decimals, dates, and JSON fields
- Add `scopeActive` for entities with `is_active`
- Define all relationships explicitly
- Add slug generation in `boot()` if entity has `slug` column:

```php
protected static function boot()
{
    parent::boot();
    static::creating(function ($model) {
        $model->slug = Str::slug($model->name);
    });
}
```

## Form Request Template

```php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class {Name}Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ];

        if ($this->isMethod('PUT')) {
            // Adjust rules for update (e.g. unique ignore current)
        }

        return $rules;
    }
}
```

## Admin Controller Template

```php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Name};
use App\Http\Requests\Admin\{Name}Request;

class {Name}Controller extends Controller
{
    public function index()
    {
        ${names} = {Name}::latest()->paginate(15);
        return view('admin.{names}.index', compact('{names}'));
    }

    public function create()
    {
        return view('admin.{names}.create');
    }

    public function store({Name}Request $request)
    {
        {Name}::create($request->validated());
        return redirect()->route('admin.{names}.index')
            ->with('success', '{Name} created successfully.');
    }

    public function edit({Name} ${name})
    {
        return view('admin.{names}.edit', compact('{name}'));
    }

    public function update({Name}Request $request, {Name} ${name})
    {
        ${name}->update($request->validated());
        return redirect()->route('admin.{names}.index')
            ->with('success', '{Name} updated successfully.');
    }

    public function destroy({Name} ${name})
    {
        ${name}->delete();
        return redirect()->route('admin.{names}.index')
            ->with('success', '{Name} deleted successfully.');
    }
}
```

## Route Registration

**Admin routes** (in `routes/admin.php` or `routes/web.php` with admin prefix):
```php
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('{names}', Admin\{Name}Controller::class);
});
```

**Shop routes** (in `routes/web.php`):
```php
Route::get('/danh-muc/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/san-pham/{slug}', [ProductController::class, 'show'])->name('product.show');
```

Use Vietnamese-friendly slugs for SEO on shop routes.

## Admin Blade Views

All admin views extend `layouts.admin` and use these conventions:

- **index**: Table with pagination, search, bulk actions
- **create/edit**: Form with validation error display
- Use `@csrf` and `@method('PUT')` for forms
- Use Tailwind CSS classes
- Use `<x-admin-layout>` component if available

See [views-reference.md](views-reference.md) for full Blade templates.

## Naming Conventions Summary

| Item | Convention | Example |
|------|-----------|---------|
| Model | Singular PascalCase | `Product`, `OrderItem` |
| Migration table | Plural snake_case | `products`, `order_items` |
| Controller | Singular PascalCase + Controller | `ProductController` |
| Form Request | Singular PascalCase + Request | `ProductRequest` |
| Service | Singular PascalCase + Service | `ProductService` |
| View folder | Plural kebab-case | `admin/products/`, `shop/products/` |
| Route name | Plural dot-notation | `admin.products.index` |
| Variable (single) | Singular camelCase | `$product` |
| Variable (collection) | Plural camelCase | `$products` |
