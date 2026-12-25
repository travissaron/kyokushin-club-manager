<?php
/**
 * Kyokushin Club Manager — English-First Grading Syllabus (MIT)
 *
 * Sovereign standalone curriculum covering 10th Kyu through Dan progression:
 * Stances (Dachi), Kihon (Tsuki, Uchi, Uke, Geri), Ido-geiko, Kata & Bunkai,
 * Self-Defence, Kumite, Conditioning, and Grading Questionnaires.
 *
 * Source Attribution & Non-Affiliation:
 * Curriculum structure informed by publicly available Kyokushin Karate
 * syllabi (including IKO-1 / WKO Shinkyokushinkai standards and the
 * Kyokushin Karate Gold Coast Inc. v2021.1 reference syllabus).
 * DoGymPortal and this club portal are independent and are not affiliated
 * with, endorsed by, or representing Kyokushin Karate Gold Coast Inc.,
 * IKO Kyokushinkaikan, or WKO Shinkyokushinkai.
 */
declare(strict_types=1);

/** Core Kyokushin Principles (English-first with Japanese reference) */
function kyokushin_mottos(): array {
    return [
        'osu' => [
            'kanji' => '押忍 · Osu',
            'romaji' => 'Oshi (Push) + Shinobu (Endure)',
            'english' => 'Patience, Determination & Perseverance',
            'meaning' => 'Push past your physical and mental limits while showing unwavering respect to instructors, training partners, and the dojo.',
            'author' => 'The Spirit of Osu — Kyokushin Karate',
        ],
        'ultimate_truth' => [
            'kanji' => '極真精神',
            'romaji' => 'Kyoku (Ultimate) · Shin (Truth) · Kai (Association)',
            'english' => 'The Ultimate Truth Through Hard Training',
            'meaning' => 'Keep your head low, eyes high, mouth shut; base yourself on filial piety and help others.',
            'author' => 'Sosai Masutatsu Oyama (1923–1994)',
        ],
        'dojo_kun' => [
            'kanji' => '道場訓 · 礼節',
            'romaji' => 'Sekijo Jū-nen (Ten Years on a Rock)',
            'english' => 'Courtesy, Humility & Refusal of Violence',
            'meaning' => 'We will observe the rules of courtesy, respect our superiors, and refrain from violence—using karate only for defence and peace.',
            'author' => 'Kyokushin Dojo Kun (Oath)',
        ],
    ];
}

/** Backward-compatible alias for shared templates */
function judo_mottos(): array {
    return kyokushin_mottos();
}

/** Complete Kyokushin Grade List (10th Kyu – 1st Kyu + Shodan) */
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
            'min_hours' => 0,
            'points_required' => 0,
            'equivalency' => 'Entry Level — Dojo etiquette, uniform care, bowing & foundational stances',
            'purpose' => 'Learn Dojo etiquette, bowing on/off the floor, tying the obi, folding the dogi, and reciting the Dojo Kun.',
            'intro' => 'Every Kyokushin karateka begins with respect, posture, and the spirit of Osu before attempting their first grading.',
            'sections' => [
                'etiquette' => [
                    'title' => 'Dojo Etiquette & Uniform',
                    'intro' => 'Conduct on the dojo floor, safety, and respect.',
                    'items' => [
                        'k00_01' => ['label' => 'Dojo Entry & Bowing — Face the dojo, bow, and say "Osu!"', 'sub' => 'Seiza etiquette if late; never walk between the Instructor and the class.'],
                        'k00_02' => ['label' => 'Dogi & Belt Care — Fold dogi and tie the obi correctly', 'sub' => 'Left lapel over right, clean uniform, short nails, no jewellery.'],
                        'k00_03' => ['label' => 'Dojo Kun (Oath) — Begin learning the 7 precepts', 'sub' => 'Heart, senses, self-denial, courtesy, humility, wisdom, and lifelong discipline.'],
                    ],
                ],
                'basics' => [
                    'title' => 'Introductory Stances & Movement',
                    'intro' => 'Safe alignment and basic commands.',
                    'items' => [
                        'k00_04' => ['label' => 'Basic Commands — Yoi, Kamaete, Hajime, Mawatte, Naore, Yame', 'sub' => 'Respond promptly with a loud "Osu!" and crisp posture.'],
                        'k00_05' => ['label' => 'Making a Correct Seiken Fist & Target Heights', 'sub' => 'Jodan (upper), Chudan (middle), Gedan (lower).'],
                    ],
                ],
            ],
        ],

        '10th-kyu' => [
            'slug' => '10th-kyu',
            'level' => 1,
            'name' => '10th Kyu (Red / Orange Belt)',
            'japanese' => '十級 · 赤帯 / 橙帯',
            'belt' => 'Red / Orange Belt',
            'belt_color' => '#D93829',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 30 training hours',
            'min_hours' => 30,
            'points_required' => 0,
            'equivalency' => '10th Kyu (Red Belt in Gold Coast / Orange Belt in some IKO-1 & WKO dojos)',
            'purpose' => 'Linear punching, basic blocking, knee-lift kicks, Taikyoku Sono Ichi, and the Dojo Kun.',
            'intro' => 'Focus on linear limb movement (straight punches and kicks), correct fist formation, Osu, and Kiai.',
            'sections' => [
                'stances' => [
                    'title' => 'Stances (Dachi)',
                    'intro' => 'Foundational stances practised diligently for balance.',
                    'items' => [
                        'k10_01' => ['label' => 'Fudo-dachi (Yoi / Ready Stance)', 'sub' => 'Balanced, grounded ready posture.'],
                        'k10_02' => ['label' => 'Sanchin-dachi (3-Way / Hourglass Stance)', 'sub' => 'Primary stance utilised while performing stationary Kihon.'],
                        'k10_03' => ['label' => 'Zenkutsu-dachi (Forward Leaning Stance)', 'sub' => '70/30 front-weighted stance for linear movement.'],
                    ],
                ],
                'kihon' => [
                    'title' => 'Tsuki, Uke & Geri Waza (Basics)',
                    'intro' => 'Clean target focus (Jodan, Chudan, Gedan) and knee lift on all kicks.',
                    'items' => [
                        'k10_04' => ['label' => 'Oi-tsuki, Gyaku-tsuki & Morote-tsuki (Jodan, Chudan, Gedan)', 'sub' => 'Straight forefist punches with strong hikite (pull-back).'],
                        'k10_05' => ['label' => 'Ago-uchi (Snap Punch to Jaw)', 'sub' => 'Crisp linear snap to chin/jaw level.'],
                        'k10_06' => ['label' => 'Jodan Uke & Gedan Barai', 'sub' => 'Upper rising block and lower sweeping parry.'],
                        'k10_07' => ['label' => 'Kin Geri, Mae Geri & Hiza Ganmen Geri', 'sub' => 'Groin kick, front snap kick, and knee strike with clear knee lift.'],
                    ],
                ],
                'kata_kumite' => [
                    'title' => 'Kata, Kumite & Theory',
                    'intro' => 'First formal kata, introductory sparring, and dojo basics.',
                    'items' => [
                        'k10_08' => ['label' => 'Taikyoku Sono Ichi', 'sub' => '20-count first kata: turns, stance depth, and Kiai points.'],
                        'k10_09' => ['label' => 'Kumite — 2 rounds × 1.5 min (guide)', 'sub' => 'Seniors no pads / Juniors padded; fitness & stamina as required.'],
                        'k10_10' => ['label' => 'Tie Obi, Fold Dogi, Recite Dojo Kun & 10th Kyu Questionnaire', 'sub' => 'Style meaning, Sosai Masutatsu Oyama, Oi vs Gyaku, target heights.'],
                    ],
                ],
            ],
        ],

        '9th-kyu' => [
            'slug' => '9th-kyu',
            'level' => 2,
            'name' => '9th Kyu (Senior Red / Orange+Stripe)',
            'japanese' => '九級 · 赤帯（一本線）',
            'belt' => 'Senior Red Belt',
            'belt_color' => '#B8291C',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 30 hours since 10th Kyu',
            'min_hours' => 30,
            'points_required' => 0,
            'equivalency' => '9th Kyu (Senior Red / Orange with Stripe)',
            'purpose' => 'Kokutsu-dachi, open-hand & elbow basics, Chudan blocks, rising front kicks, and Taikyoku Ni & San.',
            'intro' => 'Ido-geiko (moving basics) should look more balanced and coordinated, with clean Dojo etiquette.',
            'sections' => [
                'stances_kihon' => [
                    'title' => 'Stances, Tsuki & Uchi Waza',
                    'intro' => 'Centre-line strikes and physical punching dynamics.',
                    'items' => [
                        'k09_01' => ['label' => 'Kokutsu-dachi (Back Leaning Stance)', 'sub' => 'Used throughout Kata and Ido-geiko (70% rear weight).'],
                        'k09_02' => ['label' => 'Shita-tsuki, Tate-tsuki & Age-tsuki', 'sub' => 'Inverted, upright-fist, and rising punches starting from a proper fist.'],
                        'k09_03' => ['label' => 'Shuto Sakotsu Uchi & Age Hijiate', 'sub' => 'Knife-hand collarbone strike and rising elbow strike.'],
                    ],
                ],
                'uke_geri' => [
                    'title' => 'Uke & Geri Waza',
                    'intro' => 'Understanding protected zones and kicking weapons.',
                    'items' => [
                        'k09_04' => ['label' => 'Chudan Soto Uke & Chudan Uchi Uke', 'sub' => 'Outside-in and inside-out middle blocks protecting the torso.'],
                        'k09_05' => ['label' => 'Mae Geri Jodan & Mae Keage', 'sub' => 'High front snap kick and straight-leg front rising kick.'],
                    ],
                ],
                'kata_kumite' => [
                    'title' => 'Kata, Kumite & Theory',
                    'intro' => 'Completing the Taikyoku series and building sparring stamina.',
                    'items' => [
                        'k09_06' => ['label' => 'Taikyoku Sono Ni & Taikyoku Sono San', 'sub' => 'Jodan punches and Kokutsu-dachi transitions.'],
                        'k09_07' => ['label' => 'Kumite — 3 rounds × 1.5 min (guide)', 'sub' => 'Seniors no pads / Juniors padded; consistent effort.'],
                        'k09_08' => ['label' => '9th Kyu Questionnaire', 'sub' => '100-Man Kumite history, Uke-waza, Mawatte command, Kyu/Dan count.'],
                    ],
                ],
            ],
        ],

        '8th-kyu' => [
            'slug' => '8th-kyu',
            'level' => 3,
            'name' => '8th Kyu (Blue Belt)',
            'japanese' => '八級 · 青帯',
            'belt' => 'Blue Belt',
            'belt_color' => '#2563EB',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 40 hours since 9th Kyu',
            'min_hours' => 40,
            'points_required' => 0,
            'equivalency' => '8th Kyu Blue Belt (First-year objective)',
            'purpose' => 'Lateral movement, Kiba-dachi, Uraken/Shuto/Hiji strikes, Side & Back kicks, and Sokugi Ichi.',
            'intro' => 'Freer movement, lateral stances, non-fist weapons, and identifying a comfortable Kumite fighting stance.',
            'sections' => [
                'stances_kihon' => [
                    'title' => 'Stances, Tsuki & Uchi Waza',
                    'intro' => 'Power, fluidity, and vital target areas.',
                    'items' => [
                        'k08_01' => ['label' => 'Musubi-dachi, Kiba-dachi (45° & 90°) & Kumite-dachi', 'sub' => 'Semi-formal stance, horse stance, and personal fighting stance.'],
                        'k08_02' => ['label' => 'Jun-tsuki & Uraken (Gamen, Sayu, Hizo Uchi)', 'sub' => 'Turning punch in Kiba-dachi and backfist strikes to face, side, spleen.'],
                        'k08_03' => ['label' => 'Shuto Kubi/Uchi Uchi, Shuto Sakotsu Uchikomi, Yoko & Ushiro Hijiate', 'sub' => 'Knife-hand neck/collarbone strikes and side/rear elbows.'],
                        'k08_04' => ['label' => 'Chudan Uchi Uke + Gedan Barai Combined', 'sub' => 'Coordinated two-phase blocking flow.'],
                    ],
                ],
                'geri_kata' => [
                    'title' => 'Geri Waza, Kata & Kumite',
                    'intro' => 'Lateral/rear kicks, Sokugi Kata, and 4-round sparring.',
                    'items' => [
                        'k08_05' => ['label' => 'Kansetsu Geri, Yoko Geri Chudan, Yoko Keage & Ushiro Geri', 'sub' => 'Joint kick, side thrust, side rising, and back thrust kick.'],
                        'k08_06' => ['label' => 'Sokugi Taikyoku Sono Ichi', 'sub' => 'Kicking-focused Taikyoku form.'],
                        'k08_07' => ['label' => 'Kumite — 4 rounds × 1.5 min & 8th Kyu Questionnaire', 'sub' => 'Uraken striking surface, centre-line vital targets, Sosai history.'],
                    ],
                ],
            ],
        ],

        '7th-kyu' => [
            'slug' => '7th-kyu',
            'level' => 4,
            'name' => '7th Kyu (Senior Blue Belt)',
            'japanese' => '七級 · 青帯（一本線）',
            'belt' => 'Senior Blue Belt',
            'belt_color' => '#1D4ED8',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 40 hours since 8th Kyu',
            'min_hours' => 40,
            'points_required' => 0,
            'equivalency' => '7th Kyu Senior Blue Belt',
            'purpose' => 'Rotational kicking (Mawashi/Crescent), Shuto Mawashi Uke, Pinan Ichi (with Ibuki), and 50/50/50 fitness.',
            'intro' => 'Appreciation of vital striking points, safe rotational mechanics, and developing a personal sparring style.',
            'sections' => [
                'kihon' => [
                    'title' => 'Stances, Strikes & Blocks',
                    'intro' => 'Natural execution and rotational hand strikes.',
                    'items' => [
                        'k07_01' => ['label' => 'Uchi-hachi-ji-dachi & Moro-ashi-dachi', 'sub' => 'Pigeon-toed senior kata start stance and staggered fighting stance.'],
                        'k07_02' => ['label' => 'Furi-uchi & Jodan Seiken Mawashi Uchi', 'sub' => 'Hook punches to ribs and head.'],
                        'k07_03' => ['label' => 'Oroshi Hijiate, Mawashi Hijiate (Jodan/Chudan), Shuto Gamen & Hizo Uchi', 'sub' => 'Descending/hooking elbows and knife-hand strikes to temple/spleen.'],
                        'k07_04' => ['label' => 'Shuto Mawashi Uke', 'sub' => 'Circular knife-hand block in Kokutsu-dachi.'],
                    ],
                ],
                'geri_kata' => [
                    'title' => 'Geri Waza, Kata, Kumite & Conditioning',
                    'intro' => 'Roundhouse and crescent kicks, first Pinan, and stamina.',
                    'items' => [
                        'k07_05' => ['label' => 'Mawashi Geri (Gedan/Chudan), Uchi Mawashi Geri & Soto Mawashi Geri', 'sub' => 'Pivot control and minimal excess body movement.'],
                        'k07_06' => ['label' => 'Pinan Sono Ichi (with Ibuki) & Sokugi Sono Ni', 'sub' => 'First Pinan form and kicking kata #2.'],
                        'k07_07' => ['label' => 'Kumite (6 × 1.5 min), 50/50/50 Fitness & 7th Kyu Questionnaire', 'sub' => '50 push-ups, 50 sit-ups, 50 squats; Kiai, Oroshi, Shuto, Dojo Kun reflection.'],
                    ],
                ],
            ],
        ],

        '6th-kyu' => [
            'slug' => '6th-kyu',
            'level' => 5,
            'name' => '6th Kyu (Yellow Belt)',
            'japanese' => '六級 · 黄帯',
            'belt' => 'Yellow Belt',
            'belt_color' => '#E5A918',
            'belt_text' => '#1A180E',
            'min_time' => 'Minimum 50 hours since 7th Kyu',
            'min_hours' => 50,
            'points_required' => 0,
            'equivalency' => '6th Kyu Yellow Belt',
            'purpose' => 'Neko-ashi-dachi, Tettsui & Nukite, Juji-uke, Heel/Hook kicks, Pinan Ni + Bunkai, and Self-Defence.',
            'intro' => 'Sharp, accurate technique, smooth combination flow, and your first formal Bunkai and grab-release work.',
            'sections' => [
                'kihon' => [
                    'title' => 'Stances, Strikes, Blocks & Kicks',
                    'intro' => 'Intricate hand weapons and heel kicks.',
                    'items' => [
                        'k06_01' => ['label' => 'Neko-ashi-dachi (Cat Stance, 90/10)', 'sub' => 'Agile weight-shifted stance replacing or extending Kokutsu-dachi.'],
                        'k06_02' => ['label' => 'Tettsui Techniques, Nihon/Yohon Nukite & Kote Uchi', 'sub' => 'Hammerfist strikes, spear-hand thrusts, and forearm strikes.'],
                        'k06_03' => ['label' => 'Enkei Gyaku-tsuki & Seiken Juji Uke (Gedan/Chudan/Jodan)', 'sub' => 'Circular reverse punch and cross-arm blocks.'],
                        'k06_04' => ['label' => 'Kake Geri (Gedan/Chudan), Gedan Mae Kakato Geri & Ushiro Age Kakato Geri', 'sub' => 'Hook kick, front stamping heel kick, and rising rear heel kick.'],
                    ],
                ],
                'kata_sd' => [
                    'title' => 'Kata, Bunkai, Self-Defence & Kumite',
                    'intro' => 'Practical application of forms and 8-round sparring.',
                    'items' => [
                        'k06_05' => ['label' => 'Pinan Sono Ni, Sokugi Sono San & Bunkai of Pinan Ichi', 'sub' => 'High-standard forms and practical application of Pinan Ichi.'],
                        'k06_06' => ['label' => 'Self-Defence — Grab Releases', 'sub' => '1 & 2-hand lapel grabs, side headlock, rear bear hug, wrist/arm grab.'],
                        'k06_07' => ['label' => 'Kumite (8 × 1.5 min) & 6th Kyu Questionnaire', 'sub' => 'Late-arrival etiquette, warm-up purpose, RICE/impact injury care, Nukite targets.'],
                    ],
                ],
            ],
        ],

        '5th-kyu' => [
            'slug' => '5th-kyu',
            'level' => 6,
            'name' => '5th Kyu (Senior Yellow Belt)',
            'japanese' => '五級 · 黄帯（一本線）',
            'belt' => 'Senior Yellow Belt',
            'belt_color' => '#C9900C',
            'belt_text' => '#1A180E',
            'min_time' => 'Minimum 50 hours since 6th Kyu',
            'min_hours' => 50,
            'points_required' => 0,
            'equivalency' => '5th Kyu Senior Yellow Belt',
            'purpose' => 'Kake/Tsuru-ashi dachi, Shotei, Hijiate as block, Chusoku Mawashi Geri, Pinan San, Juji Kata & 10-round Kumite.',
            'intro' => 'Understanding karate theory, grasping combinations quickly, and developing leadership toward Senior Kyu.',
            'sections' => [
                'kihon' => [
                    'title' => 'Stances, Strikes, Blocks & Kicks',
                    'intro' => 'Alternative blocking uses and ball-of-foot roundhouse.',
                    'items' => [
                        'k05_01' => ['label' => 'Kake-dachi (Hook Stance) & Tsuru-ashi-dachi (Crane Stance)', 'sub' => 'Accurate 90/10 and single-leg balance stances.'],
                        'k05_02' => ['label' => 'Shotei Uchi (Jodan/Chudan/Gedan) & Chudan Mae Hijiate', 'sub' => 'Palm-heel strikes and forward centre-line elbow.'],
                        'k05_03' => ['label' => 'Hijiate as Block, Mae Shuto Mawashi Uke & Seiken Jodan Uchi Uke', 'sub' => 'Defensive elbow framing and upper inside block.'],
                        'k05_04' => ['label' => 'Chusoku Mawashi Geri (Chudan)', 'sub' => 'Mid-level roundhouse kick striking with the ball of the foot.'],
                    ],
                ],
                'kata_sd' => [
                    'title' => 'Kata, Self-Defence, Kumite & Questionnaire',
                    'intro' => 'Juji Kata, Pinan San, follow-up control, and 10 rounds.',
                    'items' => [
                        'k05_05' => ['label' => 'Juji Kata (Block & Strike Combo), Pinan Sono San & Bunkai of Pinan Ni', 'sub' => 'Ten-technique flow and Pinan Ni application.'],
                        'k05_06' => ['label' => 'Self-Defence — Grab Releases with Follow-Up Limb Control', 'sub' => 'Demonstrate release into immediate control.'],
                        'k05_07' => ['label' => 'Kumite (10 × 1.5 min) & 5th Kyu Questionnaire (250-word Ibuki essay)', 'sub' => 'Ibuki breathing purpose, 3 closed-fist striking areas, stance analysis.'],
                    ],
                ],
            ],
        ],

        '4th-kyu' => [
            'slug' => '4th-kyu',
            'level' => 7,
            'name' => '4th Kyu (Green Belt — Senior Kyu)',
            'japanese' => '四級 · 緑帯',
            'belt' => 'Green Belt',
            'belt_color' => '#1F8A4D',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 80 hours since 5th Kyu',
            'min_hours' => 80,
            'points_required' => 0,
            'equivalency' => '4th Kyu Green Belt (Start of Senior Grades)',
            'purpose' => 'Sanchin-no-Kata, Tsuki-no-Kata, Taikyoku Ura, Spinning/Axe kicks, and 2×(50/50/50) conditioning.',
            'intro' => 'The milestone into Senior Kyu: intense, dynamic training, effortless Ido-geiko, and teaching fundamentals.',
            'sections' => [
                'kihon' => [
                    'title' => 'Stances, Strikes, Blocks & Kicks',
                    'intro' => 'Dynamic tension, knee blocks, and spinning/axe kicks.',
                    'items' => [
                        'k04_01' => ['label' => 'Heisoku-dachi, Heiko-dachi, Soto-hachi-ji-dachi & Shiko-dachi', 'sub' => 'Formal/parallel/open-toe/sumo stances.'],
                        'k04_02' => ['label' => 'Haisho Uchi & Haito Uchi', 'sub' => 'Back-of-hand and inner ridge-hand strikes.'],
                        'k04_03' => ['label' => 'Hiza Block, Kake Uke, Jodan Uchi Uke & Osai Uke', 'sub' => 'Knee check, hooking block, upper inside block, and pressing block.'],
                        'k04_04' => ['label' => 'Ushiro Mawashi Geri (Gedan/Chudan) & Uchi/Soto Oroshi Kakato Geri', 'sub' => 'Spinning wheel kick and inside/outside axe kicks.'],
                    ],
                ],
                'kata_sd' => [
                    'title' => 'Kata, Self-Defence, Kumite & Conditioning',
                    'intro' => 'Sanchin, Tsuki-no-Kata, Ura forms, and double fitness benchmark.',
                    'items' => [
                        'k04_05' => ['label' => 'Sanchin-no-Kata, Tsuki-no-Kata, All Taikyoku in Ura & Pinan San Bunkai', 'sub' => 'Reverse-turning Taikyoku forms and deep Ibuki tension.'],
                        'k04_06' => ['label' => 'Self-Defence — Instructing Others in Grab Releases & Follow-Ups', 'sub' => 'Demonstrate comprehension by coaching junior students.'],
                        'k04_07' => ['label' => 'Kumite (10 × 1.5 min), 2×(50/50/50) Fitness & 4th Kyu Questionnaire', 'sub' => '300-word progression essay + offensive uses of the 4 basic blocks.'],
                    ],
                ],
            ],
        ],

        '3rd-kyu' => [
            'slug' => '3rd-kyu',
            'level' => 8,
            'name' => '3rd Kyu (Senior Green Belt)',
            'japanese' => '三級 · 緑帯（一本線）',
            'belt' => 'Senior Green Belt',
            'belt_color' => '#166534',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 80 hours since 4th Kyu',
            'min_hours' => 80,
            'points_required' => 0,
            'equivalency' => '3rd Kyu Senior Green Belt',
            'purpose' => 'Hiraken strikes, Koken Uke, Ushiro Uchi Mawashi Geri, Gekisai Dai & Sho, and Flinch-Response defence.',
            'intro' => 'High physical momentum, active dojo leadership, class instruction, and sports coaching certification.',
            'sections' => [
                'kihon' => [
                    'title' => 'Uchi, Uke & Geri Waza',
                    'intro' => 'Bear-fist strikes, bent-wrist blocks, and advanced spinning kicks.',
                    'items' => [
                        'k03_01' => ['label' => 'Hiraken Tsuki, Hiraken Oroshi Uchi & Hiraken Mawashi Uchi', 'sub' => 'Bear-fist thrust, descending, and hooking strikes.'],
                        'k03_02' => ['label' => 'Koken Uke (Jodan, Chudan, Gedan)', 'sub' => 'Bent-wrist blocks at all three heights.'],
                        'k03_03' => ['label' => 'Ushiro Uchi Mawashi Geri', 'sub' => 'Spinning inside crescent/wheel kick with clean axis control.'],
                    ],
                ],
                'kata_sd' => [
                    'title' => 'Kata, Self-Defence, Kumite & Coaching',
                    'intro' => 'Gekisai forms, flinch response, 12-round kumite, and coaching prep.',
                    'items' => [
                        'k03_04' => ['label' => 'Gekisai Dai & Gekisai Sho', 'sub' => 'High-standard tempo, power, and dynamic transitions.'],
                        'k03_05' => ['label' => 'Self-Defence — Demonstrate & Explain "Flinch Response"', 'sub' => 'Converting natural startle reflex into protective entry and control.'],
                        'k03_06' => ['label' => 'Kumite (12 × 1.5 min), Sports Coaching Intro & 3rd Kyu Essay (~500 words)', 'sub' => 'From basic drills to sparring and self-defence application.'],
                    ],
                ],
            ],
        ],

        '2nd-kyu' => [
            'slug' => '2nd-kyu',
            'level' => 9,
            'name' => '2nd Kyu (Brown Belt)',
            'japanese' => '二級 · 茶帯',
            'belt' => 'Brown Belt',
            'belt_color' => '#784826',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 100 hours since 3rd Kyu',
            'min_hours' => 100,
            'points_required' => 0,
            'equivalency' => '2nd Kyu Brown Belt',
            'purpose' => 'Ippon-ken / Ryuto-ken, Haito Uke + Kuzushi, Jodan & Jumping kicks, Yantsu, Pinan Yon, and 3×(50/50/50).',
            'intro' => 'Setting the dojo example through intensity, tournament/camp participation, and building toward Shodan.',
            'sections' => [
                'kihon' => [
                    'title' => 'Specialised Strikes, Trapping & Jumping Kicks',
                    'intro' => 'Pointed-knuckle weapons, kuzushi trapping, and Jodan/Tobi kicks.',
                    'items' => [
                        'k02_01' => ['label' => 'Ryuto-ken, Nakayubi Ippon-ken, Oyayubi-ken, Toho & Keiko Uchi', 'sub' => 'Dragon-head, single-knuckle, thumb-knuckle, sword-peak, and chicken-beak strikes.'],
                        'k02_02' => ['label' => 'Haito Uchi Uke + Kuzushi / Trapping', 'sub' => 'Ridge-hand block combined with off-balancing and limb trapping.'],
                        'k02_03' => ['label' => 'All Previous Kicks at Jodan Height + Tobi Mae, Mawashi & Yoko Geri', 'sub' => 'High-target control and jumping front/roundhouse/side kicks.'],
                    ],
                ],
                'kata_sd' => [
                    'title' => 'Kata, Kumite, Conditioning & Oral Presentation',
                    'intro' => 'Yantsu, Pinan Yon, Gekisai Bunkai, and 13-round kumite.',
                    'items' => [
                        'k02_04' => ['label' => 'Yantsu, Pinan Sono Yon & Bunkai of Gekisai Dai & Sho', 'sub' => 'Rapidly deciphering and demonstrating practical Bunkai.'],
                        'k02_05' => ['label' => 'Self-Defence Seminars & Sports Coaching Certificate Progress', 'sub' => 'Holistic self-defence theory and assistant coaching.'],
                        'k02_06' => ['label' => 'Kumite (13 × 1.5 min), 3×(50/50/50) & 2nd Kyu Oral Presentation (~500 words)', 'sub' => 'Karate stances, weight distribution, and creating/exploiting opponent movement.'],
                    ],
                ],
            ],
        ],

        '1st-kyu' => [
            'slug' => '1st-kyu',
            'level' => 10,
            'name' => '1st Kyu (Senior Brown Belt)',
            'japanese' => '一級 · 茶帯（一本線）',
            'belt' => 'Senior Brown Belt',
            'belt_color' => '#5C3419',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 100 hours since 2nd Kyu',
            'min_hours' => 100,
            'points_required' => 0,
            'equivalency' => '1st Kyu Senior Brown Belt (Pre-Shodan Consolidation)',
            'purpose' => 'Hook-punch counters, grab-release traps, Pinan Go, Saiha, Juji Kata (Jodan kicks), and 15-round Kumite.',
            'intro' => 'Consolidate all knowledge, lead full classes independently, and prepare mind and body for Black Belt.',
            'sections' => [
                'sd_kata' => [
                    'title' => 'Applied Self-Defence, Kata & Bunkai',
                    'intro' => 'Live-pressure counters and senior Kata mastery.',
                    'items' => [
                        'k01_01' => ['label' => '3 Counters & Control vs. Hook Punch to Head (2 Right, 1 Left)', 'sub' => 'Entry, off-balance, and finishing control.'],
                        'k01_02' => ['label' => 'Grab Releases, Counter & Control (Front Choke, Lapel+Punch, Wrist/Arm)', 'sub' => 'Opponent finished in a hold, trap, or disadvantaged position.'],
                        'k01_03' => ['label' => 'Pinan Sono Go, Saiha & Bunkai of Yantsu, Pinan Yon, Pinan Go & Saiha', 'sub' => 'Highlighting essential combinations and practical Bunkai.'],
                        'k01_04' => ['label' => 'Juji Kata (Jodan Ushiro Mawashi Geri & Jodan Mawashi Geri)', 'sub' => 'High-kick combination flow with crisp balance.'],
                    ],
                ],
                'kumite_leadership' => [
                    'title' => 'Kumite, Class Leadership & Essay',
                    'intro' => '15 rounds, full-class instruction, and coaching credential.',
                    'items' => [
                        'k01_05' => ['label' => 'Kumite — 15 rounds × 1.5 min (guide)', 'sub' => 'High-level stamina, defence, and spirit.'],
                        'k01_06' => ['label' => 'Instruct Full Class & Sports Coaching Certificate', 'sub' => 'Active leadership and coaching qualification.'],
                        'k01_07' => ['label' => '1st Kyu Essay (~500 words)', 'sub' => 'Developing an "indomitable spirit" and the role of Osu in karate and life.'],
                    ],
                ],
            ],
        ],

        '1st-dan' => [
            'slug' => '1st-dan',
            'level' => 11,
            'name' => '1st Dan (Black Belt / Shodan)',
            'japanese' => '初段 · 黒帯',
            'belt' => 'Black Belt',
            'belt_color' => '#14171A',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 200 hours since 1st Kyu (apply 6 months prior)',
            'min_hours' => 200,
            'points_required' => 10,
            'equivalency' => '1st Dan (Shodan) Black Belt Examination Standard',
            'purpose' => 'Tensho, Sanchin Tensho, 4-station Tameshiwari, 20-round Kumite, 4×(50/50/50), First Aid & 1000-word essay.',
            'intro' => 'Shodan is the true beginning of Kyokushin study—celebrating technical maturity, cross-training, and indomitable spirit.',
            'sections' => [
                'kata_break' => [
                    'title' => 'Shodan Kata & Tameshiwari (Board Breaking)',
                    'intro' => 'Soft-to-hard breathing forms and World Tournament breaking stations.',
                    'items' => [
                        'kd_01' => ['label' => 'Tensho & Sanchin Tensho', 'sub' => 'Circular palm-heel blocks, dynamic tension, and deep Ibuki control.'],
                        'kd_02' => ['label' => 'Tameshiwari — 4 Stations (16+ yrs): Seiken, Shuto, Hijiate, Sokuto', 'sub' => 'Minimum 2 boards per break (grading panel discretion).'],
                    ],
                ],
                'test' => [
                    'title' => 'Endurance, 20-Man Kumite & Prerequisites',
                    'intro' => 'Complete physical, medical, and reflective readiness.',
                    'items' => [
                        'kd_03' => ['label' => 'Kumite — Minimum 20 rounds × 1.5 min (panel discretion)', 'sub' => 'Sustained fighting spirit, adaptability, and clean sportsmanship.'],
                        'kd_04' => ['label' => 'Conditioning — 4× (50 Push-ups, 50 Sit-ups, 50 Squats)', 'sub' => 'High-standard physical endurance benchmark.'],
                        'kd_05' => ['label' => 'Current First Aid Cert, Medical Clearance (1 wk prior) & 1000-Word Essay', 'sub' => '6-month & 3-month pre-grading review + martial journey reflection.'],
                    ],
                ],
            ],
        ],
    ];

    return $grades;
}

function all_belt_ranks(): array {
    return [
        'white' => 'White Belt (Foundations)',
        '10th-kyu' => '10th Kyu — Red / Orange Belt',
        '9th-kyu' => '9th Kyu — Senior Red / Orange Belt',
        '8th-kyu' => '8th Kyu — Blue Belt',
        '7th-kyu' => '7th Kyu — Senior Blue Belt',
        '6th-kyu' => '6th Kyu — Yellow Belt',
        '5th-kyu' => '5th Kyu — Senior Yellow Belt',
        '4th-kyu' => '4th Kyu — Green Belt',
        '3rd-kyu' => '3rd Kyu — Senior Green Belt',
        '2nd-kyu' => '2nd Kyu — Brown Belt',
        '1st-kyu' => '1st Kyu — Senior Brown Belt',
        '1st-dan' => '1st Dan — Black Belt (Shodan)',
        '2nd-dan' => '2nd Dan — Black Belt (Nidan)',
        '3rd-dan' => '3rd Dan — Black Belt (Sandan)',
        '4th-dan' => '4th Dan — Black Belt (Yondan)',
        '5th-dan' => '5th Dan — Black Belt (Godan)',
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
            'description' => '10th Kyu through Shodan requirements, Kihon, Kata, Kumite, and Grading Questionnaires.',
        ],
        [
            'slug' => 'code-of-conduct',
            'title' => 'Dojo Kun & Member Code of Conduct',
            'category' => 'Club Policy',
            'filename' => 'Dojo-Code-of-Conduct.pdf',
            'description' => 'Safety, etiquette, protective gear rules for juniors/seniors, and dojo conduct.',
        ],
    ];
}

/** Comprehensive Kyokushin Terminology Glossary */
function kyokushin_terminology(): array {
    return [
        // Bowing & Class Protocol
        ['cat' => 'Class Protocol', 'jp' => '押忍', 'rom' => 'Osu', 'en' => 'Perseverance, respect, greeting, and acknowledgment (Oshi + Shinobu)'],
        ['cat' => 'Class Protocol', 'jp' => '正座', 'rom' => 'Seiza', 'en' => 'Formal kneeling posture'],
        ['cat' => 'Class Protocol', 'jp' => '正面に礼', 'rom' => 'Shomen ni rei', 'en' => 'Bow to the front / head of the dojo'],
        ['cat' => 'Class Protocol', 'jp' => '黙想 / 黙想やめ', 'rom' => 'Mokuso / Mokuso yame', 'en' => 'Close your eyes (meditation) / Open your eyes'],
        ['cat' => 'Class Protocol', 'jp' => '総裁に礼', 'rom' => 'Sosai ni rei', 'en' => 'Bow to Sosai (Founder Masutatsu Oyama)'],
        ['cat' => 'Class Protocol', 'jp' => '先生に礼 / 先輩に礼', 'rom' => 'Sensei ni rei / Senpai ni rei', 'en' => 'Bow to the teacher (3rd–4th Dan) / senior (1st–2nd Dan)'],
        ['cat' => 'Class Protocol', 'jp' => '師範に礼', 'rom' => 'Shihan ni rei', 'en' => 'Bow to Master Instructor (5th Dan and above)'],
        ['cat' => 'Class Protocol', 'jp' => 'お互いに礼', 'rom' => 'Otagai ni rei', 'en' => 'Bow to each other'],
        ['cat' => 'Class Protocol', 'jp' => '稽古始めます / 終わります', 'rom' => 'Keiko hajime masu / owari masu', 'en' => 'Training has started / Training has finished'],

        // Commands & General Terms
        ['cat' => 'Commands', 'jp' => '用意 / 構えて', 'rom' => 'Yoi / Kamaete', 'en' => 'Ready / Assume fighting or starting posture'],
        ['cat' => 'Commands', 'jp' => '始め / やめ', 'rom' => 'Hajime / Yame', 'en' => 'Begin / Stop'],
        ['cat' => 'Commands', 'jp' => '回って / 直れ', 'rom' => 'Mawatte / Naore', 'en' => 'Turn around / Return to original position'],
        ['cat' => 'Commands', 'jp' => '休め / もう一度', 'rom' => 'Yasume / Mo ichido', 'en' => 'Rest / One more time'],
        ['cat' => 'Commands', 'jp' => '気合 / 決め', 'rom' => 'Kiai / Kime', 'en' => 'Spirited shout on effort / Crisp focus at impact'],
        ['cat' => 'Commands', 'jp' => '失礼', 'rom' => 'Shitsurei', 'en' => 'Excuse me (used when arriving late)'],

        // Core Training Concepts
        ['cat' => 'Training', 'jp' => '基本', 'rom' => 'Kihon', 'en' => 'Fundamental stationary techniques'],
        ['cat' => 'Training', 'jp' => '移動稽古', 'rom' => 'Ido-geiko', 'en' => 'Moving basics in stances'],
        ['cat' => 'Training', 'jp' => '型 / 分解', 'rom' => 'Kata / Bunkai', 'en' => 'Pre-arranged forms / Practical application'],
        ['cat' => 'Training', 'jp' => '組手', 'rom' => 'Kumite', 'en' => 'Sparring (Jiyu = free, Yakusoku = pre-arranged, Ippon = point)'],
        ['cat' => 'Training', 'jp' => '息吹 / 逃れ', 'rom' => 'Ibuki / Nogare', 'en' => 'Tension breathing / Deep relaxed breathing'],
        ['cat' => 'Training', 'jp' => '連絡 / 崩し / 流水', 'rom' => 'Renraku / Kuzushi / Ryusui', 'en' => 'Combination / Off-balancing trap / Flowing-water evasion'],
        ['cat' => 'Training', 'jp' => '交差法', 'rom' => 'Kosaho', 'en' => 'Simultaneous attack and defence'],
        ['cat' => 'Training', 'jp' => '試し割り', 'rom' => 'Tameshiwari', 'en' => 'Board/tile breaking to test technique and power'],

        // Directions & Heights
        ['cat' => 'Directions', 'jp' => '上段 / 中段 / 下段', 'rom' => 'Jodan / Chudan / Gedan', 'en' => 'Upper (head) / Middle (torso) / Lower (groin/leg)'],
        ['cat' => 'Directions', 'jp' => '前 / 横 / 後ろ', 'rom' => 'Mae / Yoko / Ushiro', 'en' => 'Front / Side / Rear'],
        ['cat' => 'Directions', 'jp' => '上げ / 下ろし / 回し', 'rom' => 'Age / Oroshi / Mawashi', 'en' => 'Rising / Descending / Turning or circular'],
        ['cat' => 'Directions', 'jp' => '内 / 外 / 裏 / 左右', 'rom' => 'Uchi / Soto / Ura / Sayu', 'en' => 'Inside / Outside / Reverse-turning / Side-to-side'],
        ['cat' => 'Directions', 'jp' => '右 / 左', 'rom' => 'Migi / Hidari', 'en' => 'Right / Left'],

        // Counting
        ['cat' => 'Counting', 'jp' => '一〜五', 'rom' => 'Ichi, Ni, San, Shi (Yon), Go', 'en' => '1, 2, 3, 4, 5'],
        ['cat' => 'Counting', 'jp' => '六〜十', 'rom' => 'Roku, Shichi (Nana), Hachi, Kyu, Ju', 'en' => '6, 7, 8, 9, 10'],
        ['cat' => 'Counting', 'jp' => '二十〜百', 'rom' => 'Ni-ju, San-ju, Yon-ju, Go-ju, Hyaku', 'en' => '20, 30, 40, 50, 100'],

        // Refereeing Calls
        ['cat' => 'Refereeing', 'jp' => '一本 / 技あり', 'rom' => 'Ippon / Waza-ari', 'en' => 'Full point (knockout/decisive knockdown) / Half point'],
        ['cat' => 'Refereeing', 'jp' => '注意 / 減点 / 反則', 'rom' => 'Chui / Genten / Hansoku', 'en' => 'Warning / Penalty point deduction / Disqualification'],
        ['cat' => 'Refereeing', 'jp' => '判定 / 延長戦', 'rom' => 'Hantei / Enchosen', 'en' => 'Judges\' decision / Extension round'],
    ];
}

/** Backward-compatible alias for routes/views */
function judo_terminology(): array {
    return kyokushin_terminology();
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
