# AimaneCouissi_NegotiableQuoteGridExpirationDate

[![Latest Stable Version](http://poser.pugx.org/aimanecouissi/module-negotiable-quote-grid-expiration-date/v)](https://packagist.org/packages/aimanecouissi/module-negotiable-quote-grid-expiration-date) [![Total Downloads](http://poser.pugx.org/aimanecouissi/module-negotiable-quote-grid-expiration-date/downloads)](https://packagist.org/packages/aimanecouissi/module-negotiable-quote-grid-expiration-date) [![Magento Version](https://img.shields.io/badge/magento-2.4.x-E68718)](https://packagist.org/packages/aimanecouissi/module-negotiable-quote-grid-expiration-date) [![License](http://poser.pugx.org/aimanecouissi/module-negotiable-quote-grid-expiration-date/license)](https://packagist.org/packages/aimanecouissi/module-negotiable-quote-grid-expiration-date) [![PHP Version Require](http://poser.pugx.org/aimanecouissi/module-negotiable-quote-grid-expiration-date/require/php)](https://packagist.org/packages/aimanecouissi/module-negotiable-quote-grid-expiration-date)

Adds an **Expiration Date** column to the **Admin → Sales → Quotes** grid. The module surfaces the negotiable quote
expiration value directly in the quote listing.

## Installation

```bash
composer require aimanecouissi/module-negotiable-quote-grid-expiration-date
bin/magento module:enable AimaneCouissi_NegotiableQuoteGridExpirationDate
bin/magento setup:upgrade
bin/magento cache:flush
```

## Usage

Open the **Admin → Sales → Quotes** grid. The **Expiration Date** column is visible by default and shows each negotiable
quote expiration value. The column supports grid sorting and date range filtering.

## Uninstall

```bash
bin/magento module:disable AimaneCouissi_NegotiableQuoteGridExpirationDate
composer remove aimanecouissi/module-negotiable-quote-grid-expiration-date
bin/magento setup:upgrade
bin/magento cache:flush
```

## Changelog

See [CHANGELOG](CHANGELOG.md) for all recent changes.

## License

[MIT](LICENSE)
