# Vehicle Dealer Marketplace: Hyvä compatibility

Hyvä storefront templates for **Vehicle Dealer Marketplace** by Lotvane: dealer account and team, vehicle listings, documents, watchlist, offers, Buy Now, sales and payouts, bank transfer and notifications.

This package needs the paid **Vehicle Dealer Marketplace** extension from the Adobe Commerce Marketplace (Composer packages `lotvane/module-*` from repo.magento.com) and a Hyvä theme.

## Install

```bash
composer require lotvane/vehicle-dealer-marketplace-hyva
bin/magento setup:upgrade
bin/magento hyva:config:generate
# rebuild your Hyvä theme CSS (npm run build-prod in the theme's web/tailwind directory)
```

## Compatibility

- Magento Open Source 2.4.7–2.4.9
- Hyvä Theme 1.3+

## Documentation and support

- User Guide: https://lotvane.github.io/docs/Vehicle-Dealer-Marketplace-User-Guide.pdf
- Support: https://lotvane.github.io/support/

## License

Open Software License 3.0 (OSL-3.0), see `LICENSE.txt`. The Vehicle Dealer Marketplace extension this package depends on is commercial software under the [Lotvane Commercial License](https://lotvane.github.io/license/).
