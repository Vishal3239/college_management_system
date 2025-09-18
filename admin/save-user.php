<?php
    include 'config.php';
    if(isset($_FILES['img'])){
        $errors = array();

        $file_name = $_FILES['img']['name'];
        $file_size = $_FILES['img']['size'];
        $file_tmp = $_FILES['img']['tmp_name'];
        $file_type = $_FILES['img']['type'];
        $file_ext = strtolower(pathinfo($file_name,PATHINFO_EXTENSION));
        $extensions = array("jpeg","jpg","png");

        if(in_array($file_ext,$extensions) === false){
            $errors[] = "This extension file not allowed, <br/> Plese choose a jpg,jpeg,png file.";
        }

        if($file_size > 2097152){
            $errors[] = "File size must be maximum 2MB";
        }

        if(empty($errors) == true){
            move_uploaded_file($file_tmp,"images/".$file_name);
        }else{
            print_r($errors);
            die();
        }

    }
       
    $fname =mysqli_real_escape_string($conn, $_POST['fname']);
    $lname =mysqli_real_escape_string($conn, $_POST['lname']);
    $username =mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $sql = "INSERT INTO admin(fname,lname,username,password,img,role)
    VALUES('{$fname}','{$lname}','{$username}','{$password}','{$file_name}','{$role}')";
    

    if(mysqli_query($conn, $sql)){
        header("Location: http://localhost/php_project/college_project/admin/user.php");
    }else{
        echo "<div>Query failed.</div>";
    }

    

    
?>                  