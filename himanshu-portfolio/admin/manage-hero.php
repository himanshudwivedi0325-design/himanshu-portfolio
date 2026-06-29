<?php
/**
 * Manage Hero Section (admin/manage-hero.php)
 * Allows updating the hero headline and sub-headline.
 */
require_once '../config/db.php';
require_once 'admin-header.php';

$success_msg = '';
$error_msg = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $heading = isset($_POST['heading']) ? trim($_POST['heading']) : '';
    $subheading = isset($_POST['subheading']) ? trim($_POST['subheading']) : '';

    if (empty($heading) || empty($subheading)) {
        $error_msg = 'All fields are required.';
    } else {
        try {
            // Update record ID=1 (since we only have 1 hero section)
            $stmt = $pdo->prepare("UPDATE hero SET heading = :heading, subheading = :subheading WHERE id = 1");
            $stmt->execute([
                ':heading' => $heading,
                ':subheading' => $subheading
            ]);
            $success_msg = 'Hero section updated successfully!';
        } catch (PDOException $e) {
            $error_msg = 'Database error. Please try again.';
        }
    }
}

// Fetch Current Hero Data
try {
    $stmt = $pdo->query("SELECT * FROM hero WHERE id = 1");
    $hero = $stmt->fetch();
} catch (PDOException $e) {
    $hero = null;
}
?>

<div class="page-header">
    <div>
        <h1 class="h2 mb-1">Manage Hero Section</h1>
        <p class="text-muted mb-0">Update your hero heading and description.</p>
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
            <form method="POST" action="manage-hero.php">
                <div class="mb-3">
                    <label for="heading" class="form-label">Hero Title / Heading</label>
                    <input type="text" class="form-control" id="heading" name="heading" required value="<?php echo $hero ? htmlspecialchars($hero->heading, ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <div class="form-text text-muted">Usually your name (e.g., Himanshu Dwivedi)</div>
                </div>
                <div class="mb-4">
                    <label for="subheading" class="form-label">Hero Subheading / Description</label>
                    <textarea class="form-control" id="subheading" name="subheading" rows="4" required><?php echo $hero ? htmlspecialchars($hero->subheading, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                    <div class="form-text text-muted">A short intro about your studies and goals.</div>
                </div>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'admin-footer.php'; ?>
