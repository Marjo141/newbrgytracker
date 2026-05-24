<?php
require_once __DIR__ . '/includes/helpers.php';
$conn = db_connect();
$action = $_GET['action'] ?? '';
$borrower = ['id' => 0, 'name' => '', 'address' => '', 'phone' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($name === '') {
        flash_set('Borrower name is required.', 'error');
    } else {
        if ($id > 0) {
            $stmt = $conn->prepare('UPDATE borrowers SET name = ?, address = ?, phone = ? WHERE id = ?');
            $stmt->bind_param('sssi', $name, $address, $phone, $id);
            $stmt->execute();
            $stmt->close();
            flash_set('Borrower updated successfully.', 'success');
        } else {
            $stmt = $conn->prepare('INSERT INTO borrowers (name, address, phone) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $name, $address, $phone);
            $stmt->execute();
            $stmt->close();
            flash_set('Borrower added successfully.', 'success');
        }
        redirect('borrowers.php');
    }
}
if ($action === 'edit' && !empty($_GET['id'])) {
    $stmt = $conn->prepare('SELECT * FROM borrowers WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $_GET['id']);
    $stmt->execute();
    $borrower = $stmt->get_result()->fetch_assoc() ?: $borrower;
    $stmt->close();
}
if ($action === 'delete' && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare('SELECT COUNT(*) AS count FROM loans WHERE borrower_id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['count'];
    $stmt->close();
    if ($count > 0) {
        flash_set('Cannot delete borrower with loan history. Please remove all loan records first.', 'error');
    } else {
        $stmt = $conn->prepare('DELETE FROM borrowers WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        flash_set('Borrower removed successfully.', 'success');
    }
    redirect('borrowers.php');
}
$borrowers = $conn->query('SELECT * FROM borrowers ORDER BY name');
render_header('Borrowers');
?>
<section class="card form-card">
    <h2><?php echo $borrower['id'] ? 'Edit Borrower' : 'Add Borrower'; ?></h2>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo h($borrower['id']); ?>">
        <label>Name<input type="text" name="name" value="<?php echo h($borrower['name']); ?>"></label>
        <label>Address<input type="text" name="address" value="<?php echo h($borrower['address']); ?>"></label>
        <label>Phone<input type="text" name="phone" value="<?php echo h($borrower['phone']); ?>"></label>
        <button type="submit"><?php echo $borrower['id'] ? 'Update Borrower' : 'Create Borrower'; ?></button>
        <?php if ($borrower['id']): ?><a class="button secondary" href="borrowers.php">Cancel</a><?php endif; ?>
    </form>
</section>
<section class="card">
    <h2>Borrower Records</h2>
    <?php if ($borrowers->num_rows === 0): ?>
        <p>No borrowers registered yet.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>Name</th><th>Address</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = $borrowers->fetch_assoc()): ?>
            <tr>
                <td><?php echo h($row['name']); ?></td>
                <td><?php echo h($row['address']); ?></td>
                <td><?php echo h($row['phone']); ?></td>
                <td>
                    <a href="borrowers.php?action=edit&id=<?php echo h($row['id']); ?>">Edit</a>
                    <a href="borrowers.php?action=delete&id=<?php echo h($row['id']); ?>" onclick="return confirm('Delete this borrower?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>
<?php render_footer();
$conn->close();
