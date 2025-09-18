<?php
    include "config.php";
    session_start();
    if(!isset($_SESSION["role"]) == '1'){
        header("Location: http://localhost/php_project/college_project/ ");
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="form-data.css?v=2">
</head>

<body>
    
    <div class="container1">
        <div id="home"><a href="index.php"><i class="fa-solid fa-house"></i> Home</a></div>
        <div class="record">
            <?php
                include "config.php";
                $sql = "SELECT s.student_id, s.student_fname, s.student_lname, c.course_name, 
                s.student_dob, s.student_phone, s.student_email, s.student_father, s.student_mother, 
                s.student_phone2, s.student_village, s.student_post, ct.city_name, st.state_name,
                s.student_pincode, cn.country_name, cat.category_name, s.student_nationalty, g.gender_name,
                s.student_present_date, i.photo, i.sign,i.ten, i.inter,i.graduation,i.id, h.student_id, h.name, 
                h.institute_name, h.board_name, h.total_marks, h.obtain_marks, h.percentage_marks,
                inte.institute_name1, inte.board_name1, inte.total_marks1, inte.obtained_marks1, inte.percentage_marks1,
                gd.institute_name2, gd.board_name2, gd.total_marks2, gd.obtained_marks2, gd.percentage_marks2 FROM students s
                INNER JOIN course c ON s.student_course = c.course_id
                INNER JOIN city ct ON s.student_city = ct.city_id
                INNER JOIN state st ON s.student_state = st.state_id
                INNER JOIN country cn ON s.student_country = cn.country_id
                INNER JOIN category cat ON s.student_category = cat.category_id
                INNER JOIN gender g ON s.student_gender = g.gender_id
                INNER JOIN image i ON s.student_id = i.student_id
                LEFT JOIN highschool h ON s.student_id = h.student_id
                LEFT JOIN inter inte ON h.student_id = inte.student_id
                LEFT JOIN graduation gd ON h.student_id = gd.student_id";
                $id = $_GET['id'];        
                $result = mysqli_query($conn, $sql) or die("connection felled");
                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        if($row['student_id'] == $id){
                                   
            ?>

            <h2>Welcome <?php echo $row['student_fname']." ".$row['student_lname'];?></h2>
            <div class="img2">
                <img src="<?php echo $row['photo'];?>" alt="" class="img1">
                <div>
                    <p><span>Name:</span> <?php echo $row['student_fname']." ".$row['student_lname'];?></p>
                    <p><span>Course:</span> <?php echo $row['course_name'];?></p>
                    <p><span>Roll No.:</span> <?php echo $row['student_id'];?></p>
                    <p><span>Date Of Birth:</span> <?php echo $row['student_dob'];?></p>
                </div>
                <div>
                    <p><span>Father Name:</span> <?php echo $row['student_father'];?></p>
                    <p><span>Mother Name:</span> <?php echo $row['student_mother'];?></p>
                    <p><span>Emaile Id:</span> <?php echo $row['student_email'];?></p>
                    <p><span>Alternet Number:</span> <?php echo $row['student_phone2'];?></p>
                </div>
            </div>
            <h4>Address Deatil</h4>
            <div class="address-data">
                <div>
                    <p><span>Village:</span> <?php echo $row['student_village'];?></p>
                    <p><span>Post:</span> <?php echo $row['student_post'];?></p>
                    <p><span>District:</span> <?php echo $row['city_name'];?></p>
                </div>
                <div>
                    <p><span>State:</span><?php echo $row['state_name'];?></p>
                    <p><span>Pin Code:</span> <?php echo $row['student_pincode'];?></p>
                    <p><span>Country:</span> <?php echo $row['country_name'];?></p>
                </div>
                <div>
                    <p><span>Category:</span> <?php echo $row['category_name'];?></p>
                    <p><span>Nationalty:</span> <?php echo $row['student_nationalty'];?></p>

                </div>
                <div>
                    <p><span>Course:</span> <?php echo $row['course_name'];?></p>
                    <p><span>Date:</span> <?php echo $row['student_present_date'];?></p>

                </div>
            </div>
            <h4>Acedmic Deatil</h4>
            <table>
                <thead>
                    <tr>
                        <th class="cl">Class</th>
                        <th class="name1"> Name</th>
                        <th class="inst-name">Institute Name</th>
                        <th class="board">Board Name</th>
                        <th class="total">Total Marsk</th>
                        <th class="total">Obtained Marsk</th>
                        <th class="total">Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    
                    <tr>
                        <td class="td1">10<sup>th</sup></td>
                        <td class="td1"><?php echo $row['name'];?></td>
                        <td class="td1"><?php echo $row['institute_name'];?></td>
                        <td class="td1"><?php echo $row['board_name'];?> </td>
                        <td class="td1"><?php echo $row['total_marks'];?></td>
                        <td class="td1"><?php echo $row['obtain_marks'];?></td>
                        <td class="td1"><?php echo $row['percentage_marks'];?>%</td>
                    </tr>
                    <tr>
                        <td class="td1">12<sup>th</sup></td>
                        <td class="td1"><?php echo $row['name'];?></td>
                        <td class="td1"><?php echo $row['institute_name1'];?></td>
                        <td class="td1"><?php echo $row['board_name1'];?></td>
                        <td class="td1"><?php echo $row['total_marks1'];?></td>
                        <td class="td1"><?php echo $row['obtained_marks1'];?></td>
                        <td class="td1"><?php echo $row['percentage_marks1'];?>%</td>
                    </tr>
                    <tr>
                        <td class="td1">Graduation </td>
                        <td class="td1"><?php echo $row['name'];?></td>
                        <td class="td1"><?php echo $row['institute_name2'];?></td>
                        <td class="td1"><?php echo $row['board_name2'];?></td>
                        <td class="td1"><?php echo $row['total_marks2'];?></td>
                        <td class="td1"><?php echo $row['obtained_marks2'];?></td>
                        <td class="td1"><?php echo $row['percentage_marks2'];?>%</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="docu">
                <div class="document-img">
                    <img src="<?php echo $row['photo'];?>" alt="">
                </div>
                <div class="document-img">
                    <img src="<?php echo $row['sign'];?>" alt="">
                </div>
                <div class="document-img">
                    <img src="<?php echo $row['ten'];?>" alt="">
                </div>
                <div class="document-img">
                    <img src="<?php echo $row['inter'];?>" alt="">
                </div>
                <div class="document-img">
                    <img src="<?php echo $row['graduation'];?>" alt="">
                </div>
                <div class="document-img">
                    <img src="<?php echo $row['id'];?>" alt="">
                </div>
                
            </div>
            <?php
                    }
                  }
               }
            ?>
        </div>
        
    </div>
</body>

</html>