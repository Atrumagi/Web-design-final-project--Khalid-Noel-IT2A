<?php
$pageTitle = 'Admin Dashboard | Sentinel Academy';
require __DIR__ . '/includes/header.php';
requireAdmin();
require __DIR__ . '/config/database.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';
    if ($id && $action === 'read') {
        $pdo->prepare("UPDATE contact_messages SET status='read' WHERE id=?")->execute([$id]);
        $message = 'Message marked as read.';
    } elseif ($id && $action === 'close') {
        $pdo->prepare("UPDATE contact_messages SET status='closed' WHERE id=?")->execute([$id]);
        $message = 'Message closed.';
    } elseif ($id && $action === 'delete') {
        $pdo->prepare('DELETE FROM contact_messages WHERE id=?')->execute([$id]);
        $message = 'Message deleted.';
    }
}

$messages = $pdo->query('SELECT id, name, email, organization, interest, message, status, created_at FROM contact_messages ORDER BY created_at DESC')->fetchAll();
?>
<section class="admin-section">
    <div class="container">
        <div class="admin-heading reveal">
            <div><p class="eyebrow"><span></span> Administration</p><h1>Contact messages</h1></div>
            <span class="count-badge"><?= count($messages) ?> messages</span>
        </div>
        <?php if ($message): ?><div class="success-message compact-success" role="status"><?= e($message) ?></div><?php endif; ?>
        <div class="admin-table-wrap reveal">
            <table>
                <thead><tr><th>Date</th><th>Sender</th><th>Interest</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if (!$messages): ?>
                    <tr><td colspan="5">No contact messages yet.</td></tr>
                <?php else: foreach ($messages as $item): ?>
                    <tr>
                        <td><?= e(date('M j, Y', strtotime($item['created_at']))) ?></td>
                        <td><strong><?= e($item['name']) ?></strong><span><?= e($item['email']) ?></span></td>
                        <td><?= e($item['interest']) ?></td>
                        <td><span class="status status-<?= e($item['status']) ?>"><?= e(ucfirst($item['status'])) ?></span></td>
                        <td>
                            <details><summary>View</summary><p><?= e($item['message']) ?></p></details>
                            <form method="post" class="row-actions">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button name="action" value="read" title="Mark as read">Read</button>
                                <button name="action" value="close" title="Close message">Close</button>
                                <button class="delete" name="action" value="delete" title="Delete message" onclick="return confirm('Delete this message?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
