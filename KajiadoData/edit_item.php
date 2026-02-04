<?php
include('includes/header.php');

if (!isset($_SESSION['loggedIn'])) {
    redirect('login.php', 'Login to continue');
}

if (!isset($_GET['id'])) {
    echo '<h4>No ID provided</h4>';
    exit;
}

$id = validate($_GET['id']);
$item = getById('data_items', $id);

if ($item['status'] != 200) {
    echo '<h4>Item not found</h4>';
    exit;
}

$data = $item['data'];

// Helper function definitions if not already in global scope (copied from dashboard for safety)
if (!function_exists('esc')) {
    function esc($string)
    {
        return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
    }
}
?>

<div class="hero-overlay"></div>

<main class="container py-4">
    <div class="row align-items-center justify-content-center">
        <div class="col-md-8">
            <div class="glass-card" style="max-width: 800px; margin: 0 auto;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="hero-title h4 mb-0">Edit Item</h2>
                    <a href="dashboard.php" class="btn btn-sm btn-secondary">Back</a>
                </div>

                <form action="edit_item_code.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo esc($data['title']); ?>"
                            required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control"
                                value="<?php echo esc($data['category']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Data Type</label>
                            <select name="data_type" class="form-select">
                                <option value="text" <?php echo $data['data_type'] == 'text' ? 'selected' : ''; ?>>Text
                                </option>
                                <option value="pdf" <?php echo $data['data_type'] == 'pdf' ? 'selected' : ''; ?>>PDF
                                </option>
                                <option value="image" <?php echo $data['data_type'] == 'image' ? 'selected' : ''; ?>
                                    >Image</option>
                                <option value="json" <?php echo $data['data_type'] == 'json' ? 'selected' : ''; ?>>JSON
                                </option>
                                <option value="other" <?php echo $data['data_type'] == 'other' ? 'selected' : ''; ?>
                                    >Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tags</label>
                        <input type="text" name="tags" class="form-control" value="<?php echo esc($data['tags']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control"
                            rows="4"><?php echo esc($data['content']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current File</label>
                        <?php if ($data['file_path']): ?>
                            <div class="mb-2">
                                <a href="<?php echo esc($data['file_path']); ?>" target="_blank" class="text-info">
                                    <?php echo basename($data['file_path']); ?>
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="text-light-muted">No file uploaded</div>
                        <?php endif; ?>

                        <label class="form-label mt-2">Replace File (Optional)</label>
                        <input type="file" name="file" class="form-control">
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-custom px-4">Update Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include('includes/footer.php'); ?>