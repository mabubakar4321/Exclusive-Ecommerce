# 🔐 Authentication System Documentation

## Overview
This document describes the complete authentication system for the Exclusive Shop application. The system includes user registration, user login, admin login, and role-based access control with automatic redirects.

---

## 🏗️ Architecture

### Database Layer
- **Users Table**: Contains all user accounts with an `role` enum field ('user' or 'admin')
- New fields added:
  - `role` (enum: 'user', 'admin') — Default: 'user'

### User Model
Located in `app/Models/User.php`

**Key Methods**:
- `isAdmin()` — Check if user has admin role
- `isUser()` — Check if user has user role

**Mass Assignment**:
```php
protected $fillable = ['name', 'email', 'password', 'role'];
```

---

## 📋 Form Requests (Validation)

### 1. StoreUserRequest (`app/Http/Requests/StoreUserRequest.php`)
**Purpose**: Validates user signup form data

**Fields**:
- `name` (required, string, max 255)
- `email_or_phone` (required, string, max 255)
- `password` (required, string, min 6, confirmed)

### 2. LoginRequest (`app/Http/Requests/LoginRequest.php`)
**Purpose**: Validates user login form data

**Fields**:
- `email_or_phone` (required, string)
- `password` (required, string)

### 3. AdminLoginRequest (`app/Http/Requests/AdminLoginRequest.php`)
**Purpose**: Validates admin login form data

**Fields**:
- `email` (required, email)
- `password` (required, string)

---

## 🎮 Controllers

### AuthController (`app/Http/Controllers/AuthController.php`)
Handles user signup, login, and logout.

**Methods**:

#### `showSignup()`
- **Route**: GET `/signup`
- **Return**: Shows signup form

#### `signup(StoreUserRequest $request)`
- **Route**: POST `/signup`
- **Logic**:
  1. Validates form data using StoreUserRequest
  2. Checks if email/phone already exists
  3. Creates new user with role 'user' (default)
  4. **Automatically logs in the user**
  5. Redirects to `/account` dashboard
- **Return**: Redirects to account.dashboard

#### `showLogin()`
- **Route**: GET `/login`
- **Return**: Shows login form

#### `login(LoginRequest $request)`
- **Route**: POST `/login`
- **Logic**:
  1. Validates form data using LoginRequest
  2. Looks up user by email or phone
  3. Verifies password
  4. Logs in the user
  5. **Role-based redirect**:
     - If `role == 'admin'` → Redirects to admin.dashboard
     - If `role == 'user'` → Redirects to account.dashboard
- **Return**: Redirects based on role

#### `logout()`
- **Route**: GET `/logout`
- **Return**: Logs out user, redirects to home

---

### AdminAuthController (`app/Http/Controllers/AdminAuthController.php`)
Handles admin-only login and logout.

**Methods**:

#### `showLogin()`
- **Route**: GET `/admin/login`
- **Return**: Shows admin login form

#### `login(AdminLoginRequest $request)`
- **Route**: POST `/admin/login`
- **Logic**:
  1. Validates form data using AdminLoginRequest
  2. Looks up user by email
  3. Verifies password
  4. **Checks if user has admin role**
  5. Logs in the admin user
  6. Redirects to admin.dashboard
- **Return**: Redirects to admin.dashboard or shows error

#### `logout()`
- **Route**: GET `/admin/logout`
- **Return**: Logs out admin, redirects to admin.login

---

## 🔒 Middleware

### AdminOnly Middleware (`app/Http/Middleware/AdminOnly.php`)
- **Purpose**: Protects admin routes
- **Logic**:
  - Checks if user is authenticated AND has admin role
  - If not authorized, redirects to admin.login with error message
- **Usage**: Applied to all admin dashboard routes

### UserOnly Middleware (`app/Http/Middleware/UserOnly.php`)
- **Purpose**: Protects user account routes
- **Logic**:
  - Checks if user is authenticated AND has user role
  - If not authorized, redirects to login with error message
- **Usage**: Applied to account routes

**Middleware Registration** (in `bootstrap/app.php`):
```php
$middleware->alias([
    'admin.only' => \App\Http\Middleware\AdminOnly::class,
    'user.only' => \App\Http\Middleware\UserOnly::class,
]);
```

---

## 🛣️ Routes

### User Authentication Routes (Frontend)
```
GET  /signup              → Show signup form
POST /signup              → Handle user registration (auto-login)
GET  /login               → Show login form
POST /login               → Handle user login (role-based redirect)
GET  /logout              → Logout user

GET  /account             → User dashboard (requires auth + user.only)
POST /account             → Update account (requires auth + user.only)
```

### Admin Authentication Routes
```
GET  /admin/login         → Show admin login page
POST /admin/login         → Handle admin login
GET  /admin/logout        → Logout admin

GET  /admin               → Admin dashboard (requires auth + admin.only)
GET  /admin/dashboard     → Admin dashboard (requires auth + admin.only)
(all other admin routes)   → Protected with auth + admin.only
```

---

## 🔄 Authentication Flow

### User Signup Flow
```
User visits /signup
     ↓
Fills out signup form (name, email/phone, password)
     ↓
POST /signup validates data via StoreUserRequest
     ↓
Check if email/phone exists → If yes, show error
     ↓
Create user with role='user'
     ↓
Automatically login user (Auth::login($user))
     ↓
Redirect to /account dashboard ✓
```

### User Login Flow
```
User visits /login
     ↓
Fills out login form (email/phone, password)
     ↓
POST /login validates data via LoginRequest
     ↓
Find user by email or phone
     ↓
Verify password → If invalid, show error
     ↓
Login user (Auth::login($user))
     ↓
Check user role:
  - role == 'user' → Redirect to /account ✓
  - role == 'admin' → Redirect to /admin ✓
```

### Admin Login Flow
```
Admin visits /admin/login
     ↓
Fills out login form (email, password)
     ↓
POST /admin/login validates data via AdminLoginRequest
     ↓
Find user by email
     ↓
Verify password → If invalid, show error
     ↓
Check if user.role == 'admin' → If not, show error
     ↓
Login admin (Auth::login($user))
     ↓
Redirect to /admin/dashboard ✓
```

---

## 📊 Database Seeding

### Initial Admin User
The `DatabaseSeeder` creates an initial admin user for testing:

**Credentials**:
- Email: `admin@example.com`
- Password: `admin123`
- Role: `admin`

**File**: `database/seeders/DatabaseSeeder.php`

**To seed the database**:
```bash
php artisan migrate:fresh --seed
```

---

## 🔑 Key Features

✅ **Automatic Login After Signup**
- Users are logged in immediately after signup without re-entering credentials

✅ **Role-Based Redirects**
- Users and admins are redirected to different dashboards based on their role
- Prevents role confusion and ensures proper access

✅ **Protected Routes**
- Admin routes require both authentication AND admin role
- User routes require both authentication AND user role

✅ **Email/Phone Login**
- Users can login with either email or phone number
- Supports flexible credential input

✅ **Admin-Only Signup Prevention**
- Admins cannot be created via signup form
- Only database seeding or manual creation by existing admins

✅ **Validation & Error Handling**
- Custom form request validation for each endpoint
- User-friendly error messages
- Input preserved on validation failure

✅ **Security**
- Passwords are hashed using Laravel's built-in `Hash` facade
- CSRF protection via `@csrf` in forms
- Authentication state managed by Laravel's guard system

---

## 📝 Usage Examples

### User Signup
```html
<form action="{{ route('signup.post') }}" method="POST">
    @csrf
    <input type="text" name="name" required>
    <input type="text" name="email_or_phone" required>
    <input type="password" name="password" required>
    <input type="password" name="password_confirmation" required>
    <button type="submit">Sign Up</button>
</form>
```

### User Login
```html
<form action="{{ route('login.post') }}" method="POST">
    @csrf
    <input type="text" name="email_or_phone" required>
    <input type="password" name="password" required>
    <button type="submit">Log In</button>
</form>
```

### Admin Login
```html
<form action="{{ route('admin.login.post') }}" method="POST">
    @csrf
    <input type="email" name="email" required>
    <input type="password" name="password" required>
    <button type="submit">Sign In</button>
</form>
```

### Check User Role (In Views)
```blade
@if(Auth::check())
    @if(Auth::user()->isAdmin())
        <p>Hello Admin!</p>
    @elseif(Auth::user()->isUser())
        <p>Hello User!</p>
    @endif
@endif
```

### Check User Role (In Controllers)
```php
if (Auth::user()->isAdmin()) {
    // Admin logic
}

if (Auth::user()->isUser()) {
    // User logic
}
```

---

## 🔄 Future Enhancements

1. ✨ **Email Verification** - Optional email verification on signup
2. ✨ **Password Reset** - Forgot password functionality
3. ✨ **Two-Factor Authentication** - Enhanced security
4. ✨ **OAuth Integration** - Social login (Google, Facebook, etc.)
5. ✨ **User Roles & Permissions** - More granular access control
6. ✨ **API Authentication** - Token-based API authentication (Sanctum)
7. ✨ **Login History** - Track user login activities
8. ✨ **Account Deactivation** - Allow users to deactivate accounts

---

## 🐛 Troubleshooting

### User can't login after signup
- Check if user role is set to 'user' in database
- Verify password hashing is working correctly
- Clear browser cookies/cache

### Admin can't access admin panel
- Verify user role is set to 'admin' in database
- Check if admin middleware is properly registered in `bootstrap/app.php`
- Ensure user is not using user login form

### Redirect loop
- Check that middleware aliases are correctly registered
- Verify routes have proper middleware applied
- Check that guest middleware is not applied to auth routes

### Password mismatch on login
- Ensure `password_confirmation` field is submitted on signup
- Verify password hashing with `Hash::check()`

---

## 📞 Support
For issues or questions about the authentication system, contact the development team or check the Laravel documentation at https://laravel.com/docs/authentication
