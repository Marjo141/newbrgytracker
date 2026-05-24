<?php
require_once __DIR__ . '/includes/helpers.php';
$conn = db_connect();
$action = $_GET['action'] ?? '';
$item = ['id' => 0, 'name' => '', 'description' => '', 'total_quantity' => '', 'available_quantity' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $total = intval($_POST['total_quantity'] ?? 0);
    if ($name === '' || $total <= 0) {
        flash_set('Item name and total quantity are required.', 'error');
    } else {
        if ($id > 0) {
            $stmt = $conn->prepare('SELECT total_quantity, available_quantity FROM items WHERE id = ? LIMIT 1');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $existing = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($existing) {
                $borrowed = $existing['total_quantity'] - $existing['available_quantity'];
                if ($total < $borrowed) {
                    flash_set('New total quantity cannot be lower than the currently borrowed quantity.', 'error');
                    redirect('items.php?action=edit&id=' . $id);
                }
                $diff = $total - $existing['total_quantity'];
                $newAvailable = $existing['available_quantity'] + $diff;
                $stmt = $conn->prepare('UPDATE items SET name = ?, description = ?, total_quantity = ?, available_quantity = ? WHERE id = ?');
                $stmt->bind_param('ssiii', $name, $description, $total, $newAvailable, $id);
                $stmt->execute();
                $stmt->close();
                flash_set('Item updated successfully.', 'success');
            }
        } else {
            $stmt = $conn->prepare('INSERT INTO items (name, description, total_quantity, available_quantity) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssii', $name, $description, $total, $total);
            $stmt->execute();
            $stmt->close();
            flash_set('Item created successfully.', 'success');
        }
        redirect('items.php');
    }
}
if ($action === 'edit' && !empty($_GET['id'])) {
    $stmt = $conn->prepare('SELECT * FROM items WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $_GET['id']);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc() ?: $item;
    $stmt->close();
}
if ($action === 'delete' && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare('SELECT COUNT(*) AS count FROM loans WHERE item_id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['count'];
    $stmt->close();
    if ($count > 0) {
        flash_set('Cannot delete item with loan history. Remove all related loan records first.', 'error');
    } else {
        $stmt = $conn->prepare('DELETE FROM items WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        flash_set('Item removed successfully.', 'success');
    }
    redirect('items.php');
}
$items = $conn->query('SELECT * FROM items ORDER BY name');
render_header('Items');
?>
<div class="items-layout">
    <section class="card form-card">
        <h2><?php echo $item['id'] ? 'Edit Item' : 'Add New Item'; ?></h2>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo h($item['id']); ?>">
            <label>Name<input type="text" name="name" value="<?php echo h($item['name']); ?>"></label>
            <label>Description<textarea name="description"><?php echo h($item['description']); ?></textarea></label>
            <label>Total Quantity<input type="number" name="total_quantity" min="1" value="<?php echo h($item['total_quantity']); ?>"></label>
            <button type="submit"><?php echo $item['id'] ? 'Update Item' : 'Create Item'; ?></button>
            <?php if ($item['id']): ?><a class="button secondary" href="items.php">Cancel</a><?php endif; ?>
        </form>
    </section>
    <section class="card inventory-card">
        <h2>Item Inventory</h2>
        <?php if ($items->num_rows === 0): ?>
            <p>No items have been added yet.</p>
        <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Name</th><th>Description</th><th>Total</th><th>Available</th><th>Actions</th></tr></thead>
                <tbody>
                <?php while ($row = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo h($row['name']); ?></td>
                        <td><?php echo h($row['description']); ?></td>
                        <td><?php echo h($row['total_quantity']); ?></td>
                        <td><?php echo h($row['available_quantity']); ?></td>
                        <td>
                            <a href="items.php?action=edit&id=<?php echo h($row['id']); ?>">Edit</a>
                            <a href="items.php?action=delete&id=<?php echo h($row['id']); ?>" onclick="return confirm('Delete this item?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>
</div>
<?php render_footer();
$conn->close();
