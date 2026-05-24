<?php
require_once __DIR__ . '/includes/helpers.php';
$conn = db_connect();
$itemCount = $conn->query('SELECT COUNT(*) AS total FROM items')->fetch_assoc()['total'];
$borrowerCount = $conn->query('SELECT COUNT(*) AS total FROM borrowers')->fetch_assoc()['total'];
$activeLoanCount = $conn->query("SELECT COUNT(*) AS total FROM loans WHERE status = 'borrowed'")->fetch_assoc()['total'];
$recentLoans = $conn->query('SELECT l.id, b.name AS borrower_name, i.name AS item_name, l.quantity, l.borrow_date, l.due_date, l.status FROM loans l JOIN borrowers b ON l.borrower_id = b.id JOIN items i ON l.item_id = i.id ORDER BY l.borrow_date DESC LIMIT 7');
render_header('Dashboard');
?>
<div class="grid">
    <div class="card summary"><h2>Items</h2><p><?php echo h($itemCount); ?></p></div>
    <div class="card summary"><h2>Borrowers</h2><p><?php echo h($borrowerCount); ?></p></div>
    <div class="card summary"><h2>Active Loans</h2><p><?php echo h($activeLoanCount); ?></p></div>
</div>
<section class="card">
    <h2>Recent Loans</h2>
    <?php if ($recentLoans->num_rows === 0): ?>
        <p>No loan history yet.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>ID</th><th>Borrower</th><th>Item</th><th>Qty</th><th>Borrowed</th><th>Due</th><th>Status</th></tr></thead>
        <tbody>
        <?php while ($loan = $recentLoans->fetch_assoc()): ?>
            <tr>
                <td><?php echo h($loan['id']); ?></td>
                <td><?php echo h($loan['borrower_name']); ?></td>
                <td><?php echo h($loan['item_name']); ?></td>
                <td><?php echo h($loan['quantity']); ?></td>
                <td><?php echo h($loan['borrow_date']); ?></td>
                <td><?php echo h($loan['due_date'] ?: '-'); ?></td>
                <td><?php echo h(ucfirst($loan['status'])); ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>
<?php render_footer();
$conn->close();
