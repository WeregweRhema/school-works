<?php
/**
 * CATUC CA System — Lecturer: download the CSV grade sheet for HIS course (F10)
 * Raw CSV output (no HTML shell). Ownership checked (F15). Text cells are
 * guarded against spreadsheet formula injection (leading = + - @ → apostrophe).
 */
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

require_role('lecturer');

$uid      = (int)$_SESSION['user_id'];
$courseId = (int)($_GET['course'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ? AND lecturer_id = ?');
$stmt->execute([$courseId, $uid]);
$course = $stmt->fetch();

if (!$course) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'That course is not assigned to you.';
    exit;
}

/** Neutralise spreadsheet formula injection in user-entered text cells. */
function csv_cell(string $v): string
{
    return ($v !== '' && in_array($v[0], ['=', '+', '-', '@'], true)) ? "'" . $v : $v;
}

$rows     = course_results($pdo, $course);
$released = released_grades($pdo, $courseId);
$ok       = course_structure($pdo, $courseId)['weights_ok'];

$fileName = str_replace([' ', '/'], '_', $course['code'])
          . '_' . str_replace('/', '-', $course['semester'])
          . '_grade_sheet.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header('Cache-Control: no-store');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");              // UTF-8 BOM — Excel opens accents correctly

$att  = $course['att_max'] + 0;
$ca   = $course['ca_max'] + 0;
$exam = $course['exam_max'] + 0;

fputcsv($out, ['CATUC - Continuous Assessment Grade Sheet']);
fputcsv($out, ['Course', csv_cell($course['code'] . ' - ' . $course['title'])]);
fputcsv($out, ['Lecturer', csv_cell((string)$pdo->query('SELECT name FROM users WHERE id = ' . (int)$course['lecturer_id'])->fetchColumn())]);
fputcsv($out, ['Pass mark', ($course['pass_mark'] + 0) . '%']);
fputcsv($out, ['Released', $released
    ? date('d M Y H:i', strtotime((string)reset($released)['graded_at']))
    : 'Not released']);
fputcsv($out, []);                         // spacer

fputcsv($out, [
    'Matricule', 'Name',
    "Attendance /{$att}", "CA /{$ca}", "Exam /{$exam}",
    'Total /100', 'Status', 'Grade',
]);

foreach ($rows as $r) {
    $t = $r['totals'];
    $letter = $released[$r['id']]['grade_letter'] ?? null;

    if (!$ok) {
        $line = [$r['matricule'], $r['name'], '', '', '', '', 'Marks do not total 100', ''];
    } elseif (!$r['complete']) {
        $line = [$r['matricule'], $r['name'], '', '', '', '',
                 'Incomplete (' . $t['entered'] . '/' . $t['components'] . ')', ''];
    } else {
        $line = [
            $r['matricule'], $r['name'],
            number_format($t['attendance'], 2),
            number_format($t['ca'], 2),
            number_format($t['exam'], 2),
            number_format($t['total'], 2),
            $r['pass'] ? 'Pass' : 'Fail',
            $letter ?? grade_band($t['percent']) ?? '',
        ];
    }

    $line[0] = csv_cell((string)$line[0]);
    $line[1] = csv_cell((string)$line[1]);
    fputcsv($out, $line);
}

fputcsv($out, []);
fputcsv($out, ['Generated', date('d M Y H:i')]);
fputcsv($out, ['Note', 'Computed live from raw marks - re-download after any change.']);
fclose($out);
exit;
