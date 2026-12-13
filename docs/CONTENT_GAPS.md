# Content Gaps

## Missing or undecided presentation content

- `التعليم لغير الناطقين بالعربية`: no ages, curriculum or level details. This service is active; show only supplied content and hide empty sections.
- Children's institute level 6: fiqh/hadith content missing.
- Adult institute «الأسماء الحسنى»: content missing; hide the empty line.
- Children's institute level 2, term 2 fiqh: slide text ends at «مواقيت الصلاة – النوافل -»; the final item is missing.
- Slide 21 is empty.
- Prices and plan/billing details are unspecified; keep plan records empty by default.
- Quran circle schedules are unspecified.
- Contact details and WhatsApp number are unspecified.
- Store products and product details are unspecified.

## Internal slide notes that must not enter the system

- «وارد التغيير في العقيدة»
- «هل ممكن أبحاث؟»

## Charity content: prohibited

No charity/donation content may be implemented. Tests should detect prohibited route names, table names, enum values, slugs and full section headings, including:

- «الجمعيات الخيرية»
- «خدمات خيرية»
- «حج محيى – منال»
- «قسم الكفالة»
- «قسم المنشئات»
- «قسم الإطعام»
- «خطوط المياه»

Do not treat generic billing language, including «اشتراك شهري» or «اشتراكات شهرية», as charity content.

## Deferred and active modules

Exactly three modules are deferred and disabled by default:

- الهوم سكولينج للعام القادم, ages 3-6. Slides 4-6 (المحاور، آلية التعلم عن بعد، لماذا تختارون المنارة) belong here, not in public «من نحن».
- دورات التقوية.
- الخدمات العامة (المراكز الأخرى).

التعليم لغير الناطقين بالعربية is active and is not behind a feature flag; only supplied content may be displayed.

## Empty content rule

Do not invent text, ages, fees, plans, schedules, contacts or names. Hide empty sections, except for explicitly deferred categories which may show a designed «قريبًا / قيد التجهيز» state.
