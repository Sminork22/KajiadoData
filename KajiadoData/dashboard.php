<?php
include('includes/header.php');

if (!isset($_SESSION['loggedIn'])) {
    redirect('login.php', 'Login to continue');
}

$user = $_SESSION['loggedInUser']['name'] ?? 'User';

// Helper for file icon (missing function)
if (!function_exists('fileIcon')) {
    function fileIcon($path)
    {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        return '<span class="badge bg-secondary">' . strtoupper($ext) . '</span>';
    }
}

// Helper for escaping output (missing function)
if (!function_exists('esc')) {
    function esc($string)
    {
        return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
    }
}

$items = [];
$result = getAll('data_items');
if ($result && mysqli_num_rows($result) > 0) {
    foreach ($result as $row) {
        $items[] = $row;
    }
}
?>
<div class="hero-overlay"></div>

<main class="container py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <?php alertMessage(); ?>
        </div>
    </div>

    <!-- Search Section -->
    <section class="glass-panel mb-4">
        <form action="" method="GET" class="d-flex gap-2">
            <input type="text" class="form-control" name="search" placeholder="Search items..."
                value="<?php echo isset($_GET['search']) ? esc($_GET['search']) : ''; ?>">
            <button class="btn btn-primary" type="submit">Search</button>
        </form>
    </section>


    <!-- Add Item Section -->
    <section class="glass-panel mb-4">
        <h2 class="hero-title h4 mb-4">Add New Item</h2>
        <form action="add_item.php" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Data Type</label>
                    <select name="data_type" class="form-select">
                        <option value="text">Text</option>
                        <option value="pdf">PDF</option>
                        <option value="image">Image</option>
                        <option value="json">JSON</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tags</label>
                    <input type="text" name="tags" class="form-control" placeholder="comma, separated">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">File Upload</label>
                    <input type="file" name="file" class="form-control">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Content (Description)</label>
                    <textarea name="content" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <input type="hidden" name="owner" value="<?php echo esc($user); ?>">
            <div class="text-end">
                <button type="submit" class="btn btn-custom px-4">Add Item</button>
            </div>
        </form>
    </section>


    <!-- Results Section -->
    <section class="glass-panel">
        <h2 class="hero-title h4 mb-4">Repository Items (<?php echo count($items); ?>)</h2>
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Tags</th>
                        <th>Owner</th>
                        <th>File</th>
                        <th>When</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $it): ?>
                        <tr>
                            <td><?php echo $it['id']; ?></td>
                            <td><?php echo esc($it['title']); ?></td>
                            <td><?php echo esc($it['category']); ?></td>
                            <td><span class="badge bg-secondary"><?php echo esc($it['data_type']); ?></span></td>
                            <td><?php echo esc($it['tags']); ?></td>
                            <td><?php echo esc($it['owner']); ?></td>
                            <td>
                                <?php if ($it['file_path']): ?>
                                    <a target="_blank" href="<?php echo esc($it['file_path']); ?>" class="text-decoration-none">
                                        <?php echo fileIcon($it['file_path']); ?>
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td><?php echo esc($it['created_at']); ?></td>
                            <td>
                                <a href="edit_item.php?id=<?php echo $it['id']; ?>"
                                    class="btn btn-sm btn-outline-info me-1">Edit</a>
                                <a href="delete_item.php?id=<?php echo $it['id']; ?>" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>

</html>