# Plán implementace šablony

Cíl: FSE bloková šablona podle `docs/DESIGN.md`, homepage plně upravitelná v Gutenbergu, vlastní bloky, silný důraz na bezpečnost (escapování výstupu, sanitizace vstupu, capability checky, nonce, žádné inline uživatelské HTML bez `wp_kses`).

## 1. Údaje salonu v administraci (konfigurovatelné kontakty)

Vojtěch chce mít telefon, e-mail, adresu, otevírací dobu apod. upravitelné v administraci a ideálně propsané i do WooCommerce.

- Stránka **Vzhled → Údaje salonu** (capability `manage_options`), Settings API, jedna option `annalou_site` (pole), `register_setting` se `sanitize_callback` a `show_in_rest` se schématem.
- Pole: název/provozovatel, IČO, telefon, e-mail, ulice, PSČ, město, patro/poznámka k cestě, otevírací doba (řádky „den(y) – čas“, + poznámka „Objednávejte se ideálně týden předem“), URL rezervací, Facebook, Instagram, odkaz na mapu.
- Jediný přístupový bod v PHP: `AnnaLou\Theme\SiteInfo::get( 'phone' )` s výchozími hodnotami z dnešního webu.
- **Block Bindings API**: zdroj `annalou/site-info` (`register_block_bindings_source`), aby šlo v šablonách i v editoru navázat core odstavce/tlačítka/nadpisy na údaje (`{"source":"annalou/site-info","args":{"key":"phone"}}`). Tlačítko „Zavolat“ → `tel:` odkaz.
- Dynamické bloky tam, kde binding nestačí: `annalou/opening-hours`, `annalou/contact-card` (kontaktní blok v patičce), `annalou/topbar`.
- **WooCommerce**: při uložení (pokud je Woo aktivní) synchronizovat adresu obchodu (`woocommerce_store_address`, `_city`, `_postcode`, země CZ) a do patičky e-mailů (`woocommerce_email_footer_text` filtr) dát telefon/e-mail/adresu. Plugin poukazů si údaje vezme přes filtr `annalou_vouchers/site_info` – šablona ho naplní (plugin zůstane samostatný a funguje i bez šablony).

## 2. Základ šablony

- Fonty Montserrat (300, 400, 600, 700) a Open Sans (400, 600, 700) lokálně ve `assets/fonts` (woff2, latin + latin-ext kvůli češtině), deklarované v `theme.json` → `fontFace`.
- `theme.json`: paleta, gradient záhlaví, velikosti písma, spacing škála, styly tlačítek, odkazů, nadpisů, bloků (žádná kurzíva).
- Šablonové části: `header` (topbar + lišta s logem, navigace, košík `woocommerce/mini-cart`, Rezervace), `footer` (kontaktní blok + spodní lišta), `page-header` (gradient, drobečky, oblouk).

## 3. Homepage z bloků

Šablona `front-page.html` složená z patternů a vlastních bloků tak, aby se vše dalo upravit v editoru:
`annalou/hero` (existuje), sekce „Nabízíme vám **thajské** masáže“ (3 kulaté fotky), služby, magenta sekce Dárkové poukazy, atd. – podle `design/html/Modernizace.html`. Opakovatelné části jako patterny v `patterns/` (kategorie Anna Lou), ne natvrdo.

## 4. Podstránky

`page.html`, `page-cenik` (pattern tabulky ceníku), `page-masaze` (pattern výpisu služeb), kontakt, `home.html` (novinky), `single.html`, `404.html` (bez vyhledávání), `archive.html`, `search.html` (jednoduchá).

## 5. WooCommerce

Blokové šablony Woo: `archive-product.html`, `single-product.html` (náhled poukazu, výběr délky, pole „Pro koho“ – to pole a jeho logika patří do pluginu, šablona jen styl), `page-cart.html`, `page-checkout.html`, `order-confirmation.html`. Styly podle návrhů, FAQ pattern na detailu.

## 6. Kontrola

- `make check` zelený (PHPCS WordPress + Security, PHPStan 8, testy).
- Playwright: smoke pro každou šablonu + vizuální porovnání se `design/screens` (screenshot 1440 px, ruční kontrola rozdílů).
- Responsivita: 390 px a 768 px – v návrzích není mobil, drž se stejného stylu (hamburger menu, sloupce pod sebe).
