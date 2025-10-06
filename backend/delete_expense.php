<?php
// Ensure we always return JSON (set header before any other output)
header('Content-Type: application/json');
include 'db.php';

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid id provided.']);
    exit;
}

$expenses = get_collection('expenses');
$found = false;
foreach ($expenses as $idx => $item) {
    if (isset($item['id']) && (int)$item['id'] === $id) {
        $found = true;
        array_splice($expenses, $idx, 1);
        break;
    }
}

if (!$found) {
    echo json_encode(['status' => 'error', 'message' => 'No expense found with that id.']);
    exit;
}

if (set_collection('expenses', $expenses)) {
    echo json_encode(['status' => 'success', 'message' => 'Expense deleted successfully!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to write to database.']);
}

?>