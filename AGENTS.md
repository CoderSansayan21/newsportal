# AGENTS.md: News Portal (Ellsiax assignment)

Laravel 12 + Inertia.js + React (JSX, no TypeScript, no SSR) + Tailwind + MySQL 8. Tests: Pest (SQLite in-memory).
The site must stay GENERIC: site name, contact info, social links, analytics id, etc. come from the `settings` table. Never hardcode a brand name.

## Architecture rules (never break)
- Layering: Controller (thin) -> FormRequest (validate + authorize) -> Service (app/Services) -> Model (relations + scopes).
- No business logic in controllers or React components. React only renders props.
- PHP backed enums (Role, ArticleStatus, CommentStatus). No magic strings for statuses/roles.
- Models use `$fillable`. `role` and `is_active` are NEVER mass-assignable or accepted from requests.
- Public visibility only through `Article::published()` and `Comment::approved()`. Drafts, scheduled and pending items must never leak (lists, search, sitemap, API props, 404 on direct URL).
- Multi-table writes in DB::transaction. Unique slugs via the existing unique-slug helper (do not duplicate it).
- FK rules: category/author restrictOnDelete (friendly error when in use, never 500); article children cascade; videos nullOnDelete.
- Admin routes: middleware ['auth','admin'], prefix /admin, names admin.*.
- Article body is Markdown rendered with react-markdown (no raw HTML).
- Images only via ImageService (Intervention v4: Image::decode(), encodeUsingFileExtension('webp', quality: N)). Delete old files on replace/delete.
- Card data shaped only by the shared card mapper. Listings reuse the existing listing service. No duplicated logic.
- Eager load relations, select only needed columns, no N+1. Cache with short TTL and forget on writes.
- Security: Eloquent bindings only, React escaping, CSRF, throttle every public POST, validated uploads, reCAPTCHA via the custom rule once built.
- No new packages unless unavoidable (say why in the report). No dead code, no TODOs, no commented-out code, no console.log.

## UI rules
Mobile-first Tailwind. Check 375/768/1024/1440. No horizontal scroll, tap targets >= 44px, visible focus, alt text on images, one h1 per page, accessible labels, friendly empty/loading/error states, flash messages via shared `flash` props.

## Testing rules
Pest feature tests for every task: happy path, validation, authorization (guest -> login, non-admin -> 403), edge cases, data integrity. `./vendor/bin/pint` and `php artisan test` must be green before reporting.

## Done (T01-T23)
Setup, schema, models, factories, seeders, admin layout + dashboard, article CRUD (+images, Markdown, filters), public home, news details (related, gallery, video, view counting), latest/category/breaking/trending listings, search (FULLTEXT + LIKE fallback), public hardening + query-count tests.

## Remaining (in this order)
- T24 User features: auth redirects, comments (pending -> approved), favourites, newsletter, share buttons, user menu.
- T25 Content pages + settings: About/Privacy/Terms (pages table), FAQ, Contact form, footer, admin for Pages/FAQs/Settings/Contact messages/Subscribers; site name and info from settings.
- T26 Admin operations: comment moderation, user management (activate/deactivate, role guard), banners, videos, gallery, dashboard stats.
- T27 Admin taxonomy: Categories/Tags/Authors CRUD + quick-add in ArticleForm + searchable tag chips + ImageDropzone (drag and drop) for article cover and author photo.
- T28 SEO and marketing: server-side meta/OG/Twitter/canonical via `seo` prop in app.blade.php, JSON-LD NewsArticle, sitemap.xml controller, robots.txt, Google Analytics id from settings, social links, RSS feed if cheap.
- T29 Security and performance: reCAPTCHA rule on contact/comment/register/newsletter, throttling review, security headers middleware, lazy images, cache review, index review.
- T30 Final: responsive pass on all pages, dead-code cleanup, README (setup, architecture, requirement traceability table covering all 76 items, AI-assisted note), final seed check.

## Task protocol (every task)
1. Read this file and docs/PROGRESS.md first. Inspect existing code and match its style.
2. Do ONLY the requested task. Smallest correct implementation. Nothing extra.
3. NEVER run git commands. The owner commits manually.
4. Run `./vendor/bin/pint` and `php artisan test`; fix until green.
5. Update docs/PROGRESS.md: what was built, requirements covered, how to verify.
6. STOP. Report in under 15 lines: files changed, manual test steps, suggested commit message `feat(Txx): ...`. Wait for the owner to say "next".