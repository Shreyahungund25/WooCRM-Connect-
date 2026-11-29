```php
<?php
require 'config/database.php';

$pageTitle = 'Customers';
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    if ($action === 'save') {

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if ($name && filter_var($email, FILTER_VALIDATE_EMAIL)) {

            if ($id) {
                $s = $pdo->prepare(
                    "UPDATE customers SET name=?, email=?, phone=? WHERE id=?"
                );
                $s->execute([$name, $email, $phone, $id]);

            } else {
                $s = $pdo->prepare(
                    "INSERT INTO customers(name, email, phone, source)
                     VALUES(?,?,?,'Manual')"
                );
                $s->execute([$name, $email, $phone]);
            }

            header('Location: customers.php?ok=1');
            exit;

        } else {
            $notice = 'Enter a name and valid email address.';
        }

    } elseif ($action === 'delete') {

        $s = $pdo->prepare("DELETE FROM customers WHERE id=?");
        $s->execute([(int)$_POST['id']]);

        header('Location: customers.php');
        exit;
    }
}

// Edit customer
$edit = null;

if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM customers WHERE id=?");
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch();
}

// Search customers
$q = trim($_GET['q'] ?? '');

if ($q !== '') {

    $s = $pdo->prepare(
        "SELECT * FROM customers
         WHERE name LIKE ? OR email LIKE ?
         ORDER BY id DESC"
    );

    $like = "%$q%";
    $s->execute([$like, $like]);
    $rows = $s->fetchAll();

} else {
    $rows = $pdo->query(
        "SELECT * FROM customers ORDER BY id DESC"
    )->fetchAll();
}

require 'includes/header.php';
?>

<div class="grid-two">

    <!-- Add / Edit Customer -->

    <section class="panel">

        <div class="panel-head">
            <div>
                <h3><?= $edit ? 'Edit customer' : 'Add customer' ?></h3>
                <p>Keep customer contact details up to date.</p>
            </div>
        </div>

        <?php if ($notice): ?>
            <p class="alert">
                <?= htmlspecialchars($notice) ?>
            </p>
        <?php endif; ?>

        <?php if (isset($_GET['ok'])): ?>
            <div class="callout">
                Customer saved successfully!
            </div>
        <?php endif; ?>

        <form method="post" class="form">

            <input type="hidden" name="action" value="save">

            <input type="hidden" name="id"
                value="<?= (int)($edit['id'] ?? 0) ?>">

            <label>
                Full name
                <input
                    name="name"
                    required
                    value="<?= htmlspecialchars($edit['name'] ?? '') ?>"
                    placeholder="e.g. Asha Naik">
            </label>

            <label>
                Email address
                <input
                    type="email"
                    name="email"
                    required
                    value="<?= htmlspecialchars($edit['email'] ?? '') ?>"
                    placeholder="asha@example.com">
            </label>

            <label>
                Phone number
                <input
                    name="phone"
                    value="<?= htmlspecialchars($edit['phone'] ?? '') ?>"
                    placeholder="+91 98765 43210">
            </label>

            <button class="btn" type="submit">
                <?= $edit ? 'Update customer' : 'Save customer' ?>
            </button>

            <?php if ($edit): ?>
                <a class="cancel" href="customers.php">Cancel</a>
            <?php endif; ?>

        </form>

    </section>

    <!-- Customer Directory -->

    <section class="panel">

        <div class="panel-head">
            <div>
                <h3>Customer directory</h3>
                <p><?= count($rows) ?> record(s) shown</p>
            </div>
        </div>

        <!-- Search and Clear Search -->

        <form class="search" method="get">

            <input
                name="q"
                value="<?= htmlspecialchars($q) ?>"
                placeholder="Search name or email">

            <button type="submit" class="btn btn-secondary">
                Search
            </button>

            <a href="customers.php" class="btn">
                Clear Search
            </a>

        </form>

        <!-- Customer Table -->

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Source</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($rows as $r): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($r['name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($r['email']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($r['phone'] ?? '—') ?>
                            </td>

                            <td>
                                <span class="badge">
                                    <?= htmlspecialchars($r['source']) ?>
                                </span>
                            </td>

                            <td class="actions">

                                <a href="?edit=<?= $r['id'] ?>">
                                    Edit
                                </a>

                                <form method="post"
                                    onsubmit="return confirm('Delete this customer?')">

                                    <input type="hidden" name="action"
                                        value="delete">

                                    <input type="hidden" name="id"
                                        value="<?= $r['id'] ?>">

                                    <button type="submit" class="link-danger">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$rows): ?>

                        <tr>
                            <td colspan="5">No customers found.</td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

<?php require 'includes/footer.php'; ?>
```