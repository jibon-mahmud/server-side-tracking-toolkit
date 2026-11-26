# Event mapping: WooCommerce → GA4 / Meta / TikTok

| WooCommerce action | GA4 event | Meta event | TikTok event | Key parameters |
|---|---|---|---|---|
| Product page viewed | `view_item` | `ViewContent` | `ViewContent` | item id, name, price, currency |
| Added to cart | `add_to_cart` | `AddToCart` | `AddToCart` | item id, quantity, value, currency |
| Checkout started | `begin_checkout` | `InitiateCheckout` | `InitiateCheckout` | items, value, currency |
| Billing / phone entered | `add_shipping_info` | `AddPaymentInfo` | `AddPaymentInfo` | value, currency |
| Order placed | `purchase` | `Purchase` | `CompletePayment` | transaction id, value, currency, items, **event_id** |
| Account created | `sign_up` | `CompleteRegistration` | `CompleteRegistration` | method |
| Search | `search` | `Search` | `Search` | search term |

## Rules that keep data clean

- **Same `event_id` in browser and server** for every event sent both ways.
- **Use one currency code** (for example `BDT`) everywhere, and send numbers, not strings.
- **Item ID must match your catalog** (SKU or product ID), the same in every platform.
- **Hash customer data with SHA-256** after trimming and lowercasing. Phone numbers: digits only, with country code.
- **Send `fbp`, `fbc`, IP address and user agent** with server events to raise Event Match Quality.
