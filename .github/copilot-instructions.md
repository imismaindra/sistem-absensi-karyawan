# Sistem Absensi Karyawan - AI Agent Instructions

## Project Overview
A Laravel 12 + Inertia.js + React 19 + TypeScript attendance management system for employees (`karyawan` in Indonesian). The architecture separates backend API logic from frontend rendering through Inertia's SSR capabilities.

## Architecture & Data Flow

### Backend (Laravel/PHP)
- **Models**: `User` (authentication), `Karyawan` (employee records), `Role` (role-based access)
- **Key relation**: One `User` → One `Karyawan` (1:1 via `user_id` UUID foreign key)
- **Controllers**: `KaryawanController` handles CRUD via JSON responses; extend `Controller` base class
- **Routes**: Define in `routes/web.php` using Inertia::render() for page navigation OR return JSON for API calls
- **Database**: UUID primary keys (non-incrementing strings), migrations in `database/migrations/`

### Frontend (React/TypeScript)
- **Entry point**: `resources/js/app.tsx` - initializes Inertia app with dynamic page resolution
- **Pages**: Located in `resources/js/pages/` - auto-resolved by glob pattern
- **SSR**: `resources/js/ssr.tsx` enables server-side rendering via `npm run build:ssr`
- **Styling**: Tailwind CSS v4 with vite plugin; use `@tailwindcss/vite` for builds
- **UI components**: CVA (class-variance-authority) + clsx for variant-based styling

## Key Conventions

### PHP/Laravel
- **UUID handling**: All models use `$incrementing = false` and `$keyType = 'string'` for UUID primary keys
- **Fillable attributes**: Always define `protected $fillable` array in models - used for mass assignment in create/update
- **Request validation**: Validate in controller using `$request->only()` pattern before model operations
- **Migration naming**: Timestamp prefix + feature name (e.g., `2026_01_28_142254_karyawan.php`)

### TypeScript/React
- **JSX: automatic** - configured in vite.config.ts; no React import needed for TSX syntax
- **Path resolution**: No baseUrl aliases configured; use relative imports
- **React Compiler**: Enabled via babel-plugin-react-compiler for automatic memoization
- **Script format**: `type: "module"` in package.json - ES modules only

### Code Quality
- **Linting**: `php artisan pint` (Laravel code style), `eslint` with prettier for JavaScript
- **Testing**: Pest 4.3+ for PHP, typical structure in `tests/` directory
- **Type checking**: Run `npm run types` to verify TypeScript - no emitter, finds errors only

## Development Workflows

### Initial Setup
```bash
npm run setup  # installs deps, generates key, runs migrations, builds assets
```

### Local Development
```bash
npm run dev  # concurrent: Laravel serve + queue listener + Vite dev server
npm run dev:ssr  # includes SSR watcher + pail logs
```

### Building & Testing
```bash
npm run build     # Vite production build
npm run test      # Clear config, lint check (pint), run tests
npm run types     # TypeScript validation
npm run lint      # Auto-fix code style (pint + eslint)
```

## Critical Integration Points

1. **Inertia SSR**: If using server-side rendering, run `npm run dev:ssr` and configure Laravel to call the Node.js SSR server
2. **Wayfinder**: Form variant generation enabled in vite.config.ts - generates form helpers from Laravel
3. **Migration ordering**: Roles → Role_User → Karyawan → Kehadiran (attendance) migration depends on Karyawan
4. **UUID cascading**: Karyawan.user_id has `cascadeOnDelete()` - deleting User deletes Karyawan

## File Structure Reference
- Controllers: `app/Http/Controllers/` - return Inertia views or JSON
- Models: `app/Models/` - define relationships and fillable attributes
- Migrations: `database/migrations/` - use UUID for consistency
- Frontend pages: `resources/js/pages/` - auto-discovered by glob
- Styles: `resources/css/app.css` imported in app.tsx, processed by Tailwind vite plugin

## Notes for AI Agents
- **Kehadiran migration**: Empty stub - implement attendance table schema and model as needed
- **API pattern**: KaryawanController uses JSON responses; maintain consistency for other resources
- **Role system**: Set up but not yet integrated into controllers - plan authorization middleware when extending
- **UUID generation**: Laravel handles automatically; don't manually create - use Model::create()
