<?php
header('Content-Type: application/json');
include 'db.php';

$category = isset($_POST['category']) ? trim($_POST['category']) : '';
$amount = isset($_POST['amount']) ? $_POST['amount'] : '';

if ($category === '' || $amount === '') {
    echo json_encode(['status' => 'error', 'message' => 'Missing fields.']);
    exit;
}
if (!is_numeric($amount) || (float)$amount <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Amount must be a positive number.']);
    exit;
}

$amount = (float)$amount;
$category = htmlspecialchars($category, ENT_QUOTES, 'UTF-8');

$id = get_next_id_for('budgets');
$budget = [
    'id' => $id,
    'category' => $category,
    'amount' => $amount
];

$budgets = get_collection('budgets');
$budgets[] = $budget;
if (set_collection('budgets', $budgets)) {
    echo json_encode(['status' => 'success', 'budget' => $budget]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to save budget.']);
}

?>