<?php
session_start();

function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function requireLogin(): array {
    $user = currentUser();
    if (!$user) {
        header("Location: ". BASE_URL. ROUTE_LOGIN);
        exit;
    }
    return $user;
}

function requireRole(string $role): array {
    return requireAnyRole([$role]);
}

function requireAnyRole(array $roles): array {
    $user = requireLogin();
    if (!in_array($user['role'], $roles, true)) {
        http_response_code(403);
        die("You don't have access to this page.");
    }
    return $user;
}

function flashSet(string $type, string $message): void {
    $_SESSION['flash'][$type] = $message;
}

function flashGet(string $type): ?string {
    if (empty($_SESSION['flash'][$type])) {
        return null;
    }
    $message = $_SESSION['flash'][$type];
    unset($_SESSION['flash'][$type]);
    return $message;
}
?>