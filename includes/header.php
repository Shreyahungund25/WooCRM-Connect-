```php
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = $pageTitle ?? 'WooCRM Connect';
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($pageTitle) ?> | WooCRM Connect</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        Woo<span>CRM</span>
        <small>CONNECT</small>
    </div>

    <nav>

        <a class="<?= $current === 'index.php' ? 'active' : '' ?>"
           href="index.php">
            ▦ &nbsp; Dashboard
        </a>

        <a class="<?= $current === 'customers.php' ? 'active' : '' ?>"
           href="customers.php">
            ♙ &nbsp; Customers
        </a>

        <a class="<?= $current === 'orders.php' ? 'active' : '' ?>"
           href="orders.php">
            ▤ &nbsp; Orders
        </a>

        <a class="<?= $current === 'communications.php' ? 'active' : '' ?>"
           href="communications.php">
            ✉ &nbsp; Communication
        </a>

        <a class="<?= $current === 'settings.php' ? 'active' : '' ?>"
           href="settings.php">
            ⚙ &nbsp; Integration Setup
        </a>

        <a class="<?= $current === 'store.php' ? 'active' : '' ?>"
           href="store.php">
            🛍 &nbsp; Store Preview
        </a>

    </nav>

    <div class="side-note">
        WooCommerce CRM
        <br>
        <span>Local development MVP</span>
    </div>

</aside>


<main class="main">

    <header class="topbar">

        <div>
            <span class="eyebrow">WORKSPACE / OVERVIEW</span>

            <h1><?= htmlspecialchars($pageTitle) ?></h1>
        </div>

        <div class="profile">
            <span class="status-dot"></span>
            Admin workspace
        </div>

    </header>

    <div class="content">
```