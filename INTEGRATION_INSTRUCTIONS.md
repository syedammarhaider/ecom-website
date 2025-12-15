# Integration Instructions for Role-Based Authentication System

## Overview
This guide covers the steps to integrate and verify the role-based authentication system with support for user, vendor, and admin roles. The system includes:

- Role selection landing page
- Role-specific registration and login pages with Tailwind CSS UI
- Admin user restriction logic
- Notifications using SweetAlert2
- Role-based middleware for dashboard access

---

## 1. Database Migration
- Run the migration to update the `users` table:

```bash
php artisan migrate
```

- The migration adds:
  - `role` enum column (user, vendor, admin) defaulting to 'user'
  - `business_name` nullable string only used for vendors

---

## 2. User Model Updates
- The `User` model includes `name`, `email`, `password`, `role`, `business_name` in `$fillable`.
- The `phone` field has been removed from authentication.
- Password hashing and email verification casts are configured.

---

## 3. Controllers and Middleware
- The `RoleAuthController` handles:
  - Landing page role selection.
  - Role-specific registration and login.
  - Admin user limitation.
  - Logout and dashboard.
- Role middleware protects the `/dashboard` route based on roles.

---

## 4. Routes
- The following routes are defined in `routes/web.php`:

| Method | URI                 | Action                        |
|--------|---------------------|-------------------------------|
| GET    | /                   | Role selection page            |
| GET    | /register/user      | Show user registration        |
| POST   | /register/user      | Handle user registration      |
| GET    | /register/vendor    | Show vendor registration      |
| POST   | /register/vendor    | Handle vendor registration    |
| GET    | /register/admin     | Show admin registration       |
| POST   | /register/admin     | Handle admin registration     |
| GET    | /login/user         | Show user login               |
| POST   | /login/user         | Handle user login             |
| GET    | /login/vendor       | Show vendor login             |
| POST   | /login/vendor       | Handle vendor login           |
| GET    | /login/admin        | Show admin login              |
| POST   | /login/admin        | Handle admin login            |
| GET    | /dashboard          | User dashboard (protected)    |
| POST   | /logout             | Logout                       |

---

## 5. Blade Views (in `resources/views/auth` and root views)
- `select-role.blade.php`: Role selection landing page (Tailwind CSS).
- `register-user.blade.php`, `register-vendor.blade.php`, `register-admin.blade.php`: Role-specific registration.
- `login-user.blade.php`, `login-vendor.blade.php`, `login-admin.blade.php`: Login pages per role.
- `dashboard.blade.php`: Dashboard page with welcome message.
- `layouts/header.blade.php` includes SweetAlert2 for notifications.

---

## 6. Tailwind CSS & UI
- All created Blade views use Tailwind CSS CDN for styling.
- UI is modern, responsive, and consistent across all pages.

---

## 7. Notifications
- SweetAlert2 displays success or error messages for registration/login/logout.
- Notifications are triggered based on session flash messages.

---

## 8. Steps to Test (Recommended)
1. Navigate to `/` and select a role.
2. Register a new user/vendor/admin (admin only allowed once).
3. Login as the created user with correct role.
4. Confirm redirection to `/dashboard` and role is shown.
5. Test incorrect login shows proper error.
6. Use logout and confirm session ends.
7. Confirm dashboard route is protected by role middleware.

---

## 9. Additional Notes
- Phone number authentication removed; phone remains only for profile if needed.
- Admin registration disallowed if one exists; appropriate message shown.
- Use Laravel error bag through Blade for validation feedback alongside SweetAlert.
- Configure web server to point to Laravel's public directory as usual.

---

For issues or further customization, refer to controller methods and Blade views.

---

This completes the integration of the role-based auth system. You can now deploy and extend it as needed.
