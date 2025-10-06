<?php
// Ensure we always return JSON (set header before any other output)
header('Content-Type: application/json');
include 'db.php';

// Get data from the POST request and sanitize/validate it
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$amount = isset($_POST['amount']) ? $_POST['amount'] : '';
$category = isset($_POST['category']) ? trim($_POST['category']) : '';
$date = isset($_POST['date']) ? trim($_POST['date']) : date('c');

if ($description === '' || $amount === '' || $category === '') {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
    exit;
}

if (!is_numeric($amount)) {
    echo json_encode(['status' => 'error', 'message' => 'Amount must be a valid number.']);
    exit;
}

$amount = (float)$amount;
$description = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
$category = htmlspecialchars($category, ENT_QUOTES, 'UTF-8');

$id = get_next_id_for('expenses');
$expense = [
    'id' => $id,
    'description' => $description,
    'amount' => $amount,
    'category' => $category,
    'expense_date' => $date
];

$expenses = get_collection('expenses');
$expenses[] = $expense;
if (set_collection('expenses', $expenses)) {
    echo json_encode(['status' => 'success', 'message' => 'Expense added successfully!', 'expense' => $expense]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to write to database.']);
}

?>