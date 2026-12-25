<?php
/**
 * Kyokushin Karate Club Manager — English-First Grading Syllabus
 * Sovereign standalone curriculum covering Kyu & Dan progression:
 * Kihon (Basics), Ido-geiko (Moving Basics), Kata (Forms), and Kumite.
 */
declare(strict_types=1);

/** Core Kyokushin Principles (English-first with optional Japanese reference) */
function judo_mottos(): array {
    return [
        'seiryoku' => [
            'kanji' => '極真精神',
            'romaji' => 'The Ultimate Truth',
            'english' => 'Train Body, Mind & Spirit Through Discipline',
            'meaning' => 'Keep your head low, eyes high, mouth shut; base yourself on filial piety and help others.',
            'author' => 'Sosai Masutatsu Oyama (1923–1994)',
        ],
        'jita' => [
            'kanji' => '押忍 · Osu',
            'romaji' => 'Perseverance Under Pressure',
            'english' => 'Patience, Respect & Never Giving Up',
            'meaning' => 'Push past your limits in training while showing unwavering respect to instructors and partners.',
            'author' => 'Kyokushin Dojo Kun',
        ],
        'fukuda' => [
            'kanji' => '礼節 · 謙虚',
            'romaji' => 'Courtesy & Humility',
            'english' => 'True Strength Is Measured by Restraint',
            'meaning' => 'We will observe the rules of courtesy, respect our seniors, and refrain from violence.',
            'author' => 'Kyokushin Dojo Kun',
        ],
    ];
}

/** Complete Kyokushin Grade List (English-first) */
function grades(): array {
    static $grades = null;
    if ($grades) return $grades;

    $grades = [
        'foundations' => [
            'slug' => 'foundations',
            'level' => 0,
            'name' => 'Foundations (White Belt)',
            'japanese' => '無級 · 白帯',
            'belt' => 'White Belt',
            'belt_color' => '#E8EEEC',
            'belt_text' => '#0D1E1C',
            'min_time' => 'Introductory',
            'points_required' => 0,
            'equivalency' => 'Entry level — Dojo etiquette, stances, basic punches, blocks & front kicks',
            'purpose' => 'Dojo etiquette, basic stances, straight punches, fundamental blocks, and safe partner work.',
            'intro' => 'Every Kyokushin karateka starts with posture, breathing, respect, and crisp foundational basics.',
            'sections' => [
                'etiquette' => [
                    'title' => 'Dojo Etiquette & Conditioning',
                    'intro' => 'Conduct on the floor, uniform care, and warm-up discipline.',
                    'items' => [
                        'k01' => ['label' => 'Dojo Kun — Recite and explain the core dojo precepts', 'sub' => 'Respect, effort, courtesy, and self-control inside and outside the dojo.'],
                        'k02' => ['label' => 'Dogi & Belt Care — Wearing and tying the obi properly', 'sub' => 'Clean uniform, left lapel over right, square knot.'],
                        'k03' => ['label' => 'Bowing & Seiza — Standing bow (Ritsu-rei) and kneeling etiquette', 'sub' => 'Correct posture and focus when entering/leaving the mat.'],
                    ],
                ],
                'stances' => [
                    'title' => 'Fundamental Stances & Basics (Kihon)',
                    'intro' => 'Balanced stances and clean, snapping strikes.',
                    'items' => [
                        'k04' => ['label' => 'Ready, Attention & Horse Stances (Fudo-dachi, Yoi-dachi, Kiba-dachi)', 'sub' => 'Weight distribution, knee alignment, and grounded posture.'],
                        'k05' => ['label' => 'Straight Punches — Middle & High (Seiken Chudan / Jodan Tsuki)', 'sub' => 'Correct fist alignment, hip rotation, and pull-back (hikite).'],
                        'k06' => ['label' => 'Rising Block & Lower Parry (Jodan Uke & Gedan Barai)', 'sub' => 'Clear blocking angles and strong forearm structure.'],
                        'k07' => ['label' => 'Front Snap Kick & Knee Strike (Mae Geri & Hiza Geri)', 'sub' => 'Chambering the knee, striking with the ball of the foot, clean retraction.'],
                    ],
                ],
            ],
        ],

        '10th-kyu' => [
            'slug' => '10th-kyu',
            'level' => 1,
            'name' => '10th Kyu (Orange Belt)',
            'japanese' => '十級 · 橙帯',
            'belt' => 'Orange Belt',
            'belt_color' => '#E67E22',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 3 months',
            'points_required' => 0,
            'equivalency' => '10th–9th Kyu Orange Belt Standard',
            'purpose' => 'Core stances, outside/inside blocks, Taikyoku Kata 1–2, and introductory pad/partner drills.',
            'intro' => 'Orange belt builds coordination between stances, blocks, and stepping combinations.',
            'sections' => [
                'kihon' => [
                    'title' => 'Basic Techniques (Kihon)',
                    'intro' => 'Stationary strikes, blocks, and kicks.',
                    'items' => [
                        'k10_01' => ['label' => 'Middle & Forearm Blocks (Chudan Soto-uke & Uchi-uke)', 'sub' => 'Strong rotation from hip to shoulder line.'],
                        'k10_02' => ['label' => 'Knife-Hand Lower Block & Groin Kick (Shuto Mawashi Uke / Kin Geri)', 'sub' => 'Controlled target height and balance.'],
                        'k10_03' => ['label' => 'Forward Stance (Zenkutsu-dachi) & Back Stance (Kokutsu-dachi)', 'sub' => '70/30 weight distribution and stable transitions.'],
                    ],
                ],
                'kata' => [
                    'title' => 'Forms & Moving Basics (Ido-geiko & Kata)',
                    'intro' => 'Stepping combinations and first formal kata.',
                    'items' => [
                        'k10_04' => ['label' => 'Taikyoku Sono Ichi & Sono Ni', 'sub' => 'Correct turns, stance depth, and kiai timing.'],
                        'k10_05' => ['label' => 'Stepping Punch & Block Combinations in Zenkutsu-dachi', 'sub' => 'Smooth hip level without bobbing up and down.'],
                        'k10_06' => ['label' => 'Light Controlled Partner Drills (Yakusoku Kumite)', 'sub' => 'Distance awareness and clean guard.'],
                    ],
                ],
            ],
        ],

        '8th-kyu' => [
            'slug' => '8th-kyu',
            'level' => 2,
            'name' => '8th Kyu (Blue Belt)',
            'japanese' => '八級 · 青帯',
            'belt' => 'Blue Belt',
            'belt_color' => '#2563EB',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 6 months',
            'points_required' => 0,
            'equivalency' => '8th–7th Kyu Blue Belt Standard',
            'purpose' => 'Roundhouse kicks, elbow strikes, Pinan Kata 1, and controlled free sparring.',
            'intro' => 'Blue belt introduces roundhouse kicking mechanics, close-range strikes, and introductory kumite.',
            'sections' => [
                'kihon' => [
                    'title' => 'Kihon & Striking Combinations',
                    'intro' => 'Power generation through hip rotation.',
                    'items' => [
                        'k8_01' => ['label' => 'Roundhouse Kick — Low, Middle & High (Mawashi Geri)', 'sub' => 'Pivot on the standing foot, shin/instep alignment.'],
                        'k8_02' => ['label' => 'Side Kick & Elbow Strikes (Yoko Geri & Hiji Ate)', 'sub' => 'Chambering for side thrust and close-range elbow angles.'],
                        'k8_03' => ['label' => 'Knife-Hand Strikes (Shuto Sakotsu Uchi / Mawashi Uchi)', 'sub' => 'Relaxed speed into crisp impact.'],
                    ],
                ],
                'kata_kumite' => [
                    'title' => 'Kata & Kumite',
                    'intro' => 'First Pinan form and structured sparring.',
                    'items' => [
                        'k8_04' => ['label' => 'Taikyoku Sono San & Pinan Sono Ichi', 'sub' => 'Clean rhythm, sharp turns, and breathing control.'],
                        'k8_05' => ['label' => '2-Minute Controlled Kumite Rounds (3+ rounds)', 'sub' => 'Hands up, body conditioning, and combination flow.'],
                    ],
                ],
            ],
        ],

        '6th-kyu' => [
            'slug' => '6th-kyu',
            'level' => 3,
            'name' => '6th Kyu (Yellow Belt)',
            'japanese' => '六級 · 黄帯',
            'belt' => 'Yellow Belt',
            'belt_color' => '#E5A918',
            'belt_text' => '#1A180E',
            'min_time' => 'Minimum 9 months',
            'points_required' => 0,
            'equivalency' => '6th–5th Kyu Yellow Belt Standard',
            'purpose' => 'Sanchin stance, back kicks, Pinan 2–3, and sustained full-contact conditioning.',
            'intro' => 'Yellow belt develops dynamic footwork, combinations off the jab-cross, and deeper kata.',
            'sections' => [
                'kihon' => [
                    'title' => 'Intermediate Kihon & Kicking',
                    'intro' => 'Combining hand combinations with kicks.',
                    'items' => [
                        'k6_01' => ['label' => 'Back Kick & Axe Kick (Ushiro Geri & Kakato Otoshi)', 'sub' => 'Looking over the shoulder before extending Ushiro Geri.'],
                        'k6_02' => ['label' => 'Sanchin-dachi & Ibuki Breathing', 'sub' => 'Rooted stance tension and diaphragmatic breathing.'],
                        'k6_03' => ['label' => '3-Count Punch-Kick Combinations (Tsuki + Low/Mid Mawashi Geri)', 'sub' => 'Seamless weight transfer between hands and legs.'],
                    ],
                ],
                'kata_kumite' => [
                    'title' => 'Kata & Kumite',
                    'intro' => 'Pinan progression and stamina testing.',
                    'items' => [
                        'k6_04' => ['label' => 'Pinan Sono Ni & Pinan Sono San', 'sub' => 'Accurate stances, double blocks, and balance.'],
                        'k6_05' => ['label' => '5-Round Continuous Kumite Assessment', 'sub' => 'Maintaining guard, footwork, and spirit under fatigue.'],
                    ],
                ],
            ],
        ],

        '4th-kyu' => [
            'slug' => '4th-kyu',
            'level' => 4,
            'name' => '4th Kyu (Green Belt)',
            'japanese' => '四級 · 緑帯',
            'belt' => 'Green Belt',
            'belt_color' => '#1F8A4D',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 12 months',
            'points_required' => 0,
            'equivalency' => '4th–3rd Kyu Green Belt Standard',
            'purpose' => 'Senior Kyu technical standard: Sanchin-no-Kata, Pinan 4–5, and spinning kicks.',
            'intro' => 'Green belt marks the transition into senior kyu training—combining power, timing, and teaching assistance.',
            'sections' => [
                'kihon' => [
                    'title' => 'Senior Kyu Kihon & Footwork',
                    'intro' => 'Angled attacks and counter-kicking.',
                    'items' => [
                        'k4_01' => ['label' => 'Spinning Back Kick & Wheel Kick (Ushiro Mawashi Geri)', 'sub' => 'Tight spin axis and controlled follow-through.'],
                        'k4_02' => ['label' => 'Inside/Outside Crescent Kicks (Uchi / Soto Mawashi Keage)', 'sub' => 'Hip mobility and target precision.'],
                        'k4_03' => ['label' => 'Sanchin-no-Kata', 'sub' => 'Dynamic tension, posture, and breath control.'],
                    ],
                ],
                'kata_kumite' => [
                    'title' => 'Kata & Kumite',
                    'intro' => 'Advanced Pinan forms and 8+ round kumite.',
                    'items' => [
                        'k4_04' => ['label' => 'Pinan Sono Yon & Pinan Sono Go', 'sub' => 'Tempo changes, jump/drop transitions, and kiai.'],
                        'k4_05' => ['label' => '8-Round Knockdown-Rules Kumite', 'sub' => 'Effective body shots, low kicks, and ring control.'],
                    ],
                ],
            ],
        ],

        '2nd-kyu' => [
            'slug' => '2nd-kyu',
            'level' => 5,
            'name' => '2nd Kyu (Brown Belt)',
            'japanese' => '二級 · 茶帯',
            'belt' => 'Brown Belt',
            'belt_color' => '#784826',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 18 months',
            'points_required' => 0,
            'equivalency' => '2nd–1st Kyu Brown Belt Standard',
            'purpose' => 'Pre-Black Belt mastery: Tensho, Yantsu, Tsuki-no-Kata, and 10+ round kumite.',
            'intro' => 'Brown belt prepares students for Shodan through advanced kata, conditioning, and mentoring junior belts.',
            'sections' => [
                'kata' => [
                    'title' => 'Advanced Kata & Technical Mastery',
                    'intro' => 'Traditional Kyokushin senior forms.',
                    'items' => [
                        'k2_01' => ['label' => 'Yantsu & Tsuki-no-Kata', 'sub' => 'Explosive power, clean transitions, and spirit.'],
                        'k2_02' => ['label' => 'Tensho-no-Kata', 'sub' => 'Soft-to-hard circular blocks and Ibuki breathing.'],
                        'k2_03' => ['label' => 'Jumping Kicks (Tobi Mae Geri & Tobi Mawashi Geri)', 'sub' => 'Elevation, tuck, and balanced landing.'],
                    ],
                ],
                'kumite' => [
                    'title' => 'Kumite & Leadership',
                    'intro' => 'Endurance sparring and assistant coaching.',
                    'items' => [
                        'k2_04' => ['label' => '10-Round Continuous Kumite Assessment', 'sub' => 'Demonstrating composure, defense, and relentless spirit.'],
                        'k2_05' => ['label' => 'Tameshiwari (Board Breaking) Fundamentals', 'sub' => 'Seiken, Shuto, or Kakato technique with proper alignment.'],
                    ],
                ],
            ],
        ],

        '1st-dan' => [
            'slug' => '1st-dan',
            'level' => 6,
            'name' => '1st Dan (Black Belt / Shodan)',
            'japanese' => '初段 · 黒帯',
            'belt' => 'Black Belt',
            'belt_color' => '#14171A',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 12+ months at 1st Kyu',
            'points_required' => 10,
            'equivalency' => '1st Dan (Shodan) Black Belt Examination Standard',
            'purpose' => 'Complete Kihon, Ido-geiko, senior Kata (Saiha, Kanku, Gekisai), Tameshiwari, and 20-man Kumite.',
            'intro' => 'Shodan is the beginning of serious study—demonstrating technical maturity, physical endurance, and dojo leadership.',
            'sections' => [
                'kata' => [
                    'title' => 'Black Belt Kata & Bunkai',
                    'intro' => 'Senior forms and practical applications.',
                    'items' => [
                        'kd_01' => ['label' => 'Gekisai Dai, Gekisai Sho & Saiha', 'sub' => 'Sharpness, power generation, and practical bunkai explanation.'],
                        'kd_02' => ['label' => 'Kanku Dai & Seienchin (Overview)', 'sub' => 'Balance, long-form stamina, and precision.'],
                    ],
                ],
                'test' => [
                    'title' => 'Shodan Endurance, Tameshiwari & Coaching',
                    'intro' => 'The hallmark tests of Kyokushin Shodan.',
                    'items' => [
                        'kd_03' => ['label' => '20-Round Continuous Kumite Challenge', 'sub' => 'Sustained spirit, tactical adaptation, and clean sportsmanship.'],
                        'kd_04' => ['label' => 'Tameshiwari (Multi-Station Breaking)', 'sub' => 'Seiken, Shuto, Hiji, and Sokuto demonstrations.'],
                        'kd_05' => ['label' => 'Class Leadership & Junior Coaching Hours', 'sub' => 'Leading warm-ups, kihon, and mentoring kyu grades.'],
                    ],
                ],
            ],
        ],
    ];

    return $grades;
}

function all_belt_ranks(): array {
    return [
        'white' => 'White Belt / Foundations',
        '10th-kyu' => 'Orange Belt (10th–9th Kyu)',
        '8th-kyu' => 'Blue Belt (8th–7th Kyu)',
        '6th-kyu' => 'Yellow Belt (6th–5th Kyu)',
        '4th-kyu' => 'Green Belt (4th–3rd Kyu)',
        '2nd-kyu' => 'Brown Belt (2nd–1st Kyu)',
        '1st-dan' => 'Black Belt (1st Dan / Shodan)',
        '2nd-dan' => 'Black Belt (2nd Dan / Nidan)',
        '3rd-dan' => 'Black Belt (3rd Dan / Sandan)',
        '4th-dan' => 'Black Belt (4th Dan / Yondan)',
        '5th-dan' => 'Black Belt (5th Dan / Godan)',
    ];
}

function grade_get(string $slug): ?array {
    if ($slug === 'white') $slug = 'foundations';
    if (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $slug)) $slug = '1st-dan';
    return grades()[$slug] ?? null;
}

function user_grade_context(string $beltRank): array {
    $all = array_keys(grades());
    if ($beltRank === 'white') {
        $currentSlug = 'foundations';
    } elseif (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $beltRank)) {
        $currentSlug = '1st-dan';
    } elseif (isset(grades()[$beltRank])) {
        $currentSlug = $beltRank;
    } else {
        $currentSlug = 'foundations';
    }
    $idx = array_search($currentSlug, $all, true);
    if ($idx === false) $idx = 0;
    $nextSlug = ($idx < count($all) - 1) ? $all[$idx + 1] : $currentSlug;
    $prevSlug = ($idx > 0) ? $all[$idx - 1] : null;
    return [
        'current_slug' => $currentSlug,
        'current_grade' => grade_get($currentSlug),
        'next_slug' => $nextSlug,
        'next_grade' => grade_get($nextSlug),
        'prev_slug' => $prevSlug,
        'prev_grade' => $prevSlug ? grade_get($prevSlug) : null,
    ];
}

function gokyo_no_waza(): array {
    return [];
}

function katame_waza_library(): array {
    return [];
}

function documents(): array {
    return [
        [
            'slug' => 'kyokushin-syllabus',
            'title' => 'Kyokushin Grading Syllabus & Belt Requirements',
            'category' => 'Syllabus',
            'filename' => 'Dojo-Grading-Syllabus.pdf',
            'description' => 'Complete kyu and dan grading requirements, kata list, and kumite standards.',
        ],
        [
            'slug' => 'code-of-conduct',
            'title' => 'Dojo Kun & Member Code of Conduct',
            'category' => 'Club Policy',
            'filename' => 'Dojo-Code-of-Conduct.pdf',
            'description' => 'Safety, etiquette, protective gear rules, and dojo conduct.',
        ],
    ];
}

function judo_terminology(): array {
    return [
        ['jp' => '押忍', 'rom' => 'Osu', 'en' => 'Perseverance, respect, greeting, and acknowledgment'],
        ['jp' => '基本', 'rom' => 'Kihon', 'en' => 'Fundamental strikes, blocks, stances, and kicks'],
        ['jp' => '移動稽古', 'rom' => 'Ido-geiko', 'en' => 'Moving basics in stances'],
        ['jp' => '型', 'rom' => 'Kata', 'en' => 'Formal pre-arranged solo forms'],
        ['jp' => '組手', 'rom' => 'Kumite', 'en' => 'Sparring / full-contact combat practice'],
        ['jp' => '試し割り', 'rom' => 'Tameshiwari', 'en' => 'Board/tile breaking to test technique and power'],
        ['jp' => '正拳', 'rom' => 'Seiken', 'en' => 'Forefist (primary punching surface)'],
        ['jp' => '手刀', 'rom' => 'Shuto', 'en' => 'Knife-hand'],
        ['jp' => '回し蹴り', 'rom' => 'Mawashi Geri', 'en' => 'Roundhouse kick'],
        ['jp' => '前蹴り', 'rom' => 'Mae Geri', 'en' => 'Front snap kick'],
        ['jp' => '横蹴り', 'rom' => 'Yoko Geri', 'en' => 'Side kick'],
        ['jp' => '後ろ蹴り', 'rom' => 'Ushiro Geri', 'en' => 'Back thrust kick'],
        ['jp' => '前屈立ち', 'rom' => 'Zenkutsu-dachi', 'en' => 'Forward stance'],
        ['jp' => '後屈立ち', 'rom' => 'Kokutsu-dachi', 'en' => 'Back stance'],
        ['jp' => '騎馬立ち', 'rom' => 'Kiba-dachi', 'en' => 'Horse-riding stance'],
        ['jp' => '三戦立ち', 'rom' => 'Sanchin-dachi', 'en' => 'Hourglass tension stance'],
        ['jp' => '気合', 'rom' => 'Kiai', 'en' => 'Focused spirit shout'],
        ['jp' => '始め', 'rom' => 'Hajime', 'en' => 'Begin'],
        ['jp' => 'やめ', 'rom' => 'Yame', 'en' => 'Stop'],
        ['jp' => '一本', 'rom' => 'Ippon', 'en' => 'Full point (knockout or decisive knockdown)'],
        ['jp' => '技あり', 'rom' => 'Waza-ari', 'en' => 'Half point (momentary knockdown or loss of will)'],
    ];
}

function grade_total_items(string $slug): int {
    $g = grade_get($slug);
    if (!$g) return 0;
    $count = 0;
    foreach ($g['sections'] as $sec) {
        $count += count($sec['items']);
    }
    return $count;
}

function grade_progress_stats(int $userId, string $slug): array {
    $g = grade_get($slug);
    if (!$g) return ['done' => 0, 'failed' => 0, 'total' => 0, 'pct' => 0];
    $userProgress = user_progress_all($userId);
    $total = 0;
    $done = 0;
    $failed = 0;
    foreach ($g['sections'] as $sec) {
        foreach ($sec['items'] as $key => $item) {
            $total++;
            if (isset($userProgress[$key])) {
                if (($userProgress[$key]['status'] ?? 'passed') === 'failed') {
                    $failed++;
                } else {
                    $done++;
                }
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}

function overall_progress_stats(int $userId): array {
    $userProgress = user_progress_all($userId);
    $total = 0;
    $done = 0;
    $failed = 0;
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $key => $item) {
                $total++;
                if (isset($userProgress[$key])) {
                    if (($userProgress[$key]['status'] ?? 'passed') === 'failed') {
                        $failed++;
                    } else {
                        $done++;
                    }
                }
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}
