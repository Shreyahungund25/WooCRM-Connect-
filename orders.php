```php
<?php
require 'config/database.php';

$pageTitle = 'Orders';

// Available order statuses
$allowed = [
    'pending',
    'processing',
    'on-hold',
    'completed',
    'cancelled',
    'refunded',
    'failed'
];

// Update local order status
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['id'], $_POST['status'])) {

    $status = $_POST['status'];

    if (in_array($status, $allowed, true)) {

        $s = $pdo->prepare(
            "UPDATE orders SET status = ? WHERE id = ?"
        );

        $s->execute([
            $status,
            (int)$_POST['id']
        ]);
    }

    header('Location: orders.php');
    exit;
}

// Search and filter values
$search = trim($_GET['q'] ?? '');
$filterStatus = $_GET['status'] ?? '';

// Build order query
$sql = "SELECT o.*, c.name AS customer_name
        FROM orders o
        LEFT JOIN customers c ON c.id = o.customer_id
        WHERE 1=1";

$params = [];

if ($search !== '') {

    $sql .= " AND (
        CAST(o.wc_order_id AS CHAR) LIKE ?
        OR c.name LIKE ?
    )";

    $like = "%$search%";

    $params[] = $like;
    $params[] = $like;
}

if ($filterStatus !== '' &&
    in_array($filterStatus, $allowed, true)) {

    $sql .= " AND o.status = ?";
    $params[] = $filterStatus;
}

$sql .= " ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$rows = $stmt->fetchAll();

// Overall order statistics
$totalOrders = (int)$pdo->query(
    "SELECT COUNT(*) FROM orders"
)->fetchColumn();

$processingOrders = (int)$pdo->query(
    "SELECT COUNT(*) FROM orders WHERE status='processing'"
)->fetchColumn();

$completedOrders = (int)$pdo->query(
    "SELECT COUNT(*) FROM orders WHERE status='completed'"
)->fetchColumn();

$pendingOrders = (int)$pdo->query(
    "SELECT COUNT(*) FROM orders WHERE status='pending'"
)->fetchColumn();

require 'includes/header.php';
?>

<!-- Order Statistics -->

<div class="stats">

    <article class="stat-card">
        <div class="stat-icon purple">▤</div>
        <p>Total Orders</p>
        <strong><?= $totalOrders ?></strong>
        <small>All recorded orders</small>
    </article>

    <article class="stat-card">
        <div class="stat-icon blue">↻</div>
        <p>Processing</p>
        <strong><?= $processingOrders ?></strong>
        <small>Orders being processed</small>
    </article>

    <article class="stat-card">
        <div class="stat-icon green">✓</div>
        <p>Completed</p>
        <strong><?= $completedOrders ?></strong>
        <small>Successfully completed</small>
    </article>

    <article class="stat-card">
        <div class="stat-icon orange">◷</div>
        <p>Pending</p>
        <strong><?= $pendingOrders ?></strong>
        <small>Orders awaiting processing</small>
    </article>

</div>


<!-- Order Management -->

<section class="panel">

    <div class="panel-head">

        <div>
            <h3>Order Management</h3>
            <p>Review order totals and manage local CRM status.</p>
        </div>

        <span class="badge">
            <?= count($rows) ?> orders shown
        </span>

    </div>


    <!-- Search and Filters -->

    <form method="GET" class="search">

        <input
            type="text"
            name="q"
            value="<?= htmlspecialchars($search) ?>"
            placeholder="Search order ID or customer name">

        <select name="status">

            <option value="">All Statuses</option>

            <?php foreach ($allowed as $st): ?>

                <option
                    value="<?= $st ?>"
                    <?= $filterStatus === $st ? 'selected' : '' ?>>

                    <?= ucfirst($st) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit" class="btn btn-secondary">
            Apply Filters
        </button>

        <a href="orders.php" class="btn">
            Clear
        </a>

    </form>


    <!-- Orders Table -->

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($rows as $r): ?>

                    <?php
                    $orderId = $r['wc_order_id']
                        ? (int)$r['wc_order_id']
                        : (int)$r['id'];
                    ?>

                    <tr>

                        <td>
                            #<?= $orderId ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($r['customer_name'] ?? 'Guest') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($r['created_at']) ?>
                        </td>

                        <td>
                            ₹<?= number_format((float)$r['total'], 2) ?>
                        </td>

                        <td>
                            <span class="badge">
                                <?= htmlspecialchars(ucfirst($r['status'])) ?>
                            </span>
                        </td>

                        <td>

                            <form method="POST" class="inline-form">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$r['id'] ?>">

                                <select name="status">

                                    <?php foreach ($allowed as $st): ?>

                                        <option
                                            value="<?= $st ?>"
                                            <?= $r['status'] === $st ? 'selected' : '' ?>>

                                            <?= ucfirst($st) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                                <button type="submit" class="btn btn-small">
                                    Save
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>


                <?php if (!$rows): ?>

                    <tr>
                        <td colspan="6" class="empty">
                            No orders found. Try changing your search or filters.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>


<?php require 'includes/footer.php'; ?>
```