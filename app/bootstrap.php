<?php

declare(strict_types=1);

define('APP_BOOTSTRAPPED', true);
$root = dirname(__DIR__);

// Load a local .env file when the hosting panel does not expose variables
// through the PHP process. Server-level variables always take precedence.
$envFile = $root . DIRECTORY_SEPARATOR . '.env';
if (is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if ($name === '' || (getenv($name) !== false && getenv($name) !== '')) {
            continue;
        }
        if (strlen($value) >= 2 && (($value[0] === '"' && $value[-1] === '"') || ($value[0] === "'" && $value[-1] === "'"))) {
            $value = substr($value, 1, -1);
        }
        putenv($name . '=' . $value);
        $_ENV[$name] = $value;
    }
}

$appEnv = strtolower(trim((string) (getenv('APP_ENV') ?: 'local')));
$isProduction = in_array($appEnv, ['production', 'prod'], true);
$appUrl = rtrim((string) (getenv('APP_URL') ?: ''), '/');
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['SERVER_PORT'] ?? '') === '443')
    || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
    || str_starts_with(strtolower($appUrl), 'https://');

if ($isProduction) {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'php-error.log');
}

session_set_cookie_params([
    'httponly' => true,
    'secure' => $isHttps,
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

$dbConnection = strtolower(trim((string) (getenv('DB_CONNECTION') ?: '')));
$dbHost = trim((string) getenv('DB_HOST'));
$dbName = trim((string) (getenv('DB_NAME') ?: 'portfolio'));
$dbUser = (string) (getenv('DB_USER') ?: 'portfolio');
$dbPassword = (string) (getenv('DB_PASSWORD') ?: '');
$dbPort = (string) (getenv('DB_PORT') ?: '3306');

try {
    if ($dbConnection === 'mysql' || $dbHost !== '') {
        if ($dbHost === '') {
            throw new RuntimeException('MySQL is selected but DB_HOST is not configured.');
        }
        $pdo = new PDO(
            'mysql:host=' . $dbHost . ';port=' . $dbPort . ';dbname=' . $dbName . ';charset=utf8mb4',
            $dbUser,
            $dbPassword,
            [PDO::ATTR_EMULATE_PREPARES => false]
        );
    } elseif ($dbConnection === '' || $dbConnection === 'sqlite') {
        // Keep the existing local SQLite data available until production is configured for MySQL.
        $pdo = new PDO('sqlite:' . $root . DIRECTORY_SEPARATOR . 'db.sqlite3');
    } else {
        throw new RuntimeException('Unsupported DB_CONNECTION value.');
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (Throwable $exception) {
    http_response_code(500);
    exit('Database connection failed.');
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function all_rows(PDO $pdo, string $sql, array $params = []): array
{
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}

function one_row(PDO $pdo, string $sql, array $params = []): ?array
{
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    $row = $statement->fetch();
    return $row === false ? null : $row;
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return is_string($token) && $token !== '' && !empty($_SESSION['csrf_token'])
        && hash_equals((string) $_SESSION['csrf_token'], $token);
}

function database_driver(PDO $pdo): string
{
    return (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
}

function table_columns(PDO $pdo, string $table): array
{
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) {
        return [];
    }

    if (database_driver($pdo) === 'mysql') {
        $statement = $pdo->prepare(
            'SELECT COLUMN_NAME AS name FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? ORDER BY ORDINAL_POSITION'
        );
        $statement->execute([$table]);
        return array_column($statement->fetchAll(), 'name');
    }

    return array_column($pdo->query('PRAGMA table_info("' . $table . '")')->fetchAll(), 'name');
}

function media_url(string $path): string
{
    return $path === '' ? '' : '/media/' . ltrim(str_replace('\\', '/', $path), '/');
}

function absolute_url(string $path = ''): string
{
    global $siteUrl;
    return rtrim($siteUrl, '/') . '/' . ltrim($path, '/');
}

function array_value_first(array $values, string $fallback = 'Digital health'): string
{
    return (string) (reset($values) ?: $fallback);
}

function text_excerpt(string $text, int $length): string
{
    $text = trim($text);
    if ($length < 1 || $text === '') {
        return '';
    }

    if (function_exists('mb_substr')) {
        $excerpt = mb_substr($text, 0, $length);
    } else {
        preg_match('/^.{0,' . $length . '}/us', $text, $matches);
        $excerpt = $matches[0] ?? substr($text, 0, $length);
    }

    if (strlen($text) <= strlen($excerpt)) {
        return $text;
    }

    $lastSpace = function_exists('mb_strrpos')
        ? mb_strrpos($excerpt, ' ')
        : strrpos($excerpt, ' ');
    if ($lastSpace !== false && $lastSpace > $length * 0.6) {
        $excerpt = function_exists('mb_substr')
            ? mb_substr($excerpt, 0, $lastSpace)
            : substr($excerpt, 0, $lastSpace);
    }

    return rtrim($excerpt) . '…';
}

function text_length(string $text): int
{
    return function_exists('mb_strlen') ? mb_strlen($text) : strlen($text);
}

function resume_pdf_path(PDO $pdo): ?string
{
    $resume = one_row($pdo, 'SELECT * FROM portfolio_resume WHERE is_active = 1 ORDER BY updated_at DESC LIMIT 1');
    $root = dirname(__DIR__);
    $mediaRoot = realpath($root . '/media');
    $candidate = $resume && $mediaRoot ? realpath($mediaRoot . DIRECTORY_SEPARATOR . ltrim((string) $resume['file'], '/\\')) : false;
    if ($candidate !== false && $mediaRoot !== false && str_starts_with($candidate, $mediaRoot . DIRECTORY_SEPARATOR) && is_file($candidate) && strtolower(pathinfo($candidate, PATHINFO_EXTENSION)) === 'pdf') {
        return $candidate;
    }
    $fallback = $root . '/media/resume.pdf';
    return is_file($fallback) ? $fallback : null;
}

$siteSettings = one_row($pdo, 'SELECT * FROM portfolio_sitesettings WHERE id = 1');
$siteMedia = one_row($pdo, 'SELECT * FROM portfolio_sitemedia WHERE id = 1');
$siteUrl = rtrim((string) (getenv('APP_URL') ?: ''), '/');
if ($siteUrl === '') {
    $scheme = $isHttps ? 'https' : 'http';
    $host = (string) ($_SERVER['HTTP_HOST'] ?? '127.0.0.1:8000');
    $siteUrl = $scheme . '://' . $host;
}
$contentCounts = [
    'experience' => (int) $pdo->query('SELECT COUNT(*) FROM portfolio_experience')->fetchColumn(),
    'research' => (int) $pdo->query('SELECT COUNT(*) FROM portfolio_research')->fetchColumn(),
    'certificates' => (int) $pdo->query('SELECT COUNT(*) FROM portfolio_certificate')->fetchColumn(),
];
$availability = $siteSettings['availability_text'] ?? 'Open to learning and meaningful digital-health work';
$profilePhoto = !empty($siteMedia['profile_photo']) ? media_url($siteMedia['profile_photo']) : '/assets/img/footer-photo.png';
$sidebarPhoto = !empty($siteMedia['sidebar_photo']) ? media_url($siteMedia['sidebar_photo']) : '/assets/img/footer-event-photo.jpeg';
$footerPhoto = !empty($siteMedia['footer_photo']) ? media_url($siteMedia['footer_photo']) : '/assets/img/footer-event-photo.jpeg';
$socialPreview = !empty($siteMedia['social_preview']) ? media_url($siteMedia['social_preview']) : '/assets/img/footer-photo.png';
