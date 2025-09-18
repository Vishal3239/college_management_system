<?php
    include "config.php";
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    

    if($course){
        $sql = "INSERT INTO course(course_name)
        VALUES('{$course}')";

        if(mysqli_query($conn, $sql)){
        header("Location: http://localhost/php_project/college_project/admin/index.php");
        }else{
            echo "<div class='alert alert-danger'>Query failed.</div>";
        }
    }elseif($state){
        $sql = "INSERT INTO state(state_name)
        VALUES('{$state}')";

        if(mysqli_query($conn, $sql)){
        header("Location: http://localhost/php_project/college_project/admin/index.php");
        }else{
            echo "<div class='alert alert-danger'>Query failed.</div>";
        }
    }elseif($city){
        $sql = "INSERT INTO city(city_name)
        VALUES('{$city}')";

        if(mysqli_query($conn, $sql)){
        header("Location: http://localhost/php_project/college_project/admin/index.php");
        }else{
            echo "<div class='alert alert-danger'>Query failed.</div>";
        }
    }elseif($country){
        $sql = "INSERT INTO country(country_name)
        VALUES('{$country}')";

        if(mysqli_query($conn, $sql)){
        header("Location: http://localhost/php_project/college_project/admin/index.php");
        }else{
            echo "<div class='alert alert-danger'>Query failed.</div>";
        }
    }elseif($category){
        $sql = "INSERT INTO category(category_name)
        VALUES('{$category}')";

        if(mysqli_query($conn, $sql)){
        header("Location: http://localhost/php_project/college_project/admin/index.php");
        }else{
            echo "<div class='alert alert-danger'>Query failed.</div>";
        }
    }

  

    

?>