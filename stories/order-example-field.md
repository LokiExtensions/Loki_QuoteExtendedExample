%title: Carry optional checkout information into the order
%status: pending
---

**As a** shopper or sales administrator,  
**I want to** see saved example field information with the order,  
**So that** it remains available after checkout without making it mandatory.

## Acceptance Criteria

### when-checkout-completes-with-a-value

**Given** I saved an example field value  
**When** I complete checkout  
**Then** the success page displays the labelled value exactly once.

### when-a-customer-opens-the-order

**Given** I placed an order while logged in with an example field value  
**When** I follow its order link from the success page  
**Then** the customer order page displays the labelled value exactly once.

### when-checkout-completes-without-a-value

**Given** I leave the optional example field blank  
**When** I complete checkout  
**Then** the success page loads without an example field block.

### when-an-administrator-opens-sales-details

**Given** an order has a saved example field value  
**When** an administrator views its order, invoice, shipment or credit memo details  
**Then** the labelled value is displayed safely  
**And** an empty value is not displayed.

Tests: [order browser specifications](../Test/Playwright/quote-extended-example-order-test.spec.ts) on Luma and Hyvä CSP, [frontend rendering](../Test/Integration/Frontend/OrderPageTest.php), [admin sales rendering](../Test/Integration/Adminhtml/SalesViewTest.php).
