<?php
include('config/function.php');

if (!isset($_SESSION['loggedIn'])) {
    redirect('login.php', 'Login to continue');
}

if (isset($_GET['id'])) {
    $id = validate($_GET['id']);

    // Optional: Check if the user owns the item or is admin before deleting
    // For now, assuming any logged-in user can delete

    $query = "DELETE FROM data_items WHERE id='$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        redirect('dashboard.php', 'Item deleted successfully');
    } else {
        redirect('dashboard.php', 'Something went wrong: ' . mysqli_error($conn));
    }
} else {
    redirect('dashboard.php', 'No ID provided');
}
