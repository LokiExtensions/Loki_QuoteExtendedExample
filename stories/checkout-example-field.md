%title: Save an optional checkout example field
%status: pending
---

**As a** shopper,  
**I want to** optionally save an example field with my cart,  
**So that** my information remains available throughout checkout.

## Acceptance Criteria

### when-checkout-opens

**Given** checkout uses Luma or Hyvä CSP and the gender field is enabled  
**When** I open checkout  
**Then** the labelled, optional example field appears after gender with a 255-character input limit.

### when-a-value-is-saved

**Given** an empty example field  
**When** I enter a value and reload checkout  
**Then** the field and sidebar retain that value.

### when-a-value-is-cleared

**Given** a saved example field  
**When** I clear it  
**Then** its label and value disappear from the sidebar.

### when-html-is-entered

**Given** the example field is editable  
**When** I enter HTML markup  
**Then** the sidebar does not render that markup as HTML.

### when-the-unicode-boundary-is-reached

**Given** the example field accepts at most 255 characters  
**When** I save 255 Unicode characters and reload checkout  
**Then** the complete value is retained without corrupting its characters.

### when-the-browser-limit-is-bypassed

**Given** a client bypasses the input length limit  
**When** it submits 256 Unicode characters  
**Then** checkout shows a length validation message and does not save the value  
**And** reloading checkout shows an empty field.

Tests: [checkout field specifications](../Test/Playwright/quote-extended-example-test.spec.ts).
