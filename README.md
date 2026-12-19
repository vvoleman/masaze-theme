# Anna Lou – bloková šablona

FSE šablona pro masazeusti.cz. Design: Claude Design canvas (homepage „Původní homepage, zmodernizovaná“ + šablony).

- Vlastní bloky v `src/blocks/*` (block.json, `@wordpress/scripts`), build do `build/blocks` s manifestem.
- Barvy, písma a rozvržení v `theme.json`. Písma se budou hostovat lokálně (žádné Google Fonts CDN).
- Vývoj běží v repu [masaze-devenv](https://github.com/vvoleman/masaze-devenv) (`make up`, `make build`, `make check`).
- Release: `composer release` → `dist/annalou-<verze>.zip`.
