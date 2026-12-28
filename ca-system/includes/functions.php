<?php
/**
 * CATUC CA System — shared logic (single source of truth, spec §5)
 * Every calculation/helper lives HERE — imported by admin, lecturer, student pages.
 */

/**
 * Verify credentials, start the session, return the user row on success.
 * F15 (role sessions) + F17 (hashed passwords).
 */
function attempt_login(string $matricule, string $password): ?array
{
    global $pdo;

    $stmt = $pdo->prepare(
        'SELECT id, matricule, name, password_hash, role, active
           FROM users
          WHERE matricule = ?'
    );
    $stmt->execute([$matricule]);
    $user = $stmt->fetch();

    // Same calm message for "no such user" and "wrong password" — never leak which.
    if (!$user || (int)$user['active'] !== 1 || !password_verify($password, $user['password_hash'])) {
        return null;
    }

    unset($user['password_hash']);   // never keep the hash in the session

    session_regenerate_id(true);     // prevents session fixation
    $_SESSION['user_id']   = (int)$user['id'];
    $_SESSION['matricule'] = $user['matricule'];
    $_SESSION['name']      = $user['name'];
    $_SESSION['role']      = $user['role'];

    return $user;
}

/** Where each role lands after login. */
function home_for(string $role): string
{
    return BASE_URL . '/' . $role . '/index.php';
}

/* =====================================================================
 * CALCULATION ENGINE (Iteration 2 — spec F8)
 *
 * Golden rule: raw marks are stored ONCE (scores table); every total is
 * DERIVED on demand. Nothing is ever stored twice, so a corrected mark
 * instantly changes every total that uses it — no cache to invalidate.
 * ===================================================================== */

/**
 * Live totals for ONE student in ONE course.
 *
 * contribution of a component = (marks / max_marks) * weight_pct
 * With the CATUC set (weight = max for every row) that equals the raw
 * mark: (8/10)*10 = 8 — but the formula also honours custom weights.
 *
 * @return array{
 *   attendance: float, ca: float, exam: float,      // the three CATUC blocks
 *   total: float,                                   // out of weight_total
 *   percent: float,                                 // 0–100 of what's defined
 *   weight_total: float, entered: int, components: int,
 *   weights_ok: bool                                // true only when = 100%
 * }
 */
function calculate_CA(PDO $pdo, int $courseId, int $studentId): array
{
    $stmt = $pdo->prepare(
        'SELECT a.kind, a.max_marks, a.weight_pct, s.marks
           FROM assessments a
           LEFT JOIN scores s
             ON s.assessment_id = a.id AND s.student_id = ?
          WHERE a.course_id = ?
          ORDER BY a.sort_order, a.id'
    );
    $stmt->execute([$studentId, $courseId]);

    $out = [
        'attendance' => 0.0, 'ca' => 0.0, 'exam' => 0.0,
        'total' => 0.0, 'percent' => 0.0,
        'weight_total' => 0.0, 'entered' => 0, 'components' => 0,
        'weights_ok' => false,
    ];

    foreach ($stmt->fetchAll() as $row) {
        $out['components']++;
        $out['weight_total'] += (float)$row['weight_pct'];

        if ($row['marks'] === null) {
            continue;                 // not entered yet — counts toward structure, not score
        }
        $out['entered']++;

        $contribution = ((float)$row['marks'] / (float)$row['max_marks'])
                      * (float)$row['weight_pct'];

        $out[$row['kind']] += $contribution;
        $out['total']      += $contribution;
    }

    $out['weights_ok']  = abs($out['weight_total'] - 100) < 0.001;
    $out['percent'] = $out['weight_total'] > 0
        ? ($out['total'] / $out['weight_total']) * 100
        : 0.0;

    return $out;
}

/**
 * Totals for every enrolled student in a course — for the lecturer's table.
 * One calculate_CA() call per student (fine for class sizes; a single
 * aggregate query would be the optimisation if classes grow).
 *
 * @return array<int, array>  keyed by students.id
 */
function course_totals(PDO $pdo, int $courseId, array $studentIds): array
{
    $totals = [];
    foreach ($studentIds as $sid) {
        $totals[$sid] = calculate_CA($pdo, $courseId, (int)$sid);
    }
    return $totals;
}

/** Course-wide structure check: components exist and weights reach 100%. */
function course_structure(PDO $pdo, int $courseId): array
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) AS components, COALESCE(SUM(weight_pct), 0) AS weight_total
           FROM assessments WHERE course_id = ?'
    );
    $stmt->execute([$courseId]);
    $row = $stmt->fetch();

    return [
        'components'   => (int)$row['components'],
        'weight_total' => (float)$row['weight_total'],
        'weights_ok'   => abs((float)$row['weight_total'] - 100) < 0.001,
    ];
}

/* =====================================================================
 * GRADE BANDS (spec §5: shared logic lives here — one implementation)
 *
 * ⚠ PENDING the school's confirmation (open Q2). The array below is the
 * ONLY place to edit when the bands arrive: fill it top-down with the
 * school's thresholds and letters light up everywhere automatically
 * (release snapshots letters, student box shows them, Day 9 CSV exports
 * them). Empty = not confirmed → returns null, UI shows "pending".
 * ===================================================================== */
function grade_band(?float $percent): ?string
{
    // ── fill in when the lecturer confirms, highest first ──
    $bands = [
        // ['min' => 70, 'letter' => 'A'],
        // ['min' => 60, 'letter' => 'B'],
        // ['min' => 50, 'letter' => 'C'],
        // ['min' => 45, 'letter' => 'D'],
        // ['min' => 0,  'letter' => 'F'],
    ];

    if ($percent === null || $bands === []) {
        return null;            // bands not confirmed yet — never guess a grade
    }
    foreach ($bands as $b) {
        if ($percent >= $b['min']) {
            return $b['letter'];
        }
    }
    return null;                // below the lowest listed band (add a 0 → F band)
}

/* =====================================================================
 * FINAL COMPILATION (Iteration 2 — spec F9; release gate for F14)
 *
 * Live table  = always current (derived from raw marks).
 * Release     = snapshot into final_grades so students see an official
 *               result (F14). Recompile after any mark change; withdraw
 *               removes the snapshot entirely.
 * ca_total    = attendance + CA blocks (everything before the exam,
 *               v1.1 interpretation — schema has no attendance column).
 * grade_letter stays NULL until the school confirms the bands (open Q2).
 * ===================================================================== */

/** Released results for a course, keyed by students.id. */
function released_grades(PDO $pdo, int $courseId): array
{
    $stmt = $pdo->prepare('SELECT * FROM final_grades WHERE course_id = ?');
    $stmt->execute([$courseId]);
    $out = [];
    foreach ($stmt->fetchAll() as $row) {
        $out[(int)$row['student_id']] = $row;
    }
    return $out;
}

/**
 * Compiled view of a course: every enrolled student with live totals,
 * completeness, and pass/fail against the course pass mark.
 *
 * @return array<int, array>  id, matricule, name, totals, complete, pass (null if incomplete)
 */
function course_results(PDO $pdo, array $course): array
{
    $courseId = (int)$course['id'];
    $passMark = (float)$course['pass_mark'];

    $stmt = $pdo->prepare(
        'SELECT s.id, u.matricule, u.name
           FROM enrollment e
           JOIN students s ON s.id = e.student_id
           JOIN users u     ON u.id = s.user_id
          WHERE e.course_id = ?
          ORDER BY u.name'
    );
    $stmt->execute([$courseId]);

    $rows = [];
    foreach ($stmt->fetchAll() as $s) {
        $totals   = calculate_CA($pdo, $courseId, (int)$s['id']);
        $complete = $totals['components'] > 0
                 && $totals['entered'] === $totals['components']
                 && $totals['weights_ok'];
        $rows[] = [
            'id'        => (int)$s['id'],
            'matricule' => $s['matricule'],
            'name'      => $s['name'],
            'totals'    => $totals,
            'complete'  => $complete,
            'pass'      => $complete ? ($totals['total'] >= $passMark) : null,
        ];
    }
    return $rows;
}

/**
 * Snapshot every COMPLETE student's result into final_grades (F9).
 * Half-marked students are skipped — never "final". Idempotent upsert,
 * so pressing it again = recompile.
 *
 * @return array{compiled:int, skipped:int, weights_ok:bool}
 */
function release_course_grades(PDO $pdo, array $course): array
{
    $structure = course_structure($pdo, (int)$course['id']);
    if (!$structure['weights_ok']) {
        return ['compiled' => 0, 'skipped' => 0, 'weights_ok' => false];
    }

    $stmt = $pdo->prepare(
        'INSERT INTO final_grades (student_id, course_id, ca_total, exam_score, final_score, grade_letter)
         VALUES (?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE ca_total    = VALUES(ca_total),
                                 exam_score  = VALUES(exam_score),
                                 final_score = VALUES(final_score),
                                 grade_letter= VALUES(grade_letter),
                                 graded_at   = CURRENT_TIMESTAMP'
    );

    $compiled = 0;
    $skipped  = 0;
    foreach (course_results($pdo, $course) as $r) {
        if (!$r['complete']) {
            $skipped++;
            continue;
        }
        $t       = $r['totals'];
        $percent = round($t['percent'], 2);
        $stmt->execute([
            $r['id'],
            (int)$course['id'],
            round($t['attendance'] + $t['ca'], 2),   // non-exam block
            round($t['exam'], 2),
            $percent,
            grade_band($percent),                    // null until bands confirmed
        ]);
        $compiled++;
    }
    return ['compiled' => $compiled, 'skipped' => $skipped, 'weights_ok' => true];
}

/** Remove a course's released snapshots (withdraw release). */
function withdraw_course_grades(PDO $pdo, int $courseId): int
{
    $stmt = $pdo->prepare('DELETE FROM final_grades WHERE course_id = ?');
    $stmt->execute([$courseId]);
    return $stmt->rowCount();
}
