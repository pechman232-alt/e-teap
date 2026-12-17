# Safe Invitation Route Update

This update preserves the existing guest-facing URL formats:

- `/?to=Guest%20Name` continues to use `wedding.home` and `WeddingHomeController@index`.
- `/invitation/{code}` continues to use the public `invitation.show` route and `PublicInvitationController@show`.

The only code change in this update is removing a second `/invitation/{code}` route that was mistakenly declared inside the `/admin` + authentication route group. The original public routes and guest link generation were not changed. No guest records, invitation codes, or database migrations were changed.

## Validation

- `php artisan route:list --except-vendor` passed and lists both public invitation routes.
- Blade view cache could not be validated in this environment because PHP's DOM extension (`DOMDocument`) is unavailable.

## Important

Keep your production `.env` file and database unchanged. This ZIP intentionally excludes `.env`, `vendor/`, and `node_modules/`. After extracting, use your existing `.env`; run `composer install` and `npm install` only if dependencies are not already present.
