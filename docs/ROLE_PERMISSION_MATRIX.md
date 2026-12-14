# Approved Role and Permission Matrix

This matrix is the approved authorization baseline for Phase 2. Policies must enforce these permissions server-side; UI visibility is not an authorization control.

## Authentication and account rules

- Admin, finance, instructor, and staff are staff-type roles and require TOTP.
- TOTP remains mandatory when a user with any staff-type role also has member or guardian roles.
- Adults and guardians authenticate with email and password.
- Children authenticate with a student code and PIN.
- An adult who is also a guardian holds both `member` and `guardian`.
- Guardians are scoped to their own explicitly linked children.
- Staff is deny-by-default: own account and public pages only unless separately granted a specific permission.

| Action | Anonymous | Admin | Finance | Instructor | Member | Guardian | Student | Staff |
|---|---|---|---|---|---|---|---|---|
| Authenticate | Public access | Email/password + TOTP | Email/password + TOTP | Email/password + TOTP | Email/password | Email/password | Student code + PIN | Own account + TOTP |
| View published public pages | Yes | Yes | Yes | Yes | Yes | Yes | Yes | Yes |
| Submit registration request | Submit own request | Review/manage requests | No | No | Submit own | Submit for own linked child | No | No |
| View own account/profile | No | Administer accounts | Own account | Own account | Own | Own | Own | Own account only |
| View learning progress | No | Administrative access | No | Assigned groups only | Own | Own linked children only | Own | No |
| View child profile/progress | No | Administrative access | No | Assigned groups only, minimum necessary | No, unless also guardian | No | No | No |
| Manage sessions, attendance, assignments, and grading | No | Administrative access | No | Assigned groups only | No | No | No | No |
| Participate in own classes and submit own assignments | No | Only if also a learner | No | Only if also a learner | Own authorized groups | No | Own authorized groups | No |
| Submit/view own payment | No | Only if also member/guardian | Only if also member/guardian | Only if also member/guardian | Own | Own or own linked child's | No | Only if also member/guardian |
| View payment review queue | No | Yes, for administration/overrides | Yes, minimum necessary | No | No | No | No | No |
| Approve/reject payment | No | No; overrides are separate | Pending payments except own | No | No | No | No | No |
| Override payment decision | No | Yes, mandatory reason, never own payment | No | No | No | No | No | No |
| Issue/regenerate/revoke student code | No | Yes, audited | No | No | No | No | No | No |
| Reset linked child's PIN | No | Admin action, audited | No | No | No | Yes, own linked child only, after re-entering guardian password; audited | No | No |
| Change own student code or PIN | No | Admin may administer credentials | No | No | No | No | No | No |
| View own consultation request/status | No | No, unless separately authorized as designated clinic staff | No | No, unless separately authorized as designated clinic staff | Own request/status only | Own or linked child's request/status only | No | Only when designated clinic staff and separately permitted |
| Read consultation payload/internal notes | No | Only if also designated clinic staff and granted separate consultation permission; every read audited | No, unless separately designated clinic staff and granted permission | No, unless separately designated clinic staff and granted permission | No | No | No | Only when designated clinic staff and separately permitted; every read audited |
| Grant/revoke clinic consultation permission | No | Designate/revoke, audited | No | No | No | No | No | No |
| Manage roles and feature flags | No | Yes, audited | No | No | No | No | No | No |
| Update/delete audit events | No | No | No | No | No | No | No | No |
| Bootstrap first administrator | No | Interactive Artisan command only; no default/seeded password | No | No | No | No | No | No |

Users may hold multiple applicable roles. Permissions are combined only where explicitly granted above; a staff-type role always imposes TOTP. Member/guardian payment access applies to users who hold those roles, including users who also hold staff roles. No user may approve, reject, or override their own payment.

Consultation payload access is not implied by the admin role. It requires the staff role plus a separate consultation permission assigned to specifically designated clinic staff. Granting or revoking that permission is audited. Admins who do not meet that requirement cannot read payloads. Members and guardians can see only their own request/status or that of their own linked child, never internal staff notes. Students have no consultation access.

The first admin must be created with an interactive Artisan command. It must not accept a password as a command-line argument, seed a default password, or expose a web bootstrap route.
