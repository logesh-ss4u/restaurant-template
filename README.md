# Restaurant – One page responsive template (TYPO3 13 LTS / 14 LTS)

One page responsive template for restaurants, bakeries, small businesses and startups.

Version 2.x is a port of version 1.0.0 (TYPO3 8.7 / 9.5) to **TYPO3 13.4 LTS and 14.3 LTS**.
Since 2.1.0 the booking form uses the TYPO3 core form framework (EXT:form) instead of powermail.

| Requirement | Version |
|---|---|
| TYPO3 | 13.4.x or 14.3.x |
| PHP | 8.2 – 8.5 |
| fluid_styled_content, rte_ckeditor, form | from the TYPO3 core |

Optional extensions used by the demo site:

| Extension | Used for | TYPO3 13.4 | TYPO3 14.3 |
|---|---|---|---|
| `clickstorm/go-maps-ext` | Map (replaces cbgooglemaps) | ^8.1 | ^8.1 |
| `clickstorm/cs-seo` | SEO fields | ^9 | ^10 |

The template works without them: their content elements simply render nothing.

> **IMPORTANT – fresh installations only.** On the first setup TYPO3 imports the demo
> data from `ext_tables_static+adt.sql` and **empties the tables** `pages`,
> `tt_content`, `sys_file`, `sys_file_metadata`, `sys_file_reference`,
> `sys_template` and the `tx_restauranttemplate_*` tables before. Never install it
> into a site that already has content. TYPO3 re-imports this file whenever its
> content changes, so do not edit it (or delete it) once you started to work with the site.

## Installation

Install TYPO3 first (with or without "create site"), then add the template.

### Composer mode (recommended)

Put the extension into a local path repository, e.g. `packages/restaurant_template`:

```bash
composer config repositories.local path 'packages/*'
composer require restaurant_template/restaurant_template:@dev
# optional:
composer require clickstorm/go-maps-ext

vendor/bin/typo3 extension:setup
vendor/bin/typo3 cache:flush
```

### Classic mode (Extension Manager)

1. Upload `restaurant_template_2.1.0.zip` in *Admin Tools > Extensions* (or copy the
   folder to `typo3conf/ext/restaurant_template`) and activate it.
2. Run `vendor/bin/typo3 extension:setup` (or `typo3/sysext/core/bin/typo3 extension:setup`).
   This writes the site configuration (see below).

### What the setup does

* imports the demo pages and content and copies the demo images to
  `fileadmin/restaurant_template/`,
* writes the site configuration from `Initialisation/Site/restaurant-template/config.yaml`.
  A site created by the TYPO3 installer is replaced: its `base` (your domain) is kept
  and its placeholder `setup.typoscript` is renamed to `setup.typoscript.bak`,
* when go_maps_ext is installed (now or later): imports the demo map record
  (`Initialisation/Data/go_maps_ext.php`) and adds its site set `clickstorm/go-maps-ext`.

Google Maps needs your own API key: *Site Management > Settings* or TypoScript
constant `plugin.tx_gomapsext.settings.apiKey`.

## Booking form (EXT:form)

* Form definition: `Resources/Private/Forms/Booking.form.yaml` (fields: first/last name,
  e-mail, phone, date, time, persons). Content element "Form" (uid 15) on the home page.
* **Change the receiver address** (`restaurant@test.com`): in the form definition
  (finisher `EmailToReceiver`) or in the content element, tab *Plugin* >
  *Override finisher settings*. Reply-To of the mail is the guest's address.
  TYPO3 must be able to send mails (*Admin Tools > Settings > Configure mail*).
* The form set `Configuration/Form/RestaurantTemplate/config.yaml` allows forms from
  `EXT:restaurant_template/Resources/Private/Forms/`. TYPO3 14 discovers it automatically;
  on TYPO3 13.4 it is registered via TypoScript (`Form.typoscript`, `ext_localconf.php`).
* Forms in extension folders are read-only in the *Forms* module. To edit the form there,
  duplicate it in the module and select the copy in the content element.
* Look: `Resources/Public/Css/form.css` (field widths via the classes `rt-field-half`,
  `rt-field-third`, `rt-clear` in the form definition).

## Integration

* **Site set** `restaurant-template/site` (recommended) – provides TypoScript and
  page TSconfig (backend layouts, CKEditor preset). Depends on `typo3/fluid-styled-content`
  and `typo3/form`.
* Alternatively for `sys_template` based sites: static TypoScript "Restaurant Template"
  (includes fluid_styled_content and form) and page TSconfig "Restaurant Template"
  (page properties > Resources). Do not combine both.
* Constants (`Configuration/TypoScript/Main/constants.typoscript`):
  `plugin.tx_restauranttemplate.settings.homePageUid` (page with the logo, used on the
  404 page, default `2`), template path overrides, meta tags.
* Backend layouts `restaurant_template_default` (home page) and `restaurant_template_Error` (404 page),
  columns with identifiers (required from TYPO3 15).
* 404 handling: site configuration `errorHandling` shows page 8.

## Changes in 2.1.0

* Booking form: powermail (no public release for TYPO3 14) replaced by the TYPO3 core
  form framework. Same fields and look; works on TYPO3 13.4 and 14.3 without extra extension.
  powermail is no longer used by the template (its demo records were removed).
* Backend layout columns have identifiers (deprecation in TYPO3 14).
* **Updating an installation of 2.0.0:** the demo data (`ext_tables_static+adt.sql`)
  changed, so TYPO3 imports it again on the next `extension:setup` and **replaces pages
  and content**. Only update test/demo installations this way. For a site with real
  content, keep your data: back up the database first, or only copy the changed files
  (form definition, `form.css`, TypoScript, TSconfig) and create the form element yourself.

## Changes compared to 1.0.0 (TYPO3 8.7 / 9.5)

* `composer.json` added, `ext_emconf.php`: TYPO3 `13.4–14.3`, PHP `8.2–8.5`;
  powermail / cbgooglemaps / cs_seo are no longer dependencies; bundled copies
  of these extensions (`Initialisation/Extensions`) removed.
* Map: `cbgooglemaps` (last release for TYPO3 11) replaced by `go_maps_ext`.
  The Google API key that was stored in the demo data was removed.
* TCA (Mask export) rewritten: `cruser_id`, `dividers2tabs`, `interface`, `searchFields`,
  `t3ver_label`, `requestUpdate`, `versioning_followPages` removed; FAL fields →
  `type=file`, links → `type=link`; system columns created by TYPO3 from `ctrl`;
  `ctrl.security.ignorePageTypeRestriction` instead of `allowTableOnStandardPages()`
  (`ext_tables.php` removed).
* Content elements registered with `addTcaSelectItem()` in an own group (new content
  element wizard generated from TCA), core icons instead of the removed FontAwesome icon provider.
* `ext_tables.sql`: only the inline relation fields; all other columns and the child
  tables are created from TCA.
* Backend preview: the removed `tt_content_drawItem` hook (`PageLayoutView`) is replaced
  by `Classes/Preview/ContentPreviewRenderer.php` (TCA `previewRenderer`).
* TypoScript: `.typoscript` files with `@import`, site set, `database-query` / `files` /
  `menu` data processors; removed settings (realurl, `linkVars`, `uniqueLinkVars`,
  `renderCharset`, `pageNotFound_handling`, ...); dead `restauranttemplate_skillsclients` setup removed.
* Page TSconfig: `.tsconfig` files, `RTE.default.preset = restaurant_template`.
* Fluid: hard coded `typo3conf/ext/...` image paths replaced by `f:uri.resource`
  (works in composer mode), invalid `f:image` arguments fixed, hard coded page uids removed.
* RTE preset migrated to CKEditor 5.
* Demo data migrated to the TYPO3 13/14 schema (portable SQL for MySQL/MariaDB,
  PostgreSQL and SQLite), deleted/workspace/processed-file records removed, page slugs
  added, plugins migrated from `list_type` to CTypes (`form_formframework`, `gomapsext_show`).

## Notes

* The content elements "Contact info" (colPos 4) and "Opening hours" (colPos 5) exist in
  the demo data but – as in 1.0.0 – are not part of the backend layout and not rendered.
  They are listed as "unused" in the Page module.
* Tested on TYPO3 13.4.39 and 14.3.11 (SQLite) with go_maps_ext 8.1.0, including
  submitting the booking form (validation, confirmation message, e-mail to the receiver).
* The remaining TYPO3 14 deprecation notices in the log come from go_maps_ext 8.1.0.
