# Cyril A. Ranoco — Portfolio

A responsive public portfolio and private project dashboard built from the original HTML/CSS portfolio. The application lives in [`laravel-app/`](laravel-app/) and uses Laravel 13, the official Vue starter kit, Inertia, FormKit, and SQLite.

## Requirements

- PHP 8.3 or newer with SQLite enabled
- Composer
- Node.js and npm

## Setup

From this repository's root, open a terminal and run these commands for a fresh checkout. If `.env` already exists, keep it and skip the copy and key generation steps.

```powershell
cd laravel-app
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
npm install
php artisan migrate --seed
```

The example environment uses SQLite at `database/database.sqlite`. Keep `.env` and real credentials out of version control.

## Create the demo portfolio owner

The owner email is configured with `PORTFOLIO_OWNER_EMAIL` in `.env` (default: `cyrilranoco@gmail.com`). Create the account with:

```powershell
php artisan portfolio:owner
```

The command asks for the owner name, email, and a password. Registration is disabled; project management is limited to this email.

## Run the app

```powershell
composer run dev
```

Open the local URL printed by the Laravel development server. The public portfolio is `/`. Sign in at `/login`; the owner can open **Manage Projects** in the dashboard sidebar or at `/manage/projects`.

## Project management

The public page reads the newest saved project records from SQLite. The database seeder adds the existing **BCWD Online Portal** and **Graphic Design Collection** projects, with the original portfolio images. The owner dashboard supports adding, editing, and deleting projects. When adding or editing a project, you can optionally upload a JPG, PNG, or WebP photo up to 5 MB. Uploaded photos are saved in `public/images/projects` and shown on both the dashboard and public portfolio. Laravel Form Requests validate submissions; the title, description, and category are required, and an optional project link must be a valid URL.

## Browser check summary

Verified during development: the public page loads with the profile, skills, and seeded projects; signed-out visits to `/manage/projects` redirect to login; and the frontend production build completes successfully.

Before submission, manually verify owner add/edit/delete and refresh persistence, invalid-title feedback, signed-in non-owner denial, and phone/desktop usability. The PHPUnit suite could not run in the current workspace because its bootstrap file was not readable by the test runner.

## Screenshots

Add screenshots of the public portfolio and owner dashboard here before submission.

## Final submission items

- Add the Git repository URL and grant instructor access if the repository is private.
- Add the public portfolio and owner dashboard screenshots.
- Record and link the required video: feature implementation (backend, Vue form, save, and refresh), then the public portfolio and owner dashboard walkthrough.
- Optional guide bonuses not included yet: persistent contact inbox and hosted deployment URL.
