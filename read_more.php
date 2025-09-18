<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="Css/student-login.css">
    <link rel="stylesheet" href="Css/read.css">
    
</head>
<body>
    <?php include "nav.php";?>
    <?php
        include "config.php";
        $sql = "SELECT t.teacher_id, t.teacher_name,t.about_teacher,t.teacher_img,f.faculty_type
        FROM teacher t
        INNER JOIN faculty f
        ON t.faculty_type = f.faculty_id";
        $tid = $_GET['id'];            
        $result = mysqli_query($conn, $sql) or die("connection felled");
        if(mysqli_num_rows($result)>0){
        while($row = mysqli_fetch_assoc($result)){ 
            if($row['teacher_id'] == $tid){   
                    
    ?>
    <div class="read">
        <a href="faculty.php">
            <div class="crass">
                &#10060;
            </div>
        </a>
        <div class="inline">
            <div>
                <img src="admin/faculty/<?php echo $row['teacher_img']; ?>" alt="">
            </div>
            <div>
                <h3><?php echo $row['teacher_name']; ?> <span><?php echo "(".$row['faculty_type'].")"; ?></span></h3> 
                <span id="p">
                    <?php echo $row['about_teacher']; ?>
                </span>
            </div>
        </div>
    </div>
    <?php
        }
        }
        }
    ?>
</body>
</html>