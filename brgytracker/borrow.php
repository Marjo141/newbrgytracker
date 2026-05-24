<?php
require_once __DIR__ . '/includes/helpers.php';
$conn = db_connect();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $borrowerId = intval($_POST['borrower_id'] ?? 0);
    $itemId = intval($_POST['item_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 0);    
    $dueDate = trim($_POST['due_date'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    if ($borrowerId <= 0 || $itemId <= 0 || $quantity <= 0) {
        $error = 'Borrower, item, and quantity are required.';
    } else {
        $stmt = $conn->prepare('SELECT available_quantity FROM items WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $itemId);
        $stmt->execute();
        $item = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$item || $quantity > $item['available_quantity']) {
            $error = 'Requested quantity exceeds available stock.';
        } else {
            $stmt = $conn->prepare('INSERT INTO loans (borrower_id, item_id, quantity, borrow_date, due_date, status, notes) VALUES (?, ?, ?, NOW(), ?, "borrowed", ?)');
            $stmt->bind_param('iiiss', $borrowerId, $itemId, $quantity, $dueDate, $notes);
            $stmt->execute();
            $stmt->close();
            $stmt = $conn->prepare('UPDATE items SET available_quantity = available_quantity - ? WHERE id = ?');
            $stmt->bind_param('ii', $quantity, $itemId);
            $stmt->execute();
            $stmt->close();
            flash_set('Borrow transaction recorded successfully.', 'success');
            redirect('borrow.php');
        }
    }
}
$borrowers = $conn->query('SELECT * FROM borrowers ORDER BY name');
$items = $conn->query('SELECT * FROM items WHERE available_quantity > 0 ORDER BY name');
$activeLoans = $conn->query('SELECT l.id, b.name AS borrower_name, i.name AS item_name, l.quantity, l.borrow_date, l.due_date FROM loans l JOIN borrowers b ON l.borrower_id = b.id JOIN items i ON l.item_id = i.id WHERE l.status = "borrowed" ORDER BY l.borrow_date DESC');
render_header('Borrow Item');
?>
<section class="card form-card">
    <h2>Borrow Item</h2>
    <form method="post">
        <label>Borrower<select name="borrower_id">
            <option value="">Select borrower</option>
            <?php while ($borrower = $borrowers->fetch_assoc()): ?>
                <option value="<?php echo h($borrower['id']); ?>"<?php echo (isset($_POST['borrower_id']) && $_POST['borrower_id'] == $borrower['id']) ? ' selected' : ''; ?>><?php echo h($borrower['name']); ?></option>
            <?php endwhile; ?>
        </select></label>
        <label>Item<select name="item_id">
            <option value="">Select item</option>
            <?php while ($item = $items->fetch_assoc()): ?>
                <option value="<?php echo h($item['id']); ?>"<?php echo (isset($_POST['item_id']) && $_POST['item_id'] == $item['id']) ? ' selected' : ''; ?>><?php echo h($item['name'] . ' (' . $item['available_quantity'] . ' available)'); ?></option>
            <?php endwhile; ?>
        </select></label>
        <label>Quantity<input type="number" name="quantity" min="1" value="<?php echo h($_POST['quantity'] ?? ''); ?>"></label>
        <label>Due Date<input type="date" name="due_date" value="<?php echo h($_POST['due_date'] ?? ''); ?>"></label>
        <label>Notes<textarea name="notes"><?php echo h($_POST['notes'] ?? ''); ?></textarea></label>
        <?php if ($error): ?><p class="error"><?php echo h($error); ?></p><?php endif; ?>
        <button type="submit">Record Borrow</button>
    </form>
</section>
<section class="card">
    <h2>Active Borrowed Items</h2>
    <?php if ($activeLoans->num_rows === 0): ?>
        <p>There are no active borrow transactions.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>Borrower</th><th>Item</th><th>Qty</th><th>Borrowed</th><th>Due</th></tr></thead>
        <tbody>
        <?php while ($loan = $activeLoans->fetch_assoc()): ?>
            <tr>
                <td><?php echo h($loan['borrower_name']); ?></td>
                <td><?php echo h($loan['item_name']); ?></td>
                <td><?php echo h($loan['quantity']); ?></td>
                <td><?php echo h($loan['borrow_date']); ?></td>
                <td><?php echo h($loan['due_date'] ?: '-'); ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>
<?php render_footer();
$conn->close();
