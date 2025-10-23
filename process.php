<?php
header('Content-Type: application/json');

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

$snackName = $input['snackName'] ?? '';
$price = $input['price'] ?? 0;
$cash = $input['cash'] ?? 0;
$quantity = $input['quantity'] ?? 0;

// Validate input
if (empty($cash) || empty($quantity)) {
    echo json_encode([
        "success" => false,
        "message" => "Please enter both cash and quantity."
    ]);
    exit;
}

$total = $price * $quantity;

if ($cash < $total) {
    echo json_encode([
        "success" => false,
        "message" => "Insufficient cash. You need ₱" . number_format($total, 2)
    ]);
    exit;
}

// Success
$change = $cash - $total;
echo json_encode([
    "success" => true,
    "message" => "Transaction successful! You bought {$quantity} {$snackName}(s). Your change is ₱" . number_format($change, 2)
]);
?>
