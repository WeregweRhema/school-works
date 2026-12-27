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
