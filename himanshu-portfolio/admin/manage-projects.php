<?php
/**
 * Manage Projects Section (admin/manage-projects.php)
 * Handles CRUD operations for portfolio projects, including secure file uploads and image removal.
 */
require_once '../config/db.php';
require_once 'admin-header.php';

$success_msg = '';
$error_msg = '';

$edit_mode = false;
$edit_id = '';
$edit_title = '';
$edit_description = '';
$edit_tech_stack = '';
$edit_github_link = '';
$edit_live_link = '';
$edit_image = '';

// Handle Delete Request
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    try {
        // Fetch project to get image filename for deletion
        $stmt = $pdo->prepare("SELECT image FROM projects WHERE id = :id");
        $stmt->execute([':id' => $delete_id]);
        $project = $stmt->fetch();
        
        if ($project && !empty($project->image)) {
            $image_path = '../uploads/' . $project->image;
            if (file_exists($image_path)) {
                unlink($image_path); // Delete file from disk
            }
        }

        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM projects WHERE id = :id");
        $stmt->execute([':id' => $delete_id]);
        $success_msg = 'Project deleted successfully!';
    } catch (PDOException $e) {
        $error_msg = 'Failed to delete project.';
    }
}

// Handle Add / Edit Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $tech_stack = isset($_POST['tech_stack']) ? trim($_POST['tech_stack']) : '';
    $github_link = isset($_POST['github_link']) ? trim($_POST['github_link']) : '';
    $live_link = isset($_POST['live_link']) ? trim($_POST['live_link']) : '';
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    $remove_image = isset($_POST['remove_image']) ? true : false;
    $image_filename = null;

    if (empty($title) || empty($description) || empty($tech_stack)) {
        $error_msg = 'Title, Description, and Tech Stack are required.';
    } else {
        // Handle Image Removal
        if ($id > 0 && $remove_image) {
            try {
                $stmt = $pdo->prepare("SELECT image FROM projects WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $old_proj = $stmt->fetch();
                if ($old_proj && !empty($old_proj->image)) {
                    $old_image_path = '../uploads/' . $old_proj->image;
                    if (file_exists($old_image_path)) {
                        unlink($old_image_path); // Remove file from disk
                    }
                }
                
                // Set image to NULL in database
                $stmt = $pdo->prepare("UPDATE projects SET image = NULL WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $success_msg = 'Image removed successfully!';
            } catch (PDOException $e) {
                $error_msg = 'Failed to remove image from database.';
            }
        }

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['image']['tmp_name'];
            $file_name = $_FILES['image']['name'];
            $file_size = $_FILES['image']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            $allowed_exts = ['jpg', 'jpeg', 'png', 'svg', 'webp'];
            $allowed_mimes = ['image/jpeg', 'image/png', 'image/svg+xml', 'image/webp'];
            
            // Validate extension and mime type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $file_tmp);
            finfo_close($finfo);

            if (!in_array($file_ext, $allowed_exts) || !in_array($mime_type, $allowed_mimes)) {
                $error_msg = 'Invalid image type. Only JPG, PNG, SVG, and WEBP are allowed.';
            } elseif ($file_size > 5 * 1024 * 1024) { // 5MB Limit
                $error_msg = 'Image size exceeds the 5MB limit.';
            } else {
                // Generate a unique filename to prevent overwriting
                $image_filename = uniqid('proj_', true) . '.' . $file_ext;
                $upload_path = '../uploads/' . $image_filename;
                
                if (!move_uploaded_file($file_tmp, $upload_path)) {
                    $error_msg = 'Failed to save uploaded image.';
                    $image_filename = null;
                }
            }
        }

        // If no upload errors, proceed to DB insert/update
        if (empty($error_msg)) {
            try {
                if ($id > 0) {
                    // Edit Mode
                    if ($image_filename !== null) {
                        // If new image is uploaded, delete the old image first (if not already deleted via remove_image)
                        if (!$remove_image) {
                            $stmt = $pdo->prepare("SELECT image FROM projects WHERE id = :id");
                            $stmt->execute([':id' => $id]);
                            $old_proj = $stmt->fetch();
                            if ($old_proj && !empty($old_proj->image)) {
                                $old_image_path = '../uploads/' . $old_proj->image;
                                if (file_exists($old_image_path)) {
                                    unlink($old_image_path);
                                }
                            }
                        }

                        // Update with new image
                        $stmt = $pdo->prepare("UPDATE projects SET title = :title, description = :description, image = :image, tech_stack = :tech_stack, github_link = :github_link, live_link = :live_link WHERE id = :id");
                        $stmt->execute([
                            ':title'        => $title,
                            ':description'  => $description,
                            ':image'        => $image_filename,
                            ':tech_stack'   => $tech_stack,
                            ':github_link'  => $github_link,
                            ':live_link'    => $live_link,
                            ':id'           => $id
                        ]);
                    } else {
                        // Update without changing image (unless we just removed it)
                        $sql = "UPDATE projects SET title = :title, description = :description, tech_stack = :tech_stack, github_link = :github_link, live_link = :live_link WHERE id = :id";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([
                            ':title'        => $title,
                            ':description'  => $description,
                            ':tech_stack'   => $tech_stack,
                            ':github_link'  => $github_link,
                            ':live_link'    => $live_link,
                            ':id'           => $id
                        ]);
                    }
                    $success_msg = 'Project updated successfully!';
                } else {
                    // Add Mode
                    $stmt = $pdo->prepare("INSERT INTO projects (title, description, image, tech_stack, github_link, live_link) VALUES (:title, :description, :image, :tech_stack, :github_link, :live_link)");
                    $stmt->execute([
                        ':title'        => $title,
                        ':description'  => $description,
                        ':image'        => $image_filename,
                        ':tech_stack'   => $tech_stack,
                        ':github_link'  => $github_link,
                        ':live_link'    => $live_link
                    ]);
                    $success_msg = 'Project added successfully!';
                }
                
                // Clear form inputs on success
                if (!$edit_mode) {
                    $title = $description = $tech_stack = $github_link = $live_link = '';
                } else {
                    // Refresh edit details
                    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = :id");
                    $stmt->execute([':id' => $id]);
                    $project = $stmt->fetch();
                    if ($project) {
                        $edit_title = $project->title;
                        $edit_description = $project->description;
                        $edit_tech_stack = $project->tech_stack;
                        $edit_github_link = $project->github_link;
                        $edit_live_link = $project->live_link;
                        $edit_image = $project->image;
                    }
                }
            } catch (PDOException $e) {
                $error_msg = 'Database error: ' . $e->getMessage();
            }
        }
    }
}

// Handle Edit Trigger
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = :id");
        $stmt->execute([':id' => $edit_id]);
        $project = $stmt->fetch();
        if ($project) {
            $edit_mode = true;
            $edit_title = $project->title;
            $edit_description = $project->description;
            $edit_tech_stack = $project->tech_stack;
            $edit_github_link = $project->github_link;
            $edit_live_link = $project->live_link;
            $edit_image = $project->image;
        }
    } catch (PDOException $e) {
        // Fail silently
    }
}

// Fetch all projects for listing
try {
    $stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    $projects = [];
}
?>

<div class="page-header">
    <div>
        <h1 class="h2 mb-1">Manage Projects</h1>
        <p class="text-muted mb-0">Add, edit, or delete projects displayed in your portfolio.</p>
    </div>
</div>

<div class="row">
    <!-- Project Form (Add/Edit) -->
    <div class="col-md-5 mb-4">
        <div class="dashboard-card">
            <h5><?php echo $edit_mode ? 'Edit Project' : 'Add New Project'; ?></h5>
            <hr style="border-color: var(--border);">
            
            <form method="POST" action="manage-projects.php" enctype="multipart/form-data">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label for="title" class="form-label">Project Title</label>
                    <input type="text" class="form-control" id="title" name="title" required placeholder="e.g., PrepWithHD" value="<?php echo $edit_mode ? htmlspecialchars($edit_title, ENT_QUOTES, 'UTF-8') : ''; ?>">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required placeholder="Describe what the project does..." ><?php echo $edit_mode ? htmlspecialchars($edit_description, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="tech_stack" class="form-label">Tech Stack (comma-separated)</label>
                    <input type="text" class="form-control" id="tech_stack" name="tech_stack" required placeholder="e.g., PHP, MySQL, Bootstrap" value="<?php echo $edit_mode ? htmlspecialchars($edit_tech_stack, ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <div class="form-text text-muted">Separate technologies with commas.</div>
                </div>

                <div class="mb-3">
                    <label for="github_link" class="form-label">GitHub Repository Link</label>
                    <input type="url" class="form-control" id="github_link" name="github_link" placeholder="https://github.com/..." value="<?php echo $edit_mode ? htmlspecialchars($edit_github_link, ENT_QUOTES, 'UTF-8') : ''; ?>">
                </div>

                <div class="mb-3">
                    <label for="live_link" class="form-label">Live Demo Link</label>
                    <input type="text" class="form-control" id="live_link" name="live_link" placeholder="e.g., https://your-site.com/ or #home" value="<?php echo $edit_mode ? htmlspecialchars($edit_live_link, ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <div class="form-text text-muted">Leave empty if it is under development.</div>
                </div>

                <div class="mb-4">
                    <label for="image" class="form-label">Project Preview Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <div class="form-text text-muted">Supported: JPG, PNG, SVG, WEBP (Max 5MB).</div>
                    <?php if ($edit_mode && !empty($edit_image)): ?>
                        <div class="mt-3 p-2 rounded" style="background-color: rgba(255,255,255,0.02); border: 1px solid var(--border);">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1">
                                <label class="form-check-label text-warning small" for="remove_image">
                                    <i class="fa-solid fa-trash me-1"></i> Remove current image (revert to default SVG)
                                </label>
                            </div>
                            <div class="mt-2 small text-info">
                                Current image: <code><?php echo htmlspecialchars($edit_image, ENT_QUOTES, 'UTF-8'); ?></code>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary w-100"><?php echo $edit_mode ? 'Update Project' : 'Add Project'; ?></button>
                <?php if ($edit_mode): ?>
                    <a href="manage-projects.php" class="btn btn-sm btn-outline-secondary w-100 mt-2" style="color: #a7b8ad; border-color: var(--border);">Cancel Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Projects List -->
    <div class="col-md-7">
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
            <h5>Projects List</h5>
            <hr style="border-color: var(--border);">
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 15%">Image</th>
                            <th scope="col" style="width: 35%">Title</th>
                            <th scope="col" style="width: 30%">Tech Stack</th>
                            <th scope="col" style="width: 20%" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($projects)): ?>
                            <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($project->image) && file_exists('../uploads/' . $project->image)): ?>
                                            <img src="../uploads/<?php echo htmlspecialchars($project->image, ENT_QUOTES, 'UTF-8'); ?>" alt="" style="width: 50px; height: 35px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border);" />
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Default SVG</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($project->title, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <span class="small text-muted"><?php echo htmlspecialchars($project->tech_stack, ENT_QUOTES, 'UTF-8'); ?></span>
                                    </td>
                                    <td class="text-end">
                                        <a href="manage-projects.php?edit=<?php echo $project->id; ?>" class="btn btn-sm btn-outline-info me-1" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                        <a href="manage-projects.php?delete=<?php echo $project->id; ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this project?');"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">No projects added yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'admin-footer.php'; ?>
