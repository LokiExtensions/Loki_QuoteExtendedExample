%title: Opt in to example field sales emails
%status: complete
---

**As a** store administrator,  
**I want to** explicitly select example-field email templates,  
**So that** installing the example module does not replace my existing sales email choices.

## Acceptance Criteria

### when-the-module-is-installed

**Given** the store uses its existing sales email templates  
**When** the example module is installed  
**Then** those template choices remain unchanged  
**And** eight uniquely identified example templates are available: customer and guest variants for orders, invoices, shipments and credit memos.

### when-an-example-template-is-selected

**Given** I select the example template for a sales email and recipient type  
**When** that email is sent for an order with a nonempty example field  
**Then** it includes the labelled value  
**And** HTML characters in the value are escaped rather than rendered.

### when-the-example-value-is-empty

**Given** an example sales email template is selected  
**When** an email is sent for an order without an example field value  
**Then** the example field label and value are omitted.

Tests: [sales email integration specifications](../Test/Integration/Email/SalesEmailTest.php). Template selection and rendered messages are integration-tested for all eight variants. Customer variants use the recipient flag on a guest-created order; this does not cover the full registered-customer lifecycle or external email delivery.
