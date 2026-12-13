# Threat Model

## Assets

- Permanent student codes, PINs and temporary status codes.
- Real email addresses, password hashes, TOTP secrets and recovery codes.
- Payment proofs, financial reference numbers and subscription state.
- Live-session links, recordings and class access.
- Consultation records and children's personal/guardian information.
- Registration requests, student profiles, grades, attendance and assignments.
- Roles, feature-flag state, audit logs and exported reports.

## Trust boundaries

1. Public browser -> web application.
2. Authenticated member -> member routes and protected content.
3. Member browser -> private uploads and authorized media endpoints.
4. Staff/admin browser -> restricted administration routes.
5. Application -> private storage, mail, queue, cache and database.
6. Application -> manual financial verification workflow.
7. Application -> optional Turnstile, TOTP and malware-scanning services.

## Likely threats and required controls

| Threat | Impact | Primary controls |
|---|---|---|
| Account enumeration | Identify registered users/students | Generic auth responses, constant-time checks, uniform response shape and per-IP/account throttles |
| Student-code brute force | Unauthorized member access | High-entropy CSPRNG code, indexed HMAC-SHA256 lookup, per-IP/code throttles, lockout/backoff, PIN Argon2id, revoke/regenerate |
| TOTP/recovery-code brute force | Staff/admin takeover | Per-account/IP throttles, bounded attempts, one-time hashed recovery codes, alerts and recovery rotation |
| Bot/spam registrations and email bombing | Mail abuse, service disruption | Turnstile, honeypot, per-email/IP throttles, resend cooldown and generic responses |
| Session theft/privilege escalation | Account takeover | Secure HttpOnly cookies, session regeneration, mandatory staff 2FA, privilege-change invalidation, timeouts and deny-by-default policies |
| Account sharing/concurrent devices | Unauthorized class access | Per-user session/device cap, revoke controls, per-user watermark and join logs |
| IDOR | Cross-user disclosure/modification | Owner scopes and Policies, public ULIDs/UUIDs, explicit binding checks |
| Payment fraud/proof reuse | Fraudulent subscription access | SHA-256 and perceptual hashes, unique reference validation, real-record verification, mismatch/duplicate flags and audit trail |
| Unauthorized class/media access | Paid content leakage | Subscription + group + time-window checks on every endpoint, short-lived signed URLs and join logging |
| Consultation disclosure | Sensitive health/family privacy breach | Separate permission, encrypted fields, minimization, audit every staff/admin read and restricted exports |
| Upload abuse/malware | Stored XSS or malicious files | Server MIME/extension allow-list, image re-encoding, private storage, random names, size limits and optional malware scan |
| Upload flooding/storage exhaustion | Availability loss/cost | Per-user quotas, request throttles, strict size caps, retention/deletion policy and storage monitoring |
| Open redirect | Credential phishing | Validate return URLs as internal relative paths only |
| CSRF | Unauthorized state changes | Laravel CSRF protections and correct state-changing HTTP verbs |
| Mass assignment | Role/status/flag tampering | Explicit `$fillable`, strict model behavior and dedicated privileged actions |
| SSRF | Internal service/network access | Host allow-list and block private, loopback and link-local ranges |
| XSS / rich text injection | Member/staff session compromise | Blade escaping, allow-list sanitization and nonce-based CSP |
| Host/scheme/header poisoning | Malicious links or incorrect client IP | Explicit trusted hosts/proxies and deployment-specific proxy configuration |
| Log injection and PII in logs | Forged records or privacy breach | Structured logging, input sanitization, redaction processor, secret/PII exclusions and access controls |
| Export abuse | Bulk privacy breach | Dedicated permissions, scoped exports, confirmation and append-only export audit |
| Feature-flag bypass | Deferred content becomes public | Middleware plus controller/service/job/search/sitemap checks |
| Charity content remnants | Contractual/content violation | Tests scan routes, table names, enum values, slugs and full prohibited section headings; do not ban generic billing phrases such as «اشتراك شهري» |
| Vulnerable dependencies/supply chain | Remote compromise or malicious package | `composer audit`, committed Composer lockfile, checksum-verified official Tailwind CLI, dependency updates and CI checks |
| Backup/key loss | Data disclosure or service loss | Encrypted backups, restore tests, separate environment keys and rotation documentation |

## Security decisions for implementation

- Laravel Policies and Gates are authoritative; hiding navigation or Blade elements is not access control.
- Store real email addresses for verification/reset, plus a separate indexed keyed blind index for lookup. Never use an email hash instead of the real address.
- Student codes are shown once at issue/regeneration; store only HMAC-SHA256 lookup values. PINs use Argon2id. Temporary `TMP-` codes are short-lived and status-only.
- Admin, finance, staff and instructors require TOTP 2FA. Recovery codes are one-time, hashed, and revocable.
- Payment proofs use private storage and authorized response streams. Enforce quotas and retention; never expose a public URL.
- Consultation fields use encrypted casts. Log each privileged read without logging consultation payloads.
- Live-session links are encrypted. Join endpoints recheck subscription, group membership and time window; log joins and apply per-user watermarking.
- Audit events exclude passwords, tokens, student codes, PINs, TOTP/recovery data, and consultation payloads. Database triggers or restricted DB privileges reject audit-row updates/deletions.
- Composer dependencies and lockfiles are checked in CI with `composer audit`; the standalone Tailwind CLI is pinned and checksum-verified. No Node/npm toolchain is used.
- Public content, search and sitemap include only active, published content.
