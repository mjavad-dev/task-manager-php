<?php
define('DATA_PATH', __DIR__ . '/../data/');

function loadJson(string $file): array {
    $path = DATA_PATH . $file;
    if (!file_exists($path)) return [];
    $content = file_get_contents($path);
    if ($content === false) return [];
    return json_decode($content, true) ?? [];
}

function saveJson(string $file, array $data): bool {
    return file_put_contents(
        DATA_PATH . $file,
        json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
        LOCK_EX
    ) !== false;
}

function generateId(): string {
    return bin2hex(random_bytes(8));
}

function jsonResponse(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function jsonError(string $message, int $status = 400): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}
