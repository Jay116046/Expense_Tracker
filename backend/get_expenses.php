<?php
// Ensure we always return JSON (set header before any other output)
header('Content-Type: application/json');
include 'db.php';

$expenses = get_collection('expenses');
// sort by expense_date desc if present
usort($expenses, function($a, $b) {
    $ta = isset($a['expense_date']) ? strtotime($a['expense_date']) : 0;
    $tb = isset($b['expense_date']) ? strtotime($b['expense_date']) : 0;
    return $tb <=> $ta;
});

echo json_encode($expenses);

?>