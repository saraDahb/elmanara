# Decisions and Deferred Questions

The Phase 0 questions have been answered as follows:

1. **Library borrowing:** No request workflow. Display borrowing conditions only.
2. **Education for non-Arabic speakers:** Active, not deferred. Display only existing source-approved content; hide empty sections. Record missing ages/curriculum in `CONTENT_GAPS.md`.
3. **Ages/categories:** Use slide 7 ages for Quran school: children 3-10, boys 10-18, girls 10-18, men and women. Children's Sharia institute is levels 1-6 for ages 6-11 only. Other categories are shown as «قريبًا» without invented plans.
4. **Plans and prices:** Admin-editable but empty by default. Seed no prices.
5. **Payment approvals:** `finance` approves/rejects. `admin` may override with a mandatory reason. Audit every action.
6. **Instructors:** Multiple instructors are supported, each managing only their assigned groups.
7. **Languages:** Arabic only for now. Store all UI strings in translation files so English can be added later.

## Implementation constraints carried forward

- Exactly three feature flags: homeschooling next year, reinforcement courses and general services.
- Charities and all related subsections remain fully removed.
- Do not add a borrowing-request entity or route.
- Do not create an API route file without a concrete documented API need.
- See `CONTENT_GAPS.md` for missing slide content; do not infer missing curriculum, prices, ages or schedules.
