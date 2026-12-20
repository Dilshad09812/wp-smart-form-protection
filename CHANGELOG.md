# Changelog

All notable changes to WP Smart Form Protection are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project uses [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.0] - Unreleased

### Added

- Automatic Contact Form 7 honeypot injection and spam validation.
- Support for a manually placed Contact Form 7 field named `wpsfp_honeypot`.
- Developer filters to enable or disable each integration.
- `wpsfp_spam_detected` action hook with form context.
- WordPress.org `readme.txt`.
- GitHub issue and pull request templates.
- GitHub Actions PHP syntax checks.
- Repository consistency checks.

### Changed

- Improved plugin headers with project URI, author URI, license URI, WordPress requirement, and PHP requirement.
- Improved honeypot accessibility and password-manager autofill resistance.
- Made Elementor validation defensive against missing or malformed field data.
- Rewrote the README with exact Contact Form 7 and Elementor setup instructions, privacy details, FAQ, support guidance, and honest testing status.

### Security

- Honeypot values are checked server-side and are never stored or output.
- No external requests, tracking, cookies, or database tables were introduced.

## [1.0.0]

### Added

- Initial WordPress comment-form honeypot protection.
- Basic Elementor Pro Forms honeypot validation.
- GPL-2.0-or-later license, contributing guide, and security policy.
