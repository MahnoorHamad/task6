
# Task 6 – Role-Based Authentication System (PHP + MySQL + JS)

A clean, minimal **PHP + MySQL** backend with **session-based auth** and **role-based access control** (RBAC).
Includes a tiny HTML+JS client and a Postman collection.

## Tech
- PHP 
- MySQL
- Sessions (secure, with idle timeout)
- Password hashing (`password_hash`, `password_verify`)
- Clean router + middleware
- CORS enabled for easy testing

## Roles
- **admin**: full access (manage users & posts)
- **editor**: add/edit posts
- **viewer**: read-only

## Endpoints

### Auth
- `POST /auth/register` – body: `{ name, email, password }` (role defaults to `viewer`)
- `POST /auth/login` – body: `{ email, password }`
- `POST /auth/logout` – destroys session
- `GET  /auth/me` – who am I (and role)

### Users (admin only)
- `GET /admin/users` – list all users

### Posts
- `GET    /viewer/posts` – list posts (viewer/editor/admin)
- `POST   /editor/posts` – create post (editor/admin)
- `PUT    /editor/posts/{id}` – update post (editor/admin)
- `DELETE /admin/posts/{id}` – delete post (admin)

> All routes are under the `api/` folder. If you serve under `/task6/api`, the paths above are relative to that base.

## Quick Start (XAMPP)
1. Create DB & tables: import `schema.sql` in phpMyAdmin.
2. Edit DB credentials in `api/config.php`.
3. Copy `api/` to `C:/xampp/htdocs/task6/api` and `client/` anywhere (or same task6 folder).
4. Open client: `/task6/client/index.html` and set the API base URL (default `http://localhost/task6/api`).

## Session Security
- Idle timeout: 30 minutes (`SESSION_IDLE_TTL`).
- Session ID regenerates on login.
- HTTP-only cookie.

## Bonus Included
- Logout endpoint
- Admin can view all users
- Timestamps for posts
- Simple JS client
- Postman collection: `Task6_RBAC.postman_collection.json`

## Notes
- Registration always creates `viewer`. To create the first **admin**, import data from `schema.sql` (a seed admin is provided).
- If you deploy under a subfolder, routing still works.
- Make sure Apache `mod_rewrite` is enabled for `.htaccess`.
