<?php
// The hosting platform sets its own commit SHA at runtime.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$commit = getenv('RAILWAY_GIT_COMMIT_SHA') ?: getenv('RENDER_GIT_COMMIT') ?: 'local';
echo json_encode(['status' => 'ok', 'commit' => substr($commit, 0, 7)]);
