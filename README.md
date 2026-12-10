# Magemagic Custom 404 Page for Magento 2

Turn the dead-end 404 into a helpful page: a clear message, a **search box**, **popular
category links** and **suggested products** — so lost visitors find their way (and keep
shopping) instead of bouncing.

![Magento](https://img.shields.io/badge/Magento-2.4.x-orange)
![PHP](https://img.shields.io/badge/PHP-8.1%20%7C%208.2%20%7C%208.3-blue)
![License](https://img.shields.io/badge/license-Proprietary-blue)

## Features

- 🧭 Replaces Magento's default no-route page with a friendly, on-brand 404
- 🔎 **Search box** so visitors can look for what they wanted
- 🏷️ **Popular category links** pulled automatically from your top-level menu
- 🛍️ **Suggested products** — newest products, or from a category you choose
- 🏠 Configurable **heading, message and "back to home" button**
- ⚙️ Store-view scoped admin config; output escaped via Magento's `Escaper`
- 🪶 CSS only, no JavaScript, no external libraries

## Requirements

| | |
|---|---|
| Magento | 2.4.x (Open Source / Adobe Commerce) |
| PHP | 8.1, 8.2 or 8.3 |

## Installation

### Option A — Composer

```bash
composer require magemagic/module-custom-404-page
bin/magento module:enable Magemagic_Custom404
bin/magento setup:upgrade
bin/magento setup:static-content:deploy -f   # production mode only
bin/magento cache:flush
```

### Option B — Manual

1. Copy the module into `app/code/Magemagic/Custom404`.
2. Run:

```bash
bin/magento module:enable Magemagic_Custom404
bin/magento setup:upgrade
bin/magento cache:flush
```

## Configuration

**Admin → Stores → Configuration → Magemagic → Custom 404 Page**

### General

| Setting | Notes |
|---|---|
| Enable Enhanced 404 Content | Master switch. When off, a minimal not-found page is shown |
| Heading | Big title, e.g. *Oops! Page not found* |
| Message | Supporting text under the heading |
| Show Search Box | Let visitors search the catalog |
| Home Button Text / URL | Call-to-action button (empty URL = store home) |

### Popular Category Links

| Setting | Notes |
|---|---|
| Show Category Links | Toggle the category pills |
| Links Title | Section heading |
| Number of Categories | How many top-level categories to list |

### Suggested Products

| Setting | Notes |
|---|---|
| Show Suggested Products | Toggle the product grid |
| Products Title | Section heading |
| Source | *Newest products* or *From a specific category* |
| Category ID | Category to pull from (when source is a category) |
| Number of Products | How many products to show |

## How it works

The module overrides the no-route layout handles `cms_page_view_id_no-route` (the default
CMS *no-route* page) and `cms_index_defaultnoroute` (the fallback), removing the default
content and rendering `Magemagic\Custom404\Block\Content` instead.

To fully restore Magento's original no-route page, disable the module
(`bin/magento module:disable Magemagic_Custom404`).

> **Note:** if you point *Stores → Configuration → Web → Default Pages → CMS No Route Page*
> at a CMS page other than `no-route`, add that page's handle the same way.

## License

[Proprietary](LICENSE) — free to download and use under the Magemagic License Agreement; redistribution is not permitted.
