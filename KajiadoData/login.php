<?php include('includes/header.php');

if (isset($_SESSION['loggedIn'])) {
    ?>
    <script>window.location.href = 'index.php';</script>
    <?php
}

?>


<div class="hero-overlay"></div>

<div class="container hero-container">
    <div class="glass-card">
        <?php alertMessage(); ?>

        <h4 class="login-title">Sign In</h4>

        <form action="login-code.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password"
                    required />
            </div>
            <div class="my-3">
                <button type="submit" name="loginBtn" class="btn btn-custom">
                    Sign In
                </button>
            </div>
        </form>
    </div>
</div>
<?php include('includes/footer.php'); ?>