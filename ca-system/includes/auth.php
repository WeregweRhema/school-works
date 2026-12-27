<?php
/**
 * CATUC CA System — sessions and role guards (F15)
 *
 * Every page starts with:
 *   require __DIR__ . '/../includes/auth.php';   (adjust ../ depth per folder)
 * then calls the guard it needs:
 *   require_login();            → any logged-in user
 *   require_role('lecturer');   → that role only, everyone else gets 403
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Send a non-logged-in visitor to the login page. */
function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

/** Only this role may pass; everyone else sees a calm 403. */
function require_role(string $role): void
{
    require_login();
    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        exit('Access denied. This area is for ' . htmlspecialchars($role) . ' users only.');
    }
}

/** The logged-in user's data (set at successful login). */
function current_user(): array
{
    return [
        'id'       => $_SESSION['user_id'] ?? null,
        'matricule'=> $_SESSION['matricule'] ?? '',
        'name'     => $_SESSION['name'] ?? '',
        'role'     => $_SESSION['role'] ?? '',
    ];
}

/** Log out and return to the login page. */
function logout(): void
{
    $_SESSION = [];
    session_destroy();
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
