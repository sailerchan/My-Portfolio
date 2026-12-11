# Cyril A. Ranoco — Portfolio

A Laravel and Vue portfolio with a private project dashboard and contact inbox. Uses SQLite.

## Features

- View my profile, skills, and projects
- Add, edit, and delete projects, with optional photos
- Receive contact messages and mark them as read

## Setup

From the repository root in PowerShell:

```powershell
cd .\laravel-app
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env; php artisan key:generate }
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite }
npm install
php artisan migrate --seed
php artisan portfolio:owner
```

## Run

```powershell
composer run dev
```

Open <http://127.0.0.1:8000>. Sign in at `/login` to manage projects and read messages.

## Checks

Verified: the portfolio loads, signed-out visitors are redirected from project management, and the production build succeeds.

Before submitting, check project CRUD, validation, owner access, contact inbox, and phone/desktop layouts.

Screenshots and video: https://drive.google.com/drive/folders/19_fwbkZxtcuOq8z8zomLvx4Rh98nely4?usp=sharing

Video link: https://drive.google.com/file/d/1IhQjDwGmip9LPOCgyh0xVK3bpdN1S9mk/view?usp=sharing

## Repository

<https://github.com/sailerchan/My-Portfolio>

Commit and push the final files before submitting. Hosting is optional.
