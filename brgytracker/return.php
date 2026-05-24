<?php
require_once __DIR__ . '/includes/helpers.php';
$conn = db_connect();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['loan_id'])) {
    $loanId = intval($_POST['loan_id']);
    $stmt = $conn->prepare('SELECT item_id, quantity FROM loans WHERE id = ? AND status = "borrowed" LIMIT 1');
    $stmt->bind_param('i', $loanId);
    $stmt->execute();
    $loan = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($loan) {
        $stmt = $conn->prepare('UPDATE loans SET status = "returned", return_date = NOW() WHERE id = ?');
        $stmt->bind_param('i', $loanId);
        $stmt->execute();
        $stmt->close();
        $stmt = $conn->prepare('UPDATE items SET available_quantity = available_quantity + ? WHERE id = ?');
        $stmt->bind_param('ii', $loan['quantity'], $loan['item_id']);
        $stmt->execute();
        $stmt->close();
        flash_set('Item has been marked as returned.', 'success');
    } else {
        flash_set('Loan not found or already returned.', 'error');
    }
    redirect('return.php');
}
$activeLoans = $conn->query('SELECT l.id, b.name AS borrower_name, i.name AS item_name, l.quantity, l.borrow_date, l.due_date FROM loans l JOIN borrowers b ON l.borrower_id = b.id JOIN items i ON l.item_id = i.id WHERE l.status = "borrowed" ORDER BY l.borrow_date DESC');
render_header('Return Item');
?>
<section class="card">
    <h2>Return Active Borrowed Items</h2>
    <?php if ($activeLoans->num_rows === 0): ?>
        <p>No borrowed items are currently active.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>Borrower</th><th>Item</th><th>Qty</th><th>Borrowed</th><th>Due</th><th>Action</th></tr></thead>
        <tbody>
        <?php while ($loan = $activeLoans->fetch_assoc()): ?>
            <tr>
                <td><?php echo h($loan['borrower_name']); ?></td>
                <td><?php echo h($loan['item_name']); ?></td>
                <td><?php echo h($loan['quantity']); ?></td>
                <td><?php echo h($loan['borrow_date']); ?></td>
                <td><?php echo h($loan['due_date'] ?: '-'); ?></td>
                <td>
                    <form method="post" onsubmit="return confirm('Mark this loan as returned?');">
                        <input type="hidden" name="loan_id" value="<?php echo h($loan['id']); ?>">
                        <button type="submit">Return</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>
<?php render_footer();
$conn->close();
