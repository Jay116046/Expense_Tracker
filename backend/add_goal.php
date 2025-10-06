<?php
header('Content-Type: application/json');
include 'db.php';

$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$target = isset($_POST['target']) ? $_POST['target'] : '';

if ($title === '' || $target === '') {
    echo json_encode(['status' => 'error', 'message' => 'Missing fields.']);
    exit;
}
if (!is_numeric($target) || (float)$target <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Target must be a positive number.']);
    exit;
}

$target = (float)$target;
$title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');

$id = get_next_id_for('goals');
$goal = [
    'id' => $id,
    'title' => $title,
    'target' => $target,
    'allocated' => 0
];

$goals = get_collection('goals');
$goals[] = $goal;
if (set_collection('goals', $goals)) {
    echo json_encode(['status' => 'success', 'goal' => $goal]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to save goal.']);
}

?>