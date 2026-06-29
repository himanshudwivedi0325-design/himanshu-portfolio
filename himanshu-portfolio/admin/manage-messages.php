<?php
/**
 * View Contact Messages (admin/manage-messages.php)
 * Lists all contact form submissions and allows deleting them.
 */
require_once '../config/db.php';
require_once 'admin-header.php';

$success_msg = '';
$error_msg = '';

// Handle Delete Request
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = :id");
        $stmt->execute([':id' => $delete_id]);
        $success_msg = 'Message deleted successfully!';
    } catch (PDOException $e) {
        $error_msg = 'Failed to delete message.';
    }
}

// Fetch all messages sorted by newest first
try {
    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
    $messages = $stmt->fetchAll();
} catch (PDOException $e) {
    $messages = [];
}
?>

<div class="page-header">
    <div>
        <h1 class="h2 mb-1">Contact Messages</h1>
        <p class="text-muted mb-0">View and manage messages sent by visitors through the portfolio contact form.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: rgba(140, 255, 0, 0.1); border-color: rgba(140, 255, 0, 0.2); color: var(--green);">
                <i class="fa-solid fa-circle-check me-2"></i><?php echo htmlspecialchars($success_msg, ENT_QUOTES, 'UTF-8'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i><?php echo htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="dashboard-card">
            <h5>Inbox (<?php echo count($messages); ?> Messages)</h5>
            <hr style="border-color: var(--border);">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 5%">#</th>
                            <th scope="col" style="width: 20%">Sender</th>
                            <th scope="col" style="width: 50%">Message</th>
                            <th scope="col" style="width: 15%">Date Received</th>
                            <th scope="col" style="width: 10%" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($messages)): ?>
                            <?php foreach ($messages as $index => $msg): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo htmlspecialchars($msg->name, ENT_QUOTES, 'UTF-8'); ?></div>
                                        <a href="mailto:<?php echo htmlspecialchars($msg->email, ENT_QUOTES, 'UTF-8'); ?>" class="small text-info text-decoration-underline"><?php echo htmlspecialchars($msg->email, ENT_QUOTES, 'UTF-8'); ?></a>
                                    </td>
                                    <td>
                                        <div class="p-2 rounded small" style="background-color: rgba(255,255,255,0.015); border: 1px solid rgba(255,255,255,0.03); white-space: pre-wrap; max-height: 120px; overflow-y: auto;">
                                            <?php echo htmlspecialchars($msg->message, ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="small text-muted"><?php echo date('M d, Y', strtotime($msg->created_at)); ?><br><?php echo date('h:i A', strtotime($msg->created_at)); ?></span>
                                    </td>
                                    <td class="text-end">
                                        <a href="manage-messages.php?delete=<?php echo $msg->id; ?>" class="btn btn-sm btn-outline-danger" title="Delete Message" onclick="return confirm('Are you sure you want to delete this message?');"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fa-regular fa-envelope-open display-6 mb-3 d-block opacity-50"></i>
                                    Your inbox is empty. No messages received yet!
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'admin-footer.php'; ?>
