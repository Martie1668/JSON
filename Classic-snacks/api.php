<?php
header("Content-Type: application/json");

// Get raw POST data
$input = json_decode(file_get_contents("php://input"), true);

$snack = $input["snack"] ?? null;
$price = $input["price"] ?? null;
$cash = $input["cash"] ?? null;
$quantity = $input["quantity"] ?? null;

// Validate input
if (empty($snack) || empty($price) || empty($cash) || empty($quantity)) {
    echo json_encode(["success" => false, "message" => "All fields are required."]);
    exit;
}

if (!is_numeric($cash) || !is_numeric($quantity) || $cash <= 0 || $quantity <= 0) {
    echo json_encode(["success" => false, "message" => "Invalid input values."]);
    exit;
}

// Calculate total
$total = $price * $quantity;

if ($cash < $total) {
    echo json_encode([
        "success" => false,
        "message" => "Insufficient cash.",
        "needed" => $total - $cash
    ]);
} else {
    $change = $cash - $total;
    echo json_encode([
        "success" => true,
        "snack" => $snack,
        "quantity" => $quantity,
        "total" => $total,
        "cash" => $cash,
        "change" => $change,
        "message" => "Transaction successful!"
    ]);
}
?>
