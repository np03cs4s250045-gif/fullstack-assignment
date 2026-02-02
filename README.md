# Real Estate Listing Platform

PHP + MySQL web app. Agents manage property listings with CRUD, image upload, search, and live filtering.

## Setup

1. **Config**: Edit `config/db.php` for DB credentials (default: root, no password). Admin username and password are also defined there (`ADMIN_EMAIL`, `ADMIN_PASSWORD`).
2. **Database**: The app creates the database, tables, and default users (demo agent + admin) automatically on first run. No SQL file needed.
3. **Run**: Open in browser: `http://localhost/assignment/` or `http://localhost/assignment/public/`.

## Login

- **Demo agent**: `agent@example.com` / `agent123`
- **Admin** (can delete any listing): `admin@example.com` / `admin123`
- Or use **Sign Up** to create a new account (new users are agents).

## Features

- **View all listings**: Everyone (including guests) can view the list and search page. Only the listing owner sees Edit; owner or admin sees Delete.
- **Auth** (folder `auth/`): Login, Sign Up, Logout (simple, session-based). Roles: `agent` (default), `admin`.
- **Admin**: Admins can delete any listing; only the listing owner can edit.
- **CRUD**: Add property (logged-in users), edit/delete own (agents), delete any (admin).
- **Images**: Upload property images (JPEG, PNG, GIF) on add/edit.
- **Search**: Search page with filters by location, price range, house type.
- **Ajax**: Live filtering of results on the search page (no page reload).
- **Security**: Prepared statements, `htmlspecialchars`, CSRF tokens, password hashing.

## Structure

- `config/db.php` – database connection, table creation, default users, admin/demo credentials
- `auth/` – login.php, signup.php, logout.php
- `public/` – index, add, edit, delete, search
- `includes/` – header, footer, functions
- `assets/css/`, `assets/js/` – styles and live filter script
- `uploads/` – property images
