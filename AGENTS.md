# AGENTS.md

Guidance for OpenCode sessions in this repo. Acme Fix Images regenerates
WordPress thumbnail sizes for existing media (all sizes or selected
images/post types); it never deletes media. Settings live in the single
`acme_fix_images_options` option (`ACME_FIX_IMAGES_OPTION_NAME`); core
media-size options (`{size}_size_w/h/crop`) are read-only inputs.

## Build & verify

- JS admin build uses wp-scripts (`npm run build:admin`, output
  `build/admin/`); `npm run deploy` = build + placeholder replacement +
  JS string POT + PHP POT + copy to `deploy/`. ATRC placeholders in build
  output are guarded in CI — keep build artifacts generated, not hand-edited.
- Tests: `php tests/run.php` (dependency-free stub runner; notices are
  promoted to failures). CI also lints on PHP 7.2 and 8.6.
- Text domain is the plugin slug `acme-fix-images`. Distribution staging is
  an allowlist (`admin assets build includes` + main files) — new top-level
  shipped files must be added to the staging step in `deploy.yml`.
  `languages/translation-js.php` is a string-extraction stub (never
  executed at runtime); keep it syntactically valid PHP.
- Plugin Check: shipped-code errors must be 0; findings in `tests/`,
  `.github/`, and dotfiles are not shipped.

## Releasing a version

Bump in: `acme-fix-images.php` (`Version:` header +
`ACME_FIX_IMAGES_VERSION`), `package.json` (+ lockfile roots via
`npm version X.Y.Z --no-git-tag-version` — never blanket-replace lockfile
version strings), `readme.txt` (`Stable tag:` + top `== Changelog ==`),
`tests/run.php` assertions, POT `Project-Id-Version`. `Tested up to` is
readme-only. Keep security changelog entries vague.

Release flow: branch `fix/X.Y.Z-hotfix` → PR → merge to `main` first, then
tag `vX.Y.Z` on a `main` commit (deploy guard enforces ancestry). Deploy is
release-triggered: publish a non-prerelease GitHub Release
(`wordpress-org` environment + `v*` tag policy; `SVN_USERNAME`/`SVN_PASSWORD`
repo secrets). Dry-runs (`workflow_dispatch`, `ref=<tag>`,
`dry_run=true`) never commit to SVN. **Attach the built ZIP + `.sha256` to
the Release** — the deploy job downloads the asset from the Release.
