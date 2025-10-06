<?php
header('Content-Type: application/json');
include 'db.php';

$budgets = get_collection('budgets');
$expenses = get_collection('expenses');

// compute spent per category
$spent = [];
foreach ($expenses as $e) {
    $cat = isset($e['category']) ? $e['category'] : 'Uncategorized';
    if (!isset($spent[$cat])) $spent[$cat] = 0;
    $spent[$cat] += isset($e['amount']) ? (float)$e['amount'] : 0;
}

// attach progress info to budgets
foreach ($budgets as &$b) {
    $cat = $b['category'];
    $b['spent'] = isset($spent[$cat]) ? $spent[$cat] : 0;
    $b['progress'] = $b['amount'] > 0 ? min(100, ($b['spent'] / $b['amount']) * 100) : 0;
}

echo json_encode($budgets);

?>