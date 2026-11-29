```php
<?php
require 'config/database.php';
require 'config/woocommerce.php';

$pageTitle = 'Integration setup';

// Check whether credentials appear configured
$ready = WC_STORE_URL !== 'https://your-wordpress-store.com'
    && str_starts_with(WC_CONSUMER_KEY, 'ck_')
    && !str_contains(WC_CONSUMER_KEY, 'replace')
    && !str_contains(WC_CONSUMER_SECRET, 'replace');

// WooCommerce imported customer count
$wcCustomers = (int)$pdo->query(
    "SELECT COUNT(*) FROM customers WHERE source = 'WooCommerce'"
)->fetchColumn();

// Total imported orders
$wcOrders = (int)$pdo->query(
    "SELECT COUNT(*) FROM orders WHERE wc_order_id IS NOT NULL"
)->fetchColumn();

// Latest imported order date
$lastOrder = $pdo->query(
    "SELECT MAX(created_at) FROM orders WHERE wc_order_id IS NOT NULL"
)->fetchColumn();

require 'includes/header.php';
?>

<section class="panel">

    <div class="panel-head">
        <div>
            <h3>WooCommerce REST API Integration</h3>
            <p>Connect your online store with WooCRM Connect.</p>
        </div>

        <span class="badge">
            <?= $ready ? 'Configured' : 'Setup Required' ?>
        </span>
    </div>

    <!-- Connection Status -->

    <div class="callout">

        <strong>
            <?= $ready ? 'WooCommerce credentials appear configured' : 'WooCommerce setup required' ?>
        </strong>

        <p>
            <?= $ready
                ? 'Your API credentials are configured. Run synchronization to verify the live API connection.'
                : 'Add your WooCommerce store URL and REST API credentials in the configuration file.' ?>
        </p>

    </div>

    <!-- Store Details -->

    <h3>Store Configuration</h3>

    <div class="activity">
        <strong>Store URL</strong>
        <p><?= htmlspecialchars(WC_STORE_URL) ?></p>

        <strong>API Authentication</strong>
        <p>WooCommerce REST API – OAuth 1.0a</p>

        <strong>Required Permissions</strong>
        <p>Read / Write</p>

        <strong>Credential Security</strong>
        <p>API keys are stored in the PHP backend configuration.</p>
    </div>

    <!-- Synchronization Statistics -->

    <h3>Synchronization Overview</h3>

    <div class="stats">

        <article class="stat-card">
            <div class="stat-icon purple">♙</div>
            <p>Imported Customers</p>
            <strong><?= $wcCustomers ?></strong>
            <small>From WooCommerce</small>
        </article>

        <article class="stat-card">
            <div class="stat-icon blue">▤</div>
            <p>Imported Orders</p>
            <strong><?= $wcOrders ?></strong>
            <small>WooCommerce order records</small>
        </article>

    </div>

    <!-- Latest Sync Information -->

    <div class="activity">
        <strong>Latest Imported Order Date</strong>

        <p>
            <?= $lastOrder
                ? htmlspecialchars($lastOrder)
                : 'No imported orders yet.' ?>
        </p>

        <small>
            This is the latest order date stored in the CRM, not the exact last synchronization time.
        </small>
    </div>

    <!-- Sync Button -->

    <h3>Synchronize Store Data</h3>

    <p class="muted">
        Import customer and order information from your WooCommerce store.
    </p>

    <form method="post" action="api/sync.php">

        <button class="btn" type="submit" <?= $ready ? '' : 'disabled' ?>>
            Sync Customers &amp; Orders
        </button>

    </form>

    <hr>

    <!-- Setup Instructions -->

    <h3>Setup Instructions</h3>

    <ol>
        <li>Open your WordPress admin dashboard.</li>
        <li>Go to WooCommerce → Settings → Advanced → REST API.</li>
        <li>Generate API keys with Read/Write permissions.</li>
        <li>Open <code>config/woocommerce.php</code> in VS Code.</li>
        <li>Configure the store URL, consumer key and consumer secret.</li>
        <li>Return here and click Sync Customers &amp; Orders.</li>
    </ol>

    <div class="callout">
        <strong>Security Reminder</strong>
        <p>
            Never share your consumer key or consumer secret in screenshots,
            videos or public repositories.
        </p>
    </div>

</section>

<?php require 'includes/footer.php'; ?>
```