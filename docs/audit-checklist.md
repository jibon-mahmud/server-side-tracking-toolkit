# Tracking audit checklist

## 1. Base setup
- [ ] Only one Meta Pixel and one GA4 property firing, with no duplicates from plugins or the theme
- [ ] GTM container installed once, in the `<head>` and the `<body>`
- [ ] Consent banner controls marketing tags as the law and your policy require

## 2. Events
- [ ] Every funnel event in [event-mapping.md](event-mapping.md) fires once per action
- [ ] `purchase` fires only on the thank-you page, and not again on reload
- [ ] Values, currency and item IDs match the WooCommerce order

## 3. Server-side
- [ ] Conversions API (or server-side GTM) sends the same events as the browser
- [ ] Events Manager shows **deduplicated** browser + server events
- [ ] Event Match Quality is 7.0 or higher for Purchase
- [ ] Access tokens are stored in `wp-config.php` or environment variables, never in code

## 4. Platforms
- [ ] Google Ads conversions imported from GA4, or Enhanced Conversions enabled
- [ ] TikTok Pixel + Events API set up for the same events
- [ ] Domain verified in Meta Business Manager; Aggregated Event Measurement configured

## 5. Reporting
- [ ] GA4 key events marked
- [ ] Looker Studio dashboard compares ad-platform conversions with real orders
- [ ] Microsoft Clarity installed for session recordings on checkout
