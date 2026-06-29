<?php
/**
 * Manage About Section (admin/manage-about.php)
 * Allows updating the about biography text.
 */
require_once '../config/db.php';
require_once 'admin-header.php';

$success_msg = '';
$error_msg = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';

    if (empty($content)) {
        $error_msg = 'About content cannot be empty.';
    } else {
        try {
            // Update record ID=1 (since we only have 1 about section)
            $stmt = $pdo->prepare("UPDATE about SET content = :content WHERE id = 1");
            $stmt->execute([
                ':content' => $content
            ]);
            $success_msg = 'About section updated successfully!';
        } catch (PDOException $e) {
            $error_msg = 'Database error. Please try again.';
        }
    }
}

// Fetch Current About Data
try {
    $stmt = $pdo->query("SELECT * FROM about WHERE id = 1");
    $about = $stmt->fetch();
} catch (PDOException $e) {
    $about = null;
}
?>

<div class="page-header">
    <div>
        <h1 class="h2 mb-1">Manage About Section</h1>
        <p class="text-muted mb-0">Edit the biography text that appears in your "About Me" section.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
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
            <form method="POST" action="manage-about.php">
                <div class="mb-4">
                    <label for="content" class="form-label">Biography Content</label>
                    <textarea class="form-control" id="content" name="content" rows="10" required><?php echo $about ? htmlspecialchars($about->content, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                    <div class="form-text text-muted">Use paragraphs to split your bio. HTML tags are not required; newlines will be converted automatically.</div>
                </div>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'admin-footer.php'; ?>
