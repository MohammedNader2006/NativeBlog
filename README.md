# NativeBlog

A multi-user blogging platform built with **pure PHP** (no framework), **MySQL/MariaDB** and **Bootstrap 5**.
It includes email-verified registration, role-based access (user / admin), post drafts and publishing, categories, tags, comments and a full admin panel.

> Built as a learning project to practice core PHP, PDO, sessions, authentication and clean MVC-style separation without relying on a framework.

---

## Features

**Public**
- Browse published posts, newest first
- Search by title or content
- Filter by category or tag

**Authentication**
- Registration with email verification (PHPMailer + SMTP)
- Secure login / logout (users cannot log in until their email is verified)
- Passwords hashed with `password_hash()`

**Users**
- Personal dashboard with post statistics (total / published / drafts)
- Create, edit and delete own posts
- Publish or unpublish posts with one click
- Assign a category and multiple tags to each post
- Comment on posts

**Admin**
- Dashboard with site statistics
- Manage all posts (edit, delete, publish / unpublish any post)
- Manage users (promote / demote, enable / disable, delete)
- Create users or admins directly (auto-verified)
- Manage categories and tags
- Moderate comments (approve / delete)

---

## Tech Stack

| Layer      | Technology                                   |
|------------|----------------------------------------------|
| Backend    | PHP 8.0+ (no framework)                      |
| Database   | MySQL 5.7+ / MariaDB via PDO                 |
| Frontend   | Bootstrap 5.3, Bootstrap Icons, custom CSS   |
| Email      | PHPMailer 7 (SMTP)                           |
| Dependency | Composer                                     |

---

## Security

- PDO **prepared statements** everywhere (SQL injection protection)
- Output escaping with `htmlspecialchars` (XSS protection)
- **CSRF tokens** on every state-changing form
- `session_regenerate_id()` on login (session fixation protection)
- `HttpOnly` and `SameSite` session cookies
- Role checks on every admin route, and ownership checks on user post actions
- Secrets kept out of version control (`config/mail.php` is git-ignored)

---

## Getting Started

### Requirements
- PHP 8.0 or higher (with `pdo_mysql` and `mbstring`)
- MySQL 5.7+ or MariaDB
- Apache (XAMPP, WAMP or Laragon)
- [Composer](https://getcomposer.org/)

### Installation

**1. Clone the repository** into your web server folder (e.g. `htdocs` for XAMPP):

```bash
git clone https://github.com/<your-username>/NativeBlog.git
cd NativeBlog
```

**2. Install dependencies:**

```bash
composer install
```

**3. Create the database.**
Open phpMyAdmin and import `database/schema.sql`. It creates the `native_blog` database, all tables and some sample categories and tags.

**4. Configure the app.**
Edit `config/config.php` and set `BASE_URL` and the database credentials:

```php
define('BASE_URL', 'http://localhost/NativeBlog');
define('DB_HOST', 'localhost');
define('DB_NAME', 'native_blog');
define('DB_USER', 'root');
define('DB_PASS', '');
```

**5. Configure email (SMTP).**
Copy the example file and add your credentials:

```bash
cp config/mail.example.php config/mail.php
```

For Gmail, enable 2-Step Verification and generate an
[App Password](https://myaccount.google.com/apppasswords), then use it as `MAIL_PASSWORD`.

**6. Open the site:** <http://localhost/NativeBlog/>

### Create the first admin

1. Register a normal account on the site and verify your email.
2. In phpMyAdmin, run:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
   ```
3. Log out and log in again. The **Admin** link will appear in the navbar.

From then on, admins can create further users or admins from **Admin > Users**.

---

## Project Structure

```
NativeBlog/
├── index.php              # Home: post listing, search, filters
├── post.php               # Single post + comments
├── admin/                 # Admin panel
│   ├── dashboard.php      #   statistics and shortcuts
│   ├── posts.php          #   manage all posts
│   ├── users.php          #   manage users and roles
│   ├── user-create.php    #   create user / admin
│   ├── taxonomy.php       #   categories and tags
│   └── comments.php       #   comment moderation
├── auth/                  # Authentication
│   ├── register.php
│   ├── verify.php         #   email verification
│   ├── login.php
│   └── logout.php
├── user/                  # Author dashboard
│   ├── dashboard.php
│   ├── post-create.php
│   ├── post-edit.php
│   └── post-delete.php
├── config/
│   ├── config.php         # App and database settings
│   ├── database.php       # PDO connection
│   └── mail.example.php   # SMTP settings template
├── includes/
│   ├── functions.php      # Helpers: auth, CSRF, flash, mailer
│   ├── header.php
│   └── footer.php
├── database/schema.sql    # Database schema and seed data
└── assets/style.css       # Custom styles
```

---

## Database Schema

```mermaid
erDiagram
    users ||--o{ posts : writes
    users ||--o{ comments : writes
    categories ||--o{ posts : groups
    posts ||--o{ comments : has
    posts ||--o{ post_tags : has
    tags ||--o{ post_tags : has

    users {
        int id PK
        string name
        string email UK
        string password
        enum role "user, admin"
        enum status "active, disabled"
        bool is_verified
        string verification_token
    }
    posts {
        int id PK
        int user_id FK
        int category_id FK
        string title
        text content
        enum status "draft, published"
    }
    comments {
        int id PK
        int post_id FK
        int user_id FK
        text body
        enum status "pending, approved"
    }
    categories {
        int id PK
        string name UK
        string slug UK
    }
    tags {
        int id PK
        string name UK
        string slug UK
    }
    post_tags {
        int post_id PK
        int tag_id PK
    }
```

---

## Roadmap

- [ ] Password reset and "resend verification email"
- [ ] Pagination for posts and admin tables
- [ ] Edit / delete categories and tags
- [ ] Image upload for post covers (with validation)
- [ ] Rate limiting on login
- [ ] Combine search, category and tag filters
- [ ] Draft preview for authors
- [ ] Move configuration to environment variables (`.env`)

---

## Screenshots

_Add screenshots here (home page, post page, user dashboard, admin panel)._

```md
![Home](docs/screenshots/home.png)
```

---

## Contributing

Contributions are welcome. Fork the repo, create a feature branch and open a pull request.

---

## License

Released under the [MIT License](LICENSE).
