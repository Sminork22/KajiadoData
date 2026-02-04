<?php include('includes/header.php'); ?>

<div class="hero-overlay"></div>

<div class="container-fluid px-4">
    <h1 class="hero-title mt-4">Dashboard</h1>
    <ol class="breadcrumb mb-4" style="background: transparent;">
        <li class="breadcrumb-item active text-light-muted">Dashboard</li>
    </ol>

    <div class="row">
        <!-- Admins -->
        <div class="col-xl-3 col-md-6">
            <div class="glass-panel text-white mb-4 p-3 text-center">
                <div class="card-body mb-2 fw-bold text-uppercase">Admins</div>
                <div class="d-flex align-items-center justify-content-between">
                    <a class="small text-info text-decoration-none stretched-link" href="admins.php">View Admin</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <div class="col-xl-3 col-md-6">
            <div class="glass-panel text-white mb-4 p-3 text-center">
                <div class="card-body mb-2 fw-bold text-uppercase">Categories</div>
                <div class="d-flex align-items-center justify-content-between">
                    <a class="small text-warning text-decoration-none stretched-link" href="categories.php">View Categories</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <!-- Uploads -->
        <div class="col-xl-3 col-md-6">
            <div class="glass-panel text-white mb-4 p-3 text-center">
                <div class="card-body mb-2 fw-bold text-uppercase">Uploads</div>
                <div class="d-flex align-items-center justify-content-between">
                    <a class="small text-success text-decoration-none stretched-link" href="kajiadofiles.php">View Uploads</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        
         <!-- Staff -->
         <div class="col-xl-3 col-md-6">
            <div class="glass-panel text-white mb-4 p-3 text-center">
                <div class="card-body mb-2 fw-bold text-uppercase">Staff</div>
                <div class="d-flex align-items-center justify-content-between">
                    <a class="small text-info text-decoration-none stretched-link" href="staff.php">View Staff</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
