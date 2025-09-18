<?php
    include 'config.php';
    if(isset($_FILES['photo'])){
        $errors = array();

        $file_name = $_FILES['photo']['name'];
        $file_size = $_FILES['photo']['size'];
        $file_tmp = $_FILES['photo']['tmp_name'];
        $file_type = $_FILES['photo']['type'];
        $file_ext = strtolower(pathinfo($file_name,PATHINFO_EXTENSION));
        $extensions = array("jpeg","jpg","png");

        if(in_array($file_ext,$extensions) === false){
            $errors[] = "This extension file not allowed, <br/> Plese choose a jpg,jpeg,png file.";
        }

        if($file_size > 2097152){
            $errors[] = "File size must be maximum 2MB";
        }

        if(empty($errors) == true){
            move_uploaded_file($file_tmp,"imges/student/".$file_name);
        }else{
            print_r($errors);
            die();
        }

    }
       
    $name =mysqli_real_escape_string($conn, $_POST['name']);
    $username =mysqli_real_escape_string($conn, $_POST['username']);
    $email =mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $sql = "INSERT INTO student_user(full_name,username,student_password,email,student_role,img)
    VALUES('{$name}','{$username}','{$password}','{$email}','{$role}','{$file_name}')";
    

    if(mysqli_query($conn, $sql)){
        header("Location: http://localhost/php_project/college_project/login.php");
    }else{
        echo "<div>Query failed.</div>";
    }

    

    
?>                  