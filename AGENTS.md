# AGENTS.md

This file contains guidelines for agentic coding assistants working in this CodeIgniter 4 + Inertia + React application.

## Conventions
- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts
- Do not create verification scripts or tinker when tests cover that functionality and prove it works. Unit and feature tests are more important.

## Application Structure & Architecture
- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling
- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `npm run build`, `npm run dev`, or `composer run dev`. Ask them.

## Replies
- Be concise in your explanations - focus on what's important rather than explaining obvious details.

## Documentation Files
- You must only create documentation files if explicitly requested by the user.

## Build Commands

### Frontend (React + TypeScript + Vite)

- `npm run build` - Build production assets
- `npm run dev` - Start development server with hot reload
- `npm run lint` - Run ESLint with auto-fix
- `npm run format` - Format code with Prettier
- `npm run format:check` - Check code formatting
- `npm run types` - Run TypeScript type checking without emitting files

### Backend (PHP + CodeIgniter)

- `composer test` - Run all PHPUnit tests
- `composer dev` - Start both PHP server (`php spark serve`) and Vite dev server concurrently

### Running Single Tests

- `./vendor/bin/phpunit tests/unit/HealthTest.php` - Run specific test file
- `./vendor/bin/phpunit --filter testBaseUrlHasBeenSet` - Run specific test method
- `./vendor/bin/phpunit tests/database/` - Run all tests in a directory

## Code Style Guidelines

### Import Organization

- Use the `@/*` path alias for all imports from `resources/js/*`
- Group imports: external libraries first, then internal modules, then components
- Imports are automatically organized by `prettier-plugin-organize-imports`

```typescript
import { Head } from '@inertiajs/react';
import { cn } from '@/lib/utils';
import AppLayout from '@/layouts/app-layout';
```

### TypeScript Configuration

- Strict mode enabled (`strict: true`)
- Use `@/*` path alias configured to map to `./resources/js/*`
- JSX set to `react-jsx`
- Always define explicit types for function parameters and return values
- Use `interface` for object shapes, `type` for unions/primitives

### React Components

- Use functional components with hooks
- Destructure props inline in function signature
- Use `cn()` utility for conditional class names (combines clsx + tailwind-merge)

```typescript
export default function InputError({
    message,
    className = '',
    ...props
}: HTMLAttributes<HTMLParagraphElement> & { message?: string }) {
    return message ? (
        <p {...props} className={cn('text-sm text-red-600', className)}>
            {message}
        </p>
    ) : null;
}
```

### Naming Conventions

- **Components**: PascalCase (e.g., `AppHeader.tsx`, `InputError.tsx`)
- **Hooks**: camelCase with `use` prefix (e.g., `useMobile.tsx`, `useTwoFactorAuth.ts`)
- **Utilities**: camelCase (e.g., `cn()`, `isSameUrl()`)
- **Pages**: lowercase with dashes (e.g., `two-factor-challenge.tsx`, `forgot-password.tsx`)
- **Types**: PascalCase interfaces (e.g., `User`, `BreadcrumbItem`)

### Error Handling

- Use conditional rendering for error messages
- Wrap errors in `AlertError` component for multiple errors
- Use `InputError` component for form validation errors
- Return `null` when no error to render

```typescript
export default function InputError({ message, className = '' }) {
    return message ? <p className={cn('text-sm text-red-600', className)}>{message}</p> : null;
}
```

### Styling

- Tailwind CSS v4 with CSS variables for theming
- Use `cn()` utility for merging Tailwind classes
- Dark mode support via `dark:` prefix
- Shadcn/ui component library - use existing UI components from `@/components/ui`
- Follow the "new-york" style variant
- Components use CVA (class-variance-authority) for variant-based styling

### Inertia.js Patterns

- Pages use Inertia for routing
- All pages use layout components (e.g., `AppLayout`, `AuthLayout`)
- Breadcrumbs passed as props to layouts
- Use `<Head title="" />` from `@inertiajs/react` for page titles
- Pages resolved via `resolvePageComponent` in `app.tsx`

### PHP CodeIgniter Patterns

- PSR-4 autoloading: `App\` namespace maps to `app/`
- Tests extend `CodeIgniter\Test\CIUnitTestCase`
- Database tests use `DatabaseTestTrait` trait
- Test method names: `testMethodName()` - descriptive of what is being tested
- Use `@internal` docblock annotation for test classes
- Database tests configure `$seed` property for seeding
- Use `$this->assertCount()`, `$this->assertTrue()`, `$this->assertNull()`, etc. for assertions

### File Structure

- `resources/js/pages/` - Inertia page components
- `resources/js/components/` - Reusable components
- `resources/js/components/ui/` - Shadcn UI components
- `resources/js/layouts/` - Layout components
- `resources/js/hooks/` - Custom React hooks
- `resources/js/lib/` - Utility functions
- `resources/js/types/` - TypeScript type definitions
- `tests/unit/` - PHPUnit unit tests
- `tests/database/` - PHPUnit database tests
- `tests/_support/` - Test support classes, seeders, migrations

### Testing (PHP)

- Test files in `tests/` directory
- Use `vendor/bin/phpunit` to run tests
- Database tests require database configuration in `.env` or `app/Config/Database.php`
- Use `@internal` annotation for test classes
- Method names must start with `test`
- Database tests use `DatabaseTestTrait` and `$seed` property
- Set `$migrate = false` in database tests if not using migrations

### Development Server

- Use `composer dev` to start both PHP and Vite servers together
- Vite runs on default port (usually 5173)
- PHP spark serve runs on port 8080 by default
- Concurrent process management via `concurrently` package

## Commit Message Format

The agent generates commit messages following the [Conventional Commits](https://www.conventionalcommits.org/) specification:

```
<type>(<scope>): <subject>

<body>

<footer>
```

### Commit Types

| Type       | Description                     |
| ---------- | ------------------------------- |
| `feat`     | New feature                     |
| `fix`      | Bug fix                         |
| `docs`     | Documentation changes           |
| `style`    | Code style changes (formatting) |
| `refactor` | Code refactoring                |
| `perf`     | Performance improvements        |
| `test`     | Adding or updating tests        |
| `build`    | Build system changes            |
| `ci`       | CI configuration changes        |
| `chore`    | Other changes                   |

### Example Output

```
feat(auth): add OAuth2 authentication support

- Implement OAuth2 flow with Google and GitHub providers
- Add token refresh mechanism
- Create user session management
- Update authentication middleware to support OAuth tokens

This enables users to sign in using their existing social accounts,
improving user experience and reducing friction in the signup process.

Closes #234
```
