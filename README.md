Vibely ✨

A social app built with Laravel - post vibes, follow people, chat, and share stories.

Live demo: https://vibely-9f50.onrender.com

## Features
- Authenticated social feed
- Profile photos & bios
- People search
- Follow / Unfollow
- Vibe-tagged posts
- Hashtag discovery
- Bookmarks
- Notifications
- 24-hour Stories
- Direct messages - threads refresh in browser
- Likes & Comments
- Delete your own posts

## Tech Stack
- Laravel 11 / PHP 8.2+
- MySQL
- Blade + Vite + JavaScript
- Tailwind CSS

## Run it locally
- composer install
- cp .env.example .env
- php artisan key:generate
- php artisan migrate
- php artisan storage:link
- npm install
- npm run dev

## In a second terminal:

- php artisan serve

Then open 127.0.0.1:8000

## How it works
- Likes $ messages use short polling - no external realtime service needed
- Uploaded profile photos, post images, and story images use Laravel's public storage disk

## Deploy
- Deployed on Render with MySQL. See .env for required variables: APP_KEY, APP_URL, DB_*.

Made by
Angel - built step by step in VS Code
- php artisan storage:link 
- npm install
- npm run dev
