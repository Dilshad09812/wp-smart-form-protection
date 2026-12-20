=== WP Smart Form Protection ===
Tags: spam, honeypot, contact form, comments, form protection
Requires at least: 6.0
Tested up to: 6.0
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight honeypot spam protection for WordPress comments, Contact Form 7, and Elementor Pro forms. No CAPTCHA or external services.

== Description ==

WP Smart Form Protection adds a hidden honeypot field to supported forms. Legitimate visitors do not see or complete the field. If a submission arrives with the field completed, the plugin treats it as spam.

Features:

* Automatic protection for WordPress comment forms
* Automatic protection for Contact Form 7 forms
* Elementor Pro Forms validation with a manually added hidden field
* No CAPTCHA or third-party service
* No external API calls
* No tracking or analytics
* No additional database tables or stored submission data
* Accessible hiding and password-manager ignore attributes
* Developer filters and a spam-detected action hook

This plugin provides one layer of spam protection. It will not stop every bot or human-submitted spam.

Elementor Pro setup: add a Hidden field to each form, set its ID exactly to `wpsfp_honeypot`, and leave its default value empty.

== Installation ==

1. Upload the plugin ZIP through Plugins > Add New Plugin > Upload Plugin, or upload the `wp-smart-form-protection` folder to `/wp-content/plugins/`.
2. Activate WP Smart Form Protection through the Plugins screen in WordPress.
3. WordPress comment forms and Contact Form 7 forms are protected automatically.
4. For Elementor Pro, add a Hidden field with ID `wpsfp_honeypot` and an empty default value to each form.

== Frequently Asked Questions ==

= Will this stop all spam? =

No. A honeypot catches bots that complete hidden fields. More sophisticated bots may avoid the field, and human-submitted spam will not be detected by this method.

= Do visitors need to solve a CAPTCHA? =

No. Legitimate visitors should not see or interact with the honeypot field.

= Does the plugin send data to a third party? =

No. Validation happens on your WordPress site. The plugin does not set cookies, track visitors, store submissions, or create database tables.

= Why is Elementor setup manual? =

Elementor Pro form fields are defined individually in each form. Adding a hidden field with the exact ID `wpsfp_honeypot` tells the plugin which field to validate.

= What happens if the Elementor field ID is wrong? =

The plugin will not find the honeypot field and will not block submissions for that form. Check that the ID is exactly `wpsfp_honeypot` and that its default value is empty.

== Changelog ==

= 1.1.0 =
* Added automatic Contact Form 7 honeypot protection.
* Improved Elementor validation safety and setup documentation.
* Improved honeypot accessibility and autofill resistance.
* Added developer filters and a spam-detected action hook.
* Added WordPress and PHP requirement headers.
* Added automated PHP syntax and repository consistency checks.
* Rewrote project documentation.

= 1.0.0 =
* Initial release with WordPress comment honeypot protection and basic Elementor validation.

== Upgrade Notice ==

= 1.1.0 =
Adds Contact Form 7 protection, safer Elementor validation, developer hooks, and improved documentation. Test on staging before updating an important site.
