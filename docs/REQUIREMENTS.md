# Assignment requirements traceability

Status is based on the current routes, controllers/services, React pages, migrations, and feature tests. The 76 numbered rows are the A-I assignment groups; J is the cross-cutting generic-site requirement.

| # | Requirement | Status | Where implemented | Test / verification |
|---:|---|---|---|---|
| 1 | A1: Generic responsive news website | Done | PublicLayout; public pages; Tailwind layouts | Public feature suite; `npm run build` |
| 2 | A2: Public visitors can browse published news | Done | `Article::published()`; public controllers/services | `ArticleDetailsTest`, `HomeTest`, `ListingTest` |
| 3 | A3: Site navigation and named routes | Done | `routes/web.php`; PublicLayout; Ziggy; `/videos`, `/gallery`, `/categories` | `route:list`; `T33CategoriesTest`, `T35Test` |
| 4 | A4: Mobile-first accessible presentation | Done | Tailwind classes, labels, focus states, responsive grids | Code review at 375/768/1024/1440; `npm run build` |
| 5 | A5: Friendly empty and error states | Done | Public empty states for news, videos, gallery, and categories; `resources/views/errors/{403,404,419,429,500}.blade.php` | `HomeTest`, `T33CategoriesTest`, `T35Test`; `npm run build` |
| 6 | A6: First response renders usable page metadata without SSR | Done | `SeoService`; `resources/views/app.blade.php` | SEO source review; public response tests |
| 7 | B1: Home page | Done | `/`; `HomeController`; `Public/Home.jsx` | `HomeTest`, `PublicHardeningTest` |
| 8 | B2: Latest news page | Done | `/latest`; `ListingController`; `Public/Listing.jsx` | `ListingTest` |
| 9 | B3: Breaking news page | Done | `/breaking`; `ListingController`; `Public/Listing.jsx` | `ListingTest` |
| 10 | B4: Trending news page | Done | `/trending`; `TrendingService`; `Public/Listing.jsx` | `ListingTest`, `TrendingServiceTest` |
| 11 | B5: Category pages and categories index | Done | `/category/{category:slug}` via `ListingController`; `/categories` via `CategoryIndexController`; `Public/Categories.jsx` | `ListingTest`, `T33CategoriesTest` |
| 12 | B6: Article detail page | Done | `/news/{article:slug}`; `Public/ArticleController`; `Public/Article.jsx` | `ArticleDetailsTest` |
| 13 | B7: Search page | Done | `/search`; `SearchController`; `SearchService`; `Public/Search.jsx` | `SearchTest` |
| 14 | B8: Published Markdown content pages | Done | `/page/{page:slug}`; `Public/PageController`; `Public/Page.jsx` | `T25Test` |
| 15 | B9: FAQ page | Done | `/faq`; `Public/FaqController`; `Public/Faq.jsx` | `T25Test` |
| 16 | B10: Contact page and form | Done | `/contact`; `ContactController`; `Public/Contact.jsx` | `T25Test` |
| 17 | B11: Login page | Done | `routes/auth.php`; `Auth/Login.jsx` | `AuthenticationTest` |
| 18 | B12: Registration page | Done | `RegisteredUserController`; `Auth/Register.jsx` | `RegistrationTest` |
| 19 | B13: Authenticated profile/favourites pages | Done | `/profile`, `/account/favourites`; profile/favourite controllers | `ProfileTest`, `UserFeaturesTest` |
| 20 | C1: Drafts are excluded from public visibility | Done | `Article::published()` and all public listing/search services | `ArticleDetailsTest`, `HomeTest`, `SearchTest` |
| 21 | C2: Scheduled articles remain private until publish time | Done | Published scope checks `published_at <= now()` | `ArticleDetailsTest`, `PublicHardeningTest` |
| 22 | C3: Article creation/editing with status and publish controls | Done | Admin ArticleController/ArticleService/ArticleForm | `ArticleCreationTest` |
| 23 | C4: Featured, homepage, and breaking placement | Done | Article flags; `HomePageService`; listing scopes | `HomeTest` |
| 24 | C5: Categories and category isolation | Done | Category model/service/controller and route binding | `ListingTest`, `T27Test` |
| 25 | C6: Tags and article tag relationships | Done | Tag admin CRUD, pivot sync, article form quick-add | `T27Test`, `ArticleCreationTest` |
| 26 | C7: Authors and author information/photos | Done | Author model/service/controller; AuthorBox | `T27Test`, `ArticleDetailsTest` |
| 27 | C8: Markdown article rendering without raw HTML | Done | `Markdown.jsx`; `react-markdown` without raw HTML plugin | `ArticleDetailsTest`; component/source review |
| 28 | C9: Related article scoring and fallback | Done | `RelatedArticlesService` | `ArticleDetailsTest`, `PublicHardeningTest` |
| 29 | C10: Article view counting with session de-duplication | Done | `TrendingService`; daily view table | `ArticleDetailsTest`, `TrendingServiceTest`, `PublicHardeningTest` |
| 30 | C11: Article and public image galleries/lightboxes | Done | `ArticleGallery.jsx`; `GalleryGrid.jsx`; `GalleryService`; `/gallery` | `ArticleDetailsTest`, `T26Test`, `T35Test` |
| 31 | C12: Optional YouTube videos and public video page | Done | `Video` model/service; `VideoCard.jsx`; `VideoEmbed.jsx`; `/videos`; home and article video sections; YouTubeId helper | `T26Test`, `T35Test` |
| 32 | C13: Cursor/paginated news listings with stable ordering | Done | `ArticleListingService`; CursorPagination | `ListingTest`, `SearchTest` |
| 33 | D1: Pages content management | Done | Admin PageController/PageService/Pages pages | `T25Test` |
| 34 | D2: FAQ content management and ordering | Done | Admin FaqController/FaqService | `T25Test` |
| 35 | D3: Settings management with allow-list | Done | SettingController/SettingService/SettingsRequest | `T25Test` |
| 36 | D4: Settings-backed footer and contact information | Done | HandleInertiaRequests; PublicLayout; settings table | `T25Test`; source review |
| 37 | D5: Contact message storage and moderation inbox | Done | ContactService; ContactMessageController | `T25Test` |
| 38 | D6: Newsletter subscriber management | Done | NewsletterService; SubscriberController; CSV export | `T25Test`, `UserFeaturesTest` |
| 39 | D7: Formula-safe subscriber export | Done | SubscriberService CSV prefix escaping | `T25Test` |
| 40 | D8: Cache invalidation after content/settings writes | Done | Page/Faq/Setting/category invalidation paths | `T25Test`, `HomeTest` |
| 41 | E1: Registration with safe default user role | Done | RegistrationRequest; RegisteredUserController; User model | `RegistrationTest` |
| 42 | E2: Login/logout and inactive-account protection | Done | Auth controllers; EnsureUserIsActive | `AuthenticationTest` |
| 43 | E3: Authenticated comments with pending moderation | Done | CommentRequest/Service; public and admin comment controllers | `UserFeaturesTest`, `T26Test` |
| 44 | E4: Favourites toggle and favourites list | Done | FavouriteService/controllers; favourites pivot | `UserFeaturesTest` |
| 45 | E5: Newsletter subscription and duplicate handling | Done | NewsletterRequest/Service/controller | `UserFeaturesTest` |
| 46 | E6: Social sharing and profile management | Done | Article share controls; ProfileController/requests | `UserFeaturesTest`, `ProfileTest` |
| 47 | F1: Admin authentication and authorization | Done | `/admin` group with `auth`, `admin`, `throttle:admin`; admin panel link guarded by shared `is_admin` | `T26Test`, `T27Test`, `T34Test` |
| 48 | F2: Admin dashboard and statistics | Done | DashboardController/DashboardService/Admin/Dashboard | `T26Test` |
| 49 | F3: Admin article CRUD and media upload | Done | Admin ArticleController/ArticleService/ArticleForm | `ArticleCreationTest` |
| 50 | F4: Admin taxonomy CRUD and quick-add | Done | Category/Tag/Author controllers and taxonomy components | `T27Test` |
| 51 | F5: Admin comment moderation and bulk actions | Done | Admin CommentController/CommentModerationService | `T26Test` |
| 52 | F6: Admin user management and role guard | Done | UserController/UserManagementService; UserManagementRequest | `T26Test` |
| 53 | F7: Admin banners and active windows | Done | BannerController/BannerService; Banner model scope | `T26Test` |
| 54 | F8: Admin video management and URL validation | Done | VideoController/VideoService/YouTubeId | `T26Test` |
| 55 | F9: Admin gallery management and cleanup | Done | GalleryController/GalleryService/ImageService | `T26Test` |
| 56 | F10: Admin pages, FAQs, settings, and messages | Done | Corresponding admin controllers/services/pages | `T25Test` |
| 57 | F11: Admin subscribers, export, and safe deletion | Done | SubscriberController/SubscriberService | `T25Test` |
| 58 | G1: Server-side title, description, canonical, robots | Done | `SeoService`; `app.blade.php`; page SEO for videos, gallery, and categories | `T25Test`, `T33CategoriesTest`, `T35Test`; public response review |
| 59 | G2: Open Graph and Twitter metadata | Done | `SeoService`; `app.blade.php` | SEO source review |
| 60 | G3: Article JSON-LD NewsArticle | Done | `SeoService` JSON-LD; nonce/hex escaping in Blade | Article source review; `ArticleDetailsTest` |
| 61 | G4: Website and breadcrumb structured data | Done | Home/article SEO schemas | SEO source review |
| 62 | G5: Sitemap with published-only URLs and cache invalidation | Done | `SitemapController`/`SitemapService`; latest, video, gallery, category, page, and article URLs | `T33CategoriesTest`, `T35Test`; source review |
| 63 | G6: Dynamic robots.txt | Done | `RobotsController`; named sitemap reference | Robots source review |
| 64 | G7: RSS feed of latest published articles | Done | FeedController/FeedService | Feed source review |
| 65 | G8: Settings-backed analytics and social links | Done | `app.blade.php` gtag; PublicLayout social links | `T25Test`; source review; `npm run build` |
| 66 | H1: CSRF, route binding, authorization, and password hashing | Done | Laravel web middleware; FormRequests; policies/guards; User casts | Auth/admin feature suite |
| 67 | H2: Safe upload validation and generated storage names | Done | ImageService; upload FormRequests; public disk | `ArticleCreationTest`, `T26Test`, `T27Test` |
| 68 | H3: Conditional fail-closed reCAPTCHA | Done | `Recaptcha` rule; four public FormRequests; shared StrictMode-safe `Recaptcha.jsx` loader and lazy newsletter mount | `T29Test`; T31 verification; `npm run build` |
| 69 | H4: Named throttles on public/auth/admin writes | Done | AppServiceProvider limiters; route middleware | `SearchTest`, `T29Test`; route/source review |
| 70 | H5: Security headers and enforced nonce CSP | Done | SecurityHeaders; bootstrap web middleware; Blade nonce | `T29Test`; response/header source review |
| 71 | H6: XSS-safe Markdown/content and least-privilege shared props | Done | React escaping; no raw HTML; HandleInertiaRequests | `ArticleDetailsTest`, `T29Test`; source review |
| 72 | I1: Appropriate database indexes and foreign keys | Done | Migrations for status, relations, views, contact, and content filters | Migration/source review; `T26Test` |
| 73 | I2: Short-TTL caches with write invalidation | Done | Home/trending/settings/pages/categories/dashboard services | `HomeTest`, `T25Test`, `T26Test` |
| 74 | I3: Efficient search, pagination, eager loading, and bounded queries | Done | Search/Listing services and resource shaping | `SearchTest`, `ListingTest`, `HomeTest`, `ArticleDetailsTest` |
| 75 | I4: Responsive image loading, dimensions, thumbnails, and hero priority | Done | ArticleCard, Article, GalleryGrid, VideoCard, ImageService; lowercase `fetchpriority` hero attributes | T31/T35 source review; `npm run build` |
| 76 | I5: Reasonable client bundle and production asset delivery | Done | Inertia lazy page glob; dynamic Recaptcha/Markdown chunks; Videos/Gallery/Categories chunks; Vite build | `npm run build`; bundle output review |

## J — Generic site and no hardcoded brand

**Done.** Runtime site identity, contact information, analytics, reCAPTCHA site key, and social links come from settings/configuration. The seeders now read configurable site/admin values, `.env.example` contains empty secret/credential fields, and the unused framework welcome page was removed. Intentional framework defaults, third-party service origins required by CSP, and test-only placeholder data are not site branding.
