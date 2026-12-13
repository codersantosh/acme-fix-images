=== Acme Fix Images - Regenerate Thumbnails ===
Contributors: acmethemes, codersantosh
Donate link: https://www.acmethemes.com/
Tags: regenerate-thumbnails, post-thumbnails, featured images, image crop
Requires at least: 6.5
Requires PHP: 7.2
Tested up to: 7.2
Stable tag: 2.0.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Fix image sizes after you have changed image sizes from Media Settings. Ensure your images display consistently across your website.

== Description ==

Regenerate Thumbnails - Acme Fix Images is a handy WordPress plugin designed to resolve issues related to image thumbnail sizes. If you've recently adjusted image sizes in your Media Settings or encountered display problems due to improper thumbnail sizes, this plugin can help you ensure consistency and proper display of images across your website.

1. Log in to your WordPress admin panel.
2. Navigate to Appearance => Acme Fix Images.
3. Select the image sizes and options you wish to fix.
4. Click "Fix All Images" to regenerate thumbnails according to your chosen sizes.

== Installation ==

There are two ways to install the plugin:

1. Upload the plugin's zip file via Dashboard -> Plugins -> Add New -> "Upload Plugin".
2. Extract the plugin folder and place it in the "/wp-content/plugins/" directory.

After installation, activate the plugin through the 'Plugins' menu in WordPress.

== Frequently Asked Questions ==

= What is the purpose of this plugin? =

Regenerate Thumbnails - Acme Fix Images is developed to address image size issues, particularly after adjusting image sizes in Media Settings. It ensures your images display consistently across your website.

= Why would I need to regenerate thumbnails? =

There are several reasons why you might need to regenerate thumbnails. These include switching themes, encountering issues with images not displaying correctly due to improper thumbnail sizes, and fixing image sizes after you have changed image sizes from Media Settings. Regenerating thumbnails ensures consistency and proper display of images across your website.

== Screenshots ==

1. Dashboard - Acme Fix Images
2. Dashboard - Delete all old images sizes
3. Dashboard - Featured Image Only and Post Types
4. Dashboard - Image Regenerate Process
5. Edit page - Image Regenerate Completed


== Changelog ==

= 2.0.6 – 2026-12-12 =
* Added: uninstall.php removes the plugin's own settings option on uninstall. Deactivation still preserves settings.
* Fixed: Hardened the JS translation string file (direct-access guard, translators comments).

= 2.0.5 – 2026-12-09 =
* Fixed: Image regeneration settings endpoint validates all inputs — missing, non-scalar, or wrongly-typed parameters now return a 400 JSON error instead of PHP warnings or a fatal TypeError, and unknown attachment IDs no longer report a false success. Trailing commas in function calls (a PHP 7.3+ syntax) were also removed so the declared PHP 7.2 minimum is real.
* Fixed: Attachment metadata generation no longer warns when a selected size has no crop setting (falls back to the size's configured crop), and missing attachments/thumbnail dimensions are handled safely.
* Fixed: The single-image "Fix Images" button on the media screen only reports success when the regenerated attachment is actually returned.
* Fixed: Admin menu/settings links no longer warn if the white-label filter omits menu info.
* Changed: Minimum requirements declared honestly — WordPress 6.5+ and PHP 7.2+ for this plugin (previously WordPress 5.0 with no PHP requirement). Note Advanced Import 2.0.0+, used by the companion demo-import flow, itself requires PHP 7.4+. Tested up to WordPress 7.2.
* Added: Direct-access guards on remaining include files.

= 2.0.4 =
* Added: WordPress latest compatibility
* Fixed: Resolved issue with translation function preload

= 2.0.3 =
* Added: Tested with the latest WordPress
* Added: RTL support
* Updated: Contributors
* Updated: [Atomic CSS](https://github.com/codersantosh/atomic-css)
* Updated: npm packages
* Fixed: Admin Notices Hidden by Sticky Header on Plugin Settings Page


= 2.0.2 =
- Added: Plugin Settings menu.
- Updated: Limited image information to a maximum of 100, with the latest appearing first.
- Fixed: Resolved async/await JavaScript issues by reverting to an earlier version of wp-scripts.

= 2.0.1 =
- Updated: readme and info

= 2.0.0 =
- Rewrite using [ATRC](https://github.com/codersantosh/atrc) and [WP React Plugin Boilerplate](https://github.com/codersantosh/wp-react-plugin-boilerplate)
- Added a few features
- Added security and permissions

= 1.0.0 =
- Initial release.