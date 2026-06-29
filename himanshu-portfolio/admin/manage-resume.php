<?php
/**
 * Manage Resume (admin/manage-resume.php)
 * Handles uploading and replacing the professional resume PDF.
 */
require_once '../config/db.php';
require_once 'admin-header.php';

$success_msg = '';
$error_msg = '';

// Handle Resume Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['resume']['tmp_name'];
        $file_name = $_FILES['resume']['name'];
        $file_size = $_FILES['resume']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Validation
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file_tmp);
        finfo_close($finfo);

        if ($file_ext !== 'pdf' || $mime_type !== 'application/pdf') {
            $error_msg = 'Invalid file type. Only PDF files are allowed.';
        } elseif ($file_size > 10 * 1024 * 1024) { // 10MB Limit
            $error_msg = 'File size exceeds the 10MB limit.';
        } else {
            // Secure filename
            $new_filename = 'Himanshu_Dwivedi_Resume_' . time() . '.pdf';
            $upload_path = '../uploads/' . $new_filename;

            if (move_uploaded_file($file_tmp, $upload_path)) {
                try {
                    // Fetch old resume filename to delete it from disk
                    $stmt = $pdo->query("SELECT file_name FROM resume ORDER BY id DESC LIMIT 1");
                    $old_resume = $stmt->fetch();
                    if ($old_resume && !empty($old_resume->file_name)) {
                        $old_file_path = '../uploads/' . $old_resume->file_name;
                        if (file_exists($old_file_path)) {
                            unlink($old_file_path); // Delete old PDF
                        }
                    }

                    // Insert new resume record
                    // We can truncate the table first or just keep the latest
                    $pdo->query("TRUNCATE TABLE resume");
                    
                    $stmt = $pdo->prepare("INSERT INTO resume (file_name) VALUES (:file_name)");
                    $stmt->execute([':file_name' => $new_filename]);

                    $success_msg = 'Resume PDF uploaded and updated successfully!';
                } catch (PDOException $e) {
                    $error_msg = 'Database error. Failed to save resume record.';
                }
            } else {
                $error_msg = 'Failed to move uploaded file to destination.';
            }
        }
    } else {
        $error_msg = 'Please select a valid PDF file to upload.';
    }
}

// Fetch current active resume
try {
    $stmt = $pdo->query("SELECT * FROM resume ORDER BY id DESC LIMIT 1");
    $current_resume = $stmt->fetch();
} catch (PDOException $e) {
    $current_resume = null;
}
?>

<div class="page-header">
    <div>
        <h1 class="h2 mb-1">Manage Resume / CV</h1>
        <p class="text-muted mb-0">Upload and replace your professional resume PDF.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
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
            <h5>Upload Resume</h5>
            <hr style="border-color: var(--border);">

            <form method="POST" action="manage-resume.php" enctype="multipart/form-data">
                <div class="mb-4">
                    <label for="resume" class="form-label">Select Resume PDF</label>
                    <input type="file" class="form-control" id="resume" name="resume" accept="application/pdf" required>
                    <div class="form-text text-muted">Only PDF files are supported (Max 10MB). Uploading a new PDF will automatically delete and replace the old one.</div>
                </div>
                <button type="submit" class="btn btn-primary">Upload PDF</button>
            </form>
        </div>
    </div>

    <!-- Current Resume Status -->
    <div class="col-md-6">
        <div class="dashboard-card">
            <h5>Current Active Resume</h5>
            <hr style="border-color: var(--border);">

            <?php if ($current_resume): ?>
                <div class="p-3 rounded mb-3" style="background-color: rgba(255,255,255,0.02); border: 1px solid var(--border);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="fs-1 text-danger">
                            <i class="fa-solid fa-file-pdf"></i>
                        </div>
                        <div style="min-width: 0;">
                            <h6 class="mb-1 text-truncate"><?php echo htmlspecialchars($current_resume->file_name, ENT_QUOTES, 'UTF-8'); ?></h6>
                            <span class="small text-muted">Uploaded on: <?php echo date('F d, Y - h:i A', filemtime('../uploads/' . $current_resume->file_name)); ?></span>
                        </div>
                    </div>
                </div>
                <a href="../uploads/<?php echo htmlspecialchars($current_resume->file_name, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" class="btn btn-sm btn-outline-info">
                    <i class="fa-solid fa-eye me-1"></i> View PDF
                </a>
            <?php else: ?>
                <div class="alert alert-warning py-3 mb-0" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>No resume uploaded yet. Please upload one using the form.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'admin-footer.php'; ?>
