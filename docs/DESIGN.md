# Design – podklady pro implementaci

Zdroj: Claude Design canvas (schváleno Vojtěchem 2026-12-19). Tady je statický export:

- `design/html/*.html` – statické stránky (otevři v prohlížeči; obrázky v `design/html/assets/`). Přesné CSS hodnoty čti odsud.
- `design/screens/*.jpg` – celostránkové screenshoty 1440 px (Woo-poukaz-varianty 1700 px) pro vizuální porovnání.
- `design/source/*.py` – generátory, ze kterých boardy vznikly (`common.py` = sdílené CSS, hlavička, patička, záhlaví).

| Soubor | Co to je |
|---|---|
| Modernizace | **Homepage** (k implementaci) |
| Sablona-masaze | Seznam masáží (8 služeb, kulaté fotky, filtr) |
| Sablona-cenik | Ceník (tabulka + sidebar storno / poukazy / permanentky) |
| Sablona-stranka | Obecná stránka (obsah Kurzy) |
| Sablona-kontakt | Kontakt |
| Sablona-novinky / Sablona-prispevek | Blog výpis / detail |
| Sablona-404 | 404 (bez vyhledávání) |
| Woo-obchod / Woo-detail | Výpis poukazů / detail poukazu s náhledem a FAQ |
| Woo-kosik / Woo-pokladna / Woo-dekujeme | Košík (+ mini košík, prázdný), pokladna (jen převod), děkovací stránka s QR a VS |
| Woo-emaily-pdf, Woo-poukaz-varianty | E-maily a PDF poukaz – patří do pluginu vvoleman-vouchers (repo masaze-vouchers) |

## Závazná pravidla vzhledu (Vojtěchův vkus)

- Bílý základ, magenta `#C2187A` jen na tlačítka, odkazy a akcenty; logo magenta `#DE2588`; světle růžová `#FDF3F8` pro střídání sekcí; tmavá `#1E1A1C` pro kontaktní blok a patičku.
- Nadpisy **Montserrat** (300 + jedno slovo 700, případně v magenta „boxu“), text **Open Sans**. Fonty hostovat lokálně (žádné Google Fonts CDN).
- **Žádná kurzíva nikde.** Žádné „umělecké“ serify, žádné zemité barvy.
- **Nikde oddělovač „·“** (ani v šabloně, blocích, e-mailech). Návrh ho místy používá; místo něj vždy layout: samostatné položky s mezerou (flex `gap`), řádky, tabulka.
- Hranaté prvky (bez zaoblení), jen tlačítka mají zaoblení 6 px (jako v návrhu Modernizace), plná tlačítka, vzdušně, málo prvků („přeplácané“ je hlavní výtka).
- Hero homepage: fotka přes celou šířku, tmavý přechod, text vlevo, spodní hrana jako oblouk z loga (SVG viz blok `vvoleman-theme/hero`).
- Záhlaví podstránek: **malé**, gradient tmavá → magenta, **bez fotky**, drobečková navigace, oblouk 60 px.
- Hlavička: tenký tmavý pruh (adresa, otevírací doba, telefon), pod ním bílá lišta s logem, menu VELKÝMI písmeny, ikona košíku s počtem, tlačítko „Rezervace“ (externí rezervace.masazeusti.cz).
- Patička: na všech stránkách stejná a vysoká (ne jednořádková), podle původního webu. Tmavý blok se záložkou „Zůstaňte v kontaktu“ (kontakt, otevírací doba, rychlé odkazy), pod ním tmavší pruh s logem a právními odkazy.
- Masáže (název, krátký popis, ceny podle délky, fotka) se píšou **jen u produktů WooCommerce** v kategorii Masáže. Úvodní stránka (doporučené produkty), stránka Masáže i Ceník je čtou přes Product Collection a bloky z masaze-core; nic se neopisuje ručně.
- WooCommerce: bez bloku „Jak nákup funguje“, bez seznamů s fajfkami (informace jako FAQ dole na detailu), platba jen převodem.
- Fotky v návrhu jsou ilustrační (vodoznak); na živém webu budou jiné.
