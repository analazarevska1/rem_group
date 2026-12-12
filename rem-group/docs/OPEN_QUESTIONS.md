# Open Questions

## Product

- **Investor directory** — `users.is_visible` exists but no investor directory screen is built. Should investors be able to see each other's names (not financials)?
- **Plan editing after review** — currently a reviewed plan cannot be re-edited. Should admin be able to revert a plan back to `draft`?
- **Email notifications** — no emails are sent on plan confirmation or review. Should investors receive a notification?
- **Multiple plans** — the current model allows one plan per investor. Should investors be able to have an archive of past plans?

## Technical

- **SQLite in production** — suitable for a low-traffic private portal; should be migrated to PostgreSQL or MySQL before scaling.
- **File uploads** — projects have no image/document support. The `inv-project-card` CSS has image slots that are unused.
- **Password reset flow** — admin resets passwords manually; there is no self-service forgot-password flow.
- **Session driver** — currently uses Laravel's default file-based sessions; consider database or Redis for multi-server setups.

## Design

- **Demo badge persistence** — demo data is marked with `.inv-demo-badge` in the UI but there is no mechanism to remove the badge when real data is added.
- **Analytics chart date range** — hardcoded to 2020–2024; needs a dynamic range once real performance data is entered.
