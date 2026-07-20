# LiveReply — Product Requirements Document

## 1. Product Overview

**LiveReply** is a multi-platform live comment scraping SaaS that monitors TikTok, Facebook, and Instagram live videos/posts in real-time, scores comment intent using multi-language AI, and sends automated personalized replies on a configurable delay. Built for global e-commerce brands, influencers, and businesses who need to convert live engagement into sales leads.

**Tagline:** Turn live comments into customers.

---

## 2. Target Users

| Segment | Use Case |
|---------|----------|
| E-commerce brands | Auto-reply to product inquiries during live shopping streams |
| Influencers/creators | Engage fans at scale during live broadcasts |
| Digital agencies | Manage client accounts across multiple platforms |
| Small businesses | Affordable lead capture from social media live content |
| Global/ethnically diverse businesses | Multi-language support (English, Amharic, Chinese + more) |

---

## 3. Subscription Tiers

| Feature | Starter ($29/mo) | Pro ($79/mo) | Enterprise ($199/mo) |
|---------|:-:|:-:|:-:|
| Platforms | 1 (TikTok) | 3 (TikTok + FB + IG) | 3 + API access |
| Active campaigns | 3 | 10 | Unlimited |
| Comments scanned/mo | 5,000 | 25,000 | 100,000 |
| Auto-replies/mo | 1,000 | 10,000 | 50,000 |
| Contacts (CRM) | 500 | 5,000 | Unlimited |
| Team members | 1 | 5 | Unlimited |
| Intent languages | English | EN + AM + ZH | Custom |
| Analytics | Basic (7 days) | Advanced (90 days) | Full + export |
| Support | Email | Priority email + chat | Dedicated + phone |
| Trial | 14 days free | 14 days free | Demo call required |

---

## 4. Core Features — Detailed Requirements

### 4.1 Platform Connections

**Status: Partially built (schema + models + settings UI exist)**

| ID | Requirement | Status |
|----|-------------|--------|
| PC-01 | Connect TikTok account via OAuth or access token | Schema done, needs OAuth flow |
| PC-02 | Connect Facebook page via Facebook Graph API OAuth | Placeholder connection, needs Graph API |
| PC-03 | Connect Instagram account via Instagram Graph API | Placeholder connection, needs Graph API |
| PC-04 | Display connected accounts with status indicator | Built (settings page) |
| PC-05 | Disconnect/reconnect platform accounts | Built |
| PC-06 | Auto-refresh expired access tokens | Not built |
| PC-07 | Platform connection health monitoring | Not built |
| PC-08 | Support multiple accounts per platform per tenant | Schema supports it, UI needs update |

### 4.2 Campaign Management

**Status: Built (CRUD + views + routes)**

| ID | Requirement | Status |
|----|-------------|--------|
| CM-01 | Create campaign with name, platform, target URL | Built |
| CM-02 | Parse video/post ID from any URL format | Built (TikTok parser) |
| CM-03 | Campaign status: active, paused, ended | Built |
| CM-04 | Start/stop/pause campaign | Partially (edit only, no toggle) |
| CM-05 | Auto-reply toggle per campaign | Built |
| CM-06 | Configurable reply delay per campaign (10-15 min default) | Built |
| CM-07 | Campaign overview dashboard with stats | Built |
| CM-08 | End campaign automatically when live stream ends | Not built |
| CM-09 | Duplicate campaign | Not built |
| CM-10 | Campaign templates (save/load settings) | Not built |

### 4.3 Comment Scraping

**Status: Service built, needs real API integration**

| ID | Requirement | Status |
|----|-------------|--------|
| CS-01 | Fetch comments from TikTok live videos | Service built, uses oEmbed + web API |
| CS-02 | Fetch comments from Facebook live videos | Not built |
| CS-03 | Fetch comments from Instagram posts/stories | Not built |
| CS-04 | Incremental scanning (only new comments since last scan) | Built (polling) |
| CS-05 | WebSocket real-time comment feed | Not built (current: polling every 5 min) |
| CS-06 | Rate limiting with exponential backoff | Built |
| CS-07 | Comment deduplication | Built (unique constraint) |
| CS-08 | Store raw comment data for replay/analysis | Built (raw_data JSON) |
| CS-09 | Handle pagination for large comment volumes | Not built |
| CS-10 | Store comment author profile data | Partial (name, ID, avatar fields exist) |
| CS-11 | Multi-language comment detection | Built (EN/AM/ZH) |

### 4.4 Intent Scoring

**Status: Built**

| ID | Requirement | Status |
|----|-------------|--------|
| IS-01 | Score comments 0-100 based on purchase intent | Built |
| IS-02 | Sentiment analysis (positive/negative/neutral) | Built |
| IS-03 | English keyword detection (price, buy, order, etc.) | Built |
| IS-04 | Amharic keyword detection | Built |
| IS-05 | Chinese keyword detection | Built |
| IS-06 | Emoji-only comment detection | Built |
| IS-07 | ML-based intent scoring (upgrade from keywords) | Not built |
| IS-08 | Custom keyword dictionaries per tenant | Not built |
| IS-09 | Language auto-detection for unsupported languages | Not built |
| IS-10 | Sentiment history tracking per author | Not built |

### 4.5 Auto-Reply Engine

**Status: Built (service + job + artisan commands)**

| ID | Requirement | Status |
|----|-------------|--------|
| AR-01 | Keyword-based trigger rules | Built |
| AR-02 | Sentiment-based trigger rules | Built |
| AR-03 | Intent score threshold trigger | Built |
| AR-04 | "Reply to all" trigger | Built |
| AR-05 | Configurable reply templates with variables ({name}, {user}) | Built |
| AR-06 | Multiple templates per rule (random selection) | Built |
| AR-07 | Delayed reply scheduling (10-15 min default) | Built |
| AR-08 | Rate limiting per rule (max replies/hour) | Built |
| AR-09 | Reply priority ordering | Built |
| AR-10 | Send replies via platform API | Built (TikTok structure) |
| AR-11 | Reply status tracking (sent/failed/pending) | Built |
| AR-12 | Failed reply retry logic | Built (3 retries, 60s backoff) |
| AR-13 | Human-in-the-loop approval before sending | Not built |
| AR-14 | A/B testing reply templates | Not built |
| AR-15 | Reply blacklist (never reply to certain users/words) | Not built |
| AR-16 | Do-not-reply hours (business hours only) | Not built |

### 4.6 CRM — Contacts

**Status: Built (CRUD + notes + tags)**

| ID | Requirement | Status |
|----|-------------|--------|
| CR-01 | Auto-create contacts from high-intent commenters | Not built (manual only) |
| CR-02 | Contact profiles with email, phone, tags | Built |
| CR-03 | Contact scoring (0-100) | Built |
| CR-04 | Contact status (lead, customer, VIP, churned) | Built |
| CR-05 | Contact notes (manual + system) | Built |
| CR-06 | Contact search + filter | Built |
| CR-07 | Contact activity timeline | Partial (notes shown) |
| CR-08 | Import contacts from CSV | Not built |
| CR-09 | Export contacts to CSV | Not built |
| CR-10 | Custom fields per tenant | Schema built, UI needs update |
| CR-11 | Contact merge (dedup) | Not built |
| CR-12 | WhatsApp/SMS integration for contact outreach | Not built |

### 4.7 CRM — Deals / Pipeline

**Status: Built (CRUD + kanban)**

| ID | Requirement | Status |
|----|-------------|--------|
| DP-01 | Create deals linked to contacts + campaigns | Built |
| DP-02 | Pipeline stages (New → Contacted → Proposal → Negotiation → Won → Lost) | Built |
| DP-03 | Drag-and-drop kanban view | HTML kanban built, drag JS not wired |
| DP-04 | Deal value + currency | Built |
| DP-05 | Win probability per stage | Built (auto-set on won/lost) |
| DP-06 | Expected close date | Built |
| DP-07 | Auto-create deal from high-intent comment | Not built |
| DP-08 | Revenue reporting | Not built |
| DP-09 | Deal stages customization per tenant | Not built |
| DP-10 | Win/loss reason tracking | Not built |

### 4.8 Analytics & Reporting

**Status: Basic built (Chart.js charts)**

| ID | Requirement | Status |
|----|-------------|--------|
| AN-01 | Dashboard stats cards (comments, replies, contacts, campaigns) | Built |
| AN-02 | Comments over time chart | Built |
| AN-03 | Sentiment distribution chart | Built |
| AN-04 | Top languages chart | Built |
| AN-05 | Top keywords chart | Built |
| AN-06 | Campaign-specific analytics | Built |
| AN-07 | Reply performance (sent vs failed, engagement) | Not built |
| AN-08 | ROI tracking (deals closed from live comments) | Not built |
| AN-09 | Date range filtering | Not built |
| AN-10 | PDF/CSV report export | Not built |
| AN-11 | Scheduled email reports | Not built |
| AN-12 | Comparative analytics (campaign vs campaign) | Not built |

### 4.9 Subscription & Billing

**Status: Simulated (no real Stripe integration)**

| ID | Requirement | Status |
|----|-------------|--------|
| SB-01 | Plan selection UI (Starter/Pro/Enterprise) | Built |
| SB-02 | Stripe Checkout integration | Not built |
| SB-03 | Stripe webhook handling (subscription events) | Not built |
| SB-04 | Usage-based metering (comments/replies counted) | Schema built, no real tracking |
| SB-05 | Invoice generation | Not built |
| SB-06 | Upgrade/downgrade flow | Not built |
| SB-07 | Subscription cancellation | Built (UI only) |
| SB-08 | Trial period management | Schema ready, logic not built |
| SB-09 | Dunning (failed payment retry) | Not built |
| SB-10 | Customer portal (Stripe Billing Portal) | Not built |

### 4.10 Multi-Tenancy & Security

**Status: Basic structure built**

| ID | Requirement | Status |
|----|-------------|--------|
| MT-01 | Tenant isolation (all data scoped to tenant_id) | Built |
| MT-02 | Tenant settings/preferences | Built |
| MT-03 | Team member invitations | Not built |
| MT-04 | Role-based access control (admin, editor, viewer) | Not built |
| MT-05 | API key management for external integrations | Not built |
| MT-06 | Audit logging | Not built |
| MT-07 | Two-factor authentication | Not built |
| MT-08 | Row-level security / data encryption at rest | Not built |
| MT-09 | GDPR compliance (data deletion, export) | Not built |
| MT-10 | SOC 2 compliance | Not built |

### 4.11 Notifications

**Status: Schema built, no delivery logic**

| ID | Requirement | Status |
|----|-------------|--------|
| NF-01 | Dashboard notification center | Not built |
| NF-02 | Email notifications (high-intent comment alert) | Not built |
| NF-03 | SMS notifications | Not built |
| NF-04 | Notification preferences per event type | Schema built, no UI toggle working |
| NF-05 | Real-time in-app notifications (WebSocket) | Not built |
| NF-06 | Daily/weekly summary emails | Not built |

### 4.12 Infrastructure & Deployment

**Status: Local dev only**

| ID | Requirement | Status |
|----|-------------|--------|
| IN-01 | Docker Compose setup (app + MySQL + Redis + queue worker) | Not built |
| IN-02 | Production deployment guide | Not built |
| IN-03 | CI/CD pipeline (GitHub Actions) | Not built |
| IN-04 | Environment-based configuration | Partial (.env exists) |
| IN-05 | Redis for caching + queue backend | Not configured |
| IN-06 | Horizon (queue dashboard) | Not installed |
| IN-07 | Scheduled command crontab setup | Built (console.php schedule) |
| IN-08 | SSL/TLS configuration | Not built |
| IN-09 | CDN for static assets | Not built |
| IN-10 | Database backups | Not built |

---

## 5. Database Schema

### 5.1 Tables (23 total)

| Table | Purpose |
|-------|---------|
| users | Breeze auth users |
| tenants | Multi-tenant organizations |
| platforms | Platform definitions (tiktok, facebook, instagram) |
| platform_connections | Connected platform accounts per tenant |
| campaigns | Active monitoring campaigns |
| comments | Scraped comments with intent scores |
| auto_replies | Reply rules per campaign |
| reply_logs | Sent reply audit trail |
| contacts | CRM contacts |
| contact_notes | Contact notes + activity |
| deals | Sales pipeline deals |
| subscriptions | Billing subscriptions |
| usage_records | Usage metering |
| analytics | Daily aggregated analytics |
| notification_preferences | User notification settings |
| cache, sessions, jobs, etc. | Laravel infrastructure tables |

---

## 6. API Endpoints (64 routes)

| Group | Routes | Count |
|-------|--------|-------|
| Auth (Breeze) | Login, register, password reset, email verify | 12 |
| Dashboard | Overview stats | 1 |
| Campaigns | CRUD + nested resources | 7 |
| Comments | List, show, bulk reply | 3 |
| Auto-Replies | CRUD + toggle | 6 |
| Contacts | CRUD + notes | 7 |
| Deals | CRUD + stage update | 7 |
| Analytics | Overview | 1 |
| Subscription | Plan select, cancel | 3 |
| Settings | Profile, platforms, notifications | 4 |
| Infrastructure | Up, storage, verification | 12 |
| **Total** | | **64** |

---

## 7. Artisan Commands

| Command | Purpose |
|---------|---------|
| `php artisan live:scan --all` | Fetch new comments, run intent scoring |
| `php artisan live:scan --campaign={id}` | Scan specific campaign |
| `php artisan live:reply --due` | Process due scheduled replies |

---

## 8. Tech Stack

| Layer | Technology |
|-------|------------|
| Framework | Laravel 12.64 |
| Auth | Laravel Breeze (Blade) |
| CSS | Tailwind CSS (Vite) |
| Database | MySQL/MariaDB 10.4 |
| Queue | Database driver (Redis recommended) |
| HTTP Client | Guzzle 7 |
| Charts | Chart.js (CDN) |
| Deployment target | DigitalOcean / Linode VPS |

---

## 9. Test Data

| Entity | Count | Details |
|--------|-------|---------|
| User | 1 | bekisolo@gmail.com / admin123 |
| Tenant | 1 | EthioCRM Demo (Pro plan) |
| Platform connections | 2 | TikTok + Facebook |
| Campaigns | 3 | 2 active, 1 ended |
| Comments | 15 | Mixed sentiments, EN/AM/ZH |
| Auto-reply rules | 3 | Keyword, intent, general |
| Contacts | 6 | Mixed statuses + scores |
| Deals | 4 | Various pipeline stages |
| Analytics | 7 days | Daily aggregates |
| Usage records | 14 | 7 days of comments + replies |
