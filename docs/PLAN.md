# Plán implementace šablony

Cíl: FSE bloková šablona podle `docs/DESIGN.md`, homepage plně upravitelná v Gutenbergu, vlastní bloky, silný důraz na bezpečnost (escapování výstupu, sanitizace vstupu, capability checky, nonce, žádné inline uživatelské HTML bez `wp_kses`).

## 1. Údaje salonu v administraci (konfigurovatelné kontakty)

Vojtěch chce mít telefon, e-mail, adresu, otevírací dobu apod. upravitelné v administraci a ideálně propsané i do WooCommerce.

Hotovo v samostatném base pluginu [masaze-core](https://github.com/vvoleman/masaze-core) (`vt-core`), ne v šabloně: údaje firmy jsou podle pravidel WordPressu „plugin territory“, nesmí zmizet při změně šablony a plugin poukazů nemá záviset na šabloně.

- **Nastavení → Údaje provozovny**, option `vvoleman_core_site_info`, Block Bindings zdroj `vvoleman-core/site-info`, bloky `vvoleman-core/topbar`, `vvoleman-core/opening-hours`, `vvoleman-core/contact-card`, propojení s WooCommerce a filtr `vvoleman_vouchers/site_info`.
- Šablona v PHP na pluginu nezávisí: v patternech a šablonách jen používá jeho bloky a vazby (`{"source":"vvoleman-core/site-info","args":{"key":"phone"}}`). Bez pluginu se bloky nevykreslí a navázaná tlačítka mají statický text a odkaz z patternu.

## 2. Základ šablony

- Fonty Montserrat (300, 400, 600, 700) a Open Sans (400, 600, 700) lokálně ve `assets/fonts` (woff2, latin + latin-ext kvůli češtině), deklarované v `theme.json` → `fontFace`.
- `theme.json`: paleta, gradient záhlaví, velikosti písma, spacing škála, styly tlačítek, odkazů, nadpisů, bloků (žádná kurzíva).
- Šablonové části: `header` (topbar + lišta s logem, navigace, košík `woocommerce/mini-cart`, Rezervace), `footer` (kontaktní blok + spodní lišta), `page-header` (gradient, drobečky, oblouk).

## 3. Homepage z bloků

Šablona `front-page.html` složená z patternů a vlastních bloků tak, aby se vše dalo upravit v editoru:
`vvoleman-theme/hero` (existuje), sekce „Nabízíme vám **thajské** masáže“ (3 kulaté fotky), služby, magenta sekce Dárkové poukazy, atd. – podle `design/html/Modernizace.html`. Opakovatelné části jako patterny v `patterns/` (kategorie Anna Lou), ne natvrdo.

## 4. Podstránky

`page.html`, `page-cenik` (pattern tabulky ceníku), `page-masaze` (pattern výpisu služeb), kontakt, `home.html` (novinky), `single.html`, `404.html` (bez vyhledávání), `archive.html`, `search.html` (jednoduchá).

## 5. WooCommerce

Blokové šablony Woo: `archive-product.html`, `single-product.html` (náhled poukazu, výběr délky, pole „Pro koho“ – to pole a jeho logika patří do pluginu, šablona jen styl), `page-cart.html`, `page-checkout.html`, `order-confirmation.html`. Styly podle návrhů, FAQ pattern na detailu.

## 6. Kontrola

- `make check` zelený (PHPCS WordPress + Security, PHPStan 8, testy).
- Playwright: smoke pro každou šablonu + vizuální porovnání se `design/screens` (screenshot 1440 px, ruční kontrola rozdílů).
- Responsivita: 390 px a 768 px – v návrzích není mobil, drž se stejného stylu (hamburger menu, sloupce pod sebe).
