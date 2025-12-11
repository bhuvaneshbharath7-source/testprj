# Laravel Export

This folder contains the **Frontend View Layer** adapted for a Laravel MVC application.

## How to Use

1.  **Views**: Copy the contents of `resources/views` to your Laravel project's `resources/views` directory.
2.  **Routes**: Copy the contents of `routes/web.php` to your `routes/web.php`.
3.  **Controllers**: Copy the `app/Http/Controllers` files to your `app/Http/Controllers` directory.
4.  **Assets**: 
    - Copy the mock data and JS logic from the `src` folder (in the root of the web container) to your Laravel `resources/js` folder.
    - Update the `@push('scripts')` tags in the Blade files to point to your compiled assets (e.g., `@vite('resources/js/dashboard.js')`).

## Dependencies

- Tailwind CSS (included via CDN in `layouts/app.blade.php`, but recommended to install via NPM in Laravel).
- Lucide Icons (included via CDN).
- Chart.js (Install via `npm install chart.js` in your Laravel project).
