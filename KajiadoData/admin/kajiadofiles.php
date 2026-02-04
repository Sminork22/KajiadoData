<?php include ('includes/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">
                Kajiado County Files
                <a href="kfiles-create.php" class="btn btn-primary float-end">Add Files</a>
            </h4>
        </div>
        <div class="card-body">
            <?php alertMessage(); ?>

            <?php
            $kfiles = getAll('kfiles');

            if (!$kfiles) {
                echo '<h4>Something Went Wrong!</h4>';
                return false;
            }

            if (mysqli_num_rows($kfiles) > 0) {
            ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Preview</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>View / Print</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kfiles as $Item): ?>
                                <tr>
                                    <td><?= $Item['id'] ?></td>

                                    <td>
                                        <?php
                                        $filePath = "../" . $Item['image'];
                                        $fileExt = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

                                        // Show a thumbnail for images, or an icon for other file types
                                        if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                                            echo "<img src='$filePath' style='width:60px;height:60px;border-radius:4px;' alt='Image for {$Item['name']}'>";
                                        } elseif ($fileExt == 'pdf') {
                                            echo "<a href='$filePath' target='_blank' class='btn btn-outline-danger btn-sm'>PDF File</a>";
                                        } elseif (in_array($fileExt, ['doc', 'docx'])) {
                                            echo "<a href='$filePath' target='_blank' class='btn btn-outline-secondary btn-sm'>Word File</a>";
                                        } elseif (in_array($fileExt, ['xls', 'xlsx'])) {
                                            echo "<a href='$filePath' target='_blank' class='btn btn-outline-success btn-sm'>Excel File</a>";
                                        } else {
                                            echo "<a href='$filePath' target='_blank' class='btn btn-outline-dark btn-sm'>View File</a>";
                                        }
                                        ?>
                                    </td>

                                    <td><?= $Item['name'] ?></td>

                                    <td>
                                        <?php
                                        if ($Item['status'] == 1) {
                                            echo '<span class="badge bg-danger">Hidden</span>';
                                        } else {
                                            echo '<span class="badge bg-primary">Visible</span>';
                                        }
                                        ?>
                                    </td>

                                    <td>
                                        <a href="<?= $filePath; ?>" target="_blank" class="btn btn-info btn-sm">Open in Browser</a>
                                    </td>

                                    <td>
                                        <a href="kfiles-edit.php?id=<?= $Item['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                                        <a href="kfiles-delete.php?id=<?= $Item['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php
            } else {
                echo '<h4 class="mb-0">No Record Found</h4>';
            }
            ?>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
