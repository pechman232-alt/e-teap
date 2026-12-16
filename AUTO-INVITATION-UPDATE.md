# Auto Invitation Message Update

## What changed
- Creating a guest now redirects to that guest's detail page.
- The guest detail page generates a Khmer invitation message using the guest name, wedding settings, wedding date, venue, and personal invitation URL.
- Added Copy Message, Telegram, WhatsApp, and device share options.
- The message is generated for the admin to review/share. It is NOT sent automatically.
- Existing invitation code generation and public invitation route are retained.

## Deploy
1. Review the changed files.
2. Copy/merge this project source into your working Git repository.
3. Keep your existing `.env` and production environment variables private; do not commit `.env`.
4. Commit and push to the `main` branch. Laravel Cloud can then deploy from the connected GitHub repository.

## Main changed files
- `app/Http/Controllers/Admin/GuestController.php`
- `resources/views/admin/guests/show.blade.php`
