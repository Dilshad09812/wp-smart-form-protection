# Security Policy

## Supported versions

| Version | Supported |
| --- | --- |
| 1.1.x | Yes |
| 1.0.x | Security fixes may be provided in a newer release; upgrading is recommended |

## Reporting a vulnerability

Please report suspected vulnerabilities privately through GitHub's private vulnerability reporting feature if it is enabled for this repository. Do not open a public issue containing exploit details, credentials, private site information, or other sensitive data.

Include, where possible:

- A clear description of the issue
- Steps to reproduce it on a test site
- Affected plugin, WordPress, PHP, and form-plugin versions
- Expected and actual behaviour
- Potential impact
- A suggested fix, if you have one

Please allow time for the report to be reviewed and a fix prepared before public disclosure.

## Security approach

WP Smart Form Protection is designed to:

- validate honeypot values on the server;
- avoid storing or outputting submitted honeypot values;
- make no external requests;
- set no cookies and perform no tracking;
- create no database tables; and
- fail safely when optional form integrations are absent or field data is malformed.

The plugin has not undergone a formal third-party security audit. Site owners should keep WordPress, themes, and plugins updated, use strong administrator credentials, maintain backups, and test updates on staging.
