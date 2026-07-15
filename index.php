<?php
include 'config/db.php';
$sql = "SELECT * FROM menu_items";
$result = $conn->query($sql);
$items = [];
$categories = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
        $cat = $row['category'] ?? 'Other';
        if (!in_array($cat, $categories)) {
            $categories[] = $cat;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sip & Bite — Fresh Brews & Bites</title>
    <meta name="description" content="Explore our handcrafted menu of fresh brews and delicious bites. Order directly from your table.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ═══════════════════════════════════════
           1. RESET & VARIABLES
           ═══════════════════════════════════════ */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg: #F9F5F0;
            --surface: #FFFFFF;
            --surface-warm: #FFFBF5;
            --primary: #5C3D2E;
            --primary-dark: #3E2518;
            --accent: #C8956C;
            --accent-light: #F0DCC8;
            --accent-glow: rgba(200, 149, 108, 0.2);
            --text: #1A1410;
            --text-secondary: #6B5D52;
            --text-muted: #A89888;
            --border: #E8E0D8;
            --border-light: #F0EBE5;
            --danger: #C0392B;
            --danger-bg: #FDF0EE;
            --success: #2E7D4F;
            --success-bg: #E8F5ED;
            --shadow-sm: 0 1px 3px rgba(44, 24, 16, 0.05);
            --shadow-md: 0 4px 16px rgba(44, 24, 16, 0.07);
            --shadow-lg: 0 8px 30px rgba(44, 24, 16, 0.10);
            --shadow-xl: 0 20px 60px rgba(44, 24, 16, 0.14);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --ease: cubic-bezier(0.4, 0, 0.2, 1);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* ═══════════════════════════════════════
           2. NAVIGATION
           ═══════════════════════════════════════ */
        .navbar {
            position: sticky; top: 0; z-index: 100;
            background: rgba(249, 245, 240, 0.85);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-light);
            padding: 0 40px;
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .nav-brand {
            font-family: 'DM Serif Display', serif;
            font-size: 24px; color: var(--primary);
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
        }
        .nav-brand .brand-icon { font-size: 28px; }

        .nav-cart-btn {
            display: none; /* shown on mobile */
            position: relative;
            background: var(--surface); border: 1px solid var(--border);
            padding: 10px 16px; border-radius: var(--radius-md);
            cursor: pointer; font-size: 18px;
            transition: all 0.25s var(--ease);
        }
        .nav-cart-btn:hover { border-color: var(--accent); }
        .cart-badge {
            position: absolute; top: -6px; right: -6px;
            background: var(--accent); color: white;
            font-size: 11px; font-weight: 700;
            width: 20px; height: 20px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Inter', sans-serif;
            transition: transform 0.3s var(--ease);
        }
        .cart-badge.bump { animation: badgeBump 0.4s var(--ease); }

        /* ═══════════════════════════════════════
           3. MAIN LAYOUT
           ═══════════════════════════════════════ */
        .main-layout {
            display: flex;
            min-height: calc(100vh - 64px);
        }

        /* ═══════════════════════════════════════
           4. MENU SECTION
           ═══════════════════════════════════════ */
        .menu-section {
            flex: 1;
            padding: 40px;
            max-width: 100%;
            overflow-y: auto;
        }

        /* Hero / Welcome */
        .menu-hero {
            margin-bottom: 36px;
            padding-bottom: 32px;
            border-bottom: 1px solid var(--border-light);
        }
        .menu-hero h1 {
            font-family: 'DM Serif Display', serif;
            font-size: 42px; font-weight: 400;
            color: var(--primary-dark);
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }
        .menu-hero p {
            font-size: 16px; color: var(--text-secondary);
            max-width: 480px;
        }

        /* Category Filters */
        .category-filters {
            display: flex; gap: 8px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }
        .filter-tab {
            padding: 8px 20px;
            border-radius: var(--radius-xl);
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text-secondary);
            font-size: 14px; font-weight: 500;
            cursor: pointer;
            transition: all 0.25s var(--ease);
            font-family: 'Inter', sans-serif;
        }
        .filter-tab:hover {
            border-color: var(--accent);
            color: var(--primary);
        }
        .filter-tab.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }

        /* ═══════════════════════════════════════
           5. MENU CARDS
           ═══════════════════════════════════════ */
        .menu-card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            overflow: hidden;
            border: 1px solid var(--border-light);
            box-shadow: var(--shadow-sm);
            display: flex; flex-direction: column;
            transition: all 0.35s var(--ease);
            opacity: 0;
            animation: cardIn 0.5s var(--ease) forwards;
        }
        .menu-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
            border-color: var(--border);
        }
        .menu-card.hidden {
            display: none;
        }

        /* Card Image */
        .card-img-wrap {
            position: relative;
            width: 100%; height: 200px;
            overflow: hidden;
            background: linear-gradient(135deg, var(--accent-light), var(--bg));
        }
        .card-img-wrap img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.5s var(--ease);
        }
        .menu-card:hover .card-img-wrap img { transform: scale(1.05); }

        .img-placeholder {
            position: absolute; inset: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 48px; opacity: 0.5;
            background: linear-gradient(135deg, var(--accent-light), #F5E6D3);
        }
        .card-category-badge {
            position: absolute; top: 12px; left: 12px;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(8px);
            padding: 4px 12px; border-radius: var(--radius-xl);
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px;
            color: var(--primary);
        }

        /* Card Body */
        .card-body {
            padding: 20px;
            display: flex; flex-direction: column;
            flex-grow: 1;
        }
        .card-body h3 {
            font-size: 18px; font-weight: 600;
            margin-bottom: 6px; color: var(--text);
        }
        .card-body .card-desc {
            font-size: 13px; color: var(--text-muted);
            line-height: 1.6; flex-grow: 1;
            margin-bottom: 16px;
            display: -webkit-box; -webkit-line-clamp: 2;
            -webkit-box-orient: vertical; overflow: hidden;
        }
        .card-footer {
            display: flex; justify-content: space-between; align-items: center;
        }
        .card-price {
            font-size: 20px; font-weight: 700;
            color: var(--primary);
        }
        .card-price small { font-size: 14px; font-weight: 500; }

        /* Add Button */
        .btn-add {
            display: flex; align-items: center; gap: 6px;
            padding: 10px 18px;
            border-radius: var(--radius-xl);
            border: 1.5px solid var(--primary);
            background: transparent;
            color: var(--primary);
            font-size: 13px; font-weight: 600;
            cursor: pointer;
            transition: all 0.25s var(--ease);
            font-family: 'Inter', sans-serif;
        }
        .btn-add:hover {
            background: var(--primary);
            color: white;
        }
        .btn-add.added {
            background: var(--success);
            border-color: var(--success);
            color: white;
            pointer-events: none;
        }

        /* ═══════════════════════════════════════
           6. CART SIDEBAR
           ═══════════════════════════════════════ */
        .cart-section {
            width: 380px; min-width: 380px;
            background: var(--surface);
            border-left: 1px solid var(--border-light);
            height: calc(100vh - 64px);
            position: sticky; top: 64px;
            display: flex; flex-direction: column;
            box-shadow: -4px 0 20px rgba(44, 24, 16, 0.03);
        }
        .cart-header {
            padding: 28px 28px 0 28px;
        }
        .cart-header h2 {
            font-family: 'DM Serif Display', serif;
            font-size: 22px; font-weight: 400;
            color: var(--primary-dark);
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 20px;
        }
        .cart-count {
            font-family: 'Inter', sans-serif;
            font-size: 12px; font-weight: 600;
            background: var(--accent-light);
            color: var(--primary);
            padding: 2px 10px; border-radius: var(--radius-xl);
        }

        /* Cart Items */
        .cart-items {
            flex-grow: 1;
            overflow-y: auto;
            padding: 0 28px;
        }
        .cart-empty {
            text-align: center; padding: 40px 20px;
            color: var(--text-muted);
        }
        .cart-empty .empty-icon { font-size: 48px; margin-bottom: 12px; opacity: 0.4; }
        .cart-empty p { font-size: 14px; }

        .cart-item {
            display: flex; align-items: center; gap: 14px;
            padding: 16px 0;
            border-bottom: 1px solid var(--border-light);
            animation: slideIn 0.3s var(--ease);
        }
        .cart-item:last-child { border-bottom: none; }
        .cart-item-info { flex: 1; min-width: 0; }
        .cart-item-name {
            font-size: 14px; font-weight: 600;
            color: var(--text);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            display: block; margin-bottom: 2px;
        }
        .cart-item-unit {
            font-size: 12px; color: var(--text-muted);
        }
        .cart-item-right {
            display: flex; flex-direction: column; align-items: flex-end; gap: 8px;
        }
        .cart-item-total {
            font-size: 14px; font-weight: 600; color: var(--primary);
        }

        /* Quantity Controls */
        .qty-controls {
            display: flex; align-items: center; gap: 0;
            border: 1px solid var(--border); border-radius: var(--radius-sm);
            overflow: hidden;
        }
        .qty-btn {
            width: 30px; height: 28px;
            display: flex; align-items: center; justify-content: center;
            background: var(--surface);
            border: none; cursor: pointer;
            font-size: 14px; font-weight: 600;
            color: var(--text-secondary);
            transition: all 0.2s var(--ease);
            font-family: 'Inter', sans-serif;
        }
        .qty-btn:hover { background: var(--bg); color: var(--primary); }
        .qty-btn.qty-minus:hover { color: var(--danger); }
        .qty-value {
            width: 32px; text-align: center;
            font-size: 13px; font-weight: 600;
            border-left: 1px solid var(--border);
            border-right: 1px solid var(--border);
            padding: 4px 0;
        }

        /* Cart Footer */
        .cart-footer {
            padding: 20px 28px 28px 28px;
            border-top: 1px solid var(--border);
            background: var(--surface-warm);
        }
        .cart-subtotal {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px;
        }
        .cart-subtotal span:first-child {
            font-size: 14px; color: var(--text-secondary);
        }
        .cart-subtotal .total-amount {
            font-size: 24px; font-weight: 700;
            color: var(--primary-dark);
        }
        .btn-checkout {
            width: 100%; padding: 16px;
            background: var(--primary);
            color: white; border: none;
            border-radius: var(--radius-md);
            font-size: 15px; font-weight: 600;
            cursor: pointer;
            transition: all 0.3s var(--ease);
            font-family: 'Inter', sans-serif;
            position: relative; overflow: hidden;
        }
        .btn-checkout:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: var(--shadow-md); }
        .btn-checkout:active { transform: translateY(0); }
        .btn-checkout:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

        /* ═══════════════════════════════════════
           7. CHECKOUT MODAL
           ═══════════════════════════════════════ */
        .modal-overlay {
            display: none;
            position: fixed; inset: 0; z-index: 1000;
            background: rgba(26, 20, 16, 0.5);
            backdrop-filter: blur(6px);
            align-items: center; justify-content: center;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.3s var(--ease);
        }
        .modal-overlay.open {
            display: flex;
            opacity: 1;
        }
        .modal-card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            width: 100%; max-width: 440px;
            max-height: 90vh; overflow-y: auto;
            transform: translateY(20px) scale(0.97);
            transition: transform 0.35s var(--ease);
            position: relative;
        }
        .modal-overlay.open .modal-card {
            transform: translateY(0) scale(1);
        }
        .modal-close {
            position: absolute; top: 16px; right: 16px;
            width: 36px; height: 36px;
            border-radius: 50%; border: none;
            background: var(--bg); color: var(--text-muted);
            font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s var(--ease);
        }
        .modal-close:hover { background: var(--border); color: var(--text); }

        .modal-header {
            padding: 32px 32px 0 32px;
        }
        .modal-header h3 {
            font-family: 'DM Serif Display', serif;
            font-size: 24px; font-weight: 400;
            color: var(--primary-dark);
            margin-bottom: 4px;
        }
        .modal-header p { font-size: 13px; color: var(--text-muted); }

        .modal-body { padding: 24px 32px; }

        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block; font-size: 13px; font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 6px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .form-input {
            width: 100%; padding: 14px 16px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 15px; font-family: 'Inter', sans-serif;
            color: var(--text); background: var(--surface);
            outline: none;
            transition: all 0.25s var(--ease);
        }
        .form-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }
        .form-input::placeholder { color: var(--text-muted); }

        .modal-summary {
            background: var(--bg);
            border-radius: var(--radius-sm);
            padding: 16px; margin-bottom: 20px;
        }
        .modal-summary-title {
            font-size: 12px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px;
            color: var(--text-muted); margin-bottom: 10px;
        }
        .modal-item {
            display: flex; justify-content: space-between;
            font-size: 13px; padding: 4px 0;
            color: var(--text-secondary);
        }
        .modal-item span:last-child { font-weight: 600; color: var(--text); }
        .modal-divider {
            height: 1px; background: var(--border); margin: 10px 0;
        }
        .modal-total-row {
            display: flex; justify-content: space-between;
            font-size: 16px; font-weight: 700;
            color: var(--primary-dark); padding-top: 4px;
        }

        .modal-footer { padding: 0 32px 32px 32px; }
        .btn-place-order {
            width: 100%; padding: 16px;
            background: var(--primary); color: white; border: none;
            border-radius: var(--radius-md);
            font-size: 15px; font-weight: 600;
            cursor: pointer; font-family: 'Inter', sans-serif;
            transition: all 0.3s var(--ease);
        }
        .btn-place-order:hover { background: var(--primary-dark); }
        .btn-place-order:disabled { opacity: 0.5; cursor: not-allowed; }

        /* Success State */
        .modal-success {
            text-align: center; padding: 48px 32px;
            display: none;
        }
        .modal-success.show { display: block; }
        .success-checkmark {
            width: 72px; height: 72px;
            border-radius: 50%;
            background: var(--success-bg);
            color: var(--success);
            display: flex; align-items: center; justify-content: center;
            font-size: 32px; margin: 0 auto 20px;
            animation: popIn 0.5s var(--ease);
        }
        .modal-success h3 {
            font-family: 'DM Serif Display', serif;
            font-size: 24px; color: var(--primary-dark);
            margin-bottom: 8px;
        }
        .modal-success .order-info {
            font-size: 14px; color: var(--text-secondary);
            margin-bottom: 4px;
        }
        .modal-success .order-total-confirmed {
            font-size: 20px; font-weight: 700;
            color: var(--primary); margin: 12px 0 24px;
        }
        .btn-done {
            padding: 14px 40px;
            background: var(--primary); color: white; border: none;
            border-radius: var(--radius-md);
            font-size: 15px; font-weight: 600;
            cursor: pointer; font-family: 'Inter', sans-serif;
            transition: all 0.3s var(--ease);
        }
        .btn-done:hover { background: var(--primary-dark); }

        /* ═══════════════════════════════════════
           8. MOBILE CART DRAWER
           ═══════════════════════════════════════ */
        .mobile-cart-bar {
            display: none; /* shown on mobile when cart has items */
            position: fixed; bottom: 0; left: 0; right: 0;
            z-index: 90;
            background: var(--primary);
            color: white;
            padding: 16px 24px;
            cursor: pointer;
            transition: all 0.3s var(--ease);
            box-shadow: 0 -4px 20px rgba(44, 24, 16, 0.15);
        }
        .mobile-cart-bar:hover { background: var(--primary-dark); }
        .mobile-bar-content {
            display: flex; justify-content: space-between; align-items: center;
            max-width: 600px; margin: 0 auto;
        }
        .mobile-bar-left { display: flex; align-items: center; gap: 10px; }
        .mobile-bar-left .bar-count {
            background: rgba(255,255,255,0.2);
            padding: 2px 10px; border-radius: var(--radius-xl);
            font-size: 13px; font-weight: 600;
        }
        .mobile-bar-left span:last-child { font-size: 15px; font-weight: 600; }
        .mobile-bar-right { font-size: 16px; font-weight: 700; }

        .cart-drawer-overlay {
            display: none;
            position: fixed; inset: 0; z-index: 200;
            background: rgba(26, 20, 16, 0.5);
            opacity: 0;
            transition: opacity 0.3s var(--ease);
        }
        .cart-drawer-overlay.open { display: block; opacity: 1; }
        .cart-drawer {
            position: fixed; bottom: 0; left: 0; right: 0;
            z-index: 201;
            background: var(--surface);
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            max-height: 85vh;
            display: flex; flex-direction: column;
            transform: translateY(100%);
            transition: transform 0.4s var(--ease);
        }
        .cart-drawer.open { transform: translateY(0); }
        .drawer-handle {
            width: 40px; height: 4px;
            background: var(--border); border-radius: 2px;
            margin: 12px auto 0;
        }

        /* ═══════════════════════════════════════
           9. EMPTY MENU STATE
           ═══════════════════════════════════════ */
        .empty-menu {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }
        .empty-menu .empty-icon { font-size: 56px; margin-bottom: 16px; opacity: 0.4; }
        .empty-menu p { font-size: 16px; }

        /* ═══════════════════════════════════════
           10. ANIMATIONS
           ═══════════════════════════════════════ */
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-10px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes popIn {
            0%   { transform: scale(0); }
            70%  { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        @keyframes badgeBump {
            0%   { transform: scale(1); }
            50%  { transform: scale(1.4); }
            100% { transform: scale(1); }
        }

        /* ═══════════════════════════════════════
           11. RESPONSIVE
           ═══════════════════════════════════════ */
        @media (max-width: 900px) {
            .navbar { padding: 0 20px; }
            .nav-cart-btn { display: flex; }
            .menu-section { padding: 24px 20px; padding-bottom: 80px; }
            .menu-hero h1 { font-size: 32px; }
            .menu-grid { grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; }
            .cart-section { display: none; }
            .mobile-cart-bar.has-items { display: block; }
        }

        @media (max-width: 480px) {
            .menu-hero h1 { font-size: 26px; }
            .menu-grid { grid-template-columns: 1fr; }
            .filter-tab { padding: 6px 14px; font-size: 13px; }
        }

        @media (min-width: 901px) {
            .cart-drawer, .cart-drawer-overlay, .mobile-cart-bar { display: none !important; }
        }
    </style>
</head>
<body>

    <!-- ═══ NAVIGATION ═══ -->
    <nav class="navbar">
        <a href="index.php" class="nav-brand">
            <span class="brand-icon">☕</span> Sip & Bite
        </a>
        <button class="nav-cart-btn" id="nav-cart-btn" onclick="toggleMobileCart()">
            🛒 <span class="cart-badge" id="nav-badge">0</span>
        </button>
    </nav>

    <!-- ═══ MAIN LAYOUT ═══ -->
    <div class="main-layout">

        <!-- MENU SECTION -->
        <main class="menu-section">
            <div class="menu-hero">
                <h1>Fresh Brews & Bites</h1>
                <p>Handcrafted with care — pick your favourites and we'll bring them to your table.</p>
            </div>

            <!-- Category Filters -->
            <div class="category-filters">
                <button class="filter-tab active" onclick="filterMenu('all')">All</button>
                <?php foreach ($categories as $cat): ?>
                    <button class="filter-tab" onclick="filterMenu('<?php echo htmlspecialchars($cat); ?>')">
                        <?php echo htmlspecialchars($cat); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Menu Grid -->
            <div class="menu-grid" id="menu-grid">
                <?php if (count($items) > 0): ?>
                    <?php foreach ($items as $index => $row):
                        $id = $row['item_id'];
                        $name = htmlspecialchars($row['name']);
                        $desc = htmlspecialchars($row['description']);
                        $price = $row['price'];
                        $cat = htmlspecialchars($row['category'] ?? 'Other');
                        $img = !empty($row['image_url']) ? htmlspecialchars($row['image_url']) : '';
                    ?>
                    <div class="menu-card" data-category="<?php echo $cat; ?>" style="animation-delay: <?php echo $index * 0.06; ?>s">
                        <div class="card-img-wrap">
                            <?php if ($img): ?>
                                <img src="<?php echo $img; ?>" alt="<?php echo $name; ?>" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="img-placeholder" style="display:none;">🍽️</div>
                            <?php else: ?>
                                <div class="img-placeholder">🍽️</div>
                            <?php endif; ?>
                            <span class="card-category-badge"><?php echo $cat; ?></span>
                        </div>
                        <div class="card-body">
                            <h3><?php echo $name; ?></h3>
                            <p class="card-desc"><?php echo $desc; ?></p>
                            <div class="card-footer">
                                <span class="card-price"><small>₹</small><?php echo number_format($price, 2); ?></span>
                                <button class="btn-add" data-id="<?php echo $id; ?>" data-name="<?php echo $name; ?>" data-price="<?php echo $price; ?>" onclick="handleAdd(this)">
                                    <span>＋</span> Add
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-menu">
                        <div class="empty-icon">📋</div>
                        <p>Our menu is being updated — check back shortly!</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>

        <!-- CART SIDEBAR (desktop) -->
        <aside class="cart-section" id="cart-sidebar">
            <div class="cart-header">
                <h2>Your Order <span class="cart-count" id="cart-count-label">0 items</span></h2>
            </div>
            <div class="cart-items" id="cart-items"></div>
            <div class="cart-footer">
                <div class="cart-subtotal">
                    <span>Subtotal</span>
                    <span class="total-amount">₹<span id="total-price">0.00</span></span>
                </div>
                <button class="btn-checkout" id="btn-checkout" onclick="openCheckout()" disabled>
                    Proceed to Checkout
                </button>
            </div>
        </aside>
    </div>

    <!-- ═══ MOBILE CART BAR ═══ -->
    <div class="mobile-cart-bar" id="mobile-cart-bar" onclick="toggleMobileCart()">
        <div class="mobile-bar-content">
            <div class="mobile-bar-left">
                <span class="bar-count" id="mobile-bar-count">0</span>
                <span>View Order</span>
            </div>
            <div class="mobile-bar-right" id="mobile-bar-total">₹0.00</div>
        </div>
    </div>

    <!-- ═══ MOBILE CART DRAWER ═══ -->
    <div class="cart-drawer-overlay" id="cart-drawer-overlay" onclick="toggleMobileCart()"></div>
    <div class="cart-drawer" id="cart-drawer">
        <div class="drawer-handle"></div>
        <div class="cart-header">
            <h2>Your Order <span class="cart-count" id="drawer-count-label">0 items</span></h2>
        </div>
        <div class="cart-items" id="drawer-cart-items"></div>
        <div class="cart-footer">
            <div class="cart-subtotal">
                <span>Subtotal</span>
                <span class="total-amount">₹<span id="drawer-total-price">0.00</span></span>
            </div>
            <button class="btn-checkout" id="drawer-btn-checkout" onclick="openCheckout()" disabled>
                Proceed to Checkout
            </button>
        </div>
    </div>

    <!-- ═══ CHECKOUT MODAL ═══ -->
    <div class="modal-overlay" id="checkout-modal">
        <div class="modal-card">
            <button class="modal-close" onclick="closeCheckout()">✕</button>

            <!-- Form State -->
            <div id="checkout-form-state">
                <div class="modal-header">
                    <h3>Complete Your Order</h3>
                    <p>Fill in the details and we'll bring it right over.</p>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="customer-name">Your Name</label>
                        <input type="text" id="customer-name" class="form-input" placeholder="e.g. Rahul" required>
                    </div>
                    <div class="form-group">
                        <label for="table-number">Table Number</label>
                        <input type="number" id="table-number" class="form-input" placeholder="e.g. 5" min="1" required>
                    </div>
                    <div class="modal-summary" id="modal-summary"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn-place-order" id="btn-place-order" onclick="placeOrder()">Place Order</button>
                </div>
            </div>

            <!-- Success State -->
            <div class="modal-success" id="checkout-success">
                <div class="success-checkmark">✓</div>
                <h3>Order Placed!</h3>
                <p class="order-info">Your Order ID is <strong>#<span id="success-order-id"></span></strong></p>
                <div class="order-total-confirmed">₹<span id="success-total"></span></div>
                <button class="btn-done" onclick="closeCheckout()">Done</button>
            </div>
        </div>
    </div>

    <!-- ═══ JAVASCRIPT ═══ -->
    <script>
        // ── State ──
        let cart = JSON.parse(localStorage.getItem('cafe_cart')) || [];
        let mobileCartOpen = false;

        // ── Add to Cart ──
        function handleAdd(btn) {
            const id = parseInt(btn.dataset.id);
            const name = btn.dataset.name;
            const price = parseFloat(btn.dataset.price);
            addToCart(id, name, price);

            // Button feedback
            btn.classList.add('added');
            btn.innerHTML = '<span>✓</span> Added';
            setTimeout(() => {
                btn.classList.remove('added');
                btn.innerHTML = '<span>＋</span> Add';
            }, 1200);

            // Badge bump
            const badge = document.getElementById('nav-badge');
            badge.classList.remove('bump');
            void badge.offsetWidth; // reflow trigger
            badge.classList.add('bump');
        }

        function addToCart(id, name, price) {
            const existing = cart.find(item => item.id === id);
            if (existing) existing.qty += 1;
            else cart.push({ id, name, price, qty: 1 });
            saveAndRender();
        }

        function updateQty(id, delta) {
            const item = cart.find(i => i.id === id);
            if (!item) return;
            item.qty += delta;
            if (item.qty <= 0) cart = cart.filter(i => i.id !== id);
            saveAndRender();
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            saveAndRender();
        }

        function saveAndRender() {
            localStorage.setItem('cafe_cart', JSON.stringify(cart));
            updateCartUI();
        }

        // ── Render Cart ──
        function renderCartHTML() {
            let total = 0;
            const totalItems = cart.reduce((sum, i) => sum + i.qty, 0);

            if (cart.length === 0) {
                return {
                    html: `<div class="cart-empty">
                              <div class="empty-icon">🛒</div>
                              <p>Your order is empty.<br>Add items from the menu!</p>
                           </div>`,
                    total: 0,
                    totalItems: 0
                };
            }

            let html = '';
            cart.forEach(item => {
                const itemTotal = item.price * item.qty;
                total += itemTotal;
                html += `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <span class="cart-item-name">${item.name}</span>
                            <span class="cart-item-unit">₹${item.price.toFixed(2)} each</span>
                        </div>
                        <div class="cart-item-right">
                            <span class="cart-item-total">₹${itemTotal.toFixed(2)}</span>
                            <div class="qty-controls">
                                <button class="qty-btn qty-minus" onclick="updateQty(${item.id}, -1)">−</button>
                                <span class="qty-value">${item.qty}</span>
                                <button class="qty-btn qty-plus" onclick="updateQty(${item.id}, 1)">＋</button>
                            </div>
                        </div>
                    </div>`;
            });

            return { html, total, totalItems };
        }

        function updateCartUI() {
            const { html, total, totalItems } = renderCartHTML();

            // Desktop sidebar
            document.getElementById('cart-items').innerHTML = html;
            document.getElementById('total-price').innerText = total.toFixed(2);
            document.getElementById('cart-count-label').innerText = totalItems + (totalItems === 1 ? ' item' : ' items');
            document.getElementById('btn-checkout').disabled = cart.length === 0;

            // Mobile drawer
            document.getElementById('drawer-cart-items').innerHTML = html;
            document.getElementById('drawer-total-price').innerText = total.toFixed(2);
            document.getElementById('drawer-count-label').innerText = totalItems + (totalItems === 1 ? ' item' : ' items');
            document.getElementById('drawer-btn-checkout').disabled = cart.length === 0;

            // Mobile bottom bar
            const bar = document.getElementById('mobile-cart-bar');
            if (totalItems > 0) bar.classList.add('has-items');
            else bar.classList.remove('has-items');
            document.getElementById('mobile-bar-count').innerText = totalItems;
            document.getElementById('mobile-bar-total').innerText = '₹' + total.toFixed(2);

            // Nav badge
            document.getElementById('nav-badge').innerText = totalItems;
        }

        // ── Mobile Cart Drawer ──
        function toggleMobileCart() {
            mobileCartOpen = !mobileCartOpen;
            document.getElementById('cart-drawer').classList.toggle('open', mobileCartOpen);
            document.getElementById('cart-drawer-overlay').classList.toggle('open', mobileCartOpen);
            document.body.style.overflow = mobileCartOpen ? 'hidden' : '';
        }

        // ── Category Filter ──
        function filterMenu(category) {
            document.querySelectorAll('.filter-tab').forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');

            document.querySelectorAll('.menu-card').forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        // ── Checkout Modal ──
        function openCheckout() {
            if (cart.length === 0) return;

            // Close mobile drawer if open
            if (mobileCartOpen) toggleMobileCart();

            // Build summary
            let summaryHTML = '<div class="modal-summary-title">Order Summary</div>';
            let total = 0;
            cart.forEach(item => {
                const t = item.price * item.qty;
                total += t;
                summaryHTML += `<div class="modal-item"><span>${item.qty}× ${item.name}</span><span>₹${t.toFixed(2)}</span></div>`;
            });
            summaryHTML += '<div class="modal-divider"></div>';
            summaryHTML += `<div class="modal-total-row"><span>Total</span><span>₹${total.toFixed(2)}</span></div>`;
            document.getElementById('modal-summary').innerHTML = summaryHTML;

            // Show form, hide success
            document.getElementById('checkout-form-state').style.display = 'block';
            document.getElementById('checkout-success').classList.remove('show');

            // Open modal
            const modal = document.getElementById('checkout-modal');
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';

            // Focus first field
            setTimeout(() => document.getElementById('customer-name').focus(), 350);
        }

        function closeCheckout() {
            const modal = document.getElementById('checkout-modal');
            modal.classList.remove('open');
            document.body.style.overflow = '';
            // Clear inputs
            document.getElementById('customer-name').value = '';
            document.getElementById('table-number').value = '';
        }

        function placeOrder() {
            const name = document.getElementById('customer-name').value.trim();
            const table = document.getElementById('table-number').value.trim();

            if (!name) return document.getElementById('customer-name').focus();
            if (!table) return document.getElementById('table-number').focus();

            const btn = document.getElementById('btn-place-order');
            btn.disabled = true;
            btn.innerText = 'Placing Order…';

            fetch('api/checkout.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    customer_name: name,
                    table_number: table,
                    cart_items: cart
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    // Show success state
                    document.getElementById('checkout-form-state').style.display = 'none';
                    document.getElementById('success-order-id').innerText = data.order_id;
                    document.getElementById('success-total').innerText = data.total;
                    document.getElementById('checkout-success').classList.add('show');

                    cart = [];
                    saveAndRender();
                } else {
                    alert('Error: ' + data.message);
                }
                btn.disabled = false;
                btn.innerText = 'Place Order';
            })
            .catch(() => {
                alert('Network error — please try again.');
                btn.disabled = false;
                btn.innerText = 'Place Order';
            });
        }

        // Close modal on overlay click
        document.getElementById('checkout-modal').addEventListener('click', function(e) {
            if (e.target === this) closeCheckout();
        });

        // Init
        updateCartUI();
    </script>
</body>
</html>