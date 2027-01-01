# Infrangible Product Badges Hyvä

Shows the badges New, Sale and Sold Out of
[Product Badges](https://www.infrangible.dev/modules/catalog-product-badge) in stores with a Hyvä theme: on the product
images of product lists and on the main image of the product page.

## How it works

- The base module determines the badges and adds them to the images, with the same rules as in Luma.
- This module adds the styles for the corners of the image and the shapes Label, Ribbon and Stamp.
- On the product page, the badges are on the image itself, also if the theme shows the thumbnails beside it (Hyvä 1.5).
- The styles are plain CSS for Tailwind CSS 3 (Hyvä 1.3) and 4 (Hyvä 1.4 and newer), without JavaScript.

## Configuration

The module has no settings of its own, it uses the ones of the base module: Stores > Configuration > Infrangible
Solutions > Product Badges.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer
- Hyvä Theme 1.3.11 or newer
- `infrangible/m2-catalog-product-badge` 1.1

## Installation

```bash
composer require infrangible/m2-catalog-product-badge-hyva
bin/magento module:enable Infrangible_CatalogProductBadgeHyva
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

Generate the styles of the Hyvä theme again afterwards (`bin/magento hyva:config:generate`, then `npm run build` in the
folder `web/tailwind` of the theme).

## License

Infrangible Product Badges Hyvä is licensed under the MIT License - see the LICENSE file for details.
