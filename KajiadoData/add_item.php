<?php
include('config/function.php');

if (!isset($_SESSION['loggedIn'])) {
    redirect('login.php', 'Login to continue');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = validate($_POST['title']);
    $category = validate($_POST['category']);
    $dataType = validate($_POST['data_type']);
    $tags = validate($_POST['tags']);
    $content = validate($_POST['content']);
    $owner = validate($_POST['owner']);

    $filePath = null;

    // Handle File Upload
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $uploadDir = 'assets/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . basename($_FILES['file']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
            $filePath = $targetFile;
        } else {
            redirect('dashboard.php', 'File upload failed');
            exit;
        }
    }

    $query = "INSERT INTO data_items (title, category, data_type, tags, content, owner, file_path) 
              VALUES ('$title', '$category', '$dataType', '$tags', '$content', '$owner', '$filePath')";

    $result = mysqli_query($conn, $query);

    if ($result) {
        redirect('dashboard.php', 'Item added successfully');
    } else {
        redirect('dashboard.php', 'Something went wrong: ' . mysqli_error($conn));
    }
} else {
    redirect('dashboard.php', 'Invalid request');
}
