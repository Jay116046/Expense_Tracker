<?php
header('Content-Type: application/json');
include 'db.php';

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$amount = isset($_POST['amount']) ? $_POST['amount'] : '';

if ($id <= 0 || $amount === '') {
    echo json_encode(['status' => 'error', 'message' => 'Missing or invalid fields.']);
    exit;
}
if (!is_numeric($amount) || (float)$amount <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Amount must be a positive number.']);
    exit;
}

$amount = (float)$amount;

$goals = get_collection('goals');
$found = false;
foreach ($goals as $idx => $g) {
    if (isset($g['id']) && (int)$g['id'] === $id) {
        $found = true;
        $goals[$idx]['allocated'] = isset($g['allocated']) ? ((float)$g['allocated'] + $amount) : $amount;
        $goal = $goals[$idx];
        break;
    }
}

if (!$found) {
    echo json_encode(['status' => 'error', 'message' => 'Goal not found.']);
    exit;
}

if (set_collection('goals', $goals)) {
    $goal['progress'] = $goal['target'] > 0 ? min(100, ($goal['allocated'] / $goal['target']) * 100) : 0;
    echo json_encode(['status' => 'success', 'goal' => $goal]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to save goal.']);
}

?>