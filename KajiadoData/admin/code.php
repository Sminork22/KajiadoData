<?php
include('../config/function.php');

// ===================== ADD NEW ADMIN =====================
if(isset($_POST['saveAdmin']))
{
    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $phone = validate($_POST['phone']);
    $is_ban = isset($_POST['is_ban']) ? 1 : 0;

    if($name != '' && $email != '' && $password != ''){
        
        // Check if email already exists
        $emailCheck = mysqli_query($conn,"SELECT * FROM admins WHERE email='$email'");
        if($emailCheck && mysqli_num_rows($emailCheck) > 0){
            redirect('admins-create.php', 'Email Already Used by another User');
        }

        // Hash password
        $bcrypt_password = password_hash($password, PASSWORD_BCRYPT);

        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $bcrypt_password,
            'phone' => $phone,
            'is_ban' => $is_ban,
        ];

        $result = insert('admins',$data);

        if($result){
            redirect('admins.php', 'Admin Created Successfully!'); 
        } else {
            redirect('admins-create.php', 'Something Went Wrong!'); 
        }

    } else {
        redirect('admins-create.php', 'Please Fill Required fields');
    }
}


// ===================== UPDATE EXISTING ADMIN =====================
if(isset($_POST['updateAdmin']))
{
    $adminId = validate($_POST['adminId']);

    // Fetch existing admin data
    $adminData = getById('admins',$adminId);
    if($adminData['status'] != 200){
        redirect('admins-edit.php?id='.$adminId,'Admin not found.');
    }

    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $phone = validate($_POST['phone']);
    $is_ban = isset($_POST['is_ban']) ? 1 : 0;


    if($name != '' && $email != '' )
    {
        // If password provided, hash new one; otherwise keep old one
        if($password != ''){
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        } else {
            $hashedPassword = $adminData['data']['password'];  
        }

        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'phone' => $phone,
            'is_ban' => $is_ban,
        ];

        $result = update('admins', $adminId, $data);

        if($result){
            redirect('admins-edit.php?id='.$adminId, 'Admin Updated Successfully!'); 
        } else {
            redirect('admins-edit.php?id='.$adminId, 'Something Went Wrong!'); 
        }
    }
    else
    {
        redirect('admins-edit.php?id='.$adminId, 'Please Fill Required fields');
    }
}

if(isset($_POST['saveCategory']))
    {
        $name = validate($_POST['name']);
        $description = validate($_POST['status']);
        $status = isset($_POST['status']) == true ? 1:0;


         $data = [
            'name' => $name,
            'description' => $description,
            'status' => $status,
        ];

        $result = insert('categories',$data);

        if($result){
            redirect('categories.php', 'Category Created Successfully!'); 
        } else {
            redirect('categories-create.php', 'Something Went Wrong!'); 
        }
    }

if(isset($_POST['saveKfile']))
{
   $category_id = validate($_POST['category_id']);
   $name = validate($_POST['name']);
   $description = validate($_POST['description']);
   $type = validate($_POST['type']);
   $owner = validate($_POST['owner']);
   $status = isset($_POST['status']) == true ? 1:0;

if($_FILES['image']['size'] > 0)
{
    $path = "../assets/uploads/kfiles";
    $image_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

    $filename = time().'.'.$image_ext;

    move_uploaded_file($_FILES['image']['tmp_name'], $path."/".$filename);
    $finalImage = "assets/uploads/kfiles/".$filename;
}
else
{
    $finalImage = '';
}
         $data = [
            'category_id' => $category_id,
            'name' => $name,
            'description' => $description,
            'type' => $type,
            'owner' => $owner,
            'image' => $finalImage,
            'status' => $status,
        ];

        $result = insert('kfiles',$data);

        if($result){
            redirect('kajiadofiles.php', 'File Uploaded Successfully!'); 
        } else {
            redirect('kfiles-create.php', 'Something Went Wrong!'); 
        } 
}

if(isset($_POST['saveStaff']))
{
    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $department = validate($_POST['department']);
    $phone = validate($_POST['phone']);
    $is_ban = isset($_POST['is_ban']) ? 1 : 0;

    if($name != '' && $email != ''){
        
        // Check if email already exists
        $emailCheck = mysqli_query($conn,"SELECT * FROM staff WHERE email='$email'");
        if($emailCheck && mysqli_num_rows($emailCheck) > 0){
            redirect('staff-create.php', 'Email Already Used by another User');
        }

        // Hash password
        
        $data = [
            'name' => $name,
            'email' => $email,
            'department' => $department,
            'phone' => $phone,
            'is_ban' => $is_ban,
        ];

        $result = insert('staff',$data);

        if($result){
            redirect('staff.php', 'Staff Created Successfully!'); 
        } else {
            redirect('staff-create.php', 'Something Went Wrong!'); 
        }

    } else {
        redirect('staff-create.php', 'Please Fill Required fields');
    }
}

?>
