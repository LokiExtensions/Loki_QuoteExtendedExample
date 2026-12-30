# Opt-in sales email templates

## Context

The example module registered eight sales email templates under Magento's core IDs. Installing it could therefore change customer and guest emails without a deliberate configuration choice, and displace theme customizations associated with the core templates.

## Decision

Register the existing order, invoice, shipment and credit memo examples under unique `loki_quote_extended_example_*` IDs with clearly labelled choices. Do not override core IDs or change default configuration.

Merchants explicitly select the examples in Sales Emails configuration, separately for customer and guest recipients and at the appropriate store scope. Merchants retaining custom designs can instead insert the documented conditional, HTML-escaped field snippet.

Retain the existing template bodies and inherited persistence and validation behavior. Integration coverage checks all eight selections with populated and empty values, escaping, and preservation of core template ownership.

## Consequences

Installation no longer silently replaces core email templates. Opting in is a separate setup step, and the optional templates still need review against Magento upgrades and merchant customizations.

Upgrades do not rewrite stored selections. Default and explicit core selections return to core/theme rendering and need an explicit opt-in to keep showing the example field. Saved custom template selections and their contents remain unchanged; merchants must add the snippet where missing. Review all eight selectors and their inherited scope values during migration.
