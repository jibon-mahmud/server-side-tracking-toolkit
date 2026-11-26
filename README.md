<h1 align="center">Server-Side Tracking Toolkit</h1>

<p align="center">
  Production-tested snippets and checklists for <b>Meta Pixel + Conversions API</b>, <b>server-side GTM</b>, <b>GA4</b> and <b>TikTok Events API</b> on WordPress / WooCommerce.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Meta-Conversions%20API-0467DF?style=flat-square&logo=meta&logoColor=white"/>
  <img src="https://img.shields.io/badge/GTM-Server--Side-246FDB?style=flat-square&logo=googletagmanager&logoColor=white"/>
  <img src="https://img.shields.io/badge/GA4-Ecommerce-E37400?style=flat-square&logo=googleanalytics&logoColor=white"/>
  <img src="https://img.shields.io/badge/WooCommerce-Ready-96588A?style=flat-square&logo=woocommerce&logoColor=white"/>
  <img src="https://img.shields.io/badge/License-MIT-0F172A?style=flat-square"/>
</p>

---

## Why this exists

Browser pixels miss a large share of conversions because of iOS privacy changes, ad blockers and slow checkouts. When ad platforms get incomplete data, they optimize toward the wrong people. This toolkit collects the patterns I use to send **complete, deduplicated, privacy-compliant** conversion data from the server.

## What's inside

| Path | Description |
|---|---|
| [`woocommerce/datalayer-purchase.php`](woocommerce/datalayer-purchase.php) | Pushes a GA4-standard `purchase` event (with `event_id`) to the dataLayer on the WooCommerce thank-you page |
| [`woocommerce/meta-capi-purchase.php`](woocommerce/meta-capi-purchase.php) | Sends the matching server-side `Purchase` event to Meta Conversions API with hashed customer data |
| [`gtm/event-id-variable.js`](gtm/event-id-variable.js) | GTM custom JavaScript variable that creates a stable `event_id` for browser/server deduplication |
| [`docs/event-mapping.md`](docs/event-mapping.md) | One table mapping WooCommerce actions to GA4, Meta and TikTok event names and parameters |
| [`docs/audit-checklist.md`](docs/audit-checklist.md) | The checklist I use for a tracking audit |

## How deduplication works

```
Browser (Pixel / gtag)  ──event_id: wc_1234──►  Meta / GA4
                                                  ▲
Server (CAPI / sGTM)    ──event_id: wc_1234───────┘   → counted once
```

The browser and the server send the **same event with the same `event_id`**. The platform keeps one copy, and the server copy fills the gaps the browser missed.

## Quick start

1. Copy the PHP files into a small custom plugin or a code-snippets plugin. Don't edit theme files directly.
2. Add your credentials in `wp-config.php`, never in code:
   ```php
   define( 'META_PIXEL_ID', 'your-pixel-id' );
   define( 'META_CAPI_TOKEN', 'your-access-token' );
   ```
3. Use Meta's **Test Events** code and GA4 **DebugView** to check that each event arrives once.
4. Work through [`docs/audit-checklist.md`](docs/audit-checklist.md) before going live.

> These snippets are starting points. Test on staging first, and make sure your site's consent banner and privacy policy cover the data you send.

## Need it done for you?

I set up and audit server-side tracking for e-commerce brands. Every project starts with a **free tracking audit**.

**[jibonmahmud.com](https://jibonmahmud.com)** · [LinkedIn](https://www.linkedin.com/in/jibonmahmud) · [WhatsApp](https://wa.me/8801760410113)

## License

[MIT](LICENSE) © Jibon Mahmud
