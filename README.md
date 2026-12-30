# Loki_QuoteExtendedExample

<!-- badges.specs.start -->
<div class="github-specs-badges">

![Magento version](https://img.shields.io/badge/Magento-2.4.6%20%7C%202.4.9-orange)
![PHP version](https://img.shields.io/badge/PHP-8.2%E2%80%938.5-777BB4)
![License](https://img.shields.io/badge/License-OSL--3.0-blue)
![Latest Version](https://img.shields.io/packagist/v/loki-checkout/magento2-quote-extended-example)

</div>
<!-- badges.specs.end -->


## Installation
Install this package via composer:
```bash
composer require loki-checkout/magento2-quote-extended-example
```

Next, enable this module:
```bash
bin/magento module:enable Loki_QuoteExtendedExample
bin/magento setup:upgrade
bin/magento cache:clean
```


## Usage
Example module for `Loki_QuoteExtended`. It adds a column `example_field` to the table `loki_quote_extended` and shows it:

- as an optional field in the Loki Checkout, below the customer gender;
- in the checkout sidebar (when filled in);
- in order, invoice, shipment and credit memo emails, after explicitly selecting the example templates or adding the snippet below to your custom templates;
- on the checkout success page and the customer account order view;
- on the admin order, invoice, shipment and credit memo pages, via the generic labelled display of `Loki_QuoteExtended` (see `etc/adminhtml/di.xml`).

## Opt in to example emails

Installing this module does not change the eight Magento sales email template IDs or their default selections. Existing core and theme templates remain in use unless you opt in.

In **Stores → Configuration → Sales → Sales Emails**, select the appropriate store view, clear **Use system value** / **Use Website** where necessary, and select each desired example template. Customer and guest selections are separate:

| Section / selector | Configuration path | Example template ID / label |
| --- | --- | --- |
| Order / New Order Confirmation Template | `sales_email/order/template` | `loki_quote_extended_example_order_template` — Loki Quote Extended Example: New Order |
| Order / New Order Confirmation Template for Guest | `sales_email/order/guest_template` | `loki_quote_extended_example_order_guest_template` — Loki Quote Extended Example: New Order for Guest |
| Invoice / Invoice Email Template | `sales_email/invoice/template` | `loki_quote_extended_example_invoice_template` — Loki Quote Extended Example: New Invoice |
| Invoice / Invoice Email Template for Guest | `sales_email/invoice/guest_template` | `loki_quote_extended_example_invoice_guest_template` — Loki Quote Extended Example: New Invoice for Guest |
| Shipment / Shipment Email Template | `sales_email/shipment/template` | `loki_quote_extended_example_shipment_template` — Loki Quote Extended Example: New Shipment |
| Shipment / Shipment Email Template for Guest | `sales_email/shipment/guest_template` | `loki_quote_extended_example_shipment_guest_template` — Loki Quote Extended Example: New Shipment for Guest |
| Credit Memo / Credit Memo Email Template | `sales_email/creditmemo/template` | `loki_quote_extended_example_creditmemo_template` — Loki Quote Extended Example: New Credit Memo |
| Credit Memo / Credit Memo Email Template for Guest | `sales_email/creditmemo/guest_template` | `loki_quote_extended_example_creditmemo_guest_template` — Loki Quote Extended Example: New Credit Memo for Guest |

Save configuration and run `bin/magento cache:clean`. Verify both customer and guest emails in each affected store view. These settings affect new sales emails, not order/invoice/shipment/credit memo comment emails.

### Keep your custom email design

Instead of selecting a supplied example, retain your custom template and insert this snippet in its HTML body, outside existing `depend` or `if` directives:

```html
{{depend loki_quote_extended.example_field}}
<p><strong>{{trans "Example field"}}:</strong> {{var loki_quote_extended.example_field|escape}}</p>
{{/depend}}
```

Keep the `|escape` filter: the value is customer input, not trusted HTML. Do not substitute `|raw`. The parent module supplies `loki_quote_extended` to the sales email transport. For Admin-managed templates, edit or create them under **Marketing → Communications → Email Templates**, then select the saved template in the corresponding Sales Emails selector. Repeat for all customer/guest email variants you use.

### Migration from core template overrides

Earlier versions registered these examples under Magento's `sales_email_*` IDs. After upgrading and refreshing caches:

- **Default or explicitly selected core IDs:** resolve to Magento's core templates (and applicable theme overrides) again. The example field disappears from emails unless you select the new example ID above or add the escaped snippet to your own template. No stored configuration is automatically rewritten.
- **Saved custom template selections:** remain selected and their stored contents are not changed. Templates previously copied from an example retain the snippet; other custom templates need it added explicitly.
- **Theme customizations:** existing `Magento_Sales/email/` overrides remain associated with the core templates. Selecting an example uses `Loki_QuoteExtendedExample` templates instead; it does not automatically incorporate your core-template theme customizations.

Review all eight selectors at every configured scope, including inherited selections, before sending production emails.

## Limitations

This is an example extension, not a configurable field builder. It adds one optional `example_field` column and reuses the parent module's persistence, order linking and quote-merge behavior. The input is limited to 255 characters; the inherited repository truncates overlong strings at a character boundary. No separate validation layer is added here.

Empty values are hidden in the displays and emails. Email visibility uses Magento's `depend` directive, including its normal truthiness rules. The value is not added to PDFs or sales comment emails.

The eight optional email templates are based on Magento 2.4.9 templates. Review them against your installed Magento version and maintain them during upgrades. They are examples, not automatic patches to existing custom or theme templates.


## Current status

<!-- badges.test.start -->
<div class="github-pipeline-badges">

![Static Tests](https://img.shields.io/github/actions/workflow/status/LokiExtensions/Loki_QuoteExtendedExample/static-tests.yml?label=static-tests)
![Unit Tests](https://img.shields.io/github/actions/workflow/status/LokiExtensions/Loki_QuoteExtendedExample/unit-tests.yml?label=unit-tests)
![Integration Tests](https://img.shields.io/github/actions/workflow/status/LokiExtensions/Loki_QuoteExtendedExample/integration-tests.yml?label=integration-tests)
![Playwright](https://img.shields.io/github/actions/workflow/status/LokiExtensions/Loki_QuoteExtendedExample/playwright.yml?label=playwright)
![DI Compilation](https://img.shields.io/github/actions/workflow/status/LokiExtensions/Loki_QuoteExtendedExample/compile.yml?label=compile)

</div>
<!-- badges.test.end -->
