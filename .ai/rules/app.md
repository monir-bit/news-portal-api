---
paths:
  - 'app/**/*.php'
---

# App

## Use News::published() scope, never raw where('published', true)
`News::scopePublished()` enforces both `published = true` AND `date <= now()` (Asia/Dhaka) — a news row stays hidden until its scheduled `date` arrives, even if `published` is already true. Always call `->published()` on a News query instead of `->where('published', true)`, or future-dated news leaks into listings/search/detail pages before its scheduled time.

For queries joining `news` from a different base model (e.g. `LayoutSectionNews::query()->join('news', ...)`), the scope isn't callable — add both conditions manually: `->where('news.published', true)->where('news.date', '<=', PortalDateHelper::now())`. Watch for other tables with their own `published` column (e.g. `breaking_news`) when joining — always qualify with `news.`.

For Scout search (`News::search(...)`), mirror this with `->where('published', true)->where('date', '<=', PortalDateHelper::now()->timestamp)` — `date` is indexed as a Unix timestamp and is a filterable Meilisearch attribute (config/scout.php).
