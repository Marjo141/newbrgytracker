<?php
require_once __DIR__ . '/includes/helpers.php';
$conn = db_connect();
$action = $_GET['action'] ?? '';
if ($action === 'delete' && !empty($_GET['id'])) {
    $loanId = intval($_GET['id']);
    $stmt = $conn->prepare('SELECT item_id, quantity, status FROM loans WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $loanId);
    $stmt->execute();
    $loan = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($loan) {
        if ($loan['status'] === 'borrowed') {
            flash_set('Cannot delete a loan record until the item is returned.', 'error');
        } else {
            $stmt = $conn->prepare('DELETE FROM loans WHERE id = ?');
            $stmt->bind_param('i', $loanId);
            $stmt->execute();
            $stmt->close();
            flash_set('Loan record deleted successfully.', 'success');
        }
    } else {
        flash_set('Loan record not found.', 'error');
    }
    redirect('history.php');
}
$loans = $conn->query('SELECT l.id, b.name AS borrower_name, i.name AS item_name, l.quantity, l.borrow_date, l.due_date, l.return_date, l.status, l.notes FROM loans l JOIN borrowers b ON l.borrower_id = b.id JOIN items i ON l.item_id = i.id ORDER BY l.borrow_date DESC');
render_header('Loan History');
?>
<section class="card">
    <h2>Loan History</h2>
    <?php if ($loans->num_rows === 0): ?>
        <p>No loan records found yet.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>ID</th><th>Borrower</th><th>Item</th><th>Qty</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th><th>Notes</th><th>Action</th></tr></thead>
        <tbody>
        <?php while ($loan = $loans->fetch_assoc()): ?>
            <tr>
                <td><?php echo h($loan['id']); ?></td>
                <td><?php echo h($loan['borrower_name']); ?></td>
                <td><?php echo h($loan['item_name']); ?></td>
                <td><?php echo h($loan['quantity']); ?></td>
                <td><?php echo h($loan['borrow_date']); ?></td>
                <td><?php echo h($loan['due_date'] ?: '-'); ?></td>
                <td><?php echo h($loan['return_date'] ?: '-'); ?></td>
                <td><?php echo h(ucfirst($loan['status'])); ?></td>
                <td><?php echo h($loan['notes']); ?></td>
                <td>
                    <?php if ($loan['status'] !== 'borrowed'): ?>
                        <a href="history.php?action=delete&id=<?php echo h($loan['id']); ?>" onclick="return confirm('Delete this loan record?');">Delete</a>
                    <?php else: ?>
                        &mdash;
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>
<?php render_footer();
$conn->close();
