# WP Smart Form Protection

Lightweight honeypot spam protection for WordPress comments, Contact Form 7, and Elementor Pro forms — without CAPTCHA puzzles, external APIs, tracking, or extra database tables.

[![PHP lint](https://github.com/Dilshad09812/wp-smart-form-protection/actions/workflows/php-lint.yml/badge.svg)](https://github.com/Dilshad09812/wp-smart-form-protection/actions/workflows/php-lint.yml)
[![License: GPL v2 or later](https://img.shields.io/badge/license-GPL--2.0--or--later-blue.svg)](LICENSE)

## Why this plugin?

Automated bots often complete every field they find in a form. WP Smart Form Protection adds a field that legitimate visitors do not see or use. If a submission arrives with that field completed, the plugin treats it as spam.

It is intentionally small and focused. It will not stop every form of spam, and it is not a replacement for keeping WordPress, themes, and plugins updated. It can, however, provide a privacy-friendly first layer of protection without asking visitors to solve a CAPTCHA.

## Features

- Automatic honeypot protection for WordPress comment forms
- Automatic honeypot protection for Contact Form 7 forms
- Elementor Pro Forms validation with a manually added hidden field
- No CAPTCHA or third-party service
- No external API calls
- No tracking or analytics
- No additional database tables or stored submission data
- Accessible hiding: removed from keyboard and assistive-technology navigation
- Password-manager ignore attributes to reduce accidental autofill
- Developer filters and a spam-detected action hook
- GPL-2.0-or-later open-source license

## Supported forms

| Form type | Setup required |
| --- | --- |
| WordPress comments | None after plugin activation |
| Contact Form 7 | None after plugin activation |
| Elementor Pro Forms | Add one hidden field with ID `wpsfp_honeypot` to each form you want to protect |

Other form builders are not currently supported.

## Requirements

- WordPress 6.0 or newer
- PHP 7.4 or newer

## Installation

### Install from the release ZIP

1. Download `wp-smart-form-protection-1.1.0.zip` from the repository's GitHub Releases page when the release is published.
2. In WordPress admin, go to **Plugins → Add New Plugin → Upload Plugin**.
3. Choose the ZIP file and select **Install Now**.
4. Activate **WP Smart Form Protection**.

### Install from GitHub source

1. Download or clone this repository.
2. Make sure the plugin folder is named `wp-smart-form-protection`.
3. Upload that folder to `wp-content/plugins/`.
4. Activate **WP Smart Form Protection** from **Plugins** in WordPress admin.

Do not upload the repository ZIP directly if it contains an extra top-level folder such as `wp-smart-form-protection-main`; WordPress expects the plugin folder itself. The release ZIP is packaged correctly for upload.

## Form setup

### WordPress comments

No configuration is needed. After activation, the plugin adds the honeypot to the standard WordPress comment form and rejects submissions that complete it.

### Contact Form 7

No configuration is needed. After activation, the plugin appends the honeypot to Contact Form 7 forms and marks a submission as spam if the field is completed.

If you prefer to place the field yourself, add a text field named `wpsfp_honeypot` inside a visually hidden wrapper in the form template. The plugin recognises that field name and will not add a duplicate automatic field when it is already present.

### Elementor Pro Forms

Elementor fields are configured per form, so add the honeypot manually:

1. Edit the page or template containing the Elementor Pro form.
2. Select the Form widget.
3. Add a new field.
4. Set the field type to **Hidden**.
5. Set the field ID exactly to `wpsfp_honeypot`.
6. Leave the default value empty.
7. Save or update the page.

Repeat this for each Elementor form you want to protect. If the hidden field is missing, the plugin does not block that form.

## Privacy

WP Smart Form Protection:

- does not contact external services;
- does not set cookies;
- does not track visitors;
- does not store form submissions;
- does not create database tables; and
- only checks whether the honeypot field was completed.

Your site's other plugins, themes, hosting, and form tools may have their own privacy behaviour.

## Developer hooks

Disable protection for a specific integration:

```php
add_filter( 'wpsfp_enable_comment_protection', '__return_false' );
add_filter( 'wpsfp_enable_contact_form_7_protection', '__return_false' );
add_filter( 'wpsfp_enable_elementor_protection', '__return_false' );
```

Change the comment rejection message:

```php
add_filter( 'wpsfp_comment_spam_message', function () {
    return 'Your comment could not be submitted.';
} );
```

React when spam is detected. The context is `comment`, `contact-form-7`, or `elementor`:

```php
add_action( 'wpsfp_spam_detected', function ( $context ) {
    // Add your own logging or monitoring here.
} );
```

The plugin does not log submissions by default.

## Compatibility and testing status

Version 1.1.0 includes automated PHP syntax checks in GitHub Actions and repository consistency checks. It has not yet had a formal security audit, and compatibility reports from real WordPress sites are welcome.

Before using any new plugin version on an important site, test it on staging and keep a current backup.

## Frequently asked questions

### Will this stop all spam?

No. A honeypot catches bots that complete hidden fields. More sophisticated bots may avoid the field, and human-submitted spam will not be detected by this method.

### Do visitors need to solve a CAPTCHA?

No. Legitimate visitors should not see or interact with the honeypot field.

### Does the plugin send data to a third party?

No. Validation happens on your WordPress site.

### Why is Elementor setup manual?

Elementor Pro form fields are defined individually in each form. Adding a hidden field with the exact ID `wpsfp_honeypot` tells the plugin which field to validate.

### What happens if the Elementor field ID is wrong?

The plugin will not find the honeypot field and will not block submissions for that form. Check that the ID is exactly `wpsfp_honeypot` and that its default value is empty.

### Can I use it with another anti-spam plugin?

Usually, yes. Test the combination on staging because form plugins and security tools can interact in unexpected ways.

## Roadmap

- Gather compatibility reports from real sites
- Add a WordPress.org directory submission after review preparation
- Evaluate WooCommerce form protection
- Evaluate additional form-builder integrations based on user demand
- Add translations as contributors provide them

Roadmap items are plans, not guarantees.

## Support

Please use [GitHub Issues](https://github.com/Dilshad09812/wp-smart-form-protection/issues) for bug reports, compatibility reports, and feature requests. Include your WordPress version, PHP version, form plugin and version, and steps to reproduce the problem. Do not post passwords, private keys, or other secrets.

For security vulnerabilities, follow [SECURITY.md](SECURITY.md) instead of opening a public issue with sensitive details.

## Contributing

Contributions are welcome. Please read [CONTRIBUTING.md](CONTRIBUTING.md) before opening a pull request.

## License

WP Smart Form Protection is free software licensed under the [GNU General Public License v2.0 or later](LICENSE).

## Author

Created by [Dilshad Abbas](https://webwolfz.com/), a website developer working with WordPress, Shopify, HTML, CSS, JavaScript, and PHP.
