%title: Retain example field information when logging in
%status: pending
---

**As a** returning shopper,  
**I want to** retain useful example field information when logging in,  
**So that** switching from guest checkout does not discard it.

## Acceptance Criteria

### when-the-customer-has-no-cart

**Given** I entered a nonempty guest example field and my account has no existing cart  
**When** I log in through checkout and reload  
**Then** the field and sidebar retain my guest value.

### when-the-guest-value-is-nonempty

**Given** my customer cart already contains an example field value  
**When** I log in with a different nonempty guest value and reload  
**Then** the guest value replaces the customer cart value in the field and sidebar.

### when-the-guest-value-is-cleared

**Given** my customer cart contains an example field value and I clear the guest field  
**When** I log in through checkout and reload  
**Then** the field and sidebar retain the existing customer cart value.

Tests: [checkout login specifications](../Test/Playwright/quote-extended-example-login-test.spec.ts), exercised on Luma and Hyvä CSP.
