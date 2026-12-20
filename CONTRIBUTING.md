# Contributing to WP Smart Form Protection

Thank you for helping improve WP Smart Form Protection. Bug reports, compatibility reports, documentation fixes, translations, tests, and focused pull requests are welcome.

## Before you start

- Search existing issues before opening a new one.
- For security vulnerabilities, follow [SECURITY.md](SECURITY.md) and do not publish sensitive details in a public issue.
- Keep the plugin lightweight: no tracking, external services, or unnecessary dependencies without prior discussion.
- Do not add fake usage claims, testimonials, download counts, or compatibility claims that have not been tested.

## Development setup

1. Fork and clone the repository.
2. Create a branch with a descriptive name.
3. Install the plugin in a local or staging WordPress site.
4. Make a focused change.
5. Test the affected form type manually.
6. Run the repository checks:

   ```bash
   python3 tests/validate_repository.py
   ```

   If PHP is available locally, also run:

   ```bash
   find . -name '*.php' -print0 | xargs -0 -n1 php -l
   ```

7. Open a pull request and describe the change and testing performed.

## Coding guidelines

- Follow WordPress coding and security practices.
- Support the minimum WordPress and PHP versions declared in the plugin header unless a version bump is part of the change.
- Validate input, escape output, and avoid storing submission data.
- Keep integrations defensive: a missing optional plugin or malformed field data must not break a site.
- Document new hooks, settings, and setup steps in `README.md` and `readme.txt` where relevant.
- Update `CHANGELOG.md` for user-visible changes.

## Pull requests

- Keep each pull request focused on one problem or feature.
- Explain why the change is needed.
- List manual and automated tests performed.
- Mention any compatibility or privacy impact.
- Do not include generated ZIP files, credentials, or local configuration.

## Compatibility reports

Compatibility reports are especially useful. Please include:

- WordPress version
- PHP version
- Theme name and version
- Form plugin name and version
- Plugin version
- What worked, what failed, and steps to reproduce

## Community guidelines

Be respectful and constructive. Assume good faith, keep discussion technical, and help new contributors understand the project.
