# Copilot Instructions for Devesia

This is a **Laravel 12 admin panel** built with **Filament 5**, **Livewire 4**, and **Tailwind CSS 4**. Refer to [GEMINI.md](../GEMINI.md) for comprehensive development guidelines.

## Project Setup

- **Framework**: Laravel 12 (streamlined structure: `bootstrap/app.php`, no `Kernel.php`)
- **Admin UI**: Filament 5 (auto-discovers resources/pages/widgets in `app/Filament/`)
- **PHP**: 8.4.17 | **Database**: MySQL
- **Environment**: Laravel Herd (auto-serves at `https://devesia.test`)
- **Testing**: Pest 4 (browser testing available in `tests/Browser/`)

## Critical Workflows

### Development
- **Start server**: `composer run dev` (runs artisan serve, queue listener, pail logs, vite dev)
- **Run tests**: `php artisan test --compact` or `--filter=testName`
- **Format code**: `vendor/bin/pint --dirty` (required before finalizing changes)
- **Build frontend**: `npm run dev` (watch) or `npm run build` (production)

### Common Issues
- Frontend changes not appearing? User may need `npm run build`, `npm run dev`, or `composer run dev`
- Vite manifest error? User should run `npm run build` or `npm run dev`

## Architecture & Patterns

### Filament Admin Panel
- Located at `/admin` with authentication required
- **Resources** auto-discovered from `app/Filament/Resources/`
- **Pages** auto-discovered from `app/Filament/Pages/`
- **Widgets** auto-discovered from `app/Filament/Widgets/`
- Primary color: Amber (`Color::Amber`)

### Database & Eloquent
- Use **Eloquent relationships** with explicit return types (prefer over raw queries)
- Use **eager loading** to prevent N+1 queries (e.g., `latest()->limit(10)`)
- Use `Model::query()` instead of `DB::`
- Create **factories and seeders** for new models
- Use **casts()** method for model casts (not `$casts` property)

### Validation & Forms
- Create **Form Request classes** for all validation (not inline in controllers)
- Check sibling Form Requests for array vs string-based validation convention
- Always include custom error messages

### Testing
- Write **Pest tests** in `tests/Feature/` or `tests/Unit/` (use `php artisan make:test`)
- Prefer **Pest browser tests** for UI testing (`tests/Browser/`)
- Use **factories** with `RefreshDatabase` for test data
- Test happy paths, failure paths, and edge cases
- Use datasets for repeated test data (especially validation tests)

## Code Conventions

### PHP Style
- Use **constructor property promotion** (`public function __construct(public GitHub $github) {}`)
- Always use **explicit return types** on methods
- Use **curly braces** even for single-line control structures
- Use **PHPDoc blocks** for documentation (avoid inline comments unless complex)
- Enum keys: TitleCase (e.g., `FavoritePerson`, `Monthly`)

### Laravel 12 Specifics
- Middleware configured in `bootstrap/app.php` (not `Kernel.php`)
- Service providers in `bootstrap/providers.php`
- Console commands in `app/Console/Commands/` auto-register

### Frontend (Livewire/Blade/Tailwind)
- Use **Livewire 4** for interactive components with server-side state
- Single root element required per Livewire component
- Use `wire:key` in loops, `wire:loading`/`wire:dirty` for UX
- **Tailwind v4**: No deprecated utilities, use `@import "tailwindcss"` (not `@tailwind` directives)
- Dark mode support: Use `dark:` classes if existing components use them
- Spacing: Use `gap` utilities in flex containers (not margins)

## Key Tools & References

### Artisan Commands
- `php artisan make:model` → creates model, migration, factory, seeder options
- `php artisan make:livewire [Posts\CreatePost]` → creates Livewire component
- Use `list-artisan-commands` to verify available command options
- Always pass `--no-interaction` to commands in scripts

### Configuration
- Use environment variables **only in config files** (never `env()` directly in code)
- Access config via `config('app.name')`, not `env('APP_NAME')`

### URLs
- Use named routes with `route()` function
- Use `get-absolute-url` tool to generate correct URLs (accounts for Herd domain/scheme)

## Important Notes

- Do NOT create documentation files unless explicitly requested
- Do NOT change dependencies without approval
- Do NOT create new base directories without approval
- Do NOT remove test files without approval (they're core to the application)
- Check sibling files for existing patterns before creating new code
- Reuse existing Filament resources/pages/widgets—don't create duplicates
