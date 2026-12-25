<?php
/**
 * Public Landing Page & Syllabus Overview — Kyokushin Club Manager (Whitelabel)
 */
declare(strict_types=1);

define('ROOT_LANDING', true);
require __DIR__ . '/portal/app/bootstrap.php';

$clubName = club_setting('club_name', 'Your Kyokushin Dojo');
$clubKanji = club_setting('club_kanji', '極真会');
$accentColor = club_setting('accent_color', '#1B2A4A');
?><!DOCTYPE html>
<html lang="en-AU">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($clubName) ?> — Kyokushin Grading Syllabus &amp; Training Portal</title>
  <meta name="description" content="<?= e($clubName) ?> Kyokushin Karate Grading Syllabus and Training Portal. Covers 10th Kyu through Shodan: Kihon, Ido-geiko, Kata, Bunkai, Kumite, Tameshiwari, and training logs.">
  <link rel="icon" href="<?= e(club_image('emblem')) ?>?v=<?= APP_VERSION ?>" sizes="any">
  <meta name="theme-color" content="<?= e($accentColor) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Noto+Serif+JP:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('style.css')) ?>?v=<?= APP_VERSION ?>">
  <?php if ($accentColor !== '#1B2A4A'): ?>
  <style>:root { --accent: <?= e($accentColor) ?>; }</style>
  <?php endif; ?>
  <style>
    .landing-hero {
      display: grid;
      grid-template-columns: 1.25fr 1fr;
      gap: 40px;
      align-items: center;
      padding: 30px 0 50px;
      border-bottom: 1px solid var(--border);
      margin-bottom: 40px;
    }
    .landing-poster {
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      border: 1px solid var(--border);
    }
    .landing-poster img {
      width: 100%;
      height: auto;
      display: block;
    }
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 24px;
      margin: 30px 0 48px;
    }
    .feature-box {
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 24px;
      box-shadow: var(--shadow);
    }
    .feature-box h3 {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 19px;
      margin-bottom: 10px;
    }
    .prose-section {
      max-width: 820px;
      margin: 0 auto 48px;
    }
    .prose-section h2 {
      font-size: 26px;
      margin-top: 36px;
      margin-bottom: 14px;
      color: var(--accent);
    }
    .prose-section ul, .prose-section ol {
      padding-left: 24px;
      color: var(--text-2);
    }
    .prose-section li { margin: 8px 0; }
    .prose-section li strong { color: var(--text-1); }
    @media (max-width: 820px) {
      .landing-hero { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>

<header class="topbar" role="banner">
  <div class="topbar-brand">
    <a class="wordmark" href="./">
      <span class="kanji-mark"><?= e($clubKanji) ?></span>
      <span><?= e(club_setting('club_wordmark_main', 'Kyokushin')) ?><span class="dot">.</span><span class="sub"><?= e(club_setting('club_wordmark_sub', 'Dojo')) ?></span></span>
    </a>
    <span class="club-badge"><?= e(club_setting('club_badge', $clubName)) ?></span>
  </div>
  <nav>
    <a href="#mottos">Philosophy</a>
    <a href="#curriculum">Syllabus</a>
    <a href="#conditioning">Kumite &amp; Conditioning</a>
    <a href="<?= e(url('/documents')) ?>">Documents</a>
    <a href="<?= e(url('/login')) ?>" class="btn primary">Karateka Sign In &rarr;</a>
  </nav>
</header>

<main id="main-content" role="main" tabindex="-1">
<section id="mottos" class="motto-showcase">
  <div class="motto-card">
    <div class="motto-kanji">押忍</div>
    <div class="motto-romaji">Osu (Oshi · Shinobu)</div>
    <div class="motto-trans">Patience, Determination &amp; Perseverance</div>
    <div class="motto-sub">Push past your limits with unwavering respect</div>
  </div>
  <div class="motto-card">
    <div class="motto-kanji">極真精神</div>
    <div class="motto-romaji">Kyoku · Shin · Kai</div>
    <div class="motto-trans">The Ultimate Truth Through Hard Training</div>
    <div class="motto-sub">Sosai Masutatsu Oyama (1923–1994)</div>
  </div>
  <div class="motto-card motto-fukuda">
    <div class="motto-kanji">石上十年</div>
    <div class="motto-romaji">Sekijo Jū-nen</div>
    <div class="motto-trans">Ten Years on a Rock · Never Give Up</div>
    <div class="motto-sub">Kyokushin Dojo Kun (Oath)</div>
  </div>
</section>

<!-- Landing Hero -->
<section class="landing-hero">
  <div>
    <div class="eyebrow"><?= e(club_setting('hero_eyebrow', 'Kyokushin Karate · Grading & Training Portal')) ?></div>
    <h1><?= e(club_setting('hero_headline', 'Train Heart, Body & Spirit — One Grading at a Time.')) ?></h1>
    <p class="lede"><?= e(club_setting('hero_lede', 'An independent, English-first digital grading syllabus, kumite log, and training portal for Kyokushin karate clubs.')) ?></p>
    <p>
      <a href="<?= e(url('/login')) ?>" class="btn primary" style="padding: 12px 22px; font-size: 16px;">Enter Grading Portal &rarr;</a>
      <a href="<?= e(url('/store')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Dojo Store</a>
      <a href="<?= e(url('/kiosk')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Dojo Kiosk</a>
    </p>
  </div>
  <div class="landing-poster">
    <img src="<?= e(club_image('poster')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Hero Image" loading="lazy">
  </div>
</section>

<!-- Feature Boxes -->
<section class="feature-grid">
  <div class="feature-box">
    <h3>🥋 10th Kyu to Shodan Syllabus</h3>
    <p>Complete belt-by-belt checklists covering <em>Dachi</em> (stances), <em>Tsuki</em>, <em>Uchi</em>, <em>Uke</em>, <em>Geri</em>, <em>Ido-geiko</em>, <em>Kata &amp; Bunkai</em>, self-defence, and grading questionnaires.</p>
  </div>
  <div class="feature-box">
    <h3>📜 Full Kyokushin Kata Library</h3>
    <p>Structured progression from <em>Taikyoku Sono Ichi–San</em> and <em>Sokugi</em> through <em>Pinan 1–5</em>, <em>Sanchin</em>, <em>Tsuki-no-Kata</em>, <em>Gekisai Dai/Sho</em>, <em>Yantsu</em>, <em>Saiha</em>, and <em>Tensho</em>.</p>
  </div>
  <div class="feature-box">
    <h3>🥊 Kumite, Conditioning &amp; Tameshiwari</h3>
    <p>Log mat hours toward minimum grade benchmarks (30–200 hrs), track knockdown tournament bouts, and prepare for 4-station <em>Tameshiwari</em> board breaking.</p>
  </div>
  <div class="feature-box">
    <h3>🪪 Sensei Hanko &amp; Digital Seals</h3>
    <p>Instructors upload their own Hanko seal and signature to verify technique progression, record grading assessments, and issue QR-verified certificates.</p>
  </div>
</section>

<!-- Overview Content -->
<section id="curriculum" class="prose-section">
  <h2>Kyu &amp; Dan Progression (10th Kyu – Shodan)</h2>
  <p>The <?= e($clubName) ?> curriculum structures training hours, basics, forms, and sparring benchmarks across all Kyu and Dan levels:</p>
  <ul>
    <li><strong>Foundations (White Belt)</strong>: Dojo etiquette, bowing (<em>Osu!</em>), Dogi &amp; Obi care, Dojo Kun, and target heights (<em>Jodan, Chudan, Gedan</em>).</li>
    <li><strong>10th–9th Kyu (Red / Orange Belt)</strong>: Min 30+30 hrs · Linear punches, basic blocks, <em>Mae Geri</em>, <em>Kokutsu-dachi</em>, <em>Taikyoku Sono Ichi–San</em>, 2–3 rounds Kumite.</li>
    <li><strong>8th–7th Kyu (Blue Belt)</strong>: Min 40+40 hrs · <em>Kiba-dachi</em>, <em>Uraken</em>, <em>Shuto</em>, <em>Yoko/Ushiro/Mawashi Geri</em>, <em>Sokugi 1–2</em>, <em>Pinan Sono Ichi (Ibuki)</em>, 4–6 rounds Kumite, 50/50/50 fitness.</li>
    <li><strong>6th–5th Kyu (Yellow Belt)</strong>: Min 50+50 hrs · <em>Neko-ashi/Kake/Tsuru-ashi dachi</em>, <em>Tettsui</em>, <em>Nukite</em>, <em>Shotei</em>, heel/hook kicks, <em>Pinan 2–3</em> + Bunkai, <em>Juji Kata</em>, grab releases, 8–10 rounds Kumite.</li>
    <li><strong>4th–3rd Kyu (Green Belt — Senior Kyu)</strong>: Min 80+80 hrs · <em>Sanchin-no-Kata</em>, <em>Tsuki-no-Kata</em>, <em>Taikyoku Ura</em>, <em>Gekisai Dai &amp; Sho</em>, spinning/axe kicks, flinch response, 10–12 rounds Kumite, 2×(50/50/50).</li>
    <li><strong>2nd–1st Kyu (Brown Belt)</strong>: Min 100+100 hrs · <em>Ippon-ken</em>, <em>Kuzushi</em> trapping, <em>Tobi</em> jumping kicks, <em>Yantsu</em>, <em>Pinan 4–5</em>, <em>Saiha</em>, hook-punch counters, 13–15 rounds Kumite, 3×(50/50/50).</li>
    <li><strong>1st Dan (Black Belt / Shodan)</strong>: Min 200 hrs · <em>Tensho</em> &amp; <em>Sanchin Tensho</em>, 4-station <em>Tameshiwari</em>, 20-round Kumite, 4×(50/50/50), First Aid &amp; medical clearance, 1000-word essay.</li>
  </ul>

  <h2 id="conditioning">Adaptive Kyokushin &amp; Independent Attribution</h2>
  <p>
    The portal includes <strong>Adaptive Kyokushin Guidelines</strong> covering Wheelchair/Mobility, Visual, Hearing, Neurodivergent, and Limb-Difference training and grading adaptations so every student can pursue the spirit of <em>Osu</em>.
  </p>
  <p class="small muted">
    Curriculum structure informed by publicly available Kyokushin Karate syllabi (including IKO-1 / WKO Shinkyokushinkai standards and the Kyokushin Karate Gold Coast Inc. v2021.1 reference syllabus). Independent open-source software — not affiliated with, endorsed by, or representing Kyokushin Karate Gold Coast Inc., IKO Kyokushinkaikan, or WKO Shinkyokushinkai.
  </p>
</section>
</main>

<footer class="site-footer" role="contentinfo">
  <div class="footer-legal">
    <div class="footer-hanko">
      <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Kaku-in Seal" width="46" height="46" class="hanko-seal-stamp" loading="lazy">
      <span><?= e(club_setting('kakuin_label', 'Official Dojo Kaku-in · 極真道場角印')) ?></span>
    </div>
    <span><?= e($clubName) ?> · <?= e(club_setting('footer_note')) ?> · <a href="<?= e(url('/verify')) ?>">Verify a Certificate</a></span>
    <span style="margin-left:auto; font-weight:500;">Kyokushin Club Manager v<?= e(APP_VERSION) ?></span>
  </div>
</footer>
</body>
</html>
