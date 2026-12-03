# Laravel- és csomagfrissítés — 2026. szeptember 29.

A projekt Laravel 10.23.1-ről Laravel 13.34.0-ra frissült. A Composer- és npm-csomagok a frissítéskor elérhető legújabb stabil, egymással kompatibilis verziókat használják; a pontos verziókat a két lockfájl rögzíti.

## Környezet

- PHP **8.4.1 vagy újabb**. Maga a Laravel 13 PHP 8.3-at kér, de a legújabb PHPUnit 13 és Symfony 8 miatt a projekt követelménye magasabb. A Composer `platform.php` értéke 8.4.1, így az új feloldások is ezt a minimumot veszik alapul.
- Node.js **20.19+ vagy 22.12+** (ajánlott: támogatott LTS), npm és Composer 2.
- Tesztekhez a PHP `pdo_sqlite` kiterjesztése is szükséges.
- Tailwind 4 böngészőminimumai: Safari 16.4, Chrome 111, Firefox 128.

## Főbb csomagok

| Csomag | Verzió |
| --- | --- |
| Laravel | 13.34.0 |
| Jetstream | 5.5.3 |
| Livewire | 4.4.7 |
| Sanctum | 4.3.3 |
| Tinker | 3.0.2 |
| Guzzle | 8.2.0 |
| PHPUnit | 13.3.6 |
| Vite | 8.3.1 |
| Laravel Vite plugin | 3.2.0 |
| Tailwind CSS / Vite plugin | 4.3.3 |
| Axios | 1.20.0 |

## Telepítés és ellenőrzés

```sh
composer install
npm ci
npm run build
php artisan test
```

Az oldal Laravel Herddel vagy `php artisan serve` segítségével futtatható. A sablonok közvetlen buildlinkeket használnak; CSS- és JavaScript-módosítás után `npm run build` szükséges. Tárhelyre feltöltés: [SHARED-HOSTING.md](SHARED-HOSTING.md).

A meglévő Laravel könyvtárszerkezet megmaradt. Az alkalmazás a megszokott `public/index.php` belépési ponton indul. A korábbi `.env` és `APP_KEY` változatlan maradt.

A helyi `.env` a vizsgálatkor egy nem létező `laravel` nevű MySQL-adatbázisra hivatkozott. A normál helyi futtatáshoz a megfelelő adatbázis-kapcsolatot be kell állítani. Az ellenőrzések elkülönített adatbázissal és levélküldéssel futottak, a projekt adatbázisán migráció nem történt.

Éles telepítéskor a `public/build` teljes új tartalmát is telepíteni kell. A szerveren a lockfájlból telepítsd a PHP-csomagokat (`composer install --no-dev --optimize-autoloader`), majd frissítsd a Laravel konfiguráció-, útvonal- és nézetcache-ét a szokásos telepítési folyamatban. `public/hot` csak futó Vite fejlesztőszervernél legyen jelen; a helyi, 2023-ból maradt elavult fájl eltávolításra került.

## Kompatibilitási módosítások

- Sanctum 4 middleware-konfiguráció és Laravel 13 `PreventRequestForgery` használata.
- A meglévő session-formátum explicit `php` maradt; a cookie- és cache-prefixek megmaradtak.
- A cache támogatja az új `CACHE_STORE` és a meglévő `CACHE_DRIVER` változót is.
- PHP 8.4/8.5 kompatibilis PDO-konstans és nullable callback.
- Tailwind 4 natív Vite-integráció, átalakított CSS-osztályok és a korábbi alapstílusok megtartása. A már szükségtelen PostCSS/autoprefixer csomagok és konfigurációk kikerültek.
- A sablonok a build során generált `partials.build-assets` nézetből kapják az aktuális, hash-es CSS- és JavaScript-linkeket; futásidőben nincs Vite- vagy manifest-függőség.
- Az Alpine-t a Livewire tölti be; a külön CDN-betöltés megszűnt.
- A meglévő Jetstream dashboard nézethez védett, elnevezett útvonal került, hogy a bejelentkezés és a profil navigációja működjön.

## Tesztek

A PHPUnit memóriabeli SQLite-adatbázist, tömbalapú sessiont/cache-t és levélkezelőt használ. A nyilvános oldalak, a belépési/profilfunkciók, az ajánlatkérő validációja, a levél összeállítása és a PDF-csatolmány külön ellenőrzést kaptak. A kikapcsolt API- és email-verifikációs funkciókhoz tartozó tesztek a konfigurációnak megfelelően kimaradnak.

Az elkülönített böngészőellenőrzés a nyilvános oldalakat, a bejelentkezési és regisztrációs oldalakat, valamint az ajánlatkérő hibajelzéseit és sikeres átirányítását vizsgálta. Valós levélküldés nem történt.

## Hivatalos útmutatók

- [Laravel 11 frissítés](https://laravel.com/framework/docs/11.x/upgrade)
- [Laravel 12 frissítés](https://laravel.com/framework/docs/12.x/upgrade)
- [Laravel 13 frissítés](https://laravel.com/framework/docs/13.x/upgrade)
- [Livewire 4 frissítés](https://livewire.laravel.com/docs/4.x/upgrading)
- [Tailwind CSS 4 frissítés](https://tailwindcss.com/docs/upgrade-guide)
- [Vite migráció](https://vite.dev/guide/migration)
