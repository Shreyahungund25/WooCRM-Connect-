```php
<?php
require 'config/database.php';

$pageTitle = 'Dashboard';

// Dashboard statistics
$customers = (int)$pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();

$orders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

$revenue = (float)$pdo->query(
    "SELECT COALESCE(SUM(total),0)
     FROM orders
     WHERE status NOT IN ('cancelled','refunded','failed')"
)->fetchColumn();

$communications = (int)$pdo->query(
    "SELECT COUNT(*) FROM communication_logs"
)->fetchColumn();

// Recent orders
$recent = $pdo->query(
    "SELECT o.*, c.name AS customer_name
     FROM orders o
     LEFT JOIN customers c ON c.id = o.customer_id
     ORDER BY o.created_at DESC
     LIMIT 6"
)->fetchAll();

// Recent customer activity
$activities = $pdo->query(
    "SELECT l.*, c.name AS customer_name
     FROM communication_logs l
     LEFT JOIN customers c ON c.id = l.customer_id
     ORDER BY l.created_at DESC
     LIMIT 5"
)->fetchAll();

require 'includes/header.php';
?>

<!-- Welcome Section -->

<section class="welcome">

    <div>
        <p class="eyebrow light">CUSTOMER RELATIONSHIP MANAGEMENT</p>

        <h2>
            Good work starts with<br>
            connected customer data.
        </h2>

        <p>
            Manage customers, follow orders and keep your store information in sync.
        </p>
    </div>

    <div style="display:flex; gap:12px; flex-wrap:wrap;">

        <a class="btn btn-light" href="store.php">
            View Online Store →
        </a>

        <a class="btn btn-light" href="settings.php">
            Integration Setup →
        </a>

    </div>

</section>


<!-- Dashboard Statistics -->

<div class="stats">

    <article class="stat-card">
        <div class="stat-icon purple">♙</div>
        <p>Total Customers</p>
        <strong><?= $customers ?></strong>
        <small>Customer records in CRM</small>
    </article>

    <article class="stat-card">
        <div class="stat-icon blue">▤</div>
        <p>Total Orders</p>
        <strong><?= $orders ?></strong>
        <small>Orders stored in CRM</small>
    </article>

    <article class="stat-card">
        <div class="stat-icon green">₹</div>
        <p>Order Revenue</p>
        <strong>₹<?= number_format($revenue, 2) ?></strong>
        <small>Excludes cancelled, refunded and failed</small>
    </article>

    <article class="stat-card">
        <div class="stat-icon orange">✉</div>
        <p>Total Communications</p>
        <strong><?= $communications ?></strong>
        <small>Customer interactions recorded</small>
    </article>

</div>


<!-- Quick Access Section -->

<section class="stats">

    <article class="stat-card">
        <div class="stat-icon purple">♙</div>
        <h3>Customer Management</h3>
        <p>Manage customer records and contact details.</p>
        <a href="customers.php" class="text-link">Manage Customers →</a>
    </article>

    <article class="stat-card">
        <div class="stat-icon blue">▤</div>
        <h3>Order Management</h3>
        <p>Track orders and manage local CRM statuses.</p>
        <a href="orders.php" class="text-link">View Orders →</a>
    </article>

    <article class="stat-card">
        <div class="stat-icon orange">✉</div>
        <h3>Communication</h3>
        <p>Maintain customer interaction history.</p>
        <a href="communications.php" class="text-link">View Communications →</a>
    </article>

    <article class="stat-card">
        <div class="stat-icon green">🛍</div>
        <h3>Online Store</h3>
        <p>Browse your WooCommerce product catalogue.</p>
        <a href="store.php" class="text-link">Visit Store →</a>
    </article>

</section>


<!-- Recent Orders -->

<section class="panel">

    <div class="panel-head">
        <div>
            <h3>Recent Orders</h3>
            <p>Latest orders recorded in your CRM</p>
        </div>

        <a class="text-link" href="orders.php">View all →</a>
    </div>

    <?