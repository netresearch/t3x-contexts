<!-- SPDX-License-Identifier: AGPL-3.0-or-later -->
<!-- SPDX-FileCopyrightText: Lufox Digital GmbH -->
<p align="center">
  <a href="https://www.lufox.de/">
    <img src="Resources/Public/Icons/Extension.svg" alt="Netresearch" width="80" height="80">
  </a>
</p>

<h1 align="center">Multi-channel Contexts for TYPO3</h1>

<p align="center">
  <strong>Content visibility control for TYPO3 based on configurable contexts</strong>
</p>

<p align="center">
  <a href="https://github.com/lufox-digital/t3x-contexts/actions/workflows/ci.yml"><img src="https://github.com/lufox-digital/t3x-contexts/actions/workflows/ci.yml/badge.svg" alt="CI"></a>
  <a href="https://codecov.io/gh/netresearch/t3x-contexts"><img src="https://codecov.io/gh/netresearch/t3x-contexts/graph/badge.svg" alt="Codecov"></a>
  <a href="https://github.com/lufox-digital/t3x-contexts/actions/workflows/docs.yml"><img src="https://github.com/lufox-digital/t3x-contexts/actions/workflows/docs.yml/badge.svg" alt="Documentation"></a>
  <a href="https://scorecard.dev/viewer/?uri=github.com/lufox-digital/t3x-contexts"><img src="https://api.scorecard.dev/projects/github.com/lufox-digital/t3x-contexts/badge" alt="OpenSSF Scorecard"></a>
  <a href="https://www.bestpractices.dev/projects/11854"><img src="https://www.bestpractices.dev/projects/11854/badge" alt="OpenSSF Best Practices"></a>
  <a href="https://phpstan.org/"><img src="https://img.shields.io/badge/PHPStan-level%2010-brightgreen.svg" alt="PHPStan"></a>
  <a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-8.2--8.6-blue.svg" alt="PHP 8.2-8.6"></a>
  <a href="https://typo3.org/"><img src="https://img.shields.io/badge/TYPO3-v13%20%7C%20v14-orange.svg" alt="TYPO3 v13 | v14"></a>
  <a href="LICENSE"><img src="https://img.shields.io/github/license/lufox-digital/t3x-contexts" alt="License"></a>
  <a href="https://github.com/lufox-digital/t3x-contexts/releases"><img src="https://img.shields.io/github/v/release/lufox-digital/t3x-contexts?sort=semver" alt="Latest Release"></a>
  <a href="CODE_OF_CONDUCT.md"><img src="https://img.shields.io/badge/Contributor%20Covenant-2.0-4baaaa.svg" alt="Contributor Covenant"></a>
  <a href="https://slsa.dev"><img src="https://slsa.dev/images/gh-badge-level3.svg" alt="SLSA 3"></a>
</p>

---

Show and hide pages and content elements based on configurable "contexts".
With the use of contexts, TYPO3 is able to do multichannel output.

## Requirements

| Version | TYPO3       | PHP        |
|---------|-------------|------------|
| 5.x     | 13.4, 14.3  | 8.2 - 8.6  |
| 4.x     | 12.4, 13.4  | 8.2 - 8.5  |
| 3.x     | 11.5        | 7.4 - 8.1  |

## Context Examples

- User IP matches a given rule
- User entered website with GET-Parameter `affID=foo`
- Domain the user visits
- HTTP header values (User-Agent, Accept-Language, etc.)
- The request comes from a known AI crawler (GPTBot, ClaudeBot, PerplexityBot, …)
- A session variable is set
- A combination of any other rules

**With companion extensions:**
- Screen size < 500px (`contexts_wurfl`)
- Browser runs on a tablet or mobile phone (`contexts_wurfl`)
- Location is 15km around a certain place (`contexts_geolocation`)
- User is from one of certain countries (`contexts_geolocation`)

Apart from the context rules, this extension also provides an API to use
contexts in your own extensions.

## Table of Contents

- [Setup](#setup)
- [Creating and Using Contexts](#creating-and-using-contexts)
- [Context Types](#context-types)
- [Integration](#integration)
- [Development](#development)

## Setup

1. Install and activate extension `contexts`
2. Clear TYPO3 cache

```bash
composer require netresearch/contexts
vendor/bin/typo3 extension:activate contexts
vendor/bin/typo3 cache:flush
vendor/bin/typo3 database:updateschema
```

**Optional Extensions:**
- `contexts_geolocation` - Location-based rules (continent, country, area)
- `contexts_wurfl` - Device-based rules (phone, tablet, TV, screen sizes)

## Creating and Using Contexts

### Creating a Context

1. Log into the TYPO3 backend as administrator
2. Go to Web/List view, root page (ID 0)
3. Create a new record: TYPO3 contexts → Context
4. Configure:
   - Title: e.g., "Affiliate ID: foo"
   - Type: "GET parameter"
   - Parameter name: `affID`
   - Parameter value: `foo`
   - Enable "Store result in user session"
5. Save and close

### Using a Context

1. Go to Web/Page, select a page
2. Edit a content element
3. Select the "Contexts" tab
4. For your context, select "Visible: yes"
5. Save

The content element is now only visible when the context matches.

## Context Types

### Domain

Match based on the accessed domain name.

- One domain per line
- Without leading dot: exact match only (`www.example.org` ≠ `example.org`)
- With leading dot: matches all subdomains (`.example.org` matches `www.example.org`)

### Query Parameter

Match based on URL query parameters.

- Enable "Store result in user session" to persist across pages
- Leave value empty to match any non-empty parameter value

### IP Address

Match the user's IP address. IPv4 and IPv6 supported.

```
80.76.201.32          # Full address
80.76.201.32/27       # CIDR notation
FE80::/16             # IPv6 prefix
80.76.201.*           # Wildcard
80.76.*.*             # Multiple wildcards
```

### HTTP Header

Match HTTP request headers (User-Agent, Accept-Language, X-Forwarded-For, etc.)

- The header is evaluated on every request; "Store result in user session" has no effect for this type
- Leave value empty to match any non-empty header value

### AI Crawler

Match requests whose User-Agent names a known AI crawler or AI fetcher (OpenAI, Anthropic, Perplexity). The list ships with the extension and is documented with its sources in the Context Types chapter; add further user agents per context or for the whole installation via `$GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['contexts']['aiCrawlerUserAgents']`. The User-Agent is set by the client, so the context does not verify the crawler.

### Session Variable

Match based on session data. Checks if a session variable with the given name exists.

### Logical Combination

Combine multiple contexts with logical operators:

| Operator | Description |
|----------|-------------|
| `&&` | Logical AND |
| `||` | Logical OR |
| `!` | Negation |
| `(...)` | Grouping |

Example: `mobile && !tablet`

## Integration

### Fluid Templates

```html
<html xmlns:contexts="http://typo3.org/ns/Netresearch/Contexts/ViewHelpers">
    <f:if condition="{contexts:matches(alias: 'mobile')}">
        <f:then>Mobile content</f:then>
        <f:else>Desktop content</f:else>
    </f:if>
</html>
```

### TypoScript Conditions

```typoscript
[contextMatch('mobile')]
    page.10.template = EXT:site/Resources/Private/Templates/Mobile.html
[END]
```

### PHP API

```php
use Netresearch\Contexts\Api\ContextMatcher;

if (ContextMatcher::getInstance()->matches('mobile')) {
    // Mobile-specific logic
}
```

## Development

### Testing

```bash
composer install

# Run unit tests
composer ci:test:php:unit

# Run functional tests (requires database)
composer ci:test:php:functional

# Run with coverage
composer test:coverage

# Docker-based testing (no local PHP needed)
./Build/Scripts/runTests.sh -s unit
./Build/Scripts/runTests.sh -s phpstan
./Build/Scripts/runTests.sh -h  # Show all options
```

### Code Quality

```bash
# Static analysis (level 10)
composer ci:test:php:phpstan

# Code style check
composer ci:test:php:cgl

# Code style fix
composer ci:cgl
```

| Tool | Version | Purpose |
|------|---------|---------|
| PHPUnit | 10/11/12/13 | Unit and functional tests |
| PHPStan | 2.x | Static analysis (level 10) |
| PHP-CS-Fixer | 3.x | Code style (PSR-12) |

## Documentation

Full documentation available at [docs.typo3.org](https://docs.typo3.org/p/netresearch/contexts/main/en-us/).

## License

This project is licensed under the [AGPL-3.0-or-later](LICENSE).

## Credits

Developed and maintained by [Lufox Digital GmbH](https://www.lufox.de/).

**Contributors:** Andre Hähnel, Christian Opitz, Christian Weiske, Marian Pollzien, Rico Sonntag, Benni Mack, and [others](https://github.com/lufox-digital/t3x-contexts/graphs/contributors).
