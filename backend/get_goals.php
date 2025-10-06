<?php
header('Content-Type: application/json');
include 'db.php';

$goals = get_collection('goals');
foreach ($goals as &$g) {
    $g['progress'] = $g['target'] > 0 ? min(100, ($g['allocated'] / $g['target']) * 100) : 0;
}

echo json_encode($goals);

?>