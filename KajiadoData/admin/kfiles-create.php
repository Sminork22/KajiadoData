<?php include ('includes/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Upload Files
                <a href="kfiles.php" class="btn btn-primary float-end">Back</a>
            </h4>
        </div>

        <div class="card-body">
            <?php alertMessage(); ?>
            <form action="code.php" method="POST" enctype="multipart/form-data">
                <div class="row">

                    <div class="col-md-12 mb-3">
                        <label>Select Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">Select Category</option>
                            <?php
                            $categories = getAll('categories');
                            if ($categories) {
                                if (mysqli_num_rows($categories) > 0) {
                                    foreach ($categories as $cateItem) {
                                        echo '<option value="' . $cateItem['id'] . '">' . $cateItem['name'] . '</option>';
                                    }
                                } else {
                                    echo '<option value="">No Categories found.</option>';
                                }
                            } else {
                                echo '<option value="">Something Went Wrong.</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="">Uploaded File Name *</label>
                        <input type="text" name="name" required class="form-control"/>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="">Description *</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="">Type *</label>
                        <input type="text" name="type" required class="form-control"/>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="">Owner *</label>
                        <input type="text" name="owner" required class="form-control"/>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="">Image *</label>
                        <input type="file" name="image" class="form-control"/>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Status (Unchecked = Visible, Checked = Hidden)</label><br/>
                        <input type="checkbox" name="status" style="width:30px;height:30px;">
                    </div>

                    <div class="col-md-6 mb-3 text-end">
                        <button type="submit" name="saveKfile" class="btn btn-primary">Save</button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
