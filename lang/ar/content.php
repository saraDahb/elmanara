<?php

$adultInstituteLevels = [
    [
        'slug' => 'year-1',
        'name' => 'السنة الأولى',
        'items' => [
            ['term' => 1, 'subject' => 'العقيدة', 'content' => 'الأصول الثلاثة – القواعد الأربع - القواعد المثلى'],
            ['term' => 1, 'subject' => 'الحديث', 'content' => 'الأربعون النووية'],
            ['term' => 1, 'subject' => 'الفقه', 'content' => 'الطهارة'],
            ['term' => 2, 'subject' => 'العقيدة', 'content' => 'كتاب التوحيد'],
            ['term' => 2, 'subject' => 'الحديث', 'content' => 'الأدب في البخاري'],
            ['term' => 2, 'subject' => 'الفقه', 'content' => 'الصلاة'],
        ],
    ],
    [
        'slug' => 'year-2',
        'name' => 'السنة الثانية',
        'items' => [
            ['term' => 1, 'subject' => 'العقيدة', 'content' => 'الواسطية'],
            ['term' => 1, 'subject' => 'الحديث', 'content' => 'كتاب الرقاق'],
            ['term' => 1, 'subject' => 'الفقه', 'content' => 'الصيام'],
            ['term' => 2, 'subject' => 'العقيدة', 'content' => 'كشف الشبهات - نواقض الإيمان'],
            ['term' => 2, 'subject' => 'الحديث', 'content' => 'كتاب الإيمان'],
            ['term' => 2, 'subject' => 'الفقه', 'content' => 'الجنائز – الحج – الزكاة'],
        ],
    ],
    [
        'slug' => 'year-3',
        'name' => 'السنة الثالثة',
        'items' => [
            ['term' => 1, 'subject' => 'العقيدة', 'content' => 'الأصول الستة- الكبائر'],
            ['term' => 1, 'subject' => 'الحديث', 'content' => 'كتاب العلم'],
            ['term' => 1, 'subject' => 'الفقه', 'content' => 'النكاح – الصداق – الطلاق – النفقات – العدة'],
            ['term' => 2, 'subject' => 'العقيدة', 'content' => 'الاعتصام للبربهاري'],
            ['term' => 2, 'subject' => 'الحديث', 'content' => 'كتاب الفتن'],
            ['term' => 2, 'subject' => 'الفقه', 'content' => 'الجهاد - البيوع'],
        ],
    ],
];

return [
    'about_us' => [
        'mission' => 'ترسيخ وعيٍ متكامل يرتكز على القرآن والعلم الشرعي الصحيح وفق منهج الصحابة الكرام رضوان الله عليهم، وتنمية المهارات اللغوية، وتعزيز القيم التربوية؛ ليغدو المتعلم واعيًا بدينه، معتزًّا بهويته ولغته، قادرًا على العيش بنفس آمنة مطمئنة',
        'staff' => 'كادر تعليمي مؤهل تربويًا وشرعيًا وأكاديميًا للتعامل مع جميع المراحل العمرية للأسرة المسلمة، تحت إشراف إداري متخصص بخبرة أكثر من 15 عامًا في التربية والتعليم',
        'affiliation' => 'تابعًا لجمعية أهل القرآن والسنة للشيخ علي الطهطاوي رحمه الله تعالى وأبنائه',
    ],
    'programs' => [
        'quran-school' => [
            'name' => 'مدرسة القرآن',
            'age_min' => 3,
            'age_max' => 10,
            'tracks' => [
                'children' => [
                    'name' => 'الأطفال',
                    'availability' => 'active',
                    'age_min' => 3,
                    'age_max' => 10,
                    'levels' => [
                        ['slug' => 'level-1', 'name' => 'المستوى الأول'],
                        ['slug' => 'level-2', 'name' => 'المستوى الثاني'],
                        ['slug' => 'level-3', 'name' => 'المستوى الثالث'],
                        ['slug' => 'level-4', 'name' => 'المستوى الرابع'],
                    ],
                ],
                'boys' => ['name' => 'الصبيان', 'availability' => 'upcoming', 'age_min' => 10, 'age_max' => 18],
                'girls' => ['name' => 'الفتيات', 'availability' => 'upcoming', 'age_min' => 10, 'age_max' => 18],
                'men' => ['name' => 'الرجال', 'availability' => 'upcoming'],
                'women' => ['name' => 'النساء', 'availability' => 'upcoming'],
                'advanced' => ['name' => 'المتقدمين', 'availability' => 'upcoming'],
                'free-circles' => [
                    'name' => 'حلقات القرآن الحرة',
                    'levels' => [
                        ['slug' => 'individual', 'name' => 'حلقات فردية'],
                        ['slug' => 'group', 'name' => 'حلقات جماعية'],
                        ['slug' => 'recitation-correction', 'name' => 'تصحيح التلاوة'],
                        ['slug' => 'reflection', 'name' => 'حلقات التدبر'],
                    ],
                ],
                'tajweed' => [
                    'name' => 'التجويد',
                    'levels' => [
                        ['slug' => 'beginner', 'name' => 'تجويد مبتدئ'],
                        ['slug' => 'intermediate', 'name' => 'تجويد متوسط'],
                        ['slug' => 'advanced', 'name' => 'تجويد متقدم'],
                    ],
                ],
                'azhar-curriculum' => [
                    'name' => 'منهج الأزهر',
                    'levels' => [
                        ['slug' => 'primary-1-3', 'name' => 'من 1-3 ابتدائي'],
                        ['slug' => 'primary-4-6', 'name' => '4-6 ابتدائي'],
                        ['slug' => 'preparatory', 'name' => 'الإعدادي'],
                        ['slug' => 'secondary', 'name' => 'الثانوي'],
                    ],
                ],
                'adult-khatm' => [
                    'name' => 'التقديم في مدرسة القرآن للنساء/ الرجال',
                    'availability' => 'upcoming',
                    'levels' => [
                        ['slug' => 'level-1', 'name' => 'المستوى الأول', 'description' => 'يختم خلال 6 سنوات'],
                        ['slug' => 'level-2', 'name' => 'المستوى الثاني', 'description' => 'يختم خلال 5 سنوات'],
                        ['slug' => 'level-3', 'name' => 'المستوى الثالث', 'description' => 'يختم خلال 4 سنوات'],
                        ['slug' => 'level-4', 'name' => 'المستوى الرابع', 'description' => 'يختم خلال 3 سنوات'],
                    ],
                ],
            ],
        ],
        'sharia-children' => [
            'name' => 'معهد العلوم الشرعية للأطفال',
            'age_min' => 6,
            'age_max' => 11,
            'tracks' => [
                'children' => [
                    'name' => 'الأطفال',
                    'availability' => 'active',
                    'age_min' => 6,
                    'age_max' => 11,
                    'levels' => [
                        [
                            'slug' => 'level-1',
                            'name' => 'المستوى الأول',
                            'age_min' => 6,
                            'age_max' => 6,
                            'items' => [
                                ['term' => 1, 'subject' => 'العقيدة', 'content' => 'الأصول الثلاثة'],
                                ['term' => 1, 'subject' => 'الفقه', 'content' => 'باب الاستنجاء – سنن الفطرة - صفة الوضوء- نواقض الوضوء'],
                                ['term' => 1, 'subject' => 'الحديث', 'content' => 'الأربعون النووية'],
                                ['term' => 2, 'subject' => 'العقيدة', 'content' => 'القواعد الأربع'],
                                ['term' => 2, 'subject' => 'الفقه', 'content' => 'المسح على الخفيين – التيمم'],
                                ['term' => 2, 'subject' => 'الحديث', 'content' => 'الأربعون النووية'],
                                ['term' => null, 'subject' => 'القرآن', 'content' => 'من الجزء 25 إلى 30'],
                            ],
                        ],
                        [
                            'slug' => 'level-2',
                            'name' => 'المستوى الثاني',
                            'age_min' => 7,
                            'age_max' => 7,
                            'items' => [
                                ['term' => 1, 'subject' => 'العقيدة', 'content' => 'منظومة سلم الوصول'],
                                ['term' => 1, 'subject' => 'الفقه', 'content' => 'شروط الصلاة – واجبات الصلاة – سنن الصلاة – ما يبطل الصلاة'],
                                ['term' => 1, 'subject' => 'الحديث', 'content' => 'الأدب في البخاري'],
                                ['term' => 2, 'subject' => 'العقيدة', 'content' => 'منظومة سلم الوصول'],
                                ['term' => 2, 'subject' => 'الفقه', 'content' => 'مواقيت الصلاة – النوافل -'],
                                ['term' => 2, 'subject' => 'الحديث', 'content' => 'الأدب في البخاري'],
                                ['term' => null, 'subject' => 'القرآن', 'content' => 'من الجزء 20 إلى 25'],
                            ],
                        ],
                        [
                            'slug' => 'level-3',
                            'name' => 'المستوى الثالث',
                            'age_min' => 8,
                            'age_max' => 8,
                            'items' => [
                                ['term' => 1, 'subject' => 'العقيدة', 'content' => 'كتاب التوحيد'],
                                ['term' => 1, 'subject' => 'الفقه', 'content' => 'باب النجاسات ثم فصل البنات عن الأولاد ( البنات: حيض / الأولاد: صلاة الجماعة)'],
                                ['term' => 1, 'subject' => 'الحديث', 'content' => 'الرقاق'],
                                ['term' => 2, 'subject' => 'العقيدة', 'content' => 'كتاب التوحيد'],
                                ['term' => 2, 'subject' => 'الفقه', 'content' => 'أوقات النهي عن الصلاة – فيما يكره في الصلاة'],
                                ['term' => 2, 'subject' => 'الحديث', 'content' => 'الرقاق'],
                                ['term' => null, 'subject' => 'القرآن', 'content' => 'من الجزء 15 إلى 20'],
                            ],
                        ],
                        [
                            'slug' => 'level-4',
                            'name' => 'المستوى الرابع',
                            'age_min' => 9,
                            'age_max' => 9,
                            'items' => [
                                ['term' => 1, 'subject' => 'العقيدة', 'content' => 'الكبائر'],
                                ['term' => 1, 'subject' => 'الفقه', 'content' => 'صلاة أهل الأعذار – آداب الإمامة والإتمام'],
                                ['term' => 1, 'subject' => 'الحديث', 'content' => 'العلم'],
                                ['term' => 2, 'subject' => 'العقيدة', 'content' => 'الكبائر'],
                                ['term' => 2, 'subject' => 'الفقه', 'content' => 'أحكام الصيام'],
                                ['term' => 2, 'subject' => 'الحديث', 'content' => 'الإيمان'],
                                ['term' => null, 'subject' => 'القرآن', 'content' => 'من الجزء 10 إلى 15'],
                            ],
                        ],
                        [
                            'slug' => 'level-5',
                            'name' => 'المستوى الخامس',
                            'age_min' => 10,
                            'age_max' => 10,
                            'items' => [
                                ['term' => 1, 'subject' => 'العقيدة', 'content' => 'نواقض الإيمان – كتاب الإيمان'],
                                ['term' => 1, 'subject' => 'الفقه', 'content' => 'كتاب الحج – كتاب الزكاة'],
                                ['term' => 1, 'subject' => 'الحديث', 'content' => 'الفتن'],
                                ['term' => 2, 'subject' => 'العقيدة', 'content' => 'الأصول الستة الإمام أحمد'],
                                ['term' => 2, 'subject' => 'الفقه', 'content' => 'كتاب البيوع'],
                                ['term' => 2, 'subject' => 'الحديث', 'content' => 'الفتن'],
                                ['term' => null, 'subject' => 'القرآن', 'content' => 'من الجزء 5 إلى 10'],
                            ],
                        ],
                        [
                            'slug' => 'level-6',
                            'name' => 'المستوى السادس',
                            'age_min' => 11,
                            'age_max' => 11,
                            'items' => [
                                ['term' => null, 'subject' => 'العقيدة', 'content' => 'الأصول الستة'],
                                ['term' => null, 'subject' => 'القرآن', 'content' => 'من الجزء 1 إلى 5'],
                            ],
                        ],
                    ],
                ],
                'boys' => ['name' => 'الصبيان', 'availability' => 'upcoming', 'age_min' => 10, 'age_max' => 18],
                'girls' => ['name' => 'الفتيات', 'availability' => 'upcoming', 'age_min' => 10, 'age_max' => 18],
                'men' => ['name' => 'الرجال', 'availability' => 'upcoming'],
                'women' => ['name' => 'النساء', 'availability' => 'upcoming'],
            ],
        ],
        'sharia-adults' => [
            'name' => 'معهد العلوم الشرعية للكبار',
            'tracks' => [
                'men' => ['name' => 'للرجال', 'levels' => $adultInstituteLevels],
                'women' => ['name' => 'للنساء', 'levels' => $adultInstituteLevels],
                'learning-options' => [
                    'name' => 'الخطة الزمنية',
                    'levels' => [
                        ['slug' => 'free-self-study', 'name' => 'تعليم ذاتي مجاني'],
                        ['slug' => 'direct-teaching', 'name' => 'تعليم مباشر بأجر سنوي'],
                    ],
                ],
            ],
        ],
        'homeschooling-next-year' => [
            'name' => 'الهوم سكولينج للعام القادم',
            'description' => 'من سن 3 إلى 6 سنوات',
            'availability' => 'upcoming',
            'feature_flag' => 'homeschooling_next_year',
            'age_min' => 3,
            'age_max' => 6,
            'tracks' => [
                'faith-and-quran' => [
                    'name' => 'المحور الشرعي والإيماني',
                    'levels' => [
                        ['slug' => 'quran', 'name' => 'القرآن الكريم', 'items' => [
                            ['term' => null, 'subject' => 'القرآن الكريم', 'content' => 'حصص تفاعلية تركز على فهم القرآن والحفظ التراكمي للآيات بالتدريج بمنهجية تناسب سن الطفل.'],
                        ]],
                        ['slug' => 'sharia', 'name' => 'العلم الشرعي', 'items' => [
                            ['term' => null, 'subject' => 'العلم الشرعي', 'content' => 'بناء الطفل إيمانيًا من خلال بطاقات تعليمية مبسطة.'],
                        ]],
                        ['slug' => 'faith-values', 'name' => 'غرس الإيمان', 'items' => [
                            ['term' => null, 'subject' => 'غرس الإيمان', 'content' => 'ترسيخ القيم الإيمانية والتربوية في نفوس الأطفال بأساليب محببة ومناسبة لمداركهم.'],
                            ['term' => null, 'subject' => 'تعظيم القرآن', 'content' => 'تعليم كتاب الله وتدبر آياته ليكون القرآن والسنة منهج حياة.'],
                        ]],
                    ],
                ],
                'academic' => [
                    'name' => 'المحور الأكاديمي (العلوم الأساسية)',
                    'levels' => [
                        ['slug' => 'arabic', 'name' => 'لغتي الخالدة (اللغة العربية)', 'items' => [
                            ['term' => null, 'subject' => 'اللغة العربية', 'content' => 'تأسيس في التعرف على الحروف والتمهيد للقراءة والكتابة بأساليب تفاعلية تزرع حب اللغة العربية في نفوسهم.'],
                        ]],
                        ['slug' => 'mathematics', 'name' => 'عالم الأرقام (الرياضيات)', 'items' => [
                            ['term' => null, 'subject' => 'الرياضيات', 'content' => 'تنمية التفكير المنطقي والرياضي من خلال الألعاب والأنشطة الرقمية.'],
                        ]],
                        ['slug' => 'english', 'name' => 'اللغات الأجنبية', 'items' => [
                            ['term' => null, 'subject' => 'اللغة الإنجليزية', 'content' => 'إكساب الطفل مفردات ومهارات التواصل باللغة الإنجليزية من خلال برامج محادثة تساعده على التعبير في المواقف الحياتية.'],
                        ]],
                        ['slug' => 'skills', 'name' => 'تنمية المهارات والمعارف', 'items' => [
                            ['term' => null, 'subject' => 'تنمية المهارات والمعارف', 'content' => 'أنشطة تهدف إلى تعزيز العمل الفردي والجماعي، وحل المشكلات، والتعامل مع المحيط بوعي وابتكار.'],
                        ]],
                    ],
                ],
                'remote-learning' => [
                    'name' => 'آلية التعلم (عن بعد)',
                    'levels' => [
                        ['slug' => 'live-interactive', 'name' => 'بث مباشر وتفاعلي', 'items' => [
                            ['term' => null, 'subject' => 'بث مباشر وتفاعلي', 'content' => 'تواصل بصري وسمعي مستمر بين الطفل والمعلمة والأطفال لضمان الانتباه والتركيز.'],
                        ]],
                        ['slug' => 'safe-environment', 'name' => 'بيئة آمنة', 'items' => [
                            ['term' => null, 'subject' => 'بيئة آمنة', 'content' => 'تعليم منزلي يمنح الطفل الراحة والأمان تحت إشراف الأهل وبإدارة تربوية محترفة.'],
                        ]],
                        ['slug' => 'home-activities', 'name' => 'أنشطة منزلية تطبيقية', 'items' => [
                            ['term' => null, 'subject' => 'أنشطة منزلية تطبيقية', 'content' => 'ربط الدروس بأنشطة عملية يقوم بها الطفل في منزله لتعزيز الفهم.'],
                        ]],
                    ],
                ],
                'why-manara' => [
                    'name' => 'لماذا تختارون مركز المنارة؟',
                    'levels' => [
                        ['slug' => 'teachers', 'name' => 'معلمات متخصصات', 'items' => [
                            ['term' => null, 'subject' => 'معلمات متخصصات', 'content' => 'كادر تعليمي مؤهل تربويًا وشرعيًا وأكاديميًا للتعامل مع مرحلة الطفولة المبكرة تحت إشراف إداري متخصص بخبرة أكثر من 15 عامًا في التربية والتعليم.'],
                        ]],
                        ['slug' => 'holistic-curriculum', 'name' => 'منهج شمولي', 'items' => [
                            ['term' => null, 'subject' => 'منهج شمولي', 'content' => 'توازن دقيق بين التربية الإيمانية والتحصيل العلمي التفاعلي.'],
                        ]],
                        ['slug' => 'family-partnership', 'name' => 'شراكة مع الأسرة', 'items' => [
                            ['term' => null, 'subject' => 'شراكة مع الأسرة', 'content' => 'الأهل شركاء النجاح ونوفر لهم اجتماعات تعريفية بالخطط التي نسير عليها وكذلك تقارير دورية عن تطور أطفالهم في مختلف المجالات.'],
                        ]],
                    ],
                ],
            ],
        ],
        'reinforcement-courses' => [
            'name' => 'دورات تقوية المناهج المدرسية',
            'description' => 'من الابتدائي إلى الثانوي',
            'availability' => 'upcoming',
            'feature_flag' => 'reinforcement_courses',
            'tracks' => [
                'arabic' => ['name' => 'اللغة العربية'],
                'english' => ['name' => 'اللغة الإنجليزية'],
                'mathematics' => ['name' => 'الرياضيات'],
                'science' => ['name' => 'العلوم'],
                'social-studies' => ['name' => 'الدراسات'],
                'free-booklets' => ['name' => 'ملازم مجانية'],
            ],
        ],
        'general-services' => [
            'name' => 'الخدمات العامة',
            'availability' => 'upcoming',
            'feature_flag' => 'general_services',
            'tracks' => [
                'teacher-preparation' => ['name' => 'قسم إعداد المعلمات'],
                'center-preparation' => ['name' => 'قسم إعداد مراكز'],
                'curriculum-design' => ['name' => 'قسم تصميم مناهج'],
            ],
        ],
        'clinic' => [
            'name' => 'بيوتات مطمئنة',
            'description' => 'قسم الاستشارات',
            'tracks' => [
                'psychological-counseling' => ['name' => 'استشارات نفسية'],
                'family-guidance' => ['name' => 'إرشاد أسري'],
                'behavior-modification' => ['name' => 'تعديل سلوك'],
                'speech-therapy' => ['name' => 'تخاطب'],
                'learning-difficulties' => ['name' => 'صعوبات تعلم'],
            ],
        ],
        'beneficial-knowledge' => [
            'name' => 'مدونة علم ينتفع به',
            'tracks' => [
                'printed-materials' => ['name' => 'قسم الورقيات'],
                'booklets' => ['name' => 'كتيبات'],
                'audio' => ['name' => 'قسم السمعيات'],
                'video' => [
                    'name' => 'قسم المرئيات',
                    'levels' => [
                        ['slug' => 'recorded-courses', 'name' => 'الدورات المسجلة (قسم العامي/ الفصحى)'],
                        ['slug' => 'cartoons', 'name' => 'حلقات كرتون متنوعة'],
                        ['slug' => 'children-women-courses', 'name' => 'دورات مرئية – أطفال ونساء'],
                    ],
                ],
                'waqf-library' => ['name' => 'المكتبة الوقفية'],
            ],
        ],
        'seasonal-programs' => [
            'name' => 'البرامج الموسمية المتجددة',
            'tracks' => [
                'summer' => ['name' => 'الأنشطة الصيفية'],
                'winter' => ['name' => 'الأنشطة الشتوية'],
                'ramadan' => ['name' => 'برنامج رمضان'],
                'best-days' => ['name' => 'أفضل أيام الدهر'],
                'children' => ['name' => 'برامج الأطفال'],
                'seasonal-innovations' => ['name' => 'بدع موسمية'],
            ],
        ],
        'non-arabic-education' => [
            'name' => 'التعليم لغير الناطقين بالعربية',
            'availability' => 'active',
            'tracks' => [],
        ],
    ],
];
