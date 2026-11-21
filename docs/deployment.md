# Updating the live server

Run these on the server every time new code is copied or pulled there.

```
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan optimize
php artisan filament:optimize
php artisan queue:restart
```

| Command | Why |
|---|---|
| `composer install --no-dev --optimize-autoloader` | Installs PHP packages without the developer tools, with a faster class map |
| `npm ci` + `npm run build` | Builds the student site (`public/build`). File names change on every build, so phones download only what changed |
| `php artisan migrate --force` | Applies database changes |
| `php artisan optimize` | Saves config, routes, events and views in cache files instead of reading them on every request |
| `php artisan filament:optimize` | Saves the list of admin/teacher panel pages and icons, so Filament does not search the project on every request |
| `php artisan queue:restart` | Background workers (emails, video uploads) pick up the new code |

Without the two cache commands each request is several times slower. After them, a change to `.env`
or `config/` only takes effect after running `php artisan optimize` again.

## PHP must have OPcache on

OPcache keeps PHP's compiled code in memory. Without it every request reloads all of Laravel and
Filament from disk (measured locally: about 1.2 s per request without it, about 0.25 s with it plus
the cache commands above). In the `php.ini` the server uses (`php --ini` shows which one):

```ini
zend_extension=opcache
opcache.enable=1
```

Restart Apache (or the PHP service) afterwards. `php -m` should list `Zend OPcache`.
`opcache.enable` covers Apache and `php artisan serve`; leave `opcache.enable_cli` off (it only
affects one-off commands like `php artisan migrate`, where it does not help).

## Offline support (service worker)

`public/sw.js` keeps a copy of the student site and the student's last-seen data on the phone.

- It only works over **HTTPS** (or on `localhost` / `127.0.0.1`).
- The site must be served from the domain root (`https://school.example.com/`, not a subfolder),
  because the page registers `/sw.js`.
- When you change `public/sw.js`, raise `VERSION` at its top (`v2` → `v3`). That makes phones drop
  the old saved copies.

## On your own computer (development)

Do **not** run `php artisan optimize` or `filament:optimize` while developing: code changes would
not show until you clear them. If you did run them, undo with:

```
php artisan optimize:clear
php artisan filament:optimize-clear
```

OPcache is fine to leave on while developing; it notices changed files by itself.
