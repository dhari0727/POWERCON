# Powercon Transmission — Project Notes

WordPress site (theme: Induscity + induscity-child, WPBakery Page Builder, WooCommerce for the product catalog) for Powercon Transmission, a gearbox/geared-motor manufacturer.

## Hard rule: everything must be admin-editable

Whatever is built on this site — homepage sections, About Us, product info, images, any new page — **must be editable by the site owner from wp-admin**, without touching code.

- **Content sections (text, images, cards, grids)**: build them as real WPBakery Page Builder shortcodes (`[vc_row]`, `[vc_column]`, `[vc_column_text]`, `[manufactory_icon_box]`, `[manufactory_section_title]`, etc. — see `wp-content/plugins/induscity-vc-addons/inc/visual-composer.php` for the full shortcode library already registered for this theme). Do **not** hardcode raw `<div>` HTML blocks into `post_content` via one-off PHP scripts — that's not editable through the visual editor and creates dead-end content only a developer can change.
- **Repeating structures with no matching native shortcode** (e.g. the product flip-card grid): wrap them as a proper custom shortcode via `vc_map()` in the child theme, following the same pattern `induscity-vc-addons` already uses for `manufactory_services`/`manufactory_team` — so the owner can add/remove/reorder items and edit their fields through WPBakery's form UI, not by editing PHP.
- **Product data** (Nomenclature, Documentation/Downloads): already solved correctly via Meta Box field groups in `wp-content/themes/induscity-child/inc/meta-boxes.php` — repeatable rows, file uploads, all editable from the WooCommerce product edit screen. Follow this same pattern for any other per-post structured data.
- Custom CSS for new components goes in `wp-content/themes/induscity-child/css/powercon.css`; custom JS in `wp-content/themes/induscity-child/js/powercon.js`. Retire/remove custom CSS classes once a section has been migrated to a real shortcode, to avoid dead code.

Before writing raw HTML into a page, check whether an existing shortcode (core WPBakery or `induscity-vc-addons`) already covers it. Only fall back to custom-mapped shortcodes or `[vc_raw_html]` when nothing native fits — and even then, prefer the `vc_map()` custom-shortcode route over raw HTML so it stays admin-editable.

**Gotcha**: `wp_update_post()` run from a standalone script (no logged-in user context) applies strict KSES filtering and will silently strip `<iframe>` (and other tags not in the default allowed list) from `post_content` on save — the function reports success but the tag is gone. If a script needs to save content containing an iframe (e.g. a Google Maps embed) or similar non-default-allowed HTML, update `$wpdb->posts` directly (`$wpdb->update(...)` + `clean_post_cache()`) instead of `wp_update_post()`.

## Images

Product/facility card tiles are currently placeholder icons (no real product photos yet — the owner will supply them later). When real photos arrive, swap them in via proper `[vc_single_image]` shortcodes (or the `image`/`icon` attribute on `manufactory_icon_box`/`powercon_flip_card`) so the owner can replace them again later from Media Library, not by editing code.

**Homepage hero sliders**: two Revolution Slider modules are in use — `slider-2` (top, id=1) and `slider-3` (bottom, id=2, a duplicate of slider-2 created via direct DB row copy so it kept the working layer/animation config). Both use real stock gear/gearbox photos (uploaded to Media Library, IDs 3947-3951). To change slider images: edit via wp-admin → Slider Revolution UI (not raw SQL — see the gotcha below) or, if scripting, only touch the `image` field inside the `params` JSON column in `wp_revslider_slides` (v6 table; the front-end renders via `front_version=6`, so `wp_revslider_slides7`/`wp_revslider_sliders7` don't need to match for display purposes, though keeping them in sync avoids confusion in the admin UI).

**Gotcha (hard-won earlier this session)**: Revolution Slider data is fragile to hand-edited SQL. A shortcode `variants`-style JSON attribute containing literal `[`/`]`/`"` can break WordPress's shortcode parser if not `rawurlencode()`'d; and a stray leftover empty placeholder row in `wp_revslider_static_slides` (mismatched slide count between v6 and v7 tables) silently breaks the alias lookup with a "Slider with alias ... not found" error that has nothing to do with the alias itself. If a slider ever shows that error after a DB edit, check `SELECT COUNT(*) FROM wp_revslider_slides+wp_revslider_static_slides WHERE slider_id=X` matches `SELECT COUNT(*) FROM wp_revslider_slides7 WHERE slider_id=X` before looking anywhere else.

## Hosting: Hostinger production deployment

- **Live domain**: https://powercontransmission.com — hosted on Hostinger (hPanel), `public_html` is the webroot.
- **Local dev**: this XAMPP install at `c:\xampp\htdocs\induscity` (DB name `induscity`, `http://localhost/induscity`) is the working/dev copy. **We build and test everything locally first**, then push to production.
- **Workflow for shipping changes to prod**: after changes are verified locally, migrate the affected files/DB rows to Hostinger. For DB content, run the URL-rewrite fix (localhost → powercontransmission.com, several encodings needed: plain, `urlencode`, double-`urlencode` for shortcode `vc_link` attrs inside `param_group` JSON, and JSON-escaped-slash form `http:\/\/localhost\/...` used by Revolution Slider tables and WooCommerce transients) before importing into the production DB — never import a raw local DB dump as-is. See `C:\xampp\htdocs\induscity_deploy\` for the migration scripts built for this (kept locally, not part of the deployed site).
- **wp-config.php differs between environments** — production uses Hostinger's DB credentials (`u784752171_powercon_db` / `u784752171_root`) and forces `WP_HOME`/`WP_SITEURL` + HTTPS; local uses XAMPP's `root`/no-password MySQL on port 3306. Never overwrite one environment's `wp-config.php` with the other's.
- **Production `.htaccess`** needs the standard WordPress rewrite block (RewriteBase `/`) for pretty permalinks to work — Hostinger's default install may not include it after a fresh file upload; regenerate `wp_options.rewrite_rules` (delete the row, WP regenerates on next load) after any permalink-affecting migration.
- Debug mode: `WP_DEBUG` is `false` on production, `true` locally — keep it that way; never enable debug display on the live site.

## Housekeeping to do on production (Hostinger)

- **Daily backups**: enable via hPanel's backup feature so the live site/DB is backed up automatically, not just relying on our local dev copy.
- **Image optimization**: install a WebP-conversion plugin (e.g. via Hostinger's built-in optimizer or a WP plugin) to reduce page weight/latency once real photos are added.
- **Plugin cleanup**: deactivate any WordPress plugins not actually in use on the live site to reduce attack surface and load time — audit against what's actually referenced in theme code before deactivating anything.
