# Catalog, variants, campaigns and customer account
Scope approved: Attribute Manager PRO, Product Variants PRO, Marketing Analytics PRO and Customer Account PRO. Product Fitment is excluded.
## First change
- Native and default customer dashboards use existing account links and five recent customer/store-scoped orders; no new schema or frontend dependencies.
- AttributeManager provides pure explicit length normalization for preview only; no automatic edits.
- ProductVariantMatrix validates explicit axes and distinct product combinations; no persistence or storefront wiring yet.
- CampaignAttribution provides consent-gated first/last campaign metadata with a 30-day expiry; no runtime tracking yet.
## Required before release
- Attribute admin UI, explicit dry run, transactional updates with conflict detection, undo/audit, category templates, multilingual value dictionary, and search index invalidation. Do not equate part codes or ambiguous units.
- Variant tables and schema upgrades, unique membership and combinations, store/language filtering, normal independent product URLs, option compatibility, canonical policy, structured data and native/UniShop2 rendering.
- Campaign settings default OFF, explicit consent, per-store scope, order attribution snapshot, retention and deletion, reports with confirmed orders and currency handling; third-party analytics adapters independently disabled by default.
- Customer dashboard visual/browser validation, then order photographs, safe reorder POST with ownership/CSRF, existing stock notifications, shipment tracking and document authorization.
- PHP syntax, unit/integration, migration, mobile and desktop, legacy Bootstrap, and UniShop2 checkout regression. Do not merge until validated.
