<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty</title>
    <link rel="stylesheet" href="Css/faculty.css?v=3">
    <link rel="stylesheet" href="Css/collegeStyle.css?v=1">
    
</head>
<body>
    <?php include "header.php" ?>
    <div class="main1">
        <div class="container">
            <?php
                include "config.php";
                $sql = "SELECT t.teacher_id, t.teacher_name,t.about_teacher,t.teacher_img,f.faculty_type
                FROM teacher t
                INNER JOIN faculty f
                ON t.faculty_type = f.faculty_id";
                    
                $result = mysqli_query($conn, $sql) or die("connection felled");
                if(mysqli_num_rows($result)>0){
                while($row = mysqli_fetch_assoc($result)){    
                  
            ?>
            <div class="faculty">
                <div id="img1">
                    <a href="read_more.php?id=<?php echo $row['teacher_id']; ?>">
                        <img src="admin/faculty/<?php echo $row['teacher_img']; ?>" alt="Vishal Patel">
                    </a>
                </div>
                <p><h4><?php echo $row['teacher_name'] ?></h4></p>
                <span class="span"><?php echo "(".$row['faculty_type'].")"; ?></span>
                <span><?php echo substr($row['about_teacher'],0,150)."......"  ?>
                </span>
                <a href="read_more.php?id=<?php echo $row['teacher_id']; ?>">
                    <div class="read">Read</div>
                </a>
            </div>
            <?php
                }
               }
            ?>
        </div>
    </div>
</body>
</html>