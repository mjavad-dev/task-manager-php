<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    jsonError('Unauthorized', 401);
}

$userId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];
$taskId = $_GET['id'] ?? null;

// Sanitise taskId to prevent path traversal / injection
if ($taskId !== null) {
    $taskId = preg_replace('/[^a-f0-9]/', '', $taskId);
}

function getTasks(string $userId, ?string $taskId): void {
    $allTasks  = loadJson('tasks.json');
    $userTasks = array_filter($allTasks, fn($t) => $t['user_id'] === $userId);

    if ($taskId) {
        foreach ($userTasks as $task) {
            if ($task['id'] === $taskId) {
                jsonResponse(['success' => true, 'data' => $task]);
            }
        }
        jsonError('Task not found', 404);
    }

    usort($userTasks, fn($a, $b) =>
        strtotime($b['created_at']) <=> strtotime($a['created_at'])
    );

    jsonResponse(['success' => true, 'data' => array_values($userTasks)]);
}

function createTask(string $userId): void {
    $input    = json_decode(file_get_contents('php://input'), true) ?? [];
    $title    = trim($input['title'] ?? '');
    $category = $input['category'] ?? 'personal';

    if (empty($title)) {
        jsonError('عنوان الزامی است');
    }

    $allowed = ['personal', 'work', 'shopping'];
    if (!in_array($category, $allowed, true)) {
        $category = 'personal';
    }

    $allTasks = loadJson('tasks.json');
    $newTask  = [
        'id'         => generateId(),
        'user_id'    => $userId,
        'title'      => $title,
        'category'   => $category,
        'completed'  => false,
        'created_at' => date('Y-m-d H:i:s'),
    ];

    $allTasks[] = $newTask;
    saveJson('tasks.json', $allTasks);

    jsonResponse(['success' => true, 'data' => $newTask], 201);
}

function updateTask(string $userId, string $taskId): void {
    $input    = json_decode(file_get_contents('php://input'), true) ?? [];
    $allTasks = loadJson('tasks.json');
    $found    = false;
    $updated  = null;

    $allowed = ['personal', 'work', 'shopping'];

    foreach ($allTasks as &$task) {
        if ($task['id'] === $taskId && $task['user_id'] === $userId) {
            if (isset($input['title'])) {
                $task['title'] = trim($input['title']);
            }
            if (isset($input['category']) && in_array($input['category'], $allowed, true)) {
                $task['category'] = $input['category'];
            }
            if (isset($input['completed'])) {
                $task['completed'] = (bool) $input['completed'];
            }
            $task['updated_at'] = date('Y-m-d H:i:s');
            $found   = true;
            $updated = $task;
            break;
        }
    }
    unset($task);

    if (!$found) {
        jsonError('Task not found', 404);
    }

    saveJson('tasks.json', $allTasks);
    jsonResponse(['success' => true, 'data' => $updated]);
}

function deleteTask(string $userId, string $taskId): void {
    $allTasks = loadJson('tasks.json');
    $filtered = array_values(
        array_filter($allTasks, fn($t) => !($t['id'] === $taskId && $t['user_id'] === $userId))
    );

    if (count($filtered) === count($allTasks)) {
        jsonError('Task not found', 404);
    }

    saveJson('tasks.json', $filtered);
    jsonResponse(['success' => true, 'message' => 'کار حذف شد']);
}

switch ($method) {
    case 'GET':
        getTasks($userId, $taskId);
        break;
    case 'POST':
        createTask($userId);
        break;
    case 'PUT':
        if (!$taskId) jsonError('Task ID required');
        updateTask($userId, $taskId);
        break;
    case 'DELETE':
        if (!$taskId) jsonError('Task ID required');
        deleteTask($userId, $taskId);
        break;
    default:
        jsonError('Method not allowed', 405);
}
