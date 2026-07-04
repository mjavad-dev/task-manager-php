<?php
function requireAuth(): string {
    if (!isset($_SESSION['user_id'])) {
        jsonError('Unauthorized', 401);
    }
    return $_SESSION['user_id'];
}
