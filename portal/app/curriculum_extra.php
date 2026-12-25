<?php
/**
 * Kyokushin Club Manager — Native Curriculum & Reference Libraries
 *
 * Covers Dojo Kun & Etiquette, Kihon (Stances, Weapons, Tsuki, Uchi, Uke, Geri),
 * Ido-Geiko & Breathing, Kata & Bunkai, Kumite & Tameshiwari, Officiating,
 * and Adaptive Kyokushin Guidelines.
 *
 * Independent reference compiled from public IKO-1 / WKO / Gold Coast 2021.1
 * Kyokushin Karate curricula. Not affiliated with any governing body.
 */
declare(strict_types=1);

function kyokushin_dojo_kun_and_etiquette(): array {
    return [
        'dojo_kun' => [
            ['en' => 'We will train our hearts and bodies, for a firm unshaking spirit.', 'jp' => 'Hitotsu, ware ware wa, shin-shin o renmashi, kakko fubatsu no shingi o kiwameru koto.'],
            ['en' => 'We will pursue the true meaning of the martial way, so that in time our senses may be alert.', 'jp' => 'Hitotsu, ware ware wa, bu no shinzui o kiwame, ki ni hasshi, kan ni bin naru koto.'],
            ['en' => 'With true vigour, we will seek to cultivate a spirit of self-denial.', 'jp' => 'Hitotsu, ware ware wa, shitsujitsu goken o motte, jiko no seishin o kanyo suru koto.'],
            ['en' => 'We will observe the rules of courtesy, respect our superiors, and refrain from violence.', 'jp' => 'Hitotsu, ware ware wa, reisetsu o omonji, chojo o keishi, sobo no furumai o tsutsushimu koto.'],
            ['en' => 'We will follow our religious principles and never forget the true virtue of humility.', 'jp' => 'Hitotsu, ware ware wa, shimbutsu o toutobi, kenjo no bitoku o wasurezaru koto.'],
            ['en' => 'We will look upwards to wisdom and strength, not seeking other desires.', 'jp' => 'Hitotsu, ware ware wa, chisei to tairyoku to o kojo sase, koto ni nozonde ayamatazaru koto.'],
            ['en' => 'All our lives, through the discipline of karate, we will seek to fulfil the true meaning of the Kyokushin way.', 'jp' => 'Hitotsu, ware ware wa, shogai no shugyo o karate no michi ni tsuji, Kyokushin no michi o matto suru koto.'],
        ],
        'etiquette' => [
            'Stop at the dojo door, face inside, bow, and loudly say "Osu!" when entering or leaving.',
            'If late, enter quietly, sit in seiza at the door/rear facing away until invited to join, then stand, bow, and say "Osu!" (Shitsurei).',
            'Move with purpose when forming lines; never walk between the Instructor and the class.',
            'No jewellery, excessive makeup, gum, or eating/smoking in the dojo vicinity; keep fingernails and toenails short.',
            'Turn to the right to adjust your Dogi, bow, and say "Osu!" upon returning.',
            'Address instructors by their proper title (Senpai, Sensei, Shihan) and acknowledge instructions with a loud "Osu!"',
            'Never practise Kumite unsupervised; always take care with juniors or smaller partners and acknowledge good technique with "Osu!"',
        ],
        'founder' => [
            'name' => 'Sosai Masutatsu Oyama (1923–1994)',
            'summary' => 'Born Yong I-Choi in 1923, Sosai Oyama trained in Kempo, Judo, Shotokan (under Gichin Funakoshi), and Goju-ryu (under So Nei Chu) before retreating to Mt. Minobu and Mt. Kiyozumi for solitary mountain training. He opened the Oyama Dojo in Tokyo in 1953, formally named Kyokushin ("Ultimate Truth") in 1957, opened the Ikebukuro Honbu in 1964, and staged the first World Open Tournament in 1975.',
            'quote' => 'The practice of a technique starts after 1,000 repetitions and only reaches maturity after 10,000.',
        ],
    ];
}

function kyokushin_kihon_library(): array {
    return [
        'stances' => [
            'title' => 'Stances (Dachi)',
            'items' => [
                ['name' => 'Heisoku-dachi', 'en' => 'Closed-toe formal attention stance', 'grade' => '4th Kyu+'],
                ['name' => 'Musubi-dachi', 'en' => 'Open-toe informal attention / meditative stance', 'grade' => '8th Kyu'],
                ['name' => 'Heiko-dachi', 'en' => 'Parallel stance (shoulder width)', 'grade' => '4th Kyu'],
                ['name' => 'Fudo-dachi (Yoi)', 'en' => 'Ready stance (open-toed, balanced)', 'grade' => '10th Kyu'],
                ['name' => 'Uchi-hachi-ji-dachi', 'en' => 'Pigeon-toed stance (senior kata start)', 'grade' => '7th Kyu'],
                ['name' => 'Sanchin-dachi', 'en' => 'Hourglass / 3-way tension stance (Kihon base)', 'grade' => '10th Kyu'],
                ['name' => 'Zenkutsu-dachi', 'en' => 'Forward leaning stance (70/30 weight)', 'grade' => '10th Kyu'],
                ['name' => 'Kokutsu-dachi', 'en' => 'Backward leaning stance (70/30 rear)', 'grade' => '9th Kyu'],
                ['name' => 'Kiba-dachi', 'en' => 'Horse-riding stance (45° & 90°)', 'grade' => '8th Kyu'],
                ['name' => 'Shiko-dachi', 'en' => 'Sumo / wide square stance', 'grade' => '4th Kyu'],
                ['name' => 'Moro-ashi-dachi / Kumite-dachi', 'en' => 'Staggered fighting stance', 'grade' => '8th / 7th Kyu'],
                ['name' => 'Neko-ashi-dachi', 'en' => 'Cat stance (90/10 rear)', 'grade' => '6th Kyu'],
                ['name' => 'Kake-dachi', 'en' => 'Hooked stance (90/10)', 'grade' => '5th Kyu'],
                ['name' => 'Tsuru-ashi-dachi', 'en' => 'Crane / one-legged stance', 'grade' => '5th Kyu'],
            ],
        ],
        'weapons' => [
            'title' => 'Principle Hand & Leg Weapons',
            'items' => [
                ['name' => 'Seiken / Uraken / Tettsui', 'en' => 'Forefist / Backfist / Hammerfist', 'grade' => '10th–6th Kyu'],
                ['name' => 'Shuto / Haito / Haisho', 'en' => 'Knife-hand / Inner ridge-hand / Back of hand', 'grade' => '9th–4th Kyu'],
                ['name' => 'Shotei / Hijiate / Koken', 'en' => 'Palm heel / Elbow / Bent wrist', 'grade' => '9th–3rd Kyu'],
                ['name' => 'Nukite / Hiraken / Ippon-ken / Ryuto-ken', 'en' => 'Spear-hand / Bear-fist / Single-knuckle / Dragon-head', 'grade' => '6th–2nd Kyu'],
                ['name' => 'Chusoku / Haisoku / Kakato', 'en' => 'Ball of foot / Instep / Heel', 'grade' => '10th–4th Kyu'],
                ['name' => 'Sokuto / Teisoku / Hiza / Sune', 'en' => 'Knife-edge of foot / Arch / Knee / Shin', 'grade' => '10th–8th Kyu'],
            ],
        ],
        'te_waza' => [
            'title' => 'Hand Strikes (Tsuki & Uchi Waza)',
            'items' => [
                ['name' => 'Oi-tsuki / Gyaku-tsuki / Morote-tsuki', 'en' => 'Lunge, reverse, and double punch (Jodan/Chudan/Gedan)', 'grade' => '10th Kyu'],
                ['name' => 'Ago-uchi', 'en' => 'Snap punch to the jaw', 'grade' => '10th Kyu'],
                ['name' => 'Shita-tsuki / Tate-tsuki / Age-tsuki', 'en' => 'Inverted, upright-fist, and rising uppercut punches', 'grade' => '9th Kyu'],
                ['name' => 'Jun-tsuki / Uraken (Gamen, Sayu, Hizo, Oroshi, Mawashi)', 'en' => 'Turning punch & backfist strikes', 'grade' => '8th Kyu'],
                ['name' => 'Furi-uchi / Seiken Mawashi Uchi', 'en' => 'Hook punch to ribs / head', 'grade' => '7th Kyu'],
                ['name' => 'Shuto (Sakotsu, Uchikomi, Kubi, Gamen, Hizo)', 'en' => 'Knife-hand strikes to collarbone, neck, temple, spleen', 'grade' => '9th–7th Kyu'],
                ['name' => 'Hijiate (Age, Yoko, Ushiro, Oroshi, Mawashi, Mae)', 'en' => 'Six-direction elbow strikes', 'grade' => '9th–5th Kyu'],
                ['name' => 'Tettsui / Nihon & Yohon Nukite / Shotei / Haisho / Haito', 'en' => 'Hammerfist, spear-hand, palm-heel, backhand, ridge-hand', 'grade' => '6th–4th Kyu'],
                ['name' => 'Hiraken / Ryuto-ken / Ippon-ken / Toho / Keiko', 'en' => 'Advanced knuckle and open-hand strikes', 'grade' => '3rd–2nd Kyu'],
            ],
        ],
        'uke_waza' => [
            'title' => 'Blocking Techniques (Uke Waza)',
            'items' => [
                ['name' => 'Jodan Uke & Gedan Barai', 'en' => 'Rising upper block and lower sweeping block', 'grade' => '10th Kyu'],
                ['name' => 'Chudan Soto Uke & Chudan Uchi Uke', 'en' => 'Outside-in and inside-out middle blocks', 'grade' => '9th Kyu'],
                ['name' => 'Chudan Uchi Uke + Gedan Barai', 'en' => 'Combined middle-and-lower block', 'grade' => '8th Kyu'],
                ['name' => 'Shuto Mawashi Uke & Mae Shuto Mawashi Uke', 'en' => 'Circular knife-hand block', 'grade' => '7th–5th Kyu'],
                ['name' => 'Seiken Juji Uke (Gedan/Chudan/Jodan) & Enkei Gyaku-tsuki', 'en' => 'Cross-arm blocks & circular reverse punch', 'grade' => '6th Kyu'],
                ['name' => 'Kake Uke / Jodan Uchi Uke / Osai Uke / Hiza Block', 'en' => 'Hooking, upper inside, pressing, and knee blocks', 'grade' => '4th Kyu'],
                ['name' => 'Koken Uke & Haito Uchi Uke (+ Kuzushi)', 'en' => 'Bent-wrist block and ridge-hand trapping block', 'grade' => '3rd–2nd Kyu'],
            ],
        ],
        'geri_waza' => [
            'title' => 'Kicking Techniques (Geri Waza)',
            'items' => [
                ['name' => 'Kin Geri / Mae Geri / Hiza Ganmen Geri', 'en' => 'Groin kick, front snap kick, knee strike', 'grade' => '10th Kyu'],
                ['name' => 'Mae Geri Jodan & Mae Keage', 'en' => 'High front kick & straight-leg front rising kick', 'grade' => '9th Kyu'],
                ['name' => 'Kansetsu Geri / Yoko Geri / Yoko Keage / Ushiro Geri', 'en' => 'Joint kick, side thrust, side rising, back thrust', 'grade' => '8th Kyu'],
                ['name' => 'Mawashi Geri / Uchi & Soto Mawashi Geri', 'en' => 'Roundhouse (low/mid/high) & inner/outer crescent kicks', 'grade' => '7th Kyu'],
                ['name' => 'Kake Geri / Gedan Mae Kakato Geri / Ushiro Age Kakato Geri', 'en' => 'Hook kick & front/rear heel kicks', 'grade' => '6th Kyu'],
                ['name' => 'Chusoku Mawashi Geri', 'en' => 'Ball-of-foot roundhouse kick', 'grade' => '5th Kyu'],
                ['name' => 'Ushiro Mawashi Geri & Uchi/Soto Oroshi Kakato Geri', 'en' => 'Spinning wheel kick & inside/outside axe kicks', 'grade' => '4th Kyu'],
                ['name' => 'Ushiro Uchi Mawashi Geri & Tobi Geri (Mae/Mawashi/Yoko)', 'en' => 'Spinning inside wheel kick & jumping kicks', 'grade' => '3rd–2nd Kyu'],
            ],
        ],
    ];
}

function kyokushin_ido_geiko_library(): array {
    return [
        [
            'title' => 'Linear & Rotational Ido-Geiko (Moving Basics)',
            'desc' => 'Stepping forward, backward, and turning (Mawatte) in Zenkutsu-dachi, Kokutsu-dachi, Kiba-dachi, and Sanchin-dachi while keeping hip height level and Kime crisp.',
        ],
        [
            'title' => 'Ibuki & Nogare Breathing',
            'desc' => 'Ibuki is dynamic diaphragmatic tension breathing (used in Sanchin, Tensho, and Pinan Ichi); Nogare is deep, silent, relaxed recovery breathing.',
        ],
        [
            'title' => 'Renraku (Combinations) & Juji Kata',
            'desc' => 'Flowing 3-to-10-technique combinations linking punches, blocks, elbows, and kicks—culminating in Juji Kata at 5th Kyu and 1st Kyu.',
        ],
        [
            'title' => 'Kuzushi, Ryusui & Kosaho',
            'desc' => 'Off-balancing traps (Kuzushi), flowing-water evasion (Ryusui), and simultaneous attack-and-defence (Kosaho) applied in senior Kyu self-defence and Kumite.',
        ],
    ];
}

function kyokushin_kata_library(): array {
    return [
        ['name' => 'Taikyoku Sono Ichi, Ni, San (+ Ura)', 'meaning' => 'First Cause / Grand Ultimate', 'grade' => '10th–9th Kyu (Ura at 4th Kyu)', 'focus' => 'Basic one-stance, one-technique linear discipline; Ura adds 360° reverse turns.'],
        ['name' => 'Sokugi Taikyoku Sono Ichi, Ni, San', 'meaning' => 'Kicking Taikyoku Series', 'grade' => '8th–6th Kyu', 'focus' => 'Kicking-focused Taikyoku forms developing balance, chambering, and footwork.'],
        ['name' => 'Pinan Sono Ichi – Go (1–5)', 'meaning' => 'Peaceful Mind', 'grade' => '7th Kyu – 1st Kyu', 'focus' => 'Progressive five-kata core teaching angles, blocks, stances, Ibuki (Pinan 1), and Bunkai.'],
        ['name' => 'Sanchin-no-Kata', 'meaning' => 'Three Battles (Mind, Body, Spirit)', 'grade' => '4th Kyu', 'focus' => 'Rooted Sanchin-dachi tension, dynamic breathing (Ibuki), and structural alignment.'],
        ['name' => 'Tsuki-no-Kata', 'meaning' => 'Punching Kata', 'grade' => '4th Kyu', 'focus' => 'Explosive punching combinations across multiple stances and directions.'],
        ['name' => 'Gekisai Dai & Gekisai Sho', 'meaning' => 'Conquer and Occupy / Crushing', 'grade' => '3rd Kyu', 'focus' => 'Goju-ryu-derived power forms emphasizing tempo changes and close-range strikes.'],
        ['name' => 'Yantsu', 'meaning' => 'Safe Three / Keep Pure', 'grade' => '2nd Kyu', 'focus' => 'Compact, powerful transitions and defensive-to-offensive counters.'],
        ['name' => 'Saiha', 'meaning' => 'Maximum Destruction / Smashing Waves', 'grade' => '1st Kyu', 'focus' => 'Dynamic whip, double strikes, and close-quarter power generation.'],
        ['name' => 'Tensho (and Sanchin Tensho)', 'meaning' => 'Turning Palms', 'grade' => '1st Dan (Shodan)', 'focus' => 'Soft-to-hard circular open-hand blocks and deep Ibuki breath control.'],
        ['name' => 'Seienchin, Garyu, Seipai, Kanku Dai & Sushiho', 'meaning' => 'Senior Dan & Master Kata', 'grade' => '2nd Dan+', 'focus' => 'Storm Within the Calm, Reclining Dragon, Eighteen Hands, Viewing the Heavens, 54 Steps.'],
    ];
}

function kyokushin_kumite_and_tameshiwari(): array {
    return [
        'kumite_progression' => [
            ['grade' => '10th–9th Kyu', 'rounds' => '2–3 rounds × 1.5 min', 'notes' => 'Seniors no pads / Juniors padded; clean guard and Osu spirit.'],
            ['grade' => '8th–7th Kyu', 'rounds' => '4–6 rounds × 1.5 min', 'notes' => 'Body conditioning, footwork, and 50/50/50 fitness benchmark at 7th Kyu.'],
            ['grade' => '6th–5th Kyu', 'rounds' => '8–10 rounds × 1.5 min', 'notes' => 'Sustained combinations and composure under fatigue.'],
            ['grade' => '4th–3rd Kyu', 'rounds' => '10–12 rounds × 1.5 min', 'notes' => '2×(50/50/50) conditioning at 4th Kyu; knockdown ring control.'],
            ['grade' => '2nd–1st Kyu', 'rounds' => '13–15 rounds × 1.5 min', 'notes' => '3×(50/50/50) conditioning at 2nd Kyu; tactical adaptation.'],
            ['grade' => '1st Dan (Shodan)', 'rounds' => '20+ rounds × 1.5 min', 'notes' => '4×(50/50/50) conditioning + medical clearance & First Aid cert.'],
        ],
        'tameshiwari' => [
            'stations' => ['Seiken (Forefist)', 'Shuto (Knife-hand)', 'Hijiate (Elbow)', 'Sokuto (Knife-edge of foot)'],
            'rule' => 'At Shodan (16+ years), candidates break a minimum of two boards per station across the four World Tournament breaking techniques (grading panel discretion).',
        ],
        'hundred_man' => 'Devised by Sosai Masutatsu Oyama—fighting 100 consecutive full-contact knockdown rounds. Sosai famously completed 100 opponents per day for three consecutive days.',
    ];
}

function kyokushin_officiating_and_coaching(): array {
    return [
        'scoring' => [
            ['call' => 'Ippon (Full Point)', 'desc' => 'Clean knockout or knockdown lasting 3+ seconds, or opponent visibly unable/unwilling to continue.'],
            ['call' => 'Waza-ari (Half Point)', 'desc' => 'Momentary knockdown (under 3 seconds) or clear loss of fighting stance/will from a legal strike or kick. Two Waza-ari = Ippon.'],
            ['call' => 'Chui / Genten / Hansoku', 'desc' => 'Official Warning (Chui), Penalty Point (Genten), and Disqualification (Hansoku) for illegal targets (e.g., punches/elbows to head/neck, groin strikes, grabbing).'],
            ['call' => 'Hantei & Enchosen', 'desc' => 'Corner judges\' decision (Hantei) or overtime extension round (Enchosen) when no Ippon/Waza-ari is scored.'],
        ],
        'coaching' => 'Senior Kyu grades (3rd Kyu+) are encouraged to begin a sports coaching certificate and assist with junior/beginner classes; 1st Kyu candidates demonstrate full-class instruction.',
    ];
}

function adaptive_descriptions_library(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $path = __DIR__ . '/data/adaptive-descriptions.json';
    if (!is_file($path)) {
        return $cache = ['meta' => [], 'pathways' => []];
    }
    $decoded = json_decode((string)file_get_contents($path), true);
    return $cache = is_array($decoded) ? $decoded : ['meta' => [], 'pathways' => []];
}

function all_technique_names(): array {
    $names = [];
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $item) {
                $names[] = $item['label'];
            }
        }
    }
    foreach (kyokushin_kihon_library() as $cat) {
        foreach ($cat['items'] as $item) {
            $names[] = $item['name'] . ' — ' . $item['en'];
        }
    }
    foreach (kyokushin_kata_library() as $kata) {
        $names[] = $kata['name'];
    }
    return array_values(array_unique($names));
}
