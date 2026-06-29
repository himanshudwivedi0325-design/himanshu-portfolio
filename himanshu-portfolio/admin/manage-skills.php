<?php
/**
 * Manage Skills Section (admin/manage-skills.php)
 * Handles CRUD operations for technical skills.
 */
require_once '../config/db.php';
require_once 'admin-header.php';

$success_msg = '';
$error_msg = '';

$edit_mode = false;
$edit_id = '';
$edit_name = '';
$edit_percentage = '';

// Handle Delete Request
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM skills WHERE id = :id");
        $stmt->execute([':id' => $delete_id]);
        $success_msg = 'Skill deleted successfully!';
    } catch (PDOException $e) {
        $error_msg = 'Failed to delete skill.';
    }
}

// Handle Add / Edit Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $skill_name = isset($_POST['skill_name']) ? trim($_POST['skill_name']) : '';
    $percentage = isset($_POST['percentage']) ? (int)$_POST['percentage'] : 0;
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if (empty($skill_name) || $percentage < 0 || $percentage > 100) {
        $error_msg = 'Please enter a valid skill name and percentage (0-100).';
    } else {
        try {
            if ($id > 0) {
                // Edit mode
                $stmt = $pdo->prepare("UPDATE skills SET skill_name = :skill_name, percentage = :percentage WHERE id = :id");
                $stmt->execute([
                    ':skill_name' => $skill_name,
                    ':percentage' => $percentage,
                    ':id'         => $id
                ]);
                $success_msg = 'Skill updated successfully!';
            } else {
                // Add mode
                $stmt = $pdo->prepare("INSERT INTO skills (skill_name, percentage) VALUES (:skill_name, :percentage)");
                $stmt->execute([
                    ':skill_name' => $skill_name,
                    ':percentage' => $percentage
                ]);
                $success_msg = 'Skill added successfully!';
            }
        } catch (PDOException $e) {
            $error_msg = 'Database error. Please try again.';
        }
    }
}

// Handle Edit Trigger
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM skills WHERE id = :id");
        $stmt->execute([':id' => $edit_id]);
        $skill = $stmt->fetch();
        if ($skill) {
            $edit_mode = true;
            $edit_name = $skill->skill_name;
            $edit_percentage = $skill->percentage;
        }
    } catch (PDOException $e) {
        // Fail silently
    }
}

// Fetch all skills for listing
try {
    $stmt = $pdo->query("SELECT * FROM skills ORDER BY percentage DESC");
    $skills = $stmt->fetchAll();
} catch (PDOException $e) {
    $skills = [];
}
?>

<div class="page-header">
    <div>
        <h1 class="h2 mb-1">Manage Skills</h1>
        <p class="text-muted mb-0">Add, edit, or delete technical skills shown on your portfolio.</p>
    </div>
</div>

<div class="row">
    <!-- Skills Form (Left Column) -->
    <div class="col-md-4 mb-4">
        <div class="dashboard-card">
            <h5><?php echo $edit_mode ? 'Edit Skill' : 'Add New Skill'; ?></h5>
            <hr style="border-color: var(--border);">
            
            <form method="POST" action="manage-skills.php">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label for="skill_name" class="form-label">Skill Name</label>
                    <input type="text" class="form-control" id="skill_name" name="skill_name" required placeholder="e.g., PHP" value="<?php echo htmlspecialchars($edit_name, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                
                <div class="mb-4">
                    <label for="percentage" class="form-label">Proficiency Percentage (%)</label>
                    <input type="number" class="form-control" id="percentage" name="percentage" required min="0" max="100" placeholder="e.g., 85" value="<?php echo htmlspecialchars($edit_percentage, ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="form-text text-muted">Value between 0 and 100.</div>
                </div>

                <button type="submit" class="btn btn-primary w-100"><?php echo $edit_mode ? 'Update Skill' : 'Add Skill'; ?></button>
                <?php if ($edit_mode): ?>
                    <a href="manage-skills.php" class="btn btn-sm btn-outline-secondary w-100 mt-2" style="color: #a7b8ad; border-color: var(--border);">Cancel Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Skills List (Right Column) -->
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
            <h5>Technical Skills List</h5>
            <hr style="border-color: var(--border);">
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 10%">#</th>
                            <th scope="col" style="width: 50%">Skill Name</th>
                            <th scope="col" style="width: 20%">Proficiency</th>
                            <th scope="col" style="width: 20%" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($skills)): ?>
                            <?php foreach ($skills as $index => $skill): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($skill->skill_name, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px; background-color: rgba(255,255,255,0.1);">
                                                <div class="progress-bar" role="progressbar" style="width: <?php echo $skill->percentage; ?>%; background-color: var(--cyan);" aria-valuenow="<?php echo $skill->percentage; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small"><?php echo $skill->percentage; ?>%</span>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <a href="manage-skills.php?edit=<?php echo $skill->id; ?>" class="btn btn-sm btn-outline-info me-1" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                        <a href="manage-skills.php?delete=<?php echo $skill->id; ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this skill?');"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">No skills added yet. Add one on the left!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'admin-footer.php'; ?>
