<?php
include('config/function.php');

if (!isset($_SESSION['loggedIn'])) {
    redirect('login.php', 'Login to continue');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = validate($_POST['id']);
    $title = validate($_POST['title']);
    $category = validate($_POST['category']);
    $dataType = validate($_POST['data_type']);
    $tags = validate($_POST['tags']);
    $content = validate($_POST['content']);

    // Get current item to handle file replacement
    $currentItem = getById('data_items', $id);
    if ($currentItem['status'] != 200) {
        redirect('dashboard.php', 'Item not found');
    }

    $filePath = $currentItem['data']['file_path'];

    // Handle File Upload
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $uploadDir = 'assets/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . basename($_FILES['file']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
            // Optional: Delete old file if exists
            if ($filePath && file_exists($filePath)) {
                // unlink($filePath); // Uncomment to enable deletion of old files
            }
            $filePath = $targetFile;
        } else {
            redirect('edit_item.php?id=' . $id, 'File upload failed');
            exit;
        }
    }

    $query = "UPDATE data_items SET 
                title='$title', 
                category='$category', 
                data_type='$dataType', 
                tags='$tags', 
                content='$content', 
                file_path='$filePath' 
              WHERE id='$id'";

    $result = mysqli_query($conn, $query);

    if ($result) {
        redirect('dashboard.php', 'Item updated successfully');
    } else {
        redirect('edit_item.php?id=' . $id, 'Something went wrong: ' . mysqli_error($conn));
    }
} else {
    redirect('dashboard.php', 'Invalid request');
}
