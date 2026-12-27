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
