<?php
include '../config/db.php';

$json_data = file_get_contents("php://input");
$data = json_decode($json_data, true);

if (!$data || empty($data['cart_items']) || !is_array($data['cart_items'])) {
    echo json_encode(["status" => "error", "message" => "No cart items received."]);
    exit();
}

$customer_name = $data['customer_name'];
$table_number = $data['table_number'];
$cart_items = $data['cart_items'];

// Collect all item IDs from the cart
$item_ids = [];
$qty_map = [];   // id => quantity
foreach ($cart_items as $item) {
    if (!isset($item['id']) || !isset($item['qty']) || $item['qty'] < 1) {
        echo json_encode(["status" => "error", "message" => "Invalid cart item format."]);
        exit();
    }
    $id = intval($item['id']);
    $item_ids[] = $id;
    $qty_map[$id] = intval($item['qty']);
}

// Query real prices and names from the database
$placeholders = implode(',', array_fill(0, count($item_ids), '?'));
$types = str_repeat('i', count($item_ids));
$stmt = $conn->prepare("SELECT item_id, name, price FROM menu_items WHERE item_id IN ($placeholders)");
$stmt->bind_param($types, ...$item_ids);
$stmt->execute();
$result = $stmt->get_result();

// Build order details and calculate total from DB prices
$total_amount = 0;
$details_array = [];
$found_ids = [];

while ($row = $result->fetch_assoc()) {
    $id = $row['item_id'];
    $found_ids[] = $id;
    $qty = $qty_map[$id];
    $total_amount += $row['price'] * $qty;
    $details_array[] = $qty . "x " . $row['name'];
}
$stmt->close();

// Make sure every item in the cart actually exists in the DB
if (count($found_ids) !== count($item_ids)) {
    echo json_encode(["status" => "error", "message" => "One or more menu items no longer exist."]);
    exit();
}

$order_details = implode(", ", $details_array);

// Save the order with the server-calculated total
$stmt = $conn->prepare("INSERT INTO orders (customer_name, table_number, order_details, total_amount, order_status) VALUES (?, ?, ?, ?, 'Pending')");
$stmt->bind_param("sisd", $customer_name, $table_number, $order_details, $total_amount);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "order_id" => $conn->insert_id, "total" => number_format($total_amount, 2)]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
$stmt->close();
?>