<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include '../config/db.php';

// --- HANDLE ADDING A NEW ITEM ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image_url = $_POST['image_url'];

    $stmt = $conn->prepare("INSERT INTO menu_items (name, description, price, category, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $name, $description, $price, $category, $image_url);
    
    if ($stmt->execute()) {
        $message = "New item added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
    $stmt->close();
}

// --- HANDLE DELETING AN ITEM ---
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE item_id = ?");
    $stmt->bind_param("i", $id_to_delete);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit();
}

// --- HANDLE ORDER COMPLETION ---
if (isset($_GET['complete_order']) && is_numeric($_GET['complete_order'])) {
    $order_id = $_GET['complete_order'];
    $stmt = $conn->prepare("UPDATE orders SET order_status = 'Completed' WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit();
}

// Fetch data
$menu_result = $conn->query("SELECT * FROM menu_items ORDER BY item_id DESC");
$orders_result = $conn->query("SELECT * FROM orders WHERE order_status = 'Pending' ORDER BY order_id ASC");

$today = date('Y-m-d');

$daily_sales_query = $conn->query("SELECT COALESCE(SUM(total_amount), 0) AS daily_sales FROM orders WHERE order_status = 'Completed' AND DATE(order_date) = '$today'");
$daily_sales = $daily_sales_query->fetch_assoc()['daily_sales'];

$daily_deals_query = $conn->query("SELECT COUNT(*) AS daily_deals FROM orders WHERE order_status = 'Completed' AND DATE(order_date) = '$today'");
$daily_deals = $daily_deals_query->fetch_assoc()['daily_deals'];

$total_profit_query = $conn->query("SELECT COALESCE(SUM(total_amount), 0) AS total_profit FROM orders WHERE order_status = 'Completed'");
$total_profit = $total_profit_query->fetch_assoc()['total_profit'];

$pending_count = $orders_result->num_rows;

$menu_count_query = $conn->query("SELECT COUNT(*) AS cnt FROM menu_items");
$menu_count = $menu_count_query->fetch_assoc()['cnt'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Cafe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #f5f5f4;
            color: #1c1917;
            line-height: 1.5;
        }

        .wrap { max-width: 960px; margin: 0 auto; padding: 32px 20px 48px; }

        /* --- Header --- */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }
        .topbar h1 { font-size: 22px; font-weight: 700; letter-spacing: -0.3px; }
        .topbar .meta { font-size: 13px; color: #78716c; margin-top: 2px; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .signout {
            font-size: 13px; font-weight: 500; color: #78716c;
            text-decoration: none; padding: 7px 14px;
            border: 1px solid #e7e5e4; border-radius: 8px;
            transition: background 0.15s;
        }
        .signout:hover { background: #e7e5e4; }

        /* --- Stats Row --- */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 28px;
        }
        .stat-box {
            background: #fff;
            border: 1px solid #e7e5e4;
            border-radius: 12px;
            padding: 20px;
        }
        .stat-box .label {
            font-size: 11px; font-weight: 600;
            color: #a8a29e; text-transform: uppercase;
            letter-spacing: 0.5px; margin-bottom: 6px;
        }
        .stat-box .value {
            font-size: 26px; font-weight: 700; letter-spacing: -0.5px;
        }
        .stat-box .sub { font-size: 12px; color: #a8a29e; margin-top: 2px; }
        .stat-box.green .value { color: #16a34a; }
        .stat-box.blue .value { color: #2563eb; }
        .stat-box.amber .value { color: #d97706; }
        .stat-box.red .value { color: #dc2626; }

        /* --- Cards --- */
        .card {
            background: #fff;
            border: 1px solid #e7e5e4;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
        }
        .card-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 18px; padding-bottom: 14px;
            border-bottom: 1px solid #f5f5f4;
        }
        .card-header h2 { font-size: 15px; font-weight: 600; }
        .badge {
            font-size: 11px; font-weight: 600; padding: 3px 9px;
            border-radius: 20px;
        }
        .badge.orange { background: #fef3c7; color: #b45309; }
        .badge.gray { background: #f5f5f4; color: #78716c; }

        /* --- Tables --- */
        .tbl-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; min-width: 560px; }
        thead th {
            text-align: left; padding: 10px 12px;
            font-size: 11px; font-weight: 600; color: #a8a29e;
            text-transform: uppercase; letter-spacing: 0.5px;
            border-bottom: 1px solid #e7e5e4;
        }
        tbody td {
            padding: 12px; border-bottom: 1px solid #f5f5f4; color: #57534e;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #fafaf9; }

        .order-id { font-weight: 600; color: #2563eb; }
        .cust-name { font-weight: 600; color: #1c1917; }
        .tbl-num {
            display: inline-flex; align-items: center; justify-content: center;
            width: 28px; height: 28px; border-radius: 6px;
            background: #f5f5f4; font-weight: 700; font-size: 12px; color: #57534e;
        }
        .amount { font-weight: 600; color: #16a34a; }
        .items-col { color: #78716c; max-width: 220px; }
        .cat {
            display: inline-block; padding: 3px 8px;
            border-radius: 20px; font-size: 11px; font-weight: 600;
        }
        .cat.drinks { background: #dbeafe; color: #1d4ed8; }
        .cat.food { background: #fef3c7; color: #b45309; }
        .cat.dessert { background: #fce7f3; color: #be185d; }

        /* --- Buttons --- */
        .btn-done {
            display: inline-block; text-decoration: none;
            font-size: 12px; font-weight: 600;
            padding: 5px 12px; border-radius: 6px;
            background: #f0fdf4; color: #16a34a;
            border: 1px solid #bbf7d0;
            transition: background 0.15s;
        }
        .btn-done:hover { background: #dcfce7; }
        .btn-remove {
            display: inline-block; text-decoration: none;
            font-size: 12px; font-weight: 500; color: #dc2626;
            padding: 5px 10px; border-radius: 6px;
            transition: background 0.15s;
        }
        .btn-remove:hover { background: #fef2f2; }

        /* --- Form --- */
        .add-form {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .fg label {
            display: block; font-size: 11px; font-weight: 600;
            color: #a8a29e; text-transform: uppercase;
            letter-spacing: 0.5px; margin-bottom: 5px;
        }
        .fg input, .fg select, .fg textarea {
            width: 100%; padding: 10px 12px;
            border: 1px solid #e7e5e4; border-radius: 8px;
            font-size: 14px; font-family: 'Inter', sans-serif;
            color: #1c1917; background: #fafaf9;
            outline: none; transition: border-color 0.15s;
        }
        .fg input:focus, .fg select:focus, .fg textarea:focus {
            border-color: #a8a29e;
        }
        .fg textarea { resize: vertical; min-height: 60px; }
        .fg.full { grid-column: span 2; }
        .btn-add {
            grid-column: span 2; padding: 12px;
            background: #1c1917; color: #fff; border: none;
            border-radius: 8px; cursor: pointer;
            font-size: 14px; font-weight: 600;
            font-family: 'Inter', sans-serif;
            transition: background 0.15s;
        }
        .btn-add:hover { background: #44403c; }

        /* --- Message --- */
        .msg {
            background: #f0fdf4; color: #166534;
            padding: 12px 16px; border-radius: 8px;
            margin-bottom: 18px; font-size: 13px; font-weight: 500;
            border: 1px solid #bbf7d0;
        }

        /* --- Empty --- */
        .empty {
            text-align: center; padding: 36px 16px;
            color: #a8a29e; font-size: 14px;
        }

        /* --- Footer --- */
        .footer {
            text-align: center; padding: 20px 0 0;
            font-size: 12px; color: #a8a29e;
            margin-top: 8px;
        }

        /* --- Responsive --- */
        @media (max-width: 700px) {
            .stats { grid-template-columns: 1fr 1fr; }
            .add-form { grid-template-columns: 1fr; }
            .fg.full { grid-column: span 1; }
            .btn-add { grid-column: span 1; }
            .topbar { flex-direction: column; align-items: flex-start; gap: 10px; }
        }
        @media (max-width: 400px) {
            .stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="wrap">

    <div class="topbar">
        <div>
            <h1>Dashboard</h1>
            <div class="meta"><?php echo date('l, j M Y'); ?> · <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></div>
        </div>
        <div class="topbar-right">
            <a href="logout.php" class="signout">Sign Out</a>
        </div>
    </div>

    <?php if (isset($message)) echo "<div class='msg'>" . htmlspecialchars($message) . "</div>"; ?>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-box green">
            <div class="label">Daily Sales</div>
            <div class="value">₹<?php echo number_format($daily_sales, 2); ?></div>
            <div class="sub">Revenue today</div>
        </div>
        <div class="stat-box blue">
            <div class="label">Daily Deals</div>
            <div class="value"><?php echo $daily_deals; ?></div>
            <div class="sub">Completed today</div>
        </div>
        <div class="stat-box amber">
            <div class="label">Total Profit</div>
            <div class="value">₹<?php echo number_format($total_profit, 2); ?></div>
            <div class="sub">All time</div>
        </div>
        <div class="stat-box red">
            <div class="label">Pending</div>
            <div class="value"><?php echo $pending_count; ?></div>
            <div class="sub">Awaiting</div>
        </div>
    </div>

    <!-- Live Orders -->
    <div class="card">
        <div class="card-header">
            <h2>Live Orders</h2>
            <span class="badge orange"><?php echo $pending_count; ?> pending</span>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr><th>Order</th><th>Customer</th><th>Table</th><th>Items</th><th>Amount</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if($orders_result->num_rows > 0): while($order = $orders_result->fetch_assoc()): ?>
                    <tr>
                        <td><span class="order-id">#<?php echo $order['order_id']; ?></span></td>
                        <td><span class="cust-name"><?php echo htmlspecialchars($order['customer_name']); ?></span></td>
                        <td><span class="tbl-num"><?php echo htmlspecialchars($order['table_number']); ?></span></td>
                        <td><span class="items-col"><?php echo htmlspecialchars($order['order_details']); ?></span></td>
                        <td><span class="amount">₹<?php echo number_format($order['total_amount'], 2); ?></span></td>
                        <td><a href="index.php?complete_order=<?php echo $order['order_id']; ?>" class="btn-done">✓ Done</a></td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="6"><div class="empty">No pending orders right now.</div></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Item -->
    <div class="card">
        <div class="card-header">
            <h2>Add to Menu</h2>
        </div>
        <form method="POST" action="index.php" class="add-form">
            <div class="fg">
                <label>Item Name</label>
                <input type="text" name="name" placeholder="e.g. Cappuccino" required>
            </div>
            <div class="fg">
                <label>Price (₹)</label>
                <input type="number" step="0.01" name="price" placeholder="0.00" required>
            </div>
            <div class="fg">
                <label>Category</label>
                <select name="category" required>
                    <option value="Drinks">Drinks</option>
                    <option value="Food">Food</option>
                    <option value="Dessert">Dessert</option>
                </select>
            </div>
            <div class="fg">
                <label>Image URL</label>
                <input type="text" name="image_url" placeholder="Optional">
            </div>
            <div class="fg full">
                <label>Description</label>
                <textarea name="description" placeholder="Short description..." rows="2" required></textarea>
            </div>
            <button type="submit" name="add_item" class="btn-add">Add Item</button>
        </form>
    </div>

    <!-- Menu Database -->
    <div class="card">
        <div class="card-header">
            <h2>Menu Items</h2>
            <span class="badge gray"><?php echo $menu_count; ?> items</span>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while($row = $menu_result->fetch_assoc()): ?>
                    <tr>
                        <td style="color:#a8a29e;"><?php echo $row['item_id']; ?></td>
                        <td><span class="cust-name"><?php echo htmlspecialchars($row['name']); ?></span></td>
                        <td><span class="amount">₹<?php echo number_format($row['price'], 2); ?></span></td>
                        <td><span class="cat <?php echo strtolower($row['category']); ?>"><?php echo htmlspecialchars($row['category']); ?></span></td>
                        <td><a href="index.php?delete=<?php echo $row['item_id']; ?>" class="btn-remove" onclick="return confirm('Delete this item?');">Remove</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer">Cafe Admin &middot; <?php echo date('Y'); ?></div>
</div>

<script>setTimeout(() => location.reload(), 30000);</script>
</body>
</html>