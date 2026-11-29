```php
<?php
$pageTitle = 'Store Preview';
require 'includes/header.php';
?>

<section class="panel">

    <div class="panel-head">
        <div>
            <h3>WooCommerce Store</h3>
            <p>Preview your connected online store.</p>
        </div>

        <a href="http://localhost/WooStore/"
           target="_blank"
           class="btn">
            Open Store in New Tab ↗
        </a>
    </div>

    <div class="callout">
        Your WooCommerce storefront is available below.
        If the preview is blocked by WordPress security settings,
        use the Open Store button above.
    </div>

    <div style="width:100%; height:750px; overflow:hidden; border-radius:12px; border:1px solid #e5e7eb;">

        <iframe
            src="http://localhost/WooStore/"
            title="WooCommerce Store Preview"
            style="width:100%; height:100%; border:0;"
            loading="lazy">
        </iframe>

    </div>

</section>

<?php require 'includes/footer.php'; ?>
```