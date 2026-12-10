<?php
// Small helper functions used by controllers and views

// Escape output to prevent XSS
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Build a URL to a route, e.g. url('expenses') -> index.php?action=expenses
function url(string $action, array $params = []): string
{
    $params = array_merge(['action' => $action], $params);
    return 'index.php?' . http_build_query($params);
}

function redirect(string $action, array $params = []): void
{
    header('Location: ' . url($action, $params));
    exit;
}

// One-time messages shown after a redirect
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// CSRF protection for every POST form
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function verify_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Invalid form token. Please go back and try again.');
    }
}

function current_user_id(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

function require_login(): void
{
    if (!current_user_id()) {
        flash('error', 'Please log in first.');
        redirect('login');
    }
}

// Render a view inside the shared layout
function view(string $name, array $data = []): void
{
    extract($data);
    $flash = get_flash();
    require __DIR__ . '/../views/layout/header.php';
    require __DIR__ . '/../views/' . $name . '.php';
    require __DIR__ . '/../views/layout/footer.php';
}
