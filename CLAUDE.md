# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## PrestaShop Module Generator

This is a Laravel + React application that generates PrestaShop modules. It provides a web interface to configure and generate complete PrestaShop modules with different features (configuration, entities, hooks, product features, etc.).

## Development Commands

### Frontend (React/TypeScript)
- `npm run dev` - Start Vite development server
- `npm run build` - Build production assets
- `npm run build:ssr` - Build with SSR support
- `npm run lint` - Run ESLint with auto-fix
- `npm run format` - Format code with Prettier
- `npm run format:check` - Check code formatting
- `npm run types` - TypeScript type checking

### Backend (Laravel/PHP)
- `php artisan serve` - Start development server
- `composer dev` - Start full development stack (server, queue, logs, vite)
- `composer test` - Run PHP tests
- `vendor/bin/pint` - Format PHP code (Laravel Pint)

### Testing
- Uses **Pest** for PHP testing (not PHPUnit)
- Run tests with `php artisan test` or `composer test`

## Architecture Overview

### Core Module Generation System
- **Query** (`app/Prestashop/Query/Query.php`): Defines module configuration and parameters
- **Builder** (`app/Prestashop/Builder/Builder.php`): Orchestrates module generation using stubs
- **Scaffold** (`app/Prestashop/Scaffold.php`): Version-specific scaffolding system for different PrestaShop versions
- **Stub** (`app/Prestashop/Stub.php`): Template replacement system using Laravel Stub package

### PrestaShop Version Support
- Currently supports PrestaShop 1.7.7.8-9
- Version-specific scaffolds in `app/Prestashop/Scaffold/V1778_9/`
- Stub templates in `prestashop-stubs/1.7.7.8_9/`

### Frontend Architecture
- **React 19** with **Inertia.js** for SPA-like experience
- **TypeScript** throughout
- **Tailwind CSS 4.0** for styling
- **Radix UI** components with custom UI layer
- **Zustand** for state management
- **React Hook Form** with Zod validation
- **Shadcn/ui** component patterns

### Key Frontend Components
- `resources/js/components/module-form/` - Main module configuration form
- `resources/js/store/module-config-store.ts` - Zustand store for form state
- `resources/js/components/module-form/schema.ts` - Zod validation schemas

### Generated Module Structure
Generated modules follow PrestaShop conventions:
- Main module file (`{modulename}.php`)
- `src/` - PHP classes (Commands, Handlers, Controllers, etc.)
- `config/` - Symfony service configuration
- `views/` - Twig templates and assets
- Database entities and repositories
- CQRS pattern implementation

### Module Generation Flow
1. User configures module via React form
2. Configuration sent to `PrestashopModuleRequest`
3. `Prestashop` class handles generation using `Query` and `Builder`
4. `Builder` uses version-specific scaffold to generate files from stubs
5. Module files created in `storage/modules/{modulename}/`
6. Module packaged as ZIP for download

## Project Structure Notes
- Uses Laravel 12 with Inertia.js
- SQLite database for simplicity
- Generated modules stored in `storage/modules/`
- Stub templates in `prestashop-stubs/`
- Example generated modules in `storage/modules/` for reference