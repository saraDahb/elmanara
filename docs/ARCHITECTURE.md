# Architecture and Security Blueprint

## 1. Delivery boundary

This is the **Draft** Phase 0 blueprint, corrected with the client's decisions. No application files, migrations, routes, dependencies, or database changes are included here.

The presentation `تحديث موقع المنارة17-11.pptx` is the content source of truth. Do not invent text, ages, plans, prices, or schedules.

## 2. Laravel application structure

```text
app/
  Actions/
  Console/Commands/
  Enums/
  Http/
    Controllers/
      Public/
      Member/
      Admin/
    Middleware/
    Requests/
  Models/
  Policies/
  Services/
    Auth/
    FeatureFlags/
    Payments/
    Subscriptions/
    Consultations/
    Uploads/
    Audit/
    Enrollment/
  Support/
config/
database/
  migrations/
  seeders/
lang/
  ar/
resources/
  views/
    public/
    auth/
    member/
    admin/
    components/
    errors/
  css/
  js/
  fonts/
public/
  build/
  js/
  fonts/
routes/
  web.php
  admin.php
tests/
  Feature/
  Unit/
docs/
```

Arabic is the only supported UI language for this phase. Every UI string belongs in translation files so another language can be added later. An API route file is omitted; add API routes only when a concrete API client/use case exists.

Frontend assets use no Node.js, npm, Vite, Breeze, or Jetstream. Compile Tailwind with the official Tailwind CSS standalone CLI, check in the Windows CLI binary and verify its SHA-256 against the official GitHub release checksum. Output is `public/build/app.css`. Self-host Alpine.js locally using a CSP-compatible build, and self-host Arabic fonts; do not use third-party CDNs.

Use nonce-based CSP with `default-src 'self'`, self-hosted scripts/styles/fonts, and `frame-ancestors 'self'`. No Vite development-server or hot-file exceptions are needed. Any Alpine directives must work with the CSP-compatible build without `unsafe-eval`.

Local development uses SQLite. Production is planned for MySQL 8; hosting is not selected. Before launch, run migrations, status-constraint tests, feature-flag tests, and append-only trigger tests against the production MySQL 8 service.

Recommended domains:

- `Identity`: users, roles, 2FA, registration requests, student-code credentials and temporary codes.
- `Education`: programs, tracks, levels, plans, groups, memberships, class sessions, attendance, assignments, submissions, grades and quizzes.
- `Billing`: payment settings, payment submissions, proof files and subscriptions.
- `Clinic`: confidential consultations and appointments, permission-separated from general member records.
- `Content`: public details, media, seasonal programs and library content. Library borrowing conditions only; no borrow request workflow.
- `Store`: products, inventory, orders and manual-payment submissions.
- `Operations`: exactly three feature flags, append-only audit events, notifications and exports.

## 3. Core ERD

```mermaid
erDiagram
  USERS ||--o{ USER_ROLES : has
  ROLES ||--o{ USER_ROLES : assigned
  USERS ||--o{ STUDENT_PROFILES : owns
  USERS ||--o{ REGISTRATION_REQUESTS : submits
  USERS ||--o{ STUDENT_CODES : receives
  USERS ||--o{ TEMPORARY_CODES : receives
  PROGRAMS ||--o{ TRACKS : contains
  TRACKS ||--o{ LEVELS : contains
  PROGRAMS ||--o{ PLANS : offers
  LEVELS ||--o{ EDUCATION_GROUPS : serves
  USERS ||--o{ GROUP_INSTRUCTORS : teaches
  EDUCATION_GROUPS ||--o{ GROUP_INSTRUCTORS : assigned
  STUDENT_PROFILES ||--o{ GROUP_MEMBERSHIPS : joins
  EDUCATION_GROUPS ||--o{ GROUP_MEMBERSHIPS : contains
  EDUCATION_GROUPS ||--o{ CLASS_SESSIONS : schedules
  CLASS_SESSIONS ||--o{ SESSION_ATTENDANCE : records
  CLASS_SESSIONS ||--o{ SESSION_JOINS : logs
  EDUCATION_GROUPS ||--o{ ASSIGNMENTS : publishes
  ASSIGNMENTS ||--o{ ASSIGNMENT_SUBMISSIONS : receives
  STUDENT_PROFILES ||--o{ ASSIGNMENT_SUBMISSIONS : submits
  USERS ||--o{ PAYMENT_SUBMISSIONS : submits
  PLANS ||--o{ PAYMENT_SUBMISSIONS : targets
  PAYMENT_SUBMISSIONS ||--o{ PAYMENT_PROOF_FILES : attaches
  USERS ||--o{ SUBSCRIPTIONS : owns
  PLANS ||--o{ SUBSCRIPTIONS : grants
  USERS ||--o{ CONSULTATION_REQUESTS : submits
  CONSULTATION_REQUESTS ||--o{ CONSULTATION_ACCESS_LOGS : read_audited
  USERS ||--o{ ORDERS : places
  ORDERS ||--o{ ORDER_ITEMS : contains
  PRODUCTS ||--o{ ORDER_ITEMS : included
  USERS ||--o{ AUDIT_EVENTS : acts

  USERS {
    uuid id
    ulid public_id
    string email
    string email_hash
    string password_hash
    datetime email_verified_at
  }
  REGISTRATION_REQUESTS {
    uuid id
    ulid public_id
    uuid user_id
    string flow
    string status
  }
  STUDENT_CODES {
    uuid id
    uuid user_id
    string code_hmac
    string pin_hash
    datetime revoked_at
  }
  TEMPORARY_CODES {
    uuid id
    uuid user_id
    string code_hmac
    datetime expires_at
    string status_scope
  }
  PROGRAMS {
    uuid id
    ulid public_id
    string slug
    string name
  }
  TRACKS {
    uuid id
    uuid program_id
    string slug
    string name
  }
  LEVELS {
    uuid id
    uuid track_id
    string slug
    string name
    unsigned_integer sort_order
  }
  CLASS_SESSIONS {
    uuid id
    ulid public_id
    uuid group_id
    datetime starts_at
    datetime ends_at
    text join_url_ciphertext
  }
  PAYMENT_SUBMISSIONS {
    uuid id
    ulid public_id
    uuid user_id
    uuid plan_id
    string status
    decimal amount
  }
  PAYMENT_PROOF_FILES {
    uuid id
    uuid payment_submission_id
    string private_path
    string sha256
    string perceptual_hash
  }
  SUBSCRIPTIONS {
    uuid id
    ulid public_id
    uuid user_id
    uuid plan_id
    string status
    datetime starts_at
    datetime ends_at
  }
  CONSULTATION_REQUESTS {
    uuid id
    ulid public_id
    uuid user_id
    text sensitive_payload_ciphertext
  }
  AUDIT_EVENTS {
    uuid id
    ulid public_id
    string action
    string actor_type
    uuid actor_id
    ipaddress ip
    datetime occurred_at
  }
```

Table names are plural `snake_case`; `class_sessions` deliberately avoids collision with Laravel's own `sessions` table. Related attendance and join log tables are `session_attendance` and `session_joins`. All external resource identifiers are ULIDs/UUIDs, not sequential IDs.

Feature-flag changes are recorded only in append-only `audit_events` (`feature_flag.toggled` with old/new values); there is no separate `feature_flag_changes` table.

`users.email` retains the real address for verification/reset delivery. A separately stored, indexed `email_hash` is a keyed blind index for lookup and uniqueness checks; it does not replace the real address.

## 4. Identity and registration

- The two registration flows are `women_men` and `children`.
- A permanent student code is generated from a high-entropy CSPRNG and looked up using an indexed HMAC-SHA256 value made with a server-side key. Never store or log the code itself.
- Show the permanent code only at issue/regeneration; afterwards display only a masked value with its last three characters.
- PIN verification uses Argon2id. Admin can revoke/regenerate credentials through dedicated, audited actions.
- `TMP-` codes are short-lived and provide status-only access for registration/payment; they never unlock classes or other member data.

## 5. Program and content seed shape

Use the full `program -> track -> level` hierarchy. Seed only source-approved Arabic content.

- Quran school ages/categories follow slide 7: children 3-10, boys 10-18, girls 10-18, men and women. Slides/categories without plans show the category as «قريبًا» without invented plans.
- Children's Sharia institute has levels 1-6 for ages 6-11 only. Do not infer institute age eligibility for other categories.
- The education for non-Arabic speakers is **active**, not feature-flagged. Show only supplied content; hide empty sections and document missing material in `CONTENT_GAPS.md`.
- Slides 4-6 (المحاور، آلية التعلم عن بعد، لماذا تختارون المنارة) belong to the deferred homeschooling module, not public «من نحن».
- Feature the clinic name «بيوتات مطمئنة» in `/services/clinic`, its headings/descriptions, clinic views, booking/inquiry flow and any relevant seed data.
- Adult institute content «الأسماء الحسنى» remains hidden because its slide entries are empty.
- Library shows borrowing conditions only; do not create borrow-request routes or entities.
- No prices or plans are seeded. Plans and prices are admin-editable and empty by default.

## 6. Payment and subscription state machines

Payment submissions:

```text
pending_review -> approved
pending_review -> rejected
pending_review -> withdrawn
```

Each resubmission is a new row; no transition returns a rejected submission to `pending_review`. Only `finance` approves/rejects. `admin` may override with a mandatory reason. Every action records actor, time, IP, reason and prior/new state.

Subscriptions:

```text
active | expired | suspended | cancelled
```

Expiry is determined by end date. Admin manual suspension/extension/override requires a reason and audit record. A screenshot is never sufficient proof of payment by itself.

## 7. Exactly three feature flags

| Flag key | Arabic display name | Default | Deferred routes |
|---|---|---:|---|
| `homeschooling_next_year` | الهوم سكولينج للعام القادم | off | `/homeschooling/*` |
| `reinforcement_courses` | دورات التقوية | off | `/reinforcement/*` |
| `general_services` | الخدمات العامة (المراكز الأخرى) | off | `/general-services/*` |

Implementation:

- Central service reads config defaults and cached DB overrides.
- Admin-only changes invalidate the cache and are audit-logged.
- Route middleware blocks deferred endpoints server-side and shows a designed noindex «قريبًا / قيد التجهيز» page (HTTP 200) or 503 with `Retry-After`.
- Controller/service/job/search/sitemap code independently checks flags where it handles deferred content.
- There are exactly three flags; education for non-Arabic speakers is active and is not one.

## 8. Public, member and admin boundaries

Public detail pages are read-only: no application, subscription, payment, consultation, order or borrowing actions. Any actual action requires authentication and a validated internal return path.

Member routes require verified email, policy owner scoping and active subscription/group checks for classes and materials. Consultation records use separate permission checks; every staff/admin read is audited.

Admin routes use a dedicated route group with mandatory 2FA, throttling, session timeouts, permission checks and optional IP allow-list. Instructors can access only their own groups; multiple instructors are supported with explicit group assignments.

Audit events are append-only at the **database level**. Enforce this using database triggers that reject `UPDATE` and `DELETE` on supported MySQL/PostgreSQL engines (or revoke those privileges from the application DB role). Application conventions alone are insufficient.

## 9. Route outline

```text
/                         service chooser
/services/quran
/services/sharia-institute
/services/clinic
/services/library         content and borrowing conditions only
/services/seasonal
/services/non-arabic      active; only source-provided content
/store                    hidden until a product is published
/homeschooling/*           feature flagged
/reinforcement/*           feature flagged
/general-services/*        feature flagged

/auth
/member/dashboard
/member/classes/*
/member/assignments/*
/member/consultations/*
/member/orders/*

/admin
/admin/payments
/admin/subscriptions
/admin/students
/admin/groups
/admin/class-sessions
/admin/consultations
/admin/store
/admin/feature-flags
```

No `/member/library/*` or borrowing-request routes. No API route file is planned absent a concrete API requirement. Charity/donation routes, data, strings, slugs and enum values are prohibited.

## 10. CI and local verification

CI is PHP-only plus the Tailwind standalone executable: install PHP 8.3+, install Composer dependencies from the committed lockfile, run `composer audit`, Pest tests, Pint check and Larastan. Build CSS with the pinned standalone CLI and verify the generated asset. Do not configure Node/npm or `npm audit`.
