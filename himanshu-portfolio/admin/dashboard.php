<?php
/**
 * Admin Dashboard Overview (admin/dashboard.php)
 * Displays key metrics and statistics.
 */
require_once '../config/db.php';
require_once 'admin-header.php';

// Fetch Statistics
$projects_count = 0;
$skills_count = 0;
$messages_count = 0;

try {
    // 1. Projects Count
    $proj_stmt = $pdo->query("SELECT COUNT(*) FROM projects");
    $projects_count = $proj_stmt->fetchColumn();

    // 2. Skills Count
    $skills_stmt = $pdo->query("SELECT COUNT(*) FROM skills");
    $skills_count = $skills_stmt->fetchColumn();

    // 3. Messages Count
    $msg_stmt = $pdo->query("SELECT COUNT(*) FROM contacts");
    $messages_count = $msg_stmt->fetchColumn();

} catch (PDOException $e) {
    // Silently fail or log
}
?>

<div class="page-header">
    <div>
        <h1 class="h2 mb-1">Dashboard Overview</h1>
        <p class="text-muted mb-0">Welcome back, Himanshu! Here is the current status of your portfolio.</p>
    </div>
</div>

<div class="row">
    <!-- Projects Stat Card -->
    <div class="col-md-4">
        <div class="dashboard-card" style="border-left: 4px solid var(--green);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase small">Total Projects</h6>
                    <h3 class="display-6 fw-bold mb-0"><?php echo (int)$projects_count; ?></h3>
                </div>
                <div class="fs-1 text-success opacity-75">
                    <i class="fa-solid fa-laptop-code"></i>
                </div>
            </div>
            <a href="manage-projects.php" class="btn btn-sm btn-outline-success mt-3" style="color: var(--green); border-color: var(--green);">Manage Projects</a>
        </div>
    </div>

    <!-- Skills Stat Card -->
    <div class="col-md-4">
        <div class="dashboard-card" style="border-left: 4px solid var(--cyan);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase small">Core Technologies</h6>
                    <h3 class="display-6 fw-bold mb-0"><?php echo (int)$skills_count; ?></h3>
                </div>
                <div class="fs-1 text-info opacity-75">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
            </div>
            <a href="manage-skills.php" class="btn btn-sm btn-outline-info mt-3" style="color: var(--cyan); border-color: var(--cyan);">Manage Skills</a>
        </div>
    </div>

    <!-- Messages Stat Card -->
    <div class="col-md-4">
        <div class="dashboard-card" style="border-left: 4px solid #ffd166;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase small">Contact Messages</h6>
                    <h3 class="display-6 fw-bold mb-0"><?php echo (int)$messages_count; ?></h3>
                </div>
                <div class="fs-1 text-warning opacity-75">
                    <i class="fa-solid fa-envelope"></i>
                </div>
            </div>
            <a href="manage-messages.php" class="btn btn-sm btn-outline-warning mt-3" style="color: #ffd166; border-color: #ffd166;">View Messages</a>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="dashboard-card">
            <h5 class="mb-3"><i class="fa-solid fa-circle-info me-2 text-info"></i>Quick Editing Guide</h5>
            <p>This admin panel allows you to manage all aspects of your portfolio website dynamically:</p>
            <ul>
                <li><strong>Manage Hero</strong>: Change your name heading and the subheading text that appears in the first section of your site.</li>
                <li><strong>Manage About</strong>: Edit the biography text shown under "About Me".</li>
                <li><strong>Manage Skills</strong>: Add your technical skills and their proficiency percentage. They will be rendered as progress bars.</li>
                <li><strong>Manage Projects</strong>: Upload your projects, add their tech stack badges, github links, and demo links.</li>
                <li><strong>Manage Resume</strong>: Upload your latest resume PDF. The "Download CV" button on the frontend will always fetch this latest PDF.</li>
                <li><strong>View Messages</strong>: Check who filled out your contact form. All submissions are saved securely.</li>
            </ul>
        </div>
    </div>
</div>

<?php require_once 'admin-footer.php'; ?>
