# Notes App

A simple note-taking app with tagging and search. Write notes, organise them with tags, and find what you need fast.

---

> Note: Authentication is intentionally omitted (see url-shortner or job-lister for auth implementation with Fortify). This project focuses on the note-taking UX with real-time auto save, tag management, and client-side search.

## Getting Started

### Requirements

- PHP 8.1+
- Composer
- Node.js & npm
- A database supported by Laravel (MySQL, PostgreSQL, or SQLite)

### Setup

1. **Install PHP dependencies**

```bash
    composer install
```

2. **Install JS dependencies and build assets**

```bash
    npm install && npm run build
```

3. **Copy the environment file**

```bash
    cp .env.example .env
```

4. **Generate the app key**

```bash
    php artisan key:generate
```

5. **Configure your database**
   Open `.env` and update the `DB_*` values to match your local setup.

6. **Run migrations and seed the database**

```bash
    php artisan migrate --seed
```

Once set up, serve the app however you prefer: Laravel Herd, `php artisan serve`, or any other local server.

---

## Default Account

| Field    | Value            |
| -------- | ---------------- |
| Email    | test@example.com |
| Password | password         |

Log in at `/login` to access the dashboard where you can create and manage your notes.

---

## Features

- Create, edit, and delete notes with a title and body
- Create tags, with a label and color, and attach or remove them from any note
- Search across notes by title or body content
- Filter notes by tag
- Seeded demo data so the app is populated and ready to explore on first run

