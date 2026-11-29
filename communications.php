<?php
require 'config/database.php';

$pageTitle = 'Communication';
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $customerId = !empty($_POST['customer_id'])
        ? (int)$_POST['customer_id'] : null;

    $channel = $_POST['channel'] ?? 'Note';
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $allowedChannels = ['Email', 'Phone', 'WhatsApp', 'Note'];

    if (!in_array($channel, $allowedChannels, true)) {
        $notice = 'Invalid communication type.';
    } elseif ($message === '') {
        $notice = 'Please enter a message.';
    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO communication_logs
            (customer_id, channel, subject, message, status)
            VALUES (?, ?, ?, ?, 'Logged')"
        );

        $stmt->execute([
            $customerId,
            $channel,
            $subject,
            $message
        ]);

        header('Location: communications.php?success=1');
        exit;
    }
}

// Get customers
$customers = $pdo->query(
    "SELECT id, name FROM customers ORDER BY name"
)->fetchAll();

// Filter values
$filterCustomer = $_GET['customer'] ?? '';
$filterChannel = $_GET['channel'] ?? '';

// Build history query
$sql = "SELECT l.*, c.name AS customer_name
        FROM communication_logs l
        LEFT JOIN customers c ON l.customer_id = c.id
        WHERE 1=1";

$params = [];

if ($filterCustomer !== '') {
    $sql .= " AND l.customer_id = ?";
    $params[] = (int)$filterCustomer;
}

if ($filterChannel !== '') {
    $sql .= " AND l.channel = ?";
    $params[] = $filterChannel;
}

$sql .= " ORDER BY l.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

require 'includes/header.php';
?>

<style>
.ai-section {
    margin-top: 22px;
    padding: 20px;
    border: 1px solid #d8d5ff;
    border-radius: 12px;
    background: #f8f7ff;
}

.ai-section h3 {
    margin-bottom: 8px;
}

.ai-description {
    color: #666;
    font-size: 14px;
    margin-bottom: 16px;
}

.ai-button {
    background: #635bdb;
    color: white;
    border: none;
    padding: 11px 18px;
    border-radius: 7px;
    cursor: pointer;
    margin-top: 10px;
}

.ai-button:disabled {
    opacity: 0.6;
    cursor: wait;
}

.ai-result {
    display: none;
    margin-top: 20px;
}

.ai-card {
    background: white;
    border: 1px solid #e5e5ef;
    border-radius: 9px;
    padding: 14px;
    margin-bottom: 12px;
}

.ai-card strong {
    display: block;
    margin-bottom: 7px;
}

.ai-value {
    color: #444;
    line-height: 1.6;
}

.ai-reply {
    background: white;
    border: 1px solid #c9c5ff;
    border-radius: 9px;
    padding: 15px;
    line-height: 1.7;
    margin-top: 10px;
    white-space: pre-wrap;
}

.ai-error {
    color: #c0392b;
    margin-top: 12px;
}

.ai-label {
    font-weight: bold;
    color: #5148bb;
}
</style>

<div class="grid-two">

<!-- LEFT SECTION -->

<section class="panel">

<h3>Record Communication</h3>

<p class="muted">
Record customer interactions and maintain communication history.
</p>

<?php if (isset($_GET['success'])): ?>
<div class="callout">
Communication record saved successfully!
</div>
<?php endif; ?>

<?php if ($notice): ?>
<div class="alert">
<?= htmlspecialchars($notice) ?>
</div>
<?php endif; ?>

<form method="POST" class="form" id="communicationForm">

<label>Customer
<select name="customer_id">
<option value="">Select Customer</option>

<?php foreach ($customers as $customer): ?>
<option value="<?= $customer['id'] ?>">
<?= htmlspecialchars($customer['name']) ?>
</option>
<?php endforeach; ?>

</select>
</label>

<label>Communication Type
<select name="channel" required>
<option value="Email">Email</option>
<option value="Phone">Phone</option>
<option value="WhatsApp">WhatsApp</option>
<option value="Note">Note</option>
</select>
</label>

<label>Subject
<input type="text"
name="subject"
maxlength="200"
placeholder="Enter communication subject">
</label>

<label>Message
<textarea
id="customerMessage"
name="message"
rows="5"
required
maxlength="3000"
placeholder="Enter customer communication details..."></textarea>
</label>

<!-- AI ANALYSIS SECTION -->

<div class="ai-section">

<h3>✨ AI Customer Insight Assistant</h3>

<p class="ai-description">
Use Google Gemini AI to understand customer sentiment,
identify intent, detect priority and generate a professional reply.
</p>

<button type="button" class="ai-button" id="analyseButton">
✨ Analyse with AI
</button>

<div id="aiError" class="ai-error"></div>

<div id="aiResult" class="ai-result">

<div class="ai-card">
<strong>Customer Sentiment</strong>
<div class="ai-value" id="aiSentiment"></div>
</div>

<div class="ai-card">
<strong>Customer Intent</strong>
<div class="ai-value" id="aiIntent"></div>
</div>

<div class="ai-card">
<strong>Priority Level</strong>
<div class="ai-value" id="aiPriority"></div>
</div>

<div class="ai-card">
<strong>AI Summary</strong>
<div class="ai-value" id="aiSummary"></div>
</div>

<div class="ai-card">
<strong>Suggested Customer Reply</strong>

<div class="ai-reply" id="aiReply"></div>

<button type="button" class="ai-button" id="copyReply">
Copy Reply
</button>

</div>

</div>
</div>

<br>

<button type="submit" class="btn">
Save Communication
</button>

</form>

</section>


<!-- RIGHT SECTION -->

<section class="panel">

<div class="panel-head">

<div>
<h3>Communication History</h3>
<p>Previous customer interactions</p>
</div>

<span class="badge">
<?= count($logs) ?> Records
</span>

</div>

<!-- FILTER SECTION -->

<form method="GET" class="form">

<label>Filter by Customer</label>

<select name="customer">
<option value="">All Customers</option>

<?php foreach ($customers as $customer): ?>
<option value="<?= $customer['id'] ?>"
<?= $filterCustomer == $customer['id'] ? 'selected' : '' ?>>
<?= htmlspecialchars($customer['name']) ?>
</option>
<?php endforeach; ?>

</select>

<label>Filter by Communication Type</label>

<select name="channel">
<option value="">All Types</option>

<?php foreach (['Email', 'Phone', 'WhatsApp', 'Note'] as $type): ?>
<option value="<?= $type ?>"
<?= $filterChannel === $type ? 'selected' : '' ?>>
<?= $type ?>
</option>
<?php endforeach; ?>

</select>

<button type="submit" class="btn">
Apply Filters
</button>

<a href="communications.php" class="btn">
Clear Filters
</a>

</form>

<hr>

<?php if (!$logs): ?>

<div class="empty">
No communication records found.
</div>

<?php else: ?>

<?php foreach ($logs as $log): ?>

<div class="activity">

<strong>
<?= htmlspecialchars($log['customer_name'] ?? 'General') ?>
</strong>

<span class="badge">
<?= htmlspecialchars($log['channel']) ?>
</span>

<h4>
<?= htmlspecialchars($log['subject'] ?? 'No subject') ?>
</h4>

<p>
<?= nl2br(htmlspecialchars($log['message'])) ?>
</p>

<small>
<?= htmlspecialchars($log['created_at']) ?>
· <?= htmlspecialchars($log['status']) ?>
</small>

</div>

<?php endforeach; ?>

<?php endif; ?>

</section>

</div>


<!-- GEMINI AI JAVASCRIPT -->

<script>

const analyseButton = document.getElementById('analyseButton');

analyseButton.addEventListener('click', async function () {

    const message = document.getElementById('customerMessage').value.trim();

    const errorBox = document.getElementById('aiError');
    const resultBox = document.getElementById('aiResult');

    errorBox.textContent = '';
    resultBox.style.display = 'none';

    if (!message) {
        errorBox.textContent = 'Please enter a customer message first.';
        return;
    }

    analyseButton.disabled = true;
    analyseButton.textContent = 'Analysing... Please wait';

    try {

        const response = await fetch('api/analyze.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                message: message
            })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'AI analysis failed.');
        }

        const analysis = data.analysis;

        document.getElementById('aiSentiment').textContent =
            analysis.sentiment;

        document.getElementById('aiIntent').textContent =
            analysis.intent;

        document.getElementById('aiPriority').textContent =
            analysis.priority;

        document.getElementById('aiSummary').textContent =
            analysis.summary;

        document.getElementById('aiReply').textContent =
            analysis.suggested_reply;

        resultBox.style.display = 'block';

    } catch (error) {

        errorBox.textContent = 'Error: ' + error.message;

    } finally {

        analyseButton.disabled = false;
        analyseButton.textContent = '✨ Analyse with AI';

    }

});


// COPY SUGGESTED REPLY

document.getElementById('copyReply').addEventListener('click', async function () {

    const reply = document.getElementById('aiReply').textContent;

    try {
        await navigator.clipboard.writeText(reply);
        this.textContent = 'Copied Successfully!';
    } catch (error) {
        this.textContent = 'Copy failed';
    }

});

</script>

<?php require 'includes/footer.php'; ?>