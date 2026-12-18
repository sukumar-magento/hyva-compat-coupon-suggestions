# Mage2Expert Coupon Suggestions – Hyvä Compatibility

Makes [Mage2Expert Coupon Suggestions](https://magentoexpert.co.in/extensions/coupon-suggestions.html) work on stores that use the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features: choosing the coupons that are valid for the cart,
labels, limits, colors and admin settings. This module only replaces the parts of the cart page that
depend on Luma (RequireJS, jQuery and LESS).

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Coupon Suggestions](https://magentoexpert.co.in/extensions/coupon-suggestions.html) (`mage2expert/module-coupon-suggestions`) 1.x
- Hyvä Theme 1.3 or later with `hyva-themes/magento2-compat-module-fallback`

## Installation

```bash
composer require mage2expert/hyva-compat-coupon-suggestions
bin/magento setup:upgrade
bin/magento hyva:config:generate
cd app/design/frontend/<Vendor>/<theme>/web/tailwind && npm run build
bin/magento cache:flush
```

## What it supports on Hyvä

- "Available Coupons" list on the cart page, loaded after the page loads, inside Hyvä's
  "Apply Discount Code" section
- Apply and Remove buttons – coupons are applied through Hyvä's own discount form, so the cart
  totals update without a page reload (reCAPTCHA on the coupon form keeps working)
- Copy code, "Show more coupons", applied state, expiry dates, accent colors
- "Expand Discount Code Section" opens Hyvä's discount section when coupons are available
- "Coupon Code Section Position": *Totals Section* shows the discount section between the estimated
  shipping block and the totals, as on Luma
- Styles are part of your Hyvä Tailwind build and use the theme's primary color

The checkout list is unchanged: on Hyvä stores the checkout runs on the Luma fallback theme (or on
Mage2Expert One Step Checkout), where the base module's list works as it is.

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
