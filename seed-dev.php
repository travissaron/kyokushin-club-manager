<?php
/**
 * Local Development & Demo Sample Data Seeder (CLI Only)
 * Usage: php seed-dev.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Forbidden: CLI only.\n");
}

require __DIR__ . '/portal/app/bootstrap.php';

$adminEmail = 'sensei@kyokushin.local';
$admin = user_find_by_email($adminEmail);
if (!$admin) {
    $admin = user_create('Head Instructor', $adminEmail, 'admin', '1st-dan', 1);
    db()->prepare("UPDATE users SET password_hash = ?, status = 'active' WHERE id = ?")
        ->execute([password_hash('OsuAdmin2026!', PASSWORD_DEFAULT), $admin['id']]);
}

$memberEmail = 'member@kyokushin.local';
$member = user_find_by_email($memberEmail);
if (!$member) {
    $member = user_create('Alex Taylor', $memberEmail, 'member', '6th-kyu', 0);
    db()->prepare("UPDATE users SET password_hash = ?, status = 'active' WHERE id = ?")
        ->execute([password_hash('OsuMember2026!', PASSWORD_DEFAULT), $member['id']]);
}

$uid = (int)$member['id'];
$aid = (int)$admin['id'];

foreach (['k00_01', 'k00_02', 'k00_03', 'k10_01', 'k10_04', 'k10_08', 'k09_01', 'k09_06', 'k08_01', 'k08_06', 'k07_05', 'k07_06', 'k06_01', 'k06_05'] as $itemKey) {
    progress_toggle($uid, $itemKey, true, 'sensei', $aid, 'Verified in sample seed');
}

if (count(user_training_list($uid, 5)) === 0) {
    foreach ([['Dojo Mat Session', 'Kihon, Pinan Sono Ni & 6-Round Kumite', 90, 'High', 'Focused on Chudan Mawashi Geri hip pivot.'], ['Conditioning', '50 Push-ups / 50 Sit-ups / 50 Squats + Bag Work', 45, 'High', 'Preparing for 5th Kyu conditioning.']] as $idx => $log) {
        training_log_add($uid, [
            'discipline' => 'kyokushin',
            'log_date' => date('Y-m-d', strtotime('-' . (($idx + 1) * 2) . ' days')),
            'activity_type' => $log[0],
            'title' => $log[1],
            'duration_mins' => $log[2],
            'intensity' => $log[3],
            'notes' => $log[4],
        ]);
    }
}

if ((int)db()->query("SELECT COUNT(*) FROM fight_records WHERE user_id = $uid")->fetchColumn() === 0) {
    $f = ['Queensland Regional Knockdown', 'Regional', 'Seniors (18+) — Men', 'Knockdown', 'T. Nguyen', 'win', 'Hantei (Decision)', 'Strong gedan mawashi geri in extension round.'];
    fight_record_add($uid, [
        'bout_date' => date('Y-m-d', strtotime('-14 days')),
        'competition' => $f[0],
        'event_level' => $f[1],
        'division' => $f[2],
        'ruleset' => $f[3],
        'opponent_name' => $f[4],
        'outcome' => $f[5],
        'method' => $f[6],
        'notes' => $f[7],
    ], $aid);
}

if (count(journal_entries_list($uid, true)) === 0) {
    $j = ['Pinan Sono Ni Bunkai Notes', 'Keeping Neko-ashi-dachi 90/10 weight distribution during transitions.'];
    journal_entry_add($uid, [
        'entry_date' => date('Y-m-d', strtotime('-1 days')),
        'title' => $j[0],
        'body' => $j[1],
        'visibility' => 'sensei',
    ]);
}

echo "Seeded kyokushin dev data OK (admin=$adminEmail, member=$memberEmail)\n";
