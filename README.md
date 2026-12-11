# Cyril A. Ranoco — Portfolio

A responsive public portfolio and private management dashboard. The website pages are built with Vue and Inertia in [`laravel-app/`](laravel-app/), with Laravel 13, FormKit, and SQLite on the backend. The original static `index.html` and `style.css` files have been removed; the Vue app keeps the portfolio's design and images.

## Requirements

- PHP 8.3 or newer with SQLite enabled
- Composer
- Node.js and npm

## Setup

From the repository root, open PowerShell and run these commands for a fresh checkout. If `.env` already exists, keep it and skip the copy and key generation block.

```powershell
cd .\laravel-app
composer install
if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite }
npm install
php artisan migrate --seed
```

The example environment uses SQLite at `database/database.sqlite`. Keep `.env` and real credentials out of version control.

## Create the demo portfolio owner

The owner email is configured with `PORTFOLIO_OWNER_EMAIL` in `.env` (default: `cyrilranoco@gmail.com`). Create the account with:

```powershell
php artisan portfolio:owner
```

The command asks for the owner name, email, and a password. Registration is disabled; project management and the contact inbox are limited to this email.

## Run the app

```powershell
composer run dev
```

Keep the terminal open while using the app. Open <http://127.0.0.1:8000> for the public portfolio. Sign in at <http://127.0.0.1:8000/login>; the owner can open **Manage Projects** or **Contact Inbox** from the dashboard sidebar.

## Project management

The public page reads the newest saved project records from SQLite. The database seeder adds the existing **BCWD Online Portal** and **Graphic Design Collection** projects, with the original portfolio images. The owner dashboard supports adding, editing, and deleting projects. When adding or editing a project, you can optionally upload a JPG, PNG, or WebP photo up to 5 MB. Uploaded photos are saved in `public/images/projects` and shown on both the dashboard and public portfolio. Laravel Form Requests validate submissions; the title, description, and category are required, and an optional project link must be a valid URL.

The public contact form saves visitor name, email, and message in SQLite. Only the portfolio owner can view submissions in **Contact Inbox** and mark messages as read.

## Browser check summary

Verified during development: the public page loads with the profile, skills, and seeded projects; signed-out visits to `/manage/projects` redirect to login; and the frontend production build completes successfully.

Before submission, manually verify owner add/edit/delete and refresh persistence, invalid-title feedback, signed-in non-owner denial, and phone/desktop usability. The PHPUnit suite could not run in the current workspace because its bootstrap file was not readable by the test runner.

Also submit a message through the public contact form, confirm it appears in the owner's **Contact Inbox**, and mark it as read.

## Screenshots

Add screenshots of the public portfolio and owner dashboard here before submission. Suggested paths: `docs/screenshots/public-portfolio.png` and `docs/screenshots/owner-dashboard.png`.

## Final submission items

- GitHub repository: <https://github.com/sailerchan/My-Portfolio>. Commit and push the final project files before submitting. Grant instructor access if the repository is private.
- Add the public portfolio and owner dashboard screenshots.
- Record and link the required video: demonstrate one feature from backend to Vue form, save it and refresh, then walk through the public portfolio and owner dashboard. Add the shareable link here: **Video link:** [Add your video URL].
- Optional hosted deployment URL is not included yet.
