# LiveReply — To-Do List

## Status Legend

- [ ] Not started
- [~] In progress / partially done
- [x] Complete

---

## Phase 1: Platform Integrations (Week 1-2)

### TikTok API (Real)
- [ ] Register TikTok Developer App + get API credentials
- [ ] Implement TikTok OAuth 2.0 flow (login → callback → token store)
- [ ] Replace scraper service with official TikTok API endpoints
- [ ] Implement token auto-refresh on expiry
- [ ] Test with real TikTok live video

### Facebook Graph API
- [ ] Register Facebook App + get Graph API credentials
- [ ] Implement Facebook OAuth flow for page access
- [ ] Build Facebook comment fetcher (Graph API `/comments` endpoint)
- [ ] Build Facebook reply poster
- [ ] Handle Facebook rate limits (200 calls/user/hour)

### Instagram Graph API
- [ ] Register Instagram Basic Display API or Business API
- [ ] Implement Instagram OAuth flow
- [ ] Build Instagram comment fetcher
- [ ] Build Instagram reply poster
- [ ] Handle Instagram media comments vs story replies

### Platform Health
- [ ] Build token health check (periodic validation)
- [ ] Auto-reconnect on token revocation
- [ ] Platform connection status dashboard widget
- [ ] Alert on disconnected platforms

---

## Phase 2: Real-Time & Performance (Week 2-3)

### WebSocket Live Feed
- [ ] Install Laravel Reverb (WebSocket server)
- [ ] Broadcast new comments in real-time to dashboard
- [ ] Live comment notification toast
- [ ] Real-time intent score updates
- [ ] Live campaign status indicator

### Queue & Performance
- [ ] Configure Redis for queue backend
- [ ] Install Laravel Horizon (queue dashboard)
- [ ] Optimize comment scanning (batch processing)
- [ ] Add database indexes for hot queries
- [ ] Implement comment scanning throttle per platform

### Polling → Push
- [ ] Replace 5-min polling with platform webhooks (where available)
- [ ] TikTok webhook for live stream events
- [ ] Facebook webhook for page notifications

---

## Phase 3: Smart Auto-Reply (Week 3-4)

### Human-in-the-Loop
- [ ] Draft mode: show proposed replies for approval before sending
- [ ] Approval queue view (review pending replies)
- [ ] Approve/reject/edit individual replies
- [ ] Bulk approve/reject
- [ ] Auto-send toggle (skip approval for trusted rules)

### Reply Intelligence
- [ ] A/B test reply templates (track which gets more engagement)
- [ ] Reply blacklist: never reply to certain users, words, or phrases
- [ ] Do-not-reply hours (e.g., midnight-6am)
- [ ] Max replies per comment (don't spam the same user)
- [ ] Thread-aware replies (reply to the right sub-thread)

### Template Variables
- [ ] Add more variables: `{product}`, `{link}`, `{coupon}`, `{phone}`
- [ ] Conditional templates (different reply based on language)
- [ ] Template preview before saving
- [ ] Template usage analytics (which template converts best)

---

## Phase 4: CRM Enhancements (Week 4-5)

### Contact Automation
- [ ] Auto-create contact from any comment with intent score > 70
- [ ] Auto-enrich contact profile (detect email/phone from comment text)
- [ ] Contact merge (dedup by name/email/external_id)
- [ ] Contact import from CSV
- [ ] Contact export to CSV

### Pipeline
- [ ] Wire up drag-and-drop on kanban (SortableJS or similar)
- [ ] Auto-create deal when contact reaches "Proposal" stage
- [ ] Deal stages customization per tenant
- [ ] Win/loss reason dropdown
- [ ] Revenue dashboard (total won, pipeline value, conversion rate)

### Contact Activity
- [ ] Full activity timeline (comment → reply → note → deal stage change)
- [ ] Email integration (send/receive from CRM)
- [ ] Call logging
- [ ] WhatsApp integration via Baileys or Twilio

---

## Phase 5: Analytics & Reporting (Week 5-6)

### Enhanced Charts
- [ ] Date range picker (filter all charts by period)
- [ ] Reply performance chart (sent vs delivered vs engaged)
- [ ] ROI chart (revenue from deals created via live comments)
- [ ] Comparison view (campaign vs campaign)
- [ ] Language distribution over time
- [ ] Top commenters leaderboard

### Reports
- [ ] PDF report export (weekly/monthly campaign summary)
- [ ] CSV export for all data (comments, contacts, deals)
- [ ] Scheduled email reports (daily/weekly digest)
- [ ] White-label report templates (for agencies)

### Insights
- [ ] Best time to go live (based on comment volume patterns)
- [ ] Keyword trend analysis (rising/falling keywords)
- [ ] Sentiment trend over time
- [ ] Reply conversion rate (comment → contact → deal)

---

## Phase 6: Billing & Monetization (Week 6-7)

### Stripe Integration
- [ ] Install Laravel Cashier (Stripe)
- [ ] Stripe Checkout session for plan purchase
- [ ] Stripe webhook handler (invoice.paid, subscription.deleted, etc.)
- [ ] Real usage metering (count comments + replies per billing cycle)
- [ ] Usage limit enforcement (block scanning when limit reached)

### Billing Portal
- [ ] Stripe Customer Portal (manage subscription, update card)
- [ ] Invoice history view
- [ ] Upgrade/downgrade proration
- [ ] Trial-to-paid conversion flow

### Dunning
- [ ] Failed payment retry (3 attempts)
- [ ] Email notification for failed payment
- [ ] Grace period before account suspension
- [ ] Auto-suspend on payment failure

---

## Phase 7: Multi-Tenancy & Security (Week 7-8)

### Team Management
- [ ] Team member invitations (invite via email)
- [ ] Roles: Owner, Admin, Editor, Viewer
- [ ] Permission matrix (who can create campaigns, reply, see billing)
- [ ] Team member management UI

### Security
- [ ] Two-factor authentication (TOTP)
- [ ] API key generation for external integrations
- [ ] Rate limiting on API endpoints
- [ ] CSRF + XSS audit
- [ ] SQL injection audit
- [ ] Password strength enforcement
- [ ] Session management (concurrent session limit)

### Compliance
- [ ] GDPR data export (all tenant data as JSON/CSV)
- [ ] GDPR data deletion (wipe tenant data on request)
- [ ] Privacy policy page
- [ ] Terms of service page
- [ ] Cookie consent banner

### Audit
- [ ] Audit log (who did what, when)
- [ ] Login history
- [ ] API access log

---

## Phase 8: Deployment & DevOps (Week 8-9)

### Docker
- [ ] Dockerfile (PHP-FPM + Nginx)
- [ ] docker-compose.yml (app + MySQL + Redis + queue worker + scheduler)
- [ ] Docker environment config
- [ ] Health check endpoints

### Production
- [ ] VPS setup guide (DigitalOcean/Linode)
- [ ] Nginx config with SSL (Let's Encrypt)
- [ ] PHP-FPM tuning
- [ ] MySQL optimization (indexing, query tuning)
- [ ] Redis configuration
- [ ] Cron job setup (scheduler, queue worker)
- [ ] Log rotation
- [ ] Database backup cron (daily dumps to S3)

### CI/CD
- [ ] GitHub Actions workflow (test → lint → deploy)
- [ ] Automated testing (feature tests for all controllers)
- [ ] PHPUnit test suite
- [ ] Pint code style check
- [ ] Deploy to staging on PR merge
- [ ] Deploy to production on release tag

### Monitoring
- [ ] Laravel Telescope (debug dashboard)
- [ ] Error tracking (Sentry or Bugsnag)
- [ ] Uptime monitoring (UptimeRobot / BetterStack)
- [ ] Performance monitoring (Slow query log, queue lag)
- [ ] Alerting (email/Slack on errors)

---

## Phase 9: Polish & Launch (Week 9)

### UI/UX
- [ ] Mobile responsive design audit (all pages)
- [ ] Loading states (spinners, skeleton screens)
- [ ] Empty states (no campaigns, no contacts, etc.)
- [ ] Flash notifications for all actions
- [ ] Confirmation modals for destructive actions
- [ ] Keyboard shortcuts
- [ ] Dark mode

### Onboarding
- [ ] Welcome wizard (connect platform → create campaign → see results)
- [ ] Sample campaign auto-setup
- [ ] In-app tooltips / guided tour
- [ ] Getting started checklist on dashboard

### Marketing
- [ ] Landing page (hero, features, pricing, testimonials)
- [ ] SEO meta tags + Open Graph
- [ ] Favicon + brand assets
- [ ] Demo video / GIF walkthrough

---

## Quick Wins (Do Anytime)

- [ ] Add campaign pause/resume toggle button
- [ ] Duplicate a campaign with one click
- [ ] Comment bulk actions (select all, reply selected, mark read)
- [ ] Contact quick-add from comment detail page
- [ ] Auto-refresh dashboard every 60 seconds
- [ ] Sortable tables (click column header to sort)
- [ ] Campaign end-of-stream auto-detection
- [ ] Reply template preview with live variable substitution
- [ ] Notification bell with unread count
- [ ] Keyboard shortcut: `N` for new campaign, `C` for contacts

---

## Priority Ranking

| Priority | Phase | Impact |
|----------|-------|--------|
| P0 | Phase 1 — Real platform integrations | Without real APIs, nothing works live |
| P0 | Phase 6 — Stripe billing | No revenue without billing |
| P1 | Phase 2 — Real-time + performance | Core UX improvement |
| P1 | Phase 3 — Smart auto-reply | Core product differentiator |
| P1 | Phase 7 — Security + multi-tenancy | Required for production |
| P2 | Phase 4 — CRM enhancements | Nice-to-have for MVP |
| P2 | Phase 5 — Analytics improvements | Nice-to-have for MVP |
| P2 | Phase 8 — Deployment | Can deploy manually first |
| P3 | Phase 9 — Polish | Pre-launch polish |
