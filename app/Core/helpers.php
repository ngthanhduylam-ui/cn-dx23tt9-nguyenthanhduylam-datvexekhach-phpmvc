<?php

declare(strict_types=1);

function config(?string $key = null, $default = null)
{
    static $config;
    if (!$config) {
        $config = require BASE_PATH . '/config/config.php';
    }

    if ($key === null) {
        return $config;
    }

    $segments = explode('.', $key);
    $value = $config;
    foreach ($segments as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value;
}

function base_url(string $path = ''): string
{
    $base = rtrim((string) config('base_url', ''), '/');
    $path = ltrim($path, '/');
    return $path ? $base . '/' . $path : $base;
}

function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function method_is(string $method): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === strtoupper($method);
}

function old(string $key, $default = '')
{
    return $_SESSION['_old'][$key] ?? $default;
}

function set_old(array $data): void
{
    $_SESSION['_old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

function flash(string $key, ?string $message = null)
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

function is_admin_logged_in(): bool
{
    return isset($_SESSION['admin_id']);
}

function admin_user(): ?array
{
    return $_SESSION['admin_user'] ?? null;
}

function generate_booking_code(): string
{
    return 'VX' . date('Ymd') . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}

function seat_layout_for_capacity(int $capacity): array
{
    // row => [left seats], [right seats]
    if ($capacity <= 9) {
        $rows = [];
        $seat = 1;
        while ($seat <= $capacity) {
            $left = [];
            $right = [];
            if ($seat <= $capacity) {
                $left[] = $seat++;
            }
            if ($seat <= $capacity) {
                $right[] = $seat++;
            }
            $rows[] = ['left' => $left, 'right' => $right];
        }
        return $rows;
    }

    if ($capacity <= 16) {
        $leftCount = 1;
        $rightCount = 2;
    } else {
        $leftCount = 2;
        $rightCount = 2;
    }

    $rows = [];
    $seat = 1;
    while ($seat <= $capacity) {
        $left = [];
        $right = [];
        for ($i = 0; $i < $leftCount && $seat <= $capacity; $i++) {
            $left[] = $seat++;
        }
        for ($i = 0; $i < $rightCount && $seat <= $capacity; $i++) {
            $right[] = $seat++;
        }
        $rows[] = ['left' => $left, 'right' => $right];
    }

    return $rows;
}
