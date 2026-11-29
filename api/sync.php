<?php

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/woocommerce.php';

function wc_get($endpoint) {

    $baseUrl = rtrim(WC_STORE_URL, '/') .
        '/wp-json/wc/v3/' . strtok($endpoint, '?');

    $query = parse_url($endpoint, PHP_URL_QUERY);
    $params = [];

    if ($query) {
        parse_str($query, $params);
    }

    $oauth = [
        'oauth_consumer_key' => WC_CONSUMER_KEY,
        'oauth_nonce' => bin2hex(random_bytes(16)),
        'oauth_signature_method' => 'HMAC-SHA1',
        'oauth_timestamp' => time()
    ];

    $allParams = array_merge($params, $oauth);

    $encoded = [];

    foreach ($allParams as $key => $value) {
        $encoded[rawurlencode($key)] =
            rawurlencode((string)$value);
    }

    ksort($encoded);

    $normalized = [];

    foreach ($encoded as $key => $value) {
        $normalized[] = $key . '=' . $value;
    }

    $parameterString = implode('&', $normalized);

    $baseString = 'GET&' .
        rawurlencode($baseUrl) . '&' .
        rawurlencode($parameterString);

    $signingKey = rawurlencode(WC_CONSUMER_SECRET) . '&';

    $signature = base64_encode(
        hash_hmac('sha1', $baseString, $signingKey, true)
    );

    $allParams['oauth_signature'] = $signature;

    $requestUrl = $baseUrl . '?' .
        http_build_query(
            $allParams,
            '',
            '&',
            PHP_QUERY_RFC3986
        );

    $ch = curl_init($requestUrl);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => false
    ]);

    $body = curl_exec($ch);

    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    $error = curl_error($ch);

    curl_close($ch);

    if ($body === false) {
        throw new Exception('Connection error: ' . $error);
    }

    $data = json_decode($body, true);

    if ($code < 200 || $code >= 300) {
        throw new Exception(
            'WooCommerce HTTP ' . $code . ': ' .
            ($data['message'] ?? $body)
        );
    }

    if (!is_array($data)) {
        throw new Exception('Invalid WooCommerce response.');
    }

    return $data;
}

try {

    $customers = wc_get('customers?per_page=100');
    $orders = wc_get('orders?per_page=100');

    $pdo->beginTransaction();

    $customerMap = [];

    foreach ($customers as $c) {

        $name = trim(
            ($c['first_name'] ?? '') . ' ' .
            ($c['last_name'] ?? '')
        );

        if (!$name) {
            $name = 'WooCommerce customer';
        }

        $email = $c['email'] ?? '';

        if (!$email) continue;

        $s = $pdo->prepare("
            INSERT INTO customers
            (wc_customer_id, name, email, phone, source)
            VALUES (?, ?, ?, ?, 'WooCommerce')
            ON DUPLICATE KEY UPDATE
            name=VALUES(name),
            phone=VALUES(phone),
            source='WooCommerce'
        ");

        $s->execute([
            (int)$c['id'],
            $name,
            $email,
            $c['billing']['phone'] ?? ''
        ]);

        $find = $pdo->prepare(
            "SELECT id FROM customers WHERE email=?"
        );

        $find->execute([$email]);

        $customerMap[(int)$c['id']] = $find->fetchColumn();
    }

    foreach ($orders as $o) {

        $wcCustomer = (int)($o['customer_id'] ?? 0);

        $customerId = $customerMap[$wcCustomer] ?? null;

        if (!$customerId && !empty($o['billing']['email'])) {

            $f = $pdo->prepare(
                "SELECT id FROM customers WHERE email=?"
            );

            $f->execute([$o['billing']['email']]);

            $customerId = $f->fetchColumn() ?: null;
        }

        $s = $pdo->prepare("
            INSERT INTO orders
            (wc_order_id, customer_id, total, status, created_at)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            customer_id=VALUES(customer_id),
            total=VALUES(total),
            status=VALUES(status),
            created_at=VALUES(created_at)
        ");

        $s->execute([
            (int)$o['id'],
            $customerId,
            (float)$o['total'],
            $o['status'] ?? 'pending',
            date(
                'Y-m-d H:i:s',
                strtotime($o['date_created'] ?? 'now')
            )
        ]);
    }

    $pdo->commit();

    $msg = 'Sync successful: ' .
        count($customers) . ' customers and ' .
        count($orders) . ' orders received.';

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $msg = 'Sync failed: ' . $e->getMessage();
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>WooCommerce Sync</title>
</head>

<body class="result-page">

<section class="panel result">

    <h2>WooCommerce Synchronization</h2>

    <p><?= htmlspecialchars($msg) ?></p>

    <a class="btn" href="../settings.php">
        Back to Integration Setup
    </a>

</section>

</body>
</html>