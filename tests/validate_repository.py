#!/usr/bin/env python3
"""Validate plugin metadata and repository consistency without WordPress."""

from __future__ import annotations

import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
EXPECTED_VERSION = "1.1.0"
REQUIRED_FILES = [
    "wp-smart-form-protection.php",
    "includes/contact-form-7-integration.php",
    "includes/elementor-integration.php",
    "README.md",
    "readme.txt",
    "CHANGELOG.md",
    "CONTRIBUTING.md",
    "SECURITY.md",
    "LICENSE",
    ".github/workflows/php-lint.yml",
    ".github/pull_request_template.md",
    ".github/ISSUE_TEMPLATE/bug_report.yml",
    ".github/ISSUE_TEMPLATE/feature_request.yml",
    ".github/ISSUE_TEMPLATE/compatibility_report.yml",
]
FORBIDDEN_CLAIMS = [
    "live testing pending",
    "trusted by thousands",
    "thousands of users",
    "millions of downloads",
]


def read(relative_path: str) -> str:
    return (ROOT / relative_path).read_text(encoding="utf-8")


def require(condition: bool, message: str, errors: list[str]) -> None:
    if not condition:
        errors.append(message)


def main() -> int:
    errors: list[str] = []

    for relative_path in REQUIRED_FILES:
        require((ROOT / relative_path).is_file(), f"Missing required file: {relative_path}", errors)

    if errors:
        for error in errors:
            print(f"ERROR: {error}", file=sys.stderr)
        return 1

    main_plugin = read("wp-smart-form-protection.php")
    readme_md = read("README.md")
    readme_txt = read("readme.txt")
    changelog = read("CHANGELOG.md")

    require(f"Version:           {EXPECTED_VERSION}" in main_plugin, "Plugin header version is inconsistent", errors)
    require(f"define( 'WPSFP_VERSION', '{EXPECTED_VERSION}' )" in main_plugin, "WPSFP_VERSION is inconsistent", errors)
    require(f"Stable tag: {EXPECTED_VERSION}" in readme_txt, "readme.txt stable tag is inconsistent", errors)
    require(f"## [{EXPECTED_VERSION}]" in changelog, "CHANGELOG.md is missing the current version", errors)
    require(f"= {EXPECTED_VERSION} =" in readme_txt, "readme.txt changelog is missing the current version", errors)

    for header in [
        "Plugin URI:",
        "Author URI:",
        "License URI:",
        "Text Domain:",
        "Requires at least: 6.0",
        "Requires PHP:      7.4",
    ]:
        require(header in main_plugin, f"Missing plugin header: {header}", errors)

    tags_match = re.search(r"^Tags:\s*(.+)$", readme_txt, flags=re.MULTILINE)
    require(tags_match is not None, "readme.txt is missing Tags", errors)
    if tags_match:
        tags = [tag.strip() for tag in tags_match.group(1).split(",") if tag.strip()]
        require(1 <= len(tags) <= 5, "readme.txt must contain between one and five tags", errors)

    lines = readme_txt.splitlines()
    short_description = ""
    for index, line in enumerate(lines):
        if line.startswith("License URI:") and index + 2 < len(lines):
            short_description = lines[index + 2].strip()
            break
    require(bool(short_description), "readme.txt short description is missing", errors)
    require(len(short_description) <= 150, "readme.txt short description exceeds 150 characters", errors)

    combined_docs = f"{readme_md}\n{readme_txt}".lower()
    for claim in FORBIDDEN_CLAIMS:
        require(claim not in combined_docs, f"Unsupported or outdated claim found: {claim}", errors)

    for field_name in ["wpsfp_website", "wpsfp_cf7_website", "wpsfp_honeypot"]:
        require(field_name in main_plugin or field_name in readme_md, f"Missing documented field: {field_name}", errors)

    php_files = sorted(ROOT.rglob("*.php"))
    require(bool(php_files), "No PHP files found", errors)
    for php_file in php_files:
        if ".git" in php_file.parts:
            continue
        content = php_file.read_text(encoding="utf-8")
        require("ABSPATH" in content, f"Missing ABSPATH guard: {php_file.relative_to(ROOT)}", errors)
        require("eval(" not in content, f"eval() is not allowed: {php_file.relative_to(ROOT)}", errors)

    if errors:
        for error in errors:
            print(f"ERROR: {error}", file=sys.stderr)
        return 1

    print(f"Repository validation passed for WP Smart Form Protection {EXPECTED_VERSION}.")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
