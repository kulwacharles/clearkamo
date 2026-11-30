# ClearKamo Website: Audit Suggestions vs Changes Made

**Source:** Google AI Studio "AuditCraft UX & CRO Modernizer" report (kept locally in `auditcraft-ux-&-cro-modernizer/`, git-ignored)
**Date:** 28 November 2026 · **Branch:** `copilot/add-maintenance-mode-ui`

For each audit point, this document shows **what the audit suggested** next to **what was actually changed on the site**, and where the two differ.

| Mark | Meaning |
|---|---|
| ✅ **Done as suggested** | Implemented the way the audit recommended |
| 🔁 **Done differently** | Problem fixed, but not exactly the way the audit proposed. The reason is given |
| 📝 **Content action needed** | Code is ready. Someone must update text or images in the admin panel |
| ☑️ **Already in place** | The site already met this point. No change needed |
| ⛔ **Not adopted** | Deliberately not done. The reason is given |

> **Update, 30 November 2026.** The rest of this document describes the earlier fixes on `copilot/add-maintenance-mode-ui`. The branch `feature/modernized-website` replaces that public design with the audit's "After (Modernized)" version, so the "not adopted" entries for the dark redesign and "Book a Call" no longer apply there.
>
> **Corrections to the earlier notes**
>
> - Not every audit suggestion was covered: the Information Architecture and Copywriting & SEO tabs had not been read.
> - Project figures and quotes were called "invented". That was not checked. Treat them as unverified and confirm them against ClearKamo records.
> - Accessibility (5.4) covered image descriptions only, not contrast or heading order.
> - The project captions (1.4) broke the wide-screen grid, showed reversed dates and displayed "null". Fixed on `feature/modernized-website`.
> - The video fallback (4.1) could still leave an empty frame, and the banner photo swap (3.2) was not tested with a real photo. Both are removed on `feature/modernized-website`.
>
> **Confirm before release:** the 12 projects' figures, client credits and quotes; partner names; publication years and authors; "Registered in Tanzania"; the 24-hour reply and confidentiality statements.

---

## At a glance

| | Count |
|---|---|
| ✅ Done as suggested | 16 |
| 🔁 Done differently | 7 |
| 📝 Content action needed | 1 (optional, C4) |
| ☑️ Already in place | 2 |
| ⛔ Not adopted | 4 (dark redesign + 3 items of invented content) |

---

## 1. Navigation & page structure

| # | Audit found | Audit suggested | Change made | Status |
|---|---|---|---|---|
| 1.1 | Menu says **"Our Projects"** but the page is titled **"Portfolio"** | Menu and page titles should match exactly | Page heading, breadcrumb and section label now read **"Our Projects"** | ✅ |
| 1.2 | Menu **"Resources → Publications"** opens a page titled **"Our Publications"** | Match the labels | Page heading now reads **"Publications"**, the same as the menu item | ✅ |
| 1.3 | Typo **"Infrustructure Development"** on the filter tab | Correct to "Infrastructure" | Fixed on the public filter **and** in the admin project form. A database migration corrects projects already saved with the typo | ✅ |
| 1.4 | Projects page is a photo grid with **no titles, sector or context**. Text appeared only on mouse hover | Turn it into case-study cards with title, client, sector and measurable impact | Every project card now always shows **sector · years**, the **title**, a **short summary** from its description, and a **"View Project Details"** link. The hover effect is unchanged | 🔁 Client and impact figures were not invented. They appear once added to each project's description |
| 1.5 | Homepage scroll order doesn't follow the menu | Reorder sections to mirror the menu | Checked: the homepage already runs Who We Are → Services → Projects → Publications → Testimonials → Partners, the same order as the menu | ☑️ |
| — | *Found during review, not in the audit:* the project filter had a code typo (`categroy`), so Infrastructure projects never showed under their tab, and a `=`/`==` slip put every other project under "Institutional Development" | — | Both bugs fixed. Each tab now shows only its own projects | ✅ |

## 2. Wording & content

| # | Audit found | Audit suggested | Change made | Status |
|---|---|---|---|---|
| 2.1 | Service cards run words together and stop mid-word: *"mappingIncentive & choice architecture.Scale-up strategy desi…"* | Write complete summaries | Summaries keep the spaces between list items and always end on a whole word: *"…stakeholder mapping Incentive & choice architecture. Scale-up strategy design…"* | 🔁 Fixed automatically for every service, without rewriting each one by hand |
| 2.2 | *"15 Year Of Experience"* | Use the plural | Now *"15 Years of Experience"* (singular if the number is 1) | ✅ |
| 2.3 | Heading *"Who we are"* not in title case | Use title case like the other pages | Now *"Who We Are"* (heading and breadcrumb) | ✅ |
| 2.4 | Banner text: *"Tell us about your business we are ready to solve."* | Rewrite, e.g. *"Partner with ClearKamo on High-Impact Public Systems"* | Now *"Tell us about your programme. We are ready to help you deliver results."* | 🔁 Wording kept close to the original message and tone |
| 2.5 | Testimonial shows draft notes: *"[Project CLEAR; they have participated…"* | Clean the quote and add the partner's full name and organisation | Bracket removed with a minimal clean that keeps the speaker's own words: *"We decided to invite Project CLEAR; they have participated in various national campaigns…"*. Applied by migration, so it also reaches the live site | ✅ |
| 2.6 | Vague hero headline | *"Bridging strategy and execution for measurable results."* | Not changed. The hero text comes from the slider content in the admin and is a marketing choice for the team | 📝 C4 (optional) |

## 3. Buttons, trust & enquiries

| # | Audit found | Audit suggested | Change made | Status |
|---|---|---|---|---|
| 3.1 | Generic **"READ MORE"** buttons everywhere | Action-led button text | Services: **"Explore This Service"**. Bottom banner: **"Start Your Inquiry"**. Projects: **"View Project Details"**. News articles keep "Read More", which suits articles | ✅ |
| 3.2 | Bottom banner shows a stock photo of a Western businessman | Use authentic local field photography | The banner now uses the authentic photo uploaded in **Admin → Who We Are** (secondary image first, then main image) on every page. It falls back to the old file only if no photo has been uploaded. Marked decorative for screen readers | 🔁 Uses your existing uploaded photo instead of a new image file |
| 3.3 | Footer copyright incomplete or outdated | Fix the footer | Year now updates automatically (was fixed at 2025) | ✅ |
| 3.4 | No clear route for ministries/NGOs to request a meeting | **"Book a Call"** button for a 30-minute scoping call | Banner button now reads **"Start Your Inquiry"** and goes to the existing Business Inquiry form | 🔁 The site has no booking calendar. "Book a Call" would promise something the button can't deliver. Revisit if a scheduling tool is added |
| 3.5 | Empty "Our Clients & Partners" heading with no logos | Add a partner/ministry logo strip | Checked: the section already hides when empty and shows a logo strip once logos are added in **Admin → Client** | ☑️ |

## 4. Visual design

| # | Audit found | Audit suggested | Change made | Status |
|---|---|---|---|---|
| 4.1 | Empty black "Watch Our Story" box. Visitors saw an admin note: *"Add a YouTube URL in the admin…"* | Show real content or hide the section | Without a video, the box now shows a Who We Are photo, or nothing if there is no photo. The admin note no longer appears publicly | ✅ |
| 4.2 | Dated diagonal blue "slash" shapes in every page header | Remove them for a cleaner, modern header | Removed site-wide. The header photo, title and breadcrumb are unchanged | ✅ |
| 4.3 | Large floating **"Since 2011"** badge on Who We Are adds clutter | Remove it | Removed. The "Years of Experience" counter stays | ✅ |
| 4.4 | Core Values cards inconsistent: card 01 has a photo, the rest are text only, at uneven heights | Use one consistent card style | If **every** value has a photo, all cards show photos. Otherwise **all** cards use the same number-and-icon style, so the grid stays even | 🔁 Works with whatever content is in the admin, so it doesn't break when a photo is added or removed |
| 4.5 | Overall look feels dated | Full dark-theme redesign (audit sample code) | Not adopted. The existing ClearKamo look and colours are kept, as requested | ⛔ |

## 5. Code quality & accessibility

| # | Audit found | Audit suggested | Change made | Status |
|---|---|---|---|---|
| 5.1 | Project images have no meaningful alt text | Add descriptive alt text | Images use the project title as alt text and load lazily (faster pages) | ✅ |
| 5.2 | Empty sections shown in production | Hide sections with no content | Video box fixed (4.1). The partner strip already hid itself (3.5) | ✅ |
| 5.3 | Decorative banner image described to screen readers as "icon" | — | Marked as decorative so screen readers skip it | ✅ |
| 5.4 | Images and headings not accessible | Descriptive alt text, correct heading order, 4.5:1 contrast | Accessibility pass on all public pages: **57 decorative images** (header shapes, title icons) now hidden from screen readers instead of being read as "shape" / "img". **6 content images** (Who We Are, project, vacancy and About photos) got real descriptions. New project captions use correct heading levels | ✅ |
| 5.5 | *Follow-on from 5.2:* all 7 projects are in one category, so three filter tabs were empty | Hide empty states | Filter tabs appear only for categories that contain projects. With a single category the filter bar is hidden, and it returns automatically when projects are recategorised. Project categories were kept as they are, as decided | 🔁 |

---

## ⛔ Not adopted, and why

| Audit content | Why it was not used |
|---|---|
| **Statistics invented by the audit tool**, e.g. *"+4.8M households reached"*, *"92% water point reliability"* | Not ClearKamo's verified figures. Publishing them could mislead donors and partners. Add real, approved results to project descriptions instead |
| **Testimonials and named people written by the tool**, e.g. quotes credited to partner organisations | Not genuine endorsements. Use only real, approved quotes (see C1) |
| **"Predicted lift" percentages**, e.g. *"+65% partner inquiries"* | Estimates produced by the tool, not measured results. Not suitable for planning or reporting |

---

## 📝 Content actions for the admin team

| Ref | Where | What to do | Status |
|---|---|---|---|
| **C1** | Admin → Testimony | Remove the bracketed draft notes | ✅ Done by migration (minimal clean) |
| **C2** | Banner photo | Use an authentic ClearKamo photo | ✅ Uses the Who We Are upload automatically. Check that the uploaded secondary/main image is a good field or workshop photo |
| **C3** | Admin → Projects | Review project categories | ✅ Decision: keep all projects in "BCC Experience and Expertise". Empty filter tabs are hidden (5.5) |
| **C4** | Admin → Sliders *(optional)* | Consider the headline *"Bridging strategy and execution for measurable results."* | 📝 Open: team decision |
| — | Admin → Projects | Project #12 *"kuwa mbele ya wakati jipange"* has no description and looks like a test entry | 📝 Open: review, then complete or unpublish |

---

## Deployment steps

1. `php artisan migrate` (corrects saved "Infrustructure" categories and cleans the testimonial draft bracket)
2. `php artisan view:clear`
3. Decide on the open items: C4 and project #12

## Files changed

| File | Audit points |
|---|---|
| `resources/views/livewire/frontend/projects.blade.php` | 1.1, 1.3, 1.4, filter bug, 3.1, 5.1, 5.5 |
| `resources/views/livewire/frontend/publications.blade.php` | 1.2 |
| `resources/views/livewire/frontend/about-us.blade.php` | 2.2, 2.3, 4.4 |
| `resources/views/livewire/frontend/services.blade.php` | 2.1, 3.1 |
| `resources/views/livewire/frontend/home.blade.php` | 4.1 |
| `resources/views/livewire/frontend/layouts/footer.blade.php` | 3.3 |
| `resources/views/components/layouts/frontend.blade.php` | 2.4, 3.1, 3.2, 3.4, 4.2, 4.3, 5.3 |
| `resources/views/livewire/frontend/layouts/app.blade.php` | 2.4, 3.1 (older copy of the same banner) |
| `resources/views/livewire/project/backend-project-modal.blade.php` | 1.3 |
| `database/migrations/2026_11_28_000000_fix_infrastructure_project_category_spelling.php` | 1.3 |
| `database/migrations/2026_11_28_000100_clean_draft_brackets_in_testimonial.php` | 2.5 |
| 15 other public page views (blog, vacancies, contact, services, publications, details pages…) | 5.4 decorative image alt text |
| `.gitignore` | Excludes the audit export folder |
