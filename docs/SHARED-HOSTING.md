# CSS, JavaScript és fontok shared hostingon

A tárhelyen nincs szükség Node.js-re vagy futó Vite-szerverre. A sablonok közvetlenül a kész CSS- és JavaScript-fájlokat linkelik.

## Az éles KriszVill-kiadás 2026. november 30-án

Az éles megjelenéshez tartozó, újratelepíthető csomagokat a RackForestről mentett sablonokból készítettük. A projekt fő `resources/views` könyvtárában a külön fejlesztett új megjelenés található.

1. A [nyilvános fájlcsomagot](../deploy/rackforest/2026-11-30/public_html.zip) a cPanel-fiók privát könyvtárából bontsd ki a `~/public_html` könyvtárba. Ez tartalmazza az AVIF- és WebP-képeket, a betűfájlokat, a stíluslapot és a verziózott képek gyorsítótár-beállítását.
2. A [Laravel-sabloncsomagot](../deploy/rackforest/2026-11-30/laravel-sablonok.zip) a `~/kriszvill` alkalmazáskönyvtárba bontsd ki. A sablonok az éles alkalmazás telepített Livewire-verzióját használják. Az éles környezetben `APP_DEBUG=false` tölti be a tömörített változatot.
3. A `~/kriszvill` könyvtárban a `php artisan view:clear` frissíti a lefordított sablonokat. A javítás telepítéséhez elegendő a fájlok frissítése, és a menü, a képek, valamint az űrlap ellenőrzése.

A korábbi megjelenés visszaállításához a tárhely privát `~/kriszvill/resources/kriszvill-views-before-20261130-mobile.zip` mentését a `~/kriszvill/resources` könyvtárba lehet kibontani, majd futtatni a `php artisan view:clear` parancsot. A mentés a már javított ajánlatkérővel készült. Az eredeti képek továbbra is elérhetők a korábbi útvonalukon.

A főoldal gyorsítását közvetlenül megelőző sablonok külön is visszaállíthatók a szerver privát `~/kriszvill/storage/app/kriszvill-before-render-20261130-1938.tar.gz` mentéséből. Ennek gyökere a `~/kriszvill` könyvtár. A főoldali SVG-díszítés, a görgetéshez kötött háttérkép és a tömörített főoldali stíluslap a fenti sabloncsomag része.

Ha a jelenlegi éles arculat főoldali sablonjainak CSS-osztályai változnak, a saját gépen, a projekt gyökeréből futtasd a következő parancsot a két kibontott kiadási könyvtárral. A `laravel` könyvtárban a teljes éles sablonkészlet szükséges. A létrejövő Blade-fájl az első válaszban küldi a főoldalhoz használt stílusokat.

```sh
node deploy/rackforest/2026-11-30/build-landing-css.mjs \
  laravel/resources/views public_html/build/assets/app-81a02be0.css \
  deploy/rackforest/2026-11-30/landing-additions.css \
  laravel/resources/views/partials/landing-styles.blade.php
```

## RackForest cPanel

A teljes Laravel-kiadás PHP 8.4.1-et vagy újabb kompatibilis 8.x verziót igényel. A RackForest nyilvános csomagleírása PHP 8.3-ig sorolja a verziókat. Feltöltés előtt a cPanel **MultiPHP Manager** nézetében ellenőrizd a `krisz-vill.hu` domainhez rendelt PHP-verziót. Ha csak a 8.3-as ág érhető el, a jelenlegi PHP-csomagokkal a kiadás nem indítható. A parancssori Composer a saját PHP-környezetét ellenőrzi. [RackForest webtárhelycsomagok](https://rackforest.com/szolgaltatasok/webtarhely/) · [Domain PHP-verziójának ellenőrzése](https://rackforest.com/tudastar/php-verzio-valtasa-a-tarhelyen-lepesrol-lepesre/)

Az élő domainen a LiteSpeed már Brotli-tömörítéssel küldi a CSS-t és a JavaScriptet. A tárhely meglévő tömörítési beállítása megtartható. A verziózott fájlok böngészőoldali gyorsítótárazását a `public/.htaccess` `mod_headers` blokkja állítja be.

Ha a domain gyökere külön `public_html`, őrizd meg az ott működő `index.php` fájlt, a cPanel PHP-kezelőjét a `.htaccess`-ben, valamint a tárhely saját PHP-beállításait. A projekt alapértelmezett `public/index.php` fájlja közvetlenül a szülőkönyvtárban keresi a Laravel `bootstrap`, `storage` és `vendor` könyvtárait.

## Build a saját gépen

```sh
composer install
npm ci
npm run build
```

A Vite a Composer által telepített Livewire-ból készíti a böngészőben futó JavaScriptet. Livewire-frissítés után is futtasd újra a buildet, és a szerveren ugyanazt a `composer.lock` fájlt használd.

A build két összetartozó eredményt készít:

- `public/build/`: a kész CSS, JavaScript, fontok és manifest;
- `resources/views/partials/build-assets.blade.php`: az aktuális, hash-t tartalmazó fájlnevekre mutató normál `<link>` és `<script type="module">` tagek.

A linkeket a `scripts/generate-build-links.mjs` automatikusan frissíti. A kiszolgált oldal nem olvassa a Vite manifestet, és egy véletlenül feltöltött `public/hot` fájl sem kapcsolja fejlesztőszerverre. A fájlneveket ne írd át kézzel. A CSS-ben lévő fontútvonalak a CSS helyéhez relatívak, ezért alkönyvtárban is működnek.

A sablonok helyben is a buildet használják, ezért CSS- vagy JavaScript-módosítás után futtasd újra az `npm run build` parancsot. A `npm run dev` önmagában nem frissíti a sablonok által betöltött buildet.

## Feltöltés a tárhelyre

1. A `public/build` **teljes mappáját** töltsd fel a domain nyilvános gyökérkönyvtárába, `build` néven. Ha a domain `public_html` mappából szolgál ki, akkor például `public_html/build/assets/...` legyen az útvonal. Ha közvetlenül a Laravel `public` mappájára mutat, akkor ott legyen a `build`.
2. Töltsd fel a csomag `resources/views` könyvtárában található **összes nézetet** a Laravel projekt megfelelő `resources/views` könyvtáraiba. Az új megjelenéshez a főoldal, az aloldalak, az űrlap és a közös komponensek is összetartoznak. A generált `partials/build-assets.blade.php` mindig ugyanabból a buildből származzon, mint a feltöltött CSS és JavaScript. Ha a csomag `public/images`, `public/icons` vagy `public/logo` fájlokat is tartalmaz, ezeket a domain nyilvános könyvtárának megfelelő almappáiba másold.
3. Ha van terminálhozzáférés, a Laravel projekt könyvtárában futtasd: `php artisan view:clear`. Konfigurációváltoztatás után `php artisan config:clear` is szükséges. Terminál nélkül a lefordított `.php` nézetfájlok törölhetők a `storage/framework/views` könyvtárból; magát a könyvtárat tartsd meg.

Először az új buildfájlokat töltsd fel, utána a hozzájuk tartozó generált nézetet. A régi hash-es fájlokat célszerű a korábban megnyitott oldalak számára egy ideig megtartani.

A mobilos képekhez a `public/images` és `public/logo` könyvtárak WebP-fájljait, valamint a `public/favicon.ico` fájlt is töltsd fel. A `public/.htaccess` gyorsítótárazási és tömörítési blokkjait illeszd a tárhely meglévő `.htaccess` fájljába, a tárhelyszolgáltató PHP-beállításainak megőrzésével. A verziózott CSS- és JavaScript-fájlok elvárt `Cache-Control` értéke `public, max-age=31536000, immutable`. Éles környezetben a Laravel hibakeresési beállítása `APP_DEBUG=false`.

Az `APP_URL` az éles cím legyen, például `https://krisz-vill.hu`. Az `ASSET_URL` maradjon üres, ha a fájlokat ugyanaz a domain szolgálja ki; külön CDN esetén annak URL-je adható meg. A sablonok Laravel `asset()` hivatkozásokat használnak, így a kérés domainjét és HTTPS-sémáját, illetve a beállított asset domaint követik.

A teljes Laravel projektet, `.env` fájlt és forráskönyvtárakat ne a nyilvános gyökérbe másold; oda a `public` könyvtár tartalma tartozik.

## Ellenőrzés

A böngésző oldalforrásában a CSS és JavaScript URL-je `build/assets/...` útvonalra mutasson. Ezeknek és a fontoknak `200` választ kell adniuk. A `localhost:5173`, `[::1]:5173`, `@vite/client` és `resources/css/app.css` nem éles asset-URL-ek.

A korábban észlelt hiba:

```text
Vite manifest not found at: /home/kriszvio/kriszvill/public/build/manifest.json
```

A közvetlen linkek megszüntetik ezt a futásidejű manifest-függőséget, de a kész CSS-, JavaScript- és fontfájlokat továbbra is fel kell tölteni a nyilvános `build` mappába.

Hivatalos háttér: [Laravel asset build](https://laravel.com/framework/docs/13.x/vite), [Vite relatív asset-útvonalak](https://vite.dev/guide/build.html#relative-base).
