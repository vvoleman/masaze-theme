# Anna Lou – bloková šablona

FSE šablona pro masazeusti.cz. Design: Claude Design canvas (homepage „Původní homepage, zmodernizovaná“ + šablony).

- Údaje salonu (kontakty, otevírací doba) a bloky s nimi dodává plugin [masaze-core](https://github.com/vvoleman/masaze-core). Šablona bez něj funguje, jen se tyto bloky nevykreslí.
- Vlastní bloky v `src/blocks/*` (block.json, `@wordpress/scripts`), build do `build/blocks` s manifestem.
- Barvy, písma a rozvržení v `theme.json`. Písma se budou hostovat lokálně (žádné Google Fonts CDN).
- Vývoj běží v repu [masaze-devenv](https://github.com/vvoleman/masaze-devenv) (`make up`, `make build`, `make check`).
- Release: `composer release` → `dist/vvoleman-masaze-<verze>.zip`.
