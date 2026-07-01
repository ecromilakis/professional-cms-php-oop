<?php

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function old(string $key, array $source = []): string
{
    return (string)($source[$key] ?? $_POST[$key] ?? '');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function isPost(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function validateCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        setFlash('danger', 'La solicitud no es valida. Intentalo nuevamente.');
        redirect('index.php?page=dashboard');
    }
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function requireAuth(): void
{
    if (!isset($_SESSION['user_id'])) {
        redirect('index.php?page=login');
    }
}

function currentUser(): array
{
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'name' => $_SESSION['user_name'] ?? '',
        'role_id' => $_SESSION['user_role_id'] ?? null,
    ];
}

function slugify(string $value): string
{
    $value = iconv('UTF-8', 'ASCII//TRANSLIT', $value) ?: $value;
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    $value = trim($value, '-');

    return $value !== '' ? $value : uniqid('item-', false);
}

function requiredErrors(array $data, array $fields): array
{
    $errors = [];

    foreach ($fields as $field => $label) {
        if (trim((string)($data[$field] ?? '')) === '') {
            $errors[] = $label . ' es obligatorio.';
        }
    }

    return $errors;
}

function formatDate(?string $value): string
{
    if (empty($value)) {
        return 'Sin fecha';
    }

    return date('d/m/Y H:i', strtotime($value));
}
