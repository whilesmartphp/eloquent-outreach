# Changelog

## 1.0.0

- Initial release.
- `Outreach` model: a composed message with a call to action, audience criteria, channel, schedule, and rolled-up stats; optional polymorphic owner and campaign parent.
- `Delivery` model: one per recipient, with status and timestamps, for per-recipient follow-up actions.
- Contracts the host implements: `OutreachChannel`, `AudienceResolver`, `MessageRenderer` (with safe Null/attribute defaults).
- `OutreachDispatcher`: resolves the audience, renders and delivers per recipient, and emits `OutreachDispatched` / `DeliverySucceeded` / `DeliveryFailed`.
